
@extends('layouts.master')

@section('styles')

        <!-- Dropzone CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/dropzone/dropzone.css')}}">

        <!-- Quill editor Css -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.snow.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.bubble.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Orders</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Orders</li>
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
                    <div class="box">
                        <div class="box-header justify-between">
                            <div class="box-title">
                                All Orders List
                            </div>
                        </div>
                        <div class="box-body p-0">
                            <nav class="-mb-0.5 flex sm:space-x-6 rtl:space-x-reverse border-b flex-wrap border-defaultborder dark:border-defaultborder/10" role="tablist">
                                <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary active" href="javascript:void(0);" id="underline-item-1" data-hs-tab="#allorders-pane" aria-controls="underline-1">
                                    All Orders
                                </a>
                                <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-2" data-hs-tab="#pending-pane" aria-controls="underline-2">
                                    Pending Orders
                                </a>
                                <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-3" data-hs-tab="#cancelled-pane" aria-controls="underline-3">
                                    Cancelled Orders
                                </a>
                                <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-4" data-hs-tab="#shipping-pane" aria-controls="underline-4">
                                    Shipping Orders
                                </a>
                            </nav>
                            <div class="p-4">
                                <div id="allorders-pane" role="tabpanel" >
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                            <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b border-defaultborder dark:border-defaultborder/10 bg-light flex items-center justify-between">
                                                <span class="font-semibold">ID : #139845</span>
                                                <div class="ti-dropdown hs-dropdown ms-2">
                                                    <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="border-b border-defaultborder dark:border-defaultborder/10 flex items-center justify-between p-3">
                                                <div class="flex items-center">
                                                        <span class="avatar avatar-lg me-2">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}" alt="img">
                                                        </span>
                                                        <div>
                                                        <p class="mb-1 font-semibold text-[15px]">Alta max Camera</p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">02/09/2024</span>
                                                        </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipped</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}"  alt="img">
                                                    </span>Mayor Kelly
                                                </div>
                                                <p class="mb-0 font-semibold">$1222.0</p>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Adidas Gent's Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">10/12/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>Andrew Garfield
                                            </div>
                                            <p class="mb-0 font-semibold">$299.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Yellow Ladies Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">15/05/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">shipped</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$512.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Altra bearua</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-secondary-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$1279.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/16.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Baby Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Anandh Beary
                                            </div>
                                            <p class="mb-0 font-semibold">$455.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/15.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Teddy bear Toy</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">16/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-secondary-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$2563.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/12.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Samsung Head Set</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">05/11/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipped</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                </span>Jack Miller
                                            </div>
                                            <p class="mb-0 font-semibold">$634.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/07.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Flower Pot</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">25/04/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipped</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$145.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/10.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Gent's Sweat Sweater</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">23/09/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-secondary-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                </span>Mayor Kelly
                                            </div>
                                            <p class="mb-0 font-semibold">$599.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/3.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Alarm Clock</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">14/09/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$325.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/08.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Josmin Perfume</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipped</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                </span>Jack Miller
                                            </div>
                                            <p class="mb-0 font-semibold">$779.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/9.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Ladies Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">21/07/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-secondary-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$3289.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                        <div class="">
                                            <div class="flex items-center flex-wrap overflow-auto">
                                                <div class="mb-2 sm:mb-0">
                                                    Showing <b>1</b> to <b>10</b> of <b>10</b> entries <i class="bi bi-arrow-right ms-2 font-semibold"></i>
                                                </div>
                                                <div class="ms-auto">
                                                    <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                                        <ul class="ti-pagination">
                                                            <li class="page-item disabled">
                                                                <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                                            </li>
                                                            <li class="page-item"><a class="page-link active px-3 py-[0.375rem]"
                                                                    href="javascript:void(0);">1</a></li>
                                                            <li class="page-item " aria-current="page">
                                                                <a class="page-link  px-3 py-[0.375rem]"
                                                                    href="javascript:void(0);">2</a>
                                                            </li>
                                                            <li class="page-item " aria-current="page">
                                                                <a class="page-link  px-3 py-[0.375rem]"
                                                                    href="javascript:void(0);">3</a>
                                                            </li>
                                                            <li class="page-item " aria-current="page">
                                                                <a class="page-link  px-3 py-[0.375rem]"
                                                                    href="javascript:void(0);">4</a>
                                                            </li>
                                                            <li class="page-item " aria-current="page">
                                                                <a class="page-link  px-3 py-[0.375rem]"
                                                                    href="javascript:void(0);">5</a>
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
                                    </div>
                                </div>
                                <div id="pending-pane" class="hidden" role="tabpanel">
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                            <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                                <span class="font-semibold">ID : #139845</span>
                                                <div class="ti-dropdown hs-dropdown ms-2">
                                                    <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                        <span class="avatar avatar-lg me-2">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}"  alt="img">
                                                        </span>
                                                        <div>
                                                        <p class="mb-1 font-semibold text-[15px]">Alta max Camera</p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">02/09/2024</span>
                                                        </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                    </span>Mayor Kelly
                                                </div>
                                                <p class="mb-0 font-semibold">$1222.0</p>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Adidas Gent's Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">10/12/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>Andrew Garfield
                                            </div>
                                            <p class="mb-0 font-semibold">$299.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Yellow Ladies Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">15/05/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$512.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Altra bearua</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$1279.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/16.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Baby Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Anandh Beary
                                            </div>
                                            <p class="mb-0 font-semibold">$455.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/15.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Teddy bear Toy</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">16/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$2563.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/13.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Ladies Stylish Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">05/11/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                </span>Jack Miller
                                            </div>
                                            <p class="mb-0 font-semibold">$634.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/07.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Flower Pot</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">25/04/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-warning-transparent rounded-full">Pending</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$145.0</p>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="cancelled-pane" class="hidden" role="tabpanel">
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                            <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                                <span class="font-semibold">ID : #139845</span>
                                                <div class="ti-dropdown hs-dropdown ms-2">
                                                    <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                        <span class="avatar avatar-lg me-2">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}"  alt="img">
                                                        </span>
                                                        <div>
                                                        <p class="mb-1 font-semibold text-[15px]">Alta max Camera</p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">02/09/2024</span>
                                                        </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                    </span>Mayor Kelly
                                                </div>
                                                <p class="mb-0 font-semibold">$1222.0</p>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Adidas Gent's Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">10/12/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>Andrew Garfield
                                            </div>
                                            <p class="mb-0 font-semibold">$299.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Yellow Ladies Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">15/05/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$512.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Altra bearua</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$1279.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/16.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Baby Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Anandh Beary
                                            </div>
                                            <p class="mb-0 font-semibold">$455.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/15.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Teddy bear Toy</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">16/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$2563.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/13.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Ladies Stylish Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">05/11/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                </span>Jack Miller
                                            </div>
                                            <p class="mb-0 font-semibold">$634.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/07.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Flower Pot</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">25/04/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-danger-transparent rounded-full">Cancelled</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$145.0</p>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="shipping-pane" class="hidden" role="tabpanel">
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                            <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                                <span class="font-semibold">ID : #139845</span>
                                                <div class="ti-dropdown hs-dropdown ms-2">
                                                    <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                        <span class="avatar avatar-lg me-2">
                                                        <img src="{{asset('build/assets/images/ecommerce/jpg/06.jpg')}}"  alt="img">
                                                        </span>
                                                        <div>
                                                        <p class="mb-1 font-semibold text-[15px]">Alta max Camera</p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">02/09/2024</span>
                                                        </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipping</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                    </span>Mayor Kelly
                                                </div>
                                                <p class="mb-0 font-semibold">$1222.0</p>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/02.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Adidas Gent's Shoe</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">10/12/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipping</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>Andrew Garfield
                                            </div>
                                            <p class="mb-0 font-semibold">$299.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/03.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Yellow Ladies Bag</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">15/05/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipping</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                </span>Mirinda Hers
                                            </div>
                                            <p class="mb-0 font-semibold">$512.0</p>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                                            <div class="px-3 py-2 border-b bg-light flex items-center justify-between border-defaultborder dark:border-defaultborder/10">
                                            <span class="font-semibold">ID : #139845</span>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-soft-primary my-1 btn-wave waves-light ti-btn-sm waves-effect ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                            </div>
                                            <div class="border-b flex items-center justify-between p-3 border-defaultborder dark:border-defaultborder/10">
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-lg me-2">
                                                    <img src="{{asset('build/assets/images/ecommerce/jpg/05.jpg')}}"  alt="img">
                                                    </span>
                                                    <div>
                                                    <p class="mb-1 font-semibold text-[15px]">Altra bearua</p>
                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">11/06/2024</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-transparent rounded-full">Shipping</span>
                                            </div>
                                            <div class="flex items-center justify-between px-3 py-2">
                                            <div class="flex items-center">
                                                <span class="avatar avatar-sm me-2 avatar-rounded p-1 bg-light">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </span>Simon Cowel
                                            </div>
                                            <p class="mb-0 font-semibold">$1279.0</p>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Orders JS -->
        @vite('resources/assets/js/orders.js')

@endsection
