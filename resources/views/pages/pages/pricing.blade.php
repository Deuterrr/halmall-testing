
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Pricing</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Pricing</li>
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
                    <div class="sm:max-w-[75%] mx-auto">
                        <div class="p-4 pt-0 mb-4">
                            <div class="text-center">
                                <h3 class="text-primary font-semibold">Pricing</h3>
                                <h5 class="block mb-4">Plans that flex with your needs.</h5>
                                <p class="text-textmuted dark:text-textmuted/50 mb-4">Stay agile with plans that seamlessly
                                    adjust to your changing
                                    requirements, ensuring you always have the flexibility you need.</p>
                            </div>
                        </div>
                        <div>
                            <div class="grid grid-cols-12 sm:gap-x-6 mb-[3rem]">
                                <div
                                    class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                    <div class="box pricing-card pricing-card1">
                                        <div class="pricing-card-background">
                                            <img src="{{asset('build/assets/images/media/backgrounds/5.png')}}" alt=""> 
                                        </div>
                                        <div class="box-body !p-6">
                                            <div class="flex gap-3 items-center p-1">
                                                <div
                                                    class="p-2 border inline-block border-secondary/10 rounded-sm bg-secondary-transparent">
                                                    <span class="avatar avatar-md bg-secondary svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                            fill="#000000" viewBox="0 0 256 256">
                                                            <path d="M80,104V208H32a8,8,0,0,1-8-8V112a8,8,0,0,1,8-8Z"
                                                                opacity="0.2">
                                                            </path>
                                                            <path
                                                                d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z">
                                                            </path>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="text-start">
                                                    <h4 class="font-medium mb-1">Basic</h4> <span
                                                        class="mb-1 text-textmuted dark:text-textmuted/50 block">Essential
                                                        features for a magical
                                                        start</span>
                                                </div>
                                            </div>
                                            <hr class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                            <div>
                                                <h2 class="mb-0 font-bold block text-secondary dark:text-secondary">$9.99/<span
                                                        class="text-xs text-secondary font-medium ms-1">Per Month</span>
                                                </h2> <span class="text-textmuted dark:text-textmuted/50 text-sm"><span
                                                        class="text-secondary me-2 font-semibold">+20/</span>Person Per
                                                    month</span>
                                            </div>
                                            <div class="text-center my-4 pricing-barrier">
                                                <span class="opacity-60 text-xs px-2 py-1 border border-defaultborder dark:border-defaultborder/10 rounded-full">Current
                                                    Plan</span>
                                            </div>
                                            <ul class="list-unstyled pricing-body mb-4">
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Timeless Assistance
                                                        </span> <span
                                                            class="badge bg-secondary rounded-full">On-demand</span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Premium Experience </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Fortress-Level
                                                            Security </span> <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80  rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-flashlight-fill text-warning me-1"></i>Standard
                                                        </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Instant Access </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Infinite Updates </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Risk-Free Trial
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">7
                                                            Days</span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Satisfaction Guarantee
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">30
                                                            Days</span> </div>
                                                </li>
                                            </ul>
                                            <button type="button"
                                                class="ti-btn ti-btn-lg mt-4 ti-btn-soft-secondary grid w-full btn-wave waves-effect waves-light">
                                                <span class="ms-4 me-4">Schedule a Demo</span> </button>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                    <div class="box pricing-card pricing-card1">
                                        <div class="pricing-card-background">
                                            <img src="{{asset('build/assets/images/media/backgrounds/5.png')}}" alt=""> 
                                        </div>
                                        <div class="box-body !p-6">
                                            <div class="flex gap-3 items-center p-1">
                                                <div
                                                    class="p-2 border inline-block border-primary/10 rounded-sm bg-primary-transparent">
                                                    <span class="avatar avatar-md bg-primary svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                            fill="#000000" viewBox="0 0 256 256">
                                                            <path
                                                                d="M128,48v80H40.87A146.29,146.29,0,0,1,40,112V56a8,8,0,0,1,8-8Zm0,80V232s78.06-21.3,87.13-104Z"
                                                                opacity="0.2"></path>
                                                            <path
                                                                d="M208,40H48A16,16,0,0,0,32,56v56c0,52.72,25.52,84.67,46.93,102.19,23.06,18.86,46,25.27,47,25.53a8,8,0,0,0,4.2,0c1-.26,23.91-6.67,47-25.53C198.48,196.67,224,164.72,224,112V56A16,16,0,0,0,208,40ZM120,220.55a130.85,130.85,0,0,1-30.93-18.74c-21.15-17.3-34.2-39.37-39-65.81H120ZM120,120H48.23c-.15-2.63-.23-5.29-.23-8l0-56h72Zm47.4,81.42A131.31,131.31,0,0,1,136,220.53V136h69.91C201.16,162.24,188.27,184.18,167.4,201.42ZM208,112c0,2.71-.08,5.37-.23,8H136V56h72Z">
                                                            </path>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="text-start">
                                                    <h4 class="font-medium mb-1">Pro</h4> <span
                                                        class="mb-1 text-textmuted dark:text-textmuted/50 block">Essential
                                                        features for a magical start</span>
                                                </div>
                                            </div>
                                            <hr class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                            <div>
                                                <h2 class="mb-0 font-bold block text-primary dark:text-primary">$19.99/<span
                                                        class="text-xs text-primary font-medium ms-1">Per Month</span></h2>
                                                <span class="text-textmuted dark:text-textmuted/50 text-sm"><span
                                                        class="text-primary me-2 font-semibold">+20/</span>Person Per
                                                    month</span>
                                            </div>
                                            <div class="text-center my-4 pricing-barrier">
                                                <span
                                                    class="opacity-60 text-xs px-2 py-1 border border-defaultborder dark:border-defaultborder/10 rounded-full">Reccomonded</span>
                                            </div>
                                            <ul class="list-unstyled pricing-body mb-4">
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Timeless Assistance
                                                        </span> <span class="badge bg-success rounded-full">Live chat</span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Premium Experience </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Fortress-Level
                                                            Security </span> <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80  rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-flashlight-fill text-warning me-1"></i>Standard
                                                        </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Instant Access </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Infinite Updates </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Risk-Free Trial
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">7
                                                            Days</span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Satisfaction Guarantee
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">30
                                                            Days</span> </div>
                                                </li>
                                            </ul>
                                            <button type="button"
                                                class="ti-btn ti-btn-lg mt-4 ti-btn-primary grid w-full btn-wave waves-effect waves-light">
                                                <span class="ms-4 me-4">Schedule a Demo</span> </button>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                    <div class="box pricing-card pricing-card1">
                                        <div class="pricing-card-background">
                                            <img src="{{asset('build/assets/images/media/backgrounds/5.png')}}" alt=""> 
                                        </div>
                                        <div class="box-body !p-6">
                                            <div class="flex gap-3 items-center p-1">
                                                <div
                                                    class="p-2 border inline-block border-success/10 rounded-sm bg-success-transparent">
                                                    <span class="avatar avatar-md bg-success svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                            fill="#000000" viewBox="0 0 256 256">
                                                            <path
                                                                d="M209,81l-33,31,32,88-24,24-48-72-24,24v24L88,224,72,184,32,168l24-24H80l24-24L32,72,56,48l88,32,31-33A24,24,0,0,1,209,81Z"
                                                                opacity="0.2"></path>
                                                            <path
                                                                d="M185.33,114.21l29.14-27.43.17-.16a32,32,0,0,0-45.26-45.26l-.16.17L141.79,70.67l-83-30.2a8,8,0,0,0-8.39,1.86l-24,24a8,8,0,0,0,1.22,12.31l63.89,42.59L76.69,136H56a8,8,0,0,0-5.65,2.34l-24,24A8,8,0,0,0,29,175.42l36.82,14.73,14.7,36.75.06.16a8,8,0,0,0,13.18,2.47l23.87-23.88A8,8,0,0,0,120,200V179.31l14.76-14.76,42.59,63.89a8,8,0,0,0,12.31,1.22l24-24a8,8,0,0,0,1.86-8.39Zm-.07,97.23-42.59-63.89A8,8,0,0,0,136.8,144a7.09,7.09,0,0,0-.79,0,8,8,0,0,0-5.66,2.34l-24,24A8,8,0,0,0,104,176v20.69L90.93,209.76,79.43,181A8,8,0,0,0,75,176.57l-28.74-11.5L59.32,152H80a8,8,0,0,0,5.66-2.34l24-24a8,8,0,0,0-1.22-12.32L44.56,70.74l13.5-13.49,83.22,30.26a8,8,0,0,0,8.56-2l30.94-32.88A16,16,0,0,1,203.4,75.22l-32.87,30.94a8,8,0,0,0-2,8.56l30.26,83.22Z">
                                                            </path>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="text-start">
                                                    <h4 class="font-medium mb-1">Premium</h4> <span
                                                        class="mb-1 text-textmuted dark:text-textmuted/50 block">Pinnacle
                                                        excellence, VIP support.</span>
                                                </div>
                                            </div>
                                            <hr class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                            <div>
                                                <h2 class="mb-0 font-bold block text-success dark:text-success">$29.99/<span
                                                        class="text-xs text-success font-medium ms-1">Per Month</span></h2>
                                                <span class="text-textmuted dark:text-textmuted/50 text-sm"><span
                                                        class="text-success me-2 font-semibold">+20/</span>Person Per
                                                    month</span>
                                            </div>
                                            <div class="text-center my-4 pricing-barrier">
                                                <span class="opacity-60 text-xs px-2 py-1 border border-defaultborder dark:border-defaultborder/10 rounded-full">New
                                                    Plan</span>
                                            </div>
                                            <ul class="list-unstyled pricing-body mb-4">
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Timeless Assistance
                                                        </span> <span class="badge bg-warning rounded-full">24/7
                                                            Support</span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Premium Experience </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Fortress-Level
                                                            Security </span> <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                            <i class="ri-flashlight-fill text-warning me-1"></i>Turbo
                                                        </span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Instant Access </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto"> Infinite Updates </span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Risk-Free Trial
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                            Days</span> </div>
                                                </li>
                                                <li>
                                                    <div class="flex items-center"> <span
                                                            class="avatar avatar-xs svg-primary"> <i
                                                                class="ri-check-double-line text-success text-sm"></i>
                                                        </span> <span class="ms-2 my-auto flex-auto"> Satisfaction Guarantee
                                                        </span> <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                            Days</span> </div>
                                                </li>
                                            </ul>
                                            <button type="button"
                                                class="ti-btn ti-btn-lg ti-btn-soft-success mt-4 grid w-full btn-wave waves-effect waves-light">
                                                <span class="ms-4 me-4">Schedule a Demo</span> </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="sm:max-w-[75%] mx-auto">
                        <div class="grid grid-cols-12 sm:gap-x-6">
                            <div class="xl:col-span-12 col-span-12" id="convertable-pricing">
                                <div class="flex justify-center mb-6">
                                    <div class="switcher-box">
                                        <span>Monthly</span>
                                        <div class="switcher-pricing text-center">
                                            <input type="checkbox" class="pricing-toggle">
                                        </div>
                                        <span>Yearly</span>
                                    </div>
                                </div>
                                <div class="tab-content show" id="monthly1">
                                    <div class="grid grid-cols-12 gap-x-6 items-center justify-center">
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card">
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-light p-4 rounded-sm">
                                                        <h4 class="font-medium mb-1">Basic</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                    <div class="flex flex-wrap justify-center">
                                                        <h2 class="mb-0 font-bold block text-primary dark:text-primary">$9.99/
                                                        </h2>
                                                        <span class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                Month</span>
                                                    </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-secondary rounded-full">On
                                                                    Demand</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-flashlight-fill text-warning me-1"></i>New
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$29</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-outline-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card pricing-card-main hover">
                                                <span class="pricetag">Recommended</span>
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-primary-transparent p-3 rounded">
                                                        <h4 class="font-medium mb-1">Pro</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                    <div class="flex flex-wrap justify-center">
                                                        <h2 class="mb-0 font-bold block text-primary dark:text-primary ">$19.99/
                                                        </h2>
                                                        <span
                                                                class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                Month</span>
                                                    </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-success rounded-full">Live Chat</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i
                                                                        class="ri-flashlight-fill text-warning me-1"></i>Turbo
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$59</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card">
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-light p-4 rounded-sm">
                                                        <h4 class="font-medium mb-1">Premium</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                            <div class="flex flex-wrap justify-center">
                                                                <h2 class="mb-0 font-bold block text-primary dark:text-primary">$29.99/
                                                                </h2>
                                                                <span class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                        Month</span>
                                                            </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-primary rounded-full">24/7
                                                                    Support</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-flashlight-fill text-warning me-1"></i>New
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$99</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-outline-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-content" id="yearly1">
                                    <div class="grid grid-cols-12 gap-x-6 items-center justify-center">
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card">
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-light p-4 rounded-sm">
                                                        <h4 class="font-medium mb-1">Basic</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                            <div class="flex flex-wrap justify-center">
                                                                <h2 class="mb-0 font-bold block text-primary dark:text-primary">$99.99/
                                                                </h2><span
                                                                class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                Year</span>
                                                            </div>
                                                    
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-secondary rounded-full">On
                                                                    Demand</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-flashlight-fill text-warning me-1"></i>New
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$29</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-outline-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card pricing-card-main hover">
                                                <span class="pricetag">Recommended</span>
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-primary-transparent p-3 rounded">
                                                        <h4 class="font-medium mb-1">Pro</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                            <div class="flex flex-wrap justify-center">
                                                                <h2 class="mb-0 font-bold block text-primary dark:text-primary">$199.99/
                                                                </h2>
                                                                <span
                                                                        class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                        Year</span>
                                                            </div>
                                                        
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-success rounded-full">Live Chat</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i
                                                                        class="ri-flashlight-fill text-warning me-1"></i>Turbo
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$59</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="lg:col-span-12 xl:col-span-4 xxl:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                            <div class="box pricing-card">
                                                <div class="box-body !p-6 bg-white rounded-sm dark:bg-bodybg">
                                                    <div class="text-center bg-light p-4 rounded-sm">
                                                        <h4 class="font-medium mb-1">Premium</h4>
                                                        <span
                                                            class="mb-1 text-textmuted dark:text-textmuted/50 block">Next-level
                                                            tools for advanced
                                                            users</span>
                                                            <div class="flex flex-wrap justify-center">
                                                                <h2 class="mb-0 font-bold block text-primary dark:text-primary">$299.99/
                                                                </h2>
                                                                <span
                                                                        class="text-xs text-dark dark:text-defaulttextcolor/80 font-medium  ms-1 mt-auto mb-2">Price Per
                                                                        Year</span>
                                                            </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <ul class="list-unstyled pricing-body">
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Unicorn Support
                                                                </span>
                                                                <span class="badge bg-primary rounded-full">24/7
                                                                    Support</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Teleportation Technology
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Gravity-Defying Speed
                                                                </span>
                                                                <span
                                                                    class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-full border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-flashlight-fill text-warning me-1"></i>New
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Quantum Leap Security
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto">
                                                                    Infinite Updates
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Free Trial
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">14
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs svg-success">
                                                                    <i class="ti ti-check text-success text-lg"></i>
                                                                </span>
                                                                <span class="ms-2 my-auto flex-auto">
                                                                    Money-Back Guarantee
                                                                </span>
                                                                <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-xs font-medium">60
                                                                    Days</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <div class="">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[13px] font-medium">Vat Tax</span> <span
                                                                class="text-base font-medium">$10</span>
                                                        </div>
                                                        <div class="flex items-center justify-between"> <span
                                                                class="text-[13px] font-medium">Total</span> <span
                                                                class="text-[1.5rem] font-medium text-primary">$99</span>
                                                        </div>
                                                    </div>
                                                    <hr
                                                        class="border-t border-defaultborder dark:border-defaultborder/10 my-4">
                                                    <button type="button"
                                                        class="ti-btn ti-btn-lg ti-btn-outline-primary grid w-full btn-wave">
                                                        <span class="ms-4 me-4">Start Today</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="grid grid-cols-12 sm:gap-x-6 justify-center">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="text-center my-5">
                                <div class="text-center mb-5 mt-4 flex justify-center">
                                    <nav class="-mb-0.5 flex justify-center bg-white dark:bg-bodybg p-2 rounded-full !m-0 border border-defaultborder dark:border-defaultborder/10 shadow-sm space-x-6 rtl:space-x-reverse"
                                        aria-label="Tabs" role="tablist"> <button type="button"
                                            class="hs-tab-active:font-semibold hs-tab-active:bg-primary hs-tab-active:text-white py-1 px-4 !rounded-full inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor hover:text-primary dark:text-[#8c9097] dark:text-white/50 active"
                                            id="pills-monthly" data-hs-tab="#pills-monthly1" aria-controls="pills-monthly1">
                                            Monthly </button> <button type="button"
                                            class="hs-tab-active:font-semibold !m-0 hs-tab-active:bg-primary hs-tab-active:text-white py-1 px-4 !rounded-full inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor hover:text-primary dark:text-[#8c9097] dark:text-white/50"
                                            id="pills-yearly" data-hs-tab="#pills-yearly1" aria-controls="pills-yearly1">
                                            Yearly </button> </nav>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane show active p-0 border-0" id="pills-monthly1" role="tabpanel" aria-labelledby="pills-monthly">
                                    <div class="grid grid-cols-12 gap-x-6">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-primary-transparent p-3 rounded border border-primary/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-primary-transparent svg-primary avatar-rounded border border-primary/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M243.31,136,144,36.69A15.86,15.86,0,0,0,132.69,32H40a8,8,0,0,0-8,8v92.69A15.86,15.86,0,0,0,36.69,144L136,243.31a16,16,0,0,0,22.63,0l84.68-84.68a16,16,0,0,0,0-22.63Zm-96,96L48,132.69V48h84.69L232,147.31ZM96,84A12,12,0,1,1,84,72,12,12,0,0,1,96,84Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p
                                                                            class="h5 mb-0 font-semibold text-primary dark:text-primary text-center">
                                                                            Starter
                                                                        </p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $9.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            month</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-primary w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-secondary rounded-full">Upto
                                                                            5</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">3 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-secondary-transparent p-3 rounded border border-secondary/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-secondary-transparent svg-secondary avatar-rounded border border-secondary/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M235.58,128.84,160,91.06V48a32,32,0,0,0-64,0V91.06L20.42,128.84A8,8,0,0,0,16,136v32a8,8,0,0,0,9.57,7.84L96,161.76v18.93L82.34,194.34A8,8,0,0,0,80,200v32a8,8,0,0,0,11,7.43l37-14.81,37,14.81A8,8,0,0,0,176,232V200a8,8,0,0,0-2.34-5.66L160,180.69V161.76l70.43,14.08A8,8,0,0,0,240,168V136A8,8,0,0,0,235.58,128.84ZM224,158.24l-70.43-14.08A8,8,0,0,0,144,152v32a8,8,0,0,0,2.34,5.66L160,203.31v16.87l-29-11.61a8,8,0,0,0-5.94,0L96,220.18V203.31l13.66-13.65A8,8,0,0,0,112,184V152a8,8,0,0,0-9.57-7.84L32,158.24v-17.3l75.58-37.78A8,8,0,0,0,112,96V48a16,16,0,0,1,32,0V96a8,8,0,0,0,4.42,7.16L224,140.94Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold dark:text-secondary text-secondary">
                                                                            Growth Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $29.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            month</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-secondary w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-success rounded-full">Upto
                                                                            10</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">12 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-success-transparent p-3 rounded border border-success/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-success-transparent svg-success avatar-rounded border border-success/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M246,98.73l-56-64A8,8,0,0,0,184,32H72a8,8,0,0,0-6,2.73l-56,64a8,8,0,0,0,.17,10.73l112,120a8,8,0,0,0,11.7,0l112-120A8,8,0,0,0,246,98.73ZM222.37,96H180L144,48h36.37ZM74.58,112l30.13,75.33L34.41,112Zm89.6,0L128,202.46,91.82,112ZM96,96l32-42.67L160,96Zm85.42,16h40.17l-70.3,75.33ZM75.63,48H112L76,96H33.63Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold dark:text-success text-success">Pro
                                                                            Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $49.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            month</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-success w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-info rounded-full">Upto
                                                                            25</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">6 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-info-transparent p-3 rounded border border-info/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-info-transparent svg-info avatar-rounded border border-info/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M254.3,107.91,228.78,56.85a16,16,0,0,0-21.47-7.15L182.44,62.13,130.05,48.27a8.14,8.14,0,0,0-4.1,0L73.56,62.13,48.69,49.7a16,16,0,0,0-21.47,7.15L1.7,107.9a16,16,0,0,0,7.15,21.47l27,13.51,55.49,39.63a8.06,8.06,0,0,0,2.71,1.25l64,16a8,8,0,0,0,7.6-2.1l55.07-55.08,26.42-13.21a16,16,0,0,0,7.15-21.46Zm-54.89,33.37L165,113.72a8,8,0,0,0-10.68.61C136.51,132.27,116.66,130,104,122L147.24,80h31.81l27.21,54.41ZM41.53,64,62,74.22,36.43,125.27,16,115.06Zm116,119.13L99.42,168.61l-49.2-35.14,28-56L128,64.28l9.8,2.59-45,43.68-.08.09a16,16,0,0,0,2.72,24.81c20.56,13.13,45.37,11,64.91-5L188,152.66Zm62-57.87-25.52-51L214.47,64,240,115.06Zm-87.75,92.67a8,8,0,0,1-7.75,6.06,8.13,8.13,0,0,1-1.95-.24L80.41,213.33a7.89,7.89,0,0,1-2.71-1.25L51.35,193.26a8,8,0,0,1,9.3-13l25.11,17.94L126,208.24A8,8,0,0,1,131.82,217.94Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold dark:text-info text-info">Business
                                                                            Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $99.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            month</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-info w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-primary rounded-full">Upto
                                                                            50</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">12 %</span>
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
                                <div class="tab-pane p-0 border-0 hidden" id="pills-yearly1" role="tabpanel" aria-labelledby="pills-yearly">
                                    <div class="grid grid-cols-12 gap-x-6">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-primary-transparent p-3 rounded border border-primary/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-primary-transparent svg-primary avatar-rounded border border-primary/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M243.31,136,144,36.69A15.86,15.86,0,0,0,132.69,32H40a8,8,0,0,0-8,8v92.69A15.86,15.86,0,0,0,36.69,144L136,243.31a16,16,0,0,0,22.63,0l84.68-84.68a16,16,0,0,0,0-22.63Zm-96,96L48,132.69V48h84.69L232,147.31ZM96,84A12,12,0,1,1,84,72,12,12,0,0,1,96,84Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p
                                                                            class="h5 mb-0 font-semibold text-primary dark:text-primary text-center">
                                                                            Starter
                                                                        </p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $19.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            Year</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-primary w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-secondary rounded-full">Upto
                                                                            5</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">3 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-secondary-transparent p-3 rounded border border-secondary/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-secondary-transparent svg-secondary avatar-rounded border border-secondary/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M235.58,128.84,160,91.06V48a32,32,0,0,0-64,0V91.06L20.42,128.84A8,8,0,0,0,16,136v32a8,8,0,0,0,9.57,7.84L96,161.76v18.93L82.34,194.34A8,8,0,0,0,80,200v32a8,8,0,0,0,11,7.43l37-14.81,37,14.81A8,8,0,0,0,176,232V200a8,8,0,0,0-2.34-5.66L160,180.69V161.76l70.43,14.08A8,8,0,0,0,240,168V136A8,8,0,0,0,235.58,128.84ZM224,158.24l-70.43-14.08A8,8,0,0,0,144,152v32a8,8,0,0,0,2.34,5.66L160,203.31v16.87l-29-11.61a8,8,0,0,0-5.94,0L96,220.18V203.31l13.66-13.65A8,8,0,0,0,112,184V152a8,8,0,0,0-9.57-7.84L32,158.24v-17.3l75.58-37.78A8,8,0,0,0,112,96V48a16,16,0,0,1,32,0V96a8,8,0,0,0,4.42,7.16L224,140.94Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold text-secondary dark:text-secondary">
                                                                            Growth Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $49.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            Year</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-secondary w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">1</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-success rounded-full">Upto
                                                                            10</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">12 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-success-transparent p-3 rounded border border-success/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-success-transparent svg-success avatar-rounded border border-success/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M246,98.73l-56-64A8,8,0,0,0,184,32H72a8,8,0,0,0-6,2.73l-56,64a8,8,0,0,0,.17,10.73l112,120a8,8,0,0,0,11.7,0l112-120A8,8,0,0,0,246,98.73ZM222.37,96H180L144,48h36.37ZM74.58,112l30.13,75.33L34.41,112Zm89.6,0L128,202.46,91.82,112ZM96,96l32-42.67L160,96Zm85.42,16h40.17l-70.3,75.33ZM75.63,48H112L76,96H33.63Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold text-success dark:text-success">Pro
                                                                            Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $79.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            Year</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-success w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-info rounded-full">Upto
                                                                            25</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">6 %</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body p-0">
                                                    <div class="grid grid-cols-12 gap-x-6">
                                                        <div class="xl:col-span-6 col-span-12 border-e border-defaultborder dark:border-defaultborder/10">
                                                            <div class="p-3 pe-2">
                                                                <div
                                                                    class="bg-info-transparent p-3 rounded border border-info/10">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <span
                                                                            class="avatar avatar-md bg-info-transparent svg-info avatar-rounded border border-info/50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="32" height="32" fill="#000000"
                                                                                viewBox="0 0 256 256">
                                                                                <path
                                                                                    d="M254.3,107.91,228.78,56.85a16,16,0,0,0-21.47-7.15L182.44,62.13,130.05,48.27a8.14,8.14,0,0,0-4.1,0L73.56,62.13,48.69,49.7a16,16,0,0,0-21.47,7.15L1.7,107.9a16,16,0,0,0,7.15,21.47l27,13.51,55.49,39.63a8.06,8.06,0,0,0,2.71,1.25l64,16a8,8,0,0,0,7.6-2.1l55.07-55.08,26.42-13.21a16,16,0,0,0,7.15-21.46Zm-54.89,33.37L165,113.72a8,8,0,0,0-10.68.61C136.51,132.27,116.66,130,104,122L147.24,80h31.81l27.21,54.41ZM41.53,64,62,74.22,36.43,125.27,16,115.06Zm116,119.13L99.42,168.61l-49.2-35.14,28-56L128,64.28l9.8,2.59-45,43.68-.08.09a16,16,0,0,0,2.72,24.81c20.56,13.13,45.37,11,64.91-5L188,152.66Zm62-57.87-25.52-51L214.47,64,240,115.06Zm-87.75,92.67a8,8,0,0,1-7.75,6.06,8.13,8.13,0,0,1-1.95-.24L80.41,213.33a7.89,7.89,0,0,1-2.71-1.25L51.35,193.26a8,8,0,0,1,9.3-13l25.11,17.94L126,208.24A8,8,0,0,1,131.82,217.94Z">
                                                                                </path>
                                                                            </svg>
                                                                        </span>
                                                                        <p class="h5 mb-0 font-semibold text-info dark:text-info">Business
                                                                            Plan</p>
                                                                    </div>
                                                                    <span
                                                                        class="text-[13px] mt-2 text-textmuted dark:text-textmuted/50 block text-center">Starter
                                                                        Plan</span>
                                                                    <p class="h4 mb-4 mt-2 font-semibold text-center">
                                                                        $129.99<span class="text-[13px] opacity-50 ms-1">/
                                                                            Year</span></p>
                                                                    <button type="button" class="ti-btn ti-btn-info w-full">Sign Up</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="py-4 ps-2 pe-6">
                                                                <div class="text-center">
                                                                    <span class="text-lg font-semibold text-center">Plan
                                                                        Features</span>
                                                                    <div class="flex items-center text-start mb-2 mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Drag and Drop Builder :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            No of Pages :
                                                                        </span>
                                                                        <span class="">Unlimited</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Search Functionality :
                                                                        </span>
                                                                        <span class="badge bg-primary rounded-full">Upto
                                                                            50</span>
                                                                    </div>
                                                                    <div class="flex items-center text-start mt-3 mb-2">
                                                                        <i class="fe fe-check-circle text-success"></i>
                                                                        <span class="ms-2 my-auto flex-auto">
                                                                            Custom Forms :
                                                                        </span>
                                                                        <span class="">12 %</span>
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
                    </div>
                    <!-- End:: row-3 -->

@endsection

@section('scripts')
	
        <!-- Pricing JS -->
        @vite('resources/assets/js/pricing.js')

@endsection
