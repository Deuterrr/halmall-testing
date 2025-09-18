
@extends('layouts.master')

@section('styles')

        <!-- glightbox Css -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

        <!-- Swiper Css -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
        
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Product Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Product Details</li>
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
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6 mb-4">
                                <div class="sm:col-span-2 col-span-12">
                                    <div class="swiper swiper-view-details !rounded-none">
                                        <div class="swiper-wrapper sm:!block flex">
                                            <div class="swiper-slide sm:!w-full mb-6 p-2">
                                                <img class="img-fluid bg-primary-transparent p-1"
                                                    src="{{asset('build/assets/images/ecommerce/png/5.png')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide sm:!w-full mb-6 p-2">
                                                <img class="img-fluid bg-secondary-transparent p-1"
                                                    src="{{asset('build/assets/images/ecommerce/png/4.png')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide sm:!w-full mb-6 p-2">
                                                <img class="img-fluid bg-success-transparent p-1"
                                                    src="{{asset('build/assets/images/ecommerce/png/3.png')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide sm:!w-full p-2">
                                                <img class="img-fluid bg-info-transparent p-1"
                                                    src="{{asset('build/assets/images/ecommerce/png/2.png')}}" alt="img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sm:col-span-10 col-span-12">
                                    <div class="swiper swiper-preview-details !bg-white dark:!bg-bodybg !p-4 product-details-page">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide" id="img-container">
                                                <img class="img-fluid bg-light" src="{{asset('build/assets/images/ecommerce/png/38.png')}}"
                                                    alt="img">
                                            </div>
                                            <div class="swiper-slide image-container">
                                                <img class="img-fluid bg-light" src="{{asset('build/assets/images/ecommerce/png/39.png')}}"
                                                    alt="img">
                                            </div>
                                            <div class="swiper-slide image-container">
                                                <img class="img-fluid bg-light" src="{{asset('build/assets/images/ecommerce/png/40.png')}}"
                                                    alt="img">
                                            </div>
                                            <div class="swiper-slide image-container">
                                                <img class="img-fluid bg-light" src="{{asset('build/assets/images/ecommerce/png/41.png')}}"
                                                    alt="img">
                                            </div>
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-7 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <p class="text-[22px] font-semibold mb-0">The PB Comfort Upholstered Sofa from Pottery Barn
                                            is known for its classic design and luxurious comfort.</p>
                                        <p class="text-sm mb-3">
                                            <i class="ri-star-s-fill text-warning align-middle"></i>
                                            <i class="ri-star-s-fill text-warning align-middle"></i>
                                            <i class="ri-star-s-fill text-warning align-middle"></i>
                                            <i class="ri-star-s-fill text-warning align-middle"></i>
                                            <i class="ri-star-half-s-fill text-warning align-middle"></i>
                                            <span class="font-semibold ms-1">4.2<a class="text-primary ms-2"
                                                    href="javascript:void(0);">(4.4k Reviews)</a></span>
                                        </p>
                                        <div class="grid grid-cols-12 gap-x-6 mb-2 justify-between">
                                            <div class="xxl:col-span-8 xl:co-span-12 flex items-center gap-3">
                                                <p class="mb-1"><span class="h3 font-semibold"><sup
                                                            class="text-sm">$</sup>22,499<sup class="text-sm">.00</sup></span>
                                                </p>
                                                <div>
                                                    <p class="mb-0 text-textmuted dark:text-textmuted/50 text-xs">M.R.P-<s>$23,299.00</s></p>
                                                    <span class="text-info text-sm">Don't Miss Out Save Upto 45% Off.</span>
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 col-span-12 text-end pe-4">
                                                <a href="javascript:void(0);"
                                                    class="mb-0 text-success font-medium underline"><i
                                                        class="ri-coupon-2-line me-1 align-middle inline-block"></i>Get a
                                                    Coupon</a>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <p class="text-[15px] font-semibold mb-1">Description :</p>
                                            <p class="text-textmuted dark:text-textmuted/50 mb-0 text-[13px]">
                                                This sofa features a traditional yet timeless design with clean lines and a
                                                plush, inviting appearance.It typically includes details such as rolled arms
                                                and a slightly curved back, adding to its classic charm.Designed with deep,
                                                cushioned seats and generous padding, the PB Comfort Upholstered Sofa offers
                                                exceptional comfort. <a href="javascript:void(0);"
                                                    class="text-decoration-underline text-primary">Read More ?</a>
                                            </p>
                                        </div>
                                        <div class="mb-2">
                                            <div class="grid grid-cols-12 gap-x-6">
                                                <div class="xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                                    <p class="text-[15px] font-semibold mb-2">Select Color :</p>
                                                    <p class="mb-0 flex">
                                                        <button aria-label="button" type="button" class="ti-btn bg-primary-transparent border border-primary color-btn !me-2 mb-1 flex items-center justify-center">
                                                            <i class="ri-circle-fill text-sm"></i>
                                                        </button>
                                                        <button aria-label="button" type="button" class="ti-btn bg-info-transparent color-btn !me-2 mb-1">
                                                            <i class="ri-circle-fill text-sm"></i>
                                                        </button>
                                                        <button aria-label="button" type="button" class="ti-btn bg-danger-transparent color-btn !me-2 mb-1">
                                                            <i class="ri-circle-fill text-sm"></i>
                                                        </button>
                                                        <button aria-label="button" type="button" class="ti-btn bg-warning-transparent color-btn !me-2 mb-1">
                                                            <i class="ri-circle-fill text-sm"></i>
                                                        </button>
                                                        <button aria-label="button" type="button" class="ti-btn bg-success-transparent color-btn !me-2 mb-1">
                                                            <i class="ri-circle-fill text-sm"></i>
                                                        </button>
                                                    </p>
                                                </div>
                                                <div class="xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                                    <p class="text-[15px] font-semibold mb-2">Select Weight :</p>
                                                    <p class="mb-0 flex">
                                                        <a class="color-3 product-sizes" href="javascript:void(0)"> 20KG
                                                        </a>
                                                        <a class="color-1 product-sizes selected" href="javascript:void(0)">
                                                            35KG
                                                        </a>
                                                        <a class="color-2 product-sizes" href="javascript:void(0)"> 100KG
                                                        </a>
                                                        <a class="color-3 product-sizes" href="javascript:void(0)">
                                                            150KG
                                                        </a>
                                                    </p>
                                                </div>
                                                <div class="xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mt-md-0 mt-3">
                                                    <p class="text-[15px] font-semibold mb-2">Select Pattren :</p>
                                                    <p class="mb-0 flex">
                                                        <a class="avatar avatar-sm me-2 avatar-rounded p-1 border border-primary border-opacity-50"
                                                            href="javascript:void(0)">
                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/19.jpg')}}" alt="img">
                                                        </a>
                                                        <a class="avatar avatar-sm me-2 avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10"
                                                            href="javascript:void(0)">
                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/20.jpg')}}" alt="img">
                                                        </a>
                                                        <a class="avatar avatar-sm me-2 avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10"
                                                            href="javascript:void(0)">
                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/21.jpg')}}" alt="img">
                                                        </a>
                                                        <a class="avatar avatar-sm me-2 avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10"
                                                            href="javascript:void(0)">
                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/22.jpg')}}" alt="img">
                                                        </a>
                                                        <a class="avatar avatar-sm me-2 avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10"
                                                            href="javascript:void(0)">
                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/23.jpg')}}" alt="img">
                                                        </a>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between flex-wrap xl:flex-nowrap">
                                            <div class="grid grid-cols-12 sm:gap-x-6 items-center gap-y-4">
                                                <div class="lg:col-span-4 col-span-12">
                                                    <div class="input-group !p-[0.375rem] rounded-sm bg-light flex-nowrap">
                                                        <button aria-label="button" type="button"
                                                            class="ti-btn ti-btn-icon ti-btn-sm !bg-white dark:!bg-bodybg border border-defaultborder dark:border-defaultborder/10 input-group-text flex-fill product-quantity-minus"><i
                                                                class="ri-subtract-line"></i></button>
                                                        <input type="text"
                                                            class="form-control form-control-sm border-0 text-center !bg-light dark:!bg-light w-full"
                                                            aria-label="quantity" id="product-quantity5" value="2">
                                                        <button aria-label="button" type="button"
                                                            class="ti-btn ti-btn-icon ti-btn-sm !bg-white dark:!bg-bodybg border border-defaultborder dark:border-defaultborder/10 input-group-text flex-fill product-quantity-plus"><i
                                                                class="ri-add-line"></i></button>
                                                    </div>
                                                </div>
                                                <div class="lg:col-span-8 col-span-12">
                                                    <div class="flex flex-wrap">
                                                        <a href="{{url('cart')}}" class="ti-btn ti-btn-primary border-0">
                                                            <i class="ri-heart-2-line"></i>Add To cart
                                                        </a>
                                                        <a href="{{url('products')}}" class="ti-btn ti-btn-secondary border-0">
                                                            <i class="ri-share-forward-line"></i>Buy Now
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-2 shrink-0 my-2">
                                                <p class="text-[15px] mb-0 me-4 font-semibold">Share :</p>
                                                <div class="ti-btn-list mb-0">
                                                    <button aria-label="button" type="button"
                                                        class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-md-0">
                                                        <i class="ri-whatsapp-line"></i>
                                                    </button>
                                                    <button aria-label="button" type="button"
                                                        class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-md-0">
                                                        <i class="ri-instagram-line"></i>
                                                    </button>
                                                    <button aria-label="button" type="button"
                                                        class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-md-0">
                                                        <i class="ri-twitter-x-line"></i>
                                                    </button>
                                                    <button aria-label="button" type="button"
                                                        class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-md-0">
                                                        <i class="ri-youtube-line"></i>
                                                    </button>
                                                    <button aria-label="button" type="button"
                                                        class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-md-0">
                                                        <i class="ri-facebook-line"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-8 xl:col-span-7 col-span-12">
                            <div class="box">
                                <div class="box-header p-0">
                                    <nav class="-mb-0.5 flex space-x-6 rtl:space-x-reverse px-4" role="tablist">
                                        <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary  p-4
                                        inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary active" href="javascript:void(0);" id="underline-item-1" data-hs-tab="#Aboutitemtab" aria-controls="underline-1">
                                            About Item
                                        </a>
                                        <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary p-4 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" id="underline-item-2" data-hs-tab="#Reviewstab" aria-controls="underline-2">
                                            Reviews
                                        </a>
                                    </nav>
                                </div>
                                <div class="box-body">
                                    <div class="mt-2">
                                        <div id="Aboutitemtab" role="tabpanel" >
                                            <p class="mb-3">
                                                ComfyChic sweaters are expertly crafted using premium materials such as
                                                cashmere, merino wool, and organic cotton blends. </p>
                                            <p class="mb-3">
                                                These fabrics are selected for their exceptional softness, durability, and
                                                ability to keep you warm without compromising on style. </p>
                                            <div class="table-responsive">
                                                <table class="table text-nowrap table-bordered border border-defaultborder dark:border-defaultborder/10">
                                                    <tbody>
                                                        <tr class="border border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="row" class="font-semibold"> Brand </th>
                                                            <td>Belgian Linen Sectional</td>
                                                        </tr>
                                                        <tr class="border border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="row" class="font-semibold"> Weight </th>
                                                            <td> 150 KG </td>
                                                        </tr>
                                                        <tr class="border border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="row" class="font-semibold"> Quantity </th>
                                                            <td> 1 Set </td>
                                                        </tr>
                                                        <tr class="border border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="row" class="font-semibold"> Cloth </th>
                                                            <td> Cotton </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row" class="font-semibold"> Additional Features </th>
                                                            <td> pillows, slipcovers for easy maintenance</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="Reviewstab" class="hidden" role="tabpanel">
                                            <div class="grid grid-cols-12 gap-x-6">
                                                <div class="xxl:col-span-3 xl:col-span-12 lg:col-span-12 md:col-span-12 sm:col-span-12 col-span-12 border-end">
                                                    <h6 class="mb-3">User Reviews</h6>
                                                    <p class="bg-success badge mb-3">Very Good</p>
                                                    <h3 class="font-semibold">4.76<sub class="text-xs text-textmuted dark:text-textmuted/50 ms-2">Out of
                                                            5</sub></h3>
                                                    <p class="mb-0 text-textmuted dark:text-textmuted/50 text-xs"><i
                                                            class="ri-star-line me-1 text-[13px]"></i>Based on (23,435) ratings
                                                    </p>
                                                </div>
                                                <div class="xxl:col-span-9 xl:col-span-12 lg:col-span-12 md:col-span-12 sm:col-span-12 col-span-12 px-3">
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-2 font-semibold flex gap-1">5 <i
                                                                class="ri-star-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="progress progress-xs flex-fill">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: 55%" aria-valuenow="55" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">Design</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-2 font-semibold flex gap-1">4 <i
                                                                class="ri-star-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="progress progress-xs flex-fill">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: 22%" aria-valuenow="22" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">Material</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-2 font-semibold flex gap-1">3 <i
                                                                class="ri-star-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="progress progress-xs flex-fill">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: 8%" aria-valuenow="8" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">Confort</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-2 font-semibold flex gap-1">2 <i
                                                                class="ri-star-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="progress progress-xs flex-fill">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                style="width: 9%" aria-valuenow="9" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">Quality</div>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="text-xs me-2 font-semibold flex gap-1">1 <i
                                                                class="ri-star-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="progress progress-xs flex-fill">
                                                            <div class="progress-bar bg-danger" role="progressbar"
                                                                style="width: 6%" aria-valuenow="6" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">Color</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-4 xl:col-span-5 col-span-12">
                            <h6 class="font-semibold mb-3">Similar Products :</h6>
                            <div class="swiper vertical swiper-vertical checkout-vertical-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="box">
                                            <div class="box-body">
                                                <div class="grid grid-cols-12 sm:gap-x-6 gap-1">
                                                    <div class="xl:col-span-4 md:col-span-2 sm:col-span-3 col-span-3">
                                                        <div class="bg-light rounded-2 p-2">
                                                            <a href="javascript:void(0);">
                                                                <img src="{{asset('build/assets/images/ecommerce/png/1.png')}}" alt="img"
                                                                    class="img-fluid w-full bg-primary-transparent">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-8 md:col-span-10 sm:col-span-9 col-span-9">
                                                        <div class="flex items-start justify-between mb-3 flex-wrap">
                                                            <div class="flex-grow-1">
                                                                <a href="javascript:void(0);"
                                                                    class="mb-1 inline-block text-primary text-xs font-medium">Aliquyam</a>
                                                                <h6 class="text-base mb-1 font-semibold truncate w-3/4"><a
                                                                        href="{{url('cart')}}">Wooden Sofa</a>
                                                                </h6>
                                                                <div class="flex items-baseline text-[11px]">
                                                                    <div class="flex items-baseline text-[11px]">
                                                                        <div class="min-w-fit-content">
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star"></i></span>
                                                                        </div>
                                                                        <p class="mb-0 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                            <span>(23)</span>
                                                                            <span>Ratings</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span class="badge bg-danger-transparent shrink-0">30% Off</span>
                                                        </div>
                                                        <div class="flex items-center justify-between flex-wrap">
                                                            <div class="flex items-baseline">
                                                                <h6 class="text-xl text-primary mb-0">$12,420</h6>
                                                                <span
                                                                    class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$13,465</span>
                                                            </div>
                                                            <a href="{{url('cart')}}"
                                                                class="ti-btn ti-btn-primary"><i
                                                                    class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box">
                                            <div class="box-body">
                                                <div class="grid grid-cols-12 sm:gap-x-6 gap-1">
                                                    <div class="xl:col-span-4 md:col-span-2 sm:col-span-3 col-span-3">
                                                        <div class="bg-light rounded-2 p-2">
                                                            <a href="javascript:void(0);">
                                                                <img src="{{asset('build/assets/images/ecommerce/png/14.png')}}" alt="img"
                                                                    class="img-fluid w-full p-2 bg-secondary-transparent">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-8 md:col-span-10 sm:col-span-9 col-span-9">
                                                        <div class="flex items-start justify-between mb-3 flex-wrap">
                                                            <div class="flex-grow-1">
                                                                <a href="javascript:void(0);"
                                                                    class="mb-1 inline-block text-primary text-xs font-medium">Aliquyam</a>
                                                                <h6 class="text-base mb-1 font-semibold truncate w-20"><a
                                                                        href="{{url('cart')}}">CapturePro Camera</a>
                                                                </h6>
                                                                <div class="flex items-baseline text-[11px]">
                                                                    <div class="flex items-baseline text-[11px]">
                                                                        <div class="min-w-fit-content">
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star"></i></span>
                                                                        </div>
                                                                        <p class="mb-0 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                            <span>(56)</span>
                                                                            <span>Ratings</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span class="badge bg-info-transparent shrink-0">45% Off</span>
                                                        </div>
                                                        <div class="flex items-center justify-between flex-wrap">
                                                            <div class="flex items-baseline">
                                                                <h6 class="text-xl mb-0">$586</h6>
                                                                <span
                                                                    class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$673</span>
                                                            </div>
                                                            <a href="{{url('cart')}}"
                                                                class="ti-btn ti-btn-primary"><i
                                                                    class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box">
                                            <div class="box-body">
                                                <div class="grid grid-cols-12 sm:gap-x-6 gap-1">
                                                    <div class="xl:col-span-4 md:col-span-2 sm:col-span-3 col-span-3">
                                                        <div class="bg-light rounded-2 p-2">
                                                            <a href="javascript:void(0);">
                                                                <img src="{{asset('build/assets/images/ecommerce/png/33.png')}}" alt="img"
                                                                    class="img-fluid w-full p-2 bg-success-transparent">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-8 md:col-span-10 sm:col-span-9 col-span-9">
                                                        <div class="flex items-start justify-between mb-3">
                                                            <div class="flex-grow-1">
                                                                <a href="javascript:void(0);"
                                                                    class="mb-1 inline-block text-primary text-xs font-medium">Aliquyam</a>
                                                                <h6 class="text-base mb-1 font-semibold truncate w-3/4"><a
                                                                        href="{{url('cart')}}">Jasmin Perfume</a>
                                                                </h6>
                                                                <div class="flex items-baseline text-[11px]">
                                                                    <div class="flex items-baseline text-[11px]">
                                                                        <div class="min-w-fit-content">
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star"></i></span>
                                                                        </div>
                                                                        <p class="mb-0 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                            <span>(85)</span>
                                                                            <span>Ratings</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span class="badge bg-primary-transparent shrink-0">76% Off</span>
                                                        </div>
                                                        <div class="flex items-center justify-between flex-wrap">
                                                            <div class="flex items-baseline">
                                                                <h6 class="text-xl mb-0">$4,653</h6>
                                                                <span
                                                                    class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$5,585</span>
                                                            </div>
                                                            <a href="{{url('cart')}}"
                                                                class="ti-btn ti-btn-primary"><i
                                                                    class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box">
                                            <div class="box-body">
                                                <div class="grid grid-cols-12 sm:gap-x-6 gap-1">
                                                    <div class="xl:col-span-4 md:col-span-2 sm:col-span-3 col-span-3">
                                                        <div class="bg-light rounded-2 p-2">
                                                            <a href="javascript:void(0);">
                                                                <img src="{{asset('build/assets/images/ecommerce/png/34.png')}}" alt="img"
                                                                    class="img-fluid w-full p-2 bg-warning-transparent">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="xl:col-span-8 md:col-span-10 sm:col-span-9 col-span-9">
                                                        <div class="flex items-start justify-between mb-3">
                                                            <div class="flex-grow-1">
                                                                <a href="javascript:void(0);"
                                                                    class="mb-1 inline-block text-primary text-xs font-medium">Aliquyam</a>
                                                                <h6 class="text-base mb-1 font-semibold truncate w-3/4"><a
                                                                        href="{{url('cart')}}">Collage Bag</a>
                                                                </h6>
                                                                <div class="flex items-baseline text-[11px]">
                                                                    <div class="flex items-baseline text-[11px]">
                                                                        <div class="min-w-fit-content">
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star-fill"></i></span>
                                                                            <span class="text-warning"><i
                                                                                    class="bi bi-star"></i></span>
                                                                        </div>
                                                                        <p class="mb-0 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                            <span>(103)</span>
                                                                            <span>Ratings</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span class="badge bg-secondary-transparent shrink-0">75% Off</span>
                                                        </div>
                                                        <div class="flex items-center justify-between flex-wrap">
                                                            <div class="flex items-baseline">
                                                                <h6 class="text-xl-0">$599</h6>
                                                                <span
                                                                    class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                            </div>
                                                            <a href="{{url('cart')}}"
                                                                class="ti-btn ti-btn-primary"><i
                                                                    class="ti ti-shopping-cart-plus me-1"></i> Add Cart</a>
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
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box card-style-3 xl:mt-0 mt-3">
                                <div class="box-body">
                                    <div class="flex items-start gap-3">
                                        <div class="min-w-fit-content">
                                                <span class="avatar avatar-md bg-primary shipping-icon me-2">
                                                    <i class="ti ti-truck-delivery text-[25px]"></i></span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 font-semibold text-base text-primary">Free Delivery</p>
                                            <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">Consetetur eirmod dolor stet justo
                                                gubergren ea et lorem sadipscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body">
                                    <div class="flex items-start gap-3">
                                        <div class="min-w-fit-content">
                                            <span class="avatar avatar-md bg-secondary shipping-icon-1 me-2">
                                                <i class="ti ti-tags text-[25px]"></i></span>
                                    </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 font-semibold text-base text-secondary">Secure Payment</p>
                                            <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">Consetetur eirmod dolor stet justo
                                                gubergren ea et lorem sadipscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box card-style-3 ">
                                <div class="box-body">
                                    <div class="flex items-start gap-3">
                                        <div class="min-w-fit-content">
                                            <span class="avatar avatar-md  bg-success shipping-icon-2 me-2">
                                                <i class="ti ti-arrow-back-up text-[25px]"></i></span>
                                    </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 font-semibold text-base text-success">Return Policy</p>
                                            <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">Consetetur eirmod dolor stet justo
                                                gubergren ea et lorem sadipscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box card-style-3">
                                <div class="box-body">
                                    <div class="flex items-start gap-3">
                                        <div class="min-w-fit-content">
                                            <span class="avatar avatar-md bg-info shipping-icon-4 me-2">
                                                <i class="ti ti-cell text-[25px]"></i></span>
                                    </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 font-semibold text-base text-info">Certified Original Celler</p>
                                            <p class="mb-0 text-[13px] text-textmuted dark:text-textmuted/50">Consetetur eirmod dolor stet justo
                                                gubergren ea et lorem sadipscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="">
                        <div class="h6 font-medium mb-3">Related Products :</div>
                        <div class="">
                            <div class="swiper swiper-related-products">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                    <span class="badge bg-primary rounded-sm py-1 top-left-badge">24% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-primary-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/1.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(563)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Patagonia</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$11846</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$12957</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-secondary rounded-sm py-1 top-left-badge">75% Off</span>
                                                <div class="card-img-top border-b p-2 border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2  bg-secondary-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/14.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Altra Pro Max Camera</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(235)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Stella McCartney</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$2965</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$3675</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-success rounded-sm py-1 top-left-badge">92% Off</span>
                                                <div class="card-img-top border-b p-2 border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-success-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/33.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(1025)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Reformation</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$256</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$345</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-info rounded-sm py-1 top-left-badge">35% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-info-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/10.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Alarm Clock</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(674)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Supreme</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$974</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$1200</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-pinkmain rounded-sm py-1 top-left-badge">43% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-pink-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/31.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Ladies Stylish Hand bag</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(453)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Balenciaga</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$640</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-warning rounded-sm py-1 top-left-badge">25% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-warning-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/37.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(874)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Stealth Series</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$771</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$880</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-tealmain rounded-sm py-1 top-left-badge">54% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-teal-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/35.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Samsung Headset</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(874)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Givenchy</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$11,856</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$12,764</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-pinkmain rounded-sm py-1 top-left-badge">43% Off</span>
                                                <div class="card-img-top p-2 border-b border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-pink-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/31.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Ladies Stylish Hand bag</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(453)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Balenciaga</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$640</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$999</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-danger rounded-sm py-1 top-left-badge">37% Off</span>
                                                <div class="card-img-top border-b p-2 border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2 bg-danger-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/36.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Flower Pot</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(12)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Louis Vuitton</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$499</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$540</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box card-style-2">
                                            <div class="box-body p-0">
                                                <span class="badge bg-secondary rounded-sm py-1 top-left-badge">75% Off</span>
                                                <div class="card-img-top border-b p-2 border-dashed border-defaultborder dark:border-defaultborder/10">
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
                                                    <div class="img-box-2  bg-secondary-transparent"> <img src="{{asset('build/assets/images/ecommerce/png/14.png')}}"
                                                            alt="img"
                                                            class="scale-img img-fluid w-full  rounded">
                                                    </div>
                                                </div>
                                                <div class="p-4">
                                                    <h6 class="mb-1 font-semibold text-base"><a
                                                            href="{{url('product-details')}}">Altra Pro Max Camera</a></h6>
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
                                                                <p class="mb-1 ms-1 min-w-fit-content text-textmuted dark:text-textmuted/50">
                                                                    <span>(235)</span> <span>Ratings</span> </p>
                                                            </div> <a href="javascript:void(0);"
                                                                class="text-primary1 text-[13px] font-semibold">Stella McCartney</a>
                                                        </div>
                                                        <div class="min-w-fit-content">
                                                            <h5 class="font-semibold mb-0">$2965</h5> <span
                                                                class="text-[13px] ms-2 text-textmuted dark:text-textmuted/50 line-through">$3675</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-4 pt-0 grid">
                                                    <a href="{{url('cart')}}" class="ti-btn ti-btn-light">Add to Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-3 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Gallery JS -->
        <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

        <!-- Internal Ecommerce Product Details -->
        @vite('resources/assets/js/ecommerce-product-details.js')

@endsection
