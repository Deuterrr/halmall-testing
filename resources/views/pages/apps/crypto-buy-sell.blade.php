
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Buy & Sell</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Crypto</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Buy & Sell</li>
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
                                <div class="box-body">
                                    <div class="flex items-center gap-3">
                                        <div class="leading-none">
                                            <span class="avatar avatar-lg bg-primary-transparent">
                                                <span class="avatar avatar-md bg-primary">
                                                    <i class="ri-arrow-left-down-line text-xl"></i>
                                                </span>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h4 class="font-semibold mb-1">$19.56k</h4>
                                            <span class="">Total Buy</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Increase</span>
                                            <span class="badge bg-success-transparent"><i class="ti ti-arrow-up me-1"></i>4.97%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-center gap-3">
                                        <div class="leading-none">
                                            <span class="avatar avatar-lg bg-secondary-transparent">
                                                <span class="avatar avatar-md bg-secondary">
                                                    <i class="ri-arrow-right-up-line text-xl"></i>
                                                </span>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h4 class="font-semibold mb-1">$12.76k</h4>
                                            <span class="">Total Sell</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Decrease</span>
                                            <span class="badge bg-danger-transparent"><i class="ti ti-arrow-down me-1"></i>1.65%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-center gap-3">
                                        <div class="leading-none">
                                            <span class="avatar avatar-lg bg-success-transparent">
                                                <span class="avatar avatar-md bg-success">
                                                    <i class="ri-arrow-left-down-line text-xl"></i>
                                                </span>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h4 class="font-semibold mb-1">$2.56k</h4>
                                            <span class="">Today Buy</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Increase</span>
                                            <span class="badge bg-success-transparent"><i class="ti ti-arrow-up me-1"></i>2.75%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-center gap-3">
                                        <div class="leading-none">
                                            <span class="avatar avatar-lg bg-info-transparent">
                                                <span class="avatar avatar-md bg-info">
                                                    <i class="ri-arrow-right-up-line text-xl"></i>
                                                </span>
                                            </span>
                                        </div>
                                        <div class="flex-auto">
                                            <h4 class="font-semibold mb-1">$9.53k</h4>
                                            <span class="">Today Sell</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="block text-textmuted dark:text-textmuted/50 text-[13px] mb-1">Decrease</span>
                                            <span class="badge bg-danger-transparent"><i class="ti ti-arrow-down me-1"></i>0.76%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-8 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Buy & Sell Statistics
                                    </div>
                                    <div class="inline-flex rounded-sm"> 
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] bg-primary btn-wave text-white waves-effect waves-light">1D</button>
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] btn-wave ti-btn-soft-primary waves-effect waves-light">1W</button>
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] btn-wave ti-btn-soft-primary waves-effect waves-light">1M</button>
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] btn-wave ti-btn-soft-primary !rounded-s-none waves-effect waves-light">3M</button>
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] btn-wave ti-btn-soft-primary !rounded-s-none waves-effect waves-light">6M</button>
                                        <button type="button"
                                            class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.45rem] !px-[0.75rem] btn-wave ti-btn-soft-primary !rounded-s-none waves-effect waves-light">1Y</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6 pb-3 gap-y-3">
                                        <div class="col">
                                            <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                <span class="block text-xs">Total Buy</span>
                                                <span class="block font-medium text-[15px] text-success">$324.25 USD</span>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                <span class="block text-xs">Total Sell</span>
                                            <span class="block font-medium text-[15px] text-danger">$4,235.25 USD</span>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                <span class="block text-xs">Available Balance</span>
                                                <span class="block font-medium text-[15px] text-primary">$22,803.92 USD</span>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                <span class="block text-xs">Total Crypto Asset Value</span>
                                                <span class="block font-medium text-[15px] text-warning">$4,56,683.00 USD</span>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                <span class="block text-xs">Total Amount</span>
                                                <span class="block font-medium text-[15px] text-info">$2,34,4543.00 USD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="buy_sell-statistics" class="px-4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                    <nav class="flex gap-2 space-x-2 rtl:space-x-reverse flex-wrap xl:flex-nowrap" aria-label="Tabs" role="tablist">
                                        <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.5rem] px-4 inline-flex items-center gap-2 bg-light text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white active w-full" data-hs-tab="#users-tab-pane">
                                            Buy
                                        </button>
                                        <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.5rem] px-4 inline-flex items-center gap-2 bg-light text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white w-full" data-hs-tab="#groups-tab-pane">
                                            Sell
                                        </button>
                                        <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.5rem] px-4 inline-flex items-center gap-2 bg-light text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white w-full" data-hs-tab="#contacts-tab-pane">
                                            Transfer
                                        </button>
                                    </nav>
                                </div>
                                <div class="box-body">
                                    <div class="">
                                        <div id="users-tab-pane" class="chat-users-tab p-4 pt-0" role="tabpanel">
                                            <div>
                                                <div class="input-group mb-3 flex-nowrap crypto-buy-select">
                                                    <input type="text" class="form-control border-e-0" aria-label="crypto buy select" placeholder="Select Currency">
                                                    <select class="form-control rounded-s-none" data-trigger id="choices-single-default">
                                                        <option value="">BTC</option>
                                                        <option value="Choice 1">ETH</option>
                                                        <option value="Choice 2">XRP</option>
                                                        <option value="Choice 3">DASH</option>
                                                        <option value="Choice 4">NEO</option>
                                                        <option value="Choice 5">LTC</option>
                                                        <option value="Choice 6">BSD</option>
                                                    </select>
                                                </div>
                                                <div class="input-group mb-3 flex-nowrap crypto-buy-select">
                                                    <input type="text" class="form-control border-e-0" aria-label="crypto buy select">
                                                    <select class="form-control" data-trigger id="choices-single-default1">
                                                        <option value="">USD</option>
                                                        <option value="Choice 1">AED</option>
                                                        <option value="Choice 2">AUD</option>
                                                        <option value="Choice 3">ARS</option>
                                                        <option value="Choice 4">AZN</option>
                                                        <option value="Choice 5">BGN</option>
                                                        <option value="Choice 6">BRL</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <div class="text-sm py-2"><span class="font-medium text-dark dark:text-defaulttextcolor/80">Price:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm inline-block">6.003435</span><span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">BTC</span></div>
                                                    <div class="text-sm py-2"><span class="font-medium text-dark dark:text-defaulttextcolor/80">Amount:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm inline-block">2,34,4543.00</span><span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">LTC</span></div>
                                                    <div class="font-medium text-sm py-2">Total: <span class="text-sm inline-block">22.00 BTC</span></div>
                                                    <div class="text-xs text-success !mb-6">Additional Charges: 0.32%(0.0001231 BTC)</div>
                                                    <label class="font-medium text-xs">SELECT PAYMENT METHOD :</label>
                                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-2 !mt-4">
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                                <div class="form-check mb-0">
                                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                                                                    <label class="form-check-label text-xs" for="flexRadioDefault1">
                                                                        Credit / Debit Cards
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                                <div class="form-check mb-0">
                                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                                                                    <label class="form-check-label text-xs" for="flexRadioDefault2">
                                                                        Paypal
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                                <div class="form-check mb-0">
                                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3">
                                                                    <label class="form-check-label text-xs" for="flexRadioDefault3">
                                                                        Wallet
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid mt-4 pt-1">
                                                    <button type="button" class="ti-btn ti-btn-primary btn-wave ti-btn-lg">BUY</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="groups-tab-pane" class="hidden chat-groups-tab p-4 pt-0" role="tabpanel">
                                            <div class="input-group mb-3 flex-nowrap crypto-buy-select">
                                                <input type="text" class="form-control border-e-0" aria-label="crypto buy select" placeholder="Select Currency">
                                                <select class="form-control" data-trigger id="choices-single-default2">
                                                    <option value="">BTC</option>
                                                    <option value="Choice 1">ETH</option>
                                                    <option value="Choice 2">XRP</option>
                                                    <option value="Choice 3">DASH</option>
                                                    <option value="Choice 4">NEO</option>
                                                    <option value="Choice 5">LTC</option>
                                                    <option value="Choice 6">BSD</option>
                                                </select>
                                            </div>
                                            <div class="input-group mb-3 flex-nowrap crypto-buy-select">
                                                <input type="text" class="form-control border-e-0" aria-label="crypto buy select">
                                                <select class="form-control" data-trigger id="choices-single-default3">
                                                    <option value="">USD</option>
                                                    <option value="Choice 1">AED</option>
                                                    <option value="Choice 2">AUD</option>
                                                    <option value="Choice 3">ARS</option>
                                                    <option value="Choice 4">AZN</option>
                                                    <option value="Choice 5">BGN</option>
                                                    <option value="Choice 6">BRL</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <span class="ti-form-label">Crypto Value :</span>
                                                <div class="position-relative">
                                                    <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm flex items-center justify-between gap-3 mt-1">
                                                        <div class="gap-2 flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-light p-2">
                                                                    <img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="font-medium">Bitcoin - BTC</div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="font-medium block">0.374638535 BTC</span>
                                                            <span class="text-textmuted dark:text-textmuted/50">$5,364.65</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <span class="ti-form-label">Deposit To :</span>
                                                <div class="position-relative">
                                                    <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm flex items-center gap-2 mt-1">
                                                        <div class="leading-none">
                                                            <span class="avatar bg-light p-2">
                                                                <i class="ri-bank-line text-info text-xl"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium block">Banking</span>
                                                            <span class="text-textmuted dark:text-textmuted/50">Checking ...</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-sm py-2">
                                                    <div class="inline-flex">
                                                        <span class="font-medium text-dark dark:text-defaulttextcolor/80">Price:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm">6.003435</span>
                                                    </div>
                                                    <span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">BTC</span>
                                                </div>
                                                <div class="text-sm py-2">
                                                    <div class="inline-flex">
                                                        <span class="font-medium text-dark dark:text-defaulttextcolor/80">Amount:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm">2,34,4543.00</span>
                                                    </div>
                                                    <span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">LTC</span>
                                                </div>
                                            </div>
                                            <div class="grid mt-4">
                                                <button type="button" class="ti-btn ti-btn-danger btn-wave ti-btn-lg">SELL</button>
                                            </div>
                                        </div>
                                        <div id="contacts-tab-pane" class="hidden chat-contacts-tab p-4 pt-0" role="tabpanel">
                                            <div class="mb-3">
                                                <span class="ti-form-label">Crypto Value :</span>
                                                <div class="position-relative">
                                                    <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm flex items-center justify-between gap-3 mt-1">
                                                        <div class="gap-2 flex items-center">
                                                            <div class="leading-none">
                                                                <span class="avatar bg-light p-2">
                                                                    <img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div class="font-medium">Bitcoin - BTC</div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="font-medium block">0.374638535 BTC</span>
                                                            <span class="text-textmuted dark:text-textmuted/50">$5,364.65</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <span class="ti-form-label">Deposit To :</span>
                                                <div class="position-relative">
                                                    <div class="p-2 border border-defaultborder dark:border-defaultborder/10 rounded-sm flex items-center gap-2 mt-1">
                                                        <div class="leading-none">
                                                            <span class="avatar bg-light p-2">
                                                                <i class="ri-bank-line text-info text-xl"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium block">Banking</span>
                                                            <span class="text-textmuted dark:text-textmuted/50">Checking ...</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <span class="block font-medium">Amount :</span> 
                                                <div class="flex items-center justify-between text-textmuted dark:text-textmuted/50">
                                                    <div>Weekly Bank Limit</div>
                                                    <div>$10,000 remaining</div>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3 flex-nowrap crypto-buy-select">
                                                <input type="text" class="form-control border-e-0" aria-label="crypto buy select">
                                                <select class="form-control" data-trigger id="choices-single-default4">
                                                    <option value="">USD</option>
                                                    <option value="Choice 1">AED</option>
                                                    <option value="Choice 2">AUD</option>
                                                    <option value="Choice 3">ARS</option>
                                                    <option value="Choice 4">AZN</option>
                                                    <option value="Choice 5">BGN</option>
                                                    <option value="Choice 6">BRL</option>
                                                </select>
                                            </div>
                                            <div>
                                                <div class="text-sm py-2">
                                                    <div class="inline-flex">
                                                        <span class="font-medium text-dark dark:text-defaulttextcolor/80">Price:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm">6.003435</span>
                                                    </div>
                                                    <span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">BTC</span>
                                                </div>
                                                <div class="text-sm py-2">
                                                    <div class="inline-flex">
                                                        <span class="font-medium text-dark dark:text-defaulttextcolor/80">Amount:</span><span class="text-textmuted dark:text-textmuted/50 ms-2 text-sm">2,34,4543.00</span>
                                                    </div>
                                                    <span class="text-dark font-medium float-end dark:text-defaulttextcolor/80">LTC</span>
                                                </div>
                                            </div>
                                            <div class="grid mt-4">
                                                <button type="button" class="ti-btn ti-btn-success btn-wave ti-btn-lg">Transfer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Crypto Buy & Sell JS -->
        @vite('resources/assets/js/crypto-buy-sell.js')

@endsection
