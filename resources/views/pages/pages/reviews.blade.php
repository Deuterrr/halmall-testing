
@extends('layouts.master')

@section('styles')

        <!-- Swiper CSS-->
        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Reviews</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Reviews</li>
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
                                <div class="box-header">
                                    <div class="box-title">
                                        Reviews Style 1
                                    </div>
                                </div>
                                <div class="box-body p-4 reviewscontainer">
                                    <div class="swiper !rounded-none testimonialSwiperbasic">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box border border-primary/25 p-3">
                                                    <div class="box-body p-4 bg-primary-transparent rounded">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="badge bg-primary">Completed</span>
                                                            <p class="!mb-0 text-sm">88%<span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs mx-1">Match</span></p>
                                                        </div>
                                                        <p class="text-black/80 dark:text-white/80 mb-3">
                                                            "Diligently craft tailored marketing campaigns to drive business
                                                            growth, ensuring accuracy and precision in every strategy.
                                                            Continuously enrich data integrity through forward-thinking
                                                            innovations."
                                                        </p>
                                                        <div class="flex justify-between flex-wrap gap-3">
                                                            <div class="flex">
                                                                <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"
                                                                    class="avatar avatar-md avatar-rounded">
                                                                <div class="ms-2 my-auto mb-0">
                                                                    <h6 class="mb-0 leading-none">Autumn Quinn</h6>
                                                                    <p class="text-sm !mb-0 text-textmuted dark:text-textmuted/50">Client</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-0 text-warning text-xs my-auto">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border border-secondary/25 p-3">
                                                    <div class="box-body p-4 bg-secondary-transparent rounded">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="badge bg-secondary">Scheduled</span>
                                                            <p class="!mb-0 text-sm">32%<span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs mx-1">Match</span></p>
                                                        </div>
                                                        <p class="text-black/80 dark:text-white/80 mb-3">
                                                            "Diligently craft tailored marketing campaigns to drive business
                                                            growth, ensuring accuracy and precision in every strategy.
                                                            Continuously enrich data integrity through forward-thinking
                                                            innovations."
                                                        </p>
                                                        <div class="flex justify-between flex-wrap gap-3">
                                                            <div class="flex">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"
                                                                    class="avatar avatar-md avatar-rounded">
                                                                <div class="ms-2 my-auto mb-0">
                                                                    <h6 class="mb-0 leading-none">Berina Silva</h6>
                                                                    <p class="text-sm !mb-0 text-textmuted dark:text-textmuted/50">Agent</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-0 text-warning text-xs my-auto">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border border-success/25 p-3">
                                                    <div class="box-body p-4 bg-success-transparent rounded">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="badge bg-success">Pending</span>
                                                            <p class="!mb-0 text-sm">32%<span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs mx-1">Match</span></p>
                                                        </div>
                                                        <p class="text-black/80 dark:text-white/80 mb-3">
                                                            "Diligently craft tailored marketing campaigns to drive business
                                                            growth, ensuring accuracy and precision in every strategy.
                                                            Continuously enrich data integrity through forward-thinking
                                                            innovations."
                                                        </p>
                                                        <div class="flex justify-between flex-wrap gap-3">
                                                            <div class="flex">
                                                                <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"
                                                                    class="avatar avatar-md avatar-rounded">
                                                                <div class="ms-2 my-auto mb-0">
                                                                    <h6 class="mb-0 leading-none">William Chen</h6>
                                                                    <p class="text-sm !mb-0 text-textmuted dark:text-textmuted/50">Designer</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-0 text-warning text-xs my-auto">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border border-info/25 p-3">
                                                    <div class="box-body p-4 bg-info-transparent rounded">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="badge bg-info">Unavailable</span>
                                                            <p class="!mb-0 text-sm">92%<span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs mx-1">Match</span></p>
                                                        </div>
                                                        <p class="text-black/80 dark:text-white/80 mb-3">
                                                            "Diligently craft tailored marketing campaigns to drive business
                                                            growth, ensuring accuracy and precision in every strategy.
                                                            Continuously enrich data integrity through forward-thinking
                                                            innovations."
                                                        </p>
                                                        <div class="flex justify-between flex-wrap gap-3">
                                                            <div class="flex">
                                                                <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img"
                                                                    class="avatar avatar-md avatar-rounded">
                                                                <div class="ms-2 my-auto mb-0">
                                                                    <h6 class="mb-0 leading-none">Donovan Frost</h6>
                                                                    <p class="text-sm !mb-0 text-textmuted dark:text-textmuted/50">Agent</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-0 text-warning text-xs my-auto">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border border-warning/25 p-3">
                                                    <div class="box-body p-4 bg-warning-transparent rounded">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="badge bg-warning">Completed</span>
                                                            <p class="!mb-0 text-sm">92%<span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs mx-1">Match</span></p>
                                                        </div>
                                                        <p class="text-black/80 dark:text-white/80 mb-3">
                                                            "Diligently craft tailored marketing campaigns to drive business
                                                            growth, ensuring accuracy and precision in every strategy.
                                                            Continuously enrich data integrity through forward-thinking
                                                            innovations."
                                                        </p>
                                                        <div class="flex justify-between flex-wrap gap-3">
                                                            <div class="flex">
                                                                <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img"
                                                                    class="avatar avatar-md avatar-rounded">
                                                                <div class="ms-2 my-auto mb-0">
                                                                    <h6 class="mb-0 leading-none">Luna Park</h6>
                                                                    <p class="text-sm !mb-0 text-textmuted dark:text-textmuted/50">Agent</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-0 text-warning text-xs my-auto">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Reviews Style 2
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="swiper !rounded-none testimonialSwiper1">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10">
                                                    <i class="bx bxs-quote-alt-left review-quote review-quote1 primary"></i>
                                                    <div class="box-body">
                                                        <div class="flex p-2 mb-3 rounded bg-light items-center">
                                                            <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"
                                                                class="text-center avatar avatar-md avatar-rounded border-[5px] border-white/20 mb-2 sm:mb-0">
                                                            <div>
                                                                <h6 class="mb-0">
                                                                    Autumn Quinn</h6>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">User since 2023</span>
                                                            </div>
                                                        </div>
                                                        <span class="">The sleek design immediately caught my eye, and the functionality sealed the deal. It's not just eye candy; it performs exceptionally well --
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center justify-between mt-2">
                                                            <div class="">
                                                                <span class="opacity-80 block">Rating : </span>
                                                                <span class="text-warning block">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="">
                                                                <span class="text-primary text-xs">9 Days Ago</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10">
                                                    <i
                                                        class="bx bxs-quote-alt-left review-quote review-quote1 secondary"></i>
                                                    <div class="box-body">
                                                        <div class="flex p-2 mb-3 rounded bg-light items-center">
                                                            <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"
                                                                class="text-center avatar avatar-md avatar-rounded border-[5px] border-white/20 mb-2 sm:mb-0">
                                                            <div>
                                                                <h6 class="mb-0">Barina Silva</h6>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">User since 2021</span>
                                                            </div>
                                                        </div>
                                                        <span class="">The sleek design immediately caught my eye, and the functionality sealed the deal. It's not just eye candy; it performs exceptionally well -- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center justify-between mt-2">
                                                            <div class="">
                                                                <span class="opacity-80 block">Rating : </span>
                                                                <span class="text-warning block">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="">
                                                                <span class="text-primary text-xs">2 Days Ago</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10">
                                                    <i class="bx bxs-quote-alt-left review-quote review-quote1 success"></i>
                                                    <div class="box-body">
                                                        <div class="flex p-2 mb-3 rounded bg-light items-center">
                                                            <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"
                                                                class="text-center avatar avatar-md avatar-rounded border-[5px] border-white/20 mb-2 sm:mb-0">
                                                            <div>
                                                                <h6 class="mb-0">Luna Park</h6>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">User since 2022</span>
                                                            </div>
                                                        </div>
                                                        <span class="">The sleek design immediately caught my eye, and the functionality sealed the deal. It's not just eye candy; it performs exceptionally well -- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center justify-between mt-2">
                                                            <div class="">
                                                                <span class="opacity-80 block">Rating : </span>
                                                                <span class="text-warning block">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="">
                                                                <span class="text-primary text-xs">Today</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10">
                                                    <i class="bx bxs-quote-alt-left review-quote review-quote1 info"></i>
                                                    <div class="box-body">
                                                        <div class="flex p-2 mb-3 rounded bg-light items-center">
                                                            <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img"
                                                                class="text-center avatar avatar-md avatar-rounded border-[5px] border-white/20 mb-2 sm:mb-0">
                                                            <div>
                                                                <h6 class="mb-0">Donovan Frost</h6>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">User since 2001</span>
                                                            </div>
                                                        </div>
                                                        <span class="">The sleek design immediately caught my eye, and the functionality sealed the deal. It's not just eye candy; it performs exceptionally well -- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center justify-between mt-2">
                                                            <div class="">
                                                                <span class="opacity-80 block">Rating : </span>
                                                                <span class="text-warning block">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                </span>
                                                            </div>
                                                            <div class="">
                                                                <span class="text-primary text-xs">12 Days Ago</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10">
                                                    <i class="bx bxs-quote-alt-left review-quote review-quote1 warning"></i>
                                                    <div class="box-body">
                                                        <div class="flex p-2 mb-3 rounded bg-light items-center">
                                                            <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img"
                                                                class="text-center avatar avatar-md avatar-rounded border-[5px] border-white/20 mb-2 sm:mb-0">
                                                            <div>
                                                                <h6 class="mb-0">William Chen</h6>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">User since 2009</span>
                                                            </div>
                                                        </div>
                                                        <span class="">The sleek design immediately caught my eye, and the functionality sealed the deal. It's not just eye candy; it performs exceptionally well -- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center justify-between mt-2">
                                                            <div class="">
                                                                <span class="opacity-80 block">Rating : </span>
                                                                <span class="text-warning block">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                </span>
                                                            </div>
                                                            <div class="">
                                                                <span class="text-primary text-xs">32 Days Ago</span>
                                                            </div>
                                                        </div>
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

                    <!-- Start::row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Reviews Style 3
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="swiper !rounded-none testimonialSwiper2">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box border reviws-section border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4 img-card">
                                                        <span class="opacity-80 !text-start"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>Initially
                                                            skeptical, but this product exceeded my expectations. Innovative
                                                            and practical – highly recommended.</span>
                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"
                                                            class="mx-auto text-center avatar avatar-xl p-1 bg-gray-200 dark:bg-white/10 avatar-rounded">
                                                        <div class="mb-2 text-warning text-[15px] mt-2 text-center">
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-half-line"></i>
                                                        </div>
                                                        <div class="flex items-center justify-center">
                                                            <div class="grow">
                                                                <h6 class="mb-1 text-center">Luna Park</h6>
                                                                <div class="flex justify-center mt-3">
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-primary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-twitter-x-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-secondary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-facebook-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-success avatar-rounded text-fixed-white btn-wave waves-effect waves-light"><i
                                                                            class="ri-instagram-line"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border reviws-section border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4 img-card">
                                                        <span class="opacity-80 !text-start"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>Initially
                                                            skeptical, but this product exceeded my expectations. Innovative
                                                            and practical – highly recommended.</span>
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"
                                                            class="mx-auto text-center avatar avatar-xl p-1 bg-gray-200 dark:bg-white/10 avatar-rounded">
                                                        <div class="mb-2 text-warning text-[15px] mt-2 text-center">
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-half-line"></i>
                                                        </div>
                                                        <div class="flex items-center justify-center">
                                                            <div class="grow">
                                                                <h6 class="mb-1 text-center">
                                                                    Lucas Hayes</h6>
                                                                <div class="flex justify-center mt-3">
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-primary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-twitter-x-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-secondary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-facebook-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-success avatar-rounded text-fixed-white btn-wave waves-effect waves-light"><i
                                                                            class="ri-instagram-line"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border reviws-section border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4 img-card">
                                                        <span class="opacity-80 !text-start"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>Initially
                                                            skeptical, but this product exceeded my expectations. Innovative
                                                            and practical – highly recommended.</span>
                                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"
                                                            class="mx-auto text-center avatar avatar-xl p-1 bg-gray-200 dark:bg-white/10 avatar-rounded">
                                                        <div class="mb-2 text-warning text-[15px] mt-2 text-center">
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-half-line"></i>
                                                        </div>
                                                        <div class="flex items-center justify-center">
                                                            <div class="grow">
                                                                <h6 class="mb-1 text-center">
                                                                    Abigail Scott</h6>
                                                                <div class="flex justify-center mt-3">
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-primary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-twitter-x-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-secondary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-facebook-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-success avatar-rounded text-fixed-white btn-wave waves-effect waves-light"><i
                                                                            class="ri-instagram-line"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border reviws-section border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4 img-card">
                                                        <span class="opacity-80 !text-start"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>Initially
                                                            skeptical, but this product exceeded my expectations. Innovative
                                                            and practical – highly recommended.</span>
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img"
                                                            class="mx-auto text-center avatar avatar-xl p-1 bg-gray-200 dark:bg-white/10 avatar-rounded">
                                                        <div class="mb-2 text-warning text-[15px] mt-2 text-center">
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-half-line"></i>
                                                        </div>
                                                        <div class="flex items-center justify-center">
                                                            <div class="grow">
                                                                <h6 class="mb-1 text-center">Henry Morgan</h6>
                                                                <div class="flex justify-center mt-3">
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-primary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-twitter-x-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-secondary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-facebook-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-success avatar-rounded text-fixed-white btn-wave waves-effect waves-light"><i
                                                                            class="ri-instagram-line"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box border reviws-section border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4 img-card">
                                                        <span class="opacity-80 !text-start"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>Initially
                                                            skeptical, but this product exceeded my expectations. Innovative
                                                            and practical – highly recommended.</span>
                                                        <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img"
                                                            class="mx-auto text-center avatar avatar-xl p-1 bg-gray-200 dark:bg-white/10 avatar-rounded">
                                                        <div class="mb-2 text-warning text-[15px] mt-2 text-center">
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-fill"></i>
                                                            <i class="ri-star-half-line"></i>
                                                        </div>
                                                        <div class="flex items-center justify-center">
                                                            <div class="grow">
                                                                <h6 class="mb-1 text-center">Jhon Hentry</h6>
                                                                <div class="flex justify-center mt-3">
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-primary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-twitter-x-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-secondary avatar-rounded text-fixed-white me-2 btn-wave waves-effect waves-light"><i
                                                                            class="ri-facebook-fill"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0);"
                                                                        class="ti-btn ti-btn-icon ti-btn-sm bg-success avatar-rounded text-fixed-white btn-wave waves-effect waves-light"><i
                                                                            class="ri-instagram-line"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-3 -->

                    <!-- Start::row-4 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Reviews Style 4
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="swiper !rounded-none testimonialSwiperService1">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box overflow-hidden border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4">
                                                        <div class="ribbon-5 ribbon-primary top-right">Critical</div>
                                                        <div class="flex gap-2 mb-3">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded  p-1 bg-primary-transparent">
                                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt=""
                                                                        class="img-fluid avatar-rounded">
                                                                </span>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <p class="!mb-0 font-semibold text-sm">
                                                                    Autumn Quinn</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">UX Guru</p>
                                                            </div>
                                                        </div>
                                                        <span class="opacity-80"><sup><i
                                                                    class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>This
                                                            product simplifies a daily task and has become indispensable for me. I
                                                            can't imagine reverting to the old way--
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center mt-2">
                                                            <span class="opacity-80">Rating : </span>
                                                            <span class="text-warning block">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box overflow-hidden border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4">
                                                        <div class="ribbon-5 ribbon-secondary top-right">Popular</div>
                                                        <div class="flex gap-2 mb-3">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded  p-1 bg-secondary-transparent">
                                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt=""
                                                                        class="img-fluid avatar-rounded">
                                                                </span>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <p class="!mb-0 font-semibold text-sm">
                                                                    Barina Silva</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">Visual Wizard</p>
                                                            </div>
                                                        </div>
                                                        <span class="opacity-80">
                                                            <sup><i class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>
                                                            This product simplifies a daily task and has become indispensable for me. I
                                                            can't imagine reverting to the old way--
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center mt-2">
                                                            <span class="opacity-80">Rating : </span>
                                                            <span class="text-warning block">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box overflow-hidden border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4">
                                                        <div class="ribbon-5 ribbon-success top-right">Business</div>
                                                        <div class="flex gap-2 mb-3">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded p-1 bg-success-transparent">
                                                                    <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt=""
                                                                        class="img-fluid avatar-rounded">
                                                                </span>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <p class="!mb-0 font-semibold text-sm">
                                                                    Locus Zent</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">Design Mavin</p>
                                                            </div>
                                                        </div>
                                                        <span class="opacity-80">
                                                            <sup><i class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>
                                                            This product simplifies a daily task and has become indispensable for me. I
                                                            can't imagine reverting to the old way-- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center mt-2">
                                                            <span class="opacity-80">Rating : </span>
                                                            <span class="text-warning block">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box overflow-hidden border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4">
                                                        <div class="ribbon-5 ribbon-info top-right">Localize</div>
                                                        <div class="flex gap-2 mb-3">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded p-1 bg-info-transparent">
                                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt=""
                                                                        class="img-fluid avatar-rounded">
                                                                </span>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <p class="!mb-0 font-semibold text-sm">Ethan Brown</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">UI traiblazer</p>
                                                            </div>
                                                        </div>
                                                        <span class="opacity-80">
                                                            <sup><i class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>
                                                            This product simplifies a daily task and has become indispensable for me. I can't imagine reverting to the old way-- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center mt-2">
                                                            <span class="opacity-80">Rating : </span>
                                                            <span class="text-warning block">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box overflow-hidden border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="box-body p-4">
                                                        <div class="ribbon-5 ribbon-warning top-right">Expert</div>
                                                        <div class="flex gap-2 mb-3">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded p-1 bg-teal-transparent">
                                                                    <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt=""
                                                                        class="img-fluid avatar-rounded">
                                                                </span>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <p class="!mb-0 font-semibold text-sm">
                                                                    Juniper Cruz</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">Innovation Ninja</p>
                                                            </div>
                                                        </div>
                                                        <span class="opacity-80">
                                                            <sup><i class="ri-double-quotes-l text-[1.25rem] me-1 text-primary"></i></sup>
                                                            This product simplifies a daily task and has become indispensable for me. I
                                                            can't imagine reverting to the old way-- 
                                                            <span class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="font-semibold text-primary text-[11px]">Read More
                                                                    <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-primary !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                    </span>
                                                                </a>
                                                            </span>
                                                        </span>
                                                        <div class="flex items-center mt-2">
                                                            <span class="opacity-80">Rating : </span>
                                                            <span class="text-warning block">
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-fill"></i>
                                                                <i class="ri-star-half-line"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-4 -->

                    <!-- Start::row-5 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box reviews-container">
                                <div class="box-header">
                                    <div class="box-title">
                                        Reviews Style 5
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="swiper !rounded-none pagination-dynamic testimonialSwiperService">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box !bg-primary text-fixed-white border-0">
                                                    <div class="box-body">
                                                        <div class="flex items-center mb-3">
                                                            <span class="avatar avatar-rounded me-2 p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt=""
                                                                    class="img-fluid avatar-rounded">
                                                            </span>
                                                            <div>
                                                                <p class="!mb-0 font-semibold text-sm">Juniper Cruz</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">junipercriz12@gmail.com
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="opacity-80">- Lorem ipsum dolor sit amet consectetur
                                                                adipisicing elit. Earum autem quaerat distinctio --
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="fw-semibold text-fixed-white text-[11px]">Read More
                                                                        <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                        </span>
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <span class="opacity-80">Rating : </span>
                                                                <span class="text-warning block ms-1">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="float-end text-xs font-semibold opacity-80 text-end">
                                                                <span>12 days ago</span>
                                                                <span class="block text-xs"><i>Charlotte
                                                                        Martinez</i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box !bg-secondary text-fixed-white border-0">
                                                    <div class="box-body">
                                                        <div class="flex items-center mb-3">
                                                            <span class="avatar avatar-rounded me-2 p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt=""
                                                                    class="img-fluid avatar-rounded">
                                                            </span>
                                                            <div>
                                                                <p class="!mb-0 font-semibold text-sm">Caleb Brooks</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">calebbrooks@gmail.com
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="opacity-80">- Lorem ipsum dolor sit amet consectetur
                                                                adipisicing elit. Earum autem quaerat distinctio -- 
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="fw-semibold text-fixed-white text-[11px]">Read More
                                                                        <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                        </span>
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <span class="opacity-80">Rating : </span>
                                                                <span class="text-warning block ms-1">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-fill"></i>
                                                                </span>
                                                            </div>
                                                            <div class="float-end text-xs font-semibold opacity-80 text-end">
                                                                <span>9 days ago</span>
                                                                <span class="block text-xs"><i>Charlotte
                                                                        Martinez</i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box !bg-success text-fixed-white border-0">
                                                    <div class="box-body">
                                                        <div class="flex items-center mb-3">
                                                            <span class="avatar avatar-rounded me-2 p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt=""
                                                                    class="img-fluid avatar-rounded">
                                                            </span>
                                                            <div>
                                                                <p class="!mb-0 font-semibold text-sm">Barina Silva</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">
                                                                    barinasilva212@gmail.com</p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="opacity-80">- Lorem ipsum dolor sit amet consectetur
                                                                adipisicing elit. Earum autem quaerat distinctio -- 
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="fw-semibold text-fixed-white text-[11px]">Read More
                                                                        <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                        </span>
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <span class="opacity-80">Rating : </span>
                                                                <span class="text-warning block ms-1">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="float-end text-xs font-semibold opacity-80 text-end">
                                                                <span>6 days ago</span>
                                                                <span class="block text-xs"><i>Barina
                                                                        Silva</i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box !bg-info text-fixed-white border-0">
                                                    <div class="box-body">
                                                        <div class="flex items-center mb-3">
                                                            <span class="avatar avatar-rounded me-2 p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt=""
                                                                    class="img-fluid avatar-rounded">
                                                            </span>
                                                            <div>
                                                                <p class="!mb-0 font-semibold text-sm">Lucas Tope</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">lucastope1999@gmail.com
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="opacity-80">- Lorem ipsum dolor sit amet consectetur
                                                                adipisicing elit. Earum autem quaerat distinctio -- 
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="fw-semibold text-fixed-white text-[11px]">Read More
                                                                        <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                        </span>
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <span class="opacity-80">Rating : </span>
                                                                <span class="text-warning block ms-1">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="float-end text-xs font-semibold opacity-80 text-end">
                                                                <span>10 days ago</span>
                                                                <span class="block text-xs"><i>Lucas
                                                                        Tope</i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box !bg-tealmain text-fixed-white border-0">
                                                    <div class="box-body">
                                                        <div class="flex items-center mb-3">
                                                            <span class="avatar avatar-rounded me-2 p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt=""
                                                                    class="img-fluid avatar-rounded">
                                                            </span>
                                                            <div>
                                                                <p class="!mb-0 font-semibold text-sm">Ethan Brown</p>
                                                                <p class="!mb-0 text-[11px] font-normal opacity-80">
                                                                    ethanbrown345@gmail.com</p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="opacity-80">- Lorem ipsum dolor sit amet consectetur
                                                                adipisicing elit. Earum autem quaerat distinctio -- 
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="fw-semibold text-fixed-white text-[11px]">Read More
                                                                        <span class="hs-tooltip-content ti-main-tooltip-content max-w-[200px] py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm hidden" role="tooltip" >
                                                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum autem quaerat distinctio
                                                                        </span>
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <span class="opacity-80">Rating : </span>
                                                                <span class="text-warning/80 block ms-1">
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-fill"></i>
                                                                    <i class="ri-star-half-line"></i>
                                                                </span>
                                                            </div>
                                                            <div class="float-end text-xs font-semibold opacity-80 text-end">
                                                                <span>16 days ago</span>
                                                                <span class="block text-xs"><i>Ethan
                                                                        Brown</i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-5 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Reviews JS -->
        @vite('resources/assets/js/reviews.js')

@endsection
