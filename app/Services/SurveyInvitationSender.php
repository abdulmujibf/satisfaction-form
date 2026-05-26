<?php

namespace App\Services;

use App\Mail\SurveyInvitationMail;
use App\Models\EmailLog;
use App\Models\Employee;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SurveyInvitationSender
{
    public const ELIGIBLE  = 'eligible';
    public const NO_TOKEN  = 'no_token';
    public const NO_PENDING = 'no_pending';

    /**
     * Cek apakah undangan boleh dikirim (tanpa mengirim email).
     */
    public function eligibility(Employee $employee, ?int $pendingCount = null): string
    {
        if ($employee->feedback_token === null || $employee->feedback_token === '') {
            return self::NO_TOKEN;
        }

        if ($pendingCount === null) {
            $pendingCount = $employee->ticketsAsEndUser()->pendingSurvey()->count();
        }

        if ($pendingCount === 0) {
            return self::NO_PENDING;
        }

        return self::ELIGIBLE;
    }

    /**
     * Kirim email undangan. Abaikan jika tidak eligible.
     *
     * @throws Throwable jika pengiriman mail gagal (untuk retry job)
     */
    public function send(
        Employee $employee,
        ?int $pendingCount = null,
        string $triggeredBy = EmailLog::TRIGGERED_SCHEDULER,
    ): void {
        if ($this->eligibility($employee, $pendingCount) !== self::ELIGIBLE) {
            return;
        }

        if ($pendingCount === null) {
            $pendingCount = $employee->ticketsAsEndUser()->pendingSurvey()->count();
        }

        $surveyUrl = route('feedback', ['token' => $employee->feedback_token]);

        try {
            Mail::to($employee->email)->send(
                new SurveyInvitationMail(
                    recipientName: $employee->name,
                    surveyUrl: $surveyUrl,
                    pendingTicketCount: $pendingCount,
                ),
            );

            EmailLog::create([
                'employee_id'          => $employee->id,
                'recipient_email'      => $employee->email,
                'recipient_name'       => $employee->name,
                'type'                 => EmailLog::TYPE_SURVEY,
                'status'               => EmailLog::STATUS_SENT,
                'pending_ticket_count' => $pendingCount,
                'triggered_by'         => $triggeredBy,
            ]);
        } catch (Throwable $e) {
            EmailLog::create([
                'employee_id'          => $employee->id,
                'recipient_email'      => $employee->email,
                'recipient_name'       => $employee->name,
                'type'                 => EmailLog::TYPE_SURVEY,
                'status'               => EmailLog::STATUS_FAILED,
                'error'                => $e->getMessage(),
                'pending_ticket_count' => $pendingCount,
                'triggered_by'         => $triggeredBy,
            ]);

            throw $e;
        }
    }
}
