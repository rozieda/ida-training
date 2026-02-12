@extends('layouts.admin-layout')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h3 class="fw-bold mb-1">Welcome back, {{ Auth::user()->first_name }}! 👋</h3>
                        <p class="text-muted mb-0">Here's what's happening in your organization today.</p>
                    </div>
                    <div class="d-none d-md-block text-end">
                        <a href="{{ route('admin.reports.download') }}" class="btn btn-outline-primary me-2">Download Report</a>
                        <button class="btn btn-primary" data-coreui-toggle="modal" data-coreui-target="#addUserModal">Add New User</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-primary h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">1,245</div>
                        <i class="cil-people fs-4"></i>
                    </div>
                    <div class="fw-semibold">Total Employees</div>
                    <div class="small opacity-75 mt-2">
                        <i class="cil-arrow-top"></i> 12% increase this month
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-info h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">85</div>
                        <i class="cil-task fs-4"></i>
                    </div>
                    <div class="fw-semibold">Pending Approvals</div>
                    <div class="small opacity-75 mt-2">
                        <i class="cil-check"></i> 5 processed today
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-success h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">92%</div>
                        <i class="cil-chart-line fs-4"></i>
                    </div>
                    <div class="fw-semibold">Attendance Rate</div>
                    <div class="small opacity-75 mt-2">
                        <i class="cil-arrow-top"></i> 3% above average
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-warning h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">RM 45k</div>
                        <i class="cil-wallet fs-4"></i>
                    </div>
                    <div class="fw-semibold">Budget Used</div>
                    <div class="small opacity-75 mt-2">
                        <i class="cil-warning"></i> 82% of monthly target
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Analytics Chart -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Employment Statistics</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-coreui-toggle="dropdown">Last 12 Months</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Last 30 Days</a>
                            <a class="dropdown-item" href="#">Last 6 Months</a>
                            <a class="dropdown-item" href="#">Last Year</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="mainChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="fw-bold mb-0">Recent Activities</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item p-3">
                            <div class="d-flex">
                                <div class="avatar bg-light text-primary p-2 rounded-circle me-3">
                                    <i class="cil-user"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-semibold">New Employee Onboarded</p>
                                    <p class="small text-muted mb-0">Sarah Jenkins joined IT Dept.</p>
                                </div>
                                <div class="ms-auto small text-muted">2m</div>
                            </div>
                        </div>
                        <div class="list-group-item p-3">
                            <div class="d-flex">
                                <div class="avatar bg-light text-success p-2 rounded-circle me-3">
                                    <i class="cil-check"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-semibold">Leave Request Approved</p>
                                    <p class="small text-muted mb-0">John Doe's sick leave approved.</p>
                                </div>
                                <div class="ms-auto small text-muted">1h</div>
                            </div>
                        </div>
                        <div class="list-group-item p-3">
                            <div class="d-flex">
                                <div class="avatar bg-light text-warning p-2 rounded-circle me-3">
                                    <i class="cil-warning"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-semibold">Payroll Warning</p>
                                    <p class="small text-muted mb-0">EPF calculations pending for 3 users.</p>
                                </div>
                                <div class="ms-auto small text-muted">5h</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-white border-top-0 py-3">
                    <a href="#" class="btn btn-sm btn-link text-decoration-none fw-bold">View All Activities</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('mainChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'New Hires',
                    data: [12, 19, 3, 5, 2, 3, 20, 33, 25, 12, 19, 30],
                    borderColor: '#321fdb',
                    backgroundColor: 'rgba(50, 31, 219, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection