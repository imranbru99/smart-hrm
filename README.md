# 🚀 Enterprise HRMS — Production-Ready Human Resource Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.dot.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

A state-of-the-art, modular, and production-ready **Human Resource Management System (HRMS)** engineered with **Laravel 11**, **Tailwind CSS**, and **Alpine.js**. Designed for high-growth enterprise organizations, this platform delivers a seamless, reactive user experience without the overhead of heavy JavaScript SPAs (no Vue, React, or Livewire — pure **Blade + Alpine.js** micro-interactions).

---

## ✨ Key Feature Highlights (10 Core Modules)

### 1. 🏢 Organization & Employee Master
- **Multi-Branch & Department Hierarchy**: Manage global corporate offices, departments, and designations with executive level tagging.
- **Comprehensive Employee Profiles**: 360-degree digital dossiers including personal records, organizational linkage, reporting manager assignment, bank/tax details, and emergency contacts.
- **Digital Document Vault**: Secure upload and management of employee contracts, degrees, ID cards, and certifications.

### 2. 🛡️ Advanced Role-Based Access Control (RBAC)
- **Powered by Spatie Permission**: 4 distinct enterprise roles — **Super Admin**, **HR Admin**, **Manager**, and **Employee**.
- **Dynamic Menu Rendering**: Sidebar navigation and action buttons automatically adapt to real-time user permissions.
- **Departmental Team Scoping**: Managers automatically receive scoped access to view and approve records *only* for their direct reports and departmental teams.

### 3. ⏰ Smart Attendance & Biometric Hardware Integration
- **Real-Time Attendance Engine**: Track daily check-in/check-out, automated work hours calculation, overtime tracking, late arrival flags, and IP/location auditing.
- **Attendance Regularization**: Automated workflow for employees to request corrections for missed punches with managerial approval.
- **Hardware Biometric Scanner Integration**:
  - Direct support for **ZKTeco**, **Hikvision**, and **eSSL** access control terminals.
  - **Audit Staging Queue**: Raw device punches are captured in an audit log (`attendance_device_logs`) before synchronization.
  - **CSRF-Exempt Push SDK API**: Ready for hardware terminals to push real-time punch data via USB or network protocols.

### 4. 🏖️ Leave Management & Policy Engine
- **Customizable Leave Types**: Configure paid/unpaid policies, annual quotas, and document attachment rules (e.g., medical certificates for sick leave).
- **Automated Balance Tracking**: Real-time deduction and initialization of annual leave balances per employee.
- **Multi-Tier Approvals**: Intuitive request workflow with manager review notes and status tracking.

### 5. 💵 Enterprise Payroll & Payslip Generator
- **Dynamic Salary Structures**: Configure basic salary, House Rent Allowance (HRA), medical/transport allowances, tax deductions, and provident funds.
- **Automated Loss-of-Pay (LOP) Calculation**: Seamlessly integrates with attendance records to calculate unpaid absences and adjust net payable salary.
- **One-Click PDF Payslip Generation**: High-fidelity PDF payslip generation powered by **DomPDF**, complete with earnings, deductions, and payment status tracking.

### 6. 🎯 Applicant Tracking System (ATS) & Recruitment
- **Job Postings & Career Portal**: Create and publish enterprise job openings with salary ranges, location tagging, and closing dates.
- **Candidate Pipeline Management**: Track applicants across recruitment stages (*Applied → Screening → Interview → Offered → Hired*).
- **Interview Scheduling & Scorecards**: Schedule candidate interviews, assign panel interviewers, and record structured rating scorecards (1 to 5 stars).

### 7. 📈 Performance Appraisal & OKR Management
- **Quarterly & Annual Appraisal Cycles**: Launch organization-wide evaluation cycles with custom timelines.
- **KRAs & OKR Goal Tracking**: Employees and managers define measurable Key Performance Indicators (KPIs) and Objective & Key Results (OKRs) with weightages and progress tracking.
- **360° Evaluation Workflow**: Structured self-evaluation ratings paired with managerial feedback and final consolidated scoring.

### 8. 📊 Executive Analytics & BI Dashboards
- **Interactive Chart.js Visualizations**: Real-time visual metrics on departmental headcount distribution, monthly payroll expenditure trends, attendance rates, and leave utilization.
- **Role-Tailored Dashboard Views**: Personalized dashboard summaries for Executives, HR Managers, Team Leads, and regular staff.

### 9. 📢 Notice Board Announcements & Asset Management
- **Company-Wide Notice Board**: Publish urgent alerts, town hall event invites, policy updates, and holiday notices with pin-to-top functionality.
- **Corporate Asset Inventory**: Track company-owned laptops, monitors, mobile devices, and vehicles. Monitor serial numbers, warranty dates, asset allocation history, and repair statuses.

### 10. 📄 Excel Import/Export & System Hardening
- **Maatwebsite Excel Integration**: Export complete employee rosters and attendance reports to `.xlsx` / `.csv` formats.
- **Security & Deprecation Hardening**: Configured to suppress PHP 8.3+ PDO SSL deprecation warnings and enforced database schema integrity.

---

## 🛠️ Tech Stack & Architecture

- **Backend Framework**: [Laravel 11](https://laravel.com) (PHP 8.3+)
- **Database**: MySQL 8.0+ / MariaDB
- **Frontend Styling**: Vanilla **Tailwind CSS 3.4** (compiled via Vite)
- **Frontend Interactivity**: **Alpine.js 3.x** (for dropdowns, modals, tabs, live search, and dynamic form builders)
- **PDF Generation**: [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf)
- **Excel Export**: [maatwebsite/excel](https://docs.laravel-excel.com/)
- **Role Management**: [spatie/laravel-permission](https://spatie.be/docs/laravel-permission)
- **Charts & Visualizations**: Chart.js (via CDN / custom wrapper)

---

## 🚀 Installation & Local Setup

### Prerequisites
Make sure your local environment meets the following requirements:
- PHP >= 8.3
- MySQL >= 8.0
- Composer >= 2.5
- Node.js >= 18.x & npm

### Step-by-Step Setup

1. **Clone the Repository**
   ```bash
   git clone https://github.com/your-username/enterprise-hrms.git
   cd enterprise-hrms
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install & Compile Frontend Assets**
   ```bash
   npm install
   npm run dev
   ```

4. **Environment Configuration**
   Copy the example environment file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Update your `.env` file with your local MySQL database credentials:*
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hrm_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Run Migrations & Seed Premium Enterprise Demo Data**
   Run the database migrations and invoke the `PremiumDemoSeeder` to populate the system with realistic corporate data:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   Access the application at: **`http://localhost:8000`**

---

## 🔑 Premium Demo Credentials

The database seeder automatically creates **30 realistic enterprise employee profiles** across 4 global branches (San Francisco, New York, Austin, London). Use any of the accounts below to explore different role-based views and permissions:

| Role | Name | Title / Division | Email | Password |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | **Alex Turner** | Chief Technology Officer (HQ) | `admin@enterprise.com` | `password` |
| **HR Admin** | **Sarah Connor** | Global HR Director (HQ) | `hr@enterprise.com` | `password` |
| **Manager** | **David Vance** | VP of Engineering (Austin R&D) | `manager.eng@enterprise.com` | `password` |
| **Manager** | **Elena Rostova** | VP of Enterprise Sales (NYC) | `manager.sales@enterprise.com` | `password` |
| **Manager** | **Dr. Marcus Vance** | Chief AI Scientist (HQ) | `manager.ai@enterprise.com` | `password` |
| **Manager** | **Louis Litt** | VP of Finance (NYC) | `louis.litt@enterprise.com` | `password` |
| **Manager** | **Rachel Zane** | Director of Customer Success (HQ) | `rachel.zane@enterprise.com` | `password` |
| **Employee** | **Lucas Wright** | Principal Software Architect | `lucas.wright@enterprise.com` | `password` |
| **Employee** | **Emily Chen** | Senior Full Stack Engineer | `emily.chen@enterprise.com` | `password` |
| **Employee** | **Harvey Specter** | Senior Enterprise AE (Sales) | `harvey.specter@enterprise.com` | `password` |
| **Employee** | **Nathan Bateman** | Senior Machine Learning Engineer | `nathan.bateman@enterprise.com` | `password` |

> 💡 **Tip:** All 30 seeded users share the same default password: **`password`**. Every user profile comes pre-assigned with high-resolution avatars, salary structures, attendance logs, leave balances, and OKR goals!

---

## 📟 Hardware Biometric Integration Guide

The HRMS includes a robust hardware biometric synchronization engine designed to bridge physical access terminals with official HR attendance records.

### 1. Registering Hardware Terminals
In the HR Portal under **Attendance → Biometric Devices**, register your physical scanner by providing its IP address, port (default `4370`), and serial number.

### 2. Synchronization Architecture
- **Raw Audit Queue (`attendance_device_logs`)**: When punches occur on physical devices (fingerprint, facial recognition, RFID card), they are imported or pushed into the raw audit table with status `Pending`.
- **Processing Engine (`BiometricDeviceController@syncAndProcess`)**: Clicking **"Sync & Process Punches"** parses all pending raw punches for each employee per day. It automatically pairs the earliest punch as `check_in` and latest punch as `check_out`, calculates total work hours, detects late arrivals against working hour thresholds, and updates the official `attendances` table.

### 3. API Push Endpoint for Hardware SDKs
For devices supporting automatic HTTP push notifications (e.g., ZKTeco ADMS / Push SDK):
- **Endpoint**: `POST /api/biometric/sync`
- **Authentication**: CSRF-exempt route designed for token-based or IP-whitelisted hardware transmission.

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). Built with passion for modern web craftsmanship and clean architecture.
