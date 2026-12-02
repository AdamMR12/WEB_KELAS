<?php

namespace App\Notifications;

use App\Models\PiketSwapRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SwapRequestReceived extends Notification
{
    use Queueable;

    public function __construct(private readonly PiketSwapRequest $swapRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $requester = $this->swapRequest->requester;
        $requesterPiket = $this->swapRequest->requesterPiket;

        return [
            'message' => $requester->name.' bertukar jadwal denganmu (disetujui ketua kelas).',
            'requester_name' => $requester->name,
            'requester_day' => $requesterPiket->hari,
            'requester_task' => $requesterPiket->tugas,
            'swap_request_id' => $this->swapRequest->getKey(),
        ];
    }
}
