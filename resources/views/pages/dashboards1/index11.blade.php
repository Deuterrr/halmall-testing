
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Stocks</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Stocks</li>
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
                        <div class="xxl:col-span-2 col-span-12">
                            <div class="swiper swiper-basic swiper-vertical w-full stocks-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div>
                                                        <span class="avatar avatar-rounded bg-dark p-2">
                                                            <i class="bi bi-apple text-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Apple</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$12,289.44</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-success items-center">0.14%<i class="ti ti-arrow-up"></i></span>
                                                        <span class="block font-semibold">+$1,780.80</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-primary p-2">
                                                            <i class="bi bi-currency-bitcoin text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Bitcoin</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$58,151.02</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-success items-center">2.14%<i class="ti ti-arrow-up"></i></span>
                                                        <span class="block font-semibold">+$5,745.62</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-secondary p-2">
                                                            <i class="bi bi-card-list text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Tesla</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$14,452.36</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-danger items-center">4.02%<i class="ti ti-arrow-down"></i></span>
                                                        <span class="block font-semibold">+$4,125.63</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-success p-2">
                                                            <i class="bi bi-gift text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Amazon</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$63,251.11</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-success items-center">5.14%<i class="ti ti-arrow-up"></i></span>
                                                        <span class="block font-semibold">+$936.30</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-warning p-2">
                                                            <i class="bi bi-truck text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Aliexpress</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$5,401.50</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-success items-center">3.32%<i class="ti ti-arrow-up"></i></span>
                                                        <span class="block font-semibold">+$4,360.65</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-info p-2">
                                                            <i class="bi bi-phone text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Samsung</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$10,732.12</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-danger items-center">1.24%<i class="ti ti-arrow-down"></i></span>
                                                        <span class="block font-semibold">+$3,221.29</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex gap-2 items-center flex-wrap">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded bg-danger p-2">
                                                            <i class="bi bi-nvidia text-fixed-white text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block text-dark font-semibold dark:text-defaulttextcolor/80">Nvidia</span>
                                                        <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">$23,235.25</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="block text-success items-center">1.14%<i class="ti ti-arrow-up"></i></span>
                                                        <span class="block font-semibold">+$5,745.62</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-7 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <h6 class="box-title">Total Investments</h6>
                                    <div class="flex gap-2">
                                        <div class="ti-btn ti-btn-outline-primary border-primary/20 ti-btn-full ti-btn-sm">Today</div>
                                        <div class="ti-btn ti-btn-outline-primary border-primary/20 ti-btn-full ti-btn-sm">Weakly</div>
                                        <div class="ti-btn ti-btn-primary border-primary/20 ti-btn-full ti-btn-sm">Yearly</div>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="sm:flex items-center justify-between p-3 bg-light rounded-sm">
                                        <div class="min-w-fit-content">
                                            <p class="mb-1">
                                                <span class="h3 mb-0 text-primary dark:text-primary font-semibold">$12,390.02</span>
                                                <span class="text-danger ms-2 text-[13px] inline-flex items-center"><i class="ti ti-trending-down me-1"></i>0.14%</span>
                                            </p>
                                            <div class="flex items-center gap-2">
                                                <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50 ">
                                                    <span class="text-danger">-89.75</span>
                                                    <i class="mdi mdi-circle-small"></i>
                                                    <span>Today,</span>
                                                </p>
                                                <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">
                                                    <span>Jun 17, 2024</span>
                                                    <i class="mdi mdi-circle-small"></i>
                                                    <span>11:25 AM</span>
                                                    <i class="mdi mdi-circle-small"></i>
                                                    <span>UTC +5:30</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex-auto sm:text-end mt-2 sm:mt-0">
                                            <p class="mb-1 text-base">GITUHB</p>
                                            <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">
                                                <span>GTHB</span>
                                                <i class="mdi mdi-circle-small"></i>
                                                <span>INDEXNSE</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div id="total-investments" class=""></div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-12 xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body !p-6">
                                            <div class="flex items-center gap-3 mb-4 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar bg-primary-transparent">
                                                        <i class="bi bi-apple text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block font-semibold">Apple</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Apple Inc</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50">Apple</span>
                                                    <span class="text-success text-[13px] block">+0.28%</span>
                                                </div>
                                            </div>
                                            <div class="flex items-end justify-between flex-wrap">
                                                <div>
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50 block mb-1">CURRENT VALUE</span>
                                                    <h3 class="!font-semibold mb-0 leading-none">$170.77</h3>
                                                </div>
                                                <div id="apple-stock"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-12 xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body !p-6">
                                            <div class="flex items-center gap-3 mb-4 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar bg-secondary-transparent">
                                                        <i class="bi bi-nvidia text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block font-semibold">Nvidia</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">NVIDIA Corp</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50">Nvidia</span>
                                                    <span class="text-danger text-[13px] block">-0.93%</span>
                                                </div>
                                            </div>
                                            <div class="flex items-end justify-between flex-wrap">
                                                <div>
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50 block mb-1">CURRENT VALUE</span>
                                                    <h3 class="!font-semibold mb-0 leading-none">$124.65</h3>
                                                </div>
                                                <div id="nvidia-stock"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-12 xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body !p-6">
                                            <div class="flex items-center gap-3 mb-4 flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar bg-success-transparent">
                                                        <i class="bi bi-amazon text-lg"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block font-semibold">Amazon</span>
                                                    <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Amazon.com, Inc.</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50">Amazon</span>
                                                    <span class="text-success text-[13px] block">+0.29%</span>
                                                </div>
                                            </div>
                                            <div class="flex items-end justify-between flex-wrap">
                                                <div>
                                                    <span class="text-[13px] text-textmuted dark:text-textmuted/50 block mb-1">CURRENT VALUE</span>
                                                    <h3 class="!font-semibold mb-0 leading-none">133.09</h3>
                                                </div>
                                                <div id="amazon-stock"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <h6 class="box-title">Statistics</h6>
                                    <div class="flex gap-2">
                                        <div class="ti-btn ti-btn-outline-primary border-primary/20 ti-btn-full ti-btn-sm">Today</div>
                                        <div class="ti-btn ti-btn-outline-primary border-primary/20 ti-btn-full ti-btn-sm">Weakly</div>
                                        <div class="ti-btn ti-btn-primary border-primary/20 ti-btn-full ti-btn-sm">Yearly</div>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div id="statistics" class=""></div>
                                </div>
                                <div class="box-footer p-3 my-2">
                                    <div class="flex justify-between gap-x-6">
                                        <div class="">
                                            <div class="text-center"> <span
                                                    class="text-textmuted dark:text-textmuted/50 text-[13px] mb-1 rounded-dot dot-primary inline-block ms-2"><i class="bx bxs-circle text-primary text-[9px] me-1"></i>Stocks
                                                </span>
                                                <div><span class="h6 mb-0 font-semibold">1,624</span> </div>
                                            </div>
                                        </div>
                                        <div class="vr p-0"></div>
                                        <div class="">
                                            <div class="text-center"> <span
                                                    class="text-textmuted dark:text-textmuted/50 text-[13px] mb-1 rounded-dot dot-secondary inline-block ms-2"><i class="bx bxs-circle text-secondary text-[9px] me-1"></i>Funds
                                                </span>
                                                <div><span class="h6 mb-0 font-semibold">1,267</span></div>
                                            </div>
                                        </div>
                                        <div class="vr p-0"></div>
                                        <div class="">
                                            <div class="text-center"> <span
                                                    class="text-textmuted dark:text-textmuted/50 text-[13px] mb-1 rounded-dot dot-success inline-block ms-2"><i class="bx bxs-circle text-success text-[9px] me-1"></i>Bond
                                                </span>
                                                <div><span class="h6 mb-0 font-semibold">1,153</span> </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Watchlist
                                    </div>
                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-light border"> View All<i class="ti ti-arrow-narrow-right ms-1"></i></button>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled watchlist-list">
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/apple.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Apple</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">AAPL</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6"> $150.20</span>
                                                    <span class="text-success mb-0">+1.50%</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/google.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Google</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">GOOG</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6"> $2,500.5</span>
                                                    <span class="text-danger mb-0">-5.25%</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/microsoft.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Microsoft</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">MSFT</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6">$300.75</span>
                                                    <span class="text-success mb-0">+2.30%</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/amazon.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Amazon</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">AMZN</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6">$3,000.00</span>
                                                    <span class="text-danger mb-0">-10.50%</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/tesla.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Tesla</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">TSLA</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6">$700.80</span>
                                                    <span class="text-success mb-0">+8.00%</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-xs">
                                                        <img src="{{asset('build/assets/images/media/apps/facebook.png')}}" alt="" class="invert-1">
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);" class="font-semibold">Facebook</a>
                                                    <span class="block text-textmuted dark:text-textmuted/50">FB</span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="block mb-0 font-semibold h6">$350.40</span>
                                                    <span class="text-danger mb-0">-3.20%</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header  justify-between">
                                    <div class="box-title">My Stocks</div>
                                    <div class="ti-dropdown hs-dropdown">
                                        <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm border ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            All Stocks<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                        </a>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"> All Stocks</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Wishlist</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Stocks</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Crypto</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">ETFs</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Bonds</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="hs-accordion-group">
                                        <div class="hs-accordion p-4 border-b dark:border-defaultborder/10 border-defaultborder" id="hs-basic-no-arrow-heading-one">
                                            <a href="javascript:void(0);"
                                            class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                            aria-controls="hs-basic-no-arrow-collapse-one">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded avatar-md bg-primary-transparent svg-primary">
                                                            <i class="ri-github-line  text-xl"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto w-full">
                                                        <div class="flex justify-between">
                                                            <span class="font-semibold">GTHB (Gituhb, Demo Inc.)</span>
                                                            <span class="text-end">$12,390.02</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-textmuted dark:text-textmuted/50">12 shares</span>
                                                            <span class="text-success inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>0.14%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <div id="hs-basic-no-arrow-collapse-one"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            aria-labelledby="hs-basic-no-arrow-heading-one">
                                                <div class="justify-between block sm:flex">
                                                    <div class="flex-auto flex items-center sm:mb-0 mb-2">
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-primary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Buy">B</a>
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-secondary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Sell">S</a>
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-light ht-25 wd-25" data-bs-toggle="tooltip" data-bs-original-title="Market Cap"><i class="ti ti-chart-candle"></i></a>
                                                    </div>
                                                    <div class="flex items-center flex-wrap">
                                                        <p class="mb-0 me-3">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">High:</span>
                                                            <span class="text-success">$20,399,08</span>
                                                        </p>
                                                        <p class="mb-0">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">Low:</span>
                                                            <span class="text-danger">$11,021,36</span>
                                                        </p>
                                                    </div>
                                                </div>
                                        </div>
                                        </div>
                                        <div class="hs-accordion p-4 border-b dark:border-defaultborder/10 border-defaultborder" id="hs-basic-no-arrow-heading-two">
                                            <a href="javascript:void(0);"
                                            class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                            aria-controls="hs-basic-no-arrow-collapse-two">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded avatar-md bg-secondary-transparent text-secondary"><i class="ri ri-twitter-x-line text-xl"></i></span>
                                                    </div>
                                                    <div class="flex-auto w-full">
                                                        <div class="flex justify-between">
                                                            <span class="font-semibold">TTR (Twiter.com, Inc.)</span>
                                                            <span class="text-end">$15,526.01</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-textmuted dark:text-textmuted/50">1,290 shares</span>
                                                            <span class="text-success inline-flex items-center"><i class="ti ti-arrow-up me-1"></i>2.14%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <div id="hs-basic-no-arrow-collapse-two"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            aria-labelledby="hs-basic-no-arrow-heading-two">
                                                <div class="justify-between block sm:flex">
                                                    <div class="flex-auto flex items-center sm:mb-0 mb-2">
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-primary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Buy">B</a>
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-secondary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Sell">S</a>
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-light ht-25 wd-25" data-bs-toggle="tooltip" data-bs-original-title="Market Cap"><i class="ti ti-chart-candle"></i></a>
                                                    </div>
                                                    <div class="flex items-center flex-wrap">
                                                        <p class="mb-0 me-3">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">High:</span>
                                                            <span class="text-success">$20,399,08</span>
                                                        </p>
                                                        <p class="mb-0">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">Low:</span>
                                                            <span class="text-danger">$11,021,36</span>
                                                        </p>
                                                    </div>
                                                </div>
                                        </div>
                                        </div>
                                        <div class="hs-accordion p-4 border-b dark:border-defaultborder/10 border-defaultborder" id="hs-basic-no-arrow-heading-three">
                                        <a href="javascript:void(0);"
                                            class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                            aria-controls="hs-basic-no-arrow-collapse-three">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded avatar-md bg-warning-transparent text-warning"><i class="ri-netflix-line text-xl"></i></span>
                                                    </div>
                                                    <div class="flex-auto w-full">
                                                        <div class="flex justify-between">
                                                            <span class="font-semibold">NTFX (Netfllx.com, Inc.)</span>
                                                            <span class="text-end">$41,250.50</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-textmuted dark:text-textmuted/50">230 shares</span>
                                                            <span class="text-danger inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>4.02%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                        </a>
                                        <div id="hs-basic-no-arrow-collapse-three"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            aria-labelledby="hs-basic-no-arrow-heading-three">
                                                <div class="justify-between block sm:flex">
                                                    <div class="flex-auto flex items-center sm:mb-0 mb-2">
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-primary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Buy">B</a>
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-secondary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Sell">S</a>
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-light ht-25 wd-25" data-bs-toggle="tooltip" data-bs-original-title="Market Cap"><i class="ti ti-chart-candle"></i></a>
                                                    </div>
                                                    <div class="flex items-center flex-wrap">
                                                        <p class="mb-0 me-3">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">High:</span>
                                                            <span class="text-success">$20,399,08</span>
                                                        </p>
                                                        <p class="mb-0">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">Low:</span>
                                                            <span class="text-danger">$11,021,36</span>
                                                        </p>
                                                    </div>
                                                </div>
                                        </div>
                                        </div>
                                        <div class="hs-accordion p-4 border-b dark:border-defaultborder/10 border-defaultborder" id="hs-basic-no-arrow-heading-four">
                                            <a href="javascript:void(0);"
                                            class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                            aria-controls="hs-basic-no-arrow-collapse-three">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded avatar-md bg-info-transparent text-info"><i class="ri-angularjs-line text-xl"></i></span>
                                                    </div>
                                                    <div class="flex-auto w-full">
                                                        <div class="flex justify-between">
                                                            <span class="font-semibold">BS (Boostrap, Inc.)</span>
                                                            <span class="text-end">$30,500.15</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-textmuted dark:text-textmuted/50">325 shares</span>
                                                            <span class="text-danger inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>2.73%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <div id="hs-basic-no-arrow-collapse-four"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            aria-labelledby="hs-basic-no-arrow-heading-three">
                                                <div class="justify-between block sm:flex">
                                                    <div class="flex-auto flex items-center sm:mb-0 mb-2">
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-primary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Buy">B</a>
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-secondary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Sell">S</a>
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-light ht-25 wd-25" data-bs-toggle="tooltip" data-bs-original-title="Market Cap"><i class="ti ti-chart-candle"></i></a>
                                                    </div>
                                                    <div class="flex items-center flex-wrap">
                                                        <p class="mb-0 me-3">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">High:</span>
                                                            <span class="text-success">$20,399,08</span>
                                                        </p>
                                                        <p class="mb-0">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">Low:</span>
                                                            <span class="text-danger">$11,021,36</span>
                                                        </p>
                                                    </div>
                                                </div>
                                        </div>
                                        </div>
                                        <div class="hs-accordion p-4" id="hs-basic-no-arrow-heading-five">
                                            <a href="javascript:void(0);"
                                            class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                            aria-controls="hs-basic-no-arrow-collapse-three">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <span class="avatar avatar-rounded avatar-md bg-danger-transparent text-danger"><i class="ri-apple-line text-xl"></i></span>
                                                    </div>
                                                    <div class="flex-auto w-full">
                                                        <div class="flex justify-between">
                                                            <span class="font-semibold">AAPL (Appil, Inc.)</span>
                                                            <span class="text-end">$21,093.20</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-textmuted dark:text-textmuted/50">30 shares</span>
                                                            <span class="text-danger inline-flex items-center"><i class="ti ti-arrow-down me-1"></i>4.10%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <div id="hs-basic-no-arrow-collapse-five"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            aria-labelledby="hs-basic-no-arrow-heading-three">
                                                <div class="justify-between block sm:flex">
                                                    <div class="flex-auto flex items-center sm:mb-0 mb-2">
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-primary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Buy">B</a>
                                                        <a href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-secondary ht-25 wd-25 me-2" data-bs-toggle="tooltip" data-bs-original-title="Sell">S</a>
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-btn btn-icon ti-btn-sm ti-btn-light ht-25 wd-25" data-bs-toggle="tooltip" data-bs-original-title="Market Cap"><i class="ti ti-chart-candle"></i></a>
                                                    </div>
                                                    <div class="flex items-center flex-wrap">
                                                        <p class="mb-0 me-3">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">High:</span>
                                                            <span class="text-success">$20,399,08</span>
                                                        </p>
                                                        <p class="mb-0">
                                                            <span class="text-textmuted dark:text-textmuted/50 me-1">Low:</span>
                                                            <span class="text-danger">$11,021,36</span>
                                                        </p>
                                                    </div>
                                                </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Portfolio Value
                                    </div>
                                </div>
                                <div class="box-body pb-0">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-primary-transparent">
                                                <i class="ti ti-currency-dollar text-[1.5rem]"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-[13px]">Total Value <span class="p-2 br-5 text-success"><i class="fe fe-arrow-up-right"></i></span> </div> <h3 class="!font-semibold">$6,31,262.25</h3> <div class="text-xs"><span class="text-success inline-flex text-[13px] me-1">45%</span>Increase Since last Year</div>
                                        </div>
                                    </div>
                                    <div id="portfolio-value"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-5 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Transaction History
                                    </div>
                                    <div class="ti-dropdown hs-dropdown">
                                        <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle gap-1" data-bs-toggle="dropdown" aria-expanded="false">
                                            All<i class="ri-arrow-down-s-line align-middle inline-block"></i>
                                        </a>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Buy</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Sell</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Symbol</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Type</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Shares</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        EPA:THI
                                                    </th>
                                                    <td>
                                                        12-06-2024
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Buy</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-$1,290</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+20</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        EPA:SCB
                                                    </th>
                                                    <td>
                                                        11-06-2024
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Buy</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-$2,150</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+15</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        EPA:CGIO
                                                    </th>
                                                    <td>
                                                        11-06-2024
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">Sell</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+$22,625</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-12</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        EPA:NTIX
                                                    </th>
                                                    <td>
                                                        05-06-2024
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">Buy</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-$3,680</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+36</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        EPA:MOD
                                                    </th>
                                                    <td>
                                                        20-05-2024
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">Sell</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">+$30,750</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">-25</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="border-bottom-0">
                                                        EPA:MOD
                                                    </th>
                                                    <td class="border-bottom-0">
                                                        25-05-2024
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="badge bg-danger-transparent">Sell</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="text-success">+$13,550</span>
                                                    </td>
                                                    <td class="border-bottom-0">
                                                        <span class="text-danger">-15</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-7 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Market Movers
                                    </div>
                                    <div class="ti-dropdown hs-dropdown">
                                        <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle gap-1" data-bs-toggle="dropdown" aria-expanded="false">
                                            All<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                        </a>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Buy</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Sell</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap ">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="col">Symbol</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Price</th>
                                                    <th scope="col">1D Change</th>
                                                    <th scope="col">1D Return %</th>
                                                    <th scope="col">Volume</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        APPL
                                                    </th>
                                                    <td>
                                                        App1e Inc.<span class="font-normal text-primary text-[10px] ms-"> NASDAQ</span>
                                                    </td>
                                                    <td>
                                                        <span>$1,116.90</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">$28.9<i class="ti ti-arrow-narrow-up"></i></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">6.8%</span>
                                                    </td>
                                                    <td>
                                                        12,389.30
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        TTR
                                                    </th>
                                                    <td>
                                                        Twiter.com Inc.<span class="font-normal text-primary text-[10px] ms-1"> NYSE</span>
                                                    </td>
                                                    <td>
                                                        <span>$993.21</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">$11.6<i class="ti ti-arrow-narrow-up"></i></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">10.25%</span>
                                                    </td>
                                                    <td>
                                                        32,125.03
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        BS
                                                    </th>
                                                    <td>
                                                        Boostrap.com.<span class="font-normal text-primary text-[10px] ms-1"> NSE</span>
                                                    </td>
                                                    <td>
                                                        <span>$11.00</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">$16.0<i class="ti ti-arrow-narrow-down"></i></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">9.0%</span>
                                                    </td>
                                                    <td>
                                                        27,911.16
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        NFLX
                                                    </th>
                                                    <td>
                                                        Netfilx.com Inc.<span class="font-normal text-primary text-[10px] ms-1"> LSE</span>
                                                    </td>
                                                    <td>
                                                        <span>$161.72</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">$9.8<i class="ti ti-arrow-narrow-down"></i></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger">17.8%</span>
                                                    </td>
                                                    <td>
                                                        27,161.89
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th scope="row">
                                                        ION
                                                    </th>
                                                    <td>
                                                        Ion.com Corp.<span class="font-normal text-primary text-[10px] ms-1"> FSX</span>
                                                    </td>
                                                    <td>
                                                        <span>$52.65</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">$14.2<i class="ti ti-arrow-narrow-up"></i></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-success">30.2%</span>
                                                    </td>
                                                    <td>
                                                        65,785.01
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th scope="row"  class="border-bottom-0">
                                                        BS
                                                    </th>
                                                    <td  class="border-bottom-0">
                                                        Boostrap.com.<span class="font-normal text-primary text-[10px] ms-1"> NSE</span>
                                                    </td>
                                                    <td  class="border-bottom-0">
                                                        <span>$11.00</span>
                                                    </td>
                                                    <td  class="border-bottom-0" >
                                                        <span class="text-danger">$16.0<i class="ti ti-arrow-narrow-down"></i></span>
                                                    </td>
                                                    <td  class="border-bottom-0">
                                                        <span class="text-danger">9.0%</span>
                                                    </td>
                                                    <td  class="border-bottom-0">
                                                        27,911.16
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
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

        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Stocks Dashboard -->
        @vite('resources/assets/js/stocks-dashboard.js')

@endsection
