@include('admin_panel.include.header_include')

<div class="main-wrapper">
    @include('admin_panel.include.navbar_include')

    @include('admin_panel.include.admin_sidebar_include')

    <div class="page-wrapper">
        <div class="content">
            {{-- Top Financial KPIs --}}
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget">
                        <div class="dash-widgetimg">
                            <span><img src="{{ asset('assets/img/icons/dash1.svg') }}" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Rs. {{ number_format($totalPurchases, 0) }}</h5>
                            <h6>Total Purchases</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash1">
                        <div class="dash-widgetimg">
                            <span><img src="{{ asset('assets/img/icons/dash2.svg') }}" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Rs. {{ number_format($totalLocalSales, 0) }}</h5>
                            <h6>Total Local Sales</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash2">
                        <div class="dash-widgetimg">
                            <span><img src="{{ asset('assets/img/icons/dash3.svg') }}" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Rs. {{ number_format($totalRecoveries, 0) }}</h5>
                            <h6>Total Recoveries</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash3">
                        <div class="dash-widgetimg">
                            <span><img src="{{ asset('assets/img/icons/dash4.svg') }}" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Rs. {{ number_format($totalExpenses, 0) }}</h5>
                            <h6>Total Expenses</h6>
                        </div>
                    </div>
                </div>

                {{-- Entity & Invoice Counts --}}
                <div class="col-lg-3 col-sm-6 col-12 d-flex">
                    <div class="dash-count">
                        <div class="dash-counts">
                            <h4>{{ number_format($customersCount) }}</h4>
                            <h5>Customers</h5>
                        </div>
                        <div class="dash-imgs">
                            <i data-feather="user"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12 d-flex">
                    <div class="dash-count das1">
                        <div class="dash-counts">
                            <h4>{{ number_format($vendorsCount) }}</h4>
                            <h5>Vendors</h5>
                        </div>
                        <div class="dash-imgs">
                            <i data-feather="user-check"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12 d-flex">
                    <div class="dash-count das2">
                        <div class="dash-counts">
                            <h4>{{ number_format($productsCount) }}</h4>
                            <h5>Products</h5>
                        </div>
                        <div class="dash-imgs">
                            <i data-feather="box"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12 d-flex">
                    <div class="dash-count das3">
                        <div class="dash-counts">
                            <h4>{{ number_format($salesInvoicesCount) }}</h4>
                            <h5>Sales Invoices</h5>
                        </div>
                        <div class="dash-imgs">
                            <i data-feather="file-text"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Purchase & Sales Monthly Chart --}}
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Purchase &amp; Sales ({{ $year }})</h5>
                            <div class="graph-sets">
                                <ul>
                                    <li><span>Sales</span></li>
                                    <li><span>Purchase</span></li>
                                </ul>
                                <div class="dropdown">
                                    <button class="btn btn-white btn-sm dropdown-toggle" type="button" id="yearDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ $year }} <img src="{{ asset('assets/img/icons/dropdown.svg') }}" alt="img" class="ms-2">
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="yearDropdown">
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
                        </div>
                        <div class="card-body">
                            <div id="dashboard_sales_chart"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Local Sales & Recent Recoveries --}}
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Local Sales</h5>
                            <a href="{{ route('Customer-Ledger-Record') }}" class="btn btn-sm btn-outline-primary">Customer Ledger</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Invoice #</th>
                                            <th>Date</th>
                                            <th>Customer</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentSales as $sale)
                                            <tr>
                                                <td>{{ $sale->invoice_number }}</td>
                                                <td>{{ $sale->Date }}</td>
                                                <td>{{ $sale->customer_shopname ?? '-' }}</td>
                                                <td class="text-end">Rs. {{ number_format($sale->net_amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No recent sales found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Customer Recoveries</h5>
                            <a href="{{ route('customer-recovery') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Customer</th>
                                            <th>Salesman</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentRecoveries as $rec)
                                            <tr>
                                                <td>{{ $rec->date }}</td>
                                                <td>{{ $rec->shop_name ?? $rec->customer_name ?? 'N/A' }}</td>
                                                <td>{{ $rec->salesman ?? '-' }}</td>
                                                <td class="text-end">Rs. {{ number_format($rec->amount_paid, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No recent recoveries found.</td>
                                            </tr>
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
        const el = document.querySelector('#dashboard_sales_chart');
        if (!el) return;

        const options = {
            series: [
                {
                    name: 'Sales',
                    data: @json($monthlySales)
                },
                {
                    name: 'Purchase',
                    data: @json($monthlyPurchases)
                }
            ],
            chart: {
                type: 'bar',
                height: 320,
                toolbar: { show: false }
            },
            colors: ['#28C76F', '#EA5455'],
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '45%',
                    borderRadius: 4
                }
            },
            dataLabels: { enabled: false },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },
            yaxis: {
                labels: {
                    formatter: function (val) {
                        return 'Rs. ' + Number(val).toLocaleString();
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return 'Rs. ' + Number(val).toLocaleString();
                    }
                }
            },
            fill: { opacity: 1 }
        };

        const chart = new ApexCharts(el, options);
        chart.render();
    });
</script>
