<?php

namespace App\Services;

use App\Models\Satisfaction;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketSpreadsheetExporter
{
    /**
     * @param  Builder<Ticket>  $query  Sudah difilter & diurutkan; relasi akan dimuat di dalam loop jika belum eager.
     */
    public static function download(Builder $query, ?string $filename = null): StreamedResponse
    {
        $filename ??= 'export-tiket-'.now()->format('Y-m-d_His').'.xlsx';

        return response()->streamDownload(function () use ($query) {
            $spreadsheet = new Spreadsheet();

            $summary = $spreadsheet->getActiveSheet();
            $summary->setTitle('Ringkasan');
            self::buildSummarySheet($summary, $query);

            $detail = $spreadsheet->createSheet();
            $detail->setTitle('Daftar tiket');

            $headers = [
                'Ticket Number',
                'Summary',
                'Description',
                'Priority',
                'Status',
                'Created At',
                'Updated At',
                'End User',
                'Assign To',
                'Category',
                'Closed At',
                'Dampak',
                'Dampak Gangguan',
                'Sla Level',
                'Ticket Status',
                'Department',
                'Company',
                'Location',
                'Time Spent',
            ];

            $detail->fromArray([$headers], null, 'A1');

            $rowIndex = 2;
            $exportQuery = $query->clone()->with(['endUser.department', 'assignee']);

            foreach ($exportQuery->lazy() as $ticket) {
                /** @var Ticket $ticket */
                $detail->fromArray([[
                    $ticket->ticket_number,
                    $ticket->summary,
                    $ticket->description,
                    $ticket->priority,
                    $ticket->status,
                    $ticket->created_date?->format('Y-m-d H:i:s'),
                    $ticket->updated_date?->format('Y-m-d H:i:s'),
                    $ticket->endUser?->name ?? $ticket->email_end_user,
                    $ticket->assignee?->name ?? $ticket->email_assignee,
                    $ticket->category,
                    $ticket->closed_date?->format('Y-m-d H:i:s'),
                    $ticket->dampak,
                    $ticket->dampak_gangguan,
                    $ticket->sla_level,
                    $ticket->ticket_status,
                    $ticket->endUser?->department?->name,
                    $ticket->company,
                    $ticket->location,
                    $ticket->time_spent,
                ]], null, 'A'.$rowIndex);

                $rowIndex++;
            }

            self::buildSatisfactionSheet($spreadsheet, $query);

            $spreadsheet->setActiveSheetIndex(0);

            $writer = new Xlsx($spreadsheet);
            $writer->setIncludeCharts(true);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @param  Builder<Ticket>  $query
     */
    private static function buildSummarySheet(Worksheet $sheet, Builder $query): void
    {
        $stats = self::aggregateStats($query);

        $sheet->fromArray([
            ['Corporate Name', $stats['corporate_name']],
            ['Total', $stats['total']],
            ['Closed', $stats['closed']],
            ['Open', $stats['open']],
            ['SLA Level (Hours)', $stats['sla_hours_sum']],
            ['Time Spent (Hours)', $stats['time_spent_sum']],
        ], null, 'M3');

        $sheet->getStyle('M3:N8')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9EAF7'],
            ],
            'font' => ['bold' => false],
        ]);
        $sheet->getStyle('M3:M8')->getFont()->setBold(true);
        $sheet->getColumnDimension('M')->setWidth(22);
        $sheet->getColumnDimension('N')->setWidth(16);

        if ($stats['total'] > 0) {
            $sheetTitle = self::escapeSheetTitleForRange($sheet->getTitle());
            $catRange = $sheetTitle.'!$M$4:$M$8';
            $valRange = $sheetTitle.'!$N$4:$N$8';

            $categories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $catRange, null, 5),
            ];
            $values = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $valRange, null, 5),
            ];

            $series = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                range(0, count($values) - 1),
                [],
                $categories,
                $values,
            );
            $series->setPlotDirection(DataSeries::DIRECTION_COL);

            $plotArea = new PlotArea(null, [$series]);
            $legend = new Legend(Legend::POSITION_BOTTOM, null, false);
            $chart = new Chart(
                'chart_total_ticketing',
                new Title('Total Ticketing IT '.$stats['period_label']),
                $legend,
                $plotArea,
            );
            $chart->setTopLeftPosition('A3');
            $chart->setBottomRightPosition('L22');

            $sheet->addChart($chart);
        }
    }

    /**
     * @param  Builder<Ticket>  $query
     */
    private static function buildSatisfactionSheet(Spreadsheet $spreadsheet, Builder $query): void
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('satisfaction');

        $headers = [
            'User',
            'Email',
            'Start time',
            'Completion time',
            'Tiket Number',
            'Bulan',
            'Produk yang diminta',
            'Produk Tepat Waktu',
            'Kepuasan Service Keseluruhan',
            'Feedback',
        ];

        $sheet->fromArray([$headers], null, 'A1');

        $rowIndex = 2;

        $satisfactionQuery = Satisfaction::query()
            ->whereIn('ticket_id', $query->clone()->select('tickets.id'))
            ->with(['ticket.endUser', 'collectionSatisfaction'])
            ->orderBy('created_at');

        foreach ($satisfactionQuery->lazy() as $satisfaction) {
            /** @var Satisfaction $satisfaction */
            $ticket = $satisfaction->ticket;
            $collection = $satisfaction->collectionSatisfaction;

            $bulan = '';
            if ($collection !== null) {
                $bulan = Carbon::create($collection->year, $collection->month, 1)
                    ->locale('id')
                    ->translatedFormat('F Y');
            }

            $sheet->fromArray([[
                $ticket?->endUser?->name ?? $ticket?->email_end_user,
                $ticket?->email_end_user,
                $ticket?->closed_date?->format('Y-m-d H:i:s'),
                $satisfaction->created_at?->format('Y-m-d H:i:s'),
                $ticket?->ticket_number,
                $bulan,
                $satisfaction->request_match_rating,
                $satisfaction->on_time_rating,
                $satisfaction->satisfaction_rating,
                $satisfaction->feedback,
            ]], null, 'A'.$rowIndex);

            $rowIndex++;
        }
    }

    /**
     * @return array{
     *     total: int,
     *     closed: int,
     *     open: int,
     *     sla_hours_sum: float,
     *     time_spent_sum: float,
     *     period_label: string,
     *     corporate_name: string
     * }
     */
    private static function aggregateStats(Builder $query): array
    {
        $base = $query->clone();

        $total = (clone $base)->count();
        $closed = (clone $base)->where('status', 'closed')->count();
        $open = $total - $closed;

        $slaHoursSum = 0.0;
        foreach ((clone $base)->select(['sla_level'])->lazy() as $ticket) {
            $slaHoursSum += self::parseSlaLevelHours($ticket->sla_level);
        }

        $timeSpentSum = (float) ((clone $base)->sum('time_spent') ?? 0);

        return [
            'total' => $total,
            'closed' => $closed,
            'open' => $open,
            'sla_hours_sum' => round($slaHoursSum, 2),
            'time_spent_sum' => round($timeSpentSum, 2),
            'period_label' => self::chartPeriodLabel($query),
            'corporate_name' => self::resolveCorporateName($query),
        ];
    }

    private static function parseSlaLevelHours(mixed $slaLevel): float
    {
        if ($slaLevel === null || $slaLevel === '' || $slaLevel === '-') {
            return 0.0;
        }

        $normalized = trim(str_ireplace(['hours', 'hour'], '', (string) $slaLevel));
        if ($normalized !== '' && is_numeric($normalized)) {
            return (float) $normalized;
        }

        if (preg_match('/[\d.]+/', $normalized, $matches) === 1) {
            return (float) $matches[0];
        }

        return 0.0;
    }

    private static function chartPeriodLabel(Builder $query): string
    {
        $date = $query->clone()->max('created_date');
        if ($date === null) {
            return now()->locale('en')->translatedFormat('F Y');
        }

        return Carbon::parse($date)->locale('en')->translatedFormat('F Y');
    }

    private static function resolveCorporateName(Builder $query): string
    {
        $company = $query->clone()
            ->select('company')
            ->selectRaw('COUNT(*) as aggregate_count')
            ->groupBy('company')
            ->orderByDesc('aggregate_count')
            ->value('company');

        if ($company === null || $company === '') {
            return 'YCAB';
        }

        if (stripos($company, 'YCAB') !== false) {
            return 'YCAB';
        }

        return $company;
    }

    private static function escapeSheetTitleForRange(string $title): string
    {
        $escaped = str_replace("'", "''", $title);

        return "'".$escaped."'";
    }
}
