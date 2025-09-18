
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Podcast</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Podcast</li>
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

                    <!-- Start Row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box overflow-hidden podcast-banner">
                                <div class="podcast-banner-background">
                                    <img src="{{asset('build/assets/images/media/media-70.jpg')}}" alt=""> 
                                </div>
                                <div class="podcast-banner-background2">
                                    <img src="{{asset('build/assets/images/media/backgrounds/4.png')}}" alt=""> 
                                </div>
                                <div class="box-body sm:p-[3rem] !pb-[2rem]">
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xl:col-span-9 col-span-12 my-auto">
                                            <h3 class="font-semibold text-fixed-white mb-1">
                                                Exploring Music Distribution Options
                                            </h3>
                                            <span class="block text-fixed-white opacity-80 font-meidum text-[15px] mb-6">Dive into an array of music distribution platforms tailored to amplify your podcast's unique sound. Explore innovative avenues.</span>
                                            <div class="flex items-center gap-4 mb-[3rem]">
                                                <a href="javascript:void(0);" class="text-[13px] opacity-80 font-semibold flex items-center gap-2 text-fixed-white"><i class="ri-play-circle-fill text-primary text-xl align-middle leading-none"></i>18,000 Plays</a>
                                                <a href="javascript:void(0);" class="text-[13px] opacity-80 font-semibold flex items-center gap-2 text-fixed-white"><i class="ri-customer-service-fill text-primary text-xl align-middle leading-none"></i>265 Currently Listening</a>
                                            </div>
                                            <div class="ti-btn-list flex gap-2 pb-4 flex-wrap">
                                                <button type="button" class="ti-btn ti-btn-primary"><i class="ri-headphone-line"></i> Listen Now</button>
                                                <button type="button" class="ti-btn ti-btn-outline-primary"><i class="ri-heart-3-line"></i>Add To Favourites</button>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-3 col-span-12 my-auto">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">Top Podcasters</div>
                                    <button class="ti-btn ti-btn-light ti-btn-sm" type="button">View All</button>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled podcasters">
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-2 leading-none">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="text-sm block mb-0 font-semibold">Amanda Nanes</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">2,52,525 Followers</span>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-soft-primary">Follow</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-2 leading-none">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="text-sm block mb-0 font-semibold">Charles Achilles</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">12,563 Followers</span>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-soft-primary">Follow</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-2 leading-none">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="text-sm block mb-0 font-semibold">Julia Camo</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">2,52,525 Followers</span>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-soft-primary">Follow</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-2 leading-none">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="text-sm block mb-0 font-semibold">Json Taylor</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">2,52,525 Followers</span>
                                                </div>
                                                <div>
                                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-soft-primary">Follow</button>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Recently Played
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled podcast-recently-played-list">
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/media/media-61.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Tech Talk</a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">John Smith</span>
                                                </div>
                                                <div class="text-end">
                                                    <a href="javascript:void(0);" class="font-medium text-gray-200"><i class="ri-heart-fill text-lg leading-none text-gray-3 dark:text-white/10"></i></a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">45 Mins</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/media/media-59.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Science Explorers</a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Emily Johnson</span>
                                                </div>
                                                <div class="text-end">
                                                    <a href="javascript:void(0);" class="font-medium text-danger"><i class="ri-heart-fill text-lg leading-none"></i></a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">30 Mins</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/media/media-62.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Business Insights</a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">David Williams</span>
                                                </div>
                                                <div class="text-end">
                                                    <a href="javascript:void(0);" class="font-medium text-gray-200"><i class="ri-heart-fill text-lg leading-none text-gray-3 dark:text-white/10"></i></a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">60 Mins</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/media/media-71.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Health and Wellness</a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Michael Brown</span>
                                                </div>
                                                <div class="text-end">
                                                    <a href="javascript:void(0);" class="font-medium text-gray-200"><i class="ri-heart-fill text-lg leading-none text-gray-3 dark:text-white/10"></i></a>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">50 Mins</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::Row-1 -->

                    <!-- Start::Row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Categories
                                    </div>
                                    <div class="ti-dropdown hs-dropdown">
                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="fe fe-more-vertical"></i>
                                        </a>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" data-popper-placement="bottom-start">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid xxxl:grid-cols-8 xl:grid-cols-4 lg:grid-cols-4 md:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-x-6 personal-favourite-contacts mb-0 gap-y-4">
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/1.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Comedy</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">250</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/2.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">News</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/3.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">True Crime</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/4.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Technology</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/5.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Science</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/6.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Education</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/7.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Sports</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex items-center bg-light rounded-sm p-2">
                                                <div class="me-2">
                                                    <span class="avatar avatar-lg bg-light p-2">
                                                        <img alt="" src="{{asset('build/assets/images/podcast/8.png')}}" class="rounded-0">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Music</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-xs mb-0">236</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::Row-2 -->

                    <!-- Start::Row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="mb-4 flex items-center justify-between">
                                <h6 class="mb-0 font-semibold">Most Popular </h6>
                                <div>
                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-soft-primary ">View All</button>
                                </div>
                            </div>
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/11.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Midnight Serenade</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class="flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class="flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/12.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Electric Dreamscape</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class=" flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class=" flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/14.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Whispers in the Wind</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class="flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class="flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/13.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Serendipity Symphony</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class=" flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class=" flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/11.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Midnight Serenade</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class=" flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class=" flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center">
                                                <img src="{{asset('build/assets/images/podcast/12.jpg')}}" alt="img" class="avatar avatar-xxl me-3">
                                                <div class="w-full">
                                                    <div class="flex items-start justify-between mb-6">
                                                        <div>
                                                            <a href="javascript:void(0);"><h6 class="font-semibold mb-0">Electric Dreamscape</h6></a>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">By Alice Mumbleton</span>
                                                        </div>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="dropdown" class="ti-btn ti-btn-light ti-btn-sm ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle">
                                                                <i class="ri-more-2-fill text-textmuted dark:text-textmuted/50"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-end justify-between flex-wrap gap-2">
                                                        <button aria-label="button" type="button" class="ti-btn ti-btn-soft-primary ti-btn-sm !py-0 px-2">
                                                            <i class="ri-play-fill me-1"></i> Listen Now
                                                        </button>
                                                        <div class="flex items-center gap-3 leading-none">
                                                            <span class=" flex items-center gap-2 text-textmuted dark:text-textmuted/50 text-xs leading-none"><i class="ri-time-line leading-none align-middle text-sm"></i>2h 32m</span>
                                                            <span class=" flex items-center gap-2 text-sm font-semibold leading-none"><i class="ri-volume-up-line leading-none align-middle text-sm"></i>67,862</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box border-0 shadow-none">
                                <div class="box-body !p-6">
                                    <div class="flex items-start gap-3 mb-6">
                                        <div class="flex-auto">
                                            <span class="font-semibold block !text-[0.85rem]">PLAYING NOW</span>
                                        </div>
                                        <div>
                                            <a aria-label="anchor" href="javascript:void(0);">
                                                <i class="ri-heart-fill text-2xl leading-none text-danger"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="text-center mb-4">
                                        <span class="mb-4 podcast-playing-now">
                                            <img src="{{asset('build/assets/images/podcast/15.jpg')}}" alt="" class="w-full">
                                        </span>
                                        <a href="javascript:void(0);"><h6 class="font-semibold mb-1">Echoes of Eternity</h6></a>
                                        <span class="text-textmuted dark:text-textmuted/50 opacity-80 text-xs">By Alice Mumbleton</span>
                                    </div>
                                    <div class="flex gap-3 items-center mb-6 pt-1">
                                        <div class="text-xs">12.25</div>
                                        <div class="progress progress-xs progress-custom progress-animate podcast-playing-progress" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-primary" style="width: 50%">
                                            </div>
                                        </div>
                                        <div class="text-xs">23.45</div>
                                    </div>
                                    <div class="flex items-center justify-between flex-wrap gap-4 leading-none">
                                        <a aria-label="anchor" href="javascript:void(0);">
                                            <i class="ri-repeat-2-fill text-xl"></i>
                                        </a>
                                        <a aria-label="anchor" href="javascript:void(0);">
                                            <i class="ri-skip-back-fill text-xl"></i>
                                        </a>
                                        <a aria-label="anchor" href="javascript:void(0);">
                                            <i class="ri-play-fill text-[2rem]"></i>
                                        </a>
                                        <a aria-label="anchor" href="javascript:void(0);">
                                            <i class="ri-skip-forward-fill text-xl"></i>
                                        </a>
                                        <a aria-label="anchor" href="javascript:void(0);">
                                            <i class="ri-shuffle-fill text-xl"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::Row-3 -->

                    <!-- Start::Row-4 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Recently Played
                                    </div>
                                    <div class="flex flex-wrap gap-2 items-center">
                                        <div>
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-sm btn-wave waves-effect waves-light ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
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
                                                    <th scope="col">Podcast Name</th>
                                                    <th scope="col">duration</th>
                                                    <th scope="col">Category</th>
                                                    <th scope="col">Latest Episode</th>
                                                    <th scope="col">Average Duration</th>
                                                    <th scope="col">Favourites</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-md"><img src="{{asset('build/assets/images/podcast/11.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <a href="javascript:void(0);" class="font-semibold mb-0 flex items-center">Random Ramblings</a>
                                                                <span class="text-xs block text-textmuted dark:text-textmuted/50">Alice Mumbleton</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        150s
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">Comedy</span>
                                                    </td>
                                                    <td>
                                                        #156: Silly Stories
                                                    </td>
                                                    <td>
                                                        45 mins
                                                    </td>
                                                    <td>
                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                            <i class="ri-heart-fill text-2xl leading-none text-danger"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fe fe-more-vertical"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-md"><img src="{{asset('build/assets/images/podcast/12.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <a href="javascript:void(0);" class="font-semibold mb-0 flex items-center">Mindless Musings</a>
                                                                <span class="text-xs block text-textmuted dark:text-textmuted/50">Bob Jibberish</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        1 min
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Culture</span>
                                                    </td>
                                                    <td>
                                                        #82: Deep Nonsense
                                                    </td>
                                                    <td>
                                                        30 mins
                                                    </td>
                                                    <td>
                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                            <i class="ri-heart-fill text-xl opacity-20 leading-none text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fe fe-more-vertical"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-md"><img src="{{asset('build/assets/images/podcast/13.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <a href="javascript:void(0);" class="font-semibold mb-0 flex items-center">Chatterbox Chronicles</a>
                                                                <span class="text-xs block text-textmuted dark:text-textmuted/50">Charlie Babbleworth</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        2 min
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent">Personal Journal</span>
                                                    </td>
                                                    <td>
                                                        #30: Life's Random Moments
                                                    </td>
                                                    <td>
                                                        60 mins
                                                    </td>
                                                    <td>
                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                            <i class="ri-heart-fill text-2xl leading-none text-danger"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fe fe-more-vertical"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-md"><img src="{{asset('build/assets/images/podcast/14.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <a href="javascript:void(0);" class="font-semibold mb-0 flex items-center">Ramble Roundup</a>
                                                                <span class="text-xs block text-textmuted dark:text-textmuted/50">Gary Gibberish</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        3 min
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">News and Politics</span>
                                                    </td>
                                                    <td>
                                                        #300: Current Affairs
                                                    </td>
                                                    <td>
                                                        20 mins
                                                    </td>
                                                    <td>
                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                            <i class="ri-heart-fill text-xl opacity-20 leading-none text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fe fe-more-vertical"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-md"><img src="{{asset('build/assets/images/media/media-60.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <a href="javascript:void(0);" class="font-semibold mb-0 flex items-center">Babble Bites</a>
                                                                <span class="text-xs block text-textmuted dark:text-textmuted/50">Eddie Gibberoni</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        4 min
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">Food and Drink</span>
                                                    </td>
                                                    <td>
                                                        #45: Culinary Capers
                                                    </td>
                                                    <td>
                                                        50 mins
                                                    </td>
                                                    <td>
                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                            <i class="ri-heart-fill text-2xl leading-none text-danger"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="ti-dropdown hs-dropdown">
                                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-light ti-btn-icon ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fe fe-more-vertical"></i>
                                                            </a>
                                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Import</a></li>
                                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Export</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-top-0">
                                    <div class="flex items-center">
                                        <div> Showing 5 Entries <i class="bi bi-arrow-right ms-2 font-semibold"></i> </div>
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
                    <!-- End::Row-4 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

@endsection
