<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Kutia\Larafirebase\Messages\FirebaseMessage;

class FirebasePushNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

     protected string $title;
     protected string $message;
     protected array $fcmTokens;
     protected array $data;

    public function __construct($title,$message, $fcmTokens = [], $data = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->fcmTokens = $fcmTokens;
        $this->$data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['firebase','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        // return [
        //     "title" => $this->notifyData['title'],
        //     "message" => $this->notifyData['body'],
        //     "image" => $this->notifyData['data']['image'],
        //     "type" => $this->notifyData['data']['type'],
        //     "id" => $this->notifyData['data']['id'],
        // ];

        return [

            'title' => $this->title,
            'message' => $this->message,
            'image' => $this->data['image'],
            'type' => $this->data['type'],
            'id' => $this->data['id']
        ];
    }

    public function toFirebase(object $notifiable): FirebaseMessage {

                return (new FirebaseMessage)
                    ->withTitle($this->title)
                    ->withBody($this->message)
                    ->withImage($this->data['image'])
                    ->withPriority('high')
                    ->asNotification($this->fcmTokens);
    }
}
