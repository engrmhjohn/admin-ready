@extends('layouts.admin')
@section('title', 'Executive Dashboard')
@section('content')
<div class="container-fluid p-0">
	<div class="page-inner mt-5">
        
        {{-- Executive Hero Banner --}}
        <div class="hero-dashboard-card mb-4 mt-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge-hero">
                            <i data-lucide="sparkles" class="me-1" style="width:14px;height:14px;display:inline-block;vertical-align:middle;"></i> Executive Overview
                        </span>
                        <span class="badge-hero">
                            <i data-lucide="calendar" class="me-1" style="width:14px;height:14px;display:inline-block;vertical-align:middle;"></i> {{ date('F j, Y') }}
                        </span>
                    </div>
                    <h1 class="hero-title">Welcome back, {{ Auth::user()->name }}!</h1>
                    <p class="hero-subtitle mb-0">Here is your live enterprise performance, active users, and system metrics overview.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @can('user-create')
                    <a href="{{ route('users.index') }}" class="btn btn-primary shadow-lg">
                        <i data-lucide="user-plus" style="width:16px;height:16px"></i> Add New User
                    </a>
                    @endcan
                    @can('setting-view')
                    <a href="{{ route('settings.index') }}" class="btn btn-label-secondary">
                        <i data-lucide="sliders" style="width:16px;height:16px"></i> Settings
                    </a>
                    @endcan
                </div>
            </div>
        </div>

        {{-- Stat Cards Grid --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card stat-card-primary">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="package"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Total Products</p>
                            <h3 class="stat-card-value">345</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:12px;height:12px"></i>
                                +12.4% vs last month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card stat-card-success">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="folder-tree"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Categories</p>
                            <h3 class="stat-card-value">48</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:12px;height:12px"></i>
                                +8.2% vs last month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card stat-card-info">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="users"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Active Users</p>
                            <h3 class="stat-card-value">1,303</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:12px;height:12px"></i>
                                +5.1% vs last month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card stat-card-warning">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="shopping-cart"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Total Orders</p>
                            <h3 class="stat-card-value">1,345</h3>
                            <span class="stat-card-change down">
                                <i data-lucide="trending-down" style="width:12px;height:12px"></i>
                                -1.8% vs last month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 1: Line + Donut --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="line-chart" class="text-primary" style="width:18px;height:18px"></i> Revenue & Purchase Analytics
                            </div>
                            <div class="card-tools">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Year 2026
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="#">Year 2026</a>
                                        <a class="dropdown-item" href="#">Year 2025</a>
                                        <a class="dropdown-item" href="#">Year 2024</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="salesChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="pie-chart" class="text-primary" style="width:18px;height:18px"></i> Order Distribution
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div id="ordersChart" class="w-100"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 2: Bar + Pie --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="bar-chart-2" class="text-primary" style="width:18px;height:18px"></i> Weekly Revenue vs Expenses
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="revenueChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="globe" class="text-primary" style="width:18px;height:18px"></i> Traffic Sources & Browsers
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="trafficChart"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Widgets Row --}}
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="clock" class="text-primary" style="width:18px;height:18px"></i> Recent Transactions
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive border-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th class="text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td class="fw-semibold">#ORD-1024</td><td>John Doe</td><td class="text-end"><span class="badge badge-success-soft">Completed</span></td></tr>
                                    <tr><td class="fw-semibold">#ORD-1023</td><td>Jane Smith</td><td class="text-end"><span class="badge badge-warning-soft">Pending</span></td></tr>
                                    <tr><td class="fw-semibold">#ORD-1022</td><td>Mike Johnson</td><td class="text-end"><span class="badge badge-info-soft">Processing</span></td></tr>
                                    <tr><td class="fw-semibold">#ORD-1021</td><td>Sarah Lee</td><td class="text-end"><span class="badge badge-success-soft">Completed</span></td></tr>
                                    <tr><td class="fw-semibold">#ORD-1020</td><td>Tom Brown</td><td class="text-end"><span class="badge badge-danger-soft">Cancelled</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="trending-up" class="text-primary" style="width:18px;height:18px"></i> Top Performing Products
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive border-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Sales Count</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><i data-lucide="shirt" class="me-2 text-primary" style="width:15px;height:15px"></i> Summer T-Shirt</td><td class="text-end fw-bold">1,245 sold</td></tr>
                                    <tr><td><i data-lucide="watch" class="me-2 text-info" style="width:15px;height:15px"></i> Smart Watch</td><td class="text-end fw-bold">987 sold</td></tr>
                                    <tr><td><i data-lucide="headphones" class="me-2 text-success" style="width:15px;height:15px"></i> Wireless Buds</td><td class="text-end fw-bold">876 sold</td></tr>
                                    <tr><td><i data-lucide="smartphone" class="me-2 text-warning" style="width:15px;height:15px"></i> Phone Case</td><td class="text-end fw-bold">654 sold</td></tr>
                                    <tr><td><i data-lucide="backpack" class="me-2 text-danger" style="width:15px;height:15px"></i> Laptop Bag</td><td class="text-end fw-bold">432 sold</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">
                                <i data-lucide="activity" class="text-primary" style="width:18px;height:18px"></i> System Browsers
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#6366f1;border-radius:50%;padding:0"></span>
                            <span class="fw-semibold">Google Chrome</span>
                            <span class="ms-auto fw-bold text-dark">48%</span>
                            <div class="progress ms-3" style="width:90px;height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:48%;background:#6366f1;border-radius:4px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#0ea5e9;border-radius:50%;padding:0"></span>
                            <span class="fw-semibold">Mozilla Firefox</span>
                            <span class="ms-auto fw-bold text-dark">24%</span>
                            <div class="progress ms-3" style="width:90px;height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:24%;background:#0ea5e9;border-radius:4px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#10b981;border-radius:50%;padding:0"></span>
                            <span class="fw-semibold">Apple Safari</span>
                            <span class="ms-auto fw-bold text-dark">16%</span>
                            <div class="progress ms-3" style="width:90px;height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:16%;background:#10b981;border-radius:4px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#f59e0b;border-radius:50%;padding:0"></span>
                            <span class="fw-semibold">Microsoft Edge</span>
                            <span class="ms-auto fw-bold text-dark">8%</span>
                            <div class="progress ms-3" style="width:90px;height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:8%;background:#f59e0b;border-radius:4px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge me-2" style="width:10px;height:10px;background:#cbd5e1;border-radius:50%;padding:0"></span>
                            <span class="fw-semibold">Other Sources</span>
                            <span class="ms-auto fw-bold text-dark">4%</span>
                            <div class="progress ms-3" style="width:90px;height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:4%;background:#cbd5e1;border-radius:4px"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('styles')
<style>
    .apexcharts-tooltip {
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1) !important;
        font-family: inherit !important;
    }
    .apexcharts-legend-text { font-family: inherit !important; color: #475569 !important; font-weight: 500 !important; }
    .progress { background: #f1f5f9 !important; overflow: hidden; }
</style>
@endpush

@push('scripts')
<script>
    var primaryColor = '#6366f1', successColor = '#10b981', infoColor = '#0ea5e9', warningColor = '#f59e0b', dangerColor = '#ef4444';

    // --- Sales & Purchase (Area Chart with Gradient) ---
    var salesOptions = {
        chart: { type: 'area', height: 320, toolbar: { show: false }, zoom: { enabled: false } },
        colors: [primaryColor, successColor],
        series: [
            { name: 'Revenue', data: [14000, 18000, 21000, 26000, 31000, 35000, 39000, 42000, 45000, 51000, 56000, 64000] },
            { name: 'Purchases', data: [9000, 11000, 13000, 15000, 18000, 21000, 23000, 25000, 27000, 31000, 34000, 38000] }
        ],
        fill: {
            type: 'gradient',
            gradient: { opacityFrom: 0.35, opacityTo: 0.03 }
        },
        xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: { labels: { formatter: function(v) { return '$' + v.toLocaleString(); } } },
        stroke: { curve: 'smooth', width: 3 },
        markers: { size: 0, hover: { size: 6 } },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { y: { formatter: function(v) { return '$' + v.toLocaleString(); } } }
    };
    new ApexCharts(document.querySelector('#salesChart'), salesOptions).render();

    // --- Orders (Donut Chart) ---
    var ordersOptions = {
        chart: { type: 'donut', height: 300 },
        colors: [infoColor, successColor, dangerColor],
        series: [25, 110, 15],
        labels: ['Processing', 'Delivered', 'Cancelled'],
        plotOptions: { pie: { donut: { size: '72%', labels: { show: true, name: { show: true }, value: { show: true, fontSize: '20px', fontWeight: 800, color: '#0f172a' }, total: { show: true, label: 'Total Orders', fontSize: '13px', fontWeight: 600, color: '#64748b', formatter: function() { return '150'; } } } } } },
        dataLabels: { enabled: false },
        legend: { position: 'bottom' },
        stroke: { show: false },
        tooltip: { y: { formatter: function(v) { return v + ' orders'; } } }
    };
    new ApexCharts(document.querySelector('#ordersChart'), ordersOptions).render();

    // --- Weekly Revenue (Rounded Bar Chart) ---
    var revenueOptions = {
        chart: { type: 'bar', height: 300, toolbar: { show: false } },
        colors: [primaryColor, infoColor],
        series: [
            { name: 'Revenue', data: [3600, 4800, 3200, 5800, 5200, 6800, 6100] },
            { name: 'Expenses', data: [2200, 2700, 1900, 3100, 2900, 3600, 3300] }
        ],
        xaxis: { categories: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: { labels: { formatter: function(v) { return '$' + v.toLocaleString(); } } },
        plotOptions: { bar: { borderRadius: 8, columnWidth: '50%', horizontal: false } },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { y: { formatter: function(v) { return '$' + v.toLocaleString(); } } }
    };
    new ApexCharts(document.querySelector('#revenueChart'), revenueOptions).render();

    // --- Traffic Sources (Pie Chart) ---
    var trafficOptions = {
        chart: { type: 'pie', height: 300 },
        colors: [primaryColor, infoColor, successColor, warningColor, '#cbd5e1'],
        series: [48, 24, 16, 8, 4],
        labels: ['Chrome', 'Firefox', 'Safari', 'Edge', 'Others'],
        dataLabels: { enabled: true, formatter: function(v) { return v.toFixed(0) + '%'; }, style: { fontSize: '12px', fontWeight: 700 } },
        legend: { position: 'bottom' },
        stroke: { show: false },
        tooltip: { y: { formatter: function(v) { return v + '%'; } } }
    };
    new ApexCharts(document.querySelector('#trafficChart'), trafficOptions).render();
</script>
@endpush
@endsection