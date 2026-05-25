<?php

namespace App\Livewire\Pages;

use App\Models\CollectionSatisfaction;
use App\Models\Employee;
use App\Models\Satisfaction;
use App\Models\Ticket as TicketModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

class TicketFeedback extends Component
{
    public string $token = '';

    public int $initialTotal = 0;

    public ?int $request_match_rating = null;

    public ?int $on_time_rating = null;

    public ?int $satisfaction_rating = null;

    public string $feedback = '';

    public function mount(string $token): void
    {
        $this->token = $token;

        if (! Employee::query()->where('feedback_token', $this->token)->exists()) {
            abort(404);
        }

        $this->initialTotal = $this->pendingTicketsQuery()->count();
    }

    private function respondentEmail(): ?string
    {
        return Employee::query()->where('feedback_token', $this->token)->value('email');
    }

    private function pendingTicketsQuery()
    {
        $email = $this->respondentEmail();

        return TicketModel::query()
            ->when($email === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($email !== null, fn ($q) => $q->where('email_end_user', $email))
            ->pendingSurvey();
    }

    public function submit(): void
    {
        $this->validate(
            [
                'request_match_rating' => ['required', 'integer', 'min:1', 'max:4'],
                'on_time_rating' => ['required', 'integer', 'min:1', 'max:4'],
                'satisfaction_rating' => ['required', 'integer', 'min:1', 'max:4'],
                'feedback' => ['nullable', 'string', 'max:2000'],
            ],
            [
                'request_match_rating.required' => 'Mohon beri penilaian untuk pertanyaan pertama.',
                'on_time_rating.required' => 'Mohon beri penilaian untuk pertanyaan kedua.',
                'satisfaction_rating.required' => 'Mohon beri penilaian untuk pertanyaan ketiga.',
            ],
        );

        $email = $this->respondentEmail();
        if ($email === null) {
            $this->addError('form', 'Tautan survei tidak valid atau sudah tidak berlaku.');

            return;
        }

        $submitted = false;

        DB::transaction(function () use (&$submitted, $email) {
            $ticket = TicketModel::query()
                ->where('email_end_user', $email)
                ->pendingSurvey()
                ->orderByDesc('closed_date')
                ->lockForUpdate()
                ->first();

            if (! $ticket instanceof TicketModel) {
                return;
            }

            $closed = Carbon::parse($ticket->closed_date)->timezone('Asia/Jakarta');
            $collection = CollectionSatisfaction::forDate($closed);

            $satisfaction = Satisfaction::query()->create([
                'collection_satisfaction_id' => $collection->id,
                'ticket_id' => $ticket->id,
                'request_match_rating' => $this->request_match_rating,
                'on_time_rating' => $this->on_time_rating,
                'satisfaction_rating' => $this->satisfaction_rating,
                'feedback' => $this->feedback !== '' ? $this->feedback : null,
            ]);

            $ticket->update(['satisfaction_id' => $satisfaction->id]);
            $submitted = true;
        });

        if (! $submitted) {
            $this->addError('form', 'Tiket tidak ditemukan atau survei untuk tiket ini sudah pernah dikirim.');

            return;
        }

        $remaining = $this->pendingTicketsQuery()->count();
        $this->reset(['request_match_rating', 'on_time_rating', 'satisfaction_rating', 'feedback']);
        $this->resetValidation();

        if ($remaining === 0) {
            session()->flash('status', 'Terima kasih. Semua survei untuk tiket Anda saat ini telah selesai.');
        } else {
            session()->flash('status', 'Tanggapan Anda disimpan. Silakan lanjutkan untuk tiket berikutnya.');
        }
    }

    #[Layout('layouts.survey', ['title' => 'Survei Kepuasan'])]
    public function render()
    {
        $pendingCount = $this->pendingTicketsQuery()->count();
        $currentTicket = $this->pendingTicketsQuery()
            ->with(['endUser', 'assignee'])
            ->orderByDesc('closed_date')
            ->first();

        $currentStep = ($pendingCount > 0 && $this->initialTotal > 0)
            ? $this->initialTotal - $pendingCount + 1
            : 0;

        return view('livewire.pages.ticket-feedback', [
            'pendingCount' => $pendingCount,
            'currentTicket' => $currentTicket,
            'currentStep' => $currentStep,
        ]);
    }
}
