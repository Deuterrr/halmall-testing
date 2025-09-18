
@extends('layouts.master')

@section('styles')

        <!-- Swiper CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Projects</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Projects</li>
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
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-7 col-span-12">
                                    <div class="grid grid-cols-12 gap-x-6">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body !p-6">
                                                    <div class="flex items-start justify-between flex-wrap gap-y-2">
                                                        <div>
                                                            <span class="block text-textmuted dark:text-textmuted/50 mb-2">Earnings</span>
                                                            <h3 class="font-semibold leading-none mb-0">$12,563.50<span class="text-success text-[13px] font-semibold ms-1 inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>0.15%</span></h3>
                                                        </div>
                                                        <div>
                                                            <span class="avatar avatar-md bg-primary svg-white">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="svg-white" viewBox="0 0 24 24"><path d="M14,11H10a2,2,0,0,1,0-4h5a1,1,0,0,1,1,1,1,1,0,0,0,2,0,3,3,0,0,0-3-3H13V3a1,1,0,0,0-2,0V5H10a4,4,0,0,0,0,8h4a2,2,0,0,1,0,4H9a1,1,0,0,1-1-1,1,1,0,0,0-2,0,3,3,0,0,0,3,3h2v2a1,1,0,0,0,2,0V19h1a4,4,0,0,0,0-8Z"></path></svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body !p-6">
                                                    <div class="flex items-start justify-between flex-wrap gap-y-2">
                                                        <div>
                                                            <span class="block text-textmuted dark:text-textmuted/50 mb-2">Cost</span>
                                                            <h3 class="font-semibold leading-none mb-0">$6,156.38<span class="text-success text-[13px] ms-1 font-semibold inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>2.50%</span></h3>
                                                        </div>
                                                        <div>
                                                            <span class="avatar avatar-md bg-secondary svg-white">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="svg-white" viewBox="0 0 24 24"><path d="M19,7H18V6a3,3,0,0,0-3-3H5A3,3,0,0,0,2,6H2V18a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V10A3,3,0,0,0,19,7ZM5,5H15a1,1,0,0,1,1,1V7H5A1,1,0,0,1,5,5ZM20,15H19a1,1,0,0,1,0-2h1Zm0-4H19a3,3,0,0,0,0,6h1v1a1,1,0,0,1-1,1H5a1,1,0,0,1-1-1V8.83A3,3,0,0,0,5,9H19a1,1,0,0,1,1,1Z"></path></svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body !p-6">
                                                    <div class="flex items-start justify-between flex-wrap gap-y-2">
                                                        <div>
                                                            <span class="block text-textmuted dark:text-textmuted/50 mb-2">Productivity</span>
                                                            <h3 class="font-semibold leading-none mb-0">$95.5M<span class="text-danger text-[13px] ms-1 font-semibold inline-flex items-center"><i class="ti ti-arrow-narrow-down"></i>4.77%</span></h3>
                                                        </div>
                                                        <div>
                                                            <span class="avatar avatar-md bg-success svg-white">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="svg-white" viewBox="0 0 24 24"><path d="M21.71,7.29a1,1,0,0,0-1.42,0L14,13.59,9.71,9.29a1,1,0,0,0-1.42,0l-6,6a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L9,11.41l4.29,4.3a1,1,0,0,0,1.42,0l7-7A1,1,0,0,0,21.71,7.29Z"></path></svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body !p-6">
                                                    <div class="flex items-start justify-between flex-wrap gap-y-2">
                                                        <div>
                                                            <span class="block text-textmuted dark:text-textmuted/50 mb-2">Total Time On Project</span>
                                                            <h3 class="font-semibold leading-none mb-0">148:00h<span class="text-success text-[13px] ms-1 font-semibold inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>3.36%</span></h3>
                                                        </div>
                                                        <div>
                                                            <span class="avatar avatar-md bg-info svg-white">
                                                                <svg id="Layer_1" class="svg-white" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M15.09814,12.63379,13,11.42285V7a1,1,0,0,0-2,0v5a.99985.99985,0,0,0,.5.86621l2.59814,1.5a1.00016,1.00016,0,1,0,1-1.73242ZM12,2A10,10,0,1,0,22,12,10.01114,10.01114,0,0,0,12,2Zm0,18a8,8,0,1,1,8-8A8.00917,8.00917,0,0,1,12,20Z"></path></svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-5 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Project categories
                                            </div>
                                            <button type="button" class="ti-btn ti-btn-light ti-btn-sm border dark:border-white/10">
                                                View All
                                            </button>
                                        </div>
                                        <div class="box-body !p-6">
                                            <div class="ti-main-progress !h-full items-center mb-4">
                                                <div class="w-full h-[0.4rem] ti-main-progress-bar bg-primary !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                                <div class="w-full h-[0.4rem] ti-main-progress-bar bg-secondary !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                                <div class="w-full h-[0.4rem] ti-main-progress-bar bg-success !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                                <div class="w-full h-[0.4rem] ti-main-progress-bar bg-info !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                                <div class="w-full h-[0.4rem] ti-main-progress-bar bg-light !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between mb-4">
                                                <span class="block text-textmuted dark:text-textmuted/50">Total number of projects</span>
                                                <h6 class="font-semibold mb-0">18,643</h6>
                                            </div>
                                            <div class="grid grid-cols-12 gap-x-6 gap-y-4">
                                                <div class="xl:col-span-6 col-span-12">
                                                    <span class="mb-0 me-1 project-category category1">UI Projects</span>
                                                    <span class="text-success font-semibold text-xs">
                                                        <span class="me-1"><i class="ti ti-trending-up align-middle"></i></span>
                                                        <span class="">(42.34%)</span>
                                                    </span>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <span class="mb-0 me-1 project-category category2">UX Projects</span>
                                                    <span class="text-danger font-semibold text-xs">
                                                        <span class="me-1"><i class="ti ti-trending-down align-middle"></i></span>
                                                        <span class="">(13%)</span>
                                                    </span>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <span class="mb-0 me-1 project-category category3">Finance</span>
                                                    <span class="text-success font-semibold text-xs">
                                                        <span class="me-1"><i class="ti ti-trending-up align-middle"></i></span>
                                                        <span class="">(62%)</span>
                                                    </span>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <span class="mb-0 me-1 project-category category4">Banking</span>
                                                    <span class="text-success font-semibold text-xs">
                                                        <span class="me-1"><i class="ti ti-trending-up align-middle"></i></span>
                                                        <span class="">(22.46%)</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-8 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">Project Statistics</div>
                                        </div>
                                        <div class="box-body">
                                            <div class="grid grid-cols-12 sm:gap-x-6 ps-[3rem]">
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-4 sm:col-span-4 col-span-12">
                                                    <div class="mb-1">Active Projects</div>
                                                    <div class="mb-1 flex items-center flex-wrap">
                                                        <span class="mt-1 h6 mb-0 font-semibold text-primary dark:text-primary">166</span>
                                                        <span class="text-success"><i class="ti ti-arrow-narrow-up ms-1 align-middle"></i>
                                                        <span class="badge bg-success-transparent text-success">+0.9%</span></span>
                                                    </div>
                                                    <div class="text-textmuted dark:text-textmuted/50 text-[13px]">More Projects are yet to start</div>
                                                </div>
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-4 sm:col-span-4 col-span-12">
                                                    <div class="mb-">Completed Projects</div>
                                                    <div class="mb-1 flex items-center flex-wrap">
                                                        <span class="mt-1 h6 mb-0 font-semibold text-primary dark:text-primary">538</span>
                                                        <span class="text-success"><i class="ti ti-arrow-narrow-up ms-1 align-middle"></i>
                                                        <span class="badge bg-success-transparent !text-success">+0.39%</span></span>
                                                    </div>
                                                    <div class="text-textmuted dark:text-textmuted/50 text-[13px]">32 Completed this year</div>
                                                </div>
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-4 sm:col-span-4 col-span-12">
                                                    <div class="mb-1 ">Project Revenue</div>
                                                    <div class="mb-0 flex items-center flex-wrap">
                                                        <span class="mt-1 h6 mb-0 font-semibold text-secondary dark:text-secondary">$32,124.00</span>
                                                        <span class="text-danger"><i class="ti ti-arrow-narrow-up ms-1 align-middle"></i>
                                                        <span class="badge bg-danger-transparent text-danger">-0.15%</span></span>
                                                    </div>
                                                    <div class="text-textmuted dark:text-textmuted/50 text-[13px]">Reached yearly target</div>
                                                </div>
                                            </div>
                                            <div id="project-statistics"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">
                                                To-Do List
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <ul class="list-unstyled projects-to-do-list">
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" checked>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Finish Presentation Slides</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 29, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light dark:border-white/10 ti-btn-sm border">Edit</button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input form-checked-secondary" type="checkbox" value="" id="defaultCheck2" checked>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Send Follow-up Emails</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 27, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light dark:border-white/10  ti-btn-sm border">Edit</button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input form-checked-success" type="checkbox" value="" id="defaultCheck3">
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Research New Software</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 30, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light ti-btn-sm border">Edit</button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input form-checked-warning" type="checkbox" value="" id="defaultCheck4">
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Schedule Training Session</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 29, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light ti-btn-sm border dark:border-white/10 ">Edit</button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input form-checked-info" type="checkbox" value="" id="defaultCheck5" checked>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Update Task Board</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 27, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light ti-btn-sm border dark:border-white/10 ">Edit</button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-3">
                                                        <div class="form-check form-check-md">
                                                            <input class="form-check-input form-checked-danger" type="checkbox" value="" id="defaultCheck6">
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Attend Team Meeting</span>
                                                            <span class="text-[13px] text-textmuted dark:text-textmuted/50">May 28, 2024</span>
                                                        </div>
                                                        <button type="button" class="ti-btn ti-btn-light ti-btn-sm border dark:border-white/10 ">Edit</button>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">
                                                Recent Transactions
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <ul class="list-unstyled project-recent-transactions-list">
                                                <li>
                                                    <div class="flex items-center gap-2">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-ms avatar-rounded bg-primary-transparent font-semibold text-sm">
                                                                S
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Swift Ads</span>
                                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Payment</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="h6 mb-0 font-semibold text-danger dark:text-danger">-$500</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">May 25, 2024</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-2">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-ms avatar-rounded bg-secondary-transparent font-semibold text-sm">
                                                                E
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Eco Build</span>
                                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Expense</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="h6 mb-0 font-semibold text-danger dark:text-danger">-$200</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">May 24, 2024</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-2">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-ms avatar-rounded bg-success-transparent font-semibold text-sm">
                                                                H
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Health Track</span>
                                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Income</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="h6 mb-0 font-semibold text-success  dark:text-success">+$1000</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">May 23, 2024</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-2">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-ms avatar-rounded bg-info-transparent font-semibold text-sm">
                                                                S
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Solar Grid</span>
                                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Expense</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="h6 mb-0 font-semibold text-danger dark:text-danger">-$300</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">May 22, 2024</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center gap-2">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-ms avatar-rounded bg-warning-transparent font-semibold text-sm">
                                                                D
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="block font-semibold">Data Stream</span>
                                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Income</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="h6 mb-0 font-semibold text-success  dark:text-success">+$700</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">May 19, 2024</span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-12 xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body !py-2">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <span class="block text-base mb-2">Completed Projects</span>
                                                    <h3 class="mb-2 font-semibold">28</h3>
                                                    <span class="block text-textmuted dark:text-textmuted/50">Increased by <span class="text-success ms-1">0.45%<i class="ti ti-arrow-narrow-up"></i></span></span>
                                                </div>
                                                <div id="projects-done"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-12 xl:col-span-6 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-body">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center justify-between mb-4">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3 font-semibold">Projects In Progress</h6>
                                                        <span class="h3 mb-0 font-semibold flex items-center">55.3% <span class="text-xs text-secondary op-7 ms-2">+0.59<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                                    </div>
                                                </div>
                                                <div id="projects-ongoing" class="w-full"></div>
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
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Task Activity
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div id="task-activity"></div>
                                    <div class="mt-3">
                                        <ul class="ti-list-group task-activity-list">
                                            <li class="ti-list-group-item male">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <span class="block font-semibold">On Going Tasks<span class="text-success font-medium ms-1"><i class="ti ti-arrow-narrow-up"></i>0.78%</span></span>
                                                    </div>
                                                    <div class="h6 mb-0 font-semibold">
                                                        1,823
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="ti-list-group-item female">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <span class="block font-semibold">Completed Tasks<span class="text-danger font-medium ms-1"><i class="ti ti-arrow-narrow-down"></i>1.57%</span></span>
                                                    </div>
                                                    <div class="h6 mb-0 font-semibold">
                                                        1,274
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="ti-list-group-item others">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <span class="block font-semibold">To Do Tasks<span class="text-success font-medium ms-1"><i class="ti ti-arrow-narrow-up"></i>0.32%</span></span>
                                                    </div>
                                                    <div class="h6 mb-0 font-semibold">
                                                        769
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="ti-list-group-item not-mentioned">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <span class="block font-semibold">Pending Tasks<span class="text-success font-medium ms-1"><i class="ti ti-arrow-narrow-up"></i>19.45%</span></span>
                                                    </div>
                                                    <div class="h6 mb-0 font-semibold">
                                                        1,458
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Employee Profile
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap mb-0">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Member</th>
                                                    <th scope="col">Role</th>
                                                    <th scope="col">Hours</th>
                                                    <th scope="col">Tasks</th>
                                                    <th scope="col">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="top-selling">
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <span class="block font-semibold">Richard Dom</span>
                                                                <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 text-xs">richarddom1116@demo.com</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium text-textmuted dark:text-textmuted/50">Team Leader</span>
                                                    </td>
                                                    <td>
                                                        <span class="">31h <span class="text-textmuted dark:text-textmuted/50">/ 36h</span></span>
                                                    </td>
                                                    <td>
                                                        <span class="">143</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Online</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/21.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <span class="block font-semibold">Jennifer Tab</span>
                                                                <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 text-xs">jenny258@demo.com</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium text-textmuted dark:text-textmuted/50">Project Manager</span>
                                                    </td>
                                                    <td>
                                                        <span class="">11h <span class="text-textmuted dark:text-textmuted/50">/ 20h</span></span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">186</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Online</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/3.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <span class="block font-semibold">Nikki Jey</span>
                                                                <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 text-xs">nikkiJ141@demo.com</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium text-textmuted dark:text-textmuted/50">UI Developer</span>
                                                    </td>
                                                    <td>
                                                        <span class="">20h <span class="text-textmuted dark:text-textmuted/50">/ 22h</span></span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">652</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">Offline</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/21.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <span class="block font-semibold">Arifa Zed</span>
                                                                <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 text-xs">arifaZ@demo.com</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium text-textmuted dark:text-textmuted/50">Web Developer</span>
                                                    </td>
                                                    <td>
                                                        <span class="">83h <span class="text-textmuted dark:text-textmuted/50">/83h</span></span>
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">752</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Online</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="border-bottom-0 rounded">
                                                        <div class="flex">
                                                            <span class="avatar avatar-sm avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" class="" alt="">
                                                            </span>
                                                            <div class="flex-1 ms-2">
                                                                <span class="block font-semibold">Xiong Yu</span>
                                                                <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 text-xs">xingzing444@demo.com</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0 rounded">
                                                        <span class="font-medium text-textmuted dark:text-textmuted/50">Team Member</span>
                                                    </td>
                                                    <td class="border-bottom-0 rounded">
                                                        <span class="">51h <span class="text-textmuted dark:text-textmuted/50">/62h</span></span>
                                                    </td>
                                                    <td class="border-bottom-0 rounded">
                                                        <span class="font-medium">268</span>
                                                    </td>
                                                    <td class="border-bottom-0 rounded">
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">offline</span>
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
                                <div class="box-body">
                                    <div class="flex gap-3 items-start mb-3">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-light p-1">
                                                <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h6 class="mb-0 font-semibold">Project Nebula</h6>
                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Opened Yesterday</span>
                                            <div><span>28 Tasks</span><span class="ms-2 text-primary text-xs inline-flex">11 Nov 2024 - Due Date</span></div>
                                        </div>
                                        <div class="flex items-start leading-none">
                                            <div class="stars-main me-3 text-warning"> <i class="ri-star-fill star"></i> </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a aria-label="anchor" href="javascript:void(0);" class="opacity-[.4] hover:opacity-100 ti-dropdown-toggle hs-dropdown-toggle !p-0" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="bi bi-grid text-primary"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu" data-popper-placement="bottom-start">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-pencil-li0ne me-1"></i>Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-share-forward-line me-1"></i>Share</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-file-copy-2-line me-1"></i>Clone</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-delete-bin-line me-1"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <span class="block">Members</span>
                                            <div class="avatar-list-stacked">
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="img">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="block">Due date</span>
                                            <span class="block text-danger font-semibold text-[13px]">24,Jan 2024</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center mb-1 justify-between">
                                            <span class="block">Project Progress</span>
                                            <span class="block text-xs">60%</span>
                                        </div>
                                        <div class="progress progress-xs" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 60%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex gap-3 items-start mb-3">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-light p-1">
                                                <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h6 class="mb-0 font-semibold">Web Design</h6>
                                            <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Opened Today</span>
                                            <div><span>16 Tasks</span><span class="ms-2 text-primary text-xs inline-flex">12 May 2024 - Due Date</span></div>
                                        </div>
                                        <div class="flex items-start leading-none">
                                            <div class="stars-main me-3 text-textmuted dark:text-textmuted/50"> <i class="ri-star-fill star"></i> </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a aria-label="anchor" href="javascript:void(0);" class="opacity-[.4] hover:opacity-100 ti-dropdown-toggle hs-dropdown-toggle !p-0" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="bi bi-grid text-primary"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu" data-popper-placement="bottom-start">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-pencil-line me-1"></i>Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-share-forward-line me-1"></i>Share</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-file-copy-2-line me-1"></i>Clone</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><i class="ri-delete-bin-line me-1"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <span class="block">Members</span>
                                            <div class="avatar-list-stacked">
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                                </span>
                                                <span class="avatar avatar-sm">
                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="img">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="block">Due date</span>
                                            <span class="block text-danger font-semibold text-[13px]">28,May 2024</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center mb-1 justify-between">
                                            <span class="block">Project Progress</span>
                                            <span class="block text-xs">39%</span>
                                        </div>
                                        <div class="progress progress-xs" role="progressbar" aria-valuenow="39" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width:39%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                    Project Status
                                    </div>
                                    <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light !m-0">View All</a>
                                </div>
                                <div class="box-body p-0 overflow-auto">
                                    <table class="table mb-0 text-nowrap Project-status ">
                                        <tbody>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/4.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">Wordpress Template</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">25%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-info-transparent">Progress</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">Blog Page</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">60%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-warning-transparent">Pending</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">E commerce Blog</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">75%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-info-transparent">Progress</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">E-mail Templates</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">100%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-success-transparent">Finished</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">Business Website</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">100%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-success-transparent">Finished</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td>
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">Admin Templates</p>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <span class="font-medium text-sm">90%</span>
                                                </td>
                                                <td class="">
                                                    <span class="badge bg-info-transparent">Progress</span>
                                                </td>
                                            </tr>
                                            <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                <td class="border-bottom-0 rounded">
                                                    <div class="flex gap-2 items-center">
                                                        <span class="avatar avatar-sm p-1 bg-light border avatar-rounded mb-0 border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                                        </span>
                                                        <p class="mb-0">Beauty Templates</p>
                                                    </div>
                                                </td>
                                                <td class="border-bottom-0 rounded">
                                                    <span class="font-medium text-sm">50%</span>
                                                </td>
                                                <td class="border-bottom-0 rounded">
                                                    <span class="badge bg-warning-transparent">Pending</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Projects Summary
                                    </div>
                                    <div class="flex flex-wrap">
                                        <div class="me-3 sm:my-0 my-1">
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown sm:my-0 my-1">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle !m-0" data-bs-toggle="dropdown" aria-expanded="false">
                                                Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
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
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">S.No</th>
                                                    <th scope="col">Poject Title</th>
                                                    <th scope="col">Assigned Team</th>
                                                    <th scope="col">Tasks</th>
                                                    <th scope="col">Progress</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Due Date</th>
                                                    <th scope="col">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        1
                                                    </td>
                                                    <td>
                                                        <span class="font-medium"> Home Page</span>
                                                    </td>
                                                    <td>
                                                        <div class="avatar-list-stacked">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img">
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>110 <span class="text-textmuted dark:text-textmuted/50">/180</span></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="progress progress-sm w-full" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar  bg-primary" style="width: 25%"></div>
                                                            </div>
                                                            <div class="ms-2">25%</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">In Progress</span>
                                                    </td>
                                                    <td>
                                                        14-04-2023
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list mb-0">
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-primary !mb-0">
                                                                    <i class="ti ti-eye"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-success !mb-0">
                                                                    <i class="ti ti-pencil"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-danger !mb-0">
                                                                    <i class="ti ti-trash"></i>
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
                                                    <td>
                                                        2
                                                    </td>
                                                    <td>
                                                        <span class="font-medium"> Landing Design </span>
                                                    </td>
                                                    <td>
                                                        <div class="avatar-list-stacked">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>95  <span class="op-8">/100</span></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="progress progress-sm w-full" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar  bg-primary" style="width: 95%"></div>
                                                            </div>
                                                            <div class="ms-2">95%</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">In Progress</span>
                                                    </td>
                                                    <td>
                                                        20-04-2023
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list mb-0">
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-primary !mb-0">
                                                                    <i class="ti ti-eye"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-success !mb-0">
                                                                    <i class="ti ti-pencil"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-danger !mb-0">
                                                                    <i class="ti ti-trash"></i>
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
                                                    <td>
                                                        3
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">  New Template Design</span>
                                                    </td>
                                                    <td>
                                                        <div class="avatar-list-stacked">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="img">
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td> 0  <span class="text-textmuted dark:text-textmuted/50">/100</span></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="progress progress-animate progress-sm w-full" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar bg-primary" style="width: 0%"></div>
                                                            </div>
                                                            <div class="ms-2">0%</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>
                                                        29-05-2023
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list mb-0">
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-primary !mb-0">
                                                                    <i class="ti ti-eye"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-success !mb-0">
                                                                    <i class="ti ti-pencil"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-danger !mb-0">
                                                                    <i class="ti ti-trash"></i>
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
                                                    <td>
                                                        4
                                                    </td>
                                                    <td>
                                                        <span class="font-medium"> HR Management Design </span>
                                                    </td>
                                                    <td>
                                                        <div class="avatar-list-stacked">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="img">
                                                            </span>
                                                            <a class="avatar avatar-xs bg-light text-dark  border-2 avatar-rounded" href="javascript:void(0);">
                                                                +2
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>26 <span class="text-textmuted dark:text-textmuted/50">/71</span></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="progress progress-animate progress-sm w-full" role="progressbar" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar bg-primary" style="width: 35%"></div>
                                                            </div>
                                                            <div class="ms-2">35%</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">In Progress</span>
                                                    </td>
                                                    <td>
                                                        18-04-2023
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list mb-0">
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-primary !mb-0">
                                                                    <i class="ti ti-eye"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-success !mb-0">
                                                                    <i class="ti ti-pencil"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-danger !mb-0">
                                                                    <i class="ti ti-trash"></i>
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
                                                    <td>
                                                        5
                                                    </td>
                                                    <td>
                                                        <span class="font-medium">   Designing New Template</span>
                                                    </td>
                                                    <td>
                                                        <div class="avatar-list-stacked">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                            </span>
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="img">
                                                            </span>
                                                            <a class="avatar avatar-xs bg-light text-dark  border-2 avatar-rounded" href="javascript:void(0);">
                                                                +2
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>120 <span class="text-textmuted dark:text-textmuted/50">/120</span></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="progress progress-animate progress-sm w-full" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                                                            </div>
                                                            <div class="ms-2">100%</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Completed</span>
                                                    </td>
                                                    <td>
                                                        11-04-2023
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list mb-0">
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-primary !mb-0">
                                                                    <i class="ti ti-eye"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-success !mb-0">
                                                                    <i class="ti ti-pencil"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip !m-0">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon !rounded-full ti-btn-sm ti-btn-soft-danger !mb-0">
                                                                    <i class="ti ti-trash"></i>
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
                                                        <a class="page-link px-3 !py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">
                                                            Prev
                                                        </a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link active px-3 !py-[0.375rem] !border-0 "
                                                            href="javascript:void(0);">1</a></li>
                                                    <li class="page-item"><a class="page-link px-3 !py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">2</a></li>
                                                    <li class="page-item">
                                                        <a class="page-link px-3 !py-[0.375rem] !text-primary !border-0"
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
                    <!-- End:: row-3 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Crypto Dashboard -->
        @vite('resources/assets/js/projects-dashboard.js')

@endsection
