<?php

namespace App\Livewire\Pages;

use App\Models\Employee;
use App\Models\Satisfaction;
use App\Models\Ticket;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    #[Layout('layouts.app', ['title' => 'Dashboard', 'activeBar' => 'dashboard'])]
    public function render()
    {
        $avgCsat = Satisfaction::query()
            ->selectRaw('AVG((request_match_rating + on_time_rating + satisfaction_rating) / 3) as a')
            ->value('a');

        $closedEligible = Ticket::query()
            ->where('status', 'closed')
            ->whereNotNull('closed_date')
            ->count();

        $closedWithSurvey = Ticket::query()
            ->where('status', 'closed')
            ->whereNotNull('closed_date')
            ->whereNotNull('satisfaction_id')
            ->count();

        $responseRate = $closedEligible > 0
            ? round(100 * $closedWithSurvey / $closedEligible, 1)
            : 0.0;

        $pendingSurveyTickets = Ticket::query()->pendingSurvey()->count();

        $stats = [
            [
                'title' => 'Skor CSAT rata-rata',
                'value' => $avgCsat !== null ? number_format((float) $avgCsat, 2, ',', '.').'/4,0' : '—',
                'hint' => 'Rata-rata tiga pertanyaan (skala 4)',
                'icon' => 'fa-star',
                'color' => 'text-yellow-500',
                'bg' => 'bg-yellow-50',
            ],
            [
                'title' => 'Tiket ditutup (ada tanggal tutup)',
                'value' => number_format($closedEligible, 0, ',', '.'),
                'hint' => 'Dasar perhitungan respon survei',
                'icon' => 'fa-circle-check',
                'color' => 'text-green-500',
                'bg' => 'bg-green-50',
            ],
            [
                'title' => 'Tingkat respon survei',
                'value' => $closedEligible > 0 ? number_format($responseRate, 1, ',', '.').'%' : '—',
                'hint' => $closedEligible > 0
                    ? number_format($closedWithSurvey, 0, ',', '.').' dari '.$closedEligible.' sudah mengisi'
                    : 'Belum ada tiket yang memenuhi syarat',
                'icon' => 'fa-arrow-trend-up',
                'color' => 'text-purple-500',
                'bg' => 'bg-purple-50',
            ],
        ];

        $categoryStats = Satisfaction::query()
            ->join('tickets', 'tickets.id', '=', 'satisfactions.ticket_id')
            ->selectRaw('COALESCE(NULLIF(TRIM(tickets.category), ""), "-") as category_label')
            ->selectRaw('COUNT(*) as ticket_count')
            ->selectRaw('AVG((satisfactions.request_match_rating + satisfactions.on_time_rating + satisfactions.satisfaction_rating) / 3) as avg_rating')
            ->groupByRaw('COALESCE(NULLIF(TRIM(tickets.category), ""), "-")')
            ->orderByDesc('ticket_count')
            ->limit(12)
            ->get()
            ->map(function ($row) {
                $avg = (float) $row->avg_rating;
                $scorePct = $avg > 0 ? (int) round(($avg / 4) * 100) : 0;

                return [
                    'name' => $row->category_label,
                    'count' => (int) $row->ticket_count,
                    'score' => min(100, max(0, $scorePct)),
                ];
            });

        $recentFeedback = Satisfaction::query()
            ->with(['ticket.endUser'])
            ->latest('satisfactions.created_at')
            ->limit(6)
            ->get()
            ->map(function (Satisfaction $s) {
                $ticket = $s->ticket;
                $name = $ticket?->endUser?->name ?? $ticket?->email_end_user ?? 'Pengguna';

                return [
                    'id' => $s->id,
                    'user' => $name,
                    'rating' => round($s->avgRating(), 2),
                    'comment' => $s->feedback ? $s->feedback : 'Tidak ada komentar teks.',
                    'category' => $ticket?->category ? $ticket->category : '—',
                    'date' => $s->created_at?->diffForHumans() ?? '',
                ];
            });

        $pendingUsersCount = Employee::query()
            ->whereHas('ticketsAsEndUser', fn ($q) => $q->pendingSurvey())
            ->count();

        return view('livewire.pages.dashboard', [
            'stats' => $stats,
            'categoryStats' => $categoryStats,
            'recentFeedback' => $recentFeedback,
            'pendingSurveyTickets' => $pendingSurveyTickets,
            'pendingUsersCount' => $pendingUsersCount,
        ]);
    }
}
