
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Currency Exchange</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Crypto</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Currency Exchange</li>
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
                            <div class="box currency-exchange-card">
                                <div class="currency-exchange-card-background">
                                    <img src="{{asset('build/assets/images/media/media-77.jpg')}}" alt=""> 
                                </div>
                                <div class="box-body p-5 flex items-center justify-center">
                                    <div class="container">
                                        <h3 class="text-fixed-white text-center">Buy and Sell Coins without additional fees</h3>
                                        <span class="block text-base text-fixed-white text-center opacity-8 mb-4">
                                            Buy now and get +50% extra bonus Minimum pre-sale amount 100 Crypto Coin. We accept BTC crypto-currency..
                                        </span>
                                        <div class="grid grid-cols-12">
                                            <div class="xl:col-span-1 col-span-12"></div>
                                            <div class="xl:col-span-10 col-span-12">
                                            <div class="p-4 mb-4 rounded-sm currency-exchange-area">
                                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                        <div class="xl:col-span-5 col-span-12">
                                                            <p class="mb-2 text-sm text-fixed-white font-semibold">From :</p>
                                                            <div class="input-group flex flex-nowrap">
                                                                <input type="text" class="form-control !border-e-0 py-0 crypto-buy-sell-input" aria-label="crypto buy select" placeholder="Enter Amount">
                                                                <select class="form-control" data-trigger name="Vacancies">
                                                                    <option value="Choice 1">Bitcoin</option> 
                                                                    <option value="Choice 2">Etherium</option> 
                                                                    <option value="Choice 3">Litecoin</option>
                                                                    <option value="Choice 4">Ripple</option>
                                                                    <option value="Choice 5">ADA</option>
                                                                    <option value="Choice 6">Neo</option>
                                                                    <option value="Choice 7">Stellar</option>
                                                                    <option value="Choice 8">EOS</option>
                                                                    <option value="Choice 9">NEM</option>
                                                                </select>
                                                            </div>
                                                            <p class="mt-2 mb-0 text-fixed-white opacity-8">1BTC= 0.85645638USD</p>
                                                        </div>
                                                        <div class="xl:col-span-2 col-span-12 justify-center flex items-center">
                                                            <span class="p-1 border border-white/10 rounded-full">
                                                                <button class="ti-btn ti-btn-icon rounded-full ti-btn-secondary m-0"><i class="ri-arrow-left-right-line"></i></button>
                                                            </span>
                                                        </div>
                                                        <div class="xl:col-span-5 col-span-12">
                                                            <p class="mb-2 text-sm text-fixed-white font-semibold">To :</p>
                                                            <div class="input-group flex flex-nowrap">
                                                                <input type="text" class="form-control !border-e-0 py-0" value="1350.93" placeholder="Exchange Amount">
                                                                <select class="form-control" data-trigger name="Vacancies">
                                                                    <option value="Choice 1">USD</option> 
                                                                    <option value="Choice 2">Pound</option> 
                                                                    <option value="Choice 3">Rupee</option>
                                                                    <option value="Choice 4">Euro</option>
                                                                    <option value="Choice 5">Won</option>
                                                                    <option value="Choice 6">Dinar</option>
                                                                    <option value="Choice 7">Rial</option>
                                                                </select>
                                                            </div> 
                                                            <p class="mt-2 mb-0 text-fixed-white opacity-8">We Use Mindmarket Rates<i class="ri-error-warning-line ms-1"></i></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-1 col-span-12"></div>
                                        </div>
                                        <div class="text-center">
                                            <button class="ti-btn ti-btn-success btn-wave">Exchange Now</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6 justify-center">
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Bitcoin.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Bitcoin - BTC</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">24.3% <span class="text-xs text-warning opacity-70 ms-2">+0.59<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span><span class="badge bg-success-transparent text-[10px] ms-2">24H</span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-primary">0.00434</span>
                                            <span class="block text-success font-medium">$30.29</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="btc-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Etherium - ETH</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-secondary">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="eth-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Dash.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Dash - DASH</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-success">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="dash-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Litecoin.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Litecoin - LTC</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-warning">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="ltc-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ripple.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Ripple - XRS</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-pink">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="xrs-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Golem.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Golem - GLM</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-purple">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="glm-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/Monero.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">Monero</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-danger">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="monero-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body mb-3">
                                    <div class="flex items-top justify-between mb-3 flex-wrap">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="leading-none">
                                                    <span class="avatar avatar-rounded avatar-xs">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/square-color/EOS.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <h6 class="font-medium mb-0">EOS</h6>
                                            </div>
                                            <span class="text-[25px] flex items-center">17.67% <span class="text-xs text-warning opacity-70 ms-2">+1.30<i class="ti ti-arrow-big-up-line ms-1 inline-flex"></i></span></span>
                                        </div>
                                        <div class="text-end mb-3">
                                            <span class="block text-sm mb-1 text-info">1.2923</span>
                                            <span class="block text-success font-medium">$2,283.73</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="eos-currency-chart" class="mt-1 w-full"></div>
                            </div>
                        </div>
                        <div class="xl:col-span-12 col-span-12">
                            <div class="text-center my-4">
                                <button type="button" class="ti-btn bg-primary/10 text-primary ti-btn-loader border border-primary/30">
                                        <span class="loading"><i
                                            class="ri-loader-4-line text-[1rem] animate-spin"></i></span>
                                        <span class="me-2">Loading</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Crypto Currency Exchange JS -->
        @vite('resources/assets/js/crypto-currency-exchange.js')

@endsection
