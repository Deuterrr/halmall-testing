
@extends('layouts.master')

@section('styles')

        <!-- noioslider CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/nouislider/nouislider.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Search Company</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Search Company</li>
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

                    <!-- Start:: row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-5 col-span-12">
                            <div class="box products-navigation-card">
                                <div class="box-body p-0">
                                    <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-2">Industry Type</h6>
                                        <div class="mt-4">
                                            <input type="text" class="ti-form-control" placeholder="Search"
                                                aria-label="Search">
                                        </div>
                                        <div class="px-2 py-3 pb-0">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-1">
                                                <label class="form-check-label" for="c-1">
                                                    Research &amp; Developement
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-2">
                                                <label class="form-check-label" for="c-2">
                                                    Accounting
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-3">
                                                <label class="form-check-label" for="c-3">
                                                    Accounting
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-4">
                                                <label class="form-check-label" for="c-4">
                                                    Administrative Support
                                                </label>
                                            </div>
                                            <a href="javascript:void(0);" class="underline text-primary">View All</a>
                                        </div>
                                    </div>
                                    <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Location</h6>
                                        <select class="form-control" data-trigger name="choices-single-default10"
                                            id="choices-single-default10">
                                            <option value="">Select Location</option>
                                            <option value="Choice 1">Hyderabad</option>
                                            <option value="Choice 2">Banglore</option>
                                            <option value="Choice 3">Chennai</option>
                                        </select>
                                    </div>
                                    <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-0">Company Size Range</h6>
                                        <div class="px-2 py-3 pb-0">
                                            <div id="nonlinear"></div>
                                            <div class="flex flex-wrap mt-4">
                                                <div class="font-semibold mb-1 px-4 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10"><span id="lower-value"></span></div>
                                            <span class="font-semibold mb-1 px-2 py-1">-</span>
                                                <div class="font-semibold mb-1 px-4 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10"><span id="upper-value"></span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Type of Employement</h6>
                                        <select class="form-control" data-trigger name="choices-single-default1"
                                            id="choices-single-default1">
                                            <option value="">Select Type</option>
                                            <option value="Choice 1">Full Time</option>
                                            <option value="Choice 2">Part Time</option>
                                            <option value="Choice 3">Internship</option>
                                        </select>
                                    </div>
                                    <div class="p-4">
                                        <h6 class="font-semibold mb-3">Recruiter Type</h6>
                                        <select class="form-control" data-trigger name="choices-single-default2"
                                            id="choices-single-default2">
                                            <option value="">Select Type</option>
                                            <option value="Choice 1">Direct Company</option>
                                            <option value="Choice 2">Agency</option>
                                        </select>
                                    </div>
                                    <div class="px-4 py-3 border-t border-defaultborder dark:border-defaultborder/10 text-center">
                                        <button type="button" class="ti-btn ti-btn-soft-primary me-4">Clear All</button>
                                        <button type="button" class="ti-btn ti-btn-primary">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 xl:col-span-7 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6 items-center mb-4">
                                <div class="lg:col-span-12 col-span-12">
                                    <div class="input-group companies-search-input">
                                        <input type="text" class="form-control form-control-lg w-25" aria-label="Text input with segmented dropdown button" placeholder="Enter your keyword here">
                                        <select class="form-select form-select-lg rounded-0" name="choices-single-default" id="choices-single-default" data-trigger>
                                            <option value="">All Categories</option>
                                            <option value="Choice 1">Software Dveloper</option>
                                            <option value="Choice 2">Web Developer</option>
                                            <option value="Choice 3">Software Architect</option>
                                            <option value="Choice 4">IT Hardware</option>
                                            <option value="Choice 5">Network Engineer</option>
                                            <option value="Choice 6">Angular Developer</option>
                                            <option value="Choice 7">React Developer</option>
                                        </select>
                                        <input type="text" class="form-control form-control-lg w-25" aria-label="Text input with segmented dropdown button" placeholder="Search by location">
                                        <button aria-label="button" type="button" class="ti-btn ti-btn-primary"><i class="ri-search-line"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <h5 class="font-medium mb-0 grow">1287 <span class="font-normal text-lg">Companies match for your search</span> </h5>
                                                <div class="ti-dropdown hs-dropdown">
                                                    <button class="ti-btn ti-btn-outline-light border ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Sort By <i class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Premium</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Newest</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Most Relevant</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Fresher</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Experienced</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Bond Agreement</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Flexible Shift</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Day Shift</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-line text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);">Costco Wholesale Corporation
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span>
                                                        </a>
                                                    </h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Kondapur, Hyderabad, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2019</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">Costcowholesalecorporation.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 345
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 50</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave btn-sm ti-btn-primary">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-fill text-primary text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);">Bayerische Motoren Werke AG
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span>
                                                    </a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Hyderabad, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2015</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">bayerische.solutions.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 146
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 40</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-fill text-primary text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);"> Verizon Communications Inc.
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Chennai, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2013</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">verizon.communications.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 56
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 35</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-line text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);"> The Walt Disney Pvt Ltd
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Banglore, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2002</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">waltdisney.pvt.ltd</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 120
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 10</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-line text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);"> Northrop Grumman Corporation
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Banglore, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2017</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">northropgrumman.orporation.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 120
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 10</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-fill text-primary text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);"> Starbucks Corporation
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Kukatpally, Hyderabad, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2000</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">starbuckscorporation.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 120
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 10</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-line text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/10.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);">Robinhood Markets, Inc
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Kondapur, Hyderabad, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2019</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">robinhood.markets.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 345
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 50</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave ti-btn-primary ti-btn-sm">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="ti-btn-list float-end">
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded bg-light text-dark avatar-sm dark:text-defaulttextcolor/80">
                                                        <i
                                                            class="ri-heart-3-line text-sm"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Add to wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="avatar avatar-xl bg-light avatar-rounded">
                                                    <span class="avatar avatar-lg bg-white avatar-rounded dark:bg-bodybg">
                                                        <img src="{{asset('build/assets/images/company-logos/9.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-2">
                                                    <h5 class="font-medium mb-0 flex items-center"><a href="javascript:void(0);">International Data Group, Inc.
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="text-secondary text-[13px]">
                                                                <i class="bi bi-check-circle-fill text-success text-base"></i>
                                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip"> Verified company </span> </span>
                                                            </span></a></h5>
                                                    <div class="flex gap-2">
                                                        <a href="javascript:void(0);"><i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Hyderabad, </a>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50">Establishment year - 2015</p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="text-primary underline">international.group.com</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <div class="grow">
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <a href="javascript:void(0);" class="badge badge-md bg-primary-transparent">
                                                            <i class="bi bi-people me-1"></i>No. of Emp : 146
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" >
                                                                No of employees </span>
                                                        </a>
                                                    </div>
                                                    <a href="javascript:void(0);" class="badge badge-md bg-secondary-transparent"><i class="bi bi-briefcase me-1"></i>Vacancies : 40</a>
                                                </div>
                                                <a href="javascript:void(0);" class="ti-btn btn-wave btn-sm ti-btn-primary">
                                                    View Profile <i class="ri-arrow-right-line align-middle"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <nav aria-label="..." >
                                <ul class="ti-pagination float-end mb-3">
                                    <li class="page-item disabled">
                                        <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                    </li>
                                    <li class="page-item"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                            href="javascript:void(0);">1</a></li>
                                    <li class="page-item " aria-current="page">
                                        <a class="page-link bg-white dark:bg-bodybg active px-3 py-[0.375rem]"
                                            href="javascript:void(0);">2</a>
                                    </li>
                                    <li class="page-item " aria-current="page">
                                        <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                            href="javascript:void(0);">3</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

@endsection

@section('scripts')
	
        <!-- noUiSlider JS -->
        <script src="{{asset('build/assets/libs/nouislider/nouislider.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/wnumb/wNumb.min.js')}}"></script>

        @vite('resources/assets/js/jobcompanysearch.js')

@endsection
