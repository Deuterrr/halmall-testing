
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Medical</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Medical</li>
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
                        <div class="xxl:col-span-4 col-span-12">
                            <div class="box overflow-hidden medical-main-card">
                                <div class="medical-main-card-background">
                                    <img src="{{asset('build/assets/images/media/backgrounds/4.png')}}" alt=""> 
                                </div>
                                <div class="box-body p-6">
                                    <div class="grid grid-cols-12 sm:gap-x-6 justify-between">
                                        <div class="xxl:col-span-9 col-span-12">
                                            <h4 class="!font-semibold text-fixed-white mb-2">Personalized Care Alerts</h4>
                                            <span class="text-sm block mb-5 text-fixed-white opacity-70">Unlock detailed, actionable reports on patient well-being, facilitating informed decision-making for optimized care.</span>
                                            <button type="button" class="ti-btn ti-btn-success ti-btn-w-md brn-wave mt-2">Book Appointment <i class="ti ti-arrow-narrow-right ms-1"></i></button>
                                        </div>
                                        <div class="xxl:col-span-3 col-span-12">
                                            <img src="{{asset('build/assets/images/media/backgrounds/3.png')}}" class="medical-img img-fluid xxl:block hidden" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-primary-transparent">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="84" cy="108" r="52" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M10.23,200a88,88,0,0,1,147.54,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M172,160a87.93,87.93,0,0,1,73.77,40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M152.69,59.7A52,52,0,1,1,172,160" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <h3 class="font-semibold mb-0">256</h3>
                                                    <span class="">Total Patients</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Today</span>
                                                    <span class="badge bg-success-transparent inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>4.97%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-secondary-transparent">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="208" cy="160" r="12"/><circle cx="208" cy="160" r="32" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M104,144v48a40,40,0,0,0,40,40h24a40,40,0,0,0,40-40h0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M136,40h24V87.17c0,30.77-24.48,56.43-55.26,56.83A56,56,0,0,1,48,88V40H72" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <h3 class="font-semibold mb-0">4,026</h3>
                                                    <span class="">Total Doctors</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Today</span>
                                                    <span class="badge bg-danger-transparent inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>+0.40%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-success-transparent">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="120" r="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><rect x="40" y="40" width="176" height="176" rx="8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M57.78,216a72,72,0,0,1,140.44,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <h3 class="font-semibold mb-0">148</h3>
                                                    <span class="">Total Appointments</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Today</span>
                                                    <span class="badge bg-success-transparent inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>16.34%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-info-transparent">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><line x1="128" y1="40" x2="128" y2="224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="160" y1="72" x2="184" y2="72" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="160" y1="104" x2="184" y2="104" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="72" y1="72" x2="96" y2="72" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="72" y1="104" x2="96" y2="104" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M48,40H208a8,8,0,0,1,8,8V200a0,0,0,0,1,0,0H40a0,0,0,0,1,0,0V48a8,8,0,0,1,8-8Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="40" y1="200" x2="40" y2="224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="216" y1="200" x2="216" y2="224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <h3 class="font-semibold mb-0">116</h3>
                                                    <span class="">Available Rooms</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Today</span>
                                                    <span class="badge bg-success-transparent inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>0.21%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Available Treatments
                                    </div>
                                </div>
                                <div class="box-body p-6">
                                    <div class="grid grid-cols-12 gap-y-3 sm:gap-x-4">
                                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 text-center">
                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-wave border-0 p-4 leading-none rounded">
                                                <i class="ti ti-heartbeat text-[22px]"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="block pt-3 font-medium text-xs break-all">Cardiology</a>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 text-center">
                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-soft-secondary btn-wave border-0 p-4 leading-none rounded">
                                                <i class="ti ti-baby-carriage text-[22px]"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="block pt-3 font-medium text-xs break-all">Pediatrics</a>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 text-center">
                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-soft-success btn-wave border-0 p-4 leading-none rounded">
                                                <i class="ti ti-bone text-[22px]"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="block pt-3 font-medium text-xs break-all">Orthopedic</a>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 text-center">
                                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-soft-info btn-wave border-0 p-4 leading-none rounded">
                                                <i class="bi bi-three-dots text-[22px]"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="block pt-3 font-medium text-xs break-all">More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Patients Analysis
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div id="patients-analysis"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Available Doctors
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled available-doctors-list">
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/1.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Smith
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Cardiology</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        14 Appointments
                                                    </span>
                                                    <span class="font-medium">10:00AM - 6:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/2.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Johnson
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Orthopedics</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        18 Appointments
                                                    </span>
                                                    <span class="font-medium">2:00PM - 4:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/3.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Davis
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Dermatology</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        16 Appointments
                                                    </span>
                                                    <span class="font-medium">12:00AM - 2:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/4.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Miller
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Neurology</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        22 Appointments
                                                    </span>
                                                    <span class="font-medium">4:00PM - 6:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/5.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Anderson
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Ophthalmology</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        27 Appointments
                                                    </span>
                                                    <span class="font-medium">11:00AM - 2:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/faces/doctors/6.jpg')}}" alt="">
                                                    </span>
                                                </div> 
                                                <div class="flex-auto">
                                                    <span class="block font-semibold leading-none">
                                                        Dr. Martinez
                                                    </span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Gastroenterology</span>
                                                </div>   
                                                <div class="text-end">
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">
                                                        10 Appointments
                                                    </span>
                                                    <span class="font-medium">11:00AM - 4:00PM</span>
                                                </div>                                        
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">
                                        Patients Overview
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div id="patients-overview"></div>
                                    <div class="border-t border-defaultborder dark:border-defaultborder/10">
                                        <ul class="ti-list-group list-group-flush top-categories !border-0">
                                            <li class="ti-list-group-item">
                                                <div class="flex items-center justify-between">
                                                    <div class="leading-none">
                                                        <div class="font-semibold mb-1">Male</div>
                                                        <div><span class="text-textmuted dark:text-textmuted/50 text-[13px]">Increased by <span class="text-success font-medium ms-1 inline-flex items-center">0.64%<i class="ti ti-trending-up ms-1"></i></span></span></div>
                                                    </div>
                                                    <div class="leading-none text-end">
                                                        <span class="block !font-semibold h6 mb-0">1,200</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="ti-list-group-item">
                                                <div class="flex items-center justify-between">
                                                    <div class="leading-none">
                                                        <div class="font-semibold mb-1">Female</div>
                                                        <div><span class="text-textmuted dark:text-textmuted/50 text-[13px]">Decreased by <span class="text-danger font-medium ms-1 inline-flex items-center">2.75%<i class="ti ti-trending-down ms-1"></i></span></span></div>
                                                    </div>
                                                    <div class="leading-none text-end">
                                                        <span class="block !font-semibold h6 mb-0">750</span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">
                                        Doctors List
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Doctor</th>
                                                    <th scope="col">Qualification</th>
                                                    <th scope="col">Experience</th>
                                                    <th scope="col">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/1.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr. Smith
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Cardiology</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>MBBS</td>
                                                    <td>4 yrs Exp</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/2.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr. Johnson
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Orthopedics</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>MBBS, MD</td>
                                                    <td>6 yrs Exp</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/3.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr.L.Rickie Smtih
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Orthopedics</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>DO</td>
                                                    <td>6 yrs Exp</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/4.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr.M.Angle
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Gynecologist</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>MBBS, Ph.D</td>
                                                    <td>10 yrs Exp</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/5.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr.S.Mary
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Neurosurgeon</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>MBBS, MD</td>
                                                    <td>3 yrs Exp</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center gap-2">
                                                            <img src="{{asset('build/assets/images/faces/doctors/6.jpg')}}" alt="" class="avatar avatar-sm avatar-rounded">
                                                            <div class="">
                                                                <span class="block font-semibold leading-none">
                                                                    Dr.T.Laytoya Thoma
                                                                </span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Dermatologists</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0">MD-PhD</td>
                                                    <td class="border-bottom-0">5 yrs Exp</td>
                                                    <td class="border-bottom-0">
                                                        <div class="ti-btn-list">
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-eye align-middle"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-success"><i class="ti ti-pencil align-middle"></i></a>
                                                        </div>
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
                                <div class="box-header">
                                    <div class="box-title">
                                        Top Departments
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div id="top-departments"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Upcoming Appointments
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="upcoming-shedule">
                                        <ul class="nav nav-pills mb-2 justify-between flex flex-wrap gap-1" role="tablist">
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#sun_tab" class="nav-link sh-link text-center b" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                                                    <p class="sh-dt mb-0">25</p>
                                                    <span class="sh-day">Mon</span>
                                                </a>
                                            </li>
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#mon_tab" class="nav-link sh-link text-center b" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                                                    <p class="sh-dt mb-0">26</p>
                                                    <span class="sh-day">Tue</span>
                                                </a>
                                            </li>
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#tue_tab" class="nav-link sh-link text-center b active" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                                                    <p class="sh-dt mb-0">27</p>
                                                    <span class="sh-day">Wed</span>
                                                </a>
                                            </li>
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#wed_tab" class="nav-link sh-link text-center b" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                                                    <p class="sh-dt mb-0">28</p>
                                                    <span class="sh-day">Thu</span>
                                                </a>
                                            </li>
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#thu_tab" class="nav-link sh-link text-center b" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                                                    <p class="sh-dt mb-0">29</p>
                                                    <span class="sh-day">Fri</span>
                                                </a>
                                            </li>
                                            <li class="nav-item font-medium mb-3" role="presentation">
                                                <a data-hs-tab="#fri_tab" class="nav-link sh-link text-center b" data-bs-toggle="tab" aria-selected="true" role="tab">
                                                    <p class="sh-dt mb-0">30</p>
                                                    <span class="sh-day">Sat</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="">
                                            <div class="tab-pane p-0 border-0 hidden" id="sun_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Post-Surgery Follow-up Appointment</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Orthopedics</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>09:35</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>10:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Asthma Management Consultation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Pulmonology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>12:20</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>13:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Vision Check-up</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Ophthalmology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>15:40</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Pre-natal Check-up</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Obstetrics</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:45</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>17:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Mental Health Counseling</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Psychiatry</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:10</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:30</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane p-0 border-0 hidden" id="mon_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Allergy Testing</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Allergology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>10:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>11:30</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Diabetes Management Review</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Endocrinology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>13:45</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>14:45</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Mental Health Counseling</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Psychiatry</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:10</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:30</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Routine Immunization</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Vaccination</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:55</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>18:55</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Pre-natal Check-up</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Obstetrics</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:45</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>17:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane p-0 border-0 active show" id="tue_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Digestive Disorder Consult</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Gastroenterology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>10:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>12:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Pre-operative Assessment</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Surgery</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>13:15</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>14:10</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Cancer Screening</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Oncology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>15:30</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Hypertension Management</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Cardiology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>17:30</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>18:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Routine Immunization</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Vaccination</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:55</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>18:55</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane p-0 border-0 hidden" id="wed_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Dermatological Consultation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Dermatology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>09:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>11:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Annual Wellness Exam</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Preventive Medicine</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>12:50</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>13:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Joint Pain Evaluation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Rheumatology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>15:45</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Kidney Function Test</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Nephrology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>19:55</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>20:30</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Hypertension Management</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Cardiology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>17:30</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>18:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane p-0 border-0 hidden" id="thu_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Audiological Assessment</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Audiology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>09:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>12:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Hormonal Imbalance Evaluation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Reproductive Endocrinology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>12:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>13:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Eating Disorder Assessment</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Eating Disorders</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:00</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>17:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Sleep Disorder Consultation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Sleep Medicine</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>18:15</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>19:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Kidney Function Test</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Nephrology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>19:55</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>20:30</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane p-0 border-0 hidden" id="fri_tab" role="tabpanel">
                                                <ul class="list-unstyled mb-0 sh-shedule-container">
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Chronic Pain Management</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Pain Management</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>09:35</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>10:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Obesity Management Review</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Bariatrics</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>12:20</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>13:20</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Asthma Action Plan Review</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Allergy and Immunology</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>15:40</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>16:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Fertility Consultation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Reproductive Medicine</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>16:45</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>17:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-item">
                                                        <div class="sh-shedule sm:flex items-start justify-between">
                                                            <div>
                                                                <p class="leading-none mb-1 font-semibold">Sleep Disorder Consultation</p>
                                                                <span class="text-textmuted dark:text-textmuted/50">Sleep Medicine</span>
                                                            </div>
                                                            <div class="min-w-fit-content flex items-center text-textmuted dark:text-textmuted/50">
                                                                <span><i class="fe fe-clock me-1 text-[13px]"></i></span>
                                                                <span>18:15</span>
                                                                <span class="mx-2 text-textmuted dark:text-textmuted/50">-</span>
                                                                <span>19:00</span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-3 -->

                    <!-- Start:: row-4 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Patients List
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <div>
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle !m-0" data-bs-toggle="dropdown" aria-expanded="false"> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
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
                                                    <th scope="row" class="!text-center">S.No</th>
                                                    <th scope="col">Patient ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Gender</th>
                                                    <th scope="col">Age</th>
                                                    <th scope="col">Assgined Doctor</th>
                                                    <th scope="col">Contact Number</th>
                                                    <th scope="col">Appointmented Date</th>
                                                    <th scope="col">Disease</th>
                                                    <th scope="col">Room No</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">01</td>
                                                    <td>SPK-9ABC</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/11.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">Jhon Doe</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Male
                                                    </td>
                                                    <td>25</td>
                                                    <td>Dr.M.Smith</td>
                                                    <td>123-456-7890</td>
                                                    <td>
                                                        2023-10-20
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-primary-transparent">Hypertension</span>
                                                    </td>
                                                    <td>101</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">02</td>
                                                    <td>SPK-3SFW</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/2.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">Jane smith</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Female
                                                    </td>
                                                    <td>35</td>
                                                    <td>Dr. Johnson</td>
                                                    <td>987-654-3210</td>
                                                    <td>
                                                        2023-09-15
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-secondary-transparent">Diabetes</span>
                                                    </td>
                                                    <td>102</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">03</td>
                                                    <td>SPK-6SKF</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/12.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">Robert Jhonson</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Male
                                                    </td>
                                                    <td>45</td>
                                                    <td>Dr.M.Angle</td>
                                                    <td>456-789-0123</td>
                                                    <td>
                                                        2023-11-05
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-success-transparent">Asthma</span>
                                                    </td>
                                                    <td>103</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">04</td>
                                                    <td>SPK-3ESD</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/5.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">Emiley Davis</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Female
                                                    </td>
                                                    <td>28</td>
                                                    <td>Dr.S.Mary</td>
                                                    <td>789-012-3456</td>
                                                    <td>
                                                        2023-08-12
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-orange-transparent">Allergies</span>
                                                    </td>
                                                    <td>104</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="text-center">05</td>
                                                    <td>SPK-3KSE</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/11.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">William Martinez</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Male
                                                    </td>
                                                    <td>38</td>
                                                    <td>Dr.S.Mary</td>
                                                    <td>234-567-8901</td>
                                                    <td>
                                                        2023-12-08
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-info-transparent">General</span>
                                                    </td>
                                                    <td>105</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">06</td>
                                                    <td>SPK-4DFS</td>
                                                    <td>
                                                        <div class="flex gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded"><img src="{{asset('build/assets/images/faces/4.jpg')}}" class="" alt="..."></span>
                                                            <div>
                                                                <span class="font-medium mb-0 flex items-center">Sarah Wilson</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Female
                                                    </td>
                                                    <td>28</td>
                                                    <td>Dr.T.Laytoya Thoma</td>
                                                    <td>567-890-1234</td>
                                                    <td>
                                                        2023-07-25
                                                    </td>
                                                    <td>
                                                    <span class="badge bg-warning-transparent">High Cholesterol</span>
                                                    </td>
                                                    <td>106</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !mb-0">
                                                                    <i class="ri-eye-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                    View
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !mb-0">
                                                                    <i class="ri-edit-line"></i>
                                                                    <span
                                                                        class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                Edit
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
                                <div class="box-footer border-top-0">
                                    <div class="flex items-center">
                                        <div> Showing 6 Entries <i class="bi bi-arrow-right ms-2 font-semibold"></i> </div>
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
                    <!-- End:: row-4 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Medical Dashboard --> 
        @vite('resources/assets/js/medical-dashboard.js')

@endsection
