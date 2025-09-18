
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Projects List</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Projects</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Projects List</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light me-2">
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade
                            </button>
                            <button  type="button" class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light">
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report
                            </button>
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start::row-1 -->
                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                        <div class="col">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-start flex-wrap gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-primary shipping-icon mx-2">
                                                <i class="ri-briefcase-line text-xl"></i></span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Total Projects</span>
                                            <h3 class="!font-semibold mb-2 leading-none">12,432 </h3>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-start flex-wrap gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-secondary shipping-icon-1 mx-2">
                                                <i class="ri-briefcase-line text-xl"></i></span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">New Projects</span>
                                            <h3 class="!font-semibold mb-2 leading-none">12,432 </h3>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-start flex-nowrap gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-success shipping-icon-2 mx-2">
                                                <i class="ri-briefcase-line text-xl"></i></span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Completed Projects</span>
                                            <h3 class="!font-semibold mb-2 leading-none">12,432 </h3>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-start flex-wrap gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-info shipping-icon-4 mx-2">
                                                <i class="ri-briefcase-line text-xl"></i></span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">On going Projects</span>
                                            <h3 class="!font-semibold mb-2 leading-none">12,432 </h3>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-start flex-nowrap gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-warning shipping-icon-3 mx-2">
                                                <i class="ri-briefcase-line text-xl"></i></span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">In Review Projects</span>
                                            <h3 class="!font-semibold mb-2 leading-none">12,432 </h3>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="xl:col-span-12 col-span-12">
                                <div class="box">
                                    <div class="box-body p-3 flex items-center gap-3 flex-wrap justify-between">
                                        <nav class="-mb-0.5 flex space-x-6 rtl:space-x-reverse px-3 flex-wrap" role="tablist">
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary active" href="javascript:void(0);" id="underline-item-1" data-hs-tab="#Todotab" aria-controls="underline-1">
                                                Todo <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 ms-1">546</span>
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-2" data-hs-tab="#Inprogresstab" aria-controls="underline-2">
                                                In Progress
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-3" data-hs-tab="#Completedtab" aria-controls="underline-3">
                                                Completed
                                            </a>
                                        </nav>
                                        <div class="custom-form-group mb-0 sm:w-2/4 w-full"> <input type="text"
                                                class="form-control form-control-md !py-3"
                                                placeholder="Search Product.." aria-label="Search Here.."> <button
                                                class="ti-btn ti-btn-primary ti-btn-sm border-0 custom-form-btn  px-4"
                                                type="button">Search</button> </div>
                                        <div class="sm:text-end text-start">
                                            <div class="flex flex-wrap gap-2">
                                                <div class="ti-dropdown hs-dropdown">
                                                    <button type="button" class="ti-btn ti-btn-outline-light border !m-0 ti-dropdown-toggle hs-dropdown-toggle"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-sort-descending-2 me-1"></i> Filter<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Date
                                                                Published</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Most
                                                                Relevant</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Price Low to
                                                                High</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Price High to
                                                                Low</a></li>
                                                    </ul>
                                                </div>
                                                <a href="{{url('projects-create')}}" class="ti-btn ti-btn-primary text-nowrap !m-0">
                                                    <i class="ri-add-line me-1 font-medium align-middle"></i>Add New Project
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div id="Todotab" role="tabpanel" >
                                        <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-primary-transparent rounded-full">Web
                                                                Design</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">E-commerce Platform Design</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A fully functional online store
                                                            allowing users to browse products.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-primary-transparent"><i
                                                                    class="ri-html5-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">HTML Deisgn</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">18/22</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>07, Dec 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-success-transparent rounded-full">Ui Testing</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Fitness Tracker App</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">An app designed to track physical activities, monitor progress, and set fitness goals. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-secondary-transparent"><i class="ri-window-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">User Interface Testing</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">6/12</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>12, Aug 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full ">Data Seience</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Customer Segmentation Analysis</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A data analysis project that segments customers based on purchasing behavior.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-success-transparent"><i class="ri-database-2-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Marketing Analytics</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">09/32</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>24, Nov 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-warning-transparent rounded-full">Development</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Inventory Management System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A software application for managing inventory levels, tracking stock. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-info-transparent"><i class="ri-survey-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Enterprise Resource Planning</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">16/18</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                            </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>15, Sept 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-info-transparent rounded-full">Sales</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Sales Forecasting Model</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A predictive model to forecast future sales based on historical data.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-warning-transparent"><i class="ri-bubble-chart-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Predictive Analytics</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">12/45</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>11, Nov 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full">UI/UX Design</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Redesign of Checkout Process</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A project focused on improving the user experience of an online checkout process. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-danger-transparent"><i class="ri-aed-electrodes-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">UX Design</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">15/16</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                        <span class="avatar avatar-sm avatar-rounded"> <img
                                                                            src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>21, Jan 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-primary-transparent rounded-full">Cloud Computing</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Cloud-Based File Storage System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A system that provides secure cloud storage for files, with features such as file sharing.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-info-transparent"><i class="ri-cloud-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Cloud Storage</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">05/10</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>12, Feb 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-pink-transparent rounded-full">Game Development</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">2D Platformer Game</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A side-scrolling platform game where players navigate levels.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-teal-transparent"><i class="ri-discord-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Game Development</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">17/43</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>17, Aug 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-success-transparent rounded-full">Machine Learning</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Recommendation System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A machine learning model that classifies images into different categories.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-success-transparent"><i class="ri-mac-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Computer Vision</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">23/32</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/9.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>15, Oct 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full">Blockchain</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Cryptocurrency Wallet</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A secure wallet application for storing and managing cryptocurrencies. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-primary-transparent"><i class="ri-equalizer-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Blockchain/Fintech</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">18/22</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>13, Jul 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="Inprogresstab" class="hidden" role="tabpanel">
                                        <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full">UI/UX Design</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Redesign of Checkout Process</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A project focused on improving the user experience of an online checkout process. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-danger-transparent"><i class="ri-aed-electrodes-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">UX Design</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">15/16</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                        <span class="avatar avatar-sm avatar-rounded"> <img
                                                                            src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>21, Jan 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-primary-transparent rounded-full">Cloud Computing</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Cloud-Based File Storage System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A system that provides secure cloud storage for files, with features such as file sharing.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-info-transparent"><i class="ri-cloud-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Cloud Storage</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">05/10</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>12, Feb 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-pink-transparent rounded-full">Game Development</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">2D Platformer Game</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A side-scrolling platform game where players navigate levels.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-teal-transparent"><i class="ri-discord-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Game Development</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">17/43</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>17, Aug 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-success-transparent rounded-full">Machine Learning</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Recommendation System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A machine learning model that classifies images into different categories.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-success-transparent"><i class="ri-mac-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Computer Vision</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">23/32</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/9.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>15, Oct 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full">Blockchain</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Cryptocurrency Wallet</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A secure wallet application for storing and managing cryptocurrencies. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-primary-transparent"><i class="ri-equalizer-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Blockchain/Fintech</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">18/22</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>13, Jul 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="Completedtab" class="hidden" role="tabpanel">
                                        <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-info-transparent rounded-full">Sales</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Sales Forecasting Model</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A predictive model to forecast future sales based on historical data.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-warning-transparent"><i class="ri-bubble-chart-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Predictive Analytics</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">12/45</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>11, Nov 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-secondary-transparent rounded-full">UI/UX Design</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Redesign of Checkout Process</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A project focused on improving the user experience of an online checkout process. </span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-danger-transparent"><i class="ri-aed-electrodes-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">UX Design</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">15/16</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                                    <span class="avatar avatar-sm avatar-rounded"> <img
                                                                        src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"> </span>
                                                                        <span class="avatar avatar-sm avatar-rounded"> <img
                                                                            src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>21, Jan 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-primary-transparent rounded-full">Cloud Computing</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">Cloud-Based File Storage System</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">A system that provides secure cloud storage for files, with features such as file sharing.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-info-transparent"><i class="ri-cloud-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Cloud Storage</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">05/10</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>12, Feb 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="badge bg-pink-transparent rounded-full">Game Development</span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light ti-dropdown-toggle hs-dropdown-toggle" aria-label="anchor"
                                                                    href="javascript:void(0);" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Week</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Day</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Year</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-2 font-semibold">2D Platformer Game</h6>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]"> A side-scrolling platform game where players navigate levels.</span>
                                                        <div
                                                            class="p-2 bg-light border flex items-center gap-3 mt-2 rounded-sm flex-wrap border-defaultborder dark:border-defaultborder/10">
                                                            <span class="avatar avatar-md bg-teal-transparent"><i class="ri-discord-fill text-xl"></i></span>
                                                            <div>
                                                                <p class="mb-0">Game Development</p>
                                                                <span class="text-textmuted dark:text-textmuted/50 block text-xs"><strong
                                                                        class="text-black/75 dark:text-white/75">17/43</strong> tasks
                                                                    completed</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer flex justify-between items-center flex-wrap gap-2">
                                                        <div class="avatar-list-stacked"> <span
                                                                class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"> </span>
                                                            <span class="avatar avatar-sm avatar-rounded"> <img
                                                                    src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img"> </span>
                                                            <a class="avatar avatar-sm bg-primary avatar-rounded text-fixed-white"
                                                                href="javascript:void(0);"> +2 </a> </div>
                                                        <span class="text-[13px] text-textmuted dark:text-textmuted/50"><i class="ri-calendar-line me-1"></i>17, Aug 2024</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <nav aria-label="..." >
                        <ul class="ti-pagination float-end mb-3">
                            <li class="page-item disabled">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]">Previous</a>
                            </li>
                            <li class="page-item"><a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]"
                                    href="javascript:void(0);">1</a></li>
                            <li class="page-item " aria-current="page">
                                <a class="page-link !bg-white dark:!bg-bodybg active px-3 py-[0.375rem]"
                                    href="javascript:void(0);">2</a>
                            </li>
                            <li class="page-item " aria-current="page">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]"
                                    href="javascript:void(0);">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                            </li>
                        </ul>
                    </nav>

@endsection

@section('scripts')
	


@endsection
