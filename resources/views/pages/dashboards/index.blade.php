
@extends('layouts.master')

@section('styles')

<!-- FlatPickr CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">

@endsection

@section('content')

<div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
    <div>
        <h1 class="page-title font-medium text-lg mb-2">Dashboards</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="javascript:void(0);">
                        Dashboards
                    </a>
                </li>
                {{-- <li class="breadcrumb-item active" aria-current="page">Analytics</li> --}}
            </ol>
        </nav>
    </div>
</div>

<div class="grid grid-cols-12 gap-x-6">
    <div class="xxl:col-span-12 col-span-12">
        <div class="grid grid-cols-12 gap-x-6">
            <div class="xl:col-span-3 col-span-6">
                <div class="box">
                    <div class="box-body">
                        <div class="flex justify-between flex-wrap">
                            <div>
                                <div class="flex-auto mb-2">Pesanan Baru</div>
                                <h3 class="font-semibold mb-2">15,432</h3>
                            </div>
                            <div class="avatar avatar-md avatar-rounded bg-primary svg-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M209.67,208H46.33a8.06,8.06,0,0,1-8-7.07l-14.25-120a8,8,0,0,1,8-8.93H223.92a8,8,0,0,1,8,8.93l-14.25,120A8.06,8.06,0,0,1,209.67,208Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M88,104V64a40,40,0,0,1,80,0v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-3 col-span-6">
                <div class="box">
                    <div class="box-body">
                        <div class="flex justify-between flex-wrap">
                            <div>
                                <div class="flex-auto mb-2">Total Pesanan</div>
                                <h3 class="font-semibold mb-2">15,432</h3>
                            </div>
                            <div class="avatar avatar-md avatar-rounded bg-primary svg-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M209.67,208H46.33a8.06,8.06,0,0,1-8-7.07l-14.25-120a8,8,0,0,1,8-8.93H223.92a8,8,0,0,1,8,8.93l-14.25,120A8.06,8.06,0,0,1,209.67,208Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M88,104V64a40,40,0,0,1,80,0v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-3 col-span-6">
                <div class="box">
                    <div class="box-body">
                        <div class="flex justify-between flex-wrap">
                            <div>
                                <div class="flex-auto mb-2">Total Pendapatan</div>
                                <h3 class="font-semibold mb-2">15,432</h3>
                            </div>
                            <div class="avatar avatar-md avatar-rounded bg-primary svg-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M209.67,208H46.33a8.06,8.06,0,0,1-8-7.07l-14.25-120a8,8,0,0,1,8-8.93H223.92a8,8,0,0,1,8,8.93l-14.25,120A8.06,8.06,0,0,1,209.67,208Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M88,104V64a40,40,0,0,1,80,0v40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-3 col-span-6">
                <div class="box">
                    <div class="box-body">
                        <div class="flex justify-between flex-wrap">
                            <div>
                                <div class="flex-auto mb-2">Total Produk</div>
                                <h3 class="font-semibold mb-2">15,432</h3>
                            </div>
                            <div class="avatar avatar-md avatar-rounded bg-info svg-white">
                                <i class="fe fe-box"></i>
                            </div>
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


@endsection

@section('scripts')

<!-- Apex Charts JS -->
<script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

<!-- Sales Dashboard -->
@vite('resources/assets/js/sales-dashboard.js')

@endsection