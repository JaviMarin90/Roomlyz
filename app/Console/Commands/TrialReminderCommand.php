<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Services\AuditService;
use App\Services\BrevoService;
use Illuminate\Console\Command;

class TrialReminderCommand extends Command
{
    protected $signature = 'trial:reminder';

    protected $description = 'Envía un email recordatorio a los hoteles cuyo trial termina en 2-3 días.';

    public function handle(BrevoService $brevo): int
    {
        $hotels = Hotel::query()
            ->where('estado', 'demo')
            ->whereNotNull('demo_expires_at')
            ->whereNull('trial_reminder_sent_at')
            ->whereBetween('demo_expires_at', [now()->addDays(2), now()->addDays(4)])
            ->get();

        if ($hotels->isEmpty()) {
            $this->info('Sin recordatorios pendientes.');
            return self::SUCCESS;
        }

        $sent = 0;
        foreach ($hotels as $hotel) {
            $owner = $hotel->users()->first();
            if (! $owner) {
                continue;
            }

            $email = $owner->email ?? null;
            if (! $email) {
                continue;
            }

            $locale = $owner->idioma_panel ?? config('roomlyz.default_locale', 'es');
            app()->setLocale($locale);

            $daysLeft = max(1, (int) round(now()->diffInHours($hotel->demo_expires_at, false) / 24));

            $subject = __('emails.trial_reminder_subject', ['days' => $daysLeft]);
            $html = view('emails.trial-reminder', [
                'hotel' => $hotel,
                'owner' => $owner,
                'daysLeft' => $daysLeft,
                'panelUrl' => 'https://panel.roomlyz.com/billing',
                'webUrl' => 'https://'.$hotel->dominio_original,
            ])->render();

            $ok = $brevo->send(
                ['email' => $email, 'name' => $owner->nombre ?: $hotel->nombre],
                $subject,
                $html,
            );

            if ($ok) {
                $hotel->update(['trial_reminder_sent_at' => now()]);
                AuditService::log('trial.reminder.sent', $hotel->id, null, ['days_left' => $daysLeft]);
                $sent++;
            }
        }

        $this->info("Recordatorios enviados: {$sent}/".$hotels->count());
        return self::SUCCESS;
    }
}
