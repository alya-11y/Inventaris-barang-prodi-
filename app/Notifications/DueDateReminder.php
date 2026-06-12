<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DueDateReminder extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $peminjaman)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $config = config('notifications');

        return (new MailMessage)
            ->subject($config['email_subject'])
            ->greeting(str_replace(':name', $notifiable->name, $config['email_greeting']))
            ->lines(array_map(function ($line) {
                return str_replace(
                    [':barang', ':pinjam', ':kembali'],
                    [
                        $this->peminjaman->barang->nama_barang,
                        $this->peminjaman->tanggal_pinjam->format('d M Y'),
                        $this->peminjaman->tanggal_kembali->format('d M Y')
                    ],
                    $line
                );
            }, $config['email_lines']))
            ->action($config['email_action'], url($config['email_action_url']));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
