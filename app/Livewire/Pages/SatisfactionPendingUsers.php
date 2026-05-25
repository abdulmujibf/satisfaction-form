<?php

namespace App\Livewire\Pages;

use App\Jobs\SendSurveyInvitationJob;
use App\Models\Employee;
use App\Services\SurveyInvitationSender;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class SatisfactionPendingUsers extends Component
{
    use WithPagination;

    /** @var list<int|string> */
    public array $selectedEmployeeIds = [];

    public function toggleSelectCurrentPage(): void
    {
        $pageIds = $this->currentPageEmployeeIds();
        if ($pageIds === []) {
            return;
        }

        $selectedOnPage = array_values(array_intersect(
            array_map('intval', $this->selectedEmployeeIds),
            $pageIds,
        ));

        if (count($selectedOnPage) === count($pageIds)) {
            $this->selectedEmployeeIds = array_values(array_diff(
                array_map('intval', $this->selectedEmployeeIds),
                $pageIds,
            ));
        } else {
            $this->selectedEmployeeIds = array_values(array_unique(array_merge(
                array_map('intval', $this->selectedEmployeeIds),
                $pageIds,
            )));
        }
    }

    /**
     * @return list<int>
     */
    private function currentPageEmployeeIds(): array
    {
        return $this->pendingSurveyEmployeesQuery()
            ->orderBy('name')
            ->paginate(15, ['*'], 'page', $this->getPage())
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function pendingSurveyEmployeesQuery(): Builder
    {
        return Employee::query()
            ->whereHas('ticketsAsEndUser', fn ($q) => $q->pendingSurvey());
    }

    public function sendSurveyInvite(int $employeeId): void
    {
        $employee = Employee::query()->findOrFail($employeeId);
        $sender = app(SurveyInvitationSender::class);

        $eligible = $sender->eligibility($employee);

        if ($eligible === SurveyInvitationSender::NO_TOKEN) {
            session()->flash('error', 'Token survei belum tersedia untuk pengguna ini.');

            return;
        }

        if ($eligible === SurveyInvitationSender::NO_PENDING) {
            session()->flash('error', 'Tidak ada tiket yang menunggu survei untuk pengguna ini.');

            return;
        }

        SendSurveyInvitationJob::dispatch($employee->id);

        session()->flash('status', 'Undangan untuk '.$employee->email.' dimasukkan ke antrian pengiriman.');
    }

    public function sendBulkSelectedInvites(): void
    {
        $ids = array_values(array_unique(array_map('intval', $this->selectedEmployeeIds)));

        if ($ids === []) {
            session()->flash('error', 'Pilih minimal satu karyawan di tabel.');

            return;
        }

        $this->queueInvitesForEmployeeIds($ids, clearSelection: true);
    }

    public function sendAllPendingInvites(): void
    {
        $ids = $this->pendingSurveyEmployeesQuery()
            ->orderBy('name')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if ($ids === []) {
            session()->flash('error', 'Tidak ada karyawan dalam daftar ini.');

            return;
        }

        $this->queueInvitesForEmployeeIds($ids, clearSelection: false);
    }

    /**
     * @param  list<int>  $ids
     */
    private function queueInvitesForEmployeeIds(array $ids, bool $clearSelection): void
    {
        $sender = app(SurveyInvitationSender::class);

        $employees = Employee::query()
            ->whereIn('id', $ids)
            ->withCount([
                'ticketsAsEndUser as pending_survey_count' => fn ($q) => $q->pendingSurvey(),
            ])
            ->orderBy('name')
            ->get();

        if ($employees->isEmpty()) {
            session()->flash('error', 'Tidak ada data karyawan yang cocok dengan pilihan.');

            return;
        }

        $queued = 0;
        $skippedToken = 0;
        $skippedPending = 0;

        foreach ($employees as $employee) {
            $pending = (int) $employee->pending_survey_count;

            $eligible = $sender->eligibility($employee, $pending);

            if ($eligible === SurveyInvitationSender::NO_TOKEN) {
                $skippedToken++;

                continue;
            }

            if ($eligible === SurveyInvitationSender::NO_PENDING) {
                $skippedPending++;

                continue;
            }

            SendSurveyInvitationJob::dispatch($employee->id);
            $queued++;
        }

        if ($clearSelection) {
            $this->selectedEmployeeIds = [];
        }

        $parts = [];
        if ($queued > 0) {
            $parts[] = $queued.' undangan dimasukkan ke antrian pengiriman';
        }
        if ($skippedToken > 0) {
            $parts[] = $skippedToken.' dilewati (tanpa token)';
        }
        if ($skippedPending > 0) {
            $parts[] = $skippedPending.' dilewati (tidak ada tiket menunggu)';
        }

        if ($queued === 0 && $skippedToken === 0 && $skippedPending === 0) {
            session()->flash('error', 'Tidak ada undangan yang diantrekan.');

            return;
        }

        session()->flash('status', implode('. ', $parts).'.');
    }

    #[Layout('layouts.app', ['title' => 'Survei Belum Diisi', 'activeBar' => 'satisfaction_pending'])]
    public function render()
    {
        $users = $this->pendingSurveyEmployeesQuery()
            ->with('department')
            ->withCount([
                'ticketsAsEndUser as pending_survey_count' => fn ($q) => $q->pendingSurvey(),
            ])
            ->orderBy('name')
            ->paginate(15);

        $pageIds = $users->pluck('id')->map(fn ($id) => (int) $id)->all();
        $selectedInt = array_map('intval', $this->selectedEmployeeIds);
        $currentPageFullySelected = $pageIds !== []
            && count(array_intersect($pageIds, $selectedInt)) === count($pageIds);

        return view('livewire.pages.satisfaction-pending-users', [
            'users' => $users,
            'currentPageFullySelected' => $currentPageFullySelected,
            'totalPendingEmployees' => $users->total(),
            'queueConnection' => config('queue.default'),
        ]);
    }
}
