@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<section class="admin-section">
    <main class="p-4 sm:p-6 lg:p-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:gap-6 2xl:grid-cols-4">
            <div class="card border-0">
                <div class="card-body flex items-stretch justify-between gap-4 p-5">
                    <div class="flex shrink-0 flex-col justify-between gap-5">
                        <p class="mb-0 flex items-center gap-2 text-sm font-medium text-default">
                            <span class="text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                    <path d="M12 18V6" />
                                </svg></span>
                            <span class="truncate">Total Revenue</span>
                        </p>
                        <div>
                            <p class="mb-1 text-3xl font-bold text-default">$89K</p>
                            <p class="mb-0 flex items-center gap-1 text-sm whitespace-nowrap text-muted">
                                <span class="flex items-center gap-0.5 font-semibold text-success"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 7-7 7 7" />
                                        <path d="M12 19V5" />
                                    </svg>12.5%</span>
                                vs last month
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full max-w-36 min-w-0 flex-col justify-end" role="img" aria-label="Total Revenue by month">
                        <div class="flex h-24 items-end justify-between gap-0.5">
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 30%"
                                title="January"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 42%"
                                title="February"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 64%"
                                title="March"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 86%"
                                title="April"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 62%"
                                title="May"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 70%"
                                title="June"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 58%"
                                title="July"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary "
                                style="height: 100%"
                                title="August"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 84%"
                                title="September"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 60%"
                                title="October"></span>   
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 74%"
                                title="November"></span>  
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-primary opacity-25"
                                style="height: 48%"
                                title="December"></span>
                        </div>
                        <div class="mt-1.5 border-t-2 bo rder-dotted border-subtle"></div>
                    </div>
                </div>
            </div>
            <div class="card border-0">
                <div class="card-body flex items-stretch justify-between gap-4 p-5">
                    <div class="flex shrink-0 flex-col justify-between gap-5">
                        <p class="mb-0 flex items-center gap-2 text-sm font-medium text-default">
                            <span class="text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                    <path d="M3.103 6.034h17.794" />
                                    <path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z" />
                                </svg></span>
                            <span class="truncate">Orders</span>
                        </p>
                        <div>
                            <p class="mb-1 text-3xl font-bold text-default">10.3K</p>
                            <p class="mb-0 flex items-center gap-1 text-sm whitespace-nowrap text-muted">
                                <span class="flex items-center gap-0.5 font-semibold text-success"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 7-7 7 7" />
                                        <path d="M12 19V5" />
                                    </svg>3.1%</span>
                                vs last month
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full max-w-36 min-w-0 flex-col justify-end" role="img" aria-label="Orders by month">
                        <div class="flex h-24 items-end justify-between gap-0.5">
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 26%"
                                title="January"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 46%"
                                title="February"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 72%"
                                title="March"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 56%"
                                title="April"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 50%"
                                title="May"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 58%"
                                title="June"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 50%"
                                title="July"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 66%"
                                title="August"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 48%"
                                title="September"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success "
                                style="height: 100%"
                                title="October"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 58%"
                                title="November"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-success opacity-25"
                                style="height: 38%"
                                title="December"></span>
                        </div>
                        <div class="mt-1.5 border-t-2 border-dotted border-subtle"></div>
                    </div>
                </div>
            </div>
            <div class="card border-0">
                <div class="card-body flex items-stretch justify-between gap-4 p-5">
                    <div class="flex shrink-0 flex-col justify-between gap-5">
                        <p class="mb-0 flex items-center gap-2 text-sm font-medium text-default">
                            <span class="text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <circle cx="9" cy="7" r="4" />
                                </svg></span>
                            <span class="truncate">New Customers</span>
                        </p>
                        <div>
                            <p class="mb-1 text-3xl font-bold text-default">1,840</p>
                            <p class="mb-0 flex items-center gap-1 text-sm whitespace-nowrap text-muted">
                                <span class="flex items-center gap-0.5 font-semibold text-success"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 7-7 7 7" />
                                        <path d="M12 19V5" />
                                    </svg>2.4%</span>
                                vs last month
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full max-w-36 min-w-0 flex-col justify-end" role="img" aria-label="New Customers by month">
                        <div class="flex h-24 items-end justify-between gap-0.5">
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 40%"
                                title="January"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 58%"
                                title="February"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 76%"
                                title="March"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 46%"
                                title="April"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 64%"
                                title="May"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 50%"
                                title="June"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 62%"
                                title="July"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 78%"
                                title="August"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning "
                                style="height: 100%"
                                title="September"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 60%"
                                title="October"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 82%"
                                title="November"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-warning opacity-25"
                                style="height: 52%"
                                title="December"></span>
                        </div>
                        <div class="mt-1.5 border-t-2 border-dotted border-subtle"></div>
                    </div>
                </div>
            </div>
            <div class="card border-0">
                <div class="card-body flex items-stretch justify-between gap-4 p-5">
                    <div class="flex shrink-0 flex-col justify-between gap-5">
                        <p class="mb-0 flex items-center gap-2 text-sm font-medium text-default">
                            <span class="text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                                    <path d="M18 17V9" />
                                    <path d="M13 17V5" />
                                    <path d="M8 17v-3" />
                                </svg></span>
                            <span class="truncate">Conversion Rate</span>
                        </p>
                        <div>
                            <p class="mb-1 text-3xl font-bold text-default">3.24%</p>
                            <p class="mb-0 flex items-center gap-1 text-sm whitespace-nowrap text-muted">
                                <span class="flex items-center gap-0.5 font-semibold text-danger"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 5v14" />
                                        <path d="m19 12-7 7-7-7" />
                                    </svg>0.4%</span>
                                vs last month
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full max-w-36 min-w-0 flex-col justify-end" role="img" aria-label="Conversion Rate by month">
                        <div class="flex h-24 items-end justify-between gap-0.5">
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 52%"
                                title="January"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 64%"
                                title="February"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 48%"
                                title="March"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 70%"
                                title="April"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info "
                                style="height: 100%"
                                title="May"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 58%"
                                title="June"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 66%"
                                title="July"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 44%"
                                title="August"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 72%"
                                title="September"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 54%"
                                title="October"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 62%"
                                title="November"></span>
                            <span
                                class="w-1.5 min-w-0 shrink rounded-full bg-info opacity-25"
                                style="height: 46%"
                                title="December"></span>
                        </div>
                        <div class="mt-1.5 border-t-2 border-dotted border-subtle"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 grid gap-4 lg:mt-6 lg:gap-6 xl:grid-cols-3">
            <div class="card border-0 xl:col-span-2">
                <div class="card-header flex items-center justify-between gap-4 border-0 px-5 pt-5 pb-0">
                    <h2 class="card-title mb-0 text-xl">Sales Details</h2>
                    <select class="form-select form-select-sm w-36" id="salesMonth" aria-label="Month">
                        <option>January</option>
                        <option>February</option>
                        <option>March</option>
                        <option>April</option>
                        <option>May</option>
                        <option>June</option>
                        <option>July</option>
                        <option>August</option>
                        <option>September</option>
                        <option selected>October</option>
                        <option>November</option>
                        <option>December</option>
                    </select>
                </div>
                <div class="card-body grow px-2 pt-2 pb-4 sm:px-5">
                    <div id="salesChart" class="h-full min-h-100" role="img" aria-label="Sales details line chart"></div>
                </div>
            </div>

            <div class="card border-0">
                <div class="card-header flex items-center justify-between gap-4 border-0 px-5 pt-5 pb-0">
                    <h2 class="card-title mb-0 text-xl">Sales by Category</h2>
                </div>
                <div class="card-body flex flex-col justify-between gap-6 px-5 pt-2 pb-5">
                    <div class="relative">
                        <div id="categoryChart" class="h-56" role="img" aria-label="Sales by category donut chart"></div>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-default">$89,000</span>
                            <span class="text-sm text-muted">Total sales</span>
                        </div>
                    </div>
                    <ul class="mb-0 flex list-none flex-col gap-4 ps-0">
                        <li data-category="Electronics" data-value="35600" data-color="primary">
                            <div class="mb-2 flex items-center gap-2 text-sm">
                                <span class="size-2.5 rounded-full bg-primary"></span>
                                <span class="text-default">Electronics</span>
                                <span class="ms-auto text-muted">$35,600</span>
                                <span class="w-10 text-end font-semibold text-default">40%</span>
                            </div>
                            <div
                                class="progress h-1.5"
                                role="progressbar"
                                aria-label="Electronics"
                                aria-valuenow="40"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: 40%"></div>
                            </div>
                        </li>
                        <li data-category="Fashion" data-value="22250" data-color="success">
                            <div class="mb-2 flex items-center gap-2 text-sm">
                                <span class="size-2.5 rounded-full bg-success"></span>
                                <span class="text-default">Fashion</span>
                                <span class="ms-auto text-muted">$22,250</span>
                                <span class="w-10 text-end font-semibold text-default">25%</span>
                            </div>
                            <div
                                class="progress h-1.5"
                                role="progressbar"
                                aria-label="Fashion"
                                aria-valuenow="25"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar bg-success" style="width: 25%"></div>
                            </div>
                        </li>
                        <li data-category="Home &amp; Living" data-value="17800" data-color="warning">
                            <div class="mb-2 flex items-center gap-2 text-sm">
                                <span class="size-2.5 rounded-full bg-warning"></span>
                                <span class="text-default">Home &amp; Living</span>
                                <span class="ms-auto text-muted">$17,800</span>
                                <span class="w-10 text-end font-semibold text-default">20%</span>
                            </div>
                            <div
                                class="progress h-1.5"
                                role="progressbar"
                                aria-label="Home &amp; Living"
                                aria-valuenow="20"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar bg-warning" style="width: 20%"></div>
                            </div>
                        </li>
                        <li data-category="Sports" data-value="13350" data-color="secondary">
                            <div class="mb-2 flex items-center gap-2 text-sm">
                                <span class="size-2.5 rounded-full bg-secondary"></span>
                                <span class="text-default">Sports</span>
                                <span class="ms-auto text-muted">$13,350</span>
                                <span class="w-10 text-end font-semibold text-default">15%</span>
                            </div>
                            <div
                                class="progress h-1.5"
                                role="progressbar"
                                aria-label="Sports"
                                aria-valuenow="15"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar bg-secondary" style="width: 15%"></div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-4 grid gap-4 lg:mt-6 lg:gap-6 xl:grid-cols-2">
            <div class="card border-0">
                <div class="card-header flex flex-wrap items-center justify-between gap-4 border-0 px-5 pt-5 pb-0">
                    <div>
                        <h2 class="card-title mb-4 text-xl">Weekly Revenue</h2>
                        <div class="flex items-center gap-4 text-sm text-muted">
                            <span class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-primary"></span>Revenue</span>
                            <span class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-primary-light"></span>Orders</span>
                        </div>
                    </div>
                    <select class="form-select form-select-sm w-36" id="revenueRange" aria-label="Range">
                        <option selected>This week</option>
                        <option>Last week</option>
                    </select>
                </div>
                <div class="card-body grow px-2 pt-2 pb-4 sm:px-5">
                    <div id="revenueChart" class="h-full min-h-80" role="img" aria-label="Weekly revenue bar chart"></div>
                </div>
            </div>

            <div class="card border-0">
                <div class="card-header flex items-center justify-between gap-4 border-0 px-5 pt-5 pb-2">
                    <h2 class="card-title mb-0 text-xl">Top Selling Products</h2>
                    <a href="#" class="btn btn-text-primary btn-sm">View all</a>
                </div>
                <div class="card-body px-5 pt-0 pb-3">
                    <ul class="mb-0 list-none divide-y divide-subtle ps-0">
                        <li class="flex items-center gap-4 py-3.5">
                            <span class="avatar">
                                <span class="avatar-name rounded-lg bg-primary-lighter text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 10v2.2l1.6 1" />
                                        <path d="m16.13 7.66-.81-4.05a2 2 0 0 0-2-1.61h-2.68a2 2 0 0 0-2 1.61l-.78 4.05" />
                                        <path d="m7.88 16.36.8 4a2 2 0 0 0 2 1.61h2.72a2 2 0 0 0 2-1.61l.81-4.05" />
                                        <circle cx="12" cy="12" r="6" />
                                    </svg> </span>
                            </span>
                            <div class="min-w-0 grow">
                                <div class="mb-2 flex items-baseline justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="mb-0 truncate font-medium text-default">Apple Watch</p>
                                        <p class="mb-0 text-xs text-muted">Wearables · 1,248 sold</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-default">$498,700</span>
                                </div>
                                <div
                                    class="progress h-1.5"
                                    role="progressbar"
                                    aria-label="Apple Watch share of sales"
                                    aria-valuenow="92"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="progress-bar bg-primary" style="width: 92%"></div>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-center gap-4 py-3.5">
                            <span class="avatar">
                                <span class="avatar-name rounded-lg bg-info-lighter text-info">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="14" height="20" x="5" y="2" rx="2" ry="2" />
                                        <path d="M12 18h.01" />
                                    </svg> </span>
                            </span>
                            <div class="min-w-0 grow">
                                <div class="mb-2 flex items-baseline justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="mb-0 truncate font-medium text-default">Smartphone X</p>
                                        <p class="mb-0 text-xs text-muted">Phones · 986 sold</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-default">$887,400</span>
                                </div>
                                <div
                                    class="progress h-1.5"
                                    role="progressbar"
                                    aria-label="Smartphone X share of sales"
                                    aria-valuenow="78"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="progress-bar bg-info" style="width: 78%"></div>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-center gap-4 py-3.5">
                            <span class="avatar">
                                <span class="avatar-name rounded-lg bg-secondary-lighter text-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3" />
                                    </svg> </span>
                            </span>
                            <div class="min-w-0 grow">
                                <div class="mb-2 flex items-baseline justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="mb-0 truncate font-medium text-default">Wireless Headphones</p>
                                        <p class="mb-0 text-xs text-muted">Audio · 864 sold</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-default">$129,600</span>
                                </div>
                                <div
                                    class="progress h-1.5"
                                    role="progressbar"
                                    aria-label="Wireless Headphones share of sales"
                                    aria-valuenow="66"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="progress-bar bg-secondary" style="width: 66%"></div>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-center gap-4 py-3.5">
                            <span class="avatar">
                                <span class="avatar-name rounded-lg bg-warning-lighter text-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 5a2 2 0 0 1 2 2v8.526a2 2 0 0 0 .212.897l1.068 2.127a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45l1.068-2.127A2 2 0 0 0 4 15.526V7a2 2 0 0 1 2-2z" />
                                        <path d="M20.054 15.987H3.946" />
                                    </svg> </span>
                            </span>
                            <div class="min-w-0 grow">
                                <div class="mb-2 flex items-baseline justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="mb-0 truncate font-medium text-default">Laptop Pro 14</p>
                                        <p class="mb-0 text-xs text-muted">Computers · 512 sold</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-default">$716,800</span>
                                </div>
                                <div
                                    class="progress h-1.5"
                                    role="progressbar"
                                    aria-label="Laptop Pro 14 share of sales"
                                    aria-valuenow="45"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="progress-bar bg-warning" style="width: 45%"></div>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-center gap-4 py-3.5">
                            <span class="avatar">
                                <span class="avatar-name rounded-lg bg-success-lighter text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M13.997 4a2 2 0 0 1 1.76 1.05l.486.9A2 2 0 0 0 18.003 7H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1.997a2 2 0 0 0 1.759-1.048l.489-.904A2 2 0 0 1 10.004 4z" />
                                        <circle cx="12" cy="13" r="3" />
                                    </svg> </span>
                            </span>
                            <div class="min-w-0 grow">
                                <div class="mb-2 flex items-baseline justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="mb-0 truncate font-medium text-default">Mirrorless Camera</p>
                                        <p class="mb-0 text-xs text-muted">Cameras · 338 sold</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-default">$304,200</span>
                                </div>
                                <div
                                    class="progress h-1.5"
                                    role="progressbar"
                                    aria-label="Mirrorless Camera share of sales"
                                    aria-valuenow="30"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="progress-bar bg-success" style="width: 30%"></div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card border-0 mt-4 lg:mt-6">
            <div class="card-header flex items-center justify-between gap-4 border-0 px-5 pt-5 pb-4">
                <h2 class="card-title mb-0 text-xl">Products</h2>
                <a href="#" class="btn btn-text-primary btn-sm">View all</a>
            </div>
            <div class="card-body px-5 pt-0 pb-5">
                <div class="overflow-x-auto">
                    <table class="table min-w-3xl whitespace-nowrap">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-0">Product</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Sold</th>
                                <th scope="col" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-0">
                                    <div class="flex items-center gap-3">
                                        <a href="#" class="avatar shrink-0" tabindex="-1" aria-hidden="true">
                                            <span class="avatar-name rounded-lg bg-primary-lighter text-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 10v2.2l1.6 1" />
                                                    <path d="m16.13 7.66-.81-4.05a2 2 0 0 0-2-1.61h-2.68a2 2 0 0 0-2 1.61l-.78 4.05" />
                                                    <path d="m7.88 16.36.8 4a2 2 0 0 0 2 1.61h2.72a2 2 0 0 0 2-1.61l.81-4.05" />
                                                    <circle cx="12" cy="12" r="6" />
                                                </svg> </span>
                                        </a>
                                        <div>
                                            <a href="#" class="link link-neutral link-hover font-medium">Apple Watch</a>
                                            <p class="mb-0 text-xs text-muted">SKU: WCH-1042</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Wearables</td>
                                <td>$399.00</td>
                                <td>423</td>
                                <td>1,248</td>
                                <td class="text-center"><span class="badge badge-subtle-success rounded-full">In stock</span></td>
                            </tr>
                            <tr>
                                <td class="ps-0">
                                    <div class="flex items-center gap-3">
                                        <a href="#" class="avatar shrink-0" tabindex="-1" aria-hidden="true">
                                            <span class="avatar-name rounded-lg bg-secondary-lighter text-secondary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3" />
                                                </svg> </span>
                                        </a>
                                        <div>
                                            <a href="#" class="link link-neutral link-hover font-medium">Wireless Headphones</a>
                                            <p class="mb-0 text-xs text-muted">SKU: AUD-2210</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Audio</td>
                                <td>$149.00</td>
                                <td>18</td>
                                <td>864</td>
                                <td class="text-center"><span class="badge badge-subtle-warning rounded-full">Low stock</span></td>
                            </tr>
                            <tr>
                                <td class="ps-0">
                                    <div class="flex items-center gap-3">
                                        <a href="#" class="avatar shrink-0" tabindex="-1" aria-hidden="true">
                                            <span class="avatar-name rounded-lg bg-info-lighter text-info">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="14" height="20" x="5" y="2" rx="2" ry="2" />
                                                    <path d="M12 18h.01" />
                                                </svg> </span>
                                        </a>
                                        <div>
                                            <a href="#" class="link link-neutral link-hover font-medium">Smartphone X</a>
                                            <p class="mb-0 text-xs text-muted">SKU: PHN-3307</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Phones</td>
                                <td>$899.00</td>
                                <td>156</td>
                                <td>986</td>
                                <td class="text-center"><span class="badge badge-subtle-success rounded-full">In stock</span></td>
                            </tr>
                            <tr>
                                <td class="ps-0">
                                    <div class="flex items-center gap-3">
                                        <a href="#" class="avatar shrink-0" tabindex="-1" aria-hidden="true">
                                            <span class="avatar-name rounded-lg bg-warning-lighter text-warning">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 5a2 2 0 0 1 2 2v8.526a2 2 0 0 0 .212.897l1.068 2.127a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45l1.068-2.127A2 2 0 0 0 4 15.526V7a2 2 0 0 1 2-2z" />
                                                    <path d="M20.054 15.987H3.946" />
                                                </svg> </span>
                                        </a>
                                        <div>
                                            <a href="#" class="link link-neutral link-hover font-medium">Laptop Pro 14</a>
                                            <p class="mb-0 text-xs text-muted">SKU: CMP-4120</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Computers</td>
                                <td>$1,399.00</td>
                                <td>0</td>
                                <td>512</td>
                                <td class="text-center"><span class="badge badge-subtle-danger rounded-full">Out of stock</span></td>
                            </tr>
                            <tr>
                                <td class="ps-0">
                                    <div class="flex items-center gap-3">
                                        <a href="#" class="avatar shrink-0" tabindex="-1" aria-hidden="true">
                                            <span class="avatar-name rounded-lg bg-success-lighter text-success">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M13.997 4a2 2 0 0 1 1.76 1.05l.486.9A2 2 0 0 0 18.003 7H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1.997a2 2 0 0 0 1.759-1.048l.489-.904A2 2 0 0 1 10.004 4z" />
                                                    <circle cx="12" cy="13" r="3" />
                                                </svg> </span>
                                        </a>
                                        <div>
                                            <a href="#" class="link link-neutral link-hover font-medium">Mirrorless Camera</a>
                                            <p class="mb-0 text-xs text-muted">SKU: CAM-5018</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Cameras</td>
                                <td>$899.00</td>
                                <td>64</td>
                                <td>338</td>
                                <td class="text-center"><span class="badge badge-subtle-success rounded-full">In stock</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="pagination-summary">
                        Showing <span class="pagination-count">5 out of 48</span> products
                    </div>
                    <nav aria-label="Products pagination">
                        <ul class="pagination mb-0">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="Previous"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg></a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item disabled"><span class="page-link">…</span></li>
                            <li class="page-item"><a class="page-link" href="#">10</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </main>
</section>
@endsection