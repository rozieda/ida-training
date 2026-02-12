@extends('layouts.hr-layout')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h3 class="fw-bold mb-1">HR Management Center 🏢</h3>
                        <p class="text-muted mb-0">Hello {{ Auth::user()->first_name }}, managing employees and leaves today.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HR Stats Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-info h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">850</div>
                        <i class="cil-people fs-4"></i>
                    </div>
                    <div class="fw-semibold">Active Employees</div>
                    <div class="small opacity-75 mt-2">
                        +12 new this week
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-warning h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">24</div>
                        <i class="cil-calendar-check fs-4"></i>
                    </div>
                    <div class="fw-semibold">Leave Requests</div>
                    <div class="small opacity-75 mt-2">
                        10 pending approval
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-success h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">98%</div>
                        <i class="cil-thumb-up fs-4"></i>
                    </div>
                    <div class="fw-semibold">Payroll Status</div>
                    <div class="small opacity-75 mt-2">
                        Ready for verification
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4 text-white gradient-danger h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="fs-2 fw-bold">15</div>
                        <i class="cil-briefcase fs-4"></i>
                    </div>
                    <div class="fw-semibold">Job Openings</div>
                    <div class="small opacity-75 mt-2">
                        5 new applications today
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Leave Trends Chart -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header border-0">
                    <h5 class="fw-bold mb-0">Monthly Leave Trends</h5>
                </div>
                <div class="card-body">
                    <canvas id="hrChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- HR Tasks / Activities -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header border-0">
                    <h5 class="fw-bold mb-0">Priority Tasks</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item p-3 border-0 border-start border-4 border-warning mb-2 bg-light mx-3 rounded">
                            <h6 class="mb-1 fw-bold">Review Annual Leaves</h6>
                            <p class="small text-muted mb-0">5 pending requests from IT Dept.</p>
                        </div>
                        <div class="list-group-item p-3 border-0 border-start border-4 border-info mb-2 bg-light mx-3 rounded">
                            <h6 class="mb-1 fw-bold">Update EPF Numbers</h6>
                            <p class="small text-muted mb-0">Missing details for 3 new hires.</p>
                        </div>
                        <div class="list-group-item p-3 border-0 border-start border-4 border-success mb-2 bg-light mx-3 rounded">
                            <h6 class="mb-1 fw-bold">Schedule Interviews</h6>
                            <p class="small text-muted mb-0">Frontend Dev position - 4 candidates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('hrChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Approved Leaves',
                    data: [45, 32, 56, 28, 41, 60],
                    backgroundColor: '#3399ff',
                    borderRadius: 5
                }, {
                    label: 'Sick Leaves',
                    data: [12, 18, 10, 15, 8, 12],
                    backgroundColor: '#f9b115',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection