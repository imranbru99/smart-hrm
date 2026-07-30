<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Models\Attendance;
use App\Models\BiometricDevice;
use App\Models\AttendanceDeviceLog;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\AppraisalCycle;
use App\Models\Goal;
use App\Models\PerformanceReview;
use App\Models\Announcement;
use App\Models\CompanyAsset;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PremiumDemoSeeder extends Seeder
{
    /**
     * Run the database seeds for Premium Enterprise Mode.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Premium Enterprise Mode Database Seeder...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 1. Clear existing transactional & master tables
        $this->command->info('🧹 Cleaning old database records...');
        AttendanceDeviceLog::truncate();
        BiometricDevice::truncate();
        Attendance::truncate();
        Payslip::truncate();
        PayrollRun::truncate();
        LeaveRequest::truncate();
        LeaveBalance::truncate();
        LeaveType::truncate();
        Interview::truncate();
        JobApplication::truncate();
        JobPosting::truncate();
        PerformanceReview::truncate();
        Goal::truncate();
        AppraisalCycle::truncate();
        Announcement::truncate();
        CompanyAsset::truncate();
        SalaryStructure::truncate();
        Employee::truncate();
        Designation::truncate();
        Department::truncate();
        Branch::truncate();
        
        // Wipe all users
        User::where('id', '>', 0)->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Roles & Permissions
        $this->command->info('🛡️ Seeding Roles & Permissions...');
        $this->call(RolePermissionSeeder::class);

        // 3. Branches
        $this->command->info('🏢 Creating Global Corporate Branches...');
        $hq = Branch::create([
            'name' => 'HQ - San Francisco Tech Hub',
            'address' => '100 Market Street, Suite 4000, San Francisco, CA 94105',
            'city' => 'San Francisco',
            'state' => 'California',
            'country' => 'USA',
            'phone' => '+1 (415) 890-1200',
            'email' => 'contact.sf@enterprise.com',
            'is_active' => true,
        ]);

        $nyc = Branch::create([
            'name' => 'NYC - Manhattan Financial District',
            'address' => '250 World Trade Center, Floor 45, New York, NY 10007',
            'city' => 'New York',
            'state' => 'New York',
            'country' => 'USA',
            'phone' => '+1 (212) 555-0199',
            'email' => 'nyc.office@enterprise.com',
            'is_active' => true,
        ]);

        $austin = Branch::create([
            'name' => 'Austin - R&D & Innovation Center',
            'address' => '500 Congress Avenue, Tech Campus Bldg B, Austin, TX 78701',
            'city' => 'Austin',
            'state' => 'Texas',
            'country' => 'USA',
            'phone' => '+1 (512) 777-8899',
            'email' => 'austin.labs@enterprise.com',
            'is_active' => true,
        ]);

        $london = Branch::create([
            'name' => 'EMEA - London Tech Campus',
            'address' => '10 Bishopsgate, Floor 22, London EC2N 4AY',
            'city' => 'London',
            'state' => 'Greater London',
            'country' => 'UK',
            'phone' => '+44 20 7946 0921',
            'email' => 'emea.hub@enterprise.com',
            'is_active' => true,
        ]);

        // 4. Departments & Designations
        $this->command->info('🏛️ Creating Departments & Designations...');
        $deptEng = Department::create(['name' => 'Engineering & Product', 'description' => 'Core software development, cloud infrastructure, and product design.', 'is_active' => true]);
        $deptHr = Department::create(['name' => 'People Operations & HR', 'description' => 'Talent acquisition, employee experience, benefits, and company culture.', 'is_active' => true]);
        $deptSales = Department::create(['name' => 'Sales & Global Marketing', 'description' => 'Enterprise software sales, customer acquisition, and brand growth.', 'is_active' => true]);
        $deptFin = Department::create(['name' => 'Finance & Legal Operations', 'description' => 'Accounting, treasury, compliance, and corporate governance.', 'is_active' => true]);
        $deptAi = Department::create(['name' => 'AI Research & Data Science', 'description' => 'LLM training, machine learning pipelines, and predictive intelligence.', 'is_active' => true]);
        $deptCsm = Department::create(['name' => 'Customer Success & Support', 'description' => 'Enterprise onboarding, technical support, and account renewals.', 'is_active' => true]);

        // Designations
        $desigCto = Designation::create(['name' => 'Chief Technology Officer', 'department_id' => $deptEng->id, 'level' => 'Executive']);
        $desigVpEng = Designation::create(['name' => 'VP of Engineering', 'department_id' => $deptEng->id, 'level' => 'Executive']);
        $desigLeadArch = Designation::create(['name' => 'Principal Software Architect', 'department_id' => $deptEng->id, 'level' => 'Lead']);
        $desigSrDev = Designation::create(['name' => 'Senior Full Stack Engineer', 'department_id' => $deptEng->id, 'level' => 'Senior']);
        $desigDev = Designation::create(['name' => 'Software Engineer II', 'department_id' => $deptEng->id, 'level' => 'Mid-Level']);

        $desigHrDir = Designation::create(['name' => 'Global HR Director', 'department_id' => $deptHr->id, 'level' => 'Executive']);
        $desigSrRecruiter = Designation::create(['name' => 'Senior Talent Acquisition Manager', 'department_id' => $deptHr->id, 'level' => 'Senior']);
        $desigPayrollSp = Designation::create(['name' => 'HR & Payroll Specialist', 'department_id' => $deptHr->id, 'level' => 'Mid-Level']);

        $desigVpSales = Designation::create(['name' => 'VP of Enterprise Sales', 'department_id' => $deptSales->id, 'level' => 'Executive']);
        $desigSrAe = Designation::create(['name' => 'Senior Enterprise Account Executive', 'department_id' => $deptSales->id, 'level' => 'Senior']);
        $desigMktgLead = Designation::create(['name' => 'Growth Marketing Lead', 'department_id' => $deptSales->id, 'level' => 'Lead']);

        $desigVpFin = Designation::create(['name' => 'VP of Finance', 'department_id' => $deptFin->id, 'level' => 'Executive']);
        $desigSrFin = Designation::create(['name' => 'Senior Financial Analyst', 'department_id' => $deptFin->id, 'level' => 'Senior']);

        $desigAiChief = Designation::create(['name' => 'Chief AI Scientist', 'department_id' => $deptAi->id, 'level' => 'Executive']);
        $desigMlEng = Designation::create(['name' => 'Senior Machine Learning Engineer', 'department_id' => $deptAi->id, 'level' => 'Senior']);

        $desigCsmDir = Designation::create(['name' => 'Director of Customer Success', 'department_id' => $deptCsm->id, 'level' => 'Lead']);
        $desigSrCsm = Designation::create(['name' => 'Senior Technical CSM', 'department_id' => $deptCsm->id, 'level' => 'Senior']);

        // 5. Users & Employees (30 realistic staff members)
        $this->command->info('👥 Creating 30 Enterprise Users & Employee Profiles...');

        $password = Hash::make('password');
        $employeesData = [
            // [email, fname, lname, gender, dept, desig, branch, role, salary, dev_id, code]
            // Executives & Key Admin Roles
            ['admin@enterprise.com', 'Alex', 'Turner', 'Male', $deptEng, $desigCto, $hq, 'Super Admin', 16500, '101', 'EMP-1001'],
            ['hr@enterprise.com', 'Sarah', 'Connor', 'Female', $deptHr, $desigHrDir, $hq, 'HR Admin', 14000, '102', 'EMP-1002'],
            ['manager.eng@enterprise.com', 'David', 'Vance', 'Male', $deptEng, $desigVpEng, $austin, 'Manager', 15000, '103', 'EMP-1003'],
            ['manager.sales@enterprise.com', 'Elena', 'Rostova', 'Female', $deptSales, $desigVpSales, $nyc, 'Manager', 15500, '104', 'EMP-1004'],
            ['manager.ai@enterprise.com', 'Dr. Marcus', 'Vance', 'Male', $deptAi, $desigAiChief, $hq, 'Manager', 16000, '105', 'EMP-1005'],
            
            // Engineering & Product Team
            ['lucas.wright@enterprise.com', 'Lucas', 'Wright', 'Male', $deptEng, $desigLeadArch, $hq, 'Employee', 12500, '106', 'EMP-1006'],
            ['emily.chen@enterprise.com', 'Emily', 'Chen', 'Female', $deptEng, $desigSrDev, $hq, 'Employee', 11000, '107', 'EMP-1007'],
            ['jordan.smith@enterprise.com', 'Jordan', 'Smith', 'Male', $deptEng, $desigSrDev, $austin, 'Employee', 10500, '108', 'EMP-1008'],
            ['chloe.bennett@enterprise.com', 'Chloe', 'Bennett', 'Female', $deptEng, $desigDev, $austin, 'Employee', 8500, '109', 'EMP-1009'],
            ['kyle.broflovski@enterprise.com', 'Kyle', 'Broflovski', 'Male', $deptEng, $desigDev, $hq, 'Employee', 8800, '110', 'EMP-1010'],
            ['mira.sorvino@enterprise.com', 'Mira', 'Sorvino', 'Female', $deptEng, $desigDev, $london, 'Employee', 9200, '111', 'EMP-1011'],
            ['liam.gallagher@enterprise.com', 'Liam', 'Gallagher', 'Male', $deptEng, $desigSrDev, $london, 'Employee', 10800, '112', 'EMP-1012'],

            // HR & People Ops
            ['jessica.pearson@enterprise.com', 'Jessica', 'Pearson', 'Female', $deptHr, $desigSrRecruiter, $hq, 'HR Admin', 9500, '113', 'EMP-1013'],
            ['omar.sy@enterprise.com', 'Omar', 'Sy', 'Male', $deptHr, $desigPayrollSp, $nyc, 'HR Admin', 8200, '114', 'EMP-1014'],
            ['tara.maclay@enterprise.com', 'Tara', 'Maclay', 'Female', $deptHr, $desigPayrollSp, $austin, 'Employee', 7800, '115', 'EMP-1015'],

            // Sales & Global Marketing
            ['harvey.specter@enterprise.com', 'Harvey', 'Specter', 'Male', $deptSales, $desigSrAe, $nyc, 'Employee', 12000, '116', 'EMP-1016'],
            ['donna.paulsen@enterprise.com', 'Donna', 'Paulsen', 'Female', $deptSales, $desigSrAe, $nyc, 'Employee', 11500, '117', 'EMP-1017'],
            ['vikram.patel@enterprise.com', 'Vikram', 'Patel', 'Male', $deptSales, $desigMktgLead, $hq, 'Employee', 10200, '118', 'EMP-1018'],
            ['samantha.wheeler@enterprise.com', 'Samantha', 'Wheeler', 'Female', $deptSales, $desigSrAe, $london, 'Employee', 11200, '119', 'EMP-1019'],

            // Finance & Operations
            ['louis.litt@enterprise.com', 'Louis', 'Litt', 'Male', $deptFin, $desigVpFin, $nyc, 'Manager', 14500, '120', 'EMP-1020'],
            ['katrina.bennett@enterprise.com', 'Katrina', 'Bennett', 'Female', $deptFin, $desigSrFin, $nyc, 'Employee', 9800, '121', 'EMP-1021'],
            ['harold.gunderson@enterprise.com', 'Harold', 'Gunderson', 'Male', $deptFin, $desigSrFin, $hq, 'Employee', 9400, '122', 'EMP-1022'],

            // AI & Data Science
            ['nathan.bateman@enterprise.com', 'Nathan', 'Bateman', 'Male', $deptAi, $desigMlEng, $austin, 'Employee', 13000, '123', 'EMP-1023'],
            ['ava.exmachina@enterprise.com', 'Ava', 'Exmachina', 'Female', $deptAi, $desigMlEng, $hq, 'Employee', 13500, '124', 'EMP-1024'],
            ['caleb.smith@enterprise.com', 'Caleb', 'Smith', 'Male', $deptAi, $desigMlEng, $austin, 'Employee', 12200, '125', 'EMP-1025'],

            // Customer Success
            ['rachel.zane@enterprise.com', 'Rachel', 'Zane', 'Female', $deptCsm, $desigCsmDir, $hq, 'Manager', 11800, '126', 'EMP-1026'],
            ['mike.ross@enterprise.com', 'Mike', 'Ross', 'Male', $deptCsm, $desigSrCsm, $nyc, 'Employee', 9600, '127', 'EMP-1027'],
            ['jenny.griffith@enterprise.com', 'Jenny', 'Griffith', 'Female', $deptCsm, $desigSrCsm, $austin, 'Employee', 9200, '128', 'EMP-1028'],
            ['trevor.evans@enterprise.com', 'Trevor', 'Evans', 'Male', $deptCsm, $desigSrCsm, $london, 'Employee', 9400, '129', 'EMP-1029'],
            ['sophia.martinez@enterprise.com', 'Sophia', 'Martinez', 'Female', $deptEng, $desigDev, $hq, 'Employee', 8900, '130', 'EMP-1030'],
        ];

        $createdEmployees = [];
        $deptHeads = [];

        foreach ($employeesData as $index => $data) {
            [$email, $fname, $lname, $gender, $dept, $desig, $branch, $roleName, $baseSalary, $devId, $empCode] = $data;

            // Generate high-resolution UI Avatar
            $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode("{$fname} {$lname}") . "&background=" . substr(md5($email), 0, 6) . "&color=fff&size=128&bold=true";

            $user = User::create([
                'name'              => "{$fname} {$lname}",
                'email'             => $email,
                'avatar'            => $avatarUrl,
                'phone'             => "+1 (555) 01" . str_pad($index + 10, 2, '0', STR_PAD_LEFT),
                'status'            => 'active',
                'password'          => $password,
                'email_verified_at' => now(),
            ]);

            $user->assignRole($roleName);

            // Determine reporting manager
            $managerId = null;
            if ($roleName !== 'Super Admin' && $roleName !== 'HR Admin') {
                if ($dept->id === $deptEng->id && $email !== 'manager.eng@enterprise.com') {
                    $managerId = $createdEmployees['manager.eng@enterprise.com']->id ?? null;
                } elseif ($dept->id === $deptSales->id && $email !== 'manager.sales@enterprise.com') {
                    $managerId = $createdEmployees['manager.sales@enterprise.com']->id ?? null;
                } elseif ($dept->id === $deptAi->id && $email !== 'manager.ai@enterprise.com') {
                    $managerId = $createdEmployees['manager.ai@enterprise.com']->id ?? null;
                } elseif ($dept->id === $deptFin->id && $email !== 'louis.litt@enterprise.com') {
                    $managerId = $createdEmployees['louis.litt@enterprise.com']->id ?? null;
                } elseif ($dept->id === $deptCsm->id && $email !== 'rachel.zane@enterprise.com') {
                    $managerId = $createdEmployees['rachel.zane@enterprise.com']->id ?? null;
                }
            }
            if (!$managerId && $roleName === 'Employee') {
                $managerId = $createdEmployees['hr@enterprise.com']->id ?? null;
            }

            $employee = Employee::create([
                'employee_code'              => $empCode,
                'biometric_device_id'        => $devId,
                'user_id'                    => $user->id,
                'first_name'                 => $fname,
                'last_name'                  => $lname,
                'gender'                     => $gender,
                'date_of_birth'              => Carbon::now()->subYears(rand(24, 48))->subDays(rand(1, 365)),
                'marital_status'             => rand(0, 1) ? 'Married' : 'Single',
                'department_id'              => $dept->id,
                'designation_id'             => $desig->id,
                'branch_id'                  => $branch->id,
                'reporting_manager_id'       => $managerId,
                'date_of_joining'            => Carbon::now()->subMonths(rand(6, 36))->startOfMonth(),
                'date_of_confirmation'       => Carbon::now()->subMonths(rand(3, 30)),
                'employment_status'          => 'Confirmed',
                'personal_email'             => strtolower("{$fname}.{$lname}.personal@gmail.com"),
                'work_phone'                 => "+1 (555) 01" . str_pad($index + 10, 2, '0', STR_PAD_LEFT),
                'personal_phone'             => "+1 (555) 99" . str_pad($index + 10, 2, '0', STR_PAD_LEFT),
                'emergency_contact_name'     => "Robert {$lname}",
                'emergency_contact_phone'    => "+1 (555) 44" . str_pad($index + 10, 2, '0', STR_PAD_LEFT),
                'emergency_contact_relation' => 'Spouse / Parent',
                'current_address'            => "{$branch->address}",
                'permanent_address'          => "742 Evergreen Terrace, Suite " . ($index + 100) . ", {$branch->city}, {$branch->state}",
                'bank_name'                  => 'Silicon Valley Chase Bank',
                'bank_account_title'         => "{$fname} {$lname}",
                'bank_account_number'        => "40928102" . str_pad($index + 100, 4, '0', STR_PAD_LEFT),
                'bank_iban_ifsc'             => "US33CHAS0040928102" . str_pad($index + 100, 4, '0', STR_PAD_LEFT),
                'tax_id_number'              => "SSN-902-11-" . str_pad($index + 1000, 4, '0', STR_PAD_LEFT),
                'is_active'                  => true,
            ]);

            $createdEmployees[$email] = $employee;

            if (!isset($deptHeads[$dept->id]) && in_array($roleName, ['Super Admin', 'HR Admin', 'Manager'])) {
                $deptHeads[$dept->id] = $employee->id;
            }

            // Create Salary Structure
            $hra = round($baseSalary * 0.15, 2);
            $med = round(350.00, 2);
            $trans = round(250.00, 2);
            $tax = round($baseSalary * 0.18, 2);
            $pf = round(400.00, 2);
            $net = round($baseSalary + $hra + $med + $trans - $tax - $pf, 2);

            SalaryStructure::create([
                'employee_id'          => $employee->id,
                'basic_salary'         => $baseSalary,
                'house_rent_allowance' => $hra,
                'medical_allowance'    => $med,
                'transport_allowance'  => $trans,
                'other_allowance'      => 150.00,
                'tax_deduction'        => $tax,
                'provident_fund'       => $pf,
                'other_deduction'      => 50.00,
                'net_salary'           => $net,
                'effective_date'       => Carbon::now()->subYears(1)->startOfYear(),
                'is_active'            => true,
            ]);
        }

        // Link department heads
        foreach ($deptHeads as $deptId => $empId) {
            Department::where('id', $deptId)->update(['head_employee_id' => $empId]);
        }

        // 6. Leave Types & Balances
        $this->command->info('🏖️ Seeding Leave Types, Balances & Sample Applications...');
        $pto = LeaveType::create(['name' => 'Paid Time Off (PTO)', 'days_per_year' => 20, 'is_paid' => true, 'requires_attachment' => false, 'is_active' => true]);
        $sick = LeaveType::create(['name' => 'Sick & Medical Leave', 'days_per_year' => 10, 'is_paid' => true, 'requires_attachment' => true, 'is_active' => true]);
        $casual = LeaveType::create(['name' => 'Casual Leave', 'days_per_year' => 7, 'is_paid' => true, 'requires_attachment' => false, 'is_active' => true]);
        $wfh = LeaveType::create(['name' => 'Remote Work / WFH Privilege', 'days_per_year' => 15, 'is_paid' => true, 'requires_attachment' => false, 'is_active' => true]);
        $mat = LeaveType::create(['name' => 'Maternity / Paternity Leave', 'days_per_year' => 90, 'is_paid' => true, 'requires_attachment' => true, 'is_active' => true]);
        $unpaid = LeaveType::create(['name' => 'Unpaid Personal Leave', 'days_per_year' => 15, 'is_paid' => false, 'requires_attachment' => false, 'is_active' => true]);

        foreach ($createdEmployees as $emp) {
            LeaveBalance::initializeForEmployee($emp, 2026);
        }

        // Sample Leave Requests
        $sampleLeaves = [
            [$createdEmployees['emily.chen@enterprise.com'], $pto, Carbon::now()->addDays(5), Carbon::now()->addDays(9), 5, 'Annual family trip to Maui, Hawaii.', 'Approved', $createdEmployees['manager.eng@enterprise.com']->user],
            [$createdEmployees['jordan.smith@enterprise.com'], $wfh, Carbon::now()->subDays(2), Carbon::now()->subDays(1), 2, 'Working remotely due to car maintenance.', 'Approved', $createdEmployees['manager.eng@enterprise.com']->user],
            [$createdEmployees['harvey.specter@enterprise.com'], $pto, Carbon::now()->addDays(12), Carbon::now()->addDays(16), 5, 'Attending legal tech conference in Las Vegas.', 'Approved', $createdEmployees['manager.sales@enterprise.com']->user],
            [$createdEmployees['chloe.bennett@enterprise.com'], $sick, Carbon::now()->addDays(1), Carbon::now()->addDays(2), 2, 'Doctor appointment and dental surgery recovery.', 'Pending', null],
            [$createdEmployees['liam.gallagher@enterprise.com'], $casual, Carbon::now()->addDays(3), Carbon::now()->addDays(4), 2, 'Attending family wedding out of town.', 'Pending', null],
            [$createdEmployees['katrina.bennett@enterprise.com'], $pto, Carbon::now()->subDays(10), Carbon::now()->subDays(7), 4, 'Personal vacation to Napa Valley.', 'Approved', $createdEmployees['louis.litt@enterprise.com']->user],
            [$createdEmployees['mike.ross@enterprise.com'], $casual, Carbon::now()->subDays(5), Carbon::now()->subDays(5), 1, 'Personal bank and tax filing errands.', 'Rejected', $createdEmployees['rachel.zane@enterprise.com']->user],
        ];

        foreach ($sampleLeaves as $l) {
            [$emp, $type, $start, $end, $days, $reason, $status, $reviewer] = $l;
            LeaveRequest::create([
                'employee_id'   => $emp->id,
                'leave_type_id' => $type->id,
                'start_date'    => $start,
                'end_date'      => $end,
                'total_days'    => $days,
                'reason'        => $reason,
                'status'        => $status,
                'reviewed_by'   => $reviewer?->id,
                'review_notes'  => $status === 'Approved' ? 'Approved. Have a great time!' : ($status === 'Rejected' ? 'Sorry, we have a critical client launch that week.' : null),
            ]);

            if ($status === 'Approved') {
                $bal = LeaveBalance::where('employee_id', $emp->id)->where('leave_type_id', $type->id)->where('year', 2026)->first();
                if ($bal) $bal->update(['used_days' => $bal->used_days + $days]);
            } elseif ($status === 'Pending') {
                $bal = LeaveBalance::where('employee_id', $emp->id)->where('leave_type_id', $type->id)->where('year', 2026)->first();
                if ($bal) $bal->update(['pending_days' => $bal->pending_days + $days]);
            }
        }

        // 7. Biometric Hardware Devices & 30 Days of Attendance
        $this->command->info('📟 Registering Biometric Hardware Scanners & Generating 30 Days of Attendance...');
        $devHq = BiometricDevice::create([
            'name'          => 'HQ Lobby Main Gate Fingerprint',
            'ip_address'    => '192.168.1.201',
            'port'          => 4370,
            'serial_number' => 'ZKD928102931',
            'device_model'  => 'ZKTeco K40 Pro',
            'location'      => 'San Francisco HQ - Gate 1',
            'status'        => 'Active',
            'last_sync_at'  => Carbon::now()->subMinutes(12),
        ]);

        $devAus = BiometricDevice::create([
            'name'          => 'Austin R&D Face Recognition Terminal',
            'ip_address'    => '10.0.1.50',
            'port'          => 4370,
            'serial_number' => 'HIK881920391',
            'device_model'  => 'Hikvision DS-K1T341',
            'location'      => 'Austin Labs - Main Entrance',
            'status'        => 'Active',
            'last_sync_at'  => Carbon::now()->subMinutes(25),
        ]);

        $devNyc = BiometricDevice::create([
            'name'          => 'NYC Financial District RFID Access Gate',
            'ip_address'    => '192.168.2.10',
            'port'          => 4370,
            'serial_number' => 'ESSL44910291',
            'device_model'  => 'eSSL F22 Access Control',
            'location'      => 'Manhattan NYC - Floor 45',
            'status'        => 'Active',
            'last_sync_at'  => Carbon::now()->subHours(1),
        ]);

        // Generate 30 days of attendance for all employees
        $startDate = Carbon::now()->subDays(30);
        for ($i = 0; $i <= 30; $i++) {
            $currDate = $startDate->copy()->addDays($i);
            if ($currDate->isWeekend()) continue;

            $dateStr = $currDate->format('Y-m-d');
            foreach ($createdEmployees as $emp) {
                $rand = rand(1, 100);
                $status = 'Present';
                $checkIn = '08:50:00';
                $checkOut = '17:55:00';
                $hours = 9.0;
                $lateMins = 0;

                if ($rand > 85 && $rand <= 95) {
                    $status = 'Late';
                    $checkIn = '09:25:00';
                    $checkOut = '18:10:00';
                    $hours = 8.75;
                    $lateMins = 25;
                } elseif ($rand > 95 && $rand <= 98) {
                    $status = 'Half Day';
                    $checkIn = '09:00:00';
                    $checkOut = '13:00:00';
                    $hours = 4.0;
                } elseif ($rand > 98) {
                    $status = 'Leave';
                    $checkIn = null;
                    $checkOut = null;
                    $hours = 0.0;
                }

                Attendance::create([
                    'employee_id'      => $emp->id,
                    'date'             => $dateStr,
                    'check_in'         => $checkIn,
                    'check_out'        => $checkOut,
                    'status'           => $status,
                    'work_hours'       => $hours,
                    'late_minutes'     => $lateMins,
                    'overtime_minutes' => $hours > 8 ? (int)(($hours - 8) * 60) : 0,
                    'ip_address'       => '192.168.1.' . rand(10, 200),
                    'notes'            => $status === 'Late' ? 'Traffic delay reported on highway.' : 'Synced via hardware scanner.',
                    'is_regularized'   => false,
                ]);

                if ($i >= 29 && $status !== 'Leave' && $checkIn) {
                    $dev = match($emp->branch_id) {
                        $austin->id => $devAus,
                        $nyc->id    => $devNyc,
                        default     => $devHq
                    };

                    AttendanceDeviceLog::create([
                        'biometric_device_id' => $dev->id,
                        'device_user_id'      => $emp->biometric_device_id,
                        'employee_id'         => $emp->id,
                        'punch_time'          => Carbon::parse("{$dateStr} {$checkIn}"),
                        'punch_type'          => 'Check-In',
                        'verification_mode'   => $dev->device_model === 'Hikvision DS-K1T341' ? 'Face Recognition' : ($dev->device_model === 'eSSL F22 Access Control' ? 'RFID Card' : 'Fingerprint'),
                        'status'              => 'Processed',
                    ]);

                    if ($checkOut) {
                        AttendanceDeviceLog::create([
                            'biometric_device_id' => $dev->id,
                            'device_user_id'      => $emp->biometric_device_id,
                            'employee_id'         => $emp->id,
                            'punch_time'          => Carbon::parse("{$dateStr} {$checkOut}"),
                            'punch_type'          => 'Check-Out',
                            'verification_mode'   => $dev->device_model === 'Hikvision DS-K1T341' ? 'Face Recognition' : ($dev->device_model === 'eSSL F22 Access Control' ? 'RFID Card' : 'Fingerprint'),
                            'status'              => 'Processed',
                        ]);
                    }
                }
            }
        }

        // Add 3 Pending real-time punches waiting in queue right now
        $pendingEmp1 = $createdEmployees['emily.chen@enterprise.com'];
        $pendingEmp2 = $createdEmployees['harvey.specter@enterprise.com'];
        AttendanceDeviceLog::create([
            'biometric_device_id' => $devHq->id,
            'device_user_id'      => $pendingEmp1->biometric_device_id,
            'employee_id'         => $pendingEmp1->id,
            'punch_time'          => Carbon::now()->subMinutes(5),
            'punch_type'          => 'Check-In',
            'verification_mode'   => 'Fingerprint',
            'status'              => 'Pending',
        ]);
        AttendanceDeviceLog::create([
            'biometric_device_id' => $devNyc->id,
            'device_user_id'      => $pendingEmp2->biometric_device_id,
            'employee_id'         => $pendingEmp2->id,
            'punch_time'          => Carbon::now()->subMinutes(2),
            'punch_type'          => 'Check-In',
            'verification_mode'   => 'RFID Card',
            'status'              => 'Pending',
        ]);

        // 8. Payroll Runs & Payslips (May, June, July 2026)
        $this->command->info('💵 Generating Paid & Processed Payroll Batches with Payslips...');
        $mayRun = PayrollRun::create([
            'month'        => '05',
            'year'         => 2026,
            'title'        => 'May 2026 Enterprise Payroll Batch',
            'status'       => 'Paid',
            'processed_by' => $createdEmployees['hr@enterprise.com']->user->id,
            'paid_date'    => '2026-05-31',
        ]);

        $juneRun = PayrollRun::create([
            'month'        => '06',
            'year'         => 2026,
            'title'        => 'June 2026 Enterprise Payroll Batch',
            'status'       => 'Paid',
            'processed_by' => $createdEmployees['hr@enterprise.com']->user->id,
            'paid_date'    => '2026-06-30',
        ]);

        $julyRun = PayrollRun::create([
            'month'        => '07',
            'year'         => 2026,
            'title'        => 'July 2026 Enterprise Payroll Batch',
            'status'       => 'Processed',
            'processed_by' => $createdEmployees['hr@enterprise.com']->user->id,
            'paid_date'    => null,
        ]);

        foreach ([$mayRun, $juneRun, $julyRun] as $run) {
            foreach ($createdEmployees as $emp) {
                $struct = $emp->salaryStructure;
                if (!$struct) continue;

                $workingDays = 30;
                $presentDays = rand(28, 30);
                $lop = $workingDays - $presentDays > 0 ? round(($struct->basic_salary / 30) * ($workingDays - $presentDays), 2) : 0;
                $netPayable = round($struct->basic_salary + $struct->total_allowances - $struct->total_deductions - $lop, 2);

                Payslip::create([
                    'payroll_run_id'        => $run->id,
                    'employee_id'           => $emp->id,
                    'payslip_number'        => Payslip::generateNumber($run->month, $run->year),
                    'month'                 => $run->month,
                    'year'                  => $run->year,
                    'basic_salary'          => $struct->basic_salary,
                    'total_allowances'      => $struct->total_allowances,
                    'total_deductions'      => $struct->total_deductions,
                    'loss_of_pay_deduction' => $lop,
                    'net_payable'           => $netPayable,
                    'working_days'          => $workingDays,
                    'present_days'          => $presentDays,
                    'leave_days'            => 30 - $presentDays,
                    'absent_days'           => 0,
                    'payment_method'        => 'Bank Transfer',
                    'payment_status'        => $run->status === 'Paid' ? 'Paid' : 'Pending',
                    'paid_at'               => $run->status === 'Paid' ? Carbon::parse($run->paid_date) : null,
                ]);
            }
            $run->recalculateTotals();
        }

        // 9. Recruitment (ATS Pipeline: Jobs, Candidates, Interviews)
        $this->command->info('🎯 Seeding ATS Recruitment Pipeline & Candidate Interviews...');
        $jobAi = JobPosting::create([
            'title'           => 'Senior Lead AI/ML Engineer (LLM Infrastructure)',
            'department_id'   => $deptAi->id,
            'designation_id'  => $desigMlEng->id,
            'location'        => 'Austin, TX / Hybrid Remote',
            'employment_type' => 'Full-time',
            'vacancies'       => 2,
            'salary_range'    => '$160,000 - $190,000 / year',
            'description'     => 'We are looking for an exceptional AI/ML Engineer to lead our enterprise LLM fine-tuning, retrieval-augmented generation (RAG) pipelines, and high-performance vector database scaling.',
            'requirements'    => '5+ years experience in Python, PyTorch, vLLM, LangChain, and distributed cloud computing (AWS/GCP).',
            'status'          => 'Open',
            'posted_by'       => $createdEmployees['hr@enterprise.com']->user->id,
            'closing_date'    => Carbon::now()->addDays(20),
        ]);

        $jobLaravel = JobPosting::create([
            'title'           => 'Enterprise Full Stack Laravel & Vue/Alpine Architect',
            'department_id'   => $deptEng->id,
            'designation_id'  => $desigLeadArch->id,
            'location'        => 'San Francisco, CA / HQ On-site',
            'employment_type' => 'Full-time',
            'vacancies'       => 1,
            'salary_range'    => '$145,000 - $175,000 / year',
            'description'     => 'Lead the architectural evolution of our flagship HRMS platform. Build lightning-fast, highly responsive interfaces using Laravel 11, Tailwind CSS, and Alpine.js.',
            'requirements'    => '7+ years mastering PHP 8+, Laravel ecosystem (Octane, Horizon, Eloquent optimization), MySQL indexing, and modern frontend design.',
            'status'          => 'Open',
            'posted_by'       => $createdEmployees['hr@enterprise.com']->user->id,
            'closing_date'    => Carbon::now()->addDays(15),
        ]);

        $jobSales = JobPosting::create([
            'title'           => 'VP of Enterprise SaaS Sales (EMEA Region)',
            'department_id'   => $deptSales->id,
            'designation_id'  => $desigVpSales->id,
            'location'        => 'London, UK / EMEA Office',
            'employment_type' => 'Full-time',
            'vacancies'       => 1,
            'salary_range'    => '£120,000 - £150,000 + OTE Commission',
            'description'     => 'Drive revenue growth across Europe and the Middle East. Build and mentor a high-performing team of Enterprise Account Executives.',
            'requirements'    => '10+ years closing 7-figure enterprise SaaS deals with Fortune 500 accounts.',
            'status'          => 'Open',
            'posted_by'       => $createdEmployees['hr@enterprise.com']->user->id,
            'closing_date'    => Carbon::now()->addDays(30),
        ]);

        // Candidate Applications
        $candidatesData = [
            [$jobAi, 'Dr. Aris', 'Thorne', 'aris.thorne@ai-labs.io', '+1 (512) 441-9021', 'Interview', 5, 'Ph.D. in Stanford Computer Science. Creator of open source RAG framework.'],
            [$jobAi, 'Elena', 'Kowalski', 'elena.k@gmail.com', '+1 (512) 332-1102', 'Screening', 4, 'Senior ML Engineer at Nvidia. Ex-Google DeepMind intern.'],
            [$jobAi, 'Marcus', 'Brody', 'mbrody@tech.org', '+1 (512) 881-0029', 'Applied', 3, 'Strong Python developer transitioning into LLM infrastructure.'],
            [$jobLaravel, 'Taylor', 'Otwell-Fan', 'taylor.dev@laravel.io', '+1 (415) 992-3311', 'Offered', 5, 'Contributed 15 PRs to Laravel core. Built 3 enterprise SaaS apps.'],
            [$jobLaravel, 'Jeffrey', 'Way-Fan', 'jeffrey@laracasts-user.com', '+1 (415) 881-2290', 'Interview', 5, 'Incredible cleaner code advocate. Fluent in Blade and Alpine.js micro-interactions.'],
            [$jobLaravel, 'Simon', 'Vance', 'simon.v@webdev.co', '+1 (415) 771-4402', 'Rejected', 2, 'Good junior skills but lacks high-concurrency enterprise architectural experience.'],
            [$jobSales, 'Victoria', 'Sterling', 'v.sterling@salesforce-ex.uk', '+44 20 8912 3341', 'Interview', 4, 'Closed £4.5M ARR last fiscal year at Salesforce UK.'],
            [$jobSales, 'Arthur', 'Pendleton', 'arthur.p@enterprise-exec.uk', '+44 20 7712 9901', 'Screening', 4, 'Former VP of Sales at SAP EMEA.'],
        ];

        foreach ($candidatesData as $c) {
            [$job, $fn, $ln, $em, $ph, $st, $rate, $notes] = $c;
            $app = JobApplication::create([
                'job_posting_id' => $job->id,
                'first_name'     => $fn,
                'last_name'      => $ln,
                'email'          => $em,
                'phone'          => $ph,
                'linkedin_url'   => "https://linkedin.com/in/" . strtolower("{$fn}-{$ln}"),
                'status'         => $st,
                'rating'         => $rate,
                'notes'          => $notes,
            ]);

            if (in_array($st, ['Interview', 'Offered'])) {
                Interview::create([
                    'job_application_id' => $app->id,
                    'interviewer_id'     => $job->id === $jobAi->id ? $createdEmployees['manager.ai@enterprise.com']->user->id : ($job->id === $jobLaravel->id ? $createdEmployees['manager.eng@enterprise.com']->user->id : $createdEmployees['manager.sales@enterprise.com']->user->id),
                    'scheduled_at'       => Carbon::now()->addDays(rand(1, 5))->setTime(14, 0, 0),
                    'location_or_link'   => 'Google Meet / HQ Conference Room A',
                    'status'             => $st === 'Offered' ? 'Completed' : 'Scheduled',
                    'feedback'           => $st === 'Offered' ? 'Candidate demonstrated flawless architectural system design and deep domain knowledge. Highly recommended for immediate offer!' : 'Scheduled technical deep-dive and live coding assessment.',
                    'rating'             => $st === 'Offered' ? 5 : null,
                ]);
            }
        }

        // 10. Performance Appraisal Cycles & Goals (KRAs / OKRs)
        $this->command->info('📈 Seeding Appraisal Cycles, Employee OKRs & Performance Reviews...');
        $cycleQ2 = AppraisalCycle::create([
            'title'       => 'Q2 2026 Enterprise Performance Review',
            'start_date'  => '2026-04-01',
            'end_date'    => '2026-06-30',
            'status'      => 'Closed',
            'description' => 'Quarterly evaluation focusing on engineering velocity, sales quota attainment, and cross-team collaboration.',
        ]);

        $cycleQ3 = AppraisalCycle::create([
            'title'       => 'Q3 2026 Mid-Year Strategic Check-In',
            'start_date'  => '2026-07-01',
            'end_date'    => '2026-09-30',
            'status'      => 'Active',
            'description' => 'Current active performance cycle evaluating H2 roadmap milestones and AI feature integration.',
        ]);

        $sampleGoals = [
            [$createdEmployees['lucas.wright@enterprise.com'], 'Architect & Deploy HRM Module 9 (Biometric & Notice Board)', 'KPI', '100% Completion', '100% Completed', 'Completed', 30],
            [$createdEmployees['lucas.wright@enterprise.com'], 'Reduce Database Query Latency across Dashboard', 'OKRs', '< 50ms avg response', '38ms achieved', 'Exceeded', 25],
            [$createdEmployees['emily.chen@enterprise.com'], 'Lead Alpine.js Dynamic Component Refactoring', 'KPI', '15 UI Components', '15 Components Live', 'Completed', 25],
            [$createdEmployees['harvey.specter@enterprise.com'], 'Close $750k in New North American ARR', 'KPI', '$750,000 ARR', '$820,000 Closed', 'Exceeded', 40],
            [$createdEmployees['donna.paulsen@enterprise.com'], 'Expand Enterprise Client Onboarding Pipeline', 'OKRs', '20 New Accounts', '18 Accounts Active', 'In Progress', 30],
            [$createdEmployees['nathan.bateman@enterprise.com'], 'Fine-Tune LLM Vector Retrieval Engine for Candidate Parsing', 'Project Target', '95% Accuracy', '96.2% Accuracy', 'Exceeded', 35],
            [$createdEmployees['rachel.zane@enterprise.com'], 'Maintain Enterprise Customer Retention & Net Revenue Retention', 'KPI', '98% NRR', '99.4% NRR', 'Exceeded', 40],
        ];

        foreach ($sampleGoals as $g) {
            [$emp, $title, $cat, $target, $current, $status, $weight] = $g;
            Goal::create([
                'employee_id'        => $emp->id,
                'appraisal_cycle_id' => $status === 'In Progress' ? $cycleQ3->id : $cycleQ2->id,
                'title'              => $title,
                'category'           => $cat,
                'target_value'       => $target,
                'current_value'      => $current,
                'status'             => $status,
                'weightage'          => $weight,
                'due_date'           => $status === 'In Progress' ? '2026-09-30' : '2026-06-30',
            ]);

            if ($status !== 'In Progress') {
                PerformanceReview::firstOrCreate(
                    ['appraisal_cycle_id' => $cycleQ2->id, 'employee_id' => $emp->id],
                    [
                        'reviewer_id'      => $emp->reporting_manager_id ? Employee::find($emp->reporting_manager_id)?->user_id : $createdEmployees['admin@enterprise.com']->user->id,
                        'self_rating'      => rand(4, 5),
                        'self_comment'     => 'I successfully delivered all key project targets ahead of schedule and mentored two junior engineers.',
                        'reviewer_rating'  => rand(4, 5),
                        'reviewer_comment' => 'Outstanding performance this quarter. Consistently demonstrates elite technical proficiency and proactive leadership.',
                        'final_score'      => 4.75,
                        'status'           => 'Completed',
                    ]
                );
            }
        }

        // 11. Notice Board Announcements & Company Assets
        $this->command->info('📢 Seeding Notice Board Announcements & Company Assets...');
        Announcement::create([
            'title'        => '🚀 Q3 Company-Wide All-Hands & Strategic AI Roadmap Presentation',
            'content'      => "Join CEO and CTO Alex Turner next Thursday at 10:00 AM PST for our quarterly town hall! We will unveil our cutting-edge AI LLM features and celebrate outstanding Q2 performance achievements across all branches.\n\nLunch will be catered at all on-site campus cafeterias!",
            'type'         => 'Event',
            'is_pinned'    => true,
            'created_by'   => $createdEmployees['admin@enterprise.com']->user->id,
            'expires_at'   => Carbon::now()->addMonths(1),
        ]);

        Announcement::create([
            'title'        => '🌴 Annual Enterprise Summer Offsite in Lake Tahoe - Dates Confirmed!',
            'content'      => "Mark your calendars! Our annual company retreat will take place from August 18th to August 21st at the Resort at Squaw Creek in Lake Tahoe. Expect team-building adventures, hackathons, and gourmet dining. RSVP via HR Portal by July 31st.",
            'type'         => 'Urgent',
            'is_pinned'    => true,
            'created_by'   => $createdEmployees['hr@enterprise.com']->user->id,
            'expires_at'   => Carbon::now()->addWeeks(3),
        ]);

        Announcement::create([
            'title'        => '🛡️ Updated Cyber Security & Biometric Access Control Policy',
            'content'      => "Effective immediately, all employees accessing LAN infrastructure or on-site engineering labs must register their credentials at the new ZKTeco/Hikvision biometric hardware terminals located at Gate 1 and Floor 45.",
            'type'         => 'Policy',
            'is_pinned'    => false,
            'created_by'   => $createdEmployees['hr@enterprise.com']->user->id,
            'expires_at'   => Carbon::now()->addMonths(3),
        ]);

        Announcement::create([
            'title'        => '🎉 Celebrating 5 Years of Enterprise Excellence & Innovation!',
            'content'      => "Thank you to our amazing global team across San Francisco, New York, Austin, and London for helping us surpass 500 enterprise customers worldwide!",
            'type'         => 'Holiday',
            'is_pinned'    => false,
            'created_by'   => $createdEmployees['admin@enterprise.com']->user->id,
            'expires_at'   => null,
        ]);

        // Assets Inventory
        $assetsData = [
            ['MacBook Pro 16" (M3 Max, 64GB RAM)', 'LAP-MBP-001', 'Laptop', 'Allocated', 'Brand new in box with AppleCare+ Enterprise Protection.', $createdEmployees['lucas.wright@enterprise.com']->id],
            ['MacBook Pro 14" (M3 Pro, 32GB RAM)', 'LAP-MBP-002', 'Laptop', 'Allocated', 'Excellent condition. Assigned for engineering development.', $createdEmployees['emily.chen@enterprise.com']->id],
            ['Dell XPS 15 (i9, 32GB RAM, OLED)', 'LAP-XPS-003', 'Laptop', 'Allocated', 'Assigned to AI Research division.', $createdEmployees['nathan.bateman@enterprise.com']->id],
            ['Apple Studio Display 27" (5K Retina)', 'DIS-ASD-001', 'Monitor', 'Allocated', 'Mounted at HQ desk #402.', $createdEmployees['lucas.wright@enterprise.com']->id],
            ['LG UltraWide 34" Curved Monitor', 'DIS-LGU-002', 'Monitor', 'Allocated', 'Austin R&D workstation #12.', $createdEmployees['jordan.smith@enterprise.com']->id],
            ['iPhone 15 Pro Max (256GB Corporate)', 'MOB-IPH-001', 'Phone', 'Allocated', 'Corporate SIM card included for international client calls.', $createdEmployees['harvey.specter@enterprise.com']->id],
            ['iPad Pro 12.9" (M2 Chip, Cellular)', 'TAB-IPD-001', 'Tablet', 'Allocated', 'Used for executive presentations and sales demos.', $createdEmployees['elena.k@gmail.com']->id ?? $createdEmployees['donna.paulsen@enterprise.com']->id],
            ['MacBook Air 15" (M3, 16GB RAM)', 'LAP-MBA-004', 'Laptop', 'Allocated', 'HR & People Ops daily workstation.', $createdEmployees['jessica.pearson@enterprise.com']->id],
            ['ThinkPad X1 Carbon Gen 11', 'LAP-TPX-005', 'Laptop', 'Allocated', 'Finance treasury workstation with hardware encrypted drive.', $createdEmployees['louis.litt@enterprise.com']->id],
            ['MacBook Pro 16" (M3 Max, 64GB RAM)', 'LAP-MBP-006', 'Laptop', 'Available', 'In IT storage ready for new Senior Architect hire.', null],
            ['LG UltraFine 4K Display', 'DIS-LGF-003', 'Monitor', 'Available', 'Available in HQ IT equipment locker.', null],
            ['Dell Latitude 7440 Executive', 'LAP-DEL-007', 'Laptop', 'In Repair', 'Sent to Dell service center for keyboard backlight replacement.', null],
        ];

        foreach ($assetsData as $a) {
            [$name, $serial, $type, $status, $notes, $empId] = $a;
            CompanyAsset::create([
                'name'            => $name,
                'asset_code'      => $serial,
                'category'        => $type,
                'serial_number'   => "SN-2026-" . rand(100000, 999999),
                'status'          => $status,
                'condition_notes' => $notes,
                'assigned_to'     => $empId,
                'assigned_date'   => $empId ? Carbon::now()->subMonths(rand(1, 12))->format('Y-m-d') : null,
            ]);
        }

        $this->command->info('✨ Premium Enterprise Mode Seeder Completed Successfully! Enjoy your fully populated HRMS.');
    }
}
