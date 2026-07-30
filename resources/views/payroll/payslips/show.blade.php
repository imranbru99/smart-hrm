<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('payroll.payslips.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    Payslip Statement &mdash; {{ $payslip->payslip_number }}
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pay period: {{ Carbon\Carbon::create()->month((int)$payslip->month)->format('F') }} {{ $payslip->year }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="window.print()" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Print Statement
                </button>
                <a href="{{ route('payroll.payslips.downloadPdf', $payslip) }}" class="inline-flex items-center px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Download Official PDF
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Printable Payslip Container -->
    <div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-xl overflow-hidden p-8 print:shadow-none print:border-0 print:p-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b-2 border-indigo-600 pb-6 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white uppercase">Enterprise HRM Systems</h1>
                <p class="text-xs text-gray-500 mt-1">100 Innovation Way, Suite 400 &bull; Tech District &bull; www.enterprise-hrm.local</p>
                <p class="text-xs text-gray-400">Tax ID: US-HRM-2026-9988</p>
            </div>
            <div class="mt-4 sm:mt-0 text-left sm:text-right">
                <span class="inline-block px-3 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-800 dark:text-indigo-300 font-extrabold text-sm rounded-lg uppercase tracking-wider">
                    PAYSLIP STATEMENT
                </span>
                <p class="text-base font-bold text-gray-800 dark:text-gray-200 mt-2">{{ Carbon\Carbon::create()->month((int)$payslip->month)->format('F') }} {{ $payslip->year }}</p>
                <p class="text-xs font-mono text-gray-400">{{ $payslip->payslip_number }}</p>
            </div>
        </div>

        <!-- Employee Info Grid -->
        <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-6 mb-6 border border-gray-100 dark:border-gray-750 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="block text-gray-400 font-bold uppercase">Employee Name</span>
                <span class="font-bold text-gray-900 dark:text-white text-sm mt-0.5 block">{{ $payslip->employee->full_name }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Employee Code</span>
                <span class="font-mono font-bold text-gray-800 dark:text-gray-200 text-sm mt-0.5 block">{{ $payslip->employee->employee_code }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Department</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200 text-sm mt-0.5 block">{{ $payslip->employee->department->name ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Designation</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200 text-sm mt-0.5 block">{{ $payslip->employee->designation->name ?? 'N/A' }}</span>
            </div>
            <div class="pt-2 border-t border-gray-200/60 dark:border-gray-700">
                <span class="block text-gray-400 font-bold uppercase">Bank Name</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200 mt-0.5 block">{{ $payslip->employee->bank_name ?? 'N/A' }}</span>
            </div>
            <div class="pt-2 border-t border-gray-200/60 dark:border-gray-700">
                <span class="block text-gray-400 font-bold uppercase">Account Number</span>
                <span class="font-mono font-semibold text-gray-800 dark:text-gray-200 mt-0.5 block">{{ $payslip->employee->bank_account_number ?? 'N/A' }}</span>
            </div>
            <div class="pt-2 border-t border-gray-200/60 dark:border-gray-700">
                <span class="block text-gray-400 font-bold uppercase">Payment Status</span>
                <span class="font-bold {{ $payslip->payment_status === 'Paid' ? 'text-emerald-600' : 'text-amber-500' }} mt-0.5 block uppercase">{{ $payslip->payment_status }}</span>
            </div>
            <div class="pt-2 border-t border-gray-200/60 dark:border-gray-700">
                <span class="block text-gray-400 font-bold uppercase">Attendance Summary</span>
                <span class="font-mono font-semibold text-gray-800 dark:text-gray-200 mt-0.5 block">Pr: {{ $payslip->present_days }}d | Lv: {{ $payslip->leave_days }}d | LOP: {{ $payslip->absent_days }}d</span>
            </div>
        </div>

        <!-- Earnings vs Deductions Table -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Earnings -->
            <div class="border border-emerald-200 dark:border-emerald-900/40 rounded-xl overflow-hidden">
                <div class="bg-emerald-500 text-white font-bold text-xs uppercase px-4 py-2.5 flex justify-between">
                    <span>Earnings & Allowances</span>
                    <span>Amount ($)</span>
                </div>
                <div class="p-4 space-y-3 text-sm divide-y divide-gray-100 dark:divide-gray-800">
                    <div class="flex justify-between font-semibold text-gray-800 dark:text-gray-200">
                        <span>Basic Salary</span>
                        <span class="font-mono">${{ number_format($payslip->basic_salary, 2) }}</span>
                    </div>
                    @if($payslip->total_allowances > 0)
                        <div class="flex justify-between text-gray-600 dark:text-gray-400 pt-2">
                            <span>Consolidated Allowances (HRA, Medical, Transport)</span>
                            <span class="font-mono text-emerald-600 font-semibold">+${{ number_format($payslip->total_allowances, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-extrabold text-gray-900 dark:text-white pt-3 border-t border-emerald-200 dark:border-emerald-800">
                        <span>Total Gross Earnings</span>
                        <span class="font-mono text-base">${{ number_format($payslip->basic_salary + $payslip->total_allowances, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Deductions -->
            <div class="border border-rose-200 dark:border-rose-900/40 rounded-xl overflow-hidden">
                <div class="bg-rose-600 text-white font-bold text-xs uppercase px-4 py-2.5 flex justify-between">
                    <span>Deductions & LOP</span>
                    <span>Amount ($)</span>
                </div>
                <div class="p-4 space-y-3 text-sm divide-y divide-gray-100 dark:divide-gray-800">
                    @if($payslip->total_deductions > 0)
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Standard Deductions (Tax, Provident Fund)</span>
                            <span class="font-mono text-rose-600 font-semibold">-${{ number_format($payslip->total_deductions, 2) }}</span>
                        </div>
                    @else
                        <div class="flex justify-between text-gray-400 italic">
                            <span>Standard Deductions</span>
                            <span class="font-mono">$0.00</span>
                        </div>
                    @endif
                    @if($payslip->loss_of_pay_deduction > 0)
                        <div class="flex justify-between text-gray-700 dark:text-gray-300 pt-2">
                            <span>Loss of Pay (LOP) &mdash; {{ $payslip->absent_days }} Absent Days</span>
                            <span class="font-mono text-rose-600 font-bold">-${{ number_format($payslip->loss_of_pay_deduction, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-extrabold text-gray-900 dark:text-white pt-3 border-t border-rose-200 dark:border-rose-800">
                        <span>Total Deductions</span>
                        <span class="font-mono text-base text-rose-600">-${{ number_format($payslip->total_deductions + $payslip->loss_of_pay_deduction, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Net Payable Banner -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between shadow-lg mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-200">Net Salary Payable</span>
                <p class="text-sm mt-0.5 text-indigo-100 font-light">Direct deposit via {{ $payslip->payment_method }}</p>
            </div>
            <div class="mt-4 sm:mt-0 text-center sm:text-right">
                <span class="text-3xl sm:text-4xl font-extrabold font-mono tracking-tight">${{ number_format($payslip->net_payable, 2) }}</span>
                <span class="block text-[11px] text-indigo-200 mt-1 uppercase">United States Dollars</span>
            </div>
        </div>

        <!-- Footer Signatures -->
        <div class="grid grid-cols-2 gap-12 pt-12 border-t border-gray-200 dark:border-gray-800 text-center text-xs text-gray-500">
            <div>
                <div class="w-40 mx-auto border-b border-gray-400 pb-2 mb-1"></div>
                <span class="font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Employee Signature</span>
                <p class="text-[10px] text-gray-400 mt-0.5">I acknowledge receipt of the above salary.</p>
            </div>
            <div>
                <div class="w-40 mx-auto border-b border-gray-400 pb-2 mb-1">
                    <span class="font-bold text-indigo-600 dark:text-indigo-400 italic">Enterprise HRM Auth</span>
                </div>
                <span class="font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Authorized Manager / HR</span>
                <p class="text-[10px] text-gray-400 mt-0.5">This is a system generated statement.</p>
            </div>
        </div>
    </div>
</x-app-layout>
