
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Invoice List</h1>
                            <nav>
                                <ol class="breadcrumb !mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Invoice</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Invoice List</li>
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
                            <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                <div class="col">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="">
                                                <div class="flex items-center justify-between">
                                                    <span class="avatar avatar-md bg-primary svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24"><path d="M13,16H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2ZM9,10h2a1,1,0,0,0,0-2H9a1,1,0,0,0,0,2Zm12,2H18V3a1,1,0,0,0-.5-.87,1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0A1,1,0,0,0,2,3V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V13A1,1,0,0,0,21,12ZM5,20a1,1,0,0,1-1-1V4.73L6,5.87a1.08,1.08,0,0,0,1,0l3-1.72,3,1.72a1.08,1.08,0,0,0,1,0l2-1.14V19a3,3,0,0,0,.18,1Zm15-1a1,1,0,0,1-2,0V14h2Zm-7-7H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"/></svg>
                                                    </span>
                                                    <div id="newtaskschart"></div>
                                                </div>
                                                <div class="flex justify-between items-center flex-wrap">
                                                    <div>
                                                        <span class="block mb-1 mt-2">Total Amount</span>
                                                        <div class="flex items-center gap-2 mb-2">
                                                            <h4 class="font-medium !mb-0">$<span class="count-up" data-count="471">471</span>k </h4> 
                                                            <span class="badge bg-primary-transparent">12,345</span>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                        <span class="block text-success text-[13px]"><i class="ti ti-arrow-up"></i>18.21%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="">
                                                <div class="flex items-center justify-between">
                                                    <span class="avatar avatar-md bg-secondary svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24"><path d="M13,16H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2ZM9,10h2a1,1,0,0,0,0-2H9a1,1,0,0,0,0,2Zm12,2H18V3a1,1,0,0,0-.5-.87,1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0A1,1,0,0,0,2,3V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V13A1,1,0,0,0,21,12ZM5,20a1,1,0,0,1-1-1V4.73L6,5.87a1.08,1.08,0,0,0,1,0l3-1.72,3,1.72a1.08,1.08,0,0,0,1,0l2-1.14V19a3,3,0,0,0,.18,1Zm15-1a1,1,0,0,1-2,0V14h2Zm-7-7H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"/></svg>
                                                    </span>
                                                    <div id="completetaskschart"></div>
                                                </div>
                                                <div class="flex justify-between items-center flex-wrap">
                                                    <div>
                                                        <span class="block mb-1 mt-2">Total Paid</span>
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="font-medium !mb-0">$<span class="count-up" data-count="471">122</span>k </h4> 
                                                        <span class="badge bg-danger-transparent">12,345</span>
                                                    </div>
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                        <span class="block text-danger text-[13px]"><i class="ti ti-arrow-down"></i>12.61%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="">
                                                <div class="flex items-center justify-between">
                                                    <span class="avatar avatar-md bg-success svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24"><path d="M13,16H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2ZM9,10h2a1,1,0,0,0,0-2H9a1,1,0,0,0,0,2Zm12,2H18V3a1,1,0,0,0-.5-.87,1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0A1,1,0,0,0,2,3V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V13A1,1,0,0,0,21,12ZM5,20a1,1,0,0,1-1-1V4.73L6,5.87a1.08,1.08,0,0,0,1,0l3-1.72,3,1.72a1.08,1.08,0,0,0,1,0l2-1.14V19a3,3,0,0,0,.18,1Zm15-1a1,1,0,0,1-2,0V14h2Zm-7-7H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"/></svg>
                                                    </span>
                                                    <div id="ongoingtaskschart"></div>
                                                </div>
                                                <div class="flex justify-between items-center flex-wrap">
                                                    <div>
                                                        <span class="block mb-1 mt-2">Pending Invoices</span>
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="font-medium !mb-0"><span class="count-up" data-count="471">325</span> </h4> 
                                                        <span class="badge bg-success-transparent">12,345</span>
                                                    </div>
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                        <span class="block text-success text-[13px]"><i class="ti ti-arrow-up"></i>11.81%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="">
                                                <div class="flex items-center justify-between">
                                                    <span class="avatar avatar-md bg-info svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24"><path d="M13,16H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2ZM9,10h2a1,1,0,0,0,0-2H9a1,1,0,0,0,0,2Zm12,2H18V3a1,1,0,0,0-.5-.87,1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0A1,1,0,0,0,2,3V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V13A1,1,0,0,0,21,12ZM5,20a1,1,0,0,1-1-1V4.73L6,5.87a1.08,1.08,0,0,0,1,0l3-1.72,3,1.72a1.08,1.08,0,0,0,1,0l2-1.14V19a3,3,0,0,0,.18,1Zm15-1a1,1,0,0,1-2,0V14h2Zm-7-7H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"/></svg>
                                                    </span>
                                                    <div id="pendingtaskschart"></div>
                                                </div>
                                                <div class="flex justify-between items-center flex-wrap">
                                                    <div>
                                                        <span class="block mb-1 mt-2">Overdue Invoices</span>
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="font-medium !mb-0"><span class="count-up" data-count="471">236</span> </h4> 
                                                        <span class="badge bg-danger-transparent">12,345</span>
                                                    </div>
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                        <span class="block text-danger text-[13px]"><i class="ti ti-arrow-down"></i>13.65%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="">
                                                <div class="flex items-center justify-between">
                                                    <span class="avatar avatar-md bg-warning svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24"><path d="M13,16H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2ZM9,10h2a1,1,0,0,0,0-2H9a1,1,0,0,0,0,2Zm12,2H18V3a1,1,0,0,0-.5-.87,1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0l-3,1.72-3-1.72a1,1,0,0,0-1,0A1,1,0,0,0,2,3V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V13A1,1,0,0,0,21,12ZM5,20a1,1,0,0,1-1-1V4.73L6,5.87a1.08,1.08,0,0,0,1,0l3-1.72,3,1.72a1.08,1.08,0,0,0,1,0l2-1.14V19a3,3,0,0,0,.18,1Zm15-1a1,1,0,0,1-2,0V14h2Zm-7-7H7a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"/></svg>
                                                    </span>
                                                    <div id="reviewtaskschart"></div>
                                                </div>
                                                <div class="flex justify-between items-center flex-wrap">
                                                    <div>
                                                        <span class="block mb-1 mt-2">Paid Invoices</span>
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="font-medium !mb-0"><span class="count-up" data-count="471">132</span> </h4> 
                                                        <span class="badge bg-success-transparent">12,345</span>
                                                    </div>
                                                    </div>
                                                    <div>
                                                        <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                        <span class="block text-success text-[13px]"><i class="ti ti-arrow-up"></i>4.21%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Manage Invoices
                                    </div>
                                    <div class="flex">
                                        <a href="{{url('invoice-create')}}" class="ti-btn ti-btn-sm ti-btn-primary !my-0 btn-wave waves-light"><i class="ri-add-line font-medium align-middle me-1"></i> Create Invoice</a>
                                        <div class="ti-dropdown hs-dropdown ms-2">
                                            <button class="ti-btn ti-btn-soft-secondary ti-btn-sm ti-btn-icon !my-0 btn-wave waves-light ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">All Invoices</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Paid Invoices</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Pending Invoices</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Overdue Invoices</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="col">Client</th>
                                                    <th scope="col">Invoice ID</th>
                                                    <th scope="col">Issued Date</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Due Date</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Jack Miller</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">jackmiller2416@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032901
                                                        </a>
                                                    </td>
                                                    <td>
                                                        25,Nov 2024
                                                    </td>
                                                    <td>
                                                        $212.45
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Paid</span>
                                                    </td>
                                                    <td>
                                                        25,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Suzika Stallone</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">suzikastallone3214@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032912
                                                        </a>
                                                    </td>
                                                    <td>
                                                        13,Nov 2024
                                                    </td>
                                                    <td>
                                                        $512.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>
                                                        13,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Roman Killon</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">romankillon143@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032945
                                                        </a>
                                                    </td>
                                                    <td>
                                                        30,Nov 2024
                                                    </td>
                                                    <td>
                                                        $2199.49
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">Overdue</span>
                                                    </td>
                                                    <td>
                                                        30,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Charlie Davieson</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">charliedavieson@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032922
                                                        </a>
                                                    </td>
                                                    <td>
                                                        18,Nov 2024
                                                    </td>
                                                    <td>
                                                        $1569.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Paid</span>
                                                    </td>
                                                    <td>
                                                        18,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Selena Deoyl</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">selenadeoyl114@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032932
                                                        </a>
                                                    </td>
                                                    <td>
                                                        18,Nov 2024
                                                    </td>
                                                    <td>
                                                        $4,873.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">Due By 1 Day</span>
                                                    </td>
                                                    <td>
                                                        18,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Kiara Advensh</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">kiaraadvensh87@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032978
                                                        </a>
                                                    </td>
                                                    <td>
                                                        02,Nov 2024
                                                    </td>
                                                    <td>
                                                        $1923.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Paid</span>
                                                    </td>
                                                    <td>
                                                        18,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Joseph Samurai</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">josephsamurai@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032919
                                                        </a>
                                                    </td>
                                                    <td>
                                                        15,Nov 2024
                                                    </td>
                                                    <td>
                                                        $1,623.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Paid</span>
                                                    </td>
                                                    <td>
                                                        15,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Kevin Powell</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">kevinpowell@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032931
                                                        </a>
                                                    </td>
                                                    <td>
                                                        21,Nov 2024
                                                    </td>
                                                    <td>
                                                        $3,423.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>
                                                        21,Dec 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="invoice-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Darla Jung</p>
                                                                <p class="!mb-0 text-[11px] text-textmuted dark:text-textmuted/50">darlajung555@gmail.com</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="font-medium text-primary">
                                                            #SPK12032958
                                                        </a>
                                                    </td>
                                                    <td>
                                                        15,Oct 2024
                                                    </td>
                                                    <td>
                                                        $2,982.99
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Paid</span>
                                                    </td>
                                                    <td>
                                                        15,Nov 2024
                                                    </td>
                                                    <td>
                                                        <button class="ti-btn ti-btn-soft-primary ti-btn-icon ti-btn-sm"><i class="ri-printer-line"></i></button>
                                                        <button class="ti-btn ti-btn-soft-danger ti-btn-icon ms-1 ti-btn-sm invoice-btn"><i class="ri-delete-bin-5-line"></i></button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-t-0">
                                    <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                        <ul class="ti-pagination justify-end">
                                            <li class="page-item disabled">
                                                <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                            </li>
                                            <li class="page-item"><a class="page-link px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">1</a></li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link active px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">2</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Internal Invoice List JS -->
        @vite('resources/assets/js/invoice-list.js')

@endsection
