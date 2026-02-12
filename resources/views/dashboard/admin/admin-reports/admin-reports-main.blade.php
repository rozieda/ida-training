@extends('layouts.admin-layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-0">Organizational Reports</h4>
            <p class="text-muted">Visual analytics and organizational metrics at a glance.</p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-soft-primary p-3 rounded-3 me-3">
                        <i class="cil-people fs-2 text-primary"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['total_users'] }}</div>
                        <div class="text-muted text-uppercase fw-semibold small">Total Workforce</div>
                    </div>
                </div>
                <div class="bg-primary" style="height: 4px;"></div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-soft-info p-3 rounded-3 me-3">
                        <i class="cil-bank fs-2 text-info"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['total_departments'] }}</div>
                        <div class="text-muted text-uppercase fw-semibold small">Active Departments</div>
                    </div>
                </div>
                <div class="bg-info" style="height: 4px;"></div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-soft-warning p-3 rounded-3 me-3">
                        <i class="cil-notes fs-2 text-warning"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['pending_leaves'] }}</div>
                        <div class="text-muted text-uppercase fw-semibold small">Pending Requests</div>
                    </div>
                </div>
                <div class="bg-warning" style="height: 4px;"></div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Workforce Composition</h6>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="roleChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Gender Diversity</h6>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="genderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Bar Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Leave Types Distribution</h6>
                </div>
                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="leaveChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(50, 31, 219, 0.1) !important; }
    .bg-soft-info { background-color: rgba(51, 153, 255, 0.1) !important; }
    .bg-soft-warning { background-color: rgba(249, 177, 21, 0.1) !important; }
    
    .card {
        border-radius: 15px;
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Role Distribution Chart
        const roleCtx = document.getElementById('roleChart').getContext('2d');
        new Chart(roleCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($roleCounts)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($roleCounts)) !!},
                    backgroundColor: ['#e55353', '#3399ff', '#2eb85c'],
                    hoverOffset: 15,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Gender Distribution Chart
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        new Chart(genderCtx, {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_keys($genderCounts)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($genderCounts)) !!},
                    backgroundColor: ['#321fdb', '#f9b115', '#3399ff', '#e55353'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                }
            }
        });

        // Leave Bar Chart
        const leaveCtx = document.getElementById('leaveChart').getContext('2d');
        new Chart(leaveCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($leaveTypeStats)) !!},
                datasets: [{
                    label: 'Number of Requests',
                    data: {!! json_encode(array_values($leaveTypeStats)) !!},
                    backgroundColor: '#321fdb',
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection
