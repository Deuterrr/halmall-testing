
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Social Media</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Social Media</li>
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
                        <div class="xxl:col-span-7 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Instagram</span>
                                                    <h3 class="font-semibold mb-0">121K</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-pinkmain svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="128" r="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="16"/><rect x="32" y="32" width="192" height="192" rx="48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><circle cx="180" cy="76" r="12"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Followers</span>
                                                <span class="text-success  inline-flex items-center "><i class="ti ti-arrow-up me-1"></i>1.5%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Linked In</span>
                                                    <h3 class="font-semibold mb-0">96.8K</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-info svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><rect x="32" y="32" width="192" height="192" rx="8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="120" y1="112" x2="120" y2="176" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="88" y1="112" x2="88" y2="176" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M120,140a28,28,0,0,1,56,0v36" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><circle cx="88" cy="84" r="12"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Followers</span>
                                                <span class="text-danger  inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>15.45%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Facebook</span>
                                                    <h3 class="font-semibold mb-0">1.3M</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-primary svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="128" r="96" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M168,88H152a24,24,0,0,0-24,24V224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="96" y1="144" x2="160" y2="144" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Followers</span>
                                                <span class="text-success  inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>3.64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Twitch</span>
                                                    <h3 class="font-semibold mb-0">876K</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-purplemain svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M165.1,200H120L72,240V200H48a8,8,0,0,1-8-8V48a8,8,0,0,1,8-8H208a8,8,0,0,1,8,8V156.25a8,8,0,0,1-2.88,6.15l-42.89,35.75A8.05,8.05,0,0,1,165.1,200Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="168" y1="88" x2="168" y2="136" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="120" y1="88" x2="120" y2="136" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Followers</span>
                                                <span class="text-success inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>8.15%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Twitter</span>
                                                    <h3 class="font-semibold mb-0">2.1K</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-dark svg-white dark:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="invert-1 dark:fill-dark" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><polygon points="48 40 96 40 208 216 160 216 48 40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="113.88" y1="143.53" x2="48" y2="216" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="208" y1="40" x2="142.12" y2="112.47" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Followers</span>
                                                <span class="text-success inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>6.75%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start justify-between mb-2">
                                                <div>
                                                    <span class="block mb-2">Youtube</span>
                                                    <h3 class="font-semibold mb-0">876K</h3>
                                                </div>
                                                <span class="avatar avatar-md avatar-rounded bg-danger svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><polygon points="160 128 112 96 112 160 160 128" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M24,128c0,29.91,3.07,47.45,5.41,56.47A16,16,0,0,0,39,195.42C72.52,208.35,128,208,128,208s55.48.35,89-12.58a16,16,0,0,0,9.63-10.95c2.34-9,5.41-26.56,5.41-56.47s-3.07-47.45-5.41-56.47a16,16,0,0,0-9.63-11C183.48,47.65,128,48,128,48s-55.48-.35-89,12.58a16,16,0,0,0-9.63,11C27.07,80.54,24,98.09,24,128Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-textmuted dark:text-textmuted/50">Subscribers</span>
                                                <span class="text-danger inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>18.91%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box overflow-hidden shadow-none">
                                        <div class="box-body p-0">
                                            <div class="p-4">
                                                <div class="flex items-center justify-between">
                                                    <div class="mb-3">
                                                        <span class="block font-medium text-[15px]">Engaged Users</span>
                                                    </div>
                                                    <div>
                                                        <span class="avatar bg-primary-transparent">
                                                            <i class="ri-group-line text-xl"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-0">
                                                        <span class="text-2xl font-medium">14,252</span>
                                                    </p>
                                                    <span class="text-textmuted dark:text-textmuted/50">0.9% increased today</span>
                                                </div>
                                            </div>
                                            <div id="engaged"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box overflow-hidden shadow-none">
                                        <div class="box-body p-0">
                                            <div class="p-4">
                                                <div class="flex items-center justify-between">
                                                    <div class="mb-3">
                                                        <span class="block font-medium text-[15px]">Page Impressions</span>
                                                    </div>
                                                    <div>
                                                        <span class="avatar bg-secondary-transparent">
                                                            <i class="ri-article-line text-xl"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-0">
                                                        <span class="text-2xl font-medium">5,14,252</span>
                                                    </p>
                                                    <span class="text-textmuted dark:text-textmuted/50">0.9% increased today</span>
                                                </div>
                                            </div>
                                            <div id="impressions"></div>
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
                                        Suggestions
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled social-suggestions-list">
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Socrates Itumay</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">3 Mutual Friends</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Ryan Gercia</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">1 Mutual Friend</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Prax Bhav</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">2 Mutual Friends</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Jackie Chen</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">12 Mutual Friends</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Samantha Sam</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">6 Mutual Friends</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block">Robert Lewis</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block">8 Mutual Friends</span>
                                                </div>
                                                <div>
                                                    <button aria-label="buton" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-light border"><i class="ri-user-add-line"></i></button>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Audience Report
                                    </div>  
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-4">
                                        <div class="xl:col-span-4 col-span-12">
                                            <div class="p-4 text-dark dark:text-defaulttextcolor/80 rounded-sm border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center justify-between flex-wrap gap-2">
                                                    <div>
                                                        <span class="block mb-1">Followers</span>
                                                        <h5 class="font-semibold leading-none mb-0">2.56M<span class="text-success font-semibold text-[13px] ms-2 inline-flex items-center">0.64%<i class="ri-arrow-up-s-line ms-1"></i></span></h5>
                                                    </div>
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-md bg-light text-primary border border-defaultborder dark:border-defaultborder/10">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M32,104H80a0,0,0,0,1,0,0V208a0,0,0,0,1,0,0H32a8,8,0,0,1-8-8V112A8,8,0,0,1,32,104Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M80,104l40-80a32,32,0,0,1,32,32V80h64a16,16,0,0,1,15.87,18l-12,96A16,16,0,0,1,204,208H80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                            <div class="p-4 text-dark dark:text-defaulttextcolor/80 rounded-sm  border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center justify-between flex-wrap gap-2">
                                                    <div>
                                                        <span class="block mb-1">Amount Spent</span>
                                                        <h5 class="font-semibold leading-none mb-0">$14,642<span class="text-success font-semibold text-[13px] ms-2 inline-flex items-center">0.64%<i class="ri-arrow-up-s-line ms-1"></i></span></h5>
                                                    </div>
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-md bg-light text-secondary border border-defaultborder dark:border-defaultborder/10">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><line x1="128" y1="24" x2="128" y2="48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="128" y1="208" x2="128" y2="232" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M184,88a40,40,0,0,0-40-40H112a40,40,0,0,0,0,80h40a40,40,0,0,1,0,80H104a40,40,0,0,1-40-40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                            <div class="p-4 text-dark dark:text-defaulttextcolor/80 rounded-sm  border border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center justify-between flex-wrap gap-2">
                                                    <div>
                                                        <span class="block mb-1">Reach</span>
                                                        <h5 class="font-semibold leading-none mb-0">12,326<span class="text-danger font-semibold text-[13px] ms-2 inline-flex items-center">5.31%<i class="ri-arrow-down-s-line ms-1"></i></span></h5>
                                                    </div>
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-md bg-light text-success border border-defaultborder dark:border-defaultborder/10">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="96" r="64" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M32,216c19.37-33.47,54.55-56,96-56s76.63,22.53,96,56" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="audience-report"></div>                                
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Requests
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled social-requests-list">
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-primary-transparent p-1">
                                                        SI
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Socrates Itumay</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sent you a request from <span class="font-semibold text-pinkmain">Instagram</span></span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown">
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li>
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-secondary-transparent p-1">
                                                        RG
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Ryan Gercia</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Followed you on <span class="font-semibold text-info">Twitter</span></span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li> 
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-success-transparent p-1">
                                                        PB
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Prax Bhav</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sent you a connection request on <span class="text-tealmain font-semibold">LinkedIn</span></span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li> 
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-warning-transparent p-1">
                                                        JC
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Jackie Chen</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Followed you on <span class="font-semibold"></span>Twitter</span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li> 
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-info-transparent p-1">
                                                        SS
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Samantha Sam</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Requested to follow you on Instagram</span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li> 
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-danger-transparent p-1">
                                                        RL
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="font-semibold block mb-0">Robert Lewis</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Followed you on Twitter</span>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"> <i class="ri-more-2-fill"></i> </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item !text-success" href="javascript:void(0);"><i class="ri-check-line me-2 leading-none align-middle"></i>Accept</a></li> 
                                                        <li><a class="ti-dropdown-item !text-danger" href="javascript:void(0);"><i class="ri-close-line me-2 leading-none align-middle"></i>Reject</a></li> 
                                                    </ul> 
                                                </div>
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
                                <div class="box-header">
                                    <div class="box-title">
                                        Audience Reached
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div id="audience-reached" class="p-3"></div>
                                    <div class="border-t !border-t-defaultborder dark:!border-t-defaultborder/10">
                                        <ul class="ti-list-group list-group-flush top-categories border-0">
                                            <li class="ti-list-group-item">
                                                <div class="flex items-center justify-between">
                                                    <div class="leading-none">
                                                        <div class="font-semibold mb-1">Male</div>
                                                        <div><span class="text-textmuted dark:text-textmuted/50 text-[13px]">Increased by <span class="text-success font-medium ms-1  inline-flex items-center">0.64%<i class="ti ti-trending-up ms-1"></i></span></span></div>
                                                    </div>
                                                    <div class="leading-none text-end">
                                                        <span class="block font-semibold h6 mb-0">1,200</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="ti-list-group-item rounded">
                                                <div class="flex items-center justify-between">
                                                    <div class="leading-none">
                                                        <div class="font-semibold mb-1">Female</div>
                                                        <div><span class="text-textmuted dark:text-textmuted/50 text-[13px]">Decreased by <span class="text-danger font-medium ms-1  inline-flex items-center">2.75%<i class="ti ti-trending-down ms-1"></i></span></span></div>
                                                    </div>
                                                    <div class="leading-none text-end">
                                                        <span class="block font-semibold h6 mb-0">750</span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Social Media Performance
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
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Platform</th>
                                                    <th scope="col">Likes</th>
                                                    <th scope="col">Comments</th>
                                                    <th scope="col">Shares</th>
                                                    <th scope="col">Impressions</th>
                                                    <th scope="col">Engaged (%)</th>
                                                    <th scope="col">Followers</th>
                                                    <th scope="col">Following</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        2024-02-15
                                                    </td>
                                                    <td>
                                                    <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-sm bg-danger-transparent">
                                                                <i class="ri-youtube-fill text-base"></i>
                                                            </span>
                                                            <span class="font-medium">Youtube</span>
                                                    </div>
                                                    </td>
                                                    <td>
                                                        150
                                                    </td>
                                                    <td>
                                                        25
                                                    </td>
                                                    <td>
                                                        50
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">10,000</span>
                                                    </td>
                                                    <td>
                                                        3.5%
                                                    </td>
                                                    <td>
                                                        458
                                                    </td>
                                                    <td>
                                                        256
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        2024-02-14
                                                    </td>
                                                    <td>
                                                    <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-sm bg-dark-transparent dark:!bg-[rgba(240,245,248,0.15)]">
                                                                <i class="ri-twitter-x-fill text-base dark:text-white"></i>
                                                            </span>
                                                            <span class="font-medium">Twitter</span>
                                                    </div>
                                                    </td>   
                                                    <td>
                                                        200
                                                    </td>
                                                    <td>
                                                        30
                                                    </td>
                                                    <td>
                                                        70
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">15,000</span>
                                                    </td>
                                                    <td>
                                                        4.2%
                                                    </td>
                                                    <td>
                                                        565
                                                    </td>
                                                    <td>
                                                        355
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        2024-02-13
                                                    </td>
                                                    <td>
                                                    <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-sm bg-info-transparent">
                                                                <i class="ri-messenger-fill text-base"></i>
                                                            </span>
                                                            <span class="font-medium">Facebook</span>
                                                    </div>
                                                    </td>
                                                    <td>
                                                        300
                                                    </td>
                                                    <td>
                                                        40
                                                    </td>
                                                    <td>
                                                        90
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">20,000</span>
                                                    </td>
                                                    <td>
                                                        5.0%
                                                    </td>
                                                    <td>
                                                        458
                                                    </td>
                                                    <td>
                                                        956
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        2024-02-12
                                                    </td>
                                                    <td>
                                                    <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-sm bg-pink-transparent">
                                                                <i class="ri-instagram-fill text-base"></i>
                                                            </span>
                                                            <span class="font-medium">Instagram</span>
                                                    </div>
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                    <td>
                                                        20
                                                    </td>
                                                    <td>
                                                        30
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-orange-transparent">8,000</span>
                                                    </td>
                                                    <td>
                                                        2.1%
                                                    </td>
                                                    <td>
                                                        458
                                                    </td>
                                                    <td>
                                                        256
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        2024-02-11
                                                    </td>
                                                    <td>
                                                    <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-sm bg-primary-transparent">
                                                                <i class="ri-linkedin-box-line text-base"></i>
                                                            </span>
                                                            <span class="font-medium">LinkedIn</span>
                                                    </div>
                                                    </td>
                                                    <td>
                                                        120
                                                    </td>
                                                    <td>
                                                        15
                                                    </td>
                                                    <td>
                                                        40
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent">12,000</span>
                                                    </td>
                                                    <td>
                                                        3.0%
                                                    </td>
                                                    <td>
                                                        856
                                                    </td>
                                                    <td>
                                                        295
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>    
                                    </div>
                                </div>
                                <div class="box-footer border-top-0">
                                    <div class="flex items-center">
                                        <div> Showing 5 Entries <i class="bi bi-arrow-right ms-2 font-medium"></i> </div>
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
                    <!-- End:: row-3 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- HRM Dashboard JS -->
        @vite('resources/assets/js/social-dashboard.js')

@endsection
