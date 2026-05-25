<?php

namespace App\Console\Commands;

use App\Jobs\SendSurveyInvitationJob;
use App\Models\Employee;
use App\Services\SurveyInvitationSender;
use Illuminate\Console\Command;

class QueueSurveyInvitationsCommand extends Command
{
    protected $signature = 'survey:queue-invitations
                            {--all : Masukkan ke antrian undangan untuk semua karyawan yang punya tiket survei tertunda}';

    protected $description = 'Antrekan pengiriman email undangan survei kepuasan (per karyawan)';

    public function handle(SurveyInvitationSender $sender): int
    {
        if (! $this->option('all')) {
            $this->components->warn('Tambahkan --all untuk mengantre undangan bagi semua karyawan yang relevan.');

            return self::FAILURE;
        }

        $employees = Employee::query()
            ->whereHas('ticketsAsEndUser', fn ($q) => $q->pendingSurvey())
            ->withCount([
                'ticketsAsEndUser as pending_survey_count' => fn ($q) => $q->pendingSurvey(),
            ])
            ->orderBy('name')
            ->get();

        $queued = 0;

        foreach ($employees as $employee) {
            $pending = (int) $employee->pending_survey_count;

            if ($sender->eligibility($employee, $pending) !== SurveyInvitationSender::ELIGIBLE) {
                continue;
            }

            SendSurveyInvitationJob::dispatch($employee->id);
            $queued++;
        }

        $this->components->info("{$queued} tugas pengiriman undangan dimasukkan ke antrian.");

        return self::SUCCESS;
    }
}
