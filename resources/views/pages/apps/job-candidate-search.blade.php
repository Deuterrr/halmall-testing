
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/nouislider/nouislider.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Search Candidate</h1>
                            <nav  aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Search Candidate</li>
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

                    <!-- Start::row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-4 col-span-12">
                            <div class="box products-navigation-card">
                                <div class="box-body p-0">
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-2">Categories</h6>
                                        <div class="input-group mt-2">
                                            <input type="text" class="form-control" placeholder="Search">
                                        </div>
                                        <div class="px-2 py-4 pb-0">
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
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-3">Availability</h6>
                                        <select class="form-control" data-trigger name="choices-single-default" id="choices-single-default">
                                            <option value="">Select Availability</option>
                                            <option value="Choice 1">Immediate</option>
                                            <option value="Choice 2">30 Days</option>
                                            <option value="Choice 3">3 months</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-3">Bond Agreement</h6>
                                        <select class="form-control" data-trigger name="choices-single-default1" id="choices-single-default1">
                                            <option value="">Select Bond</option>
                                            <option value="Choice 1">0.5 Year</option>
                                            <option value="Choice 2">1 year</option>
                                            <option value="Choice 3">2 year</option>
                                            <option value="Choice 4">3 year</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-0">Salary Range</h6>
                                        <div class="px-2 py-4 pb-0">
                                            <div id="nonlinear"></div>
                                            <div class="flex flex-wrap mt-4">
                                                <div class="fw-semibold mb-1 px-4 py-1 border rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span id="lower-value"></span>
                                                </div>
                                                <span class="fw-semibold mb-1 px-2 py-1">-</span>
                                                <div class="fw-semibold mb-1 px-4 py-1 border rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span id="upper-value"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-3">Languages</h6>
                                        <select class="form-control" data-trigger name="choices-single-default2"
                                            id="choices-single-default2">
                                            <option value="">Select Language</option>
                                            <option value="Choice 1">English</option>
                                            <option value="Choice 2">Hindi</option>
                                            <option value="Choice 3">Telugu</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-3">Job Type</h6>
                                        <select class="form-control" data-trigger name="choices-single-default3" id="choices-single-default3">
                                            <option value="">Select Type</option>
                                            <option value="Choice 1">Full Time</option>
                                            <option value="Choice 2">Part Time</option>
                                            <option value="Choice 3">Internship</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="fw-semibold mb-3">Qualification</h6>
                                        <select class="form-control" data-trigger name="choices-single-default4"
                                            id="choices-single-default4">
                                            <option value="">Select Qualification</option>
                                            <option value="Choice 1">All Education Levels</option>
                                            <option value="Choice 2">10th Pass and Above</option>
                                            <option value="Choice 3">12th Pass and Above</option>
                                            <option value="Choice 4">Diploma and Graduate</option>
                                        </select>
                                    </div>
                                    <div class="p-6">
                                        <h6 class="fw-semibold mb-3">Skills</h6>
                                        <select class="form-control" data-trigger name="choices-single-default5" id="choices-single-default5">
                                            <option value="">Select Skill</option>
                                            <option value="choices">HTML5</option>
                                            <option value="Choice 1">Javascript</option>
                                            <option value="Choice 2">PHP</option>
                                            <option value="Choice 2">React JS</option>
                                        </select>
                                    </div>
                                    <div class="px-6 py-4 border-t border-defaultborder dark:border-defaultborder/10 text-center">
                                        <button type="button" class="ti-btn ti-btn-soft-primary me-2">Clear All</button>
                                        <button type="button" class="ti-btn ti-btn-primary">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 xl:col-span-8 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6 items-center">
                                <div class="lg:col-span-12 col-span-12">
                                    <div class="box border-0 shadow-none">
                                        <div class="box-body md:p-0">
                                            <div class="input-group companies-search-input">
                                                <input type="text" class="form-control form-control-lg w-25" aria-label="Text input with segmented dropdown button" placeholder="Enter your keyword here">
                                                <select class="form-select form-select-lg rounded-0" data-trigger>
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
                                                <select class="form-select form-select-lg rounded-0" data-trigger>
                                                    <option value="Choice 1">Fresher's</option>
                                                    <option value="Choice 2">1 Year Exp</option>
                                                    <option value="Choice 3">2 Year Exp</option>
                                                    <option value="Choice 4">3 Year Exp</option>
                                                    <option value="Choice 5">4 Year Exp</option>
                                                    <option value="Choice 6">5 Years Exp</option>
                                                </select>
                                                <button aria-label="button" type="button" class="ti-btn ti-btn-lg ti-btn-primary">
                                                    <i class="ri-search-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex flex-wrap gap-2 items-center">
                                                <h5 class="fw-medium mb-0 flex-grow">1287
                                                    <span class="fw-normal fs-18">Candidates match your job search</span>
                                                </h5>
                                                <div class="ti-dropdown hs-dropdown">
                                                    <button class="ti-btn ti-btn-outline-light border border-defaultborder dark:border-defaultborder/10 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Sort By<i class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu dropdown-menu-end hidden">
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
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);"
                                                            class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}"> EmilyBrown</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">UI Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Kondapur,Hyderabad
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle"> $2,300
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,678
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Hindi, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">HTML</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">CSS</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Javascript</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-primary-transparent">1 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">1year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-secondary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp : 2 Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}"> DavidMiller</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">Web Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Gachibowli, Hyderabad
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly) :</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,600
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$4,700
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React Native</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-primary-transparent">2 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2 year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-secondary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp : 4 Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/21.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">DanielKim</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">Python Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Gachibowli,Chennai
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly) :</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$4,300
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$5,000
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Hindi</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Python</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Java</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp : 5 Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">EmmaClark</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">Java Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Gachibowli,Banglore
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,678
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Hindi, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Java</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Core Java</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-info-transparent">2 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2 year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Fresher
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                    <div class="btn-list float-end">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                                <i class="ri-download-line text-[0.875rem]"></i>
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                    Download Resume
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                                <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                    Add to Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">LiamWalker</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">Angular Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Gachibowli, Nellore
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,600
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$4,700
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Angular</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Advanced Java</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-info-transparent">2 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2 year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp: 5Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex  items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/21.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">EthanMartin</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">AWS Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Kukatpally, Hyderabad
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$8,900
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Hindi, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">AWS Lambda</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Athena</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Linux</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Fresher
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">ChrisTaylor</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">UI Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Kondapur,Hyderabad
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$2,300
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,678
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Hindi, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">HTML</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">CSS</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Javascript</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-info-transparent">1 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">1 year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp : 2 Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                            <i class="ri-download-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Download Resume
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-heart-3-line text-[0.875rem]"></i>
                                                            <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex items-center flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-lg avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-medium mb-0 flex items-center">
                                                            <a href="{{url('job-candidate-details')}}">SarahDavis</a>
                                                        </h5>
                                                        <div class="flex gap-2 flex-wrap">
                                                            <a href="javascript:void(0);">Web Developer</a>
                                                            <p class="mb-0 text-[0.75rem] text-textmuted dark:text-textmuted/50">
                                                                <i class="bi bi-geo-alt text-[0.6875rem]"></i> Gachibowli, Hyderabad
                                                            </p>
                                                        </div>
                                                        <div class="flex items-center text-[0.75rem] text-textmuted  dark:text-textmuted/50flex-wrap">
                                                            <p class="text-[0.75rem] mb-0">Ratings : </p>
                                                            <div class="min-w-fit-content ms-2">
                                                                <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                <span class="text-warning"><i class="bi bi-star"></i></span>
                                                            </div>
                                                            <a href="javascript:void(0);" class="mb-0 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50"><span>(35)</span><span>Ratings</span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center flex-wrap gap-3 mb-4">
                                                    <p class="mb-0 flex-grow">
                                                        <span class="text-textmuted dark:text-textmuted/50">Package (Yearly):</span>
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$3,600
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Current
                                                                </span>
                                                            </span>
                                                        </span> -
                                                        <span class="hs-tooltip ti-main-tooltip">
                                                            <span class="fw-medium hs-tooltip-toggle">$4,700
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                    Expected
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                        <span class="fw-medium"> English, Telugu</span>
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3 flex-wrap">
                                                    <h6 class="mb-0 fw-medium">Skills :</h6>
                                                    <div class="popular-tags flex-grow">
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React</a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React Native </a>
                                                        <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                    </div>
                                                    <div class="flex gap-1 flex-wrap">
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-info-transparent">2 year bond accepted
                                                                <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2 year bond accepted
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-primary-transparent">
                                                            <i class="bi bi-briefcase me-1"></i>Exp : 4 Years
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <nav aria-label="..." class="me-4 mb-6 flex justify-end">
                                <ul class="ti-pagination">
                                    <li class="page-item disabled">
                                        <a class="page-link bg-white dark:!bg-bodybg px-3 py-[0.375rem] !border-e-0">Previous</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link bg-white dark:!bg-bodybg active px-3 py-[0.375rem] !border-e-0" href="javascript:void(0);">1</a>
                                    </li>
                                    <li class="page-item " aria-current="page">
                                        <a class="page-link bg-white dark:!bg-bodybg px-3 py-[0.375rem] !border-e-0" href="javascript:void(0);">2</a>
                                    </li>
                                    <li class="page-item " aria-current="page">
                                        <a class="page-link bg-white dark:!bg-bodybg px-3 py-[0.375rem] !border-e-0" href="javascript:void(0);">3</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link bg-white dark:!bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- noUiSlider JS -->
        <script src="{{asset('build/assets/libs/nouislider/nouislider.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/wnumb/wNumb.min.js')}}"></script>

        <!-- Search Candidate JS -->
        @vite('resources/assets/js/job-search-candidate.js')

@endsection
