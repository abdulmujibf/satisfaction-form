<?php

namespace App\Services;

use App\Mail\SurveyInvitationMail;
use App\Models\Employee;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SurveyInvitationSender
{
    public const ELIGIBLE = 'eligible';

    public const NO_TOKEN = 'no_token';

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
    public function send(Employee $employee, ?int $pendingCount = null): void
    {
        if ($this->eligibility($employee, $pendingCount) !== self::ELIGIBLE) {
            return;
        }

        if ($pendingCount === null) {
            $pendingCount = $employee->ticketsAsEndUser()->pendingSurvey()->count();
        }

        $surveyUrl = route('feedback', ['token' => $employee->feedback_token]);

        Mail::to($employee->email)->send(
            new SurveyInvitationMail(
                recipientName: $employee->name,
                surveyUrl: $surveyUrl,
                pendingTicketCount: $pendingCount,
            ),
        );
    }
}
