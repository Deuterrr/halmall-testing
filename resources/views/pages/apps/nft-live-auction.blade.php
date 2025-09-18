
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Live Auction</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">NFT</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Live Auction</li>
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
                        <div class="xxl:col-span-9 xl:col-span-8 lg:col-span-12 col-span-12">
                            <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
                                <div class="nft-tag nft-tag-primary active">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-world text-xl"></i></span>
                                    <span class="nft-tag-text">All</span>
                                </div>
                                <div class="nft-tag nft-tag-secondary">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-flame text-xl"></i></span>
                                    <span class="nft-tag-text">New Trends</span>
                                </div>
                                <div class="nft-tag nft-tag-info">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-palette text-xl"></i></span>
                                    <span class="nft-tag-text">Art Work</span>
                                </div>
                                <div class="nft-tag nft-tag-success">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-device-gamepad-2 text-xl"></i></span>
                                    <span class="nft-tag-text">Games</span>
                                </div>
                                <div class="nft-tag nft-tag-danger">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-tie text-xl"></i></span>
                                    <span class="nft-tag-text">Fashion</span>
                                </div>
                                <div class="nft-tag nft-tag-warning">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-music text-xl"></i></span>
                                    <span class="nft-tag-text">Music</span>
                                </div>
                                <div class="nft-tag nft-tag-primary">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-home text-xl"></i></span>
                                    <span class="nft-tag-text">Real Estate</span>
                                </div>
                                <div class="nft-tag nft-tag-dark">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-gift text-xl"></i></span>
                                    <span class="nft-tag-text">Others</span>
                                </div>
                            </div>
                            <h6 class="font-medium mb-3">Live Auction:</h6>
                            <div class="grid grid-cols-12 gap-x-6 nft-live-auction-card">
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/3.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>   
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/6.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/7.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxxl:col-span-3 xxl:col-span-4 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded">
                                                <img src="{{asset('build/assets/images/nft-images/8.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:v0id(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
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
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="flex justify-end mb-3">
                                        <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                            <ul class="ti-pagination">
                                                <li class="page-item dark:bg-bodybg disabled">
                                                    <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                                </li>
                                                <li class="page-item dark:bg-bodybg"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                        href="javascript:void(0);">1</a></li>
                                                <li class="page-item dark:bg-bodybg " aria-current="page">
                                                    <a class="page-link bg-white dark:bg-bodybg  px-3 py-[0.375rem]"
                                                        href="javascript:void(0);">2</a>
                                                </li>
                                                <li class="page-item dark:bg-bodybg " aria-current="page">
                                                    <a class="page-link bg-white dark:bg-bodybg  px-3 py-[0.375rem]"
                                                        href="javascript:void(0);">3</a>
                                                </li>
                                                <li class="page-item dark:bg-bodybg">
                                                    <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-4 lg:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Featured Creators
                                            </div>
                                            <div>
                                                <button class="ti-btn ti-btn-soft-primary ti-btn-sm btn-wave">View All</button>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Joseph Smith</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">@josephsmith</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+18.93ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">22 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/18.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Elisha Sean</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">@elishasean</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+12.45ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">17 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/8.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Jack Miller</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">@jackmiller</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+11.25ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">15 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/11.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Julia Camo</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">@juliacamo</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+10.48ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">14 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg  me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/17.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Charles Achilles</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">@charlesachilles</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+9.58ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">12 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                                        <div class="flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-md p-1 bg-gray-300 dark:bg-bodybg  me-2">
                                                                    <img src="{{asset('build/assets/images/nft-images/31.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="items-center">
                                                                <p class="!mb-0 font-medium">Amanda Nanes</p>
                                                                <span class="text-xs text-textmuted dark:text-textmuted/50">amandananes@</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="block font-medium">+7.67ETH</span>
                                                            <span class="block text-textmuted dark:text-textmuted/50 text-[11px]">11 NFT's</span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Recent Activity
                                            </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a href="javascript:void(0);" class="p-2 text-xs text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Today<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Today</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">This Week</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Last Week</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 items-center flex-wrap">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-lg">
                                                                <img src="{{asset('build/assets/images/nft-images/31.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <div class="mb-1"><a href="javascript:void(0);" class="font-medium">DreamSpace</a><span class="text-xs text-textmuted dark:text-textmuted/50 ms-2 inline-block">24 mins ago</span></div>
                                                            <div class="text-[13px]">Purchsed from you by <a class="underline" href="javascript:void(0);">Mitchell</a> for <span class="text-success font-medium text-xs">0.57ETH</span>.</div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 items-center flex-wrap">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-lg">
                                                                <img src="{{asset('build/assets/images/nft-images/25.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <div class="mb-1"><span class="font-medium">DreamSpace</span><span class="text-xs text-textmuted dark:text-textmuted/50 ms-2 inline-block">16 mins ago</span></div>
                                                            <div class="text-[13px]">You started following mark zensberg.</div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 items-center flex-wrap">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-lg">
                                                                <img src="{{asset('build/assets/images/nft-images/21.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <div class="mb-1"><span class="font-medium">Neo Nebulae</span><span class="text-xs text-textmuted dark:text-textmuted/50 ms-2 inline-block">5 mins ago</span></div>
                                                            <div class="text-[13px]">Showed interest in purchasing <a href="javascript:void(0);" class="text-xs text-warning font-medium">NeoNebulae</a>.</div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 items-center flex-wrap">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-lg">
                                                                <img src="{{asset('build/assets/images/nft-images/26.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <div class="mb-1"><span class="font-medium">Neo Nebulae</span><span class="text-xs text-textmuted dark:text-textmuted/50 ms-2 inline-block">16 mins ago</span></div>
                                                            <div class="text-[13px]">Purchased from <a href="javascript:void(0);" class="underline">CyberCanvas</a> for <span class="font-medium text-xs text-pinkmain">1.345ETH</span>.</div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	


@endsection
