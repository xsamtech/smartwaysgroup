<?php

namespace App\Notifications;

use App\Models\User;
use App\Support\PasswordResetCodes;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetCode extends Notification
{
    public function __construct(public readonly string $code) {}

    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('auth_ui.reset_subject'))
            ->line(__('auth_ui.code_message', ['code' => $this->code]))
            ->line(__('auth_ui.code_expiry', ['minutes' => PasswordResetCodes::VALID_MINUTES]))
            ->action(__('auth_ui.screens.reset.title'), route('password.reset', ['email' => $notifiable->email]));
    }
}
