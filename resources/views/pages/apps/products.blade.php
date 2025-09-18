
@extends('layouts.master')

@section('styles')

        <!-- noioslider CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/nouislider/nouislider.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Products</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light me-2">
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade
                            </button>
                            <button class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light">
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report
                            </button>
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start::row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-body p-3">
                                    <div class="flex justify-between items-center gap-y-2 flex-wrap">
                                        <div class="sm:mb-0 mb-2">
                                            <div class="flex">
                                                <h5 class="!font-semibold mb-0"><span class="font-normal">Showing</span>
                                                    3456
                                                    Items</h5>
                                            </div>
                                        </div>
                                        <div class="custom-form-group mb-2 sm:w-[50%] w-full sm:mb-0"> <input type="text"
                                                class="form-control form-control-md !py-3" placeholder="Search Product.."
                                                aria-label="Search Hear.."> <button
                                                class="ti-btn ti-btn-primary ti-btn-sm border-0 custom-form-btn px-3"
                                                type="button">Search</button> </div>
                                        <div class="sm:text-end text-start">
                                            <div class="">
                                                <div class="ti-dropdown hs-dropdown">
                                                    <button
                                                        class="ti-btn ti-btn-outline-light border ti-dropdown-toggle hs-dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-sort-descending-2 me-1"></i> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Date
                                                                Published</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Most
                                                                Relevant</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Price Low
                                                                to
                                                                High</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0)">Price High
                                                                to
                                                                Low</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-primary rounded-sm py-1 top-left-badge">24% Off</span>
                                            <div class="card-img-top p-2 border-bottom border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-primary-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/1.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Lightweight Sofa</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(563)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Patagonia</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$11846</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$12957</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-secondary rounded-sm py-1 top-left-badge">75% Off</span>
                                            <div class="card-img-top border-bottom p-2 border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2  bg-secondary-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/14.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Altra Pro
                                                        Max Camera</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(235)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Stella
                                                            McCartney</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$2965</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$3675</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-success rounded-sm py-1 top-left-badge">92% Off</span>
                                            <div class="card-img-top border-bottom p-2 border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-success-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/33.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Perfume</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(1025)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Reformation</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$256</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$345</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-info rounded-sm py-1 top-left-badge">35% Off</span>
                                            <div class="card-img-top p-2 border-bottom border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-info-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/10.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Alaram
                                                        Clock</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(674)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Supreme</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$974</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$1200</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-warning rounded-sm py-1 top-left-badge">25% Off</span>
                                            <div class="card-img-top p-2 border-bottom border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-warning-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/37.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Lightweight Sneakers</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(874)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Stealth
                                                            Series</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$771</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$880</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-tealmain rounded-sm py-1 top-left-badge">54% Off</span>
                                            <div class="card-img-top p-2 border-bottom border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-teal-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/35.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Samsung
                                                        Headset</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(874)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Givenchy</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$11,856</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$12,764</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-pinkmain rounded-sm py-1 top-left-badge">43% Off</span>
                                            <div class="card-img-top p-2 border-bottom border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-pink-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/31.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Ladies
                                                        Stylish Hand bag</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(453)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Balenciaga</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$640</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 lg:col-span-6 xl:col-span-4 sm:col-span-6 col-span-12">
                                    <div class="box card-style-2">
                                        <div class="box-body p-0">
                                            <span class="badge bg-danger rounded-sm py-1 top-left-badge">37% Off</span>
                                            <div class="card-img-top border-bottom p-2 border-block-end-dashed">
                                                <div class="btns-container-1 items-center gap-1">
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('product-details')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-primary">
                                                            <i class="ti ti-eye"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Quick View
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('wishlist')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-secondary">
                                                            <i class="ti ti-heart align-center"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Add to Wishlist
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="hs-tooltip ti-main-tooltip">
                                                        <a href="{{url('cart')}}"
                                                            class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-success">
                                                            <i class="ti ti-shopping-cart"></i>
                                                            <span
                                                                class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                role="tooltip">
                                                                Move To Cart
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="img-box-2 bg-danger-transparent"> <img
                                                        src="{{asset('build/assets/images/ecommerce/png/36.png')}}" alt="img"
                                                        class="scale-img img-fluid w-full rounded-sm">
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-1 font-semibold text-base"><a
                                                        href="{{url('product-details')}}">Flower
                                                        Pot</a></h6>
                                                <div class="flex items-end justify-between flex-wrap">
                                                    <div class="flex-grow-1">
                                                        <div class="flex items-baseline text-[11px]">
                                                            <div class="min-w-fit-content"> <span class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-fill"></i></span> <span
                                                                    class="text-warning"><i
                                                                        class="bi bi-star-half"></i></span> </div>
                                                            <p
                                                                class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                <span>(12)</span> <span>Ratings</span>
                                                            </p>
                                                        </div> <a href="javascript:void(0);"
                                                            class="text-primary1 text-[13px] font-semibold">Louis
                                                            Vuitton</a>
                                                    </div>
                                                    <div class="min-w-fit-content">
                                                        <h5 class="font-semibold mb-0">$499</h5> <span
                                                            class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$540</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3 pt-0 grid">
                                                <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="md:col-span-12 col-span-12">
                                    <!-- Start::pagination -->
                                    <nav aria-label="..." class="">
                                        <ul class="ti-pagination float-end mb-4">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                            </li>
                                            <li class="page-item"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">1</a></li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link bg-white dark:bg-bodybg active px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">2</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                    <!-- End::pagination -->
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box products-navigation-card">
                                <div class="box-body p-0">
                                    <div class="p-4 border-b dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-2">Categories</h6>
                                        <div class="mt-2">
                                            <input type="text" class="form-control" placeholder="Search"
                                                aria-label="Search">
                                        </div>
                                        <div class="px-2 py-3 pb-0">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-1">
                                                <label class="form-check-label" for="c-1">
                                                    All Items
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-2">
                                                <label class="form-check-label" for="c-2">
                                                    Women
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-3">
                                                <label class="form-check-label" for="c-3">
                                                    Men
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input me-2" type="checkbox" value="" id="c-4">
                                                <label class="form-check-label" for="c-4">
                                                    Kids
                                                </label>
                                            </div>
                                            <a href="javascript:void(0);"
                                                class="text-decoration-underline text-primary">View All</a>
                                        </div>
                                    </div>
                                    <div class="p-4 border-b dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-0">Price Range</h6>
                                        <div class="px-2 py-3 pb-0">
                                            <div id="nonlinear"></div>
                                            <div class="flex mt-4 flex-wrap gap-2">
                                                <div class="font-semibold px-3 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10">$<span
                                                        id="lower-value"></span></div>
                                                <span class="font-semibold px-2 py-1">-</span>
                                                <div class="font-semibold px-3 py-1 border rounded-sm border-defaultborder dark:border-defaultborder/10">$<span
                                                        id="upper-value"></span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 border-b dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Sizes</h6>
                                        <select class="form-control" data-trigger name="choices-single-default"
                                            id="choices-single-default">
                                            <option value="">Select Size</option>
                                            <option value="Choice 1">Medium</option>
                                            <option value="Choice 2">Small</option>
                                            <option value="Choice 3">Large</option>
                                        </select>
                                    </div>
                                    <div class="p-4 border-b dark:border-defaultborder/10">
                                        <h6 class="font-semibold mb-3">Brand</h6>
                                        <select class="form-control" data-trigger name="choices-single-default"
                                            id="choices-single-default1">
                                            <option value="">Select Size</option>
                                            <option value="Choice 1">Cateye</option>
                                            <option value="Choice 2">Adidas</option>
                                            <option value="Choice 3">Trends</option>
                                        </select>
                                    </div>
                                    <div class="p-4">
                                        <h6 class="font-semibold mb-3">Color</h6>
                                        <div class="flex gap-3 flex-wrap">
                                            <button type="button" aria-label="button" class="ti-btn bg-primary-transparent border border-primary color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-secondary-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-danger-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-warning-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-success-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-purple-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-teal-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-info-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                            <button type="button" aria-label="button" class="ti-btn bg-pink-transparent color-btn me-2 mb-1">
                                                <i class="ri-circle-fill text-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 border-top text-center">
                                        <button class="ti-btn ti-btn-secondary !me-2 mb-2">Clear All</button>
                                        <button class="ti-btn ti-btn-primary mb-2">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- noUiSlider JS -->
        <script src="{{asset('build/assets/libs/nouislider/nouislider.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/wnumb/wNumb.min.js')}}"></script>
        @vite('resources/assets/js/ecommerce-price-range.js')

@endsection
