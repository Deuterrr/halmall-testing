
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Ecommerce</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Ecommerce</li>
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
                            <div class="grid grid-cols-12 sm:gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box ecommerce-banner-card overflow-hidden">
                                        <div class="ecommerce-banner-card-background">
                                            <img src="{{asset('build/assets/images/ecommerce/png/43.png')}}" alt="">
                                        </div>
                                        <div class="box-body !p-6">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="sm:col-span-8 col-span-12">
                                                    <h4 class="font-semibold mb-1">
                                                        Welcome to our Store!
                                                    </h4>
                                                    <p class="text-sm mb-4">Discover the latest trends, shop our curated collections, and enjoy exclusive discounts.</p>
                                                    <button class="ti-btn ti-btn-primary btn-wave mt-1">Start shopping now<i class="ti ti-arrow-narrow-right align-middle rtl:rotate-180"></i></button>
                                                </div>
                                                <div class="sm:col-span-4 col-span-12">
                                                    <img src="{{asset('build/assets/images/ecommerce/png/42.png')}}" alt="" class="sm:block hidden">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex justify-between flex-wrap">
                                                <div>
                                                    <div class="flex-auto mb-2">Total Orders</div>
                                                    <h3 class="font-semibold mb-2">15,432</h3>
                                                    <div class="text-[13px]">
                                                        <span class="mb-0"><span class="text-success me-1 inline-flex items-center"><i class="ti ti-trending-up align-middle me-1"></i>+4.2%</span></span>
                                                        <span class="text-textmuted dark:text-textmuted/50 mb-0">This Month</span>
                                                    </div>
                                                </div>
                                                <div class="avatar avatar-md avatar-rounded bg-primary svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M209.67,208H46.33a8.06,8.06,0,0,1-8-7.07l-14.25-120a8,8,0,0,1,8-8.93H223.92a8,8,0,0,1,8,8.93l-14.25,120A8.06,8.06,0,0,1,209.67,208Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M88,104V64a40,40,0,0,1,80,0v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex justify-between flex-wrap">
                                                <div>
                                                    <div class="flex-auto mb-2">Total Visitors</div>
                                                    <h3 class="font-semibold mb-2">2,21,635</h3>
                                                    <div class="text-[13px]">
                                                        <span class="mb-0"><span class="text-danger me-1 inline-flex items-center"><i class="ti ti-trending-up align-middle me-1"></i>-2.54%</span></span>
                                                        <span class="text-textmuted dark:text-textmuted/50 mb-0">This Month</span>
                                                    </div>
                                                </div>
                                                <div class="avatar avatar-md avatar-rounded bg-secondary svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="120" r="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M63.8,199.37a72,72,0,0,1,128.4,0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="176" y1="56" x2="224" y2="56" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="200" y1="32" x2="200" y2="80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M222.67,112A95.92,95.92,0,1,1,144,33.33" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex justify-between flex-wrap">
                                                <div>
                                                    <div class="flex-auto mb-2">Total Sales</div>
                                                    <h3 class="font-semibold mb-2">27,525</h3>
                                                    <div class="text-[13px]">
                                                        <span class="mb-0"><span class="text-success me-1 inline-flex items-center"><i class="ti ti-trending-up align-middle me-1"></i>+0.94%</span></span>
                                                        <span class="text-textmuted dark:text-textmuted/50 mb-0">This Month</span>
                                                    </div>
                                                </div>
                                                <div class="avatar avatar-md avatar-rounded bg-success svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><polyline points="48 208 48 136 96 136" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="224" y1="208" x2="32" y2="208" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><polyline points="96 208 96 88 152 88" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><polyline points="152 208 152 40 208 40 208 208" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex justify-between flex-wrap">
                                                <div>
                                                    <div class="flex-auto mb-2">Total Products</div>
                                                    <h3 class="font-semibold mb-2">1,25,032</h3>
                                                    <div class="text-[13px]">
                                                        <span class="mb-0"><span class="text-danger me-1 inline-flex items-center"><i class="ti ti-trending-up align-middle me-1"></i>+5.20%</span></span>
                                                        <span class="text-textmuted dark:text-textmuted/50 mb-0">This Month</span>
                                                    </div>
                                                </div>
                                                <div class="avatar avatar-md avatar-rounded bg-info svg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><polyline points="32.7 76.92 128 129.08 223.3 76.92" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M131.84,25l88,48.18a8,8,0,0,1,4.16,7v95.64a8,8,0,0,1-4.16,7l-88,48.18a8,8,0,0,1-7.68,0l-88-48.18a8,8,0,0,1-4.16-7V80.18a8,8,0,0,1,4.16-7l88-48.18A8,8,0,0,1,131.84,25Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="128" y1="129.09" x2="128" y2="232" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Revenue Overview
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="ti-btn ti-btn-sm ti-btn-outline-primary btn-wave">Today</div>
                                        <div class="ti-btn ti-btn-sm ti-btn-outline-primary btn-wave">Weakly</div>
                                        <div class="ti-btn ti-btn-sm ti-btn-primary btn-wave">Yearly</div>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 mx-3 gap-y-4">
                                        <div class="xl:col-span-4 sm:col-span-4 col-span-12">
                                            <div class="text-center p-3 bg-light rounded-sm border-defaultborder border border-dashed dark:border-defaultborder/10">
                                                <span class="mb-0 block">Total Orders</span>
                                                <div class="mt-1">
                                                    <span class="!mb-0 font-semibold h5">684
                                                </span></div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 sm:col-span-4 col-span-12">
                                            <div class="text-center p-3 bg-light rounded-sm border-defaultborder border border-dashed dark:border-defaultborder/10">
                                                <span class="mb-0 block">Total Sales</span>
                                                <div class="mt-1">
                                                    <span class="!mb-0 font-semibold h5">1,284
                                                </span></div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-4 sm:col-span-4 col-span-12">
                                            <div class="text-center p-3 bg-light rounded-sm border-defaultborder border border-dashed dark:border-defaultborder/10">
                                                <span class="mb-0 block">Profit Per Sale :</span>
                                                <div class="mt-1">
                                                    <span class="font-semibold !text-success h5 mb-0"><i class="ti ti-arrow-narrow-up align-middle"></i>+5.64%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="revenue-overview"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Top Selling Products
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled ecommerce-top-selling-list">
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/5.jpg')}}" alt="">
                                                    </span>    
                                                </div>
                                                <div class=" flex-auto">
                                                    <span class="block !mb-0 font-semibold">Noice Headphones</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Electronics</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 block h6 font-semibold">$49</span>
                                                    <span class="mb-0 block text-textmuted dark:text-textmuted/50 text-[13px]">15,064 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">Sneakers</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Fashion</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 block h6 font-semibold">$799</span>
                                                    <span class="mb-0 block text-textmuted dark:text-textmuted/50 text-[13px]">14,862 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">School Bags</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Education</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 h6 block font-semibold">$99</span>
                                                    <span class="mb-0 text-textmuted dark:text-textmuted/50 block text-[13px]">20,124 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/04.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">Sun Glasses</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Fashion</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 h6 block font-semibold">$320</span>
                                                    <span class="mb-0 text-textmuted dark:text-textmuted/50 block text-[13px]">18,673 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">Refrigirator</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Electronics</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 h6 block font-semibold">$1,299</span>
                                                    <span class="mb-0 text-textmuted dark:text-textmuted/50 block text-[13px]">15,233 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/3.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">Workon Clock</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Clocks</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 h6 block font-semibold">$249</span>
                                                    <span class="mb-0 text-textmuted dark:text-textmuted/50 block text-[13px]">12,451 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center flex-wrap">
                                                <div class="me-3 leading-none">
                                                    <span class="avatar avatar-md">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block !mb-0 font-semibold">Dizo Digital Camera</span>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Gadgets</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="mb-0 h6 block font-semibold">$1499</span>
                                                    <span class="mb-0 text-textmuted dark:text-textmuted/50 block text-[13px]">9,754 Sales</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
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
                                        Orders Summary
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div id="orders-summary"></div>
                                </div>
                                <div class="box-footer">
                                    <div class="grid grid-cols-12">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-sm bg-primary-transparent">
                                                        <i class="ti ti-box text-[17px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex items-center justify-between flex-auto">
                                                    <span class="block flex-auto">Delivered</span>
                                                    <span class="block font-semibold h6 mb-0"><span class="me-2 text-success text-[13px] inline-flex items-center"><i class="ti ti-arrow-narrow-up align-middle"></i>0.75%</span>1,754</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12 mt-4">
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-sm bg-secondary-transparent">
                                                        <i class="ti ti-circle-x text-[17px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex items-center justify-between flex-auto">
                                                    <span class="block flex-auto">Cancelled</span>
                                                    <span class="block font-semibold h6 mb-0"><span class="me-2 text-danger text-[13px] inline-flex items-center"><i class="ti ti-arrow-narrow-down align-middle"></i>5.64%</span>634</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12 mt-4">
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-sm bg-success-transparent">
                                                        <i class="ti ti-file-alert text-[17px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex items-center justify-between flex-auto">
                                                    <span class="block flex-auto">Pending</span>
                                                    <span class="block font-semibold h6 mb-0"><span class="me-2 text-success text-[13px] inline-flex items-center"><i class="ti ti-arrow-narrow-up align-middle"></i>2.90%</span>878</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12 mt-4">
                                            <div class="flex items-center gap-2">
                                                <div>
                                                    <span class="avatar avatar-sm bg-info-transparent">
                                                        <i class="ti ti-jump-rope text-[17px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex items-center justify-between flex-auto">
                                                    <span class="block flex-auto">Returned</span>
                                                    <span class="block font-semibold h6 mb-0"><span class="me-2 text-success text-[13px] inline-flex items-center"><i class="ti ti-arrow-narrow-up align-middle"></i>1.55%</span>470</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">Recent Orders</div>
                                    <a href="javascript:void(0);" class="ti-btn ti-btn-outline-light border flex items-center text-textmuted dark:text-textmuted/50 ti-btn-sm">
                                        View All
                                    </a>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Customer</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td><a href="javascript:void(0);" class="text-primary">#SPK781</a></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-md">
                                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a href="javascript:void(0)" class="text-sm font-medium">Simon Cowall</a>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50 block">simoncowall209@gmail.com</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="block text-textmuted dark:text-textmuted/50">Feb 22,2024</span>
                                                    </td>
                                                    <td>
                                                        <span class="block !mb-0 font-semibold">$1,234.78</span>
                                                    </td>
                                                    <td><span class="badge bg-success-transparent">Paid</span></td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td><a href="javascript:void(0);" class="text-primary">#SPK782</a></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-md">
                                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a href="javascript:void(0)" class="text-sm font-medium">Meisha Kerr</a>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50 block">meishakerr766@gmail.com</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="block text-textmuted dark:text-textmuted/50">Feb 23,2024</span>
                                                    </td>
                                                    <td>
                                                        <span class="block !mb-0 font-semibold">$2,452.00</span>
                                                    </td>
                                                    <td><span class="badge bg-danger-transparent">Unpaid</span></td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td><a href="javascript:void(0);" class="text-primary">#SPK783</a></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-md">
                                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a href="javascript:void(0)" class="text-sm font-medium">Jessica</a>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50 block">jessica041@gmail.com</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="block text-textmuted dark:text-textmuted/50">Feb 24,2024</span>
                                                    </td>
                                                    <td>
                                                        <span class="block !mb-0 font-semibold">$1,544.99</span>
                                                    </td>
                                                    <td><span class="badge bg-success-transparent">Paid</span></td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td><a href="javascript:void(0);" class="text-primary">#SPK784</a></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-md">
                                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a href="javascript:void(0)" class="text-sm font-medium">Amanda B</a>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50 block">amandab144@gmail.com</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="block text-textmuted dark:text-textmuted/50">Feb 25,2024</span>
                                                    </td>
                                                    <td>
                                                        <span class="block !mb-0 font-semibold">$1,645.49</span>
                                                    </td>
                                                    <td><span class="badge bg-warning-transparent">Pending</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="border-bottom-0"><a href="javascript:void(0);" class="text-primary">#SPK785</a></td>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-md">
                                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a href="javascript:void(0)" class="text-sm font-medium">Jason Stathman</a>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50 block">sjasonstathman@gmail.com</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="block text-textmuted dark:text-textmuted/50">Feb 22,2024</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="block !mb-0 font-semibold">$4,550.99</span>
                                                    </td>
                                                    <td class="border-bottom-0"><span class="badge bg-danger-transparent">UnPaid</span></td>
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
                                        Visitors By Country
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="leading-none">
                                            <span class="avatar avatar-md bg-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><circle cx="128" cy="96" r="64" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M32,216c19.37-33.47,54.55-56,96-56s76.63,22.53,96,56" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-1">Total Visitors</span>
                                            <h5 class="!mb-0 font-semibold text-default">1,739k</h5>
                                        </div>
                                        <div class="text-textmuted dark:text-textmuted/50 text-end">
                                            <span class="badge bg-success-transparent text-success inline-flex items-center"><i class="ti ti-trending-up text-success me-1"></i>+4.2%</span>
                                            <span class="text-[13px] block mt-1">This month</span>
                                        </div>
                                    </div>
                                    <ul class="list-unstyled ecommerce-visitors-country-list">
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">France</span>
                                                    <span class="h6 !mb-0 font-semibold">1,354</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-primary" style="width: 80%"></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">Argentina</span>
                                                    <span class="h6 !mb-0 font-semibold">1,176</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-secondary" style="width: 72%"></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">China</span>
                                                    <span class="h6 !mb-0 font-semibold">943</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="67" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-success" style="width: 67%"></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">Canada</span>
                                                    <span class="h6 !mb-0 font-semibold">675</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="53" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-warning" style="width: 53%"></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">Germany</span>
                                                    <span class="h6 !mb-0 font-semibold">1,253</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-info" style="width: 75%"></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <div class="mb-2 flex items-center justify-between">
                                                    <span class="block">Russia</span>
                                                    <span class="h6 !mb-0 font-semibold">367</span>
                                                </div>
                                                <div class="progress progress-animate progress-xs" role="progressbar" aria-valuenow="39" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-danger" style="width: 39%"></div>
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
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Products Summary
                                    </div>
                                    <div class="flex flex-wrap gap-2"> 
                                        <div> 
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example"> 
                                        </div> 
                                        <div class="ti-dropdown hs-dropdown"> 
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-sm btn-wave waves-effect waves-light !my-0 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i> 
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
                                        <table class="ti-custom-table text-nowrap">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th>Date</th>
                                                    <th>Client Name</th>
                                                    <th>Product</th>
                                                    <th>Transaction ID</th>
                                                    <th>Status</th>
                                                    <th>Cost</th>
                                                    <th>Payment Method</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="">10-11-21</td>
                                                    <td><a href="javascript:void(0);">Santi Argo</a></td>
                                                    <td class="brder-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-sm me-2">
                                                                <img src="{{asset('build/assets/images/ecommerce/jpg/2.jpg')}}" alt="avatar" class="">
                                                            </div>
                                                            <a href="javascript:void(0)">Sed vero et ipsum et</a>
                                                        </div>
                                                    </td>
                                                    <td><a href="javascript:void(0);">#23412858169</a></td>
                                                    <td><span class="badge bg-primary-transparent">Shipped</span></td>
                                                    <td>$18,900</td>
                                                    <td>Cash On Delivery</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-secondary"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="">26-01-22</td>
                                                    <td><a href="javascript:void(0);">Carmen Goh</a></td>
                                                    <td class="brder-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-sm me-2">
                                                                <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}" alt="avatar" class="">
                                                            </div>
                                                            <a href="javascript:void(0);">Rebum dolores at erat ipsum</a>
                                                        </div>
                                                    </td>
                                                    <td><a href="javascript:void(0);">#51702935164</a></td>
                                                    <td><span class="badge bg-secondary-transparent">Pending</span></td>
                                                    <td>$3,200</td>
                                                    <td>Online</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-secondary"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="">01-01-22</td>
                                                    <td><a href="javascript:void(0);">Ruby Bartlett</a></td>
                                                    <td class="brder-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-sm me-2">
                                                                <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}" alt="avatar" class="">
                                                            </div>
                                                            <a href="javascript:void(0);">No voluptua amet sit clita</a>
                                                        </div>
                                                    </td>
                                                    <td><a href="javascript:void(0);">#31201254680</a></td>
                                                    <td><span class="badge bg-danger-transparent">Cancelled</span></td>
                                                    <td>$15,500</td>
                                                    <td>Online</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-secondary"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="">06-08-21</td>
                                                    <td><a href="javascript:void(0);">Anne Gloindian</a></td>
                                                    <td class="brder-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-sm me-2">
                                                                <img src="{{asset('build/assets/images/ecommerce/jpg/04.jpg')}}" alt="avatar" class="">
                                                            </div>
                                                            <a href="javascript:void(0);">No stet eos justo voluptua</a>
                                                        </div>
                                                    </td>
                                                    <td><a href="javascript:void(0);">#91012557664</a></td>
                                                    <td><span class="badge bg-danger-transparent">Cancelled</span></td>
                                                    <td>$6,700</td>
                                                    <td>Cash On Delivery</td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-secondary"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td class="border-bottom-0">17-09-21</td>
                                                    <td class="border-bottom-0"><a href="javascript:void(0);">Emma Grate</a></td>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-sm me-2">
                                                                <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}" alt="avatar" class="">
                                                            </div>
                                                            <a href="javascript:void(0);">Ipsum et sit diam ut</a>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0"><a href="javascript:void(0);">#71802951620</a></td>
                                                    <td class="border-bottom-0"><span class="badge bg-success-transparent">Delivered</span></td>
                                                    <td class="border-bottom-0">$22,600</td>
                                                    <td class="border-bottom-0">Online</td>
                                                    <td class="border-bottom-0">
                                                        <div class="ti-btn-list">
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                            <a href="javascript:void(0)" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-secondary"><i class="ti ti-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                
                                </div>
                                <div class="box-footer"> 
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
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Top Customers
                                    </div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled mb-0 ecommerce-top-customers-list"> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-primary-transparent"> 
                                                                EW
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Emma Wilson</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">15 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                            
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$1,835</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-secondary-transparent"> 
                                                                RL
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Robert Lewis</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">18 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$2,415</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-success-transparent"> 
                                                                AH
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Angelina Hose</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">21 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$2,341</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-warning-transparent"> 
                                                                SS
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Samantha Sam</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">24 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$2,624</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-info-transparent"> 
                                                                DS
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Dwayne Smith</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">32 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$3,172</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                        <li> 
                                            <a href="javascript:void(0);"> 
                                                <div class="flex items-center justify-between"> 
                                                    <div class="flex items-center justify-center"> 
                                                        <div class="me-2"> 
                                                            <span class="avatar avatar-md bg-danger-transparent"> 
                                                                AH
                                                            </span> 
                                                        </div> 
                                                        <div> 
                                                            <p class="!mb-0 font-semibold">Alexa Healy</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[13px]">45 Purchases<i class="bi bi-patch-check-fill text-primary ms-2"></i></p>
                                                        </div> 
                                                    </div> 
                                                    <div class="text-end"> 
                                                        <span class="text-textmuted dark:text-textmuted/50 block text-[13px]">Sale Value</span> 
                                                        <span class="font-semibold h6 mb-0">$2,534</span> 
                                                    </div> 
                                                </div> 
                                            </a> 
                                        </li> 
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-3 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Echarts JS -->
        <script src="{{asset('build/assets/libs/echarts/echarts.min.js')}}"></script>

        <!-- Ecommerce Dashboard -->
        @vite('resources/assets/js/ecommerce-dashboard.js')

@endsection
