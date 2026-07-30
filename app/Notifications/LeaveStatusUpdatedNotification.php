<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\LeaveRequest;

class LeaveStatusUpdatedNotification extends Notification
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
            'title'   => "Leave Request {$this->leaveRequest->status}",
            'message' => "Your leave request for {$this->leaveRequest->days} day(s) of {$this->leaveRequest->leaveType->name} has been {$this->leaveRequest->status}.",
            'link'    => route('leaves.index'),
            'type'    => 'leave_status',
        ];
    }
}
