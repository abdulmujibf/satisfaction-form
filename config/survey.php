<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Jadwal undangan survei otomatis
    |--------------------------------------------------------------------------
    |
    | Jika true, scheduler akan menjalankan `survey:queue-invitations --all`
    | setiap Senin pukul 09:00 (Asia/Jakarta). Pastikan queue worker berjalan
    | dan QUEUE_CONNECTION mendukung antrian (mis. database).
    |
    */
    'schedule_invites' => (bool) env('SURVEY_INVITE_SCHEDULE_ENABLED', false),

];
