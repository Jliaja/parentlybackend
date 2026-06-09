<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct($message)
    {
        // FIX DISINI: Pake method toArray() bawaan Eloquent biar rapi, atau parsing manual jika berupa objek biasa
        if (is_object($message) && method_exists($message, 'toArray')) {
            $this->message = $message->toArray();
        } else {
            $this->message = (array) $message;
        }
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        // Sekarang dijamin konsultasi_id keluar angkanya, ga bakal null lagi!
        \Log::info("BROADCAST CHAT", [
            'konsultasi_id' => $this->message['konsultasi_id']
        ]);

        return [
            new Channel('chat.' . $this->message['konsultasi_id']),
        ];
    }

    /**
     * Nama event yang bakal di-listen / didengerin sama Flutter
     */
    public function broadcastAs(): string
    {
        return 'PesanBaru';
    }

    public function broadcastWith(): array
    {
        \Log::info('MESSAGE BROADCAST', [
            'message' => $this->message
        ]);

        return [
            'message' => $this->message,
        ];
    }
}