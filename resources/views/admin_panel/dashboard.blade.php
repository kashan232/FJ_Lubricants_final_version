@include('admin_panel.include.header_include')

<style>
    .fj-kpi-card {
        border: none;
        border-radius: 14px;
        padding: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 20px;
    }
    .fj-kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.14);
    }
    .fj-kpi-card.bg-purchases { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .fj-kpi-card.bg-sales { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .fj-kpi-card.bg-recoveries { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); color: #222; }
    .fj-kpi-card.bg-expenses { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }

    .fj-kpi-card .kpi-label {
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        opacity: 0.9;
        margin-bottom: 6px;
    }
    .fj-kpi-card .kpi-value {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }
    .fj-kpi-card .kpi-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 38px;
        opacity: 0.22;
    }
    .fj-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    }
    .fj-card .card-header {
        background: transparent;
        border-bottom: 1px solid #f0f2f5;
        padding: 16px 20px;
    }
    .fj-stat-mini {
        border-radius: 12px;
        padding: 16px 18px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        border-left: 4px solid #667eea;
    }
    .fj-stat-mini.s2 { border-left-color: #11998e; }
    .fj-stat-mini.s3 { border-left-color: #f7971e; }
    .fj-stat-mini.s4 { border-left-color: #eb3349; }
    .fj-stat-mini h4 { font-size: 22px; font-weight: 700; margin: 0; color: #212b36; }
    .fj-stat-mini span { font-size: 13px; color: #637381; font-weight: 500; }
    .fj-stat-mini .mini-icon {
        width: 44px; height: 44px; border-radius: 10px;
        background: #f4f6f8; display: flex; align-items: center; justify-content: center;
        color: #454f5b;
    }
</style>

<div class="main-wrapper">
    @include('admin_panel.include.navbar_include')

    @include('admin_panel.include.admin_sidebar_include')

    <div class="page-wrapper">
        <div class="content">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h4 class="mb-0 fw-bold">FJ Lubricants — Overview</h4>
                    <small class="text-muted">Live business summary &amp; analytics for {{ $year }}</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-white border btn-sm dropdown-toggle" type="button" id="yearDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Year: <strong>{{ $year }}</strong>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="yearDropdown">
                        @foreach($availableYears as $yr)
                            <li>
                                <a href="{{ route('home', ['year' => $yr]) }}" class="dropdown-item {{ $yr == $year ? 'active' : '' }}">
                                    {{ $yr }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Top Financial KPIs --}}
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-kpi-card bg-purchases">
                        <div class="kpi-label">Total Purchases</div>
                        <h3 class="kpi-value">Rs. {{ number_format($totalPurchases, 0) }}</h3>
                        <div class="kpi-icon"><i data-feather="shopping-bag"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-kpi-card bg-sales">
                        <div class="kpi-label">Total Local Sales</div>
                        <h3 class="kpi-value">Rs. {{ number_format($totalLocalSales, 0) }}</h3>
                        <div class="kpi-icon"><i data-feather="trending-up"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-kpi-card bg-recoveries">
                        <div class="kpi-label">Total Recoveries</div>
                        <h3 class="kpi-value">Rs. {{ number_format($totalRecoveries, 0) }}</h3>
                        <div class="kpi-icon"><i data-feather="dollar-sign"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-kpi-card bg-expenses">
                        <div class="kpi-label">Total Expenses</div>
                        <h3 class="kpi-value">Rs. {{ number_format($totalExpenses, 0) }}</h3>
                        <div class="kpi-icon"><i data-feather="credit-card"></i></div>
                    </div>
                </div>
            </div>

            {{-- Entity & Invoice Counts --}}
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-stat-mini">
                        <div>
                            <h4>{{ number_format($customersCount) }}</h4>
                            <span>Total Customers</span>
                        </div>
                        <div class="mini-icon"><i data-feather="users"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-stat-mini s2">
                        <div>
                            <h4>{{ number_format($vendorsCount) }}</h4>
                            <span>Total Vendors</span>
                        </div>
                        <div class="mini-icon"><i data-feather="user-check"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-stat-mini s3">
                        <div>
                            <h4>{{ number_format($productsCount) }}</h4>
                            <span>Total Products</span>
                        </div>
                        <div class="mini-icon"><i data-feather="box"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fj-stat-mini s4">
                        <div>
                            <h4>{{ number_format($salesInvoicesCount) }}</h4>
                            <span>Sales Invoices</span>
                        </div>
                        <div class="mini-icon"><i data-feather="file-text"></i></div>
                    </div>
                </div>
            </div>

            {{-- Charts Row: Monthly Sales vs Purchase + Top Selling Products --}}
            <div class="row">
                <div class="col-lg-8 col-sm-12 d-flex">
                    <div class="card fj-card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h5 class="card-title mb-0 fw-bold">Sales &amp; Purchases Statistics ({{ $year }})</h5>
                                <small class="text-muted">Monthly comparison of Local Sales vs Purchases</small>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    Sales: Rs. {{ number_format(array_sum($monthlySales), 0) }}
                                </span>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                    Purchases: Rs. {{ number_format(array_sum($monthlyPurchases), 0) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="dashboard_sales_chart"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 d-flex">
                    <div class="card fj-card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Top Selling Products ({{ $year }})</h5>
                        </div>
                        <div class="card-body">
                            @if($topProducts->isNotEmpty())
                                <div id="top_products_chart"></div>
                                <ul class="list-group list-group-flush mt-2">
                                    @foreach($topProducts as $tp)
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <span class="text-truncate me-2" style="max-width: 200px;" title="{{ $tp['name'] }}">{{ $tp['name'] }}</span>
                                            <span class="badge bg-primary rounded-pill">{{ number_format($tp['qty'], 0) }} qty</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted text-center my-5">No product sales data for {{ $year }}.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Top Customers + Recent Sales + Recent Recoveries --}}
            <div class="row">
                <div class="col-lg-4 col-sm-12 d-flex">
                    <div class="card fj-card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Top Customers ({{ $year }})</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th class="text-center">Inv</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topCustomers as $tc)
                                            <tr>
                                                <td class="text-truncate" style="max-width: 140px;" title="{{ $tc->customer_shopname }}">{{ $tc->customer_shopname }}</td>
                                                <td class="text-center"><span class="badge bg-light text-dark">{{ $tc->invoices }}</span></td>
                                                <td class="text-end fw-semibold">Rs. {{ number_format($tc->total_sales, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted">No data.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 d-flex">
                    <div class="card fj-card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Recent Local Sales</h5>
                            <a href="{{ route('Customer-Ledger-Record') }}" class="btn btn-sm btn-outline-primary">Ledger</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Customer</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentSales as $sale)
                                            <tr>
                                                <td><small class="fw-semibold">{{ $sale->invoice_number }}</small></td>
                                                <td class="text-truncate" style="max-width: 130px;">{{ $sale->customer_shopname ?? '-' }}</td>
                                                <td class="text-end fw-semibold">Rs. {{ number_format($sale->net_amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted">No recent sales.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 d-flex">
                    <div class="card fj-card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Recent Recoveries</h5>
                            <a href="{{ route('customer-recovery') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Salesman</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentRecoveries as $rec)
                                            <tr>
                                                <td class="text-truncate" style="max-width: 120px;">{{ $rec->shop_name ?? $rec->customer_name ?? 'N/A' }}</td>
                                                <td><small>{{ $rec->salesman ?? '-' }}</small></td>
                                                <td class="text-end fw-semibold text-success">Rs. {{ number_format($rec->amount_paid, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted">No recent recoveries.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin_panel.include.footer_include')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof ApexCharts === 'undefined') return;

        const salesEl = document.querySelector('#dashboard_sales_chart');
        if (salesEl) {
            new ApexCharts(salesEl, {
                series: [
                    { name: 'Local Sales', data: @json($monthlySales) },
                    { name: 'Purchases', data: @json($monthlyPurchases) }
                ],
                chart: {
                    type: 'bar',
                    height: 340,
                    toolbar: { show: false }
                },
                colors: ['#11998e', '#667eea'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '52%',
                        borderRadius: 5,
                        borderRadiusApplication: 'end'
                    }
                },
                dataLabels: { enabled: false },
                stroke: { show: true, width: 2, colors: ['transparent'] },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '13px',
                    markers: { radius: 12 }
                },
                grid: { borderColor: '#f1f3f5', strokeDashArray: 4 },
                xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] },
                yaxis: {
                    labels: {
                        formatter: function (val) { return 'Rs. ' + Number(val).toLocaleString(); }
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function (val) { return 'Rs. ' + Number(val).toLocaleString(); }
                    }
                },
                fill: { opacity: 1 }
            }).render();
        }

        const topProdEl = document.querySelector('#top_products_chart');
        const topProdData = @json($topProducts);
        if (topProdEl && topProdData.length > 0) {
            new ApexCharts(topProdEl, {
                series: topProdData.map(p => p.qty),
                labels: topProdData.map(p => p.name),
                chart: { type: 'donut', height: 220 },
                colors: ['#667eea', '#11998e', '#f7971e', '#eb3349', '#00cfe8'],
                legend: { show: false },
                dataLabels: { enabled: true }
            }).render();
        }
    });
</script>
