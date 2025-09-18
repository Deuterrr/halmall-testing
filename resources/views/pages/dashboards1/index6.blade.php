
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">NFT</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Dashboards
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">NFT</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light me-2">
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade
                            </button>
                            <button type="button" class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light">
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report
                            </button>
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start:: row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-8 col-span-12">
                            <div class="grid grid-cols-12 sm:gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box nft-banner-card overflow-hidden rounded-xl">
                                        <div class="nft-banner-card-background">
                                            <img class="rounded-xl" src="{{asset('build/assets/images/nft-images/38.jpg')}}" alt="">
                                        </div>
                                        <div class="box-body p-[3rem]">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="lg:col-span-7 col-span-12">
                                                    <h3 class="font-semibold text-fixed-white leading-[1.2] mb-3">
                                                        Discover, Collect, Create: Your NFT Universe Awaits!
                                                    </h3>
                                                    <p class="text-fixed-white text-[15px] op-8 mb-6">Explore unique digital assets, connect with creators, and unlock endless possibilities in the world of nft's.</p>
                                                    <button class="ti-btn ti-btn-primary btn-wave">Discover Now<i class="ti ti-arrow-narrow-right mx-2 align-middle"></i></button>
                                                </div>
                                                <div class="lg:col-span-5 col-span-12">
                                                    <img src="{{asset('build/assets/images/nft-images/1.png')}}" class="img-fluid nft-main-banner-image lg:block hidden" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-3 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start gap-3 flex-wrap">
                                                <div>
                                                    <span class="avatar avatar-md bg-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><polygon points="152 224 104 152 76.36 193.46 60 168 24 224 152 224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><polyline points="152 32 152 88 208 88" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M192,224h8a8,8,0,0,0,8-8V88L152,32H56a8,8,0,0,0-8,8v88" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block mb-2">Total Assets</span>
                                                    <h3 class="font-semibold mb-1 leading-none">12,432 </h3>
                                                    <div class="text-textmuted dark:text-textmuted/50 inline-flex"><span class="text-success me-1 inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>2.5%</span>Increased</div>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0" href="javascript:void(0);" data-bs-toggle="dropdown"> 
                                                        <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                                    </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-3 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start gap-3 flex-wrap">
                                                <div>
                                                    <span class="avatar avatar-md bg-secondary svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><line x1="128" y1="24" x2="128" y2="48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="128" y1="208" x2="128" y2="232" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><path d="M184,88a40,40,0,0,0-40-40H112a40,40,0,0,0,0,80h40a40,40,0,0,1,0,80H104a40,40,0,0,1-40-40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block mb-2">Total Value</span>
                                                    <h3 class="font-semibold mb-1 leading-none">$9,432</h3>
                                                    <div class="text-textmuted dark:text-textmuted/50 inline-flex"><span class="text-danger me-1 inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>2.5%</span>Decreased</div>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0" href="javascript:void(0);" data-bs-toggle="dropdown"> 
                                                        <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                                    </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-3 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start gap-3 flex-wrap">
                                                <div>
                                                    <span class="avatar avatar-md bg-success svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M54.46,201.54c-9.2-9.2-3.1-28.53-7.78-39.85C41.82,150,24,140.5,24,128s17.82-22,22.68-33.69C51.36,83,45.26,63.66,54.46,54.46S83,51.36,94.31,46.68C106.05,41.82,115.5,24,128,24S150,41.82,161.69,46.68c11.32,4.68,30.65-1.42,39.85,7.78s3.1,28.53,7.78,39.85C214.18,106.05,232,115.5,232,128S214.18,150,209.32,161.69c-4.68,11.32,1.42,30.65-7.78,39.85s-28.53,3.1-39.85,7.78C150,214.18,140.5,232,128,232s-22-17.82-33.69-22.68C83,204.64,63.66,210.74,54.46,201.54Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><circle cx="96" cy="96" r="16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><circle cx="160" cy="160" r="16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line x1="88" y1="168" x2="168" y2="88" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block mb-2">Total Sales</span>
                                                    <h3 class="font-semibold mb-1 leading-none">3,132</h3>
                                                    <div class="text-textmuted dark:text-textmuted/50 inline-flex"><span class="text-success me-1 inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>2.5%</span>Increased</div>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0" href="javascript:void(0);" data-bs-toggle="dropdown"> 
                                                        <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                                    </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-3 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="flex items-start gap-3 flex-wrap">
                                                <div>
                                                    <span class="avatar avatar-md bg-info svg-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256"><rect width="256" height="256" fill="none"/><path d="M40,56V184a16,16,0,0,0,16,16H216a8,8,0,0,0,8-8V80a8,8,0,0,0-8-8H56A16,16,0,0,1,40,56h0A16,16,0,0,1,56,40H192" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><circle cx="180" cy="132" r="12"/></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <span class="block mb-2">Total Revenue</span>
                                                    <h3 class="font-semibold mb-1 leading-none">$2,561.09</h3>
                                                    <div class="text-textmuted dark:text-textmuted/50 inline-flex"><span class="text-success me-1 inline-flex items-center"><i class="ti ti-arrow-narrow-up"></i>2.5%</span>Increased</div>
                                                </div>
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a aria-label="anchor" class="ti-dropdown-toggle hs-dropdown-toggle !p-0" href="javascript:void(0);" data-bs-toggle="dropdown"> 
                                                        <i class="ri-more-2-fill text-lg text-textmuted dark:text-textmuted/50"></i>
                                                    </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Week</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Day</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Year</a></li> 
                                                    </ul> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-4 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">
                                        Top Creators
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <th>
                                                        Creator Name
                                                    </th>
                                                    <th class="text-center">Total NFTs</th>
                                                    <th class="text-center">Followers</th>
                                                    <th class="!text-end">Total Sales</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded-sm">
                                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold block leading-none mb-1">JohnDoe</span>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50">johndoe123</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        100
                                                    </td>
                                                    <td class="text-center">10,000</td>
                                                    <td class="text-end">
                                                        <span class="block leading-none">500 ETH</span>
                                                        <span class="text-success text-[13px]"><i class="ti ti-arrow-narrow-up"></i>4.25%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded-sm">
                                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold block leading-none mb-1">JaneSmith</span>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50">jane_smith</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        80
                                                    </td>
                                                    <td class="text-center">8,500</td>
                                                    <td class="text-end">
                                                        <span class="block leading-none">400 ETH</span>
                                                        <span class="text-danger text-[13px]"><i class="ti ti-arrow-narrow-down"></i>0.84%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded bg-success-transparent text-xl">
                                                                    CA
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold block leading-none mb-1">CryptoArt123</span>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50">crypto_123</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        70
                                                    </td>
                                                    <td class="text-center">7,200</td>
                                                    <td class="text-end">
                                                        <span class="block leading-none">300 ETH</span>
                                                        <span class="text-success text-[13px]"><i class="ti ti-arrow-narrow-up"></i>1.66%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded-sm">
                                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold block leading-none mb-1">ArtisanX</span>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50">artisan_x</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        60
                                                    </td>
                                                    <td class="text-center">6,800</td>
                                                    <td class="text-end">
                                                        <span class="block leading-none">250 ETH</span>
                                                        <span class="text-success text-[13px]"><i class="ti ti-arrow-narrow-up"></i>12.85%</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="border-bottom-0">
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded-sm">
                                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold block leading-none mb-1">ArtisanX</span>
                                                                <span class="text-[13px] text-textmuted dark:text-textmuted/50">artisan_x</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center border-bottom-0">
                                                        60
                                                    </td>
                                                    <td class="text-center border-bottom-0">5,500</td>
                                                    <td class="text-end border-bottom-0">
                                                        <span class="block leading-none">250 ETH</span>
                                                        <span class="text-danger text-[13px]"><i class="ti ti-arrow-narrow-down"></i>1.37%</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="mb-6 flex items-center justify-between flex-wrap gap-2"> 
                                <h6 class="font-semibold mb-0">Trending NFT'S :</h6> 
                                <div class="inline-flex rounded-sm"> 
                                    <button type="button"
                                        class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.25rem] !px-[0.8rem] bg-primary btn-wave text-white waves-effect waves-light">1D</button>
                                    <button type="button"
                                        class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.25rem] !px-[0.8rem] btn-wave ti-btn-soft-primary waves-effect waves-light">1W</button>
                                    <button type="button"
                                        class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.25rem] !px-[0.8rem] btn-wave ti-btn-soft-primary waves-effect waves-light">1M</button>
                                    <button type="button"
                                        class="ti-btn-group !border-0 !text-[0.8rem] !py-[0.25rem] !px-[0.8rem] btn-wave ti-btn-soft-primary !rounded-s-none waves-effect waves-light">1Y</button>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 mb-6 flex-wrap">
                                <div class="nft-tag nft-tag-primary active">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-world text-base"></i></span>
                                    <span class="nft-tag-text">All</span>
                                </div>
                                <div class="nft-tag nft-tag-secondary">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-flame text-base"></i></span>
                                    <span class="nft-tag-text">New Trends</span>
                                </div>
                                <div class="nft-tag nft-tag-info">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-palette text-base"></i></span>
                                    <span class="nft-tag-text">Art Work</span>
                                </div>
                                <div class="nft-tag nft-tag-success">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-device-gamepad-2 text-base"></i></span>
                                    <span class="nft-tag-text">Games</span>
                                </div>
                                <div class="nft-tag nft-tag-danger">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-tie text-base"></i></span>
                                    <span class="nft-tag-text">Fashion</span>
                                </div>
                                <div class="nft-tag nft-tag-purple">
                                    <a href="javascript:void(0);" class="stretched-link"></a>
                                    <span class="nft-tag-icon"><i class="ti ti-music text-base"></i></span>
                                    <span class="nft-tag-text">Music</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded-sm">
                                                <img src="{{asset('build/assets/images/nft-images/3.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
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
                                                <button class="ti-btn ti-btn-primary btn-wave">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded-sm">
                                                <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Ethereal Echoes</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                            <span class="font-medium text-fixed-white block leading-none">PixelPioner</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs">
                                                                    <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                </span>
                                                                <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.24</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid">
                                                <button class="ti-btn ti-btn-primary btn-wave">
                                                    Place BId
                                                </button>
                                            </div>   
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded-sm">
                                                <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Rhythm Realms</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                            <span class="font-medium text-fixed-white block leading-none">CraftedPixel</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs">
                                                                    <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                </span>
                                                                <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">3.56</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid">
                                                <button class="ti-btn ti-btn-primary btn-wave">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="relative mb-3 overflow-hidden rounded-sm">
                                                <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded-sm" alt="...">
                                                <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                <div class="nft-content">
                                                    <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Melodic Muses</a>
                                                    <div class="flex mb-0 items-center flex-wrap gap-2 justify-between">
                                                        <div> 
                                                            <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                            <span class="font-medium text-fixed-white block leading-none">CraftPixel</span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                            <div class="flex items-center">
                                                                <span class="avatar avatar-xs">
                                                                    <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                </span>
                                                                <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.6</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid">
                                                <button class="ti-btn ti-btn-primary btn-wave">
                                                    Place BId
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-9 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                NFT Statistics
                                            </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn ti-btn-sm ti-btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fe fe-more-vertical"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Today</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">This Week</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Last Month</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Last Year</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <div class="flex flex-wrap p-3 border-bottom border-block-end-dashed items-center">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded p-2 bg-light">
                                                        <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                    </span>
                                                </div>
                                                <div class="sm:flex flex-wrap justify-evenly flex-auto">
                                                    <div class="m-1">
                                                        <span>Symbol</span>
                                                        <p class="font-medium mb-0">ETH</p>
                                                    </div>
                                                    <div class="m-1">
                                                        <span>Price Benchmark</span>
                                                        <p class="font-medium mb-0">-0.39%</p>
                                                    </div>
                                                    <div class="m-1">
                                                        <span>Price (USD)</span>
                                                        <p class="text-success fe-semibold mb-0">$1,212.67</p>
                                                    </div>
                                                    <div class="m-1">
                                                        <span>Change (24H)</span>
                                                        <p class="text-danger font-medium mb-0">-0.14%</p>
                                                    </div>
                                                    <div class="m-1">
                                                        <span>Market Cap</span>
                                                        <p class="font-medium mb-0">$148.20B</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="nft-statistics" class="p-4"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-3 md:col-span-12 sm:col-span-12 col-span-12">
                                    <div class="mb-4 flex items-center justify-between">
                                        <h6 class="mb-0">Featured Collections :</h6>
                                        <div>
                                            <button class="ti-btn ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">View All</button>
                                        </div>
                                    </div>
                                    <div class="swiper pagination-dynamic text-start" id="nft-collections-slide">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="box">
                                                    <div class="box-header">
                                                        <div class="flex items-center justify-between flex-auto flex-wrap">
                                                            <div>
                                                                <div class="text-textmuted text-xs flex items-center">Collection Rank :
                                                                    <span class="text-success text-[15px] mb-0 ms-1">#1</span>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-rounded bg-light p-1 avatar-xs">
                                                                        <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span>1.0979ETH</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-header">
                                                        <div class="flex items-center flex-auto">
                                                            <div class="flex items-center flex-auto">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md avatar-rounded">
                                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt=""> 
                                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-primary avatar-badge"><i class="ri-check-line align-mmiddle "></i></a>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="mb-0"><a href="javascript:void(0);">Simon Cowell</a></p>
                                                                    <p class="text-textmuted text-xs mb-0">@simon</p>
                                                                </div>
                                                            </div>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-body">
                                                        <div class="grid grid-cols-12 gap-2">
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/06.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/07.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/08.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/09.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box">
                                                    <div class="box-header">
                                                        <div class="flex items-center justify-between flex-auto flex-wrap">
                                                            <div>
                                                                <div class="text-textmuted text-xs flex items-center">Collection Rank :
                                                                    <span class="font-medium text-success text-[15px] mb-0 ms-1">#2</span>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-rounded bg-light p-1 avatar-xs">
                                                                        <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium">1.0466ETH</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-header">
                                                        <div class="flex items-center flex-auto">
                                                            <div class="flex items-center flex-auto">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md avatar-rounded">
                                                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt=""> 
                                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-primary avatar-badge"><i class="ri-check-line align-mmiddle"></i></a>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="mb-0 font-medium"><a href="javascript:void(0);">Melissa Smith</a></p>
                                                                    <p class="text-textmuted text-xs mb-0">@melissa</p>
                                                                </div>
                                                            </div>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-body">
                                                        <div class="grid grid-cols-12 gap-2">
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/11.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/12.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/13.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/14.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="box">
                                                    <div class="box-header">
                                                        <div class="flex items-center justify-between flex-auto flex-wrap">
                                                            <div>
                                                                <div class="text-textmuted text-xs flex items-center">Collection Rank :
                                                                    <span class="font-medium text-success text-[15px] mb-0 ms-1">#3</span>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-rounded bg-light p-1 avatar-xs">
                                                                        <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium">1.0355ETH</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-header">
                                                        <div class="flex items-center flex-auto">
                                                            <div class="flex items-center flex-auto">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md avatar-rounded">
                                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt=""> 
                                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-primary avatar-badge"><i class="ri-check-line align-mmiddle"></i></a>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="mb-0 font-medium"><a href="javascript:void(0);">Json Talor</a></p>
                                                                    <p class="text-textmuted text-xs mb-0">@taylor</p>
                                                                </div>
                                                            </div>
                                                            <div class="ti-dropdown hs-dropdown">
                                                                <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Another action</a></li>
                                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-body">
                                                        <div class="grid grid-cols-12 gap-2">
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/10.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/15.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/17.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                            <div class="col-span-6">
                                                                <img src="{{asset('build/assets/images/nft-images/16.jpg')}}" alt="" class="nft-featuredcollect-image">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                </div>    
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Trending Nft's
                                            </div>
                                            <div class="flex flex-wrap gap-2"> 
                                                <div> 
                                                    <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example"> 
                                                </div> 
                                                <div class="ti-dropdown hs-dropdown"> 
                                                    <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn ti-btn-primary ti-btn-sm btn-wave waves-effect waves-light !m-0" data-bs-toggle="dropdown" aria-expanded="false"> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i> 
                                                    </a> 
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu"> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">New</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Popular</a></li> 
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Relevant</a></li> 
                                                    </ul> 
                                                </div> 
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <div class="table-responsive">
                                                <table class="table ti-custom-table ti-custom-table-head ti-custom-table-hover text-nowrap">
                                                    <thead> 
                                                        <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                            <th scope="col">Collection</th>
                                                            <th scope="col">Rank</th>
                                                            <th scope="col">Volume</th>
                                                            <th scope="col">24h %</th>
                                                            <th scope="col">7d %</th>
                                                            <th scope="col">Floor Price</th>
                                                            <th scope="col">Items</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-md avatar-rounded">
                                                                            <img src="{{asset('build/assets/images/nft-images/09.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-semibold"><a href="javascript:void(0);" class="mb-0 font-semibold" title="nft_name">Starter Sense NFT</a></p>
                                                                        <a href="javascript:void(0);" class="text-xs text-textmuted font-normal" title="creator_name">@irukasensei229</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="font-medium text-primary">#1</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">2.56ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>15.2%</span>
                                                            </td>
                                                            <td><span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>3.1%</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">2.31ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>12.4K</td>
                                                        </tr>
                                                        <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-md avatar-rounded">
                                                                            <img src="{{asset('build/assets/images/nft-images/10.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-semibold"><a href="javascript:void(0);" class="mb-0 font-semibold" title="nft_name">Lorem Kekkei</a></p>
                                                                        <a href="javascript:void(0);" class="text-xs text-textmuted font-normal" title="creator_name">@clansound209</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="font-medium text-primary">#2</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">1.25ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>3.7%</span>
                                                            </td>
                                                            <td><span class="text-danger  inline-flex"><i class="ti ti-trending-down me-1 align-middle inline-block"></i>0.5%</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">0.25ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>10.1K</td>
                                                        </tr>
                                                        <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-md avatar-rounded">
                                                                            <img src="{{asset('build/assets/images/nft-images/11.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-semibold"><a href="javascript:void(0);" class="mb-0 font-semibold" title="nft_name">NFT Uchiha</a></p>
                                                                        <a href="javascript:void(0);" class="text-xs text-textmuted font-normal" title="creator_name">@sasukeuhi990</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="font-medium text-primary">#3</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">2,092ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="text-danger inline-flex"><i class="ti ti-trending-down me-1 align-middle inline-block"></i>23.1%</span></td>
                                                            <td>
                                                                <span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>9.12%</span>
                                                            </td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name"> 2,000ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>52.7K</td>
                                                        </tr>
                                                        <tr class="border-b !border-defaultborder dark:!border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-md avatar-rounded">
                                                                            <img src="{{asset('build/assets/images/nft-images/12.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-semibold"><a href="javascript:void(0);" class="mb-0 font-semibold" title="nft_name">
                                                                            Lorem Ipsum Uch</a></p>
                                                                        <a href="javascript:void(0);" class="text-xs text-textmuted font-normal" title="creator_name">@kakashi092</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="font-medium text-primary">#4</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name"> 36.25ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="text-danger inline-flex"><i class="ti ti-trending-down me-1 align-middle inline-block"></i>5.2%</span></td>
                                                            <td>
                                                                <span class="text-danger inline-flex"><i class="ti ti-trending-down me-1 align-middle inline-block"></i>4.1%</span>
                                                            </td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">30.12ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>31.4K</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-md avatar-rounded">
                                                                            <img src="{{asset('build/assets/images/nft-images/13.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-semibold"><a href="javascript:void(0);" class="mb-0 font-semibold" title="nft_name">
                                                                            Ivan Shomer Har</a></p>
                                                                        <a href="javascript:void(0);" class="text-xs text-textmuted font-normal" title="creator_name">@narutouze025</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="font-medium text-primary">#5</span></td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">12.52ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>7.0%</span></td>
                                                            <td>
                                                                <span class="text-success inline-flex"><i class="ti ti-trending-up me-1 align-middle inline-block"></i>12.5%</span>
                                                            </td>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-2 leading-none">
                                                                        <span class="avatar avatar-xs avatar-rounded-sm">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/regular/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <p class="mb-0 font-medium"><a href="javascript:void(0);" title="nft_name">12.50ETH</a></p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>121.5K</td>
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
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                History
                                            </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn-light ti-btn ti-btn-sm text-textmuted !m-0" data-bs-toggle="dropdown" aria-expanded="false">
                                                    View All<i class="ri-arrow-down-s-line align-middle"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                    <li class="border-bottom"><a class="ti-dropdown-item" href="javascript:void(0);">Today</a></li>
                                                    <li class="border-bottom"><a class="ti-dropdown-item" href="javascript:void(0);">This Week</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Last Week</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush mb-0 !border-0">
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/02.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Kakasha Si</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sensei011</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.234<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/03.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Oorichimaru lo</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@ooro001</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.334<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/04.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">SakuraYM</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sakura903</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.2534<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/05.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Sasuke Uchiha</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sasuke777</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.3504<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/06.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Naruto Uzumaki</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@naruto111</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.2504<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/07.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Uchiha Uzumaki</p>
                                                                    <span class="text-textmuted text-xs">@uzumaki111</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.2504<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/nft-images/08.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Nagiro Ohinavo</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@nagiro096</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 font-semibold flex items-center text-base">0.3564<span class="text-textmuted text-xs mt-1 ms-1">ETH</span></p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Top Creators NFTs
                                            </div>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle ti-btn-light ti-btn ti-btn-sm text-textmuted !m-0" data-bs-toggle="dropdown" aria-expanded="false">
                                                    View All<i class="ri-arrow-down-s-line align-middle"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                    <li class="border-bottom"><a class="ti-dropdown-item" href="javascript:void(0);">Today</a></li>
                                                    <li class="border-bottom"><a class="ti-dropdown-item" href="javascript:void(0);">This Week</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Last Week</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush mb-0 !border-0">
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Kakasha Si</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sensei011</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0">Follow</a>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Oorichimaru lo</p>
                                                                    <span class="text-textmuted text-xs">@ooro001</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0">Follow</a>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">SakuraYM</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sakura903</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0 ">Follow</a>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Sasuke Uchiha</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@sasuke777</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0 ">Follow</a>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Naruto Uzumaki</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">@naruto111</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0 ">Follow</a>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item flex">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="me-2 leading-none">
                                                                    <span class="avatar avatar-md">
                                                                        <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0 text-sm">Uchiha Uzumaki</p>
                                                                    <span class="text-textmuted  dark:text-textmuted/50 text-xs">@uzumaki111</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="ms-auto my-auto">
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-soft-primary ti-btn-sm !m-0 ">Follow</a>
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
                                                Personal Listings
                                            </div>
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm text-textmuted !m-0">
                                                View All
                                            </a>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="avatar avatar-md me-2 leading-none">
                                                                    <img src="{{asset('build/assets/images/nft-images/14.jpg')}}" alt="">
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0">Kakasha Si</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs inline-flex">@sensei011<span class="ms-2 text-success text-[11px]"><i class="ri-arrow-up-s-line align-middle me-1"></i>0.45%</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-[10px] text-textmuted ps-4">PRICE</span>
                                                                <p class="mb-0 font-semibold flex items-center"><span class="avatar avatar-xs p-1"><img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt=""></span>1.75ETH</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="avatar avatar-md me-2 leading-none">
                                                                    <img src="{{asset('build/assets/images/nft-images/15.jpg')}}" alt="">
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0">Naruto Uzumaki</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs inline-flex">@naruto111<span class="ms-2 text-success text-[11px]"><i class="ri-arrow-up-s-line align-middle me-1"></i>0.24%</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-[10px] text-textmuted ps-4">PRICE</span>
                                                                <p class="mb-0 font-semibold flex items-center"><span class="avatar avatar-xs p-1"><img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt=""></span>1.15ETH</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="avatar avatar-md me-2 leading-none">
                                                                    <img src="{{asset('build/assets/images/nft-images/16.jpg')}}" alt="">
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0">Kazimo Aruke</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs inline-flex">@kazimo900<span class="ms-2 text-danger text-[11px]"><i class="ri-arrow-down-s-line align-middle me-1"></i>0.07%</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-[10px] text-textmuted ps-4">PRICE</span>
                                                                <p class="mb-0 font-semibold flex items-center"><span class="avatar avatar-xs p-1"><img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt=""></span>1.58ETH</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="avatar avatar-md me-2 leading-none">
                                                                    <img src="{{asset('build/assets/images/nft-images/19.jpg')}}" alt="">
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0">Lorem Ipsum Uch</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs inline-flex">@kakashi092<span class="ms-2 text-danger text-[11px]"><i class="ri-arrow-down-s-line align-middle me-1"></i>1.21%</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-[10px] text-textmuted ps-4">PRICE</span>
                                                                <p class="mb-0 font-semibold flex items-center"><span class="avatar avatar-xs p-1"><img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt=""></span>1.95ETH</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex flex-wrap items-center justify-between">
                                                            <div class="flex items-center">
                                                                <div class="avatar avatar-md me-2 leading-none">
                                                                    <img src="{{asset('build/assets/images/nft-images/20.jpg')}}" alt="">
                                                                </div>
                                                                <div>
                                                                    <p class="font-semibold mb-0">Nagiro Ohinavo</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs inline-flex">@nagiro096<span class="ms-2 text-success text-[11px]"><i class="ri-arrow-up-s-line align-middle me-1"></i>0.99%</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-[10px] text-textmuted ps-4">PRICE</span>
                                                                <p class="mb-0 font-semibold flex items-center"><span class="avatar avatar-xs p-1"><img src="{{asset('build/assets/images/crypto-currencies/regular/Bitcoin.svg')}}" alt=""></span>1.12ETH</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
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
        
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- NFT Dashboard --> 
        @vite('resources/assets/js/nft-dashboard.js')

@endsection
