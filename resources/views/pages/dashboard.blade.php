@extends('layouts.dashboard')

@section('content')
    <main class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ auth()->user()->roleLabel() }} Dashboard</h1>
                <p class="text-sm text-gray-500 mt-0.5">Welcome back, {{ auth()->user()->fullname ?? 'User' }}</p>
            </div>
        </div>

        @if(auth()->user()->isEmployer())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Total Employees</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Present Today</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">On Leave</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Pending Invitations</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 border border-gray-100">
                    <p class="text-sm font-semibold text-gray-900 mb-4">Company Overview</p>
                    <div class="h-48 flex items-center justify-center border-2 border-dashed border-gray-100 rounded-lg">
                        <span class="text-sm text-gray-400">Employer analytics ready for implementation</span>
                    </div>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-sm font-semibold text-gray-900 mb-4">Employer Actions</p>
                    <div class="space-y-2">
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-sm font-medium text-emerald-700 transition">
                            + Create Company
                        </button>
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-gray-50 hover:bg-gray-100 text-sm text-gray-700 transition">
                            + Invite Employee
                        </button>
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-gray-50 hover:bg-gray-100 text-sm text-gray-700 transition">
                            + Manage Departments
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Today's Status</p>
                    <p class="text-2xl font-semibold text-gray-900">Not Checked In</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Check In Time</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Check Out Time</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Pending Requests</p>
                    <p class="text-2xl font-semibold text-gray-900">--</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 border border-gray-100">
                    <p class="text-sm font-semibold text-gray-900 mb-4">Attendance</p>
                    <div class="h-48 flex items-center justify-center border-2 border-dashed border-gray-100 rounded-lg">
                        <span class="text-sm text-gray-400">Employee attendance ready for implementation</span>
                    </div>
                </div>
                <div class="bg-white p-6 border border-gray-100">
                    <p class="text-sm font-semibold text-gray-900 mb-4">Employee Actions</p>
                    <div class="space-y-2">
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-green-50 hover:bg-green-100 text-sm font-medium text-green-700 transition">
                            Check In
                        </button>
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-orange-50 hover:bg-orange-100 text-sm font-medium text-orange-700 transition">
                            Check Out
                        </button>
                        <button class="w-full text-left px-4 py-3 rounded-lg bg-gray-50 hover:bg-gray-100 text-sm text-gray-700 transition">
                            + Create Leave Request
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </main>
@endsection
