@extends('admin.layouts.app')

@section('title', 'Dashboard - E-Auction Admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">An easy way to manage sales with care and precision.</p>
        </div>
        <button class="btn-date-picker" type="button" id="date-picker-trigger">
            <i class="bi bi-calendar4-event"></i>
            <span id="selected-date-range">January 12, 2026 - January 23, 2026</span>
            <i class="bi bi-chevron-down ms-1"></i>
        </button>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card alert-green-card">
                        <div class="position-relative z-index-2">
                            <span class="alert-green-badge">Update</span>
                            <div class="alert-green-date">Feb 14th 2026</div>
                            <div class="alert-green-text">Sales revenue increased 40% in 1 week</div>
                        </div>
                        <a href="#" class="alert-green-link z-index-2" id="alert-link-statistics">
                            <span>See Statistics</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(50,50)">
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(60)" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(120)" />
                            </g>
                        </svg>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Net Income</span>
                                <div class="dropdown">
                                    <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-repeat"></i> Refresh</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down"></i> Export Report</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="stat-value">$196.000</div>
                            <div class="trend-badge trend-up">
                                <i class="bi bi-arrow-up-right"></i>
                                <span>+35% from last month</span>
                            </div>
                        </div>
                        <div class="sparkline-container sparkline-card-footer">
                            <div id="income-sparkline"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Total Return</span>
                                <div class="dropdown">
                                    <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-repeat"></i> Refresh</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down"></i> Export Report</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="stat-value">$32.000</div>
                            <div class="trend-badge trend-down">
                                <i class="bi bi-arrow-down-left"></i>
                                <span>-24% from last month</span>
                            </div>
                        </div>
                        <div class="sparkline-container sparkline-card-footer">
                            <div id="return-sparkline"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-8">
            <div class="row g-4">
                <div class="col-md-7 d-flex flex-column">
                    <div class="card h-100 flex-grow-1">
                        <div class="card-header">
                            <h2 class="card-title">Transaction</h2>
                        </div>
                        <div class="transaction-list">
                            <div class="transaction-item">
                                <div class="transaction-icon bg-forest-light text-lime"><i class="bi bi-spotify"></i></div>
                                <div class="transaction-info">
                                    <div class="transaction-name">Spotify Subscription</div>
                                    <div class="transaction-date">Feb 14, 2026 • 12:40 PM</div>
                                </div>
                                <div class="transaction-amount text-main">-$15.00</div>
                            </div>
                            <div class="transaction-item">
                                <div class="transaction-icon bg-forest-light text-lime"><i class="bi bi-paypal"></i></div>
                                <div class="transaction-info">
                                    <div class="transaction-name">Paypal Transfer</div>
                                    <div class="transaction-date">Feb 13, 2026 • 08:15 AM</div>
                                </div>
                                <div class="transaction-amount text-success">+$1,250.00</div>
                            </div>
                            <div class="transaction-item">
                                <div class="transaction-icon bg-forest-light text-lime"><i class="bi bi-stripe"></i></div>
                                <div class="transaction-info">
                                    <div class="transaction-name">Stripe Payout</div>
                                    <div class="transaction-date">Feb 11, 2026 • 04:30 PM</div>
                                </div>
                                <div class="transaction-amount text-success">+$3,400.00</div>
                            </div>
                            <div class="transaction-item">
                                <div class="transaction-icon bg-forest-light text-lime"><i class="bi bi-slack"></i></div>
                                <div class="transaction-info">
                                    <div class="transaction-name">Slack Pro Workspace</div>
                                    <div class="transaction-date">Feb 09, 2026 • 09:20 AM</div>
                                </div>
                                <div class="transaction-amount text-main">-$45.00</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4">
            <div class="right-panel-wrapper d-flex flex-column gap-4 h-100">
                <div class="card flex-grow-1 d-flex flex-column justify-content-between mb-0">
                    <div class="card-header mb-1">
                        <h2 class="card-title">Total View Performance</h2>
                    </div>
                    <div id="views-chart"></div>
                    <div class="chart-legends-container">
                        <div class="chart-legend-item">
                            <span class="legend-dot bg-lime-accent"></span>
                            <span class="text-muted-green">View Count</span>
                        </div>
                        <div class="chart-legend-item">
                            <span class="legend-dot bg-forest-medium"></span>
                            <span class="text-muted-green">Percentage</span>
                        </div>
                        <div class="chart-legend-item">
                            <span class="legend-dot bg-brand-orange"></span>
                            <span class="text-muted-green">Sales</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection