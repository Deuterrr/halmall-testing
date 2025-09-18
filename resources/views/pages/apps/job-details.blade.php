
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Job Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Job Details</li>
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
                        <div class="xl:col-span-8 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box job-profile-card">
                                        <div class="profile-banner-img">
                                            <img src="{{asset('build/assets/images/media/media-3.jpg')}}" class="rounded-sm w-full" alt="...">
                                        </div>
                                        <div class="box-body p-4 pb-0 relative">
                                            <span class="avatar avatar-xxl avatar-rounded bg-gray-200 dark:bg-light border border-defaultborder dark:border-defaultborder/10">
                                                <span class="avatar avatar-xl avatar-rounded bg-white dark:bg-bodybg p-2">
                                                    <img src="{{asset('build/assets/images/company-logos/8.png')}}" alt="">
                                                </span>
                                            </span>
                                            <div
                                                class="mt-[3rem] mb-3 flex items-center flex-wrap gap-3 justify-between">
                                                <div>
                                                    <h5 class="font-semibold mb-1">Full Time Ui Developer</h5>
                                                    <a href="javascript:void(0);" class="font-medium text-textmuted dark:text-textmuted/50"><i
                                                            class="bi bi-building"></i> Spruko Technologies PRIVATE
                                                        LIMITED</a>
                                                    <div class="flex text-sm mt-3">
                                                        <div>
                                                            <p class="mb-1"><i class="bi bi-geo-alt me-1"></i>Banglore,
                                                                Karnataka</p>
                                                            <p class="mb-0"><i class="bi bi-briefcase me-1"></i>1 - 3+ years
                                                                Experience</p>
                                                        </div>
                                                        <div class="ms-4">
                                                            <p class="mb-1"><i class="bi bi-coin me-1"></i><span
                                                                    class="font-medium">10,000 - 20,000</span> / per month
                                                                (+incentives)</p>
                                                            <p class="mb-0"><i class="bi bi-mortarboard  me-1"></i>Graduate
                                                                and Above</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex mb-0 flex-wrap gap-4">
                                                    <div class="ti-btn-list mb-2"> <a href="javascript:void(0);"
                                                            class="ti-btn ti-btn-primary"> Apply Now</a> <a
                                                            href="javascript:void(0);"
                                                            class="ti-btn ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-heart-line"></i> </a> <a href="javascript:void(0);"
                                                            class="ti-btn ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-share-line"></i> </a> </div>
                                                </div>
                                            </div>
                                            <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                                <div class="col">
                                                    <div class="p-2 border bg-white border-defaultborder dark:border-defaultborder/10 dark:bg-bodybg flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded border border-defaultborder dark:border-defaultborder/10 leading-none me-2 bg-primary">
                                                                <i class="ri-briefcase-line text-lg"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">Experience Level</span>
                                                            <p class="font-medium text-sm mb-0">Intermediate</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="p-2 border bg-white border-defaultborder dark:border-defaultborder/10 dark:bg-bodybg flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded border border-defaultborder dark:border-defaultborder/10 leading-none me-2 bg-secondary">
                                                                <i class="ri-macbook-line text-lg"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">Job Type</span>
                                                            <p class="font-medium text-sm mb-0">Contract Base</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="p-2 border bg-white border-defaultborder dark:border-defaultborder/10 dark:bg-bodybg flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded border border-defaultborder dark:border-defaultborder/10 leading-none me-2 bg-success">
                                                                <i class="ri-home-office-line text-lg"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">Work Type</span>
                                                            <p class="font-medium text-sm mb-0">Remote</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="p-2 border bg-white border-defaultborder dark:border-defaultborder/10 dark:bg-bodybg flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded border border-defaultborder dark:border-defaultborder/10 leading-none me-2 bg-info">
                                                                <i class="ri-calendar-line text-lg"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">Working Days</span>
                                                            <p class="font-medium text-sm mb-0">5 Days/week</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="p-2 border bg-white border-defaultborder dark:border-defaultborder/10 dark:bg-bodybg flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded border border-defaultborder dark:border-defaultborder/10 leading-none me-2 bg-warning">
                                                                <i class="ri-time-line text-lg"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">Working Hours</span>
                                                            <p class="font-medium text-sm mb-0">9:30AM-6:00PM</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div class="box-body">
                                        <h5 class="font-medium">Job Description</h5>
                                        <p class="opacity-90">Est amet sit vero sanctus labore no sed ipsum ipsum nonumy. Sit
                                            ipsum sanctus ea magna est. Aliquyam sed amet. Kasd diam rebum sit ipsum ipsum
                                            erat et kasd.Est amet sit vero sanctus labore no sed ipsum ipsum nonumy vero
                                            sanctus labore.A officiis optio temporibus minima facilis...</p>
                                        <p class="mb-4 opacity-90">Sit ipsum sanctus ea magna est. Aliquyam sed amet. Kasd diam
                                            rebum sit ipsum ipsum erat et kasd.Est amet sit vero sanctus labore no sed ipsum
                                            ipsum nonumy vero sanctus labore..</p>
                                        <h5 class="font-medium">Key Responsibilities</h5>
                                        <ol class="ti-list-group border-0 list-unstyled list-group-numbered mb-3">
                                            <li class="ti-list-group-item !border-0 py-1">Design thoughtful, beautiful, and
                                                useful software user interfaces and experiences in a team environment..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Create user-centered designs by
                                                considering market analysis, customer feedback, site metrics, and usability
                                                findings.</li>
                                            <li class="ti-list-group-item !border-0 py-1">Work with stakeholders to plan
                                                projects for effective delivery while maintaining high standards for
                                                design..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Be a passionate and effective advocate
                                                for design with non-design audiences..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Use business requirements, user and
                                                market research to assist in developing scenarios, use cases, and high-level
                                                requirements..</li>
                                        </ol>
                                        <h5 class="font-medium">Requirements</h5>
                                        <ol class="ti-list-group border-0 list-unstyled list-group-numbered mb-3">
                                            <li class="ti-list-group-item !border-0 py-1">Design thoughtful, beautiful, and
                                                useful software user interfaces and experiences in a team environment..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Create user-centered designs by
                                                considering market analysis, customer feedback, site metrics, and usability
                                                findings.</li>
                                            <li class="ti-list-group-item !border-0 py-1">Work with stakeholders to plan
                                                projects for effective delivery while maintaining high standards for
                                                design..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Be a passionate and effective advocate
                                                for design with non-design audiences..</li>
                                            <li class="ti-list-group-item !border-0 py-1">Use business requirements, user and
                                                market research to assist in developing scenarios, use cases, and high-level
                                                requirements..</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="box shadow-none bg-primary-transparent border border-primary/10"> 
                                <div class="box-body"> 
                                    <div class="grid grid-cols-12 sm:gap-x-6 items-center"> 
                                        <div class="lg:col-span-6 col-span-12"> 
                                            <h5 class="font-medium mb-3">
                                                <i class="ri-briefcase-line me-2 p-2 bg-primary text-fixed-white text-[15px] leading-none align-middle !rounded-full"></i>
                                                Explore Job Opportunities
                                            </h5> 
                                            <span class="text-textmuted dark:text-textmuted/50 mb-0 text-sm">Find exciting job opportunities that match your skills and interests. Join us to make a difference!</span> 
                                        </div> 
                                        <div class="lg:col-span-6 col-span-12 text-end"> 
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-lg" role="button"> 
                                                <i class="ri-share-line me-2 align-middle inline-block"></i>Sign up Now 
                                            </a> 
                                        </div> 
                                    </div> 
                                </div> 
                            </div>
                        </div>
                        <div class="xl:col-span-4 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Similar Jobs
                                    </div>
                                    <a href="javascript:void(0);" class="text-primary font-medium text-[13px]">
                                        View All <i class="fe fe-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="box-body p-0">
                                    <ul class="ti-list-group list-group-flush !border-0">
                                        <li class="ti-list-group-item flex justify-between items-center mb-2 flex-wrap">
                                            <div class="sm:flex">
                                                <span
                                                    class="avatar avatar-md bg-primary-transparent border border-primary/25">
                                                    <i class="ri-reactjs-line text-xl"></i>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-[13px] mb-1"><a href="javascript:void(0);"> React
                                                            Lead Developer</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-building text-textmuted dark:text-textmuted/50"></i> Infratech
                                                        PVT LTD</p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 underline font-semibold">Apply
                                                Now</a>
                                        </li>
                                        <li class="ti-list-group-item flex justify-between items-center mb-2 flex-wrap">
                                            <div class="sm:flex">
                                                <span
                                                    class="avatar avatar-md bg-secondary-transparent border border-secondary/25">
                                                    <i class="ri-html5-line text-xl"></i>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-[13px] mb-1"><a href="javascript:void(0);"> HTML
                                                            Developer - Fresher</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-building text-textmuted dark:text-textmuted/50"></i> Wcsrm
                                                        Software PRIVATE LIMITED</p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 underline font-semibold">Apply
                                                Now</a>
                                        </li>
                                        <li class="ti-list-group-item flex justify-between items-center mb-2 flex-wrap">
                                            <div class="sm:flex">
                                                <span
                                                    class="avatar avatar-md bg-success-transparent border border-success/25">
                                                    <i class="ri-wordpress-line text-xl"></i>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-[13px] mb-1"><a href="javascript:void(0);"> Wordpress
                                                            Developer - Remote</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-building text-textmuted dark:text-textmuted/50"></i> Hardware
                                                        Private Solutions</p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 underline font-semibold">Apply
                                                Now</a>
                                        </li>
                                        <li class="ti-list-group-item flex justify-between items-center flex-wrap">
                                            <div class="sm:flex">
                                                <span
                                                    class="avatar avatar-md bg-info-transparent border border-info/25">
                                                    <i class="ri-vuejs-line text-xl"></i>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-[13px] mb-1"><a href="javascript:void(0);"> Vuejs
                                                            Frontend Developer</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-building text-textmuted dark:text-textmuted/50"></i> G
                                                        Technical Solutions</p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="text-textmuted dark:text-textmuted/50 underline font-semibold">Apply
                                                Now</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title"> Popular Tags </div>
                                </div>
                                <div class="box-body py-4">
                                    <div class="flex items-center gap-2 flex-wrap"> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #UI </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #UX </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Designer </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Sketch </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Remote </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Office </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Full Time </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Partime </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Job </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Visa </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Fresher </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Experineced </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Graduate </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Service </span> <span
                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10"> #Salary </span> </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Featured Companies
                                    </div>
                                    <a href="javascript:void(0);" class="text-primary font-medium text-sm">
                                        View All <i class="fe fe-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="box-body p-0">
                                    <ul class="ti-list-group list-group-flush !border-0">
                                        <li class="ti-list-group-item mb-2">
                                            <div class="sm:flex">
                                                <span class="avatar avatar-md avatar-rounded bg-gray-200 dark:bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm avatar-rounded bg-white dark:bg-black/30">
                                                        <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-sm mb-1"><a href="javascript:void(0);">Infratech
                                                            PVT LTD</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-briefcase text-textmuted dark:text-textmuted/50"></i> React
                                                        Lead Developer </p>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item mb-2">
                                            <div class="sm:flex">
                                                <span class="avatar avatar-md avatar-rounded bg-gray-200 dark:bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm avatar-rounded bg-white dark:bg-black/30">
                                                        <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-sm mb-1"><a href="javascript:void(0);">Wcsrm
                                                            Software PRIVATE LIMITED</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-briefcase text-textmuted dark:text-textmuted/50"></i> HTML
                                                        Developer - Fresher</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item mb-2">
                                            <div class="sm:flex">
                                                <span class="avatar avatar-md avatar-rounded bg-gray-200 dark:bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm avatar-rounded bg-white dark:bg-black/30">
                                                        <img src="{{asset('build/assets/images/company-logos/8.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-sm mb-1"><a href="javascript:void(0);">Hardware
                                                            Private Solutions </a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-briefcase text-textmuted dark:text-textmuted/50"></i>
                                                        Wordpress Developer</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item mb-2">
                                            <div class="sm:flex">
                                                <span class="avatar avatar-md avatar-rounded bg-gray-200 dark:bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm avatar-rounded bg-white dark:bg-black/30">
                                                        <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                    </span>
                                                </span>
                                                <div class="ms-3 grow">
                                                    <p class="font-medium text-sm mb-1"><a href="javascript:void(0);"> G
                                                            Technical Solutions</a></p>
                                                    <p class="mb-0 me-3"><i class="bi bi-briefcase text-textmuted dark:text-textmuted/50"></i> Vuejs
                                                        Frontend Developer</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-medium mb-0">Related Jobs</h4>
                                <p class="mb-4">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                <div class="swiper swiper-related-jobs">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="grid grid-cols-12 gap-x-6">
                                                <div class="md:col-span-12 col-span-12">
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
                                                                <div class="popular-tags flex flex-wrap gap-2 mb-3">
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark  dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-geo-alt text-textmuted dark:text-defaulttextcolor/50 me-1"></i> Hyderabad</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark  dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-briefcase text-textmuted dark:text-defaulttextcolor/50 me-1"></i> 13 Openings</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark  dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-mortarboard text-textmuted dark:text-defaulttextcolor/50 me-1"></i> Graduate</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark  dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-clock text-textmuted dark:text-defaulttextcolor/50 me-1"></i> Min - 2Years</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark  dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-moon-stars text-textmuted dark:text-defaulttextcolor/50 me-1"></i> flexible-shift</a>
                                                                </div>
                                                                <div class="flex justify-between flex-wrap">
                                                                    <h5 class="font-medium mb-0">$25,000/<span class="text-textmuted dark:text-defaulttextcolor/50 text-xs">Month</span></h5>
                                                                    <a href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-primary btn-sm font-medium text-sm inline-flex">
                                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 lh-base"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="grid grid-cols-12 gap-x-6">
                                                <div class="md:col-span-12 col-span-12">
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
                                                            <div class="border p-4  border-defaultborder dark:border-defaultborder/10">
                                                                <div class="popular-tags flex flex-wrap gap-2 mb-3">
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</a>
                                                                </div>
                                                                <div class="flex justify-between flex-wrap">
                                                                    <h5 class="font-medium mb-0">$17,000/<span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                                    <a href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-primary btn-sm font-medium text-sm inline-flex">
                                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 lh-base"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="grid grid-cols-12 gap-x-6">
                                                <div class="md:col-span-12 col-span-12">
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
                                                            <div class="border p-4  border-defaultborder dark:border-defaultborder/10">
                                                                <div class="popular-tags flex flex-wrap gap-2 mb-3">
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-geo-alt text-textmuted dark:text-textmuted/50 me-1"></i> Hyderabad</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-briefcase text-textmuted dark:text-textmuted/50 me-1"></i> 13 Openings</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-mortarboard text-textmuted dark:text-textmuted/50 me-1"></i> Graduate</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-clock text-textmuted dark:text-textmuted/50 me-1"></i> Min - 2Years</a>
                                                                    <a href="javascript:void(0);"
                                                                        class="badge border bg-light text-dark dark:text-defaulttextcolor/80  border-defaultborder dark:border-defaultborder/10"><i
                                                                            class="bi bi-moon-stars text-textmuted dark:text-textmuted/50 me-1"></i> flexible-shift</a>
                                                                </div>
                                                                <div class="flex justify-between flex-wrap">
                                                                    <h5 class="font-medium mb-0">$16,000/<span class="text-textmuted dark:text-textmuted/50 text-xs">Month</span></h5>
                                                                    <a href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-primary btn-sm font-medium text-sm inline-flex">
                                                                        Apply Now <i class="fe fe-arrow-right transform-arrow ms-2 lh-base"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Swiper jobs JS -->
        @vite('resources/assets/js/job-details.js')

@endsection
