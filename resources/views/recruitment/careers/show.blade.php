<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $jobPosting->title }} &mdash; Enterprise Careers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100 flex flex-col justify-between">
    <!-- Navbar -->
    <header class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('careers.index') }}" class="flex items-center space-x-3 group">
                    <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-pink-600 to-purple-600 flex items-center justify-center text-white font-extrabold text-base shadow-md group-hover:opacity-90 transition-opacity">
                        HR
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-gray-900 dark:text-white">Enterprise Careers</span>
                        <span class="block text-[10px] text-pink-600 dark:text-pink-400 font-semibold uppercase tracking-wider">&larr; Back to Openings</span>
                    </div>
                </a>
            </div>
            <div>
                <a href="#apply-form" class="text-xs font-bold px-4 py-2 rounded-lg bg-pink-600 text-white hover:bg-pink-700 transition-colors shadow-sm">Apply Now &darr;</a>
            </div>
        </div>
    </header>

    <!-- Main Content Grid -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-200 text-sm font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-4 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-200 text-xs font-semibold">
                <p class="font-bold mb-1">Please correct the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Job Details & Description -->
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded-md bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold text-xs">
                            {{ $jobPosting->department->name ?? 'General' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md bg-pink-100 dark:bg-pink-900/40 text-pink-700 dark:text-pink-300 font-bold text-xs">
                            {{ $jobPosting->employment_type }}
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">{{ $jobPosting->title }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex flex-wrap gap-4">
                        <span>📍 {{ $jobPosting->location }}</span>
                        @if($jobPosting->salary_range)
                            <span>💰 {{ $jobPosting->salary_range }}</span>
                        @endif
                        <span>👥 {{ $jobPosting->vacancies }} Vacancy(s)</span>
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 sm:p-8 border border-gray-200/80 dark:border-gray-800 shadow-sm space-y-6">
                    <div>
                        <h3 class="text-base font-bold uppercase tracking-wider text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2 mb-4">
                            Role Description & Responsibilities
                        </h3>
                        <div class="prose dark:prose-invert text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $jobPosting->description }}</div>
                    </div>

                    @if($jobPosting->requirements)
                        <div class="pt-4 border-t border-gray-100 dark:border-gray-800">
                            <h3 class="text-base font-bold uppercase tracking-wider text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2 mb-4">
                                Requirements & Qualifications
                            </h3>
                            <div class="prose dark:prose-invert text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $jobPosting->requirements }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Application Form -->
            <div id="apply-form" class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border-2 border-pink-500/80 shadow-xl sticky top-24">
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white mb-1">Apply for This Position</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">Complete the form below and attach your resume (PDF/DOC).</p>

                    <form method="POST" action="{{ route('recruitment.applications.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="job_posting_id" value="{{ $jobPosting->id }}">

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">First Name *</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Last Name *</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Phone Number *</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="e.g. +1 (555) 000-1234" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Resume / CV (PDF or DOC) *</label>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" required class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 dark:file:bg-gray-800 dark:file:text-gray-200">
                            <span class="text-[10px] text-gray-400 mt-0.5 block">Max file size: 5 MB.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">LinkedIn Profile (Optional)</label>
                            <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/username" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Portfolio / Personal Site (Optional)</label>
                            <input type="url" name="portfolio_url" value="{{ old('portfolio_url') }}" placeholder="https://github.com/username" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Cover Letter / Note (Optional)</label>
                            <textarea name="cover_letter" rows="3" placeholder="Introduce yourself or highlight relevant achievements..." class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500">{{ old('cover_letter') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-pink-600 hover:bg-pink-700 text-white font-extrabold text-sm rounded-xl shadow-lg hover:shadow-pink-500/25 transition-all">
                            Submit Application &rarr;
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 py-8 text-center text-xs text-gray-500">
        <p>&copy; {{ date('Y') }} Enterprise HRM Systems. All rights reserved. &bull; Equal Opportunity Employer</p>
    </footer>
</body>
</html>
