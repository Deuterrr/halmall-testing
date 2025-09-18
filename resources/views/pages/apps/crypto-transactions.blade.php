
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Transactions</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Crypto</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Transactions</li>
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
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="block mb-1 mt-2">New</span>
                                                            <div class="flex items-center gap-2">
                                                                <h3 class="font-medium mb-0"><span class="count-up" data-count="43">43</span> </h3>
                                                                <span class="badge bg-success-transparent">12,345</span>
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
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="block mb-1 mt-2">Completed</span>
                                                            <div class="flex items-center gap-2">
                                                                <h3 class="font-medium mb-0"><span class="count-up" data-count="120">120</span> </h3>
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
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="block mb-1 mt-2">OnGoing</span>
                                                            <div class="flex items-center gap-2">
                                                                <h3 class="font-medium mb-0"><span class="count-up" data-count="270">270</span> </h3>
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
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="block mb-1 mt-2">Pending</span>
                                                            <div class="flex items-center gap-2">
                                                                <h3 class="font-medium mb-0"><span class="count-up" data-count="98">98</span> </h3>
                                                                <span class="badge bg-danger-transparent">12,345</span>
                                                            </div>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold mb-1 text-textmuted dark:text-textmuted/50">This Year</span>
                                                                <span class="block text-danger text-[13px]"><i class="ti ti-arrow-up"></i>13.65%</span>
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
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="block mb-1 mt-2">Rejected</span>
                                                            <div class="flex items-center gap-2">
                                                                <h3 class="font-medium mb-0"><span class="count-up" data-count="120">120</span> </h3>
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
                            </div>
                        </div>
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Transaction History
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <div>
                                            <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary !m-0 ti-btn-sm btn-wave waves-effect waves-light ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">This Week</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">This Month</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">This Year</a></li>
                                            </ul>
                                        </div>
                                        <div>
                                            <button type="button" class="ti-btn ti-btn-secondary ti-btn-sm btn-wave">View All</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="col"></th>
                                                    <th scope="col">Sender</th>
                                                    <th scope="col">Transaction Hash</th>
                                                    <th scope="col">Coin</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Receiver</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Jack Miller</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232401</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Bitcoin</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>24,Jul 2024 - 4:23PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+0.041</span>
                                                    </td>
                                                    <td>
                                                        <span>Texas Steel</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-down text-danger font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Samantha Taylor</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232402</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Dash.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Dashcoin</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>20,Jul 2024 - 12:47PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-0.284</span>
                                                    </td>
                                                    <td>
                                                        <span>Stuart Little</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Brian Jhonson</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232403</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Euro.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Euro</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>14,Aug 2024 - 10:25AM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+0.943</span>
                                                    </td>
                                                    <td>
                                                        <span>Melissa Smith</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Liam Anderson</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232404</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Etherium</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>10,Jul 2024 - 4:14PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+0.582</span>
                                                    </td>
                                                    <td>
                                                        <span>Alexander Clark</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">Failed</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Isabella Brown</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232405</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Golem.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Golem</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>19,Aug 2024 - 11:35AM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+0.290</span>
                                                    </td>
                                                    <td>
                                                        <span>Elijah Davis</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-down text-danger font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Sophia Lee</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232406</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/litecoin.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Litecoin</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>12,Jun 2024 - 2:45PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-0.147</span>
                                                    </td>
                                                    <td>
                                                        <span>Harper Taylor</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Evelyn Clark</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232407</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Ripple.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Ripple</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>27,Jul 2024 - 10:18AM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+1.05</span>
                                                    </td>
                                                    <td>
                                                        <span>William Brown</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Liam Anderson</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232408</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/monero.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Monero</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>16,Aug 2024 - 9:25PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+0.625</span>
                                                    </td>
                                                    <td>
                                                        <span>Amelia Davis</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent">Inprogress</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-down text-danger font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Harper Taylor</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>#1242232409</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Zcash.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Zcash</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>24,Jul 2024 - 12:47PM</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-0.293</span>
                                                    </td>
                                                    <td>
                                                        <span>Benjamin Martinez</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent">Inprogress</span>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="border-bottom-0">
                                                        <span class="avatar avatar-sm avatar-rounded bg-light">
                                                            <i class="ti ti-arrow-narrow-up text-success font-medium text-base"></i>
                                                        </span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Lucas Taylor</div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span>#1242232410</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="avatar avatar-xs avatar-rounded">
                                                                <img src="{{asset('build/assets/images/crypto-currencies/regular/Decred.svg')}}" alt="">
                                                            </span>
                                                            <div class="font-medium">Decred</div>
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span>24,Jul 2024 - 12:47PM</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="text-success">+0.893</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span>Mia Wilson</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="badge bg-success-transparent">Success</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                            <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-primary btn-icon ti-btn-sm">
                                                                <i class="ri-download-2-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Download </span>
                                                        </button>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip [--placement:top]">
                                                        <button aria-label="button" type="button" href="javascript:void(0);" class="ti-btn ti-btn-soft-danger btn-icon ms-1 ti-btn-sm task-delete-btn">
                                                            <i class="ri-delete-bin-5-line"></i>
                                                            <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip">Delete </span>
                                                        </button>
                                                    </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer text-end">
                                    <nav aria-label="..." class="float-end sm:mb-0 mb-2">
                                        <ul class="ti-pagination">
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
        @vite('resources/assets/js/crypto-transactions-list.js')

@endsection
