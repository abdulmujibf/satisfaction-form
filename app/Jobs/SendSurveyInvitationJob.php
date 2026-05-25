<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Services\SurveyInvitationSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSurveyInvitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300];

    public function __construct(public int $employeeId) {}

    public function handle(SurveyInvitationSender $sender): void
    {
        $employee = Employee::query()->find($this->employeeId);

        if ($employee === null) {
            return;
        }

        $sender->send($employee);
    }
}
