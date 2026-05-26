<?php

namespace App\Livewire\Pages;

use App\Models\EmailLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class EmailLogs extends Component
{
    use WithPagination;

    #[Url]
    public string $filterStatus = '';

    #[Url]
    public string $filterType = '';

    public function updatingFilterStatus(): void { $this->resetPage(); }
    public function updatingFilterType(): void   { $this->resetPage(); }

    #[Layout('layouts.app', ['title' => 'Log Email', 'activeBar' => 'email_logs'])]
    public function render()
    {
        $logs = EmailLog::query()
            ->with('employee')
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterType,   fn ($q) => $q->where('type', $this->filterType))
            ->latest()
            ->paginate(20);

        $totalSent   = EmailLog::where('status', EmailLog::STATUS_SENT)->count();
        $totalFailed = EmailLog::where('status', EmailLog::STATUS_FAILED)->count();

        return view('livewire.pages.email-logs', compact('logs', 'totalSent', 'totalFailed'));
    }
}
