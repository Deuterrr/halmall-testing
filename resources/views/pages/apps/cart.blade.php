
@extends('layouts.master')

@section('styles')

        <!-- Sweet Alerts Css -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Cart</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Cart</li>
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
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box overflow-hidden" id="cart-container-delete">
                                <div class="box-header">
                                    <div class="box-title">Cart Items</div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="row" class="ps-4">
                                                        <input class="form-check-input"
                                                            type="checkbox" id="checkboxNoLabeljob1" value=""
                                                            aria-label="...">
                                                        </th>
                                                    <th>
                                                        Product Name
                                                    </th>
                                                    <th>
                                                        Price
                                                    </th>
                                                    <th>
                                                        Color
                                                    </th>
                                                    <th>
                                                        Quantity
                                                    </th>
                                                    <th>
                                                        Expected Delivery
                                                    </th>
                                                    <th>
                                                        Total
                                                    </th>
                                                    <th>
                                                        Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="checkboxNoLabeljob6" value="" aria-label="...">
                                                        </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-3">
                                                                <span class="avatar avatar-xxl p-1 border border-defaultborder dark:border-defaultborder/10">
                                                                    <span
                                                                        class="avatar avatar-xl p-1 bg-primary-transparent">
                                                                        <img src="{{asset('build/assets/images/ecommerce/png/1.png')}}"
                                                                            alt="">
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="mb-1 text-sm font-semibold">
                                                                    <a href="javascript:void(0);">Loveseat Compact sofa</a>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="me-1">23 Items Remianing</span>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="badge bg-success-transparent">30% Shipping
                                                                        Discount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="font-semibold text-sm">
                                                            $459
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="font-semibold">Color : </span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="p-2 text-sm text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false"> Black
                                                                    <i
                                                                        class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Brown</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Gray</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Green</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="product-quantity-container">
                                                        <div class="">
                                                            <div class="input-group p-[0.375rem] rounded-sm !border border-defaultborder dark:border-defaultborder/5 bg-light flex-nowrap">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg  input-group-text flex-auto product-quantity-minus"><i
                                                                        class="ri-subtract-line"></i></button>
                                                                <input type="text"
                                                                    class="form-control form-control-sm border-0 text-center !bg-light !w-[35px] dark:!bg-light"
                                                                    aria-label="quantity" id="product-quantity1" value="2">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-plus"><i
                                                                        class="ri-add-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="!text-center"><span
                                                            class="badge bg-primary-transparent !rounded-full">2
                                                            Days</span></td>
                                                    <td>
                                                        <div class="text-sm font-semibold">
                                                            $918
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="{{url('wishlist')}}"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-primary !rounded-full me-1">
                                                            <i
                                                            class="ri-heart-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Add To Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-secondary !rounded-full btn-delete">
                                                            <i class="ri-delete-bin-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Remove From cart
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox"
                                                            id="checkboxNoLabeljob2" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-3">
                                                                <span class="avatar avatar-xxl p-1 border border-defaultborder dark:border-defaultborder/10">
                                                                    <span
                                                                        class="avatar avatar-xl p-1 bg-secondary-transparent">
                                                                        <img src="{{asset('build/assets/images/ecommerce/png/14.png')}}"
                                                                            alt="">
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="mb-1 text-sm font-semibold">
                                                                    <a href="javascript:void(0);">Sony Alpha a7 Camera</a>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="me-1">05 Items Remianing</span>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="badge bg-primary-transparent">65% Merchant
                                                                        Discount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="font-semibold text-sm">
                                                            $129
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="font-semibold">Color : </span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="p-2 text-sm text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false"> Orange
                                                                    <i
                                                                        class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Brown</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Gray</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Green</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="product-quantity-container">
                                                        <div class="">
                                                            <div class="input-group p-[0.375rem] border rounded-sm !border-defaultborder dark:!border-defaultborder/5 bg-light flex-nowrap">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-minus"><i
                                                                        class="ri-subtract-line"></i></button>
                                                                <input type="text"
                                                                    class="form-control form-control-sm border-0 text-center !bg-light  !w-[35px] dark:!bg-light"
                                                                    aria-label="quantity" id="product-quantity2" value="2">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-plus"><i
                                                                        class="ri-add-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="!text-center"><span
                                                            class="badge bg-secondary-transparent !rounded-full">5
                                                            Days</span></td>
                                                    <td>
                                                        <div class="text-sm font-semibold">
                                                            $129
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="{{url('wishlist')}}"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-primary !rounded-full me-1">
                                                            <i
                                                            class="ri-heart-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Add To Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-secondary !rounded-full btn-delete">
                                                            <i class="ri-delete-bin-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Remove From cart
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox"
                                                            id="checkboxNoLabeljob3" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-3">
                                                                <span class="avatar avatar-xxl p-1 border border-defaultborder dark:border-defaultborder/10">
                                                                    <span
                                                                        class="avatar avatar-xl p-1 bg-success-transparent">
                                                                        <img src="{{asset('build/assets/images/ecommerce/png/33.png')}}"
                                                                            alt="">
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="mb-1 text-sm font-semibold">
                                                                    <a href="javascript:void(0);">Classic oriental fragrance
                                                                        Perfume</a>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="me-1">12 Items Remianing</span>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="badge bg-primary-transparent">12% Merchant
                                                                        Discount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="font-semibold text-sm">
                                                            $249
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="font-semibold">Color : </span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="p-2 text-sm text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false"> Pink <i
                                                                        class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Brown</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Gray</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Green</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="product-quantity-container">
                                                        <div class="">
                                                            <div class="input-group border p-[0.375rem] rounded-sm border-defaultborder dark:!border-defaultborder/5 bg-light flex-nowrap">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-minus"><i
                                                                        class="ri-subtract-line"></i></button>
                                                                <input type="text"
                                                                    class="form-control form-control-sm border-0 text-center !bg-light  !w-[35px] dark:!bg-light"
                                                                    aria-label="quantity" id="product-quantity3" value="2">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-plus"><i
                                                                        class="ri-add-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="!text-center"><span
                                                            class="badge bg-success-transparent !rounded-full">3
                                                            Days</span></td>
                                                    <td>
                                                        <div class="text-sm font-semibold">
                                                            $498
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="{{url('wishlist')}}"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-primary !rounded-full me-1">
                                                            <i
                                                            class="ri-heart-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Add To Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-secondary !rounded-full btn-delete">
                                                            <i class="ri-delete-bin-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Remove From cart
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox"
                                                            id="checkboxNoLabeljob4" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-3">
                                                                <span class="avatar avatar-xxl p-1 border border-defaultborder dark:border-defaultborder/10">
                                                                    <span class="avatar avatar-xl p-1 bg-pink-transparent">
                                                                        <img src="{{asset('build/assets/images/ecommerce/png/31.png')}}"
                                                                            alt="">
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="mb-1 text-sm font-semibold">
                                                                    <a href="javascript:void(0);">Babypink Ladies
                                                                        handbag</a>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="me-1">09 Items Remianing</span>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="badge bg-success-transparent">75% Shipping
                                                                        Discount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="font-semibold text-sm">
                                                            $249
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="font-semibold">Color : </span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="p-2 text-sm text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">Green<i
                                                                        class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Brown</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Gray</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Yellow</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="product-quantity-container">
                                                        <div class="">
                                                            <div class="input-group p-[0.375rem] border rounded-sm !border-defaultborder dark:!border-defaultborder/5 bg-light flex-nowrap">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-minus"><i
                                                                        class="ri-subtract-line"></i></button>
                                                                <input type="text"
                                                                    class="form-control form-control-sm border-0 text-center !bg-light  !w-[35px] dark:!bg-light"
                                                                    aria-label="quantity" id="product-quantity4" value="2">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-plus"><i
                                                                        class="ri-add-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="!text-center"><span
                                                            class="badge bg-info-transparent !rounded-full">4 Days</span>
                                                    </td>
                                                    <td>
                                                        <div class="text-sm font-semibold">
                                                            $498
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="{{url('wishlist')}}"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-primary !rounded-full me-1">
                                                            <i
                                                            class="ri-heart-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Add To Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-secondary !rounded-full btn-delete">
                                                            <i class="ri-delete-bin-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Remove From cart
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox"
                                                            id="checkboxNoLabeljob5" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-3">
                                                                <span class="avatar avatar-xxl p-1 border border-defaultborder dark:border-defaultborder/10">
                                                                    <span
                                                                        class="avatar avatar-xl p-1 bg-warning-transparent">
                                                                        <img src="{{asset('build/assets/images/ecommerce/png/37.png')}}"
                                                                            alt="">
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="mb-1 text-sm font-semibold">
                                                                    <a href="javascript:void(0);">Yellow Gents Shoe</a>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="me-1">52 Items Remianing</span>
                                                                </div>
                                                                <div class="mb-1">
                                                                    <span class="badge bg-primary-transparent">15% Merchant
                                                                        Discount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="font-semibold text-sm">
                                                            $1,299
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="font-semibold">Color : </span>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="p-2 text-sm text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">Black<i
                                                                        class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Brown</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Gray</a></li>
                                                                    <li><a class="ti-dropdown-item"
                                                                            href="javascript:void(0);">Yellow</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="product-quantity-container">
                                                        <div class="">
                                                            <div class="input-group p-[0.375rem] border rounded-sm !border-defaultborder dark:!border-defaultborder/5 bg-light flex-nowrap">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-minus"><i
                                                                        class="ri-subtract-line"></i></button>
                                                                <input type="text"
                                                                    class="form-control form-control-sm border-0 text-center !bg-light  !w-[35px] dark:!bg-light"
                                                                    aria-label="quantity" id="product-quantity5" value="2">
                                                                <button
                                                                    class="ti-btn ti-btn-icon bg-white dark:bg-bodybg !border border-defaultborder dark:border-defaultborder/10 input-group-text flex-auto product-quantity-plus"><i
                                                                        class="ri-add-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="!text-center"><span
                                                            class="badge bg-primary-transparent !rounded-full">2
                                                            Days</span></td>
                                                    <td>
                                                        <div class="text-sm font-semibold">
                                                            $1,299
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="{{url('wishlist')}}"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-primary !rounded-full me-1">
                                                            <i
                                                            class="ri-heart-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Add To Wishlist
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="hs-tooltip ti-main-tooltip">
                                                            <a href="javascript:void(0);"
                                                            class="ti-tooltip-toggle ti-btn ti-btn-icon ti-btn-soft-secondary !rounded-full btn-delete">
                                                            <i class="ri-delete-bin-line"></i>
                                                                <span
                                                                    class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                    role="tooltip">
                                                                    Remove From cart
                                                                </span>
                                                            </a>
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
                                                    <li class="page-item"><a class="page-link px-3 py-[0.375rem] !border-0"
                                                            href="javascript:void(0);">3</a></li>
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
                            <div class="box shadow-none hidden" id="cart-empty-cart">
                                <div class="box-header">
                                    <div class="box-title">
                                        Empty Cart
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="cart-empty text-center">
                                        <span class="svg-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" width="24" height="24"
                                                viewbox="0 0 24 24">
                                                <path
                                                    d="M18.6 16.5H8.9c-.9 0-1.6-.6-1.9-1.4L4.8 6.7c0-.1 0-.3.1-.4.1-.1.2-.1.4-.1h17.1c.1 0 .3.1.4.2.1.1.1.3.1.4L20.5 15c-.2.8-1 1.5-1.9 1.5zM5.9 7.1 8 14.8c.1.4.5.8 1 .8h9.7c.5 0 .9-.3 1-.8l2.1-7.7H5.9z" />
                                                <path
                                                    d="M6 10.9 3.7 2.5H1.3v-.9H4c.2 0 .4.1.4.3l2.4 8.7-.8.3zM8.1 18.8 6 11l.9-.3L9 18.5z" />
                                                <path
                                                    d="M20.8 20.4h-.9V20c0-.7-.6-1.3-1.3-1.3H8.9c-.7 0-1.3.6-1.3 1.3v.5h-.9V20c0-1.2 1-2.2 2.2-2.2h9.7c1.2 0 2.2 1 2.2 2.2v.4z" />
                                                <path
                                                    d="M8.9 22.2c-1.2 0-2.2-1-2.2-2.2s1-2.2 2.2-2.2c1.2 0 2.2 1 2.2 2.2s-1 2.2-2.2 2.2zm0-3.5c-.7 0-1.3.6-1.3 1.3 0 .7.6 1.3 1.3 1.3.8 0 1.3-.6 1.3-1.3 0-.7-.5-1.3-1.3-1.3zM18.6 22.2c-1.2 0-2.2-1-2.2-2.2s1-2.2 2.2-2.2c1.2 0 2.2 1 2.2 2.2s-.9 2.2-2.2 2.2zm0-3.5c-.8 0-1.3.6-1.3 1.3 0 .7.6 1.3 1.3 1.3.7 0 1.3-.6 1.3-1.3 0-.7-.5-1.3-1.3-1.3z" />
                                            </svg>
                                        </span>
                                        <h3 class="font-bold mb-1">Your Cart is Empty</h3>
                                        <h5 class="mb-3">Add some items to make me happy :)</h5>
                                        <a href="{{url('products')}}" class="ti-btn ti-btn-primary btn-wave m-3"
                                            data-abc="true">continue shopping <i class="bi bi-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Summery</div>
                                </div>
                                <div class="box-body">
                                    <div class="alert alert-secondary text-center" role="alert">
                                        <div class="flex justify-between align-items-center">
                                            <span class="font-semibold text-sm"><i
                                                    class="ri-coupon-line text-sm me-1"></i>HAPPY2024</span>
                                            <a href="javascript:void(0);" class="text-secondary text-sm font-semibold">Apply</a>
                                        </div>
                                    </div>
                                    <h6 class="font-semibold mb-3">Dispatch Options :</h6>
                                    <nav class="flex gap-2 cart-navs disaptch-tabs mb-3" aria-label="Tabs" role="tablist">
                                        <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-primary dark:hs-tab-active:bg-transparent dark:hs-tab-active:text-defaulttextcolor -mb-px py-2 px-2 inline-flex items-center gap-2  text-sm font-medium text-center border border-defaultborder dark:border-defaultborder/10 text-defaulttextcolor rounded-sm  dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300 active" id="hs-tab-js-behavior-item-1" data-hs-tab="#hs-tab-js-behavior-1" aria-controls="hs-tab-js-behavior-1">
                                            <svg class="" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    fill="#000000" viewBox="0 0 256 256">
                                                    <path
                                                        d="M216,116.69V216H152V152H104v64H40V116.69l82.34-82.35a8,8,0,0,1,11.32,0Z"
                                                        opacity="0.2"></path>
                                                    <path
                                                        d="M240,208H224V136l2.34,2.34A8,8,0,0,0,237.66,127L139.31,28.68a16,16,0,0,0-22.62,0L18.34,127a8,8,0,0,0,11.32,11.31L32,136v72H16a8,8,0,0,0,0,16H240a8,8,0,0,0,0-16ZM48,120l80-80,80,80v88H160V152a8,8,0,0,0-8-8H104a8,8,0,0,0-8,8v56H48Zm96,88H112V160h32Z">
                                                    </path>
                                                </svg>Home Delivery
                                                <span class="float-end text-primary text-base"><i
                                                        class="ri-check-double-line active-check-icon hidden"></i></span>
                                        </button>
                                        <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-primary  dark:hs-tab-active:bg-transparent dark:hs-tab-active:text-defaulttextcolor -mb-px py-2 px-2 inline-flex items-center gap-2  text-sm font-medium text-center border border-defaultborder dark:border-defaultborder/10 text-defaulttextcolor rounded-sm dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" id="hs-tab-js-behavior-item-2" data-hs-tab="#hs-tab-js-behavior-2" aria-controls="hs-tab-js-behavior-2">
                                            <svg class="" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    fill="#000000" viewBox="0 0 256 256">
                                                    <path
                                                        d="M136,32V216H40V85.35a8,8,0,0,1,3.56-6.66l80-53.33A8,8,0,0,1,136,32Z"
                                                        opacity="0.2"></path>
                                                    <path
                                                        d="M240,208H224V96a16,16,0,0,0-16-16H144V32a16,16,0,0,0-24.88-13.32L39.12,72A16,16,0,0,0,32,85.34V208H16a8,8,0,0,0,0,16H240a8,8,0,0,0,0-16ZM208,96V208H144V96ZM48,85.34,128,32V208H48ZM112,112v16a8,8,0,0,1-16,0V112a8,8,0,1,1,16,0Zm-32,0v16a8,8,0,0,1-16,0V112a8,8,0,1,1,16,0Zm0,56v16a8,8,0,0,1-16,0V168a8,8,0,0,1,16,0Zm32,0v16a8,8,0,0,1-16,0V168a8,8,0,0,1,16,0Z">
                                                    </path>
                                                </svg>Local Pickup
                                                <span class="float-end text-primary text-base"><i
                                                        class="ri-check-double-line active-check-icon hidden"></i></span>
                                        </button>
                                    </nav>
                                    <div class="">
                                        <div id="hs-tab-js-behavior-1" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-1">
                                            <div class="table-responsive">
                                                <table class="table text-nowrap table-borderless border  border-defaultborder dark:border-defaultborder/10 rounded mb-3">
                                                    <tbody>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Sub Total</span></td>
                                                            <td class="!text-end"> <span class="text-sm font-semibold"> 3,458
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Delivery <span
                                                                        class="text-xs text-primary ms-1">(2 Items)</span></span>
                                                            </td>
                                                            <td class="!text-end"> <span class="text-sm font-semibold"> +32
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Pickup Point <span
                                                                        class="text-xs text-primary ms-1">(1
                                                                        Item)</span></span></td>
                                                            <td class="!text-end"> <span
                                                                    class="text-sm text-danger font-semibold"> Free
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Over All Discount</span>
                                                            </td>
                                                            <td class="!text-end "> <span class="text-sm font-semibold">-
                                                                    15%</span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Shipping Charges</span></td>
                                                            <td class="!text-end text-sm"> <span class="text-sm font-semibold">0
                                                                    (Free)</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Tex</span></td>
                                                            <td class="!text-end text-sm font-semibold"> +25% </td>
                                                        </tr>
                                                        <tr class="border-t border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td class=""><span class="text-sm !text-success">HAPPY2024</span>
                                                            </td>
                                                            <td class="!text-end !text-success"> <i
                                                                    class="ri-checkbox-circle-line text-lg"></i> </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td class=""><span class="font-semibold text-sm">Total</span>
                                                            </td>
                                                            <td class="!text-end "> <span
                                                                    class="font-semibold text-sm">$40,020</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="hs-tab-js-behavior-2" class="hidden" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-2">
                                            <div class="table-responsive">
                                                <table class="table text-nowrap table-borderless border border-defaultborder dark:border-defaultborder/10 rounded mb-3">
                                                    <tbody>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Sub Total</span></td>
                                                            <td class="!text-end"> <span class="text-sm font-semibold"> 3,458
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class="">
                                                                <span class="text-sm">Delivery
                                                                    <span class="text-xs text-primary ms-1">(2
                                                                        Items)
                                                                    </span>
                                                                </span>
                                                            </td>
                                                            <td class="!text-end"> <span class="text-sm font-semibold"> 0 (Free)
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Pickup Point <span
                                                                        class="text-xs text-primary ms-1">(1
                                                                        Item)</span></span></td>
                                                            <td class="!text-end"> <span
                                                                    class="text-sm text-danger font-semibold"> Free
                                                                </span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Over All Discount</span>
                                                            </td>
                                                            <td class="!text-end "> <span class="text-sm font-semibold">-
                                                                    15%</span> </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Shipping Charges</span></td>
                                                            <td class="!text-end text-sm"> <span class="text-sm font-semibold">0
                                                                    (Free)</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="">
                                                            <td class=""><span class="text-sm">Tex</span></td>
                                                            <td class="!text-end text-sm font-semibold"> +25% </td>
                                                        </tr>
                                                        <tr class="border-t border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td class=""><span class="text-sm !text-success">HAPPY2024</span>
                                                            </td>
                                                            <td class="!text-end !text-success"> <i
                                                                    class="ri-checkbox-circle-line text-lg"></i> </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td class=""><span class="font-semibold text-sm">Total</span>
                                                            </td>
                                                            <td class="!text-end "> <span
                                                                    class="font-semibold text-sm">$39,094</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center mt-0 flex-wrap"> <a href="{{url('checkout')}}"
                                            class="ti-btn ti-btn-secondary ti-btn-w-lg m-1 flex-auto">Check
                                            Out <i class="ti ti-arrow-right me-2"></i></a> <a href="{{url('products')}}"
                                            class="ti-btn ti-btn-primary flex-auto m-1">Continue Shopping <i
                                                class="ti ti-arrow-right me-2"></i></a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')

        <!-- Sweet Alerts JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

        <!-- Cart JS -->
        @vite('resources/assets/js/cart.js')

@endsection
