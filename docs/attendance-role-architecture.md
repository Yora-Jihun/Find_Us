# Attendance, Roles, Invitations, and Notifications Architecture

This document is the source of truth before implementing the basic attendance workflow.

## Architecture Decision

Use **Laravel MVC + Livewire**.

The current project already uses:

- Laravel models, migrations, routes, middleware, and services
- Livewire components for interactive pages
- Eloquent relationships for user data
- Role-based routing for employee and employer dashboards

Recommended structure:

```text
Laravel MVC
├── Models
├── Migrations
├── Routes
├── Middleware
├── Policies
├── Services
└── Blade layouts

Livewire
├── Auth pages
├── Employer dashboard pages
├── Employee dashboard pages
├── Invitation pages
└── Attendance action components
```

Do not put business logic directly inside Blade views. Keep UI interactions in Livewire components and keep data/business rules in models, services, policies, and migrations.

## Core Goal

Build a basic attendance system where:

1. Users register as either employee or employer.
2. Employer creates or owns a company.
3. Employer creates departments.
4. Employer invites employees by invitation token.
5. Employee receives a notification.
6. Employee accepts the invitation.
7. Employee joins a company and department.
8. Employee can check in and check out.
9. Employer can view attendance records.

## Current Auth and Role Flow

Current auth flow:

```text
Register / Login
    ↓
User role identification
    ↓
Employee Dashboard or Employer Dashboard
```

Current role values:

```text
employee
employer
```

Current role behavior:

```text
employee → /employee/dashboard
employer → /employer/dashboard
```

Role protection should remain route-based using middleware:

```text
role:employee
role:employer
```

## Main Actors

### Employer

An employer can:

- Create a company
- Create departments inside the company
- Invite employees
- View employees
- View attendance records
- Manage company and department settings

### Employee

An employee can:

- Register or log in
- Receive invitation notifications
- Accept an invitation
- Join one company
- Join one department
- Check in
- Check out
- View personal attendance history

## Company and Department Flow

```text
Employer
├── Create Company
├── Create Department
├── Invite Employee
└── View Attendance

Employee
├── Receive Invitation
├── Accept Invitation
├── Join Company
├── Join Department
└── Mark Attendance
```

## Invitation Flow

Use an invitation token instead of only a numeric invitation ID.

Recommended invitation URL:

```text
/invitations/accept/{token}
```

Example:

```text
/invitations/accept/AbCdEf123456
```

Invitation process:

```text
Employer creates invitation
    ↓
System stores invitation with token
    ↓
Employee receives notification
    ↓
Employee opens invitation link or enters token
    ↓
Employee logs in or registers
    ↓
System validates token
    ↓
System adds employee to company_user pivot
    ↓
Invitation becomes accepted
    ↓
Employee dashboard becomes available
```

Invitation status values:

```text
pending
accepted
expired
cancelled
```

## Notification Flow

Start with database notifications before adding email or real-time notifications.

Notification process:

```text
Employer invites employee email
    ↓
System creates invitation
    ↓
System creates notification for invited email/user
    ↓
Employee sees notification badge
    ↓
Employee opens notification
    ↓
Employee accepts invitation
```

Notification types to support:

```text
invitation_received
invitation_accepted
attendance_checked_in
attendance_checked_out
```

For the first version, only `invitation_received` is required.

## Database Relationships

### Users

```text
users
├── belongsToMany companies through company_user
├── hasMany attendances
├── hasMany notifications
└── role: employee | employer
```

### Companies

```text
companies
├── belongsTo employer/user as owner
├── hasMany departments
├── hasMany invitations
├── hasMany attendances
└── belongsToMany users through company_user
```

### Departments

```text
departments
├── belongsTo company
└── hasMany users through company_user
```

### Company User Pivot

```text
company_user
├── company_id
├── user_id
├── department_id
├── created_at
└── updated_at
```

### Invitations

```text
invitations
├── belongsTo company
├── belongsTo department nullable
├── belongsTo invitedBy user nullable
├── belongsTo acceptedBy user nullable
├── email
├── token unique
├── status
├── accepted_at nullable
└── expires_at nullable
```

### Attendances

```text
attendances
├── belongsTo user
├── belongsTo company
├── belongsTo department nullable
├── date
├── check_in_at nullable
├── check_out_at nullable
├── status
└── created_at
```

## Attendance Rules

### Check In

An employee can check in only when:

- User role is employee
- User belongs to a company
- User belongs to a department
- User has not already checked in for the current date

Attendance status after check-in:

```text
checked_in
```

### Check Out

An employee can check out only when:

- User role is employee
- User belongs to a company
- User belongs to a department
- User has an active attendance record for today
- Attendance has `check_in_at`
- Attendance does not already have `check_out_at`

Attendance status after check-out:

```text
checked_out
```

## Authorization Rules

### Employee

Employees can only access:

- Their own dashboard
- Their own attendance records
- Their own invitations
- Their own company and department data

Employees cannot:

- Create companies
- Create departments
- Invite users
- View other employees' attendance
- Change company settings

### Employer

Employers can access:

- Their own companies
- Departments inside their own companies
- Invitations created for their own companies
- Attendance records inside their own companies
- Employees inside their own companies

Employers cannot:

- Access another employer's company
- Modify another employer's departments
- View employees outside their company

## Suggested Models

Create these models after this documentation is approved:

```text
App\Models\Company
App\Models\Department
App\Models\Invitation
App\Models\Attendance
```

Existing model to update:

```text
App\Models\User
```

Update `User` relationships:

```text
companies()
attendances()
notifications()
```

## Suggested Livewire Components

### Employer

```text
App\Livewire\Employer\Company\CreateCompany
App\Livewire\Employer\Company\CompanyDashboard
App\Livewire\Employer\Department\CreateDepartment
App\Livewire\Employer\Invitation\CreateInvitation
App\Livewire\Employer\Attendance\AttendanceOverview
```

### Employee

```text
App\Livewire\Employee\Invitation\AcceptInvitation
App\Livewire\Employee\Invitation\InvitationList
App\Livewire\Employee\Attendance\AttendanceDashboard
App\Livewire\Employee\Attendance\CheckIn
App\Livewire\Employee\Attendance\CheckOut
```

### Shared

```text
App\Livewire\Notifications\NotificationList
```

## Suggested Routes

### Employer

```text
GET  /employer/dashboard
GET  /employer/companies
POST /employer/companies
GET  /employer/companies/{company}
POST /employer/companies/{company}/departments
POST /employer/companies/{company}/invitations
GET  /employer/companies/{company}/attendance
```

### Employee

```text
GET  /employee/dashboard
GET  /employee/invitations
GET  /invitations/accept/{token}
POST /invitations/{invitation}/accept
POST /employee/attendance/check-in
POST /employee/attendance/check-out
GET  /employee/attendance/history
```

### Notifications

```text
GET /notifications
POST /notifications/{notification}/read
```

## Implementation Phases

### Phase 1: Company and Department Foundation

- Add company migration and model
- Add department migration and model
- Add company relationships to user
- Add employer-only company creation

### Phase 2: Invitation System

- Add invitation migration and model
- Add unique invitation token
- Add invitation status handling
- Add employer invitation creation
- Add employee invitation acceptance
- Add company_user pivot insertion

### Phase 3: Notification System

- Add notification badge to dashboard
- Create notification when invitation is created
- Mark notification as read when opened

### Phase 4: Attendance System

- Add attendance migration and model
- Add employee check-in action
- Add employee check-out action
- Prevent duplicate check-in on the same date
- Show today's attendance status
- Show attendance history

### Phase 5: Authorization

- Add policies for company, department, invitation, and attendance
- Confirm employee cannot access employer actions
- Confirm employer cannot access another employer's company
- Confirm employee can only view own attendance

## Acceptance Criteria

### Registration

- User can register as employee.
- User can register as employer.
- Role is saved in the database.
- User is redirected to the correct dashboard.

### Employer Invitation

- Employer can create a company.
- Employer can create a department.
- Employer can invite an employee by email.
- Invitation token is unique.
- Invitation status starts as pending.
- Notification is created for the invited employee.

### Employee Invitation

- Employee can see invitation notification.
- Employee can open invitation.
- Employee can accept invitation after login/register.
- Employee is added to the correct company.
- Employee is added to the correct department.
- Invitation status becomes accepted.

### Attendance

- Employee can check in once per day.
- Employee can check out after checking in.
- Attendance stores company and department.
- Employee can view personal attendance history.
- Employer can view attendance inside their company.

## Current Files to Reference During Implementation

```text
app/Enums/UserRole.php
app/Models/User.php
app/Services/AuthService.php
app/Livewire/Auth/Register.php
app/Livewire/Auth/Login.php
routes/web.php
resources/views/pages/dashboard.blade.php
resources/views/livewire/dashboard/partials/sidebar.blade.php
resources/views/livewire/dashboard/partials/headnavbar.blade.php
```
