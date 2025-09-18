
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Wallet Integration</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">NFT</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Wallet Integration</li>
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
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body">
                                    <div class="flex justify-between mb-2">
                                        <h6 class="font-semibold">Wallet Overview</h6>
                                        <a href="javascript:void(0);" class="text-primary underline font-medium">View Wallet
                                            <i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i>
                                        </a>
                                    </div>
                                    <div class="flex gap-2 mb-3 items-center">
                                        <span class="avatar avatar-lg avatar-rounded p-1 bg-light border border-defaultborder dark:border-defaultborder/10">
                                            <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="img">
                                        </span>
                                        <div class="flex-auto">
                                            <p class="!mb-0 text-textmuted dark:text-textmuted/50">Your Blanace</p>
                                            <div class="flex items-center mt-1">
                                                <span class="avatar avatar-xs">
                                                    <img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/ethereum-eth-logo.svg')}}" alt="">
                                                </span>
                                                <span class="ms-1 font-medium">5.76
                                                    <span class="ms-2 text-success">+$0.5645</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-2 bg-light border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <span class="font-semibold text-sm">2.3892 ETH</span>
                                            </div>
                                            <div>
                                                <span class="text-danger">-$325.746</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title sm:mb-0 mb-2"> Wallet Transactions </div>
                                    <div class="ti-dropdown hs-dropdown">
                                        <a href="javascript:void(0);" class="p-2 py-2 bg-light text-default border border-defaultborder dark:border-defaultborder/10 rounded-sm text-xs ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> Last 24 Hours
                                            <i class="ri-arrow-down-s-line align-middle inline-block"></i>
                                        </a>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Last 24 Hours</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Last 7 Days</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Last 30 Days</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <ul class="ti-list-group list-group-flush !border-0">
                                        <li class="ti-list-group-item">
                                            <div class="flex gap-3 items-center flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-primary-transparent">
                                                        <i class="ri-exchange-line text-[25px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <div class="mb-1 flex justify-between gap-1">
                                                        <span class="font-medium">ETH Received</span>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50 ms-auto inline-block">24 mins ago</span>
                                                    </div>
                                                    <div class="text-[13px]">Amount: <span class="text-success font-medium">2.1 ETH</span></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item">
                                            <div class="flex gap-3 items-center flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-secondary-transparent">
                                                        <i class="ri-arrow-right-line text-[25px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <div class="mb-1 flex justify-between gap-1">
                                                        <span class="font-medium">ETH Sent</span>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50 ms-auto inline-block">16 mins ago</span>
                                                    </div>
                                                    <div class="text-[13px]">Amount: <span class="text-danger font-medium">1.5 ETH</span></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item">
                                            <div class="flex gap-3 items-center flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-success-transparent">
                                                        <i class="ri-coin-line text-[25px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <div class="mb-1 flex justify-between gap-1">
                                                        <span class="font-medium">NFT Purchase</span>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50 ms-auto inline-block">5 mins ago</span>
                                                    </div>
                                                    <div class="text-[13px]">Price: <span class="font-medium">$350</span></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="ti-list-group-item border-bottom">
                                            <div class="flex gap-3 items-center flex-wrap">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-lg bg-info-transparent">
                                                        <i class="ri-arrow-left-line text-[25px]"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <div class="mb-1 flex justify-between gap-1">
                                                        <span class="font-medium">ETH Withdrawal</span>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50 ms-auto inline-block">2 hours ago</span>
                                                    </div>
                                                    <div class="text-[13px]"> Amount: <span class="text-danger font-medium">5.0  ETH</span></div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title"> Choose Network </div>
                                    <button type="button" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light m-0">Add Network</button>
                                </div>
                                <div class="box-body">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <div class="">
                                            <div class=" nft-wallet active">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-sm avatar-rounded p-1 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/34.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Etherium</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="nft-wallet">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-sm avatar-rounded p-1 bg-primary-transparent">
                                                                <img src="{{asset('build/assets/images/nft-images/33.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Binance</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class=" nft-wallet">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar p-1 avatar-sm avatar-rounded  bg-primary-transparent">
                                                                <img src="{{asset('build/assets/images/nft-images/32.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Solana</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class=" nft-wallet">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-sm avatar-rounded  bg-primary-transparent p-1">
                                                                <img src="{{asset('build/assets/images/nft-images/28.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Tezos</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class=" nft-wallet">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-sm avatar-rounded  bg-primary-transparent p-1">
                                                                <img src="{{asset('build/assets/images/nft-images/30.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Avalanche</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="nft-wallet">
                                                <div class="box-body p-2">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="leading-none">
                                                            <span class="avatar avatar-sm p-1 avatar-rounded bg-primary-transparent">
                                                                <img src="{{asset('build/assets/images/nft-images/29.png')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h6 class="text-sm font-medium mb-0 me-1">Cardano</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Choose Wallet
                                    </div>
                                    <button type="button" class="ti-btn ti-btn-secondary btn-wave m-0">Add New Wallet</button>
                                </div>
                                <div class="box-body p-4">
                                    <div class="grid grid-cols-12 sm:gap-x-6 justify-center">
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet-card active">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/22.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">MetaMask</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);" class="text-primary underline font-medium">
                                                                View More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/23.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">Enjin Wallet</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);" class="text-primary underline font-medium">
                                                                View More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/20.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">Trust Wallet</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);" class="text-primary underline font-medium">
                                                                View More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/24.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">Coinbase Wallet</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);" class="text-primary underline font-medium">
                                                                View More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/19.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">Lido</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);"
                                                                class="text-primary underline font-medium">View
                                                                More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-4 col-span-12">
                                            <div class="box nft-wallet">
                                                <div class="box-body">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="stretched-link"></a>
                                                    <div class="flex items-center justify-between flex-wrap">
                                                        <div class="flex items-center gap-2 flex-wrap me-2">
                                                            <span class="avatar avatar-lg avatar-rounded p-2 bg-light">
                                                                <img src="{{asset('build/assets/images/nft-images/27.png')}}" alt="">
                                                            </span>
                                                            <div>
                                                                <h6 class="font-semibold mb-0">Huobi Wallet</h6>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <a href="javascript:void(0);"
                                                                class="text-primary underline font-medium">View
                                                                More<i class="ri-arrow-right-line ms-1 rtl:rotate-180"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <button type="button" class="ti-btn ti-btn-success float-end btn-wave m-0">Connect</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	


@endsection
