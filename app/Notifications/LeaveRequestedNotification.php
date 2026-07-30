<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\LeaveRequest;

class LeaveRequestedNotification extends Notification
{
    use Queueable;

    public $leaveRequest;

    public function __construct(LeaveRequest $leaveRequest)
    {
        $this->leaveRequest = $leaveRequest;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => 'New Leave Request',
            'message' => "{$this->leaveRequest->employee->full_name} requested {$this->leaveRequest->days} day(s) of {$this->leaveRequest->leaveType->name}.",
            'link'    => route('leaves.index'),
            'type'    => 'leave_request',
        ];
    }
}
