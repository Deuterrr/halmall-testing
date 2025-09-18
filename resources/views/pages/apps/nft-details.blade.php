
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">NFT Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">NFT</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">NFT Details</li>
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
                        <div class="xxl:col-span-4 xl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-12 sm:col-span-12 col-span-12 mb-4">
                                    <div
                                        class="swiper swiper-preview-details bg-light dark:bg-bodybg nft-details-swiper product-details-page swiper-initialized swiper-horizontal swiper-backface-hidden">
                                        <div class="swiper-wrapper" id="swiper-wrapper-fb3da8f89b677915" aria-live="polite">
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg">
                                                <img class="img-fluid" src="{{asset('build/assets/images/nft-images/8.jpg')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg">
                                                <img class="img-fluid" src="{{asset('build/assets/images/nft-images/2.jpg')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/4.jpg')}}" alt="img">
                                            </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/5.jpg')}}" alt="img">
                                            </div>
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                    <div
                                        class="swiper swiper-view-details mt-3 !rounded-none swiper-initialized swiper-horizontal swiper-free-mode swiper-watch-progress swiper-backface-hidden swiper-thumbs">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/8.jpg')}}" alt="img"> </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/2.jpg')}}" alt="img"> </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/4.jpg')}}" alt="img"> </div>
                                            <div class="swiper-slide p-2 bg-white dark:bg-bodybg"> <img class="img-fluid"
                                                    src="{{asset('build/assets/images/nft-images/5.jpg')}}" alt="img"> </div>
                                        </div> <span class="swiper-notification" aria-live="assertive"
                                            aria-atomic="true"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-8 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body !p-6">
                                    <div>
                                        <span class="badge bg-primary-transparent text-sm float-end py-2 px-3">23hrs : 15mins : 32sec</span>
                                        <p class="text-[22px] font-semibold !mb-0">Digital Dream Space - NFT Digital Art</p>
                                        <p class="text-lg mb-3"> <i class="ri-heart-3-line text-[10px] text-danger align-middle"></i>
                                            <span class="font-medium text-textmuted dark:text-textmuted/50"><a class="text-primary text-sm"
                                                    href="javascript:void(0);">(2.4k Likes)</a></span>
                                        </p>
                                        <div class="grid grid-cols-12 gap-x-6 mb-3 justify-between">
                                            <div class="xxl:col-span-4 xl:col-span-12 col-span-12 flex items-center gap-3">
                                                <p class="mb-1"><span class="h3 font-semibold"><sup
                                                            class="text-sm">$</sup>2,499<sup class="text-sm">.00</sup></span>
                                                </p>
                                                <p class="mb-0 text-textmuted dark:text-textmuted/50 text-xs">M.R.P-<s>$1,299.00</s></p>
                                            </div>
                                            <div class="xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mt-xxl-0 mt-3">
                                                <p class="!mb-1 text-textmuted dark:text-textmuted/50 text-sm font-medium">Creator</p>
                                                <div class="flex items-center font-medium"> <span
                                                        class="avatar avatar-xs avatar-rounded rounded-sm leading-none me-1"><img
                                                            src="{{asset('build/assets/images/faces/9.jpg')}}" alt=""></span> Luna Park
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mt-xxl-0 mt-3">
                                                <p class="!mb-1 text-sm text-textmuted dark:text-textmuted/50 font-medium">Published</p><span
                                                    class="block font-medium">24, Jul 2024 - 12:45PM</span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <p class="text-[15px] font-semibold !mb-2">Description :</p>
                                            <p class="text-textmuted dark:text-textmuted/50 mb-0 text-[13px]"> Digital Dreamscape" is a mesmerizing NFT
                                                artwork created by a renowned digital artist. This unique piece takes
                                                viewers on a journey through a vivid and ethereal world, where vibrant
                                                colors blend seamlessly with abstract forms. The artwork is a digital
                                                representation of the artist's imagination.<a href="javascript:void(0);"
                                                    class="underline text-primary inline-flex ms-1">Read More ?</a> </p>
                                        </div>
                                        <div class="mb-4 mt-4">
                                            <p class="text-[15px] font-semibold mb-2">Bid Information :</p>
                                            <div class="grid grid-cols-12 gap-x-6 gap-y-2">
                                                <div class="sm:col-span-2 col-span-12"> <span class="font-semibold text-textmuted dark:text-textmuted/50 text-sm">Loan
                                                        Amount :</span>
                                                    <div class="flex items-center mt-1"> <span
                                                            class="avatar avatar-xs"> <img
                                                                src="{{asset('build/assets/images/crypto-currencies/crypto-icons/ethereum-eth-logo.svg')}}"
                                                                alt=""> </span> <span class="ms-1 font-medium">5.76</span>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-2 col-span-12"> <span class="font-semibold text-textmuted dark:text-textmuted/50 text-sm">APY
                                                        :</span>
                                                    <div class="flex items-center mt-1"> <span
                                                            class="ms-1 font-medium">10%</span> </div>
                                                </div>
                                                <div class="sm:col-span-2 col-span-12"> <span class="font-semibold text-textmuted dark:text-textmuted/50 text-sm">List
                                                        Duration :</span>
                                                    <div class="flex items-center mt-1"> <span
                                                            class="ms-1 font-medium">20 Days</span> </div>
                                                </div>
                                                <div class="sm:col-span-3 col-span-12"> <span class="font-semibold text-textmuted dark:text-textmuted/50 text-sm">Blackchain :</span>
                                                    <div class="flex gap-1 mt-1 items-center"> <div class="avatar avatar-sm avatar-rounded-sm p-1 bg-primary-transparent me-2 border border-primary/10"> <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt=""> </div> <span class="mb-0 text-sm"> Ethereum</span> </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-3 bg-light rounded-sm mb-3">
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-4">
                                                <div class="xl:col-span-3 col-span-12">
                                                    <div
                                                        class="p-3 border border-primary/25 flex bg-white rounded-sm dark:bg-bodybg flex-wrap">
                                                        <span class="avatar avatar-md bg-primary avatar-rounded-sm me-2"><i
                                                                class="ri-bard-fill text-base"></i></span>
                                                        <div>
                                                            <h5 class="font-semibold mb-0">+12.75K</h5>
                                                            <span class="text-textmuted dark:text-textmuted/50">Items Disployed</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 col-span-12">
                                                    <div
                                                        class="p-3 border border-secondary/25 flex bg-white rounded-sm dark:bg-bodybg flex-wrap">
                                                        <span class="avatar avatar-md bg-secondary avatar-rounded-sm me-2"><i
                                                                class="ri-folder-image-fill text-base"></i></span>
                                                        <div>
                                                            <h5 class="font-semibold mb-0">10.6K</h5>
                                                            <span class="text-textmuted dark:text-textmuted/50">Art Works</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 col-span-12">
                                                    <div
                                                        class="p-3 border border-success/25 flex bg-white rounded-sm dark:bg-bodybg flex-wrap">
                                                        <span class="avatar avatar-md bg-success avatar-rounded-sm me-2"><i
                                                                class="ri-group-fill text-base"></i></span>
                                                        <div>
                                                            <h5 class="font-semibold mb-0">9.55K</h5>
                                                            <span class="text-textmuted dark:text-textmuted/50">Owners</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 col-span-12">
                                                    <div
                                                        class="p-3 border border-info/25 flex bg-white rounded-sm dark:bg-bodybg flex-wrap">
                                                        <span class="avatar avatar-md bg-info avatar-rounded-sm me-2"><i
                                                                class="ri-star-fill text-base"></i></span>
                                                        <div>
                                                            <h5 class="font-semibold mb-0">9.2/10</h5>
                                                            <span class="text-textmuted dark:text-textmuted/50">Total Rating</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-12 sm:gap-x-6">
                                            <div class="xl:col-span-6 col-span-12">
                                                <div class="flex gap-1 mb-2 mb-xl-0 flex-wrap">
                                                    <button type="button" class="ti-btn ti-btn-primary mb-0 btn-wave min-w-[9.375rem] me-1 waves-effect waves-light">Place a bid </button>
                                                    <button type="button" class="ti-btn ti-btn-secondary mb-0 btn-wave min-w-[9.375rem]  waves-effect waves-light">Buy Now</button>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12 flex justify-end items-center">
                                                <div class="">
                                                    <p class="text-xs bg-success-transparent badge rounded-pill text-end mb-0">
                                                        <i class="ri-eye-line text-success me-1 align-middle"></i>
                                                        <span class="font-medium">
                                                            <a aria-label="anchor" href="javascript:void(0);"></a>3.5k Views
                                                        </span>
                                                    </p>
                                                    <p class="text-xs bg-secondary-transparent badge rounded-pill text-end mb-0">
                                                        <i class="ri-share-line text-secondary me-1 align-middle"></i>
                                                        <span class="font-medium">
                                                            <a aria-label="anchor" href="javascript:void(0);"></a>Share
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-8 col-span-12">
                            <div class="box">
                                <div class="box-header p-0">
                                    <nav class="-mb-0.5 flex sm:space-x-6 sm:rtl:space-x-reverse px-3 flex-wrap" role="tablist">
                                        <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary active" href="javascript:void(0);" data-hs-tab="#description-tab">
                                            Description
                                        </a>
                                        <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-6 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/50 hover:text-primary" href="javascript:void(0);" data-hs-tab="#ratings-tab">
                                            Rating &amp; Reviews
                                        </a>
                                    </nav>
                                </div>
                                <div class="box-body">
                                    <div class="">
                                        <div id="description-tab" role="tabpanel" >
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xxl:col-span-8 col-span-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered text-nowrap">
                                                            <tbody>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row" class="font-medium"> Artist Name </th>
                                                                    <td>Jack Miller</td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row" class="font-medium"> Royality </th>
                                                                    <td> 10% royalty paid to the artist on secondary sales
                                                                    </td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row" class="font-medium"> Total Bids </th>
                                                                    <td> 32 </td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row" class="font-medium"> Current Owner </th>
                                                                    <td> Nikki Jones </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row" class="font-medium"> NFT Type </th>
                                                                    <td> Digital art work </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="xxl:col-span-4 col-span-12">
                                                    <div class="">
                                                        <p class="text-[15px] font-medium mb-2">Features :</p>
                                                        <ul class="mb-0 ps-4 list-disc">
                                                            <li class="text-textmuted dark:text-textmuted/50 mb-2"> NFT Title: "DIgital Dream
                                                                Space"
                                                            </li>
                                                            <li class="text-textmuted dark:text-textmuted/50 mb-2"> Edition: Limited edition of
                                                                25
                                                            </li>
                                                            <li class="text-textmuted dark:text-textmuted/50 mb-2"> Medium: Digital art </li>
                                                            <li class="text-textmuted dark:text-textmuted/50 mb-2"> Creation Date: July 1, 2024
                                                            </li>
                                                            <li class="text-textmuted dark:text-textmuted/50 mb-2"> Average Rating: 4.8/5 </li>
                                                            <li class="text-textmuted dark:text-textmuted/50"> Dimensions: 3000x2000 pixels
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <p class="text-[15px] font-medium mb-2">Attributes :</p>
                                                <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6 gap-y-2">
                                                    <div class="col">
                                                        <div class="p-4 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex gap-2 flex-wrap">
                                                            <span class="avatar avatar-md bg-primary-transparent">
                                                                <i class="ri-color-filter-fill text-lg"></i>
                                                            </span>
                                                            <div>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-xs">Background</span>
                                                                <p class="!mb-0 font-semibold text-[15px]">Purple</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="p-4 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex gap-2 flex-wrap">
                                                            <span class="avatar avatar-md bg-secondary-transparent">
                                                                <i class="ri-medium-fill text-lg"></i>
                                                            </span>
                                                            <div>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-xs">Medium</span>
                                                                <p class="!mb-0 font-semibold text-[15px]">3D digital</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="p-4 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex gap-2 flex-wrap">
                                                            <span class="avatar avatar-md bg-success-transparent">
                                                                <i class="ri-money-euro-circle-fill text-lg"></i>
                                                            </span>
                                                            <div>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-xs">Block Chain</span>
                                                                <p class="!mb-0 font-semibold text-[15px]">Etherium</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="p-4 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex gap-2 flex-wrap">
                                                            <span class="avatar avatar-md bg-info-transparent">
                                                                <i class="ri-basketball-fill text-lg"></i>
                                                            </span>
                                                            <div>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-xs">Flur</span>
                                                                <p class="!mb-0 font-semibold text-[15px]">Solid Gold</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="p-4 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex gap-2 flex-wrap">
                                                            <span class="avatar avatar-md bg-warning-transparent">
                                                                <i class="ri-palette-fill text-lg"></i>
                                                            </span>
                                                            <div>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-xs">Visual Theme</span>
                                                                <p class="!mb-0 font-semibold text-[15px]">Futuristic</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="ratings-tab" class="hidden" role="tabpanel">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xxl:col-span-4 xl:col-span-12 lg:col-span-12 md:col-span-12 sm:col-span-12 col-span-12">
                                                    <div class="flex items-top mb-3">
                                                        <div class="me-2 leading-none"> <i
                                                                class="ri-star-fill text-[25px] text-warning"></i>
                                                        </div>
                                                        <div class="leading-none">
                                                            <p class="!mb-1">4.2 out of 5</p>
                                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[11px]">Based on (23) ratings</p>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-1 font-medium">5</div> <i class="ri-star-fill me-2 text-[10px]"></i>
                                                        <div class="progress progress-xs flex-auto">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"> </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">(10)</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-1 font-medium">4</div> <i class="ri-star-fill me-2 text-[10px]"></i>
                                                        <div class="progress progress-xs flex-auto">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: 22%" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"> </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">(6)</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-1 font-medium">3</div> <i class="ri-star-fill me-2 text-[10px]"></i>
                                                        <div class="progress progress-xs flex-auto">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: 8%" aria-valuenow="8" aria-valuemin="0" aria-valuemax="100"> </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">(4)</div>
                                                    </div>
                                                    <div class="flex items-center mb-3">
                                                        <div class="text-xs me-1 font-medium">2</div> <i class="ri-star-fill me-2 text-[10px]"></i>
                                                        <div class="progress progress-xs flex-auto">
                                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 9%" aria-valuenow="9" aria-valuemin="0" aria-valuemax="100"> </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">(1)</div>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="text-xs me-1 font-medium">1</div> <i class="ri-star-fill me-1 text-[10px]"></i>
                                                        <div class="progress progress-xs flex-auto">
                                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 6%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="100"> </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 ms-2 text-xs">(1)</div>
                                                    </div>
                                                </div>
                                                <div class="xxl:col-span-8 xl:col-span-12 lg:col-span-12 md:col-span-12 sm:col-span-12 col-span-12 mt-xxl-0 mt-3">
                                                    <div class="border rounded-sm p-4 border-defaultborder dark:border-defaultborder/10">
                                                        <div class="sm:flex block items-top mb-3">
                                                            <div class="flex flex-auto">
                                                                <div class="me-2">
                                                                    <span class="avatar avatar-sm avatar-rounded">
                                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div class="leading-none me-2">
                                                                    <p class="!mb-1 font-medium text-sm">Christopher</p>
                                                                    <div class="mb-1">
                                                                        <i class="ri-star-fill text-warning align-middle text-xs"></i>
                                                                        <i class="ri-star-fill text-warning align-middle text-xs"></i>
                                                                        <i class="ri-star-fill text-warning align-middle text-xs"></i>
                                                                        <i class="ri-star-fill text-warning align-middle text-xs"></i>
                                                                        <i class="ri-star-line text-warning align-middle text-xs"></i>
                                                                    </div>
                                                                    <div class="text-[11px] text-textmuted dark:text-textmuted/50"> Reviewed on 24 nov,2024
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="sm:mt-0 mt-3 sm:ps-0 ps-2">
                                                                <span class="badge bg-success">Verified Purchase</span>
                                                            </div>
                                                        </div>
                                                        <div class="sm:ps-4 ps-0 mb-3">
                                                            <p class="font-medium mb-1 ps-2">Truely amazing NFT😀</p>
                                                            <p class="mb-0 text-xs text-textmuted dark:text-textmuted/50 ps-2">Digital Dreamspace is a truly captivating NFT that takes you on an unforgettable journey. The artwork's vivid colors and ethereal elements create a sense of tranquility and wonder</p>
                                                        </div>
                                                        <div class="product-images sm:ps-4 ps-0">
                                                            <div class="grid grid-cols-12 gap-x-6">
                                                                <div class="xl:col-span-6 col-span-12">
                                                                    <div class="products-review-images flex">
                                                                        <a aria-label="anchor" href="javascript:void(0);">
                                                                            <img src="{{asset('build/assets/images/nft-images/13.jpg')}}" alt="">
                                                                        </a>
                                                                        <a aria-label="anchor" href="javascript:void(0);"> <img
                                                                                src="{{asset('build/assets/images/nft-images/15.jpg')}}"
                                                                                alt="">
                                                                        </a> </div>
                                                                </div>
                                                                <div
                                                                    class="xl:col-span-6 col-span-12 flex items-end sm:justify-end sm:mt-0 mt-2">
                                                                    <button type="button" class="ti-btn ti-btn-sm ti-btn-light !me-2">Report abuse</button>
                                                                    <button type="button" aria-label="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary !me-2">
                                                                        <i class="ri-thumb-up-line"></i>
                                                                    </button>
                                                                    <button type="button" aria-label="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary">
                                                                        <i class="ri-thumb-down-line"></i>
                                                                    </button>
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
                            <div class="flex gap-1 items-center justify-between mb-3">
                                <h6 class="font-medium mb-0">Explore More NFT's:</h6> <a href="javascript:void(0);"
                                    class="ti-btn ti-btn-soft-primary ti-btn-sm ms-auto"> View More </a>
                            </div>
                            <div class="swiper swiper-related-jobs">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="grid grid-cols-12 gap-x-6">
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/3.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="grid grid-cols-12 gap-x-6">
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xxl:col-span-4 lg:col-span-6 col-span-12">
                                                <div class="box">
                                                    <div class="box-body">
                                                        <div class="relative mb-3 overflow-hidden rounded">
                                                            <img src="{{asset('build/assets/images/nft-images/6.jpg')}}" class="card-img rounded" alt="...">
                                                            <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                            <div class="nft-content">
                                                                <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                                <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                                    <div>
                                                                        <span class="text-xs text-fixed-white block mb-1 opacity-80">Created By</span>
                                                                        <span class="font-medium text-fixed-white block leading-none">PixelCraftPro</span>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                        <div class="flex items-center">
                                                                            <span class="avatar avatar-xs">
                                                                                <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                            </span>
                                                                            <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.78</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid">
                                                            <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                                Place BId
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Available Modes Of Buying </div>
                                </div>
                                <div class="box-body">
                                <div class="grid grid-cols-12 sm:gap-x-6 gap-y-4">
                                    <div class="xxl:col-span-4 col-span-12">
                                    <div class="p-4 border-defaultborder dark:border-defaultborder/10 bg-light border rounded-sm text-center">
                                            <span class="avatar avatar-md bg-primary-transparent border border-primary/25 avatar-rounded"><i class="ri-price-tag-2-line text-lg"></i></span>
                                            <h6 class="mt-3 mb-0">Fixed Price</h6>
                                        </div>
                                    </div>
                                    <div class="xxl:col-span-4 col-span-12">
                                        <div class="p-4 border-defaultborder dark:border-defaultborder/10 bg-light border rounded-sm text-center">
                                            <span class="avatar avatar-md bg-secondary-transparent border border-secondary/25 avatar-rounded"><i class="ri-shield-check-line text-lg"></i></span>
                                            <h6 class="mt-3 mb-0">Open For Bids</h6>
                                        </div>
                                    </div>
                                    <div class="xxl:col-span-4 col-span-12">
                                        <div class="p-4 border-defaultborder dark:border-defaultborder/10 bg-light border rounded-sm text-center">
                                            <span class="avatar avatar-md bg-success-transparent border border-success/25 avatar-rounded"><i class="ri-hourglass-line text-lg"></i></span>
                                            <h6 class="mt-3 mb-0">Timed Auction</h6>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Featured NFT's </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="ti-custom-table text-nowrap">
                                            <tbody>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/16.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 text-sm font-medium similar-product-name text-truncate">
                                                                        Digital Masterpieces</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">This Month's Top Picks</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">13.2k<i
                                                            class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>0.234<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/17.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0  text-sm font-medium similar-product-name text-truncate">
                                                                        NFT Spotlight</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Curated Gems</span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">5.2k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>4.256<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/18.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Exclusive Creations</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1"> Featured of the Week</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">2.4k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>3.124<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/10.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Top-Tier Tokens</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Discover the Best NFTs</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent">1.8k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>1.263<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/11.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Curated Collection</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Featured NFT Showcase</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent">12.9k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>2.356<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/9.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Digital Treasures</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Spotlight on Unique</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger-transparent">11.2k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>0.874<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/13.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Innovative Impression</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Highlighted NFTs</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent">12.67k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>0.127<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> <a href="javascript:void(0);">
                                                            <div class="flex items-top">
                                                                <div class="avatar p-1 bg-gray-200 dark:bg-light me-2"> <img
                                                                        src="{{asset('build/assets/images/nft-images/12.jpg')}}" alt="">
                                                                </div>
                                                                <div class="flex-auto">
                                                                    <p
                                                                        class="!mb-0 font-medium similar-product-name text-truncate">
                                                                        Iconic Drops</p>
                                                                    <p class="!mb-0">
                                                                        <span class="text-textmuted dark:text-textmuted/50 ms-1">Featured Digital Assets</span>
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">4.5k<i
                                                                class="ri-heart-3-line text-[10px] align-middle ms-1"></i></span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 font-semibold flex items-center text-base justify-end"><span
                                                                class="avatar avatar-xs avatar-rounded-sm p-1"><img
                                                                    src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}"
                                                                    alt=""></span>4.643<span class="text-textmuted dark:text-textmuted/50 text-xs mt-1 ms-1">ETH</span></p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="grid my-3 px-3"> <a href="javascript:void(0);"
                                            class="ti-btn ti-btn-primary m-1">View All NFT's</a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Internal NFT-Details JS -->
        @vite('resources/assets/js/nft-details.js')

@endsection
