
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Marketplace</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">NFT</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Marketplace</li>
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
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-center justify-between flex-wrap gap-3">
                                        <nav class="-mb-0.5 flex space-x-6 rtl:space-x-reverse px-3 flex-wrap" role="tablist">
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary active" href="javascript:void(0);"  data-hs-tab="#nft-all">
                                                <i class="ri-global-line text-[15px] font-normal me-1"></i>All
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-art">
                                                <i class="ri-palette-line text-[15px] font-normal me-1"></i>Art
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-gaming">
                                                <i class="ri-discord-line text-[15px] font-normal me-1"></i>Gaming
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-domain">
                                                <i class="ri-firebase-line text-[15px] font-normal me-1"></i>Domain
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-music">
                                                <i class="ri-music-2-line text-[15px] font-normal me-1"></i>Music
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-realestate">
                                                <i class="ri-home-3-line text-[15px] font-normal me-1"></i>Real Estate
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-sports">
                                                <i class="ri-football-line text-[15px] font-normal me-1"></i>Sports
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-fashion">
                                                <i class="ri-t-shirt-line text-[15px] font-normal me-1"></i>Fashion
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-avatars">
                                                <i class="ri-award-line text-[15px] font-normal me-1"></i>Avatars
                                            </a>
                                            <a class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-2 px-1 inline-flex items-center gap-2 border-b-[2px] border-transparent text-sm whitespace-nowrap text-defaulttextcolor  dark:text-[#8c9097] dark:text-white/80 hover:text-primary" href="javascript:void(0);" data-hs-tab="#nft-memes">
                                                <i class="ri-emoji-sticker-line text-[15px] font-normal me-1"></i>Memes
                                            </a>
                                        </nav>
                                        <div class="flex gap-2">
                                            <button type="button" class="ti-btn ti-btn-sm ti-btn-secondary btn-wave">Filters</button>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a href="javascript:void(0);" class="ti-btn ti-btn-sm btn-wave ti-btn-primary waves-effect waves-light !my-0 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">New Collection</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">High - Low</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Low - High</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="">
                                <div id="nft-all" role="tabpanel" >
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/3.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">CryptoCanvas</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Melodic Muses</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">CraftPixelWorks</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.65</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Rhythm Realms</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">CraftedPixels</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.85</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Ethereal Echoes</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">PixelPioneer</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.86</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Sonic Journeys</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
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
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.64</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/6.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Oceanic Wonders</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">ArtfulPixels</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">3.66</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/7.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Nebula Dreams</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">CodeCrafted</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.45</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/8.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Prismatic Drift</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">TechArtistry</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">7.45</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/9.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Bit Bubbles</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">CraftedPixelPro</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.54</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/10.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Celestial Beasts</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">PixelCraftElite</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">3.53</span>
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
                                        <div>
                                            <nav aria-label="Page navigation">
                                                <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                                    <ul class="ti-pagination mb-4">
                                                        <li class="page-item disabled">
                                                            <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                                        </li>
                                                        <li class="page-item"><a class="page-link bg-white dark:bg-bodybg active px-3 py-[0.375rem]"
                                                                href="javascript:void(0);">1</a></li>
                                                        <li class="page-item " aria-current="page"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">2</a></li>
                                                        <li class="page-item " aria-current="page"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">3</a></li>
                                                        <li class="page-item">
                                                            <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                                <div id="nft-art" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/8.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Earthly Essence</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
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
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.54</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Code Canvas</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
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
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">0.56</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Abstract Wonders</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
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
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">9.56</span>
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
                                    </div>
                                </div>
                                <div id="nft-gaming" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/9.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Ancient Echoes</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">ClassyInnovator</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">3.75</span>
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
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Timeless Treasures</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">MasterCraftPro</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">0.78</span>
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
                                    </div>
                                </div>
                                <div id="nft-domain" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/6.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Cultural Icons</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">LegendaryCrafter</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">2.75</span>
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
                                    </div>
                                </div>
                                <div id="nft-music" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/9.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Legacy Legends</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">GameWizardry</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">9.65</span>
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
                                    </div>
                                </div>
                                <div id="nft-realestate" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/3.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Historic Visions</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">ArtCrafted</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.85</span>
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
                                    </div>
                                </div>
                                <div id="nft-sports" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/4.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Dragon’s Breath</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">ArtInnovator</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">4.22</span>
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
                                    </div>
                                </div>
                                <div id="nft-fashion" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/7.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Ancient Echoes</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">TechCrafter</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">1.78</span>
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
                                    </div>
                                </div>
                                <div id="nft-avatars" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/5.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Epic Personas</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">CyberCraftPro</span>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="text-xs text-fixed-white block mb-1">Top Bid</span>
                                                                    <div class="flex items-center">
                                                                        <span class="avatar avatar-xs">
                                                                            <img src="{{asset('build/assets/images/crypto-currencies/square-color/Ethereum.svg')}}" alt="">
                                                                        </span>
                                                                        <span class="ms-1 h6 mb-0 font-semibold text-fixed-white">5.78</span>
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
                                    </div>
                                </div>
                                <div id="nft-memes" class="hidden" role="tabpanel">
                                    <div class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                        <div class="col">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="relative mb-3 overflow-hidden rounded">
                                                        <img src="{{asset('build/assets/images/nft-images/2.jpg')}}" class="card-img rounded" alt="...">
                                                        <p class="mb-0 bg-secondary text-fixed-white nft-auction-time"> 04hrs : 24m : 38s </p>
                                                        <div class="nft-content">
                                                            <a href="javascript:void(0);" class="text-sm font-bold text-fixed-white">Sonic Journeys</a>
                                                            <div class="flex mb-0 items-center flex-wrap xxl:flex-nowrap gap-2 justify-between">
                                                                <div> 
                                                                    <span class="text-xs text-fixed-white block mb-1 op-8">Created By</span>
                                                                    <span class="font-medium text-fixed-white block leading-none">TechSavvyXpert</span>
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

@endsection

@section('scripts')
	


@endsection
