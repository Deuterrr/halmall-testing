
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/nouislider/nouislider.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Search Jobs</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Search Jobs</li>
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
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12 gap-x-6 items-center">
                                        <div class="sm:col-span-8 col-span-12">
                                            <div class="flex">
                                                <h5 class="font-medium mb-0"><span class="font-normal">Showing</span> 3456 Jobs
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="sm:col-span-4 col-span-12 sm:text-end mt-3 sm:mt-0">
                                            <div class="ti-dropdown hs-dropdown">
                                                <button class="ti-btn ti-btn-outline-light border ti-dropdown-toggle hs-dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    Sort By <i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Featured</a>
                                                    </li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Newest</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Most
                                                            Relevant</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Best Rated</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-4 col-span-12">
                            <div class="box products-navigation-card">
                                <div class="box-body p-0">
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-2">Categories</h6>
                                        <div class="mt-2">
                                            <input type="text" class="form-control" placeholder="Search"
                                                aria-label="Search">
                                        </div>
                                        <div class="px-2 py-3 pb-0">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-1">
                                                <label class="form-check-label" for="c-1">
                                                    Research & Developement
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
                                                Business Process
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
                                        <h6 class="font-semibold mb-3">Qualification</h6>
                                        <select class="form-control" data-trigger name="choices-single-default"
                                            id="choices-single-default">
                                            <option value="">Select Qualification</option>
                                            <option value="Choice 1">All Education Levels</option>
                                            <option value="Choice 2">10th Pass and Above</option>
                                            <option value="Choice 3">12th Pass and Above</option>
                                            <option value="Choice 4">Diploma and Graduate</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Experience</h6>
                                        <select class="form-control" data-trigger name="choices-single-default1"
                                            id="choices-single-default1">
                                            <option value="">Select Experince</option>
                                            <option value="Choice 1">Fresher</option>
                                            <option value="Choice 2">Less than 1 year</option>
                                            <option value="Choice 3">Less than 2 year</option>
                                            <option value="Choice 4">Less than 3 year</option>
                                        </select>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-0">Company Size Range</h6>
                                        <div class="px-2 py-3 pb-0">
                                            <div id="nonlinear"></div>
                                            <div class="flex flex-wrap mt-4">
                                                <div class="font-semibold px-3 mb-1 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10"><span id="lower-value"></span></div>
                                            <span class="font-semibold px-2 mb-1 py-1">-</span>
                                                <div class="font-semibold px-3 mb-1 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10"><span id="upper-value"></span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Job Type</h6>
                                        <select class="form-control" data-trigger name="choices-single-default3"
                                            id="choices-single-default3">
                                            <option value="">Select Type</option>
                                            <option value="Choice 1">Full Time</option>
                                            <option value="Choice 2">Part Time</option>
                                            <option value="Choice 3">Internship</option>
                                        </select>
                                    </div>
                                    <div class="p-6">
                                        <h6 class="font-semibold mb-3">Skills</h6>
                                        <select class="form-control" data-trigger name="choices-single-default4"
                                            id="choices-single-default4">
                                            <option value="">Select Skill</option>
                                            <option value="choices">HTML5</option>
                                            <option value="Choice 1">Javascript</option>
                                            <option value="Choice 2">PHP</option>
                                            <option value="Choice 2">React JS</option>
                                        </select>
                                    </div>
                                    <div class="px-6 py-4 border-t  border-defaultborder dark:border-defaultborder/10 text-center">
                                        <button class="ti-btn ti-btn-soft-primary me-2 mb-1">Clear All</button>
                                        <button class="ti-btn ti-btn-primary mb-1">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 xl:col-span-8 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light border border-b-0 p-4 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-line text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span
                                                        class="avatar avatar-lg bg-primary-transparent">
                                                        <i class="ri-html5-fill text-3xl text-primary"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> HTML Developer - Fresher</a></h5>
                                                        <a href="javascript:void(0);">Spotech Technical Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                                <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$25,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-fill text-primary text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span
                                                    class="avatar avatar-lg bg-secondary-transparent">
                                                    <i class="ri-reactjs-line text-3xl text-secondary"></i>
                                                </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> React Lead Developer</a></h5>
                                                        <a href="javascript:void(0);">Infratech PVT LTD</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$17,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-line text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span
                                                    class="avatar avatar-lg bg-success-transparent">
                                                    <i class="ri-vuejs-line text-3xl text-success"></i>
                                                </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> Vuejs Frontend Developer</a></h5>
                                                        <a href="javascript:void(0);">G Technical Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$16,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-line text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span
                                                    class="avatar avatar-lg bg-info-transparent">
                                                    <i class="ri-wordpress-line text-3xl text-info"></i>
                                                </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> Wordpress Developer - Remote</a>
                                                        </h5>
                                                        <a href="javascript:void(0);">Hardware Private Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$12,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-fill text-primary text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span class="avatar avatar-lg bg-warning-transparent">
                                                        <i class="ri-html5-fill text-3xl text-warning"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> HTML Developer - Fresher</a></h5>
                                                        <a href="javascript:void(0);">Spotech Technical Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$10,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-fill text-primary text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span class="avatar avatar-lg bg-primary-transparent">
                                                        <i class="ri-reactjs-line text-3xl text-primary"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> React Lead Developer</a></h5>
                                                        <a href="javascript:void(0);">Infratech PVT LTD</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border p-4 border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$20,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary ti-btn-sm font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-line text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-3 items-center">
                                                    <span
                                                    class="avatar avatar-lg bg-secondary-transparent">
                                                    <i class="ri-vuejs-line text-3xl text-secondary"></i>
                                                </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> Vuejs Frontend Developer</a></h5>
                                                        <a href="javascript:void(0);">G Technical Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$55,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-sm ti-btn-primary font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box featured-jobs">
                                        <div class="box-body">
                                            <div class="bg-light p-4 border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                <div class="ti-btn-list float-end">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent text-primary">
                                                            <i
                                                                class="ri-heart-3-fill text-primary text-[15px]"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-2 items-center">
                                                    <span class="avatar avatar-lg bg-danger-transparent">
                                                        <i class="ri-html5-fill text-3xl text-danger"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="font-medium mb-0 flex items-center"><a
                                                                href="javascript:void(0);"> HTML Developer - Fresher</a></h5>
                                                        <a href="javascript:void(0);">Spotech Technical Solutions</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                            <div class="popular-tags mb-4">
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</span>
                                                    <span
                                                        class="badge border bg-light text-dark mb-1 dark:text-defaulttextcolor/80 border-defaultborder dark:border-defaultborder/10 "><i
                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</span>
                                                </div>
                                                <div class="flex justify-between flex-wrap">
                                                    <h5 class="font-medium mb-0">$30,000<span class="text-textmuted dark:text-textmuted/50 font-normal">/</span><span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                    <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-sm ti-btn-primary font-medium text-sm inline-flex">
                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 leading-6"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box shadow-none bg-primary-transparent border border-primary/10">
                                        <div class="box-body p-6">
                                            <div class="">
                                                <h5 class="font-medium mb-4 text-primary"><i class="ri-notification-3-line me-2 p-2 bg-primary text-fixed-white text-[15px] leading-none align-middle !rounded-full"></i>Get Latest Job Alerts</h5>
                                                <div class="input-group mb-4">
                                                    <input type="text" class="form-control" placeholder="Email Here"
                                                        aria-label="blog-email" aria-describedby="blog-subscribe">
                                                    <button class="ti-btn ti-btn-primary" type="button"
                                                        id="blog-subscribe">Subscribe</button>
                                                </div>
                                                <label class="form-check-label">
                                                    By Subscribing you accept to <a href="javascript:void(0);"
                                                        class="text-success"><u>privacy policy</u></a>
                                                </label>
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
                    <!-- End::row-2 -->

@endsection

@section('scripts')
	
        <!-- noUiSlider JS -->
        <script src="{{asset('build/assets/libs/nouislider/nouislider.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/wnumb/wNumb.min.js')}}"></script>
        @vite('resources/assets/js/job-search.js')

@endsection
