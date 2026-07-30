<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Employee Salary Structures
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Assign basic pay, recurring allowances, and tax/PF deductions for active employees.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('payroll.runs.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    View Payroll Runs &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Basic Salary</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Allowances</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Deductions</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Net Salary</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
            </x-slot>
            <x-slot name="body">
                @forelse($employees as $emp)
                    @php
                        $struct = $emp->salaryStructure;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 rounded-xl bg-emerald-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <a href="{{ route('employees.show', $emp) }}" class="font-bold text-gray-900 dark:text-white hover:text-emerald-600 text-sm block">
                                        {{ $emp->full_name }}
                                    </a>
                                    <span class="text-[11px] text-gray-400 font-mono">{{ $emp->employee_code }} &bull; {{ $emp->designation->name ?? '' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold text-gray-900 dark:text-white text-sm">
                            ${{ $struct ? number_format($struct->basic_salary, 2) : '0.00' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-semibold text-emerald-600 dark:text-emerald-400 text-sm">
                            +${{ $struct ? number_format($struct->total_allowances, 2) : '0.00' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-semibold text-rose-600 dark:text-rose-400 text-sm">
                            -${{ $struct ? number_format($struct->total_deductions, 2) : '0.00' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-extrabold text-indigo-600 dark:text-indigo-400 text-base">
                            ${{ $struct ? number_format($struct->net_salary, 2) : '0.00' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($struct && $struct->is_active)
                                <x-badge variant="success" size="xs">Configured</x-badge>
                            @else
                                <x-badge variant="warning" size="xs">Unassigned / Inactive</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <button @click="$dispatch('open-modal', 'edit-struct-modal-{{ $emp->id }}')" class="px-3 py-1 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:hover:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-lg font-bold text-xs transition-colors">
                                {{ $struct ? 'Edit Structure' : 'Assign Structure' }}
                            </button>
                        </td>
                    </tr>

                    <!-- Assign / Edit Modal -->
                    <x-modal name="edit-struct-modal-{{ $emp->id }}" maxWidth="md">
                        <form method="POST" action="{{ route('payroll.structures.update', $emp) }}" class="p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Salary Structure: {{ $emp->full_name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 font-mono">{{ $emp->employee_code }} &bull; {{ $emp->designation->name ?? '' }}</p>

                            <div class="space-y-4">
                                <x-input label="Monthly Basic Salary ($) *" type="number" step="0.01" name="basic_salary" value="{{ old('basic_salary', $struct?->basic_salary ?? '0.00') }}" required />

                                <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-600 pt-2 border-t border-gray-100 dark:border-gray-700">Monthly Allowances (Earnings)</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <x-input label="House Rent (HRA)" type="number" step="0.01" name="house_rent_allowance" value="{{ old('house_rent_allowance', $struct?->house_rent_allowance ?? '0.00') }}" />
                                    <x-input label="Medical Allowance" type="number" step="0.01" name="medical_allowance" value="{{ old('medical_allowance', $struct?->medical_allowance ?? '0.00') }}" />
                                    <x-input label="Transport Allowance" type="number" step="0.01" name="transport_allowance" value="{{ old('transport_allowance', $struct?->transport_allowance ?? '0.00') }}" />
                                    <x-input label="Other Allowances" type="number" step="0.01" name="other_allowance" value="{{ old('other_allowance', $struct?->other_allowance ?? '0.00') }}" />
                                </div>

                                <h4 class="text-xs font-bold uppercase tracking-wider text-rose-600 pt-2 border-t border-gray-100 dark:border-gray-700">Monthly Deductions</h4>
                                <div class="grid grid-cols-3 gap-3">
                                    <x-input label="Tax Deduction" type="number" step="0.01" name="tax_deduction" value="{{ old('tax_deduction', $struct?->tax_deduction ?? '0.00') }}" />
                                    <x-input label="Provident Fund (PF)" type="number" step="0.01" name="provident_fund" value="{{ old('provident_fund', $struct?->provident_fund ?? '0.00') }}" />
                                    <x-input label="Other Deductions" type="number" step="0.01" name="other_deduction" value="{{ old('other_deduction', $struct?->other_deduction ?? '0.00') }}" />
                                </div>

                                <div class="grid grid-cols-2 gap-4 pt-2 border-t border-gray-100 dark:border-gray-700">
                                    <x-input label="Effective Date" type="date" name="effective_date" value="{{ old('effective_date', $struct?->effective_date?->format('Y-m-d') ?? date('Y-m-d')) }}" />
                                    <div class="pt-6">
                                        <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $struct?->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                            <span class="font-bold">Active Salary Structure</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                <x-button type="submit" variant="primary" class="bg-emerald-600 hover:bg-emerald-700">Save Structure</x-button>
                            </div>
                        </form>
                    </x-modal>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">No active employees found in the directory.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $employees->links() }}</div>
</x-app-layout>
