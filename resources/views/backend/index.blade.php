@extends('backend.layouts.app')

@section('title', 'Dashboard')

@push('style')
    <style>
        .dashboard-chart {
            min-height: 290px;
            position: relative;
        }

        .dashboard-chart--compact {
            min-height: 240px;
        }

        .dashboard-stat-icon {
            align-items: center;
            border-radius: .75rem;
            display: flex;
            height: 3rem;
            justify-content: center;
            width: 3rem;
        }

        .dashboard-list-image {
            border: 1px solid var(--bs-border-color);
            border-radius: .5rem;
            height: 2.75rem;
            object-fit: cover;
            width: 2.75rem;
        }
    </style>
@endpush

@section('content')
    <div class="content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Business dashboard</h1>
                <p class="text-muted mb-0">A quick view of orders, sales, customers, and products.</p>
            </div>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                <label for="dashboard-summary-period" class="visually-hidden">Summary period</label>
                <select id="dashboard-summary-period" class="form-select" name="period">
                    <option value="month" @selected($period === 'month')>This month</option>
                    <option value="today" @selected($period === 'today')>Today</option>
                    <option value="all" @selected($period === 'all')>Overall</option>
                </select>
                <button class="btn btn-primary" type="submit">Apply</button>
            </form>
        </div>

        <div class="row g-3 mb-4">
            @php
                $kpis = [
                    [
                        'label' => 'Sales value',
                        'value' => '৳' . number_format($summary['sales_total']),
                        'note' => $period_label . ', excluding canceled and returned orders',
                        'icon' => 'fa-chart-line',
                        'color' => 'primary',
                    ],
                    [
                        'label' => 'Orders',
                        'value' => number_format($summary['order_count']),
                        'note' => $period_label,
                        'icon' => 'fa-box',
                        'color' => 'warning',
                    ],
                    [
                        'label' => 'Active products',
                        'value' => number_format($summary['product_count']),
                        'note' => 'Currently available in the catalog',
                        'icon' => 'fa-cubes',
                        'color' => 'success',
                    ],
                    [
                        'label' => 'Customers',
                        'value' => number_format($summary['customer_count']),
                        'note' => 'Active customer accounts',
                        'icon' => 'fa-users',
                        'color' => 'info',
                    ],
                ];
            @endphp

            @foreach ($kpis as $kpi)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="block block-rounded h-100 mb-0">
                        <div class="block-content block-content-full d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="fs-sm fw-semibold text-muted">{{ $kpi['label'] }}</div>
                                <div class="fs-2 fw-bold mt-1">{{ $kpi['value'] }}</div>
                                <div class="fs-xs text-muted mt-1">{{ $kpi['note'] }}</div>
                            </div>
                            <div class="dashboard-stat-icon bg-{{ $kpi['color'] }}-light text-{{ $kpi['color'] }}">
                                <i class="fa {{ $kpi['icon'] }} fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="block block-rounded mb-4">
            <div class="block-header block-header-default">
                <h2 class="block-title">Order status <span class="text-muted fw-normal">({{ $period_label }})</span></h2>
            </div>
            <div class="block-content">
                <div class="row g-3">
                    @foreach ($statuses as $status)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="d-flex align-items-center justify-content-between rounded bg-body-light px-3 py-3 h-100">
                                <span class="fw-semibold">
                                    <i class="fa fa-circle fa-2xs text-{{ $status['color'] }} me-2"></i>
                                    {{ $status['label'] }}
                                </span>
                                <span class="fw-bold text-{{ $status['color'] }}">{{ number_format($status['count']) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="block block-rounded mb-4">
            <div class="block-header block-header-default">
                <h2 class="block-title">Sales and payments <span class="text-muted fw-normal">({{ $period_label }})</span></h2>
            </div>
            <div class="block-content">
                <div class="row g-3">
                    @foreach ([
                        ['label' => 'Collected payments', 'value' => $summary['collected_total'], 'icon' => 'fa-circle-check', 'color' => 'success'],
                        ['label' => 'Outstanding payments', 'value' => $summary['outstanding_total'], 'icon' => 'fa-clock', 'color' => 'warning'],
                        ['label' => 'Delivery charges', 'value' => $summary['delivery_charges'], 'icon' => 'fa-truck', 'color' => 'info'],
                        ['label' => 'Discounts given', 'value' => $summary['discount_total'], 'icon' => 'fa-tag', 'color' => 'primary'],
                    ] as $metric)
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="d-flex align-items-center gap-3 rounded border p-3 h-100">
                                <span class="dashboard-stat-icon bg-{{ $metric['color'] }}-light text-{{ $metric['color'] }}">
                                    <i class="fa {{ $metric['icon'] }} fs-4"></i>
                                </span>
                                <div>
                                    <div class="fs-sm text-muted">{{ $metric['label'] }}</div>
                                    <div class="fs-4 fw-bold">৳{{ number_format($metric['value']) }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="fs-xs text-muted mt-3 mb-0">
                    Sales value excludes canceled and returned orders. Commission and tax totals are not shown because this project does not currently store those values.
                </p>
            </div>
        </div>

        <section id="dashboard-analytics" class="block block-rounded mb-4"
            data-url="{{ route('admin.dashboard.analytics') }}">
            <div class="block-header block-header-default flex-wrap gap-2">
                <div>
                    <h2 class="block-title">Trends and top performers</h2>
                    <span class="fs-sm text-muted">Detailed reports load when this section is opened.</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Analytics period">
                    <button class="btn btn-alt-primary active" type="button" data-analytics-period="year" aria-pressed="true">This year</button>
                    <button class="btn btn-alt-primary" type="button" data-analytics-period="month" aria-pressed="false">This month</button>
                    <button class="btn btn-alt-primary" type="button" data-analytics-period="week" aria-pressed="false">This week</button>
                </div>
            </div>

            <div id="dashboard-analytics-state" class="block-content pt-3" role="status" aria-live="polite">
                Analytics will load as you scroll to this section.
            </div>
            <div id="dashboard-analytics-error" class="block-content pt-0 d-none">
                <div class="alert alert-danger d-flex align-items-center justify-content-between gap-3 mb-0" role="alert">
                    <span>Dashboard analytics could not be loaded.</span>
                    <button id="dashboard-analytics-retry" class="btn btn-sm btn-alt-danger" type="button">Retry</button>
                </div>
            </div>

            <div id="dashboard-analytics-content" class="d-none">
                <div class="block-content">
                    <div class="row g-3">
                        <div class="col-12 col-xl-8">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header">
                                    <h3 class="block-title">Order statistics</h3>
                                    <span class="fs-xs text-muted">Web and POS orders</span>
                                </div>
                                <div class="block-content pt-0">
                                    <div class="dashboard-chart">
                                        <canvas id="dashboard-orders-chart" aria-label="Web and POS order trend"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-4">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header">
                                    <h3 class="block-title">Customer overview</h3>
                                </div>
                                <div class="block-content pt-0">
                                    <div class="dashboard-chart dashboard-chart--compact">
                                        <canvas id="dashboard-customers-chart" aria-label="Active and inactive customers"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="block block-rounded border mb-0">
                                <div class="block-header">
                                    <h3 class="block-title">Earning statistics</h3>
                                    <span class="fs-xs text-muted">Sales, collected payments, and delivery charges</span>
                                </div>
                                <div class="block-content pt-0">
                                    <div class="dashboard-chart">
                                        <canvas id="dashboard-earnings-chart" aria-label="Sales and payment trend"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="block-content">
                    <div class="row g-3">
                        <div class="col-12 col-xl-6">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header"><h3 class="block-title">Top customers</h3></div>
                                <div id="dashboard-top-customers" class="block-content pt-0"></div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header"><h3 class="block-title">Most reviewed products</h3></div>
                                <div id="dashboard-popular-products" class="block-content pt-0"></div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header"><h3 class="block-title">Top selling products</h3></div>
                                <div id="dashboard-top-products" class="block-content pt-0"></div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="block block-rounded border h-100 mb-0">
                                <div class="block-header"><h3 class="block-title">Top selling categories</h3></div>
                                <div id="dashboard-top-categories" class="block-content pt-0"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('footer_scripts')
    <script>
        (() => {
            const analyticsSection = document.getElementById('dashboard-analytics');
            const state = document.getElementById('dashboard-analytics-state');
            const errorPanel = document.getElementById('dashboard-analytics-error');
            const content = document.getElementById('dashboard-analytics-content');
            const retryButton = document.getElementById('dashboard-analytics-retry');
            const periodButtons = document.querySelectorAll('[data-analytics-period]');
            const charts = {};
            let chartLibraryPromise;
            let requestNumber = 0;
            let activeRequestController;
            let activePeriod = 'year';

            function loadChartLibrary() {
                if (window.Chart) {
                    return Promise.resolve();
                }

                if (!chartLibraryPromise) {
                    chartLibraryPromise = new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = @json(asset('assets/js/plugins/chart.js/chart.umd.js'));
                        script.onload = resolve;
                        script.onerror = () => {
                            chartLibraryPromise = null;
                            script.remove();
                            reject(new Error('Chart library failed to load.'));
                        };
                        document.head.appendChild(script);
                    });
                }

                return chartLibraryPromise;
            }

            function renderList(elementId, items, describe) {
                const list = document.getElementById(elementId);
                list.replaceChildren();

                if (!items.length) {
                    const empty = document.createElement('p');
                    empty.className = 'text-muted mb-0 py-2';
                    empty.textContent = 'No data for this period.';
                    list.appendChild(empty);
                    return;
                }

                items.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'd-flex align-items-center gap-3 py-2 border-bottom';

                    const rank = document.createElement('span');
                    rank.className = 'badge bg-body-light text-muted';
                    rank.textContent = String(index + 1);
                    row.appendChild(rank);

                    if (item.image_url) {
                        const image = document.createElement('img');
                        image.className = 'dashboard-list-image';
                        image.src = item.image_url;
                        image.alt = '';
                        image.loading = 'lazy';
                        image.onerror = () => image.remove();
                        row.appendChild(image);
                    }

                    const details = document.createElement('div');
                    details.className = 'min-width-0 flex-grow-1';
                    const name = document.createElement('div');
                    name.className = 'fw-semibold text-truncate';
                    name.textContent = item.name;
                    const metric = document.createElement('div');
                    metric.className = 'fs-sm text-muted';
                    metric.textContent = describe(item);
                    details.append(name, metric);
                    row.appendChild(details);
                    list.appendChild(row);
                });
            }

            function formatMoney(amount) {
                return '৳' + Number(amount || 0).toLocaleString('en-BD', { maximumFractionDigits: 0 });
            }

            function drawChart(canvasId, type, data, options) {
                if (charts[canvasId]) {
                    charts[canvasId].destroy();
                }

                charts[canvasId] = new Chart(document.getElementById(canvasId), {
                    type,
                    data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: { legend: { position: 'bottom' } },
                        ...options,
                    },
                });
            }

            function renderAnalytics(data) {
                content.classList.remove('d-none');
                errorPanel.classList.add('d-none');
                state.textContent = 'Updated for ' + ({
                    year: 'this year',
                    month: 'this month',
                    week: 'this week',
                }[data.period] || 'the selected period') + '.';

                periodButtons.forEach((button) => {
                    const selected = button.dataset.analyticsPeriod === data.period;
                    button.classList.toggle('active', selected);
                    button.setAttribute('aria-pressed', String(selected));
                });

                drawChart('dashboard-orders-chart', 'line', {
                    labels: data.labels,
                    datasets: [
                        { label: 'Web', data: data.order_counts.web, borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, .10)', fill: true, tension: .35 },
                        { label: 'POS', data: data.order_counts.pos, borderColor: '#20c997', backgroundColor: 'rgba(32, 201, 151, .08)', fill: true, tension: .35 },
                    ],
                }, { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } });

                drawChart('dashboard-customers-chart', 'doughnut', {
                    labels: ['Active', 'Inactive'],
                    datasets: [{ data: data.customer_overview, backgroundColor: ['#0d6efd', '#dee2e6'], borderWidth: 0 }],
                }, { cutout: '68%' });

                drawChart('dashboard-earnings-chart', 'line', {
                    labels: data.labels,
                    datasets: [
                        { label: 'Sales', data: data.earnings.sales, borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, .08)', fill: true, tension: .35 },
                        { label: 'Collected', data: data.earnings.collected, borderColor: '#198754', backgroundColor: 'transparent', tension: .35 },
                        { label: 'Delivery charges', data: data.earnings.delivery, borderColor: '#fd7e14', backgroundColor: 'transparent', tension: .35 },
                    ],
                }, {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (value) => formatMoney(value) },
                        },
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: (context) => context.dataset.label + ': ' + formatMoney(context.parsed.y) } },
                    },
                });

                renderList('dashboard-top-customers', data.top_customers, (item) =>
                    item.order_count + ' orders · ' + formatMoney(item.spend));
                renderList('dashboard-popular-products', data.popular_products, (item) =>
                    item.reviews_count + ' reviews');
                renderList('dashboard-top-products', data.top_selling_products, (item) =>
                    item.units_sold + ' sold · ' + formatMoney(item.revenue));
                renderList('dashboard-top-categories', data.top_categories, (item) =>
                    item.units_sold + ' sold · ' + formatMoney(item.revenue));
            }

            function loadAnalytics(period) {
                activePeriod = period;
                const currentRequest = ++requestNumber;
                if (activeRequestController) {
                    activeRequestController.abort();
                }
                activeRequestController = new AbortController();
                state.textContent = 'Loading dashboard analytics…';
                errorPanel.classList.add('d-none');

                const url = new URL(analyticsSection.dataset.url, window.location.origin);
                url.searchParams.set('period', period);

                Promise.all([
                    loadChartLibrary(),
                    fetch(url, {
                        headers: { Accept: 'application/json' },
                        signal: activeRequestController.signal,
                    }).then((response) => {
                        if (!response.ok) {
                            throw new Error('Dashboard analytics request failed.');
                        }
                        return response.json();
                    }),
                ]).then(([, data]) => {
                    if (currentRequest === requestNumber) {
                        renderAnalytics(data);
                    }
                }).catch(() => {
                    if (currentRequest === requestNumber) {
                        errorPanel.classList.remove('d-none');
                        state.textContent = '';
                    }
                });
            }

            periodButtons.forEach((button) => {
                button.addEventListener('click', () => loadAnalytics(button.dataset.analyticsPeriod));
            });
            retryButton.addEventListener('click', () => loadAnalytics(activePeriod));

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        observer.disconnect();
                        loadAnalytics(activePeriod);
                    }
                }, { rootMargin: '160px' });
                observer.observe(analyticsSection);
            } else {
                loadAnalytics(activePeriod);
            }
        })();
    </script>
@endpush
