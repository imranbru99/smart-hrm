<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Careers & Openings &mdash; Enterprise HRM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100 flex flex-col justify-between">
    <!-- Navbar -->
    <header class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-pink-600 to-purple-600 flex items-center justify-center text-white font-extrabold text-base shadow-md">
                    HR
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-gray-900 dark:text-white">Enterprise Careers</span>
                    <span class="block text-[10px] text-pink-600 dark:text-pink-400 font-semibold uppercase tracking-wider">Join Our Innovation Team</span>
                </div>
            </div>
            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 transition-colors">&larr; Back to HR Portal</a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-pink-600 text-white hover:bg-pink-700 transition-colors shadow-sm">Employee Login &rarr;</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-950 py-16 px-4 border-b border-gray-200 dark:border-gray-800 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-pink-100 dark:bg-pink-900/40 text-pink-700 dark:text-pink-300 font-extrabold text-xs uppercase tracking-wider">
                🚀 We Are Hiring!
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                Build the Future of Enterprise Tech With Us
            </h1>
            <p class="text-base text-gray-600 dark:text-gray-400 max-w-2xl mx-auto font-light leading-relaxed">
                Explore open requisitions across engineering, product, human resources, and operations. We offer competitive compensation, comprehensive healthcare, and flexible working arrangements.
            </p>
        </div>
    </section>

    <!-- Open Jobs List -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                💼 Open Requisitions
                <span class="px-2.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 font-extrabold text-xs">
                    {{ $jobs->count() }} Available
                </span>
            </h2>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-200 text-sm font-semibold flex items-center justify-between">
                <span>✓ {{ session('success') }}</span>
            </div>
        @endif

        <div class="space-y-4">
            @forelse($jobs as $job)
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold text-xs">
                                {{ $job->department->name ?? 'General' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 font-bold text-xs">
                                {{ $job->employment_type }}
                            </span>
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-white group-hover:text-pink-600 transition-colors">
                            <a href="{{ route('careers.show', $job) }}">{{ $job->title }}</a>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-4 pt-1">
                            <span>📍 {{ $job->location }}</span>
                            @if($job->salary_range)
                                <span>💰 {{ $job->salary_range }}</span>
                            @endif
                            <span>👥 {{ $job->vacancies }} Vacancy(s)</span>
                        </p>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('careers.show', $job) }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gray-900 hover:bg-pink-600 dark:bg-white dark:hover:bg-pink-500 text-white dark:text-gray-900 font-extrabold text-sm transition-colors shadow-sm">
                            Apply Now &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-12 text-center border border-gray-200 dark:border-gray-800">
                    <p class="text-base font-bold text-gray-700 dark:text-gray-300">No open requisitions at the moment.</p>
                    <p class="text-xs text-gray-400 mt-1">Please check back soon for future opportunities!</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 py-8 text-center text-xs text-gray-500">
        <p>&copy; {{ date('Y') }} Enterprise HRM Systems. All rights reserved. &bull; Equal Opportunity Employer</p>
    </footer>
</body>
</html>
