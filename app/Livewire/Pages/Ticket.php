<?php

namespace App\Livewire\Pages;

use App\Models\Employee;
use App\Services\TicketImport\InvalidImportFileException;
use App\Services\TicketImport\TicketImportFileService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Ticket as TicketModel;
use App\Services\TicketSpreadsheetExporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Ticket extends Component
{
    use WithFileUploads;
    use WithPagination;

    public bool $showImportModal = false;

    /** @var TemporaryUploadedFile|null */
    public $excelFile = null;

    /** @var TemporaryUploadedFile|null */
    public $jsonFile = null;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'status', except: '')]
    public string $filterStatus = '';

    #[Url(as: 'ticket_status', except: '')]
    public string $filterTicketStatus = '';

    #[Url(as: 'category', except: '')]
    public string $filterCategory = '';

    #[Url(as: 'priority', except: '')]
    public string $filterPriority = '';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    #[Url(as: 'per_page', except: 10)]
    public int $perPage = 10;

       /** @var list<int> */
    protected array $allowedPerPage = [10, 25, 50, 100];

    /** @var list<string> */
    protected array $statusWhitelist = ['open', 'in_progress', 'closed'];

    /** @var list<string> */
    protected array $ticketStatusWhitelist = ['open', 'on_progress', 'done'];

    public function updatedPerPage(mixed $value): void
    {
        $v = (int) $value;
        $this->perPage = in_array($v, $this->allowedPerPage, true) ? $v : 10;
    }

    public function updated($fullPath, $newValue): void
    {
        if (str_starts_with((string) $fullPath, 'paginators')) {
            return;
        }

        $resetPageKeys = [
            'search',
            'filterStatus',
            'filterTicketStatus',
            'filterCategory',
            'filterPriority',
            'dateFrom',
            'dateTo',
            'perPage',
        ];

        if (in_array($fullPath, $resetPageKeys, true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterStatus = '';
        $this->filterTicketStatus = '';
        $this->filterCategory = '';
        $this->filterPriority = '';
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->perPage = 10;
        $this->resetPage();
    }

    public function importTickets(): void
    {
        $this->validate(
            [
                'excelFile' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
                'jsonFile' => ['required', 'file', 'mimes:json', 'max:10240'],
            ],
            [
                'excelFile.required' => 'File Excel wajib diunggah.',
                'excelFile.mimes' => 'File Excel harus berformat .xlsx, .xls. atau .csv.',
                'excelFile.max' => 'Ukuran file Excel maksimal 10 MB.',
                'jsonFile.required' => 'File JSON wajib diunggah.',
                'jsonFile.mimes' => 'File JSON harus berformat .json.',
                'jsonFile.max' => 'Ukuran file JSON maksimal 10 MB.',
            ],
            [
                'excelFile' => 'file Excel',
                'jsonFile' => 'file JSON',
            ],
        );

        $excelPath = $this->excelFile->getRealPath();
        $jsonPath = $this->jsonFile->getRealPath();
        if ($excelPath === false || $jsonPath === false) {
            $this->addError('excelFile', 'Berkas tidak dapat diproses. Coba unggah ulang.');

            return;
        }

        try {
            $files = app(TicketImportFileService::class);
            $excel = collect($files->parseExcel($excelPath))->keyBy('ticket_number');
            $json = $files->parseJson($jsonPath);
            $tickets = $json['tickets'];
            $usersTickets = collect($json['users'])->keyBy('import_id');

            $parsed = collect($tickets)->map(function ($item) use ($excel, $usersTickets) {
                $minutesWorked = $excel->get($item['ticket_number'])['minutes_worked'] ?? 0;
                
                $customAttributes = $item['CustomAttributes'] ?? [];
                $slaLevel = $customAttributes['sla_level'] ?? 0;
                $endUsers = $item['created_by'];
                $assigneeTo = $item['assigned_to'] ?? null;
                $endUserId = $usersTickets->get($endUsers)['email'] ?? null;
                $assigneeId = $usersTickets->get($assigneeTo)['email'] ?? null;
                $closedAt = $item['closed_at'] ?? null;

                return [
                    'ticket_number' => $item['ticket_number'],
                    'summary' => $item['summary'],
                    'description' => $item['description'],
                    'priority' => $item['priority'] ?? 2,
                    'status' => $item['status'] ?? 'open',
                    'created_date' => $this->convertDate($item['created_at']),
                    'updated_date' => $this->convertDate($item['updated_at']),
                    'closed_date' => $closedAt ? $this->convertDate($closedAt) : null,
                    'category' => $item['category'] ?? '-',
                    'dampak' => $customAttributes['dampak'] ?? '-',
                    'dampak_gangguan' => $customAttributes['dampak_gangguan'] ?? '-',
                    'sla_level' => $slaLevel,
                    'ticket_status' => $customAttributes['ticket_status'] ?? 'open',
                    'company' => $customAttributes['company'] ?? 'YCAB Foundation',
                    'location' => $customAttributes['location'] ?? 'Jabodetabek',
                    'time_spent' => $minutesWorked ? $minutesWorked / 60 : trim(str_replace([' Hours', ' Hour'], '', $slaLevel)),
                    'email_end_user' => $endUserId,
                    'email_assignee' => $assigneeId,
                ];
            });
            DB::beginTransaction();

            $listUsers = collect($json['users'])->map(function ($item) {
                $fullName = implode(' ', array_filter([
                    $item['first_name'] ?? null,
                    $item['last_name'] ?? null,
                ]));
                return [
                    'email' => $item['email'],
                    'name' => $fullName,
                ];
            });

            $users = Employee::upsert($listUsers->toArray(), ['email'], ['name']);

            Employee::query()
                ->whereNull('feedback_token')
                ->cursor()
                ->each(function (Employee $emp) {
                    $emp->feedback_token = (string) Str::uuid();
                    $emp->save();
                });

            TicketModel::upsert($parsed->toArray(), ['ticket_number'], [
                'summary',
                'description',
                'priority',
                'status',
                'created_date',
                'updated_date',
                'closed_date',
                'category',
                'dampak',
                'dampak_gangguan',
                'sla_level',
                'ticket_status',
                'company',
                'location',
                'time_spent',
                'email_end_user',
                'email_assignee',
            ]);
            
            DB::commit();
        } catch (InvalidImportFileException $e) {
            DB::rollBack();
            $this->addError($e->field ?? 'excelFile', $e->getMessage());

            return;
        }

        $this->reset('excelFile', 'jsonFile');
        $this->showImportModal = false;
        $this->resetPage();
        session()->flash('status', 'Berkas Excel dan JSON berhasil dibaca. Lanjutkan dengan mapping kolom ke database bila perlu.');
    }

    public function convertDate($date)
    {
        $dt = Carbon::parse($date)
            ->setTimezone('Asia/Jakarta');
        return $dt->format('Y-m-d H:i:s');
    }

    /**
     * Query daftar tiket dengan filter UI yang sama untuk tabel & ekspor.
     *
     * @return Builder<TicketModel>
     */
    private function filteredTicketQuery(): Builder
    {
        $query = TicketModel::query();

        $search = trim($this->search);
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($q) use ($like, $search) {
                $q->where('summary', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('description', 'like', $like);

                if (is_numeric($search)) {
                    $q->orWhere('ticket_number', (int) $search);
                }

                $q->orWhereRaw('CAST(ticket_number AS CHAR) LIKE ?', [$like]);

                $q->orWhereHas('endUser', function ($eq) use ($like) {
                    $eq->where('email', 'like', $like)
                        ->orWhere('name', 'like', $like);
                });
                $q->orWhereHas('assignee', function ($aq) use ($like) {
                    $aq->where('email', 'like', $like)
                        ->orWhere('name', 'like', $like);
                });
            });
        }

        if ($this->filterStatus !== '' && in_array($this->filterStatus, $this->statusWhitelist, true)) {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterTicketStatus !== '' && in_array($this->filterTicketStatus, $this->ticketStatusWhitelist, true)) {
            $query->where('ticket_status', $this->filterTicketStatus);
        }

        if ($this->filterCategory !== '') {
            $query->where('category', $this->filterCategory);
        }

        if ($this->filterPriority !== '' && is_numeric($this->filterPriority)) {
            $query->where('priority', (int) $this->filterPriority);
        }

        if ($this->dateFrom) {
            $query->whereDate('created_date', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_date', '<=', $this->dateTo);
        }

        return $query->orderBy('created_date', 'desc');
    }

    public function exportTickets(): StreamedResponse
    {
        return TicketSpreadsheetExporter::download($this->filteredTicketQuery());
    }

    #[Layout('layouts.app', ['title' => 'Tickets', 'activeBar' => 'tickets'])]
    public function render()
    {
        $perPage = in_array($this->perPage, $this->allowedPerPage, true)
            ? $this->perPage
            : 10;

        $tickets = $this->filteredTicketQuery()
            ->with(['endUser', 'assignee'])
            ->paginate($perPage)
            ->withQueryString();

        $categoryOptions = TicketModel::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $priorityOptions = TicketModel::query()
            ->distinct()
            ->orderBy('priority')
            ->pluck('priority');

        return view('livewire.pages.ticket', [
            'tickets' => $tickets,
            'categoryOptions' => $categoryOptions,
            'priorityOptions' => $priorityOptions,
            'perPageOptions' => $this->allowedPerPage,
        ]);
    }
}
