@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('content')
<div class="container">
    <div class="page-inner">

        {{-- Premium Dark Hero Banner --}}
        <div class="card dash-hero-card mb-4 p-4">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="dash-hero-badge"><i data-lucide="sparkles" style="width:14px;height:14px" class="me-1"></i> Admin Dashboard</span>
                        <span class="dash-hero-badge"><i data-lucide="calendar" style="width:14px;height:14px" class="me-1"></i> {{ now()->format('M d, Y') }}</span>
                    </div>
                    <h2 class="dash-hero-title mb-2">Welcome back, {{ auth()->user()->name }}!</h2>
                    <p class="text-white-50 mb-0">Here is your live user and organisation overview for today.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex gap-2 justify-content-lg-end">
                    @can('user-view')
                    <a href="{{ route('users.index') }}" class="btn btn-light fw-bold px-3 shadow-sm">
                        <i data-lucide="users" style="width:16px;height:16px" class="me-1 text-primary"></i> Manage Users
                    </a>
                    @endcan
                </div>
            </div>
        </div>

        {{-- 4 Key Premium Metric Cards --}}
        <div class="row g-3 mb-4">
            {{-- Total Users --}}
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card-premium p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-semibold tracking-wider">Total Users</span>
                        <div class="stat-icon-wrapper stat-icon-primary">
                            <i data-lucide="users"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="stat-value-lg mb-0">{{ number_format($stats['total_users']) }}</h3>
                        <span class="badge bg-primary-subtle text-primary border border-primary small">All Time</span>
                    </div>
                </div>
            </div>

            {{-- Active Users --}}
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card-premium p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-semibold tracking-wider">Active Users</span>
                        <div class="stat-icon-wrapper stat-icon-success">
                            <i data-lucide="check-circle"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="stat-value-lg mb-0">{{ number_format($stats['active_users']) }}</h3>
                        <span class="badge bg-success-subtle text-success border border-success small"><span class="status-dot status-dot-success me-1"></span>Enabled</span>
                    </div>
                </div>
            </div>

            {{-- Inactive Users --}}
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card-premium p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-semibold tracking-wider">Inactive Users</span>
                        <div class="stat-icon-wrapper stat-icon-warning">
                            <i data-lucide="user-x"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="stat-value-lg mb-0">{{ number_format($stats['inactive_users']) }}</h3>
                        <span class="badge bg-warning-subtle text-warning border border-warning small"><span class="status-dot status-dot-warning me-1"></span>Disabled</span>
                    </div>
                </div>
            </div>

            {{-- New This Month --}}
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card-premium p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-semibold tracking-wider">New This Month</span>
                        <div class="stat-icon-wrapper stat-icon-info">
                            <i data-lucide="user-plus"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="stat-value-lg mb-0">{{ number_format($stats['new_this_month']) }}</h3>
                        <span class="badge bg-info-subtle text-info border border-info small">{{ now()->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Account Status Progress --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm p-3" style="background: linear-gradient(135deg, #fff 0%, #f8fafc 100%); border-radius: 16px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-success bg-opacity-10 text-success rounded-3">
                                <i data-lucide="shield-check" style="width:20px;height:20px"></i>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Email Verified Accounts</span>
                                <h4 class="fw-bold text-dark mb-0">{{ number_format($stats['verified_users']) }}</h4>
                            </div>
                        </div>
                        <span class="badge bg-success">Verified</span>
                    </div>
                    @php
                        $verifiedPct = $stats['total_users'] > 0 ? min(100, round(($stats['verified_users'] / $stats['total_users']) * 100)) : 0;
                    @endphp
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $verifiedPct }}%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">{{ $verifiedPct }}% of all users have a verified email address</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm p-3" style="background: linear-gradient(135deg, #fff 0%, #f8fafc 100%); border-radius: 16px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3">
                                <i data-lucide="shield" style="width:20px;height:20px"></i>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Total Roles</span>
                                <h4 class="fw-bold text-dark mb-0">{{ number_format($stats['total_roles']) }}</h4>
                            </div>
                        </div>
                        <span class="badge bg-primary">Structure</span>
                    </div>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $stats['total_users'] > 0 ? min(100, round(($stats['total_roles'] / $stats['total_users']) * 100)) : 0 }}%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">{{ number_format($stats['superadmins']) }} superadmin account(s) with full access</small>
                </div>
            </div>
        </div>

        {{-- Analytics Chart & Role Distribution --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i data-lucide="trending-up" class="me-2 text-primary" style="width:18px;height:18px"></i> User Registration Trend
                        </h5>
                        <span class="badge bg-light text-muted border">Last 6 Months</span>
                    </div>
                    <div class="card-body">
                        <div id="userTrendChart" style="min-height: 280px;"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i data-lucide="pie-chart" class="me-2 text-primary" style="width:18px;height:18px"></i> Role Breakdown
                        </h5>
                        <span class="badge bg-light text-muted border">Users</span>
                    </div>
                    <div class="card-body">
                        <div id="roleBreakdownChart" style="min-height: 200px;"></div>
                        <div class="mt-3">
                            @forelse($roleBreakdown as $role)
                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span class="text-muted">{{ $role['name'] }}</span>
                                <strong class="text-dark">{{ number_format($role['count']) }} Users</strong>
                            </div>
                            @empty
                            <div class="small text-muted">No roles have been created yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Users Table Widget --}}
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
                <h5 class="fw-bold mb-0 text-dark">
                    <i data-lucide="list" class="me-2 text-primary" style="width:18px;height:18px"></i> Recently Registered Users
                </h5>
                @can('user-view')
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-link text-decoration-none">View All Users &rarr;</a>
                @endcan
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Username</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $recentUser)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initial bg-primary-subtle text-primary">
                                            {{ strtoupper(substr($recentUser->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark">{{ $recentUser->name ?? 'N/A' }}</strong>
                                            <small class="text-muted">{{ $recentUser->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $recentUser->username }}</td>
                                <td>
                                    @forelse($recentUser->roles as $role)
                                        <span class="badge badge-secondary text-white mx-1">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-muted small">No Role</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if($recentUser->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td><small>{{ $recentUser->created_at->format('M d, Y') }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No users have been registered yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ApexChart: User Registration Trend
    var trendOptions = {
        series: [{
            name: 'New Users',
            data: @json($monthlyCounts)
        }],
        chart: {
            type: 'area',
            height: 290,
            toolbar: { show: false },
            fontFamily: 'Public Sans, sans-serif'
        },
        colors: ['#4f46e5'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2.5 },
        xaxis: {
            categories: @json($monthlyLabels),
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: [
            {
                title: { text: 'Users' },
                labels: {
                    formatter: function (val) { return Math.round(val); }
                }
            }
        ],
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4
        }
    };

    var trendChart = new ApexCharts(document.querySelector("#userTrendChart"), trendOptions);
    trendChart.render();

    // ApexChart: Role Breakdown Donut
    var roleNames = @json($roleBreakdown->pluck('name'));
    var roleCounts = @json($roleBreakdown->pluck('count'));

    var donutOptions = {
        series: roleCounts.length > 0 ? roleCounts : [1],
        labels: roleNames.length > 0 ? roleNames : ['No Data'],
        chart: {
            type: 'donut',
            height: 200,
            fontFamily: 'Public Sans, sans-serif'
        },
        colors: ['#4f46e5', '#06b6d4', '#f59e0b', '#10b981', '#ec4899'],
        legend: { show: false },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '72%'
                }
            }
        }
    };

    var donutChart = new ApexCharts(document.querySelector("#roleBreakdownChart"), donutOptions);
    donutChart.render();
});
</script>
@endpush
