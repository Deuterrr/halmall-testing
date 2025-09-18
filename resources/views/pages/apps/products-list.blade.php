
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Products List</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Products List</li>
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
                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                        <div class="col">
                            <div class="box shadow-none">
                                <div class="box-body">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <span class="avatar avatar-md bg-primary">
                                                <i class="ri-checkbox-circle-line text-lg"></i>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Payment Success</span>
                                            <h5 class="font-semibold mb-2 leading-none">12,754 <span
                                                    class="text-success font-semibold text-xs inline-flex items-center"><i
                                                        class="ti ti-arrow-narrow-up"></i>0.19%</span></h5>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0 mb-6" href="javascript:void(0);"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box shadow-none">
                                <div class="box-body">
                                    <div class="flex items-start gap-3 flex-wrap">
                                        <div>
                                            <span class="avatar avatar-md bg-secondary">
                                                <i class="ri-close-circle-line text-lg"></i>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Payment Cancelled</span>
                                            <h5 class="font-semibold mb-2 leading-none">895<span
                                                    class="text-danger font-semibold text-xs inline-flex items-center"><i
                                                        class="ti ti-arrow-narrow-down"></i>1.23%</span>
                                            </h5>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0 mb-6" href="javascript:void(0);"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box shadow-none">
                                <div class="box-body">
                                    <div class="flex items-start gap-3 flex-wrap">
                                        <div>
                                            <span class="avatar avatar-md bg-success">
                                                <i class="ri-group-line text-lg"></i>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Total Customers</span>
                                            <h5 class="font-semibold mb-2 leading-none">32854<span
                                                    class="text-success font-semibold text-xs inline-flex items-center"><i
                                                        class="ti ti-arrow-narrow-up"></i>0.54%</span></h5>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0 mb-6" href="javascript:void(0);"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box shadow-none">
                                <div class="box-body">
                                    <div class="flex items-start gap-3 flex-wrap">
                                        <div>
                                            <span class="avatar avatar-md bg-info">
                                                <i class="ri-box-3-line text-lg"></i>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Total Orders</span>
                                            <h5 class="font-semibold mb-2 leading-none">52675 <span
                                                    class="text-danger font-semibold text-xs inline-flex items-center"><i
                                                        class="ti ti-arrow-narrow-down"></i>0.16%</span>
                                            </h5>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0 mb-6" href="javascript:void(0);"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="box shadow-none">
                                <div class="box-body">
                                    <div class="flex items-start gap-3 flex-wrap">
                                        <div>
                                            <span class="avatar avatar-md bg-warning">
                                                <i class="ri-team-line text-lg"></i>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <span class="block mb-2">Total Sellers</span>
                                            <h5 class="font-semibold mb-2 leading-none">435<span
                                                    class="text-success font-semibold text-xs inline-flex items-center"><i
                                                        class="ti ti-arrow-narrow-up"></i>0.29%</span></h5>
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0 mb-6" href="javascript:void(0);"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Week</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Day</a></li>
                                                <li><a class="ti-dropdown-item"
                                                        href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Products List
                                    </div>
                                    <div class="flex gap-3">
                                        <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        <a href="{{url('add-products')}}" class="ti-btn ti-btn-sm !m-0 ti-btn-primary text-nowrap"><i
                                                class="ri-add-line me-1 font-medium align-middle"></i>Add Product</a>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table border border-defaultborder dark:border-defaultborder/10 text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="col">
                                                        <input class="form-check-input check-all" type="checkbox"
                                                            id="all-products" value="" aria-label="...">
                                                    </th>
                                                    <th scope="col">Product</th>
                                                    <th scope="col">Category</th>
                                                    <th scope="col">Price</th>
                                                    <th scope="col">Stock</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Seller</th>
                                                    <th scope="col">Published</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product1" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-primary-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/1.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Wooden Sofa</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Accusam Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Electronic</span>
                                                    </td>
                                                    <td>$1,299</td>
                                                    <td>283</td>
                                                    <td><span class="badge bg-primary-transparent">Published</span></td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Mayor Kelly</a>
                                                        </div>
                                                    </td>
                                                    <td>24,Nov 2023 - 04:42PM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product2" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-secondary-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/14.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Altra Pro Max Camera</a>
                                                                </p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Saftynic Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Furniture</span>
                                                    </td>
                                                    <td>$799</td>
                                                    <td>98</td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">Unpublished</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Andrew Garfield </a>
                                                        </div>
                                                    </td>
                                                    <td>18,Nov 2023 - 06:53AM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product5" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-success-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/33.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Jasmin Perfume</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Assian Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Electronic</span>
                                                    </td>
                                                    <td>$2,499</td>
                                                    <td>194</td>
                                                    <td><span class="badge bg-primary-transparent">Published</span></td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Simon Cowel </a>
                                                        </div>
                                                    </td>
                                                    <td>12,Aug 2023 - 11:21AM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product6" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-info-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/10.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Alarm Clock</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Trends Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Clothing</span>
                                                    </td>
                                                    <td>$899</td>
                                                    <td>267</td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">Unpublished</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Mirinda Hers</a>
                                                        </div>
                                                    </td>
                                                    <td>05,Sep 2023 - 10:14AM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product7" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-warning-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/34.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Children School Bag</a>
                                                                </p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Topstyle Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Clothing</span>
                                                    </td>
                                                    <td>$499</td>
                                                    <td>143</td>
                                                    <td><span class="badge bg-primary-transparent">Published</span></td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Simon Cowel</a>
                                                        </div>
                                                    </td>
                                                    <td>18,Nov 2023 - 14:35PM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product8" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-pink-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/31.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Ladies Hand Bag</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Licker Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Watches</span>
                                                    </td>
                                                    <td>$999</td>
                                                    <td>365</td>
                                                    <td><span class="badge bg-primary-transparent">Published</span></td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Mirinda Hers</a>
                                                        </div>
                                                    </td>
                                                    <td>27,Nov 2023 - 05:12AM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="product-list">
                                                    <td class="product-checkbox"><input class="form-check-input"
                                                            type="checkbox" id="product9" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span
                                                                class="avatar avatar-md avatar-square bg-info-transparent p-1"><img
                                                                    src="{{asset('build/assets/images/ecommerce/png/35.png')}}"
                                                                    class="w-full h-100" alt="..."></span>
                                                            <div class="ms-2">
                                                                <p class="font-semibold mb-0 flex items-center"><a
                                                                        href="javascript:void(0);">Samsung Headset</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Adidas Brand</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>Footware</span>
                                                    </td>
                                                    <td>$1,499</td>
                                                    <td>257</td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">Unpublished</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center font-semibold">
                                                            <span class="avatar avatar-sm p-1 bg-light me-2 avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);">Jhon Trendy</a>
                                                        </div>
                                                    </td>
                                                    <td>29,Nov 2023 - 16:32PM</td>
                                                    <td>
                                                        <div class="hstack gap-2 text-[15px]">
                                                            <a aria-label="anchor" href="{{url('edit-products')}}"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary"><i
                                                                    class="ri-edit-line"></i></a>
                                                            <a aria-label="anchor" href="javascript:void(0);"
                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger product-btn"><i
                                                                    class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <div class="flex items-center flex-wrap overflow-auto">
                                        <div class="mb-2 sm:mb-0">
                                            Showing <b>1</b> to <b>5</b> of <b>10</b> entries <i
                                                class="bi bi-arrow-right ms-2 font-semibold"></i>
                                        </div>
                                        <div class="ms-auto">
                                            <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                                <ul class="ti-pagination">
                                                    <li class="page-item disabled">
                                                        <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link active px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">1</a></li>
                                                    <li class="page-item " aria-current="page"><a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">2</a></li>
                                                    <li class="page-item " aria-current="page"><a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">3</a></li>
                                                    <li class="page-item " aria-current="page"><a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">4</a></li>
                                                    <li class="page-item " aria-current="page"><a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">5</a></li>
                                                    <li class="page-item">
                                                        <a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-2 -->

@endsection

@section('scripts')
	


@endsection
