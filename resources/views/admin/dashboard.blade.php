@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="container">
	<div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row p-3">
            <div>
                <h3 class="fw-bold mb-3"><i data-lucide="home" style="width:22px;height:22px;vertical-align:text-bottom"></i> Dashboard</h3>
            </div>
            {{-- <div class="ms-md-auto py-2 py-md-0">
                <a href="{{ route('admin.clear-cache') }}" class="btn btn-label-info btn-round me-2 mb-2">Cache Clear</a>
                @if($isDown)
                @can('maintenance-off')
                <form action="{{ route('maintenance.off') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-label-danger btn-round mb-2">Maintenance Off</button>
                </form>
                @endcan
                @else
                @can('maintenance-on')
                <form action="{{ route('maintenance.on') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-label-success btn-round mb-2">Maintenance On</button>
                </form>
                @endcan
                @endif
            </div> --}}
        </div>

        {{-- Stat Cards --}}
        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <div class="stat-card stat-card-secondary">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="package"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Total Product</p>
                            <h3 class="stat-card-value">345</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:14px;height:14px"></i>
                                +12%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="stat-card stat-card-success">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="folder-tree"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Total Category</p>
                            <h3 class="stat-card-value">345</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:14px;height:14px"></i>
                                +8%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="stat-card stat-card-info">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="users"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Subscribers</p>
                            <h3 class="stat-card-value">1,303</h3>
                            <span class="stat-card-change up">
                                <i data-lucide="trending-up" style="width:14px;height:14px"></i>
                                +5%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="stat-card stat-card-primary">
                    <div class="stat-card-body">
                        <div class="stat-card-icon">
                            <i data-lucide="user-check"></i>
                        </div>
                        <div class="stat-card-content">
                            <p class="stat-card-label">Total Customer</p>
                            <h3 class="stat-card-value">1,345</h3>
                            <span class="stat-card-change down">
                                <i data-lucide="trending-down" style="width:14px;height:14px"></i>
                                -2%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 1: Line + Donut --}}
        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Sales & Purchase</div>
                            <div class="card-tools">
                                <div class="dropdown">
                                    <button class="btn btn-sm border border-dark dropdown-toggle me-0" type="button" data-bs-toggle="dropdown">
                                        2025
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#">2024</a>
                                        <a class="dropdown-item" href="#">2023</a>
                                        <a class="dropdown-item" href="#">2022</a>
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
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Orders</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="ordersChart"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 2: Bar + Pie --}}
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Weekly Revenue</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="revenueChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Traffic Sources</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="trafficChart"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Widgets Row --}}
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title"><i data-lucide="clock" style="width:16px;height:16px;vertical-align:text-bottom"></i> Recent Orders</div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr><td class="ps-3 py-2">#ORD-1024</td><td>John Doe</td><td class="text-end pe-3"><span class="badge bg-success bg-opacity-10 text-success px-2 py-1">Completed</span></td></tr>
                                    <tr><td class="ps-3 py-2">#ORD-1023</td><td>Jane Smith</td><td class="text-end pe-3"><span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">Pending</span></td></tr>
                                    <tr><td class="ps-3 py-2">#ORD-1022</td><td>Mike Johnson</td><td class="text-end pe-3"><span class="badge bg-info bg-opacity-10 text-info px-2 py-1">Processing</span></td></tr>
                                    <tr><td class="ps-3 py-2">#ORD-1021</td><td>Sarah Lee</td><td class="text-end pe-3"><span class="badge bg-success bg-opacity-10 text-success px-2 py-1">Completed</span></td></tr>
                                    <tr><td class="ps-3 py-2">#ORD-1020</td><td>Tom Brown</td><td class="text-end pe-3"><span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">Cancelled</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title"><i data-lucide="trending-up" style="width:16px;height:16px;vertical-align:text-bottom"></i> Top Products</div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr><td class="ps-3 py-2"><i data-lucide="shirt" style="width:14px;height:14px"></i> Summer T-Shirt</td><td class="text-end pe-3">1,245 sold</td></tr>
                                    <tr><td class="ps-3 py-2"><i data-lucide="watch" style="width:14px;height:14px"></i> Smart Watch</td><td class="text-end pe-3">987 sold</td></tr>
                                    <tr><td class="ps-3 py-2"><i data-lucide="headphones" style="width:14px;height:14px"></i> Wireless Buds</td><td class="text-end pe-3">876 sold</td></tr>
                                    <tr><td class="ps-3 py-2"><i data-lucide="smartphone" style="width:14px;height:14px"></i> Phone Case</td><td class="text-end pe-3">654 sold</td></tr>
                                    <tr><td class="ps-3 py-2"><i data-lucide="backpack" style="width:14px;height:14px"></i> Laptop Bag</td><td class="text-end pe-3">432 sold</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title"><i data-lucide="globe" style="width:16px;height:16px;vertical-align:text-bottom"></i> Browsers</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#4A90D9;border-radius:50%;padding:0"></span>
                            <span>Chrome</span>
                            <span class="ms-auto fw-bold">48%</span>
                            <div class="progress ms-3" style="width:80px;height:6px;border-radius:3px;">
                                <div class="progress-bar" style="width:48%;background:#4A90D9;border-radius:3px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#6BA3E8;border-radius:50%;padding:0"></span>
                            <span>Firefox</span>
                            <span class="ms-auto fw-bold">24%</span>
                            <div class="progress ms-3" style="width:80px;height:6px;border-radius:3px;">
                                <div class="progress-bar" style="width:24%;background:#6BA3E8;border-radius:3px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#a0c4f0;border-radius:50%;padding:0"></span>
                            <span>Safari</span>
                            <span class="ms-auto fw-bold">16%</span>
                            <div class="progress ms-3" style="width:80px;height:6px;border-radius:3px;">
                                <div class="progress-bar" style="width:16%;background:#a0c4f0;border-radius:3px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge me-2" style="width:10px;height:10px;background:#c5d8f0;border-radius:50%;padding:0"></span>
                            <span>Edge</span>
                            <span class="ms-auto fw-bold">8%</span>
                            <div class="progress ms-3" style="width:80px;height:6px;border-radius:3px;">
                                <div class="progress-bar" style="width:8%;background:#c5d8f0;border-radius:3px"></div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge me-2" style="width:10px;height:10px;background:#e2e8f0;border-radius:50%;padding:0"></span>
                            <span>Others</span>
                            <span class="ms-auto fw-bold">4%</span>
                            <div class="progress ms-3" style="width:80px;height:6px;border-radius:3px;">
                                <div class="progress-bar" style="width:4%;background:#e2e8f0;border-radius:3px"></div>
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
    .apexcharts-tooltip { border-radius: 10px !important; border: none !important; box-shadow: 0 4px 16px rgba(0,0,0,0.08) !important; }
    .apexcharts-legend-text { font-family: inherit !important; }
    .progress { background: #f1f5f9 !important; }
</style>
@endpush

@push('scripts')
<script>
    var blue = '#4A90D9', lightBlue = '#6BA3E8', green = '#35cd3a', orange = '#ffa534', red = '#f3545d', purple = '#6861ce';

    // --- Sales & Purchase (Line Chart) ---
    var salesOptions = {
        chart: { type: 'line', height: 300, toolbar: { show: false }, zoom: { enabled: false } },
        colors: [blue, green],
        series: [
            { name: 'Sales', data: [12000, 15000, 17000, 20000, 24000, 27000, 30000, 32000, 35000, 40000, 43000, 50000] },
            { name: 'Purchase', data: [8000, 10000, 12000, 13000, 16000, 18000, 19000, 21000, 22000, 25000, 27000, 30000] }
        ],
        xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: { labels: { formatter: function(v) { return '$' + v.toLocaleString(); } } },
        stroke: { curve: 'smooth', width: 2.5 },
        markers: { size: 0, hover: { size: 6 } },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { y: { formatter: function(v) { return '$' + v.toLocaleString(); } } }
    };
    new ApexCharts(document.querySelector('#salesChart'), salesOptions).render();

    // --- Orders (Donut Chart) ---
    var ordersOptions = {
        chart: { type: 'donut', height: 280 },
        colors: [blue, green, red],
        series: [20, 100, 30],
        labels: ['Pending', 'Delivered', 'Cancelled'],
        plotOptions: { pie: { donut: { size: '70%', labels: { show: true, name: { show: true }, value: { show: true, fontSize: '18px', fontWeight: 700, color: '#1e293b' }, total: { show: true, label: 'Total', fontSize: '13px', fontWeight: 500, color: '#94a3b8', formatter: function() { return '150'; } } } } } },
        dataLabels: { enabled: false },
        legend: { position: 'bottom' },
        stroke: { show: false },
        tooltip: { y: { formatter: function(v) { return v + ' orders'; } } }
    };
    new ApexCharts(document.querySelector('#ordersChart'), ordersOptions).render();

    // --- Weekly Revenue (Bar Chart) ---
    var revenueOptions = {
        chart: { type: 'bar', height: 280, toolbar: { show: false } },
        colors: [blue, lightBlue],
        series: [
            { name: 'Revenue', data: [3200, 4100, 2800, 5100, 4700, 6000, 5500] },
            { name: 'Expenses', data: [2100, 2500, 1800, 2800, 2600, 3200, 3000] }
        ],
        xaxis: { categories: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: { labels: { formatter: function(v) { return '$' + v.toLocaleString(); } } },
        plotOptions: { bar: { borderRadius: 6, columnWidth: '55%', horizontal: false } },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { y: { formatter: function(v) { return '$' + v.toLocaleString(); } } }
    };
    new ApexCharts(document.querySelector('#revenueChart'), revenueOptions).render();

    // --- Traffic Sources (Pie Chart) ---
    var trafficOptions = {
        chart: { type: 'pie', height: 280 },
        colors: [blue, lightBlue, '#a0c4f0', '#c5d8f0', '#e2e8f0'],
        series: [48, 24, 16, 8, 4],
        labels: ['Chrome', 'Firefox', 'Safari', 'Edge', 'Others'],
        dataLabels: { enabled: true, formatter: function(v) { return v.toFixed(0) + '%'; }, style: { fontSize: '12px', fontWeight: 600 } },
        legend: { position: 'bottom' },
        stroke: { show: false },
        tooltip: { y: { formatter: function(v) { return v + '%'; } } }
    };
    new ApexCharts(document.querySelector('#trafficChart'), trafficOptions).render();
</script>
@endpush
@endsection