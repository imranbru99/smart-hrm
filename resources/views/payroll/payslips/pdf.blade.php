<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payslip->payslip_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 20px; font-size: 12px; }
        .header { width: 100%; border-bottom: 2px solid #4F46E5; padding-bottom: 15px; margin-bottom: 20px; }
        .header-table { width: 100%; }
        .company-title { font-size: 20px; font-weight: bold; color: #111; text-transform: uppercase; margin: 0; }
        .company-sub { font-size: 10px; color: #666; margin: 3px 0 0 0; }
        .badge { background-color: #EEF2FF; color: #3730A3; padding: 4px 8px; font-weight: bold; font-size: 11px; border-radius: 4px; text-transform: uppercase; }
        .info-table { width: 100%; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; margin-bottom: 20px; padding: 10px; }
        .info-table td { padding: 5px; font-size: 11px; }
        .label { color: #64748B; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .val { font-weight: bold; color: #0F172A; }
        .grid-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .grid-table th { background-color: #F1F5F9; color: #334155; text-align: left; padding: 8px; font-size: 11px; border: 1px solid #E2E8F0; }
        .grid-table td { padding: 8px; border: 1px solid #E2E8F0; font-size: 11px; vertical-align: top; }
        .section-title { background-color: #4F46E5; color: #fff; padding: 6px 10px; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        .section-title-red { background-color: #E11D48; color: #fff; padding: 6px 10px; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        .amount { text-align: right; font-family: monospace; font-weight: bold; }
        .net-banner { width: 100%; background-color: #4F46E5; color: #ffffff; padding: 15px; border-radius: 6px; margin-bottom: 30px; }
        .net-table { width: 100%; color: #fff; }
        .net-amount { font-size: 24px; font-weight: bold; text-align: right; font-family: monospace; }
        .footer-table { width: 100%; margin-top: 40px; text-align: center; font-size: 10px; color: #64748B; }
        .sig-line { width: 150px; border-bottom: 1px solid #94A3B8; margin: 0 auto 5px auto; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <h1 class="company-title">Enterprise HRM Systems</h1>
                    <p class="company-sub">100 Innovation Way, Suite 400 &bull; Tech District &bull; Tax ID: US-HRM-2026-9988</p>
                </td>
                <td style="text-align: right;">
                    <span class="badge">Payslip Statement</span>
                    <p style="font-size: 14px; font-weight: bold; margin: 5px 0 0 0;">{{ Carbon\Carbon::create()->month((int)$payslip->month)->format('F') }} {{ $payslip->year }}</p>
                    <p style="font-size: 10px; color: #666; font-family: monospace; margin: 2px 0 0 0;">{{ $payslip->payslip_number }}</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td width="25%"><span class="label">Employee Name</span><br><span class="val">{{ $payslip->employee->full_name }}</span></td>
            <td width="25%"><span class="label">Employee Code</span><br><span class="val">{{ $payslip->employee->employee_code }}</span></td>
            <td width="25%"><span class="label">Department</span><br><span class="val">{{ $payslip->employee->department->name ?? 'N/A' }}</span></td>
            <td width="25%"><span class="label">Designation</span><br><span class="val">{{ $payslip->employee->designation->name ?? 'N/A' }}</span></td>
        </tr>
        <tr>
            <td><span class="label">Bank Name</span><br><span class="val">{{ $payslip->employee->bank_name ?? 'N/A' }}</span></td>
            <td><span class="label">Account Number</span><br><span class="val">{{ $payslip->employee->bank_account_number ?? 'N/A' }}</span></td>
            <td><span class="label">Payment Status</span><br><span class="val" style="color: {{ $payslip->payment_status === 'Paid' ? '#059669' : '#D97706' }}; uppercase">{{ $payslip->payment_status }}</span></td>
            <td><span class="label">Attendance Summary</span><br><span class="val">Pr: {{ $payslip->present_days }}d | Lv: {{ $payslip->leave_days }}d | LOP: {{ $payslip->absent_days }}d</span></td>
        </tr>
    </table>

    <table class="grid-table">
        <tr>
            <th width="50%" style="padding: 0; border: none;">
                <div class="section-title">Earnings & Allowances</div>
            </th>
            <th width="50%" style="padding: 0; border: none;">
                <div class="section-title-red">Deductions & LOP</div>
            </th>
        </tr>
        <tr>
            <td style="padding: 0; border: none; padding-right: 5px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="border-bottom: 1px solid #E2E8F0; padding: 8px;">Basic Salary</td>
                        <td class="amount" style="border-bottom: 1px solid #E2E8F0; padding: 8px;">${{ number_format($payslip->basic_salary, 2) }}</td>
                    </tr>
                    @if($payslip->total_allowances > 0)
                    <tr>
                        <td style="border-bottom: 1px solid #E2E8F0; padding: 8px;">Consolidated Allowances</td>
                        <td class="amount" style="border-bottom: 1px solid #E2E8F0; padding: 8px; color: #059669;">+${{ number_format($payslip->total_allowances, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 8px; font-weight: bold; background-color: #F8FAFC;">Total Gross Pay</td>
                        <td class="amount" style="padding: 8px; font-weight: bold; background-color: #F8FAFC;">${{ number_format($payslip->basic_salary + $payslip->total_allowances, 2) }}</td>
                    </tr>
                </table>
            </td>
            <td style="padding: 0; border: none; padding-left: 5px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="border-bottom: 1px solid #E2E8F0; padding: 8px;">Standard Deductions (Tax, PF)</td>
                        <td class="amount" style="border-bottom: 1px solid #E2E8F0; padding: 8px; color: #E11D48;">-${{ number_format($payslip->total_deductions, 2) }}</td>
                    </tr>
                    @if($payslip->loss_of_pay_deduction > 0)
                    <tr>
                        <td style="border-bottom: 1px solid #E2E8F0; padding: 8px;">Loss of Pay ({{ $payslip->absent_days }} Days)</td>
                        <td class="amount" style="border-bottom: 1px solid #E2E8F0; padding: 8px; color: #E11D48;">-${{ number_format($payslip->loss_of_pay_deduction, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 8px; font-weight: bold; background-color: #F8FAFC;">Total Deductions</td>
                        <td class="amount" style="padding: 8px; font-weight: bold; background-color: #F8FAFC; color: #E11D48;">-${{ number_format($payslip->total_deductions + $payslip->loss_of_pay_deduction, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="net-banner">
        <table class="net-table">
            <tr>
                <td>
                    <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; color: #E0E7FF;">Net Salary Payable</span><br>
                    <span style="font-size: 12px; margin-top: 2px;">Direct deposit via {{ $payslip->payment_method }}</span>
                </td>
                <td class="net-amount">
                    ${{ number_format($payslip->net_payable, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <table class="footer-table">
        <tr>
            <td width="50%">
                <div class="sig-line"></div>
                <span style="font-weight: bold; text-transform: uppercase;">Employee Signature</span><br>
                <span>I acknowledge receipt of the above salary.</span>
            </td>
            <td width="50%">
                <div class="sig-line" style="border-bottom: none; font-weight: bold; font-style: italic; color: #4F46E5;">Enterprise HRM Auth</div>
                <span style="font-weight: bold; text-transform: uppercase;">Authorized Manager / HR</span><br>
                <span>This is a system generated statement.</span>
            </td>
        </tr>
    </table>
</body>
</html>
