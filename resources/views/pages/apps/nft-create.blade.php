
@extends('layouts.master')

@section('styles')

<link rel="stylesheet" href="{{asset('build/assets/libs/filepond/filepond.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.css')}}">

@endsection

@section('content')
        
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Create NFT</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">NFT</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create NFT</li>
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
                        <div class="xxl:col-span-12 xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Create NFT</div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3 justify-between">
                                        <div class="xxl:col-span-3 xl:col-span-12 col-span-12">
                                            <div class="create-nft-item">
                                                <label class="ti-form-label">Upload NFT</label>
                                                <input type="file" class="single-fileupload" name="filepond" accept="image/png, image/jpeg, image/gif">
                                            </div>
                                        </div>
                                        <div class="xxl:col-span-9 xl:col-span-12 col-span-12">
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="input-placeholder" class="ti-form-label">NFT Title</label>
                                                    <input type="text" class="ti-form-control" id="input-placeholder" placeholder="eg:Neo-Nebulae">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="nft-description" class="ti-form-label">NFT Description</label>
                                                    <textarea class="form-control" id="nft-description" rows="3" placeholder="Enter Description"></textarea>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label class="ti-form-label block">Method</label>
                                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                        <div class="md:col-span-4 col-span-12">
                                                            <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10 card-style-6">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="grow">
                                                                            <i class="ti ti-tag me-1 align-middle text-[15px] inline-block"></i>Fixed Price
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address1" name="default-address" checked>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="md:col-span-4 col-span-12">
                                                            <div class="box border border-defaultborder dark:border-defaultborder/10 mb-0 card-style-6">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="grow me-2">
                                                                            <i class="ti ti-users text-[15px] me-1 align-middle inline-block"></i>Open For Bids
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address3" name="default-address">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="md:col-span-4 col-span-12">
                                                            <div class="box border border-defaultborder dark:border-defaultborder/10 mb-0 card-style-6">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="grow">
                                                                            <i class="ti ti-hourglass-low text-[15px] me-1 align-middle inline-block"></i>Timed Auction
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address2" name="default-address">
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
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-link" class="ti-form-label">External Link</label>
                                                    <input type="text" class="ti-form-control" id="nft-link" placeholder="External Link Here">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-creator-name" class="ti-form-label">Creator Name</label>
                                                    <input type="text" class="ti-form-control" id="nft-creator-name" placeholder="Enter Name">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-price" class="ti-form-label">NFT Price</label>
                                                    <input type="text" class="ti-form-control" id="nft-price" placeholder="Enter Price">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-size" class="ti-form-label">NFT Size</label>
                                                    <input type="text" class="ti-form-control" id="nft-size" placeholder="Enter Size">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-royality" class="ti-form-label">Royality</label>
                                                    <select class="form-control" data-trigger name="nft-royality" id="nft-royality">
                                                        <option value="">Choose Royalities</option>
                                                        <option value="Choice 1">Flat Royalty</option>
                                                        <option value="Choice 2">Graduated Royalty</option>
                                                        <option value="Choice 3">Tiered Royalty</option>
                                                        <option value="Choice 3">Time-Limited Royalty</option>
                                                        <option value="Choice 3">Customized Royalty</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="nft-property" class="ti-form-label">Property</label>
                                                    <input type="text" class="ti-form-control" id="nft-property" placeholder="Enter Property">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-5 col-span-12">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                            <div class="xl:col-span-3 col-span-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-sm" checked>
                                                    <label class="form-check-label" for="checkebox-sm">
                                                    Put On Sale
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-4 col-span-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-sm1">
                                                    <label class="form-check-label" for="checkebox-sm1">
                                                    Instant Sale Price
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-5 col-span-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-sm2">
                                                    <label class="form-check-label" for="checkebox-sm2">
                                                    UnLock One Purchaged
                                                    </label>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer text-end">
                                    <a href="javascript:void(0);" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">Create NFT</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Filepond JS -->
        <script src="{{asset('build/assets/libs/filepond/filepond.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js')}}"></script>
        <script src="{{asset('build/assets/libs/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js')}}"></script>

        <!-- Create NFT JS -->
        @vite('resources/assets/js/nft-create.js')

@endsection
