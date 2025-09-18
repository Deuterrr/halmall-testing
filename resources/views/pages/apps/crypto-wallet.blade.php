
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Wallet</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Crypto</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Wallet</li>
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
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        BTC WALLET
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="p-4 bg-light border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                        <div class="flex items-center justify-between gap-2 flex-wrap">
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Bitcoin.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="block text-textxmuted text-xs font-normal">Available BTC</span>
                                                    <span class="font-semibold">0.05437 BTC</span>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="font-semibold">$1646.94 USD</span>
                                                <span class="block text-textxmuted text-xs font-normal">In USD</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between mt-2">
                                            <span class="block text-textxmuted">Profit Today</span>
                                            <span class="text-danger font-semibold text-xs inline-flex items-center">
                                                <span class="me-1"><i class="ti ti-trending-down align-middle"></i></span>
                                                <span class="">-29.76%</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer border-t-0 pt-0 !pb-6">
                                    <div class="ti-btn-list text-center flex flex-wrap gap-2">
                                        <button class="ti-btn ti-btn-primary flex-auto btn-wave">Swap</button>
                                        <button class="ti-btn ti-btn-secondary flex-auto btn-wave">Deposit</button>
                                        <button class="ti-btn ti-btn-success flex-auto btn-wave">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        ETH WALLET
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="p-4 bg-light border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                        <div class="flex items-center justify-between gap-2 flex-wrap">
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="block text-textxmuted text-xs font-normal">Available ETH</span>
                                                    <span class="font-semibold">2.3892 ETH</span>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="font-semibold">$4581.24 USD</span>
                                                <span class="block text-textxmuted text-xs font-normal">In USD</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between mt-2">
                                            <span class="block text-textxmuted">Profit Today</span>
                                            <span class="text-success font-semibold text-xs inline-flex items-center">
                                                <span class="me-1"><i class="ti ti-trending-up align-middle"></i></span>
                                                <span class="">+9.57%</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer pt-0 border-t-0 !pb-6">
                                    <div class="ti-btn-list text-center flex flex-wrap gap-2">
                                        <button class="ti-btn ti-btn-primary flex-auto btn-wave">Swap</button>
                                        <button class="ti-btn ti-btn-secondary flex-auto btn-wave">Deposit</button>
                                        <button class="ti-btn ti-btn-success flex-auto btn-wave">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        XRP WALLET
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="p-4 bg-light border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                        <div class="flex items-center justify-between gap-2 flex-wrap">
                                            <div class="flex items-center gap-2">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ripple.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="block text-textxmuted text-xs font-normal">Available XRP</span>
                                                    <span class="font-semibold">234.943 XRP</span>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="font-semibold">$192.29 USD</span>
                                                <span class="block text-textxmuted text-xs font-normal">In USD</span>
                                            </div>
                                        </div> 
                                        <div class="flex items-center justify-between mt-2">
                                            <span class="block text-textxmuted">Profit Today</span>
                                            <span class="text-danger font-semibold text-xs inline-flex items-center">
                                                <span class="me-1"><i class="ti ti-trending-down align-middle"></i></span>
                                                <span class="">-12.67%</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer pt-0 border-t-0 !pb-6">
                                    <div class="ti-btn-list text-center flex flex-wrap gap-2">
                                        <button class="ti-btn ti-btn-primary flex-auto btn-wave">Swap</button>
                                        <button class="ti-btn ti-btn-secondary flex-auto btn-wave">Deposit</button>
                                        <button class="ti-btn ti-btn-success flex-auto btn-wave">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                                <div class="box">
                                    <div class="box-body">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center gap-2">
                                                <span class="avatar avatar-sm bg-primary"><i class="ri-wallet-2-line text-sm"></i></span>
                                                <h6 class="mb-0 text-textxmuted">Balance</h6>
                                            </div>
                                            <div class="ti-dropdown hs-dropdown ms-2">
                                                <button type="button" class="ti-btn ti-btn-outline-light border border-defaultborder dark:border-defaultborder/10 !py-2 ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span class="avatar avatar-xs avatar-rounded me-2 align-middle"><img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/bitcoin-btc-logo.svg')}}" alt=""></span>BTC<i class="ri-arrow-down-s-line align-middle inline-block"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded me-2 align-middle"><img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/ethereum-eth-logo.svg')}}" alt=""></span>Etherium</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded me-2 align-middle"><img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/tether-usdt-logo.svg')}}" alt=""></span>Tether</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded me-2 align-middle"><img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/xrp-xrp-logo.svg')}}" alt=""></span>XRP</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded me-2 align-middle"><img src="{{asset('build/assets/images/crypto-currencies/crypto-icons/tron-trx-logo.svg')}}" alt=""></span>TRON</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="text-[25px] mb-6 font-semibold">$1,280,577.856</p>
                                        <div class="ti-main-progress !h-full items-center mb-4">
                                            <div class="w-full h-[0.4rem] ti-main-progress-bar bg-primary !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                            <div class="w-full h-[0.4rem] ti-main-progress-bar bg-secondary !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                            <div class="w-full h-[0.4rem] ti-main-progress-bar bg-success !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                            <div class="w-full h-[0.4rem] ti-main-progress-bar bg-info !rounded-md text-xs text-white text-center whitespace-nowrap transition duration-500" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="block text-textxmuted">Profit Today</span>
                                            <span class="text-danger font-semibold text-xs">
                                                <span class="me-1"><i class="ti ti-trending-down align-middle"></i></span>
                                                <span class="">-29.76%</span>
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-12 gap-y-3">
                                            <div class="xl:col-span-6 col-span-12">
                                                <span class="mb-0 me-1 project-category category1">BTC <span class="text-textxmuted text-xs ms-2">($12,474)</span></span>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <span class="mb-0 me-1 project-category category2">ETH <span class="text-textxmuted text-xs ms-2">($11,485)</span></span>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <span class="mb-0 me-1 project-category category3">USDT <span class="text-textxmuted text-xs ms-2">($9,756)</span></span>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <span class="mb-0 me-1 project-category category4">Other <span class="text-textxmuted text-xs ms-2">($123,575)</span></span>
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
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                BTC Wallet Address
                                            </div>
                                            <div>
                                                <button class="ti-btn ti-btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap justify-between gap-4 mb-3">
                                                <div class="flex-auto">
                                                    <label for="btc-wallet-address1" class="ti-form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address1" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="ti-btn ti-btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/media/media-68.png')}}" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-success-transparent">
                                                                    <i class="ti ti-arrow-narrow-down text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Received</span>
                                                                <span class="block font-semibold">6.2834 <span class="text-xs text-textxmuted font-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-secondary-transparent">
                                                                    <i class="ti ti-caret-up text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Sent</span>
                                                                <span class="block font-semibold">2.7382 <span class="text-xs text-textxmuted font-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-info-transparent">
                                                                    <i class="ti ti-wallet text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Wallet Balance</span>
                                                                <span class="block font-semibold">12.5232 <span class="text-xs text-textxmuted font-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                ETH Wallet Address
                                            </div>
                                            <div>
                                                <button class="ti-btn ti-btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap justify-between gap-4 mb-3">
                                                <div class="flex-auto">
                                                    <label for="btc-wallet-address2" class="ti-form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address2" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="ti-btn ti-btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/media/media-68.png')}}" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-success-transparent">
                                                                    <i class="ti ti-arrow-narrow-down text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Received</span>
                                                                <span class="block font-semibold">6.2834 <span class="text-xs text-textxmuted font-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-secondary-transparent">
                                                                    <i class="ti ti-caret-up text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Sent</span>
                                                                <span class="block font-semibold">2.7382 <span class="text-xs text-textxmuted font-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-info-transparent">
                                                                    <i class="ti ti-wallet text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Wallet Balance</span>
                                                                <span class="block font-semibold">12.5232 <span class="text-xs text-textxmuted font-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                LTC Wallet Address
                                            </div>
                                            <div>
                                                <button class="ti-btn ti-btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap justify-between gap-4 mb-3">
                                                <div class="flex-auto">
                                                    <label for="btc-wallet-address3" class="ti-form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address3" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="ti-btn ti-btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/media/media-68.png')}}" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-success-transparent">
                                                                    <i class="ti ti-arrow-narrow-down text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Received</span>
                                                                <span class="block font-semibold">6.2834 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-secondary-transparent">
                                                                    <i class="ti ti-caret-up text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Sent</span>
                                                                <span class="block font-semibold">2.7382 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-info-transparent">
                                                                    <i class="ti ti-wallet text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Wallet Balance</span>
                                                                <span class="block font-semibold">12.5232 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                            XRP Wallet Address
                                            </div>
                                            <div>
                                                <button class="ti-btn ti-btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="flex items-center flex-wrap justify-between gap-4 mb-3">
                                                <div class="flex-auto">
                                                    <label for="btc-wallet-address5" class="ti-form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address5" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="ti-btn ti-btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/media/media-68.png')}}" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-success-transparent">
                                                                    <i class="ti ti-arrow-narrow-down text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Received</span>
                                                                <span class="block font-semibold">6.2834 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-secondary-transparent">
                                                                    <i class="ti ti-caret-up text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Sent</span>
                                                                <span class="block font-semibold">2.7382 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="rounded-sm p-4 bg-light">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-info-transparent">
                                                                    <i class="ti ti-wallet text-xl"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block text-textxmuted">Wallet Balance</span>
                                                                <span class="block font-semibold">12.5232 <span class="text-xs text-textxmuted font-normal">LTC</span></span>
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
                    </div>
                <!-- End::row-2 -->
                 

@endsection

@section('scripts')
	


@endsection
