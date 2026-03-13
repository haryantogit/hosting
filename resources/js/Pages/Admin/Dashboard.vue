<template>
    <Head title="Dashboard" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <!-- [Invoices Awaiting Payment] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="feather-dollar-sign"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-dark"><span class="counter">45</span>/<span class="counter">76</span></div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line">Invoices Awaiting Payment</h3>
                                    </div>
                                </div>
                                <a href="javascript:void(0);">
                                    <i class="feather-more-vertical"></i>
                                </a>
                            </div>
                            <div class="pt-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="javascript:void(0);" class="fs-12 fw-medium text-muted text-truncate-1-line">Invoices Awaiting </a>
                                    <div class="w-100 text-end">
                                        <span class="fs-12 text-dark">$5,569</span>
                                        <span class="fs-11 text-muted">(56%)</span>
                                    </div>
                                </div>
                                <div class="progress mt-2 ht-3">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 56%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Invoices Awaiting Payment] end -->
                <!-- [Converted Leads] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="feather-cast"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-dark"><span class="counter">48</span>/<span class="counter">86</span></div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line">Converted Leads</h3>
                                    </div>
                                </div>
                                <a href="javascript:void(0);">
                                    <i class="feather-more-vertical"></i>
                                </a>
                            </div>
                            <div class="pt-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="javascript:void(0);" class="fs-12 fw-medium text-muted text-truncate-1-line">Converted Leads </a>
                                    <div class="w-100 text-end">
                                        <span class="fs-12 text-dark">52 Completed</span>
                                        <span class="fs-11 text-muted">(63%)</span>
                                    </div>
                                </div>
                                <div class="progress mt-2 ht-3">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 63%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Converted Leads] end -->
                <!-- [Projects In Progress] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="feather-briefcase"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-dark"><span class="counter">16</span>/<span class="counter">20</span></div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line">Projects In Progress</h3>
                                    </div>
                                </div>
                                <a href="javascript:void(0);">
                                    <i class="feather-more-vertical"></i>
                                </a>
                            </div>
                            <div class="pt-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="javascript:void(0);" class="fs-12 fw-medium text-muted text-truncate-1-line">Projects In Progress </a>
                                    <div class="w-100 text-end">
                                        <span class="fs-12 text-dark">16 Completed</span>
                                        <span class="fs-11 text-muted">(78%)</span>
                                    </div>
                                </div>
                                <div class="progress mt-2 ht-3">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 78%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Projects In Progress] end -->
                <!-- [Conversion Rate] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="feather-activity"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-dark"><span class="counter">46.59</span>%</div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line">Conversion Rate</h3>
                                    </div>
                                </div>
                                <a href="javascript:void(0);">
                                    <i class="feather-more-vertical"></i>
                                </a>
                            </div>
                            <div class="pt-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="javascript:void(0);" class="fs-12 fw-medium text-muted text-truncate-1-line"> Conversion Rate </a>
                                    <div class="w-100 text-end">
                                        <span class="fs-12 text-dark">$2,254</span>
                                        <span class="fs-11 text-muted">(46%)</span>
                                    </div>
                                </div>
                                <div class="progress mt-2 ht-3">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 46%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Conversion Rate] end -->
            </div>

            <!-- [Payment Records + Total Sales] start -->
            <div class="row mt-4">
                <!-- Payment Record Chart -->
                <div class="col-xxl-8">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Payment Record</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-at-sign"></i>New</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-calendar"></i>Event</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-trash-2"></i>Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div id="payment-records-chart"></div>
                        </div>
                        <div class="card-footer">
                            <div class="row g-4">
                                <div class="col-lg-3">
                                    <div class="p-3 border border-dashed rounded">
                                        <div class="fs-12 text-muted mb-1">Awaiting</div>
                                        <h6 class="fw-bold text-dark">$5,486</h6>
                                        <div class="progress mt-2 ht-3">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 81%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="p-3 border border-dashed rounded">
                                        <div class="fs-12 text-muted mb-1">Completed</div>
                                        <h6 class="fw-bold text-dark">$9,275</h6>
                                        <div class="progress mt-2 ht-3">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 82%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="p-3 border border-dashed rounded">
                                        <div class="fs-12 text-muted mb-1">Rejected</div>
                                        <h6 class="fw-bold text-dark">$3,868</h6>
                                        <div class="progress mt-2 ht-3">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 68%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="p-3 border border-dashed rounded">
                                        <div class="fs-12 text-muted mb-1">Revenue</div>
                                        <h6 class="fw-bold text-dark">$50,668</h6>
                                        <div class="progress mt-2 ht-3">
                                            <div class="progress-bar bg-dark" role="progressbar" style="width: 75%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Sales Card -->
                <div class="col-xxl-4">
                    <div class="card stretch stretch-full overflow-hidden">
                        <div class="bg-primary text-white">
                            <div class="p-4">
                                <span class="badge bg-light text-primary float-end">12%</span>
                                <div class="text-start">
                                    <h4 class="text-reset">30,569</h4>
                                    <p class="text-reset m-0">Total Sales</p>
                                </div>
                            </div>
                            <div id="total-sales-color-graph"></div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="hstack gap-3">
                                    <div class="avatar-text bg-gray-200">
                                        <i class="feather-shopping-cart"></i>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">Shopify eCommerce Store</a>
                                        <span class="fs-12 text-muted">Development</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">$1200</div>
                                    <div class="fs-12 text-end">6 Projects</div>
                                </div>
                            </div>
                            <hr class="border-dashed my-3" />
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="hstack gap-3">
                                    <div class="avatar-text bg-gray-200">
                                        <i class="feather-smartphone"></i>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">iOS Apps Development</a>
                                        <span class="fs-12 text-muted">Development</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">$1450</div>
                                    <div class="fs-12 text-end">3 Projects</div>
                                </div>
                            </div>
                            <hr class="border-dashed my-3" />
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="hstack gap-3">
                                    <div class="avatar-text bg-gray-200">
                                        <i class="feather-layout"></i>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">Figma Dashboard Design</a>
                                        <span class="fs-12 text-muted">UI/UX Design</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">$1250</div>
                                    <div class="fs-12 text-end">5 Projects</div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="card-footer fs-11 fw-bold text-uppercase text-center py-4">FULL DETAILS</a>
                    </div>
                </div>
            </div>
            <!-- [Payment Records + Total Sales] end -->
            
            <!-- [Mini] start -->
            <div class="row mt-4">
                <div class="col-lg-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="avatar-text">
                                    <i class="feather-star"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">Tasks Completed</div>
                                    <div class="fs-12 text-muted">22/35 completed</div>
                                </div>
                            </div>
                            <div class="fs-4 fw-bold text-dark">22/35</div>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-between gap-4">
                            <div id="task-completed-area-chart"></div>
                            <div class="fs-12 text-muted text-nowrap">
                                <span class="fw-semibold text-primary">28% more</span><br />
                                <span>from last week</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="avatar-text">
                                    <i class="feather-file-text"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">New Tasks</div>
                                    <div class="fs-12 text-muted">0/20 tasks</div>
                                </div>
                            </div>
                            <div class="fs-4 fw-bold text-dark">5/20</div>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-between gap-4">
                            <div id="new-tasks-area-chart"></div>
                            <div class="fs-12 text-muted text-nowrap">
                                <span class="fw-semibold text-success">34% more</span><br />
                                <span>from last week</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="avatar-text">
                                    <i class="feather-airplay"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">Project Done</div>
                                    <div class="fs-12 text-muted">20/30 project</div>
                                </div>
                            </div>
                            <div class="fs-4 fw-bold text-dark">20/30</div>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-between gap-4">
                            <div id="project-done-area-chart"></div>
                            <div class="fs-12 text-muted text-nowrap">
                                <span class="fw-semibold text-danger">42% more</span><br />
                                <span>from last week</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [Mini] end -->

            <!-- [Leads Overview + Latest Leads] start -->
            <div class="row mt-4">
                <!-- Leads Overview Donut -->
                <div class="col-xxl-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Leads Overview</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-at-sign"></i>New</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-calendar"></i>Event</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-bell"></i>Snoozed</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-trash-2"></i>Deleted</a>
                                        <div class="dropdown-divider"></div>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-settings"></i>Settings</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-life-buoy"></i>Tips & Tricks</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-card-action">
                            <div id="leads-overview-donut"></div>
                            <div class="row g-2 mt-2">
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #3454d1"></span>
                                        <span>New<span class="fs-10 text-muted ms-1">(20K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #0d519e"></span>
                                        <span>Contacted<span class="fs-10 text-muted ms-1">(15K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #1976d2"></span>
                                        <span>Qualified<span class="fs-10 text-muted ms-1">(10K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #1e88e5"></span>
                                        <span>Working<span class="fs-10 text-muted ms-1">(18K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #2196f3"></span>
                                        <span>Customer<span class="fs-10 text-muted ms-1">(10K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #42a5f5"></span>
                                        <span>Proposal<span class="fs-10 text-muted ms-1">(15K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #64b5f6"></span>
                                        <span>Leads<span class="fs-10 text-muted ms-1">(16K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #90caf9"></span>
                                        <span>Progress<span class="fs-10 text-muted ms-1">(14K)</span></span>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);" class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                        <span class="wd-7 ht-7 rounded-circle d-inline-block" style="background-color: #aad6fa"></span>
                                        <span>Others<span class="fs-10 text-muted ms-1">(10K)</span></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Latest Leads Table -->
                <div class="col-xxl-8">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Latest Leads</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-at-sign"></i>New</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-calendar"></i>Event</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-bell"></i>Snoozed</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-trash-2"></i>Deleted</a>
                                        <div class="dropdown-divider"></div>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-settings"></i>Settings</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-life-buoy"></i>Tips & Tricks</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="row">Users</th>
                                            <th>Proposal</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image"><img src="/admin-assets/images/avatar/2.png" alt="" /></div>
                                                    <a href="javascript:void(0);">
                                                        <span class="d-block">Archie Cantones</span>
                                                        <span class="fs-12 d-block fw-normal text-muted">arcie.tones@gmail.com</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-gray-200 text-dark">Sent</span></td>
                                            <td>11/06/2023 10:53</td>
                                            <td><span class="badge bg-soft-success text-success">Completed</span></td>
                                            <td class="text-end"><a href="javascript:void(0);"><i class="feather-more-vertical"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image"><img src="/admin-assets/images/avatar/3.png" alt="" /></div>
                                                    <a href="javascript:void(0);">
                                                        <span class="d-block">Holmes Cherryman</span>
                                                        <span class="fs-12 d-block fw-normal text-muted">golms.chan@gmail.com</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-gray-200 text-dark">New</span></td>
                                            <td>11/06/2023 10:53</td>
                                            <td><span class="badge bg-soft-primary text-primary">In Progress</span></td>
                                            <td class="text-end"><a href="javascript:void(0);"><i class="feather-more-vertical"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image"><img src="/admin-assets/images/avatar/4.png" alt="" /></div>
                                                    <a href="javascript:void(0);">
                                                        <span class="d-block">Malanie Hanvey</span>
                                                        <span class="fs-12 d-block fw-normal text-muted">lanie.nveyn@gmail.com</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-gray-200 text-dark">Sent</span></td>
                                            <td>11/06/2023 10:53</td>
                                            <td><span class="badge bg-soft-success text-success">Completed</span></td>
                                            <td class="text-end"><a href="javascript:void(0);"><i class="feather-more-vertical"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image"><img src="/admin-assets/images/avatar/5.png" alt="" /></div>
                                                    <a href="javascript:void(0);">
                                                        <span class="d-block">Kenneth Hune</span>
                                                        <span class="fs-12 d-block fw-normal text-muted">nneth.une@gmail.com</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-gray-200 text-dark">Returning</span></td>
                                            <td>11/06/2023 10:53</td>
                                            <td><span class="badge bg-soft-warning text-warning">Not interested</span></td>
                                            <td class="text-end"><a href="javascript:void(0);"><i class="feather-more-vertical"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image"><img src="/admin-assets/images/avatar/6.png" alt="" /></div>
                                                    <a href="javascript:void(0);">
                                                        <span class="d-block">Valentine Maton</span>
                                                        <span class="fs-12 d-block fw-normal text-muted">alenine.aton@gmail.com</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-gray-200 text-dark">Sent</span></td>
                                            <td>11/06/2023 10:53</td>
                                            <td><span class="badge bg-soft-success text-success">Completed</span></td>
                                            <td class="text-end"><a href="javascript:void(0);"><i class="feather-more-vertical"></i></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            <ul class="list-unstyled d-flex align-items-center gap-2 mb-0 pagination-common-style">
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-arrow-left"></i></a>
                                </li>
                                <li><a href="javascript:void(0);" class="active">1</a></li>
                                <li><a href="javascript:void(0);">2</a></li>
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-dot"></i></a>
                                </li>
                                <li><a href="javascript:void(0);">8</a></li>
                                <li><a href="javascript:void(0);">9</a></li>
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-arrow-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [Leads Overview + Latest Leads] end -->

            <!-- [Final Row] start -->
            <div class="row mt-4">
                <!-- Upcoming Schedule -->
                <div class="col-xxl-4 col-lg-6">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Upcoming Schedule</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-at-sign"></i>New</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-calendar"></i>Event</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="p-3 border border-dashed rounded-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="wd-50 ht-50 bg-soft-primary text-primary lh-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                                            <span class="fs-18 fw-bold mb-1 d-block">20</span>
                                            <span class="fs-10 fw-semibold text-uppercase d-block">Dec</span>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0);" class="fw-bold mb-1 text-truncate-1-line d-block">React Dashboard Design</a>
                                            <span class="fs-11 text-muted">11:30am - 12:30pm</span>
                                        </div>
                                    </div>
                                    <div class="img-group lh-0 ms-3 justify-content-start d-none d-sm-flex">
                                        <div class="avatar-image avatar-sm" data-bs-toggle="tooltip" title="User 1"><img src="/admin-assets/images/avatar/2.png" alt="" /></div>
                                        <div class="avatar-image avatar-sm" data-bs-toggle="tooltip" title="User 2"><img src="/admin-assets/images/avatar/3.png" alt="" /></div>
                                        <div class="avatar-text avatar-sm"><i class="feather-more-horizontal"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 border border-dashed rounded-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="wd-50 ht-50 bg-soft-warning text-warning lh-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                                            <span class="fs-18 fw-bold mb-1 d-block">30</span>
                                            <span class="fs-10 fw-semibold text-uppercase d-block">Dec</span>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0);" class="fw-bold mb-1 text-truncate-1-line d-block">Admin Design Concept</a>
                                            <span class="fs-11 text-muted">10:00am - 12:00pm</span>
                                        </div>
                                    </div>
                                    <div class="img-group lh-0 ms-3 justify-content-start d-none d-sm-flex">
                                        <div class="avatar-image avatar-sm" data-bs-toggle="tooltip" title="User 4"><img src="/admin-assets/images/avatar/4.png" alt="" /></div>
                                        <div class="avatar-image avatar-sm" data-bs-toggle="tooltip" title="User 5"><img src="/admin-assets/images/avatar/5.png" alt="" /></div>
                                        <div class="avatar-text avatar-sm"><i class="feather-more-horizontal"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 border border-dashed rounded-3">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="wd-50 ht-50 bg-soft-success text-success lh-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                                            <span class="fs-18 fw-bold mb-1 d-block">17</span>
                                            <span class="fs-10 fw-semibold text-uppercase d-block">Dec</span>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0);" class="fw-bold mb-1 text-truncate-1-line d-block">Team Meeting</a>
                                            <span class="fs-11 text-muted">08:00am - 09:00am</span>
                                        </div>
                                    </div>
                                    <div class="img-group lh-0 ms-3 justify-content-start d-none d-sm-flex">
                                        <div class="avatar-image avatar-sm" data-bs-toggle="tooltip" title="User 6"><img src="/admin-assets/images/avatar/6.png" alt="" /></div>
                                        <div class="avatar-text avatar-sm"><i class="feather-more-horizontal"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="card-footer fs-11 fw-bold text-uppercase text-center py-4">View All Schedule</a>
                    </div>
                </div>

                <!-- Project Status -->
                <div class="col-xxl-4 col-lg-6">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Project Status</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-refresh-cw"></i>Refresh</a>
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-settings"></i>Settings</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3 w-50">
                                    <div class="avatar-text bg-soft-primary text-primary"><i class="feather-box"></i></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block text-truncate-1-line">App Development</a>
                                        <span class="fs-11 text-muted">Applications</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-fill ms-3">
                                    <div class="progress ht-5 w-100"><div class="progress-bar bg-primary" style="width: 54%"></div></div>
                                    <span class="fs-12 text-muted">54%</span>
                                </div>
                            </div>
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3 w-50">
                                    <div class="avatar-text bg-soft-success text-success"><i class="feather-layout"></i></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block text-truncate-1-line">UI/UX Design</a>
                                        <span class="fs-11 text-muted">Design Kit</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-fill ms-3">
                                    <div class="progress ht-5 w-100"><div class="progress-bar bg-success" style="width: 86%"></div></div>
                                    <span class="fs-12 text-muted">86%</span>
                                </div>
                            </div>
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3 w-50">
                                    <div class="avatar-text bg-soft-warning text-warning"><i class="feather-smartphone"></i></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block text-truncate-1-line">Mobile App</a>
                                        <span class="fs-11 text-muted">iOS / Android</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-fill ms-3">
                                    <div class="progress ht-5 w-100"><div class="progress-bar bg-warning" style="width: 37%"></div></div>
                                    <span class="fs-12 text-muted">37%</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3 w-50">
                                    <div class="avatar-text bg-soft-danger text-danger"><i class="feather-link"></i></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block text-truncate-1-line">Web Integration</a>
                                        <span class="fs-11 text-muted">Development</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-fill ms-3">
                                    <div class="progress ht-5 w-100"><div class="progress-bar bg-danger" style="width: 29%"></div></div>
                                    <span class="fs-12 text-muted">29%</span>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="card-footer fs-11 fw-bold text-uppercase text-center py-4">View All Projects</a>
                    </div>
                </div>

                <!-- Team Progress -->
                <div class="col-xxl-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Team Progress</h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Delete">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger" data-bs-toggle="remove"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Refresh">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" data-bs-toggle="refresh"> </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                        <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand"> </a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                        <div data-bs-toggle="tooltip" title="Options">
                                            <i class="feather-more-vertical"></i>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item"><i class="feather-users"></i>Manage Team</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="hstack justify-content-between border border-dashed rounded-3 p-3 mb-3">
                                <div class="hstack gap-3">
                                    <div class="avatar-image avatar-md"><img src="/admin-assets/images/avatar/1.png" alt="" /></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">Alexandra Della</a>
                                        <span class="fs-11 text-muted">Frontend Developer</span>
                                    </div>
                                </div>
                                <div class="team-progress-1"></div>
                            </div>
                            <div class="hstack justify-content-between border border-dashed rounded-3 p-3 mb-3">
                                <div class="hstack gap-3">
                                    <div class="avatar-image avatar-md"><img src="/admin-assets/images/avatar/2.png" alt="" /></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">Archie Cantones</a>
                                        <span class="fs-11 text-muted">UI/UX Designer</span>
                                    </div>
                                </div>
                                <div class="team-progress-2"></div>
                            </div>
                            <div class="hstack justify-content-between border border-dashed rounded-3 p-3">
                                <div class="hstack gap-3">
                                    <div class="avatar-image avatar-md"><img src="/admin-assets/images/avatar/3.png" alt="" /></div>
                                    <div>
                                        <a href="javascript:void(0);" class="d-block">Malanie Hanvey</a>
                                        <span class="fs-11 text-muted">Backend Developer</span>
                                    </div>
                                </div>
                                <div class="team-progress-3"></div>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="card-footer fs-11 fw-bold text-uppercase text-center py-4">View Full Progress</a>
                    </div>
                </div>
            </div>
            <!-- [Final Row] end -->
        </div>
    </AdminLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { ref, onMounted, onUnmounted } from 'vue'

const props = defineProps({
    stats: Object,
})

onMounted(() => {

    // Initialize tooltips manually after Vue mount
    setTimeout(() => {
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        }

        // Initialize Charts
        if (window.ApexCharts) {
            // Payment Records Chart
            const paymentChartEl = document.querySelector("#payment-records-chart")
            if (paymentChartEl) {
                paymentChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(paymentChartEl, {
                    chart: { height: 380, width: "100%", stacked: !1, toolbar: { show: !1 } },
                    stroke: { width: [1, 2, 3], curve: "smooth", lineCap: "round" },
                    plotOptions: { bar: { endingShape: "rounded", columnWidth: "30%" } },
                    colors: ["#3454d1", "#a2acc7", "#E1E3EA"],
                    series: [{ name: "Payment Rejected", type: "bar", data: [23, 11, 22, 27, 13, 22, 37, 21, 44, 22, 30, 21] }, { name: "Payment Completed", type: "line", data: [44, 55, 41, 67, 22, 43, 21, 41, 56, 27, 43, 41] }, { name: "Awaiting Payment", type: "bar", data: [44, 55, 41, 67, 22, 43, 21, 41, 56, 27, 43, 56] }],
                    fill: { opacity: [.85, .25, 1, 1], gradient: { inverseColors: !1, shade: "light", type: "vertical", opacityFrom: .5, opacityTo: .1, stops: [0, 100, 100, 100] } },
                    markers: { size: 0 },
                    xaxis: { categories: ["JAN/23", "FEB/23", "MAR/23", "APR/23", "MAY/23", "JUN/23", "JUL/23", "AUG/23", "SEP/23", "OCT/23", "NOV/23", "DEC/23"], axisBorder: { show: !1 }, axisTicks: { show: !1 }, labels: { style: { fontSize: "10px", colors: "#A0ACBB" } } },
                    yaxis: { labels: { formatter: function (e) { return +e + "K" }, offsetX: -5, offsetY: 0, style: { color: "#A0ACBB" } } },
                    grid: { xaxis: { lines: { show: !1 } }, yaxis: { lines: { show: !1 } } },
                    dataLabels: { enabled: !1 },
                    tooltip: { y: { formatter: function (e) { return +e + "K" } }, style: { fontSize: "12px", fontFamily: "Inter" } },
                    legend: { show: !1, labels: { fontSize: "12px", colors: "#A0ACBB" }, fontSize: "12px", fontFamily: "Inter" }
                }).render()
            }

            // Total Sales Chart
            const salesChartEl = document.querySelector("#total-sales-color-graph")
            if (salesChartEl) {
                salesChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(salesChartEl, {
                    chart: { type: "area", height: 150, sparkline: { enabled: !0 } },
                    dataLabels: { enabled: !1 },
                    colors: ["#93a9ff"], // Lighter color for blue background
                    fill: { type: "solid", opacity: .4 },
                    stroke: { curve: "smooth", width: 3 },
                    series: [{ name: "Total Sales", data: [20, 10, 18, 12, 25, 10, 20] }],
                    yaxis: { min: 0, max: 30 },
                    tooltip: { theme: "dark", y: { formatter: function (e) { return +e + "K" } }, style: { fontSize: "12px", fontFamily: "Inter" } }
                }).render()
            }

            // Tasks Completed Chart
            const tasksChartEl = document.querySelector("#task-completed-area-chart")
            if (tasksChartEl) {
                tasksChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(tasksChartEl, {
                    series: [{ name: "Task Completed", data: [44, 55, 41, 60, 52, 66, 51] }],
                    chart: { type: "area", height: 100, toolbar: { show: !1 }, sparkline: { enabled: !0 } },
                    stroke: { width: 2, curve: "smooth" },
                    fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: .2, opacityTo: .75, stops: [0, 90, 100] } },
                    colors: ["#3454d1"],
                    grid: { show: !1 },
                    legend: { show: !1 },
                    dataLabels: { enabled: !1 },
                    xaxis: { categories: ["SUN", "MON", "TUE", "WEN", "THU", "FRI", "SAR"], axisBorder: { show: !1 }, axisTicks: { show: !1 } },
                    tooltip: { y: { formatter: function (e) { return +e + " Tasks" } }, style: { fontSize: "12px", colors: "#A0ACBB", fontFamily: "Inter" } }
                }).render()
            }

            // New Tasks Chart
            const newTasksChartEl = document.querySelector("#new-tasks-area-chart")
            if (newTasksChartEl) {
                newTasksChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(newTasksChartEl, {
                    series: [{ name: "New Tasks", data: [44, 55, 41, 60, 52, 66, 51] }],
                    chart: { type: "area", height: 100, toolbar: { show: !1 }, sparkline: { enabled: !0 } },
                    stroke: { width: 2, curve: "smooth" },
                    fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: .2, opacityTo: .75, stops: [0, 90, 100] } },
                    colors: ["#25b865"],
                    grid: { show: !1 },
                    legend: { show: !1 },
                    dataLabels: { enabled: !1 },
                    xaxis: { categories: ["SUN", "MON", "TUE", "WEN", "THU", "FRI", "SAR"], axisBorder: { show: !1 }, axisTicks: { show: !1 } },
                    tooltip: { y: { formatter: function (e) { return +e + " Projects" } }, style: { fontSize: "12px", colors: "#A0ACBB", fontFamily: "Inter" } }
                }).render()
            }

            // Project Done Chart
            const projectDoneChartEl = document.querySelector("#project-done-area-chart")
            if (projectDoneChartEl) {
                projectDoneChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(projectDoneChartEl, {
                    series: [{ name: "Project Done", data: [44, 55, 41, 60, 52, 66, 51] }],
                    chart: { type: "area", height: 100, toolbar: { show: !1 }, sparkline: { enabled: !0 } },
                    stroke: { width: 2, curve: "smooth" },
                    fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: .2, opacityTo: .75, stops: [0, 90, 100] } },
                    colors: ["#d13b4c"],
                    grid: { show: !1 },
                    legend: { show: !1 },
                    dataLabels: { enabled: !1 },
                    xaxis: { categories: ["SUN", "MON", "TUE", "WEN", "THU", "FRI", "SAR"], axisBorder: { show: !1 }, axisTicks: { show: !1 } },
                    tooltip: { y: { formatter: function (e) { return +e + " Projects" } }, style: { fontSize: "12px", colors: "#A0ACBB", fontFamily: "Inter" } }
                }).render()
            }

            // Leads Overview Donut
            const donutChartEl = document.querySelector("#leads-overview-donut")
            if (donutChartEl) {
                donutChartEl.innerHTML = "" // Clear existing
                new window.ApexCharts(donutChartEl, {
                    chart: { width: 328, type: "donut" },
                    dataLabels: { enabled: !1 },
                    series: [20, 15, 10, 18, 10, 15, 16, 14, 10],
                    labels: ["New", "Contacted", "Qualified", "Working", "Customer", "Proposal", "Leads", "Prograss", "Others"],
                    colors: ["#3454d1", "#1565c0", "#1976d2", "#1e88e5", "#2196f3", "#42a5f5", "#64b5f6", "#90caf9", "#aad6fa"],
                    stroke: { width: 0, lineCap: "round" },
                    legend: { show: !1 },
                    plotOptions: { pie: { donut: { size: "85%", labels: { show: !1 } } } },
                    tooltip: { y: { formatter: function (e) { return +e + "K" } }, style: { colors: "#A0ACBB", fontFamily: "Inter" } }
                }).render()
            }
        }

        // Initialize Circle Progress
        if (window.jQuery && window.jQuery.fn.circleProgress) {
            window.jQuery(".project-progress-1, .team-progress-1").circleProgress({ max: 100, value: 40, textFormat: "percent" })
            window.jQuery(".project-progress-2, .team-progress-2").circleProgress({ max: 100, value: 65, textFormat: "percent" })
            window.jQuery(".project-progress-3, .team-progress-3").circleProgress({ max: 100, value: 50, textFormat: "percent" })
            window.jQuery(".project-progress-4, .team-progress-4").circleProgress({ max: 100, value: 75, textFormat: "percent" })
        }

        // Initialize card actions (Refresh, Maximize, Remove)
        const cardActions = document.querySelectorAll('.card-header-btn a')
        cardActions.forEach(btn => {
            btn.addEventListener('click', function (e) {
                const toggle = this.getAttribute('data-bs-toggle')
                const card = this.closest('.card')
                if (!card) return

                if (toggle === 'refresh') {
                    card.classList.add('card-loading')
                    setTimeout(() => card.classList.remove('card-loading'), 1500)
                } else if (toggle === 'expand') {
                    card.classList.toggle('card-maximize')
                } else if (toggle === 'remove') {
                    card.remove()
                }
            })
        })
    }, 500)
})

onUnmounted(() => {
})
</script>
