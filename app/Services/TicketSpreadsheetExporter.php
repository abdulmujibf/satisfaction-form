<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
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
            $stats = self::aggregateStats($query);

            $spreadsheet = new Spreadsheet();

            $summary = $spreadsheet->getActiveSheet();
            $summary->setTitle('Ringkasan');

            $summary->setCellValue('A1', 'Ringkasan (filter sama dengan lembar daftar)');
            $summary->mergeCells('A1:B1');
            $summary->getStyle('A1')->getFont()->setBold(true);

            $summary->fromArray([
                ['Metrik', 'Nilai'],
                ['Tiket aktif (open & in progress)', $stats['open']],
                ['Tiket ditutup (closed)', $stats['closed']],
                ['Total tiket ber-SLA', $stats['sla_count']],
                ['Total time spent (jam)', round($stats['time_spent_sum'], 4)],
            ], null, 'A2');

            $sheetTitle = self::escapeSheetTitleForRange($summary->getTitle());
            $catRange = $sheetTitle.'!A3:A4';
            $valRange = $sheetTitle.'!B3:B4';

            if ($stats['open'] + $stats['closed'] > 0) {
                $plotCategory = [
                    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $catRange, null, 2),
                ];
                $plotValues = [
                    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $valRange, null, 2),
                ];

                $series = new DataSeries(
                    DataSeries::TYPE_PIECHART,
                    null,
                    [0],
                    [],
                    $plotCategory,
                    $plotValues,
                );

                $plotArea = new PlotArea(null, [$series]);
                $legend = new Legend(Legend::POSITION_BOTTOM, null, false);
                $chart = new Chart(
                    'chart_status_tiket',
                    new Title('Distribusi status tiket'),
                    $legend,
                    $plotArea,
                );
                $chart->setTopLeftPosition('D2');
                $chart->setBottomRightPosition('O20');

                $summary->addChart($chart);
            }

            $detail = $spreadsheet->createSheet();
            $detail->setTitle('Daftar tiket');

            $headers = [
                'Nomor tiket',
                'Ringkasan',
                'Kategori',
                'Status',
                'Status tiket',
                'Prioritas',
                'Email pemohon',
                'Nama pemohon',
                'Email assignee',
                'Nama assignee',
                'Dibuat',
                'Diperbarui',
                'Ditutup',
                'Perusahaan',
                'Lokasi',
                'CSAT rata-rata',
                'Rating sesuai permintaan',
                'Rating tepat waktu',
                'Rating kepuasan menyeluruh',
                'Umpan balik teks',
            ];

            $detail->fromArray([$headers], null, 'A1');

            $rowIndex = 2;
            $exportQuery = $query->clone()->with(['endUser', 'assignee', 'satisfaction']);

            foreach ($exportQuery->lazy() as $ticket) {
                /** @var Ticket $ticket */
                $s = $ticket->satisfaction;
                $avg = $s !== null ? round($s->avgRating(), 4) : null;

                $detail->fromArray([[
                    $ticket->ticket_number,
                    $ticket->summary,
                    $ticket->category,
                    $ticket->status,
                    $ticket->ticket_status,
                    $ticket->priority,
                    $ticket->email_end_user,
                    $ticket->endUser?->name,
                    $ticket->email_assignee,
                    $ticket->assignee?->name,
                    $ticket->created_date?->format('Y-m-d H:i:s'),
                    $ticket->updated_date?->format('Y-m-d H:i:s'),
                    $ticket->closed_date?->format('Y-m-d H:i:s'),
                    $ticket->company,
                    $ticket->location,
                    $avg,
                    $s?->request_match_rating,
                    $s?->on_time_rating,
                    $s?->satisfaction_rating,
                    $s?->feedback,
                ]], null, 'A'.$rowIndex);

                $rowIndex++;
            }

            $spreadsheet->setActiveSheetIndex(0);

            $writer = new Xlsx($spreadsheet);
            $writer->setIncludeCharts(true);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @return array{open: int, closed: int, sla_count: int, time_spent_sum: float|int}
     */
    private static function aggregateStats(Builder $query): array
    {
        $base = $query->clone();

        $open = (clone $base)->whereIn('status', ['open', 'in_progress'])->count();
        $closed = (clone $base)->where('status', 'closed')->count();
        $slaCount = (clone $base)->where(function ($q) {
            $q->whereNotNull('sla_level')
                ->where('sla_level', '!=', '')
                ->where('sla_level', '!=', '-');
        })->count();
        $timeSpentSum = (clone $base)->sum('time_spent');

        return [
            'open' => $open,
            'closed' => $closed,
            'sla_count' => $slaCount,
            'time_spent_sum' => $timeSpentSum ?? 0,
        ];
    }

    private static function escapeSheetTitleForRange(string $title): string
    {
        $escaped = str_replace("'", "''", $title);

        return "'".$escaped."'";
    }
}
