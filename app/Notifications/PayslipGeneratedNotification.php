<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Payslip;

class PayslipGeneratedNotification extends Notification
{
    use Queueable;

    public $payslip;

    public function __construct(Payslip $payslip)
    {
        $this->payslip = $payslip;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $monthName = date('F', mktime(0, 0, 0, $this->payslip->month, 10));
        return [
            'title'   => 'New Payslip Generated',
            'message' => "Your payslip for {$monthName} {$this->payslip->year} (Net Pay: \${$this->payslip->net_salary}) has been published.",
            'link'    => route('payroll.payslips.show', $this->payslip),
            'type'    => 'payslip_generated',
        ];
    }
}
