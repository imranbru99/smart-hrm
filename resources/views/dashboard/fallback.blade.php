<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            System Welcome
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl p-8 text-center space-y-4 border border-gray-200 dark:border-gray-700">
                <div class="h-16 w-16 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center text-3xl mx-auto font-bold">
                    🏛
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Welcome to the Enterprise HRMS</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 max-w-md mx-auto">Your user account is logged in. If you are an employee or administrator, please navigate to the system modules using the navigation menu or contact HR to link your employee profile.</p>
                <div class="pt-4 flex justify-center space-x-4">
                    <a href="{{ route('employees.index') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 shadow-md transition-all">Go to Employee Directory &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
