
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">HRM</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">HRM</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light me-2">
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade
                            </button>
                            <button type="button" class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light">
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report
                            </button>
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start:: row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body p-5">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="120" r="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><rect x="40" y="40" width="176" height="176" rx="8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M57.78,216a72,72,0,0,1,140.44,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between flex-auto flex-wrap">
                                            <div>
                                                <span class="block mb-1 font-medium">Total Employees</span>
                                                <h3 class="font-semibold mb-2">12,116</h3>
                                                <div class="text-[13px]">
                                                    <span class="text-success me-1 inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>2.45%</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Increased this year</span>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <div id="total-employees"></div>
                                                <h5 class="font-semibold mb-0 chart-value text-primary dark:text-primary">40%</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body p-5">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-secondary">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="120" r="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M63.8,199.37a72,72,0,0,1,128.4,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="176" y1="56" x2="224" y2="56" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="200" y1="32" x2="200" y2="80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M222.67,112A95.92,95.92,0,1,1,144,33.33" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between flex-auto flex-wrap">
                                            <div>
                                                <span class="block mb-1 font-medium">New Employees</span>
                                                <h3 class="font-semibold mb-2">1,116</h3>
                                                <div class="text-[13px]">
                                                    <span class="text-danger me-1 inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>1.5%</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Decreased this year</span>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <div id="new-employees"></div>
                                                <h5 class="font-semibold mb-0 chart-value text-secondary  dark:text-secondary">20%</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body p-5">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-success">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="120" r="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M63.8,199.37a72,72,0,0,1,128.4,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="176" y1="56" x2="224" y2="56" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M218.54,96A95.93,95.93,0,1,1,144,33.33" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between flex-auto flex-wrap">
                                            <div>
                                                <span class="block mb-1 font-medium">Resigned Employees</span>
                                                <h3 class="font-semibold mb-2">102</h3>
                                                <div class="text-[13px]">
                                                    <span class="text-danger me-1 inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>2.5%</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Decreased this year</span>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <div id="resigned-employees"></div>
                                                <h5 class="font-semibold mb-0 chart-value text-success  dark:text-success">50%</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body p-5">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-info">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="136" r="32" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M80,192a60,60,0,0,1,96,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><rect x="32" y="48" width="192" height="160" rx="8" transform="translate(256) rotate(90)" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="96" y1="64" x2="160" y2="64" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between flex-auto flex-wrap">
                                            <div>
                                                <span class="block mb-1 font-medium">Employees On Leave</span>
                                                <h3 class="font-semibold mb-2">212</h3>
                                                <div class="text-[13px]">
                                                    <span class="text-success me-1 inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>1.32%</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Increased this year</span>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <div id="employees-on-leave"></div>
                                                <h5 class="font-semibold mb-0 chart-value text-info  dark:text-info">60%</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Attendance Overview</div>
                                </div>
                                <div class="box-body">
                                    <div id="attendance-overview"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">Upcoming Events</div>
                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-soft-primary">
                                        View All
                                    </a>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled timeline-widget1 mb-0">
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">15</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Jun</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content">Join us in celebrating John Doe's birthday with cake in the break room at 3:00 PM</p>
                                                        <p class="mb-0 text-xs leading-none text-textmuted dark:text-textmuted/50">10:00AM<span class="badge bg-secondary-transparent ms-2">Birthday</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">22</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Jun</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content ">Office closed in observance of Independence Day. Enjoy your holiday!</p>
                                                        <p class="mb-0 text-xs leading-none text-textmuted dark:text-textmuted/50"><span class="badge bg-primary-transparent">Holiday</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">10</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Jul</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content">Family-friendly event with games, food, and activities. A great opportunity for team building and relaxation.</p>
                                                        <p class="mb-2 text-xs leading-none text-textmuted dark:text-textmuted/50">09:00AM - 06:00PM<span class="badge bg-success-transparent ms-2">Picnic</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">18</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Jul</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content">National Holiday - Dolore Ipsum</p>
                                                        <p class="mb-0 text-xs leading-none text-textmuted dark:text-textmuted/50"><span class="badge bg-primary-transparent">Holiday</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">05</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Aug</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content">John pup birthday - Team Member</p>
                                                        <p class="mb-2 text-xs leading-none text-textmuted dark:text-textmuted/50">09:00AM<span class="badge bg-secondary-transparent ms-2">Birthday</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="timeline-widget-list">
                                            <div class="flex items-top">
                                                <div class="me-12 text-center">
                                                    <span class="block font-semibold">20</span>
                                                    <span class="block text-xs text-textmuted dark:text-textmuted/50">Aug</span>
                                                </div>
                                                <div class="flex flex-wrap flex-auto items-top justify-between">
                                                    <div>
                                                        <p class="mb-1 truncate timeline-widget-content">Amet sed no dolor kasd - Et Dolores Tempor Erat</p>
                                                        <p class="mb-2 text-xs leading-none text-textmuted dark:text-textmuted/50">04:00PM<span class="badge bg-info-transparent ms-2">Announcement</span></p>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="p-2 text-base text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">Employee Work Format</div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="leads-source-chart flex items-center justify-center p-4 border-b border-b-dashed border-defaultborder dark:border-defaultborder/10">
                                        <div id="work-format"></div>
                                    </div>
                                    <ul class="ti-list-group list-group-flush employee-work-format-list !border-0">
                                        <li class="ti-list-group-item">
                                            <div class="flex items-center justify-between">
                                                <div class="font-semibold">Remote</div>
                                                <h6 class="font-semibold mb-0"><span class="text-[13px] me-2 inline-flex items-center text-success"><i class="ti ti-arrow-up"></i>4.26%</span>230</h6>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item">
                                            <div class="flex items-center justify-between">
                                                <div class="font-semibold">On Site</div>
                                                <h6 class="font-semibold mb-0"><span class="text-[13px] me-2 inline-flex items-center text-success"><i class="ti ti-arrow-up"></i>2.43%</span>200</h6>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item">
                                            <div class="flex items-center justify-between">
                                                <div class="font-semibold">Hybrid</div>
                                                <h6 class="font-semibold mb-0"><span class="text-[13px] me-2 inline-flex items-center text-danger"><i class="ti ti-arrow-down"></i>0.93%</span>178</h6>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item">
                                            <div class="flex items-center justify-between">
                                                <div class="font-semibold">Shift Work</div>
                                                <h6 class="font-semibold mb-0"><span class="text-[13px] me-2 inline-flex items-center text-success"><i class="ti ti-arrow-up"></i>8.84%</span>153</h6>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Meetings Schedule
                                    </div>
                                    <button class="ti-btn ti-btn-sm btn-wave ti-btn-soft-primary">View All</button>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled mb-0 schedule-list">
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-danger-transparent">
                                                        <i class="ri-vidicon-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Lead Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">03 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-primary ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-info-transparent">
                                                        <i class="ri-phone-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Project Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">04 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-light ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-danger-transparent">
                                                        <i class="ri-vidicon-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Team Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">05 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-light ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-info-transparent">
                                                        <i class="ri-phone-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Client Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">06 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-light ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-info-transparent">
                                                        <i class="ri-phone-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Client Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">06 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-light ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md bg-info-transparent">
                                                        <i class="ri-phone-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto ms-3">
                                                    <p class="font-semibold mb-0">Project Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 mb-0">04 Feb(9.00am-10.00am)</p>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-light ti-btn-sm">Join Now</button>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">Leave Request</div>
                                    <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light border">View All</a>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap mb-0">
                                            <thead>
                                                <tr  class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Employee</th>
                                                    <th scope="col">Type</th>
                                                    <th scope="col">Days</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="">
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <p class="mb-0 text-sm">Socrates Itumay</p>
                                                                <a href="javascript:void(0);">Team Lead</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="">Sick Leave</span>
                                                    </td>
                                                    <td>
                                                        <span class="">2 Days</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Approved</span>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-primary"><i class="ti ti-eye"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-success"><i class="ti ti-pencil"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full  ti-btn-soft-danger"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <p class="mb-0 text-sm">Samantha Paul</p>
                                                                <a href="javascript:void(0);">Sr.UI Developer</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="">Casual Leave</span>
                                                    </td>
                                                    <td>
                                                        <span class="">1 Day</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-primary"><i class="ti ti-eye"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-success"><i class="ti ti-pencil"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full  ti-btn-soft-danger"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm">
                                                                <img src="{{asset('build/assets/images/faces/14.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <p class="mb-0 text-sm">Gray Noal</p>
                                                                <a href="javascript:void(0);">Java Developer</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="">Paternity Leave</span>
                                                    </td>
                                                    <td>
                                                        <span class="">5 Days</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Approved</span>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-primary"><i class="ti ti-eye"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-success"><i class="ti ti-pencil"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full  ti-btn-soft-danger"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm">
                                                                <img src="{{asset('build/assets/images/faces/15.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <p class="mb-0 text-sm">Gray Noal</p>
                                                                <a href="javascript:void(0);">React Developer</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="">Personal Leave</span>
                                                    </td>
                                                    <td>
                                                        <span class="">2 Days</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">Rejected</span>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-primary"><i class="ti ti-eye"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-success"><i class="ti ti-pencil"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full  ti-btn-soft-danger"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="border-bottom-0">
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm">
                                                                <img src="{{asset('build/assets/images/faces/16.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <p class="mb-0 text-sm">Pope Johnson</p>
                                                                <a href="javascript:void(0);">Jr.Java Developer</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="">Gifted Leave</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="">2 Days</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="badge bg-warning-transparent">Pending
                                                        </span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-primary"><i class="ti ti-eye"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full ti-btn-soft-success"><i class="ti ti-pencil"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete" class="ti-btn ti-btn-icon ti-btn-sm !rounded-full  ti-btn-soft-danger"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Recruitment Pipeline
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled recruitment-pipeline-list">
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-primary-transparent">
                                                        <i class="ti ti-file-text text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Total Applications
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-primary dark:text-primaryh6 mb-0 font-semibold">1,982</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-secondary-transparent">
                                                        <i class="ti ti-user-plus text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Recruited
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-secondary  dark:text-secondary h6 mb-0">582</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-success-transparent">
                                                        <i class="ti ti-clipboard-plus text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Short Listed
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-success dark:text-success h6 mb-0">395</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-warning-transparent">
                                                        <i class="ti ti-file-x text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Rejected
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-warning  dark:text-warning h6 mb-0">905</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-info-transparent">
                                                        <i class="ti ti-file-off text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Blocked
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-info  dark:text-info h6 mb-0">582</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-danger-transparent">
                                                        <i class="ti ti-device-imac text-[1.25rem]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto font-semibold">
                                                    Interviewed
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-danger  dark:text-danger h6 mb-0">145</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-3 -->

                    <!-- Start:: row-4 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Leave Requests
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled hrm-leave-requests-list">
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">Sarah Taylor</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Casual Leave</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">John Doe </span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Vacation Leave</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">Jane Smith </span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Sick Leave</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">Robert White</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Leave On Demand</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">Emily Clark</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Casual Leave</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">Alex Johnson</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Sick Leave</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div>
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-medium">William Smith</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Leave On Demand</span>
                                                </div>
                                                <div class="ti-btn-list">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-outline-success ti-btn-icon btn-wave">
                                                            <i class="ri-check-line"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Accept
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon btn-wave">
                                                            <i class="ri-close-fill"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                            Reject
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                    Employees List
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div>
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=" example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-primary ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                Sort By<i class="ri-arrow-down-s-line align-middle ms-1"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">New</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Popular</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Relevant</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <tr>
                                                    <th scope="col" class="!text-center">S.No</th>
                                                    <th scope="col">Employee Name</th>
                                                    <th scope="col">Employee Id</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Contact</th>
                                                    <th scope="col">Salary</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">
                                                        01
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <img src="{{asset('build/assets/images/faces/1.jpg')}}" class="avatar avatar-sm" alt="">
                                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                                <div class="">
                                                                    <a href="javascript:void(0);" class="text-[13px] font-medium">Richard Dom</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="text-primary text-sm">#Spt00120</span>
                                                    </td>
                                                    <td>
                                                        <span class="">Team Leader</span>
                                                    </td>
                                                    <td>
                                                        richard116@demo.com
                                                    </td>
                                                    <td>
                                                        <span class="">+0987654321</span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">$15,000</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-wrap gap-2">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn  ti-btn-soft-primary ti-btn-sm">
                                                                    <span class="ri-pencil-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-soft-danger ti-btn-sm">
                                                                    <span class="ri-delete-bin-7-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Delete
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">
                                                        02
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <img src="{{asset('build/assets/images/faces/2.jpg')}}" class="avatar avatar-sm" alt="">
                                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                                <div class="">
                                                                    <a href="javascript:void(0);" class="text-[13px] font-medium">Kakashra Sri</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="text-primary text-sm">#Spt00121</span>
                                                    </td>
                                                    <td>
                                                        <span class="">Web Developer</span>
                                                    </td>
                                                    <td>
                                                        Kakashra987@demo.com
                                                    </td>
                                                    <td>
                                                        <span class="">+0986548761</span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">$20,000</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-wrap gap-2">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn  ti-btn-soft-primary ti-btn-sm">
                                                                    <span class="ri-pencil-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-soft-danger ti-btn-sm">
                                                                    <span class="ri-delete-bin-7-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Delete
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">
                                                        03
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <img src="{{asset('build/assets/images/faces/3.jpg')}}" class="avatar avatar-sm" alt="">
                                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                                <div class="">
                                                                    <a href="javascript:void(0);" class="text-[13px] font-medium">Nikki Jey</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="text-primary text-sm">#Spt00122</span>
                                                    </td>
                                                    <td>
                                                        <span class="">Project Manager</span>
                                                    </td>
                                                    <td>
                                                        Nikki654@demo.com
                                                    </td>
                                                    <td>
                                                        <span class="">+0986548787</span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">$25,000</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-wrap gap-2">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn  ti-btn-soft-primary ti-btn-sm">
                                                                    <span class="ri-pencil-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-soft-danger ti-btn-sm">
                                                                    <span class="ri-delete-bin-7-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Delete
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">
                                                        04
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <img src="{{asset('build/assets/images/faces/4.jpg')}}" class="avatar avatar-sm" alt="">
                                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                                <div class="">
                                                                    <a href="javascript:void(0);" class="text-[13px] font-medium">Sasukey Ahuhi</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="text-primary text-sm">#Spt00123</span>
                                                    </td>
                                                    <td>
                                                        <span class="">Project Manager</span>
                                                    </td>
                                                    <td>
                                                        Sasukey986@demo.com
                                                    </td>
                                                    <td>
                                                        <span class="">+0986548788</span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">$30,000</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-wrap gap-2">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn  ti-btn-soft-primary ti-btn-sm">
                                                                    <span class="ri-pencil-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-soft-danger ti-btn-sm">
                                                                    <span class="ri-delete-bin-7-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Delete
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        05
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <img src="{{asset('build/assets/images/faces/5.jpg')}}" class="avatar avatar-sm" alt="">
                                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                                <div class="">
                                                                    <a href="javascript:void(0);" class="text-[13px] font-medium">Xiong Yu</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="text-primary text-sm">#Spt00124</span>
                                                    </td>
                                                    <td>
                                                        <span class="">UI Developer</span>
                                                    </td>
                                                    <td>
                                                        Xiongu987@demo.com
                                                    </td>
                                                    <td>
                                                        <span class="">+0986548988</span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">$35,000</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-wrap gap-2">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn  ti-btn-soft-primary ti-btn-sm">
                                                                    <span class="ri-pencil-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-soft-danger ti-btn-sm">
                                                                    <span class="ri-delete-bin-7-line text-sm"></span>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Delete
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <div class="flex items-center">
                                        <div>
                                            Showing 5 Entries <i class="bi bi-arrow-right ms-2 font-medium"></i>
                                        </div>
                                        <div class="ms-auto">
                                            <nav aria-label="Page navigation" class="pagination-style-2">
                                                <ul class="ti-pagination mb-0 flex-wrap">
                                                    <li class="page-item disabled">
                                                        <a class="page-link px-3 py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">
                                                            Prev
                                                        </a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link active px-3 py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">1</a></li>
                                                    <li class="page-item"><a class="page-link px-3 py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">2</a></li>
                                                    <li class="page-item">
                                                        <a class="page-link px-3 py-[0.375rem] !text-primary !border-0"
                                                            href="javascript:void(0);">
                                                            next
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-4 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Projects Dashboard --> 
        @vite('resources/assets/js/hrm-dashboard.js')

@endsection
