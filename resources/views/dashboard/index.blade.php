<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="container-fluid px-0">
        <!-- ROW 1: Hero Welcome Banner + Key Insights -->
        <div class="row g-4 mb-4">
            <!-- Welcome Banner -->
            <div class="col-xl-8 col-lg-7">
                <div class="hero-card h-100">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Good Afternoon Cameron
                            <span class="sun-badge" aria-hidden="true">☀️</span>
                        </h1>
                        <p class="hero-subtitle">
                            Stay updated with your store's performance today. Get a quick
                            snapshot of key statistics.
                        </p>
                        <button type="button" class="btn btn-lime" id="viewReportBtn">
                            View Full Report
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <!-- Custom Vector Illustration matching reference -->
                    <div class="hero-illustration" aria-hidden="true">
                        <svg viewBox="0 0 240 190" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Subtle Background Bar Columns -->
                            <rect x="68" y="128" width="24" height="58" rx="6" fill="#0f4739"
                                opacity="0.65" />
                            <rect x="104" y="102" width="24" height="84" rx="6" fill="#0f4739"
                                opacity="0.65" />
                            <rect x="140" y="76" width="24" height="110" rx="6" fill="#0f4739"
                                opacity="0.65" />
                            <rect x="176" y="48" width="24" height="138" rx="6" fill="#0f4739"
                                opacity="0.65" />

                            <!-- Rising Orange Zigzag Growth Arrow -->
                            <path d="M58 158 L102 114 L126 134 L178 78" stroke="#f97316" stroke-width="12"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M158 75 L183 72 L180 97" stroke="#f97316" stroke-width="11" stroke-linecap="round"
                                stroke-linejoin="round" />

                            <!-- Running Character -->
                            <!-- Back Leg -->
                            <path d="M98 112 L75 138 L66 156" stroke="#1e293b" stroke-width="11" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <!-- Back Shoe -->
                            <ellipse cx="64" cy="161" rx="9" ry="4.5"
                                transform="rotate(28 64 161)" fill="#f8fafc" />
                            <!-- Front Leg -->
                            <path d="M112 108 L134 118 L124 140" stroke="#1e293b" stroke-width="11"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <!-- Front Shoe -->
                            <ellipse cx="122" cy="144" rx="9" ry="4.5"
                                transform="rotate(-12 122 144)" fill="#f8fafc" />

                            <!-- Back Arm holding orange folder/briefcase -->
                            <path d="M96 74 L74 88" stroke="#f5efe6" stroke-width="10" stroke-linecap="round" />
                            <rect x="52" y="79" width="22" height="27" rx="4"
                                transform="rotate(-24 52 79)" fill="#fb923c" />
                            <line x1="59" y1="88" x2="70" y2="83" stroke="#fff"
                                stroke-width="2" stroke-linecap="round" opacity="0.8" />

                            <!-- Torso (Cream Shirt) -->
                            <path d="M92 67 C97 62, 118 64, 121 75 L117 110 C108 113, 97 112, 91 107 Z"
                                fill="#f7f1e3" />
                            <!-- Tie -->
                            <path d="M108 68 L112 85 L108 92 L104 85 Z" fill="#165d4b" />

                            <!-- Front Arm -->
                            <path d="M116 74 L132 88 L149 86" stroke="#f7f1e3" stroke-width="9.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <circle cx="151" cy="86" r="4.5" fill="#f3c6a5" />

                            <!-- Head -->
                            <circle cx="114" cy="49" r="12" fill="#f3c6a5" />
                            <!-- Hair -->
                            <path d="M102 47 C101 35, 117 31, 125 38 C128 41, 126 46, 122 47 C118 42, 108 42, 106 49 Z"
                                fill="#2c2523" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Key Insights Card -->
            <div class="col-xl-4 col-lg-5">
                <div class="dash-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="card-heading mb-2">Key Insights</h2>
                            <div class="text-muted-soft small">All-time Revenue</div>
                        </div>
                        <div class="dropdown">
                            <button type="button" class="btn-dots" data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="Key Insights Options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                                <li><a class="dropdown-item" href="#" data-insight-period="all">All-time
                                        Revenue</a></li>
                                <li><a class="dropdown-item" href="#" data-insight-period="quarter">Quarterly
                                        Revenue</a></li>
                                <li><a class="dropdown-item" href="#" data-insight-period="month">Monthly
                                        Revenue</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="my-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="metric-value" id="keyInsightValue">$395.7k</span>
                            <span class="trend-badge trend-up" id="keyInsightTrend">+2.7%</span>
                        </div>

                        <!-- Segmented Progress Bar -->
                        <div class="segmented-bar" role="progressbar" aria-label="Regional Revenue Breakdown">
                            <div class="seg-item seg-asia" style="width: 45%;" data-bs-toggle="tooltip"
                                data-bs-title="Asia: 45% ($178.1k)"></div>
                            <div class="seg-item seg-usa" style="width: 22%;" data-bs-toggle="tooltip"
                                data-bs-title="USA: 22% ($87.0k)"></div>
                            <div class="seg-item seg-europe" style="width: 33%;" data-bs-toggle="tooltip"
                                data-bs-title="Europe: 33% ($130.6k)"></div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="d-flex align-items-center gap-4 pt-1 flex-wrap">
                        <span class="legend-item">
                            <span class="dot dot-dark-green"></span>
                            Asia
                        </span>
                        <span class="legend-item">
                            <span class="dot dot-amber"></span>
                            USA
                        </span>
                        <span class="legend-item">
                            <span class="dot dot-lime"></span>
                            Europe
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2: Website Visits Bar Chart + Current Visits Donut Chart -->
        <div class="row g-4 mb-4">
            <!-- Website Visits -->
            <div class="col-xl-8 col-lg-7">
                <div class="dash-card h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <h2 class="card-heading mb-2">Website Visits</h2>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="metric-value-md" id="visitsMetricValue">$395.7k</span>
                                <span class="trend-badge trend-up" id="visitsMetricTrend">+18%</span>
                                <span class="text-muted-soft small">than last year</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <div class="d-flex align-items-center gap-3">
                                <span class="legend-item">
                                    <span class="dot dot-dark-green"></span>
                                    Site A
                                </span>
                                <span class="legend-item">
                                    <span class="dot dot-lime"></span>
                                    Site B
                                </span>
                            </div>

                            <select class="form-select year-select" id="visitsYearSelect" aria-label="Select Year">
                                <option value="2026" selected>2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                        </div>
                    </div>

                    <div class="chart-wrapper bar-chart-wrapper">
                        <canvas id="websiteVisitsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Current Visits -->
            <div class="col-xl-4 col-lg-5">
                <div class="dash-card h-100 d-flex flex-column justify-content-between">
                    <h2 class="card-heading mb-3">Current Visits</h2>

                    <!-- Donut Chart with Center Label -->
                    <div class="donut-container my-2">
                        <canvas id="currentVisitsChart"></canvas>
                        <div class="donut-center-label">
                            <div class="donut-sub">Total</div>
                            <div class="donut-total" id="donutTotalValue">2458</div>
                        </div>
                    </div>

                    <!-- Regional Stats Table -->
                    <div class="visit-breakdown mt-3">
                        <div class="visit-row">
                            <span class="legend-item fw-medium">
                                <span class="dot dot-dark-green"></span>
                                America
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">1650</span>
                                <span class="trend-badge trend-up">+4.7%</span>
                            </div>
                        </div>

                        <div class="visit-row">
                            <span class="legend-item fw-medium">
                                <span class="dot dot-amber"></span>
                                Asia
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">350</span>
                                <span class="trend-badge trend-up">+2.1%</span>
                            </div>
                        </div>

                        <div class="visit-row">
                            <span class="legend-item fw-medium">
                                <span class="dot dot-lime"></span>
                                Europe
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">498</span>
                                <span class="trend-badge trend-down">-1.7%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 3: Bottom KPI Summary Cards -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Visitor</h3>
                        <div class="kpi-icon-box kpi-icon-green">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">48,290</span>
                        <span class="trend-badge trend-up">+12.4%</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Compared to last month</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Conversion Rate</h3>
                        <div class="kpi-icon-box kpi-icon-amber">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">4.86%</span>
                        <span class="trend-badge trend-up">+2.3%</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Average checkout ratio</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Ad Campaign Clicks</h3>
                        <div class="kpi-icon-box kpi-icon-teal">
                            <i class="fa-solid fa-location-arrow"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">24,715</span>
                        <span class="trend-badge trend-up">+8.9%</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Active social & search ads</div>
                </div>
            </div>
        </div>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
