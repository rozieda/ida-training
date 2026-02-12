@extends('layouts.employee-layout')

@section('content')
<div class="container-fluid">
    <!-- Hero / Profile Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white p-4">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="avatar avatar-xl bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}
                        </div>
                    </div>
                    <div class="col px-4">
                        <h3 class="fw-bold mb-1">Hello, {{ Auth::user()->first_name }}! 👋</h3>
                        <p class="text-muted mb-0">Good to see you. You have <strong>3</strong> tasks requiring your attention today.</p>
                    </div>
                    <div class="col-auto d-none d-lg-block">
                        <div class="text-end">
                            <div class="small text-muted">Current Date</div>
                            <div class="fw-bold fs-5">{{ date('D, M d, Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card mb-4 text-white gradient-primary h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-1 fw-bold">14</div>
                        <i class="cil-beach-access fs-2"></i>
                    </div>
                    <div class="fw-semibold">Leaves Remaining</div>
                    <div class="small opacity-75 mt-2">Annual Leave Balance</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 text-white gradient-info h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-1 fw-bold">2</div>
                        <i class="cil-history fs-2"></i>
                    </div>
                    <div class="fw-semibold">Pending Requests</div>
                    <div class="small opacity-75 mt-2">Awaiting HR Approval</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 text-white gradient-success h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-1 fw-bold">95%</div>
                        <i class="cil-speedometer fs-2"></i>
                    </div>
                    <div class="fw-semibold">Monthly Attendance</div>
                    <div class="small opacity-75 mt-2">Excellent consistency!</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Outcomes / Results -->
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Results</h5>
                    <a href="#" class="btn btn-sm btn-link text-decoration-none">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Application</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Annual Leave (3 Days)</td>
                                    <td class="small">Mar 01, 2024</td>
                                    <td><span class="badge bg-success-gradient text-success border border-success px-2 py-1">Approved</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Medical Claim #829</td>
                                    <td class="small">Feb 15, 2024</td>
                                    <td><span class="badge bg-info-gradient text-info border border-info px-2 py-1">Processing</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Overtime Request</td>
                                    <td class="small">Feb 10, 2024</td>
                                    <td><span class="badge bg-danger-gradient text-danger border border-danger px-2 py-1">Rejected</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="#" class="btn btn-light w-100 p-3 text-center border-0 bg-opacity-10" style="background-color: #321fdb20">
                                <i class="cil-calendar-check fs-2 text-primary mb-2 d-block"></i>
                                <span class="small fw-bold">Apply Leave</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="btn btn-light w-100 p-3 text-center border-0 bg-opacity-10" style="background-color: #3399ff20">
                                <i class="cil-file fs-2 text-info mb-2 d-block"></i>
                                <span class="small fw-bold">View Report</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="btn btn-light w-100 p-3 text-center border-0 bg-opacity-10" style="background-color: #2eb85c20">
                                <i class="cil-money fs-2 text-success mb-2 d-block"></i>
                                <span class="small fw-bold">Payslip</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="btn btn-light w-100 p-3 text-center border-0 bg-opacity-10" style="background-color: #f9b11520">
                                <i class="cil-settings fs-2 text-warning mb-2 d-block"></i>
                                <span class="small fw-bold">Profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-gradient { background: rgba(46, 184, 92, 0.1); }
    .bg-info-gradient { background: rgba(51, 153, 255, 0.1); }
    .bg-danger-gradient { background: rgba(229, 83, 83, 0.1); }
</style>
@endsection