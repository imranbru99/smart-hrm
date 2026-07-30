<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceRegularizationController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\SalaryStructureController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\AppraisalCycleController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CompanyAssetController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BiometricDeviceController;
use App\Http\Controllers\Api\BiometricSyncController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Hardware Biometric & RFID Push SDK Endpoint (Exempt from CSRF for hardware scanners)
Route::post('/api/biometric/push', [BiometricSyncController::class, 'pushLogs'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('api.biometric.push');

// Public Careers Portal (No Auth Required)
Route::get('/careers', [JobPostingController::class, 'publicIndex'])->name('careers.index');
Route::get('/careers/{jobPosting}', [JobPostingController::class, 'publicShow'])->name('careers.show');
Route::post('/careers/apply', [JobApplicationController::class, 'store'])->name('recruitment.applications.store');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Module 9: Device-Based Biometric / RFID Attendance System
    Route::get('/attendance/devices', [BiometricDeviceController::class, 'index'])->name('attendance.devices.index');
    Route::post('/attendance/devices', [BiometricDeviceController::class, 'store'])->name('attendance.devices.store');
    Route::put('/attendance/devices/{device}', [BiometricDeviceController::class, 'update'])->name('attendance.devices.update');
    Route::delete('/attendance/devices/{device}', [BiometricDeviceController::class, 'destroy'])->name('attendance.devices.destroy');
    Route::post('/attendance/devices/upload-logs', [BiometricDeviceController::class, 'uploadLogs'])->name('attendance.devices.uploadLogs');
    Route::post('/attendance/devices/sync-process', [BiometricDeviceController::class, 'syncAndProcess'])->name('attendance.devices.syncAndProcess');

    // Module 9: Notifications, Announcements & Assets
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::resource('announcements', AnnouncementController::class)->names('announcements')->except(['create', 'edit', 'show']);
    Route::resource('assets', CompanyAssetController::class)->names('assets')->except(['create', 'edit', 'show']);
    Route::put('/assets/{asset}/allocate', [CompanyAssetController::class, 'allocate'])->name('assets.allocate');
    Route::put('/assets/{asset}/return', [CompanyAssetController::class, 'returnAsset'])->name('assets.returnAsset');

    // Module 8: System-Wide Reports & Analytics Hub
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Module 1: Roles & Access Control
    Route::resource('roles', RoleController::class)->except(['show', 'create', 'edit']);

    // Module 2: Organization Setup (Departments, Designations, Branches)
    Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
    Route::post('/organization/branches', [OrganizationController::class, 'storeBranch'])->name('organization.branches.store');
    Route::put('/organization/branches/{branch}', [OrganizationController::class, 'updateBranch'])->name('organization.branches.update');
    Route::delete('/organization/branches/{branch}', [OrganizationController::class, 'destroyBranch'])->name('organization.branches.destroy');
    Route::post('/organization/departments', [OrganizationController::class, 'storeDepartment'])->name('organization.departments.store');
    Route::put('/organization/departments/{department}', [OrganizationController::class, 'updateDepartment'])->name('organization.departments.update');
    Route::delete('/organization/departments/{department}', [OrganizationController::class, 'destroyDepartment'])->name('organization.departments.destroy');
    Route::post('/organization/designations', [OrganizationController::class, 'storeDesignation'])->name('organization.designations.store');
    Route::put('/organization/designations/{designation}', [OrganizationController::class, 'updateDesignation'])->name('organization.designations.update');
    Route::delete('/organization/designations/{designation}', [OrganizationController::class, 'destroyDesignation'])->name('organization.designations.destroy');

    // Module 2: Employee Directory & Profiles
    Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
    Route::post('/employees/import', [EmployeeController::class, 'import'])->name('employees.import');
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/{employee}/documents', [EmployeeDocumentController::class, 'store'])->name('employees.documents.store');
    Route::delete('/employees/{employee}/documents/{document}', [EmployeeDocumentController::class, 'destroy'])->name('employees.documents.destroy');

    // Module 3: Attendance Management & Regularization
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance/regularizations', [AttendanceRegularizationController::class, 'index'])->name('attendance.regularizations.index');
    Route::post('/attendance/regularizations', [AttendanceRegularizationController::class, 'store'])->name('attendance.regularizations.store');
    Route::put('/attendance/regularizations/{regularization}/status', [AttendanceRegularizationController::class, 'updateStatus'])->name('attendance.regularizations.updateStatus');

    // Module 4: Leave Management & Approvals
    Route::resource('leaves/types', LeaveTypeController::class)->names('leaves.types')->except(['show', 'create', 'edit']);
    Route::get('/leaves', [LeaveRequestController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::put('/leaves/{leaveRequest}/status', [LeaveRequestController::class, 'updateStatus'])->name('leaves.updateStatus');

    // Module 5: Payroll Management & Payslips
    Route::get('/payroll/structures', [SalaryStructureController::class, 'index'])->name('payroll.structures.index');
    Route::put('/payroll/structures/{employee}', [SalaryStructureController::class, 'update'])->name('payroll.structures.update');
    Route::resource('payroll/runs', PayrollRunController::class)->names('payroll.runs')->except(['edit', 'update']);
    Route::put('/payroll/runs/{payrollRun}/status', [PayrollRunController::class, 'updateStatus'])->name('payroll.runs.updateStatus');
    Route::get('/payroll/payslips', [PayslipController::class, 'index'])->name('payroll.payslips.index');
    Route::get('/payroll/payslips/{payslip}', [PayslipController::class, 'show'])->name('payroll.payslips.show');
    Route::get('/payroll/payslips/{payslip}/pdf', [PayslipController::class, 'downloadPdf'])->name('payroll.payslips.downloadPdf');
    Route::get('/payroll/runs/{payrollRun}/export-excel', [PayslipController::class, 'exportExcel'])->name('payroll.payslips.exportExcel');

    // Module 6: Recruitment / ATS
    Route::resource('recruitment/postings', JobPostingController::class)->names('recruitment.postings');
    Route::resource('recruitment/applications', JobApplicationController::class)->names('recruitment.applications')->except(['create', 'edit', 'store']);
    Route::put('/recruitment/applications/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('recruitment.applications.updateStatus');
    Route::put('/recruitment/applications/{application}/notes', [JobApplicationController::class, 'updateNotes'])->name('recruitment.applications.updateNotes');
    Route::post('/recruitment/applications/{application}/interviews', [InterviewController::class, 'store'])->name('recruitment.applications.interviews.store');
    Route::put('/recruitment/interviews/{interview}', [InterviewController::class, 'update'])->name('recruitment.interviews.update');
    Route::delete('/recruitment/interviews/{interview}', [InterviewController::class, 'destroy'])->name('recruitment.interviews.destroy');

    // Module 7: Performance Management (360 Appraisals, OKRs, KPIs)
    Route::resource('performance/cycles', AppraisalCycleController::class)->names('performance.cycles')->except(['create', 'edit', 'show']);
    Route::resource('performance/goals', GoalController::class)->names('performance.goals')->except(['create', 'edit', 'show']);
    Route::resource('performance/reviews', PerformanceReviewController::class)->names('performance.reviews')->except(['create', 'edit']);
    Route::put('/performance/reviews/{review}/self', [PerformanceReviewController::class, 'updateSelfReview'])->name('performance.reviews.updateSelfReview');
    Route::put('/performance/reviews/{review}/manager', [PerformanceReviewController::class, 'updateManagerReview'])->name('performance.reviews.updateManagerReview');
    Route::put('/performance/reviews/{review}/acknowledge', [PerformanceReviewController::class, 'acknowledge'])->name('performance.reviews.acknowledge');
});

require __DIR__.'/auth.php';
