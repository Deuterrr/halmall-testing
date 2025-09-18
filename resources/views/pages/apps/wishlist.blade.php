
@extends('layouts.master')

@section('styles')

        <!-- sweetalert CSS"-->
        <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Wishlist</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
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
                                <div class="box-body p-4">
                                    <div class="flex justify-between items-center gap-3 flex-wrap">
                                        <div class="">
                                            <div class="flex">
                                                <h5 class="font-semibold mb-0"><span class="font-normal">Showing</span> 3456
                                                    Items</h5>
                                            </div>
                                        </div>
                                        <div class="custom-form-group mb-0 sm:w-2/4 w-full"> <input type="text"
                                                class="form-control form-control-md !rounded-full !py-3" placeholder="Search Product.."
                                                aria-label="Search Hear.."> <button
                                                class="ti-btn ti-btn-primary ti-btn-sm border-0 custom-form-btn !rounded-full px-4" type="button">Search</button> </div>
                                        <div class="sm:text-end text-start">
                                            <div class="ti-dropdown hs-dropdown">
                                                <button class="ti-btn ti-btn-outline-light border ti-dropdown-toggle hs-dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-sort-descending-2 me-1"></i> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0)">Date
                                                            Published</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0)">Most
                                                            Relevant</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0)">Price Low to
                                                            High</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0)">Price High to
                                                            Low</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$120</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$399</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">CapturePro Camera</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/12.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$567</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Stylish Headset</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-danger font-semibold mb-2"><i class="ti ti-circle-x-filled me-1"></i>Out Of Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$2,755</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$3,575</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">
                                                        Altra Pro bearua</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/3.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$673</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$756</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Alarm Clock</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/15.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-danger font-semibold mb-2"><i class="ti ti-circle-x-filled me-1"></i>Out Of Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$1,074</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$2999</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Teddy Bear Toys</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/1.jpg')}}" alt="img" class="img-fluid bg-light w-full rounded-sm">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-danger font-semibold mb-2"><i class="ti ti-circle-x-filled me-1"></i>Out Of Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$745</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$865</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Cobra Perfume</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/07.jpg')}}" alt="img" class="img-fluid bg-light rounded-sm w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                        
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$189</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$250</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Flower Pot</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/9.jpg')}}" alt="img" class="img-fluid bg-light rounded-sm w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$869</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Stylish Ladies Shoe</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/08.jpg')}}" alt="img" class="img-fluid bg-light rounded-sm w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$659</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$879</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Jasmin Perfume</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/17.jpg')}}" alt="img" class="img-fluid bg-light rounded-sm w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-success font-semibold mb-2"><i class="ti ti-circle-check-filled me-1"></i>In Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$59,753</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$79475</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">HP Laptop</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}" alt="img" class="img-fluid rounded-sm bg-light w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                                
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-danger font-semibold mb-2"><i class="ti ti-circle-x-filled me-1"></i>Out Of Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$1,255</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$1495</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Adidas Men Shoe</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary rounded-full ti-btn-sm"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 col-span-12">  
                            <div class="box card-style-3">
                                <div class="box-body p-3">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-4 pe-4">
                                            <div class="rounded-md">
                                                <a href="javascript:void(0);">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/2.jpg')}}" alt="img" class="img-fluid rounded-sm bg-light w-full">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-8">
                                            <div class="mb-2">
                                                <div class="flex-grow-1">
                                            
                                                    <div class="mb-2 flex items-start justify-between flex-wrap">
                                                        <div>
                                                            <span class="text-danger font-semibold mb-2"><i class="ti ti-circle-x-filled me-1"></i>Out Of Stock</span>
                                                            <div class="flex items-baseline text-xs">
                                                                <div class="flex items-baseline text-xs">
                                                                    <div class="min-w-fit-content">
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                                                        <span class="text-warning"><i class="bi bi-star"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="flex items-baseline">
                                                            <h6 class="text-xl font-semibold mb-0">$6,844</h6>
                                                            <span class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$7476</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-base mb-1 !font-semibold"><a href="{{url('product-details')}}">Softouch Sofa Set</a></h6>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 mt-0">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-soft-primary ti-btn-sm rounded-full"><i class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                <div class="hs-tooltip ti-main-tooltip">
                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle">
                                                        <i class="ti ti-heart me-1 text-primary text-lg"></i>
                                                        <span
                                                            class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                            role="tooltip">
                                                            Wishlist
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <nav aria-label="..." >
                        <ul class="ti-pagination float-end mb-3">
                            <li class="page-item disabled">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]">Previous</a>
                            </li>
                            <li class="page-item"><a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]"
                                    href="javascript:void(0);">1</a></li>
                            <li class="page-item " aria-current="page">
                                <a class="page-link !bg-white dark:!bg-bodybg active px-3 py-[0.375rem]"
                                    href="javascript:void(0);">2</a>
                            </li>
                            <li class="page-item " aria-current="page">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]"
                                    href="javascript:void(0);">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link !bg-white dark:!bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                            </li>
                        </ul>
                    </nav>

@endsection

@section('scripts')
	
        <!-- Sweetalerts JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

        <!-- Wishlist JS -->
        @vite('resources/assets/js/wishlist.js')

@endsection
