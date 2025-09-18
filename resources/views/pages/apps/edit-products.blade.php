
@extends('layouts.master')

@section('styles')

        <!-- Choices Css -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/choices.js/public/assets/styles/choices.min.css')}}">

        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.snow.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.bubble.css')}}">

        <!-- Filepond CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/filepond/filepond.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.css')}}">

        <!-- Date & Time Picker CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Edit Products</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit Products</li>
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
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-body addproduct-tabs">
                                    <nav class="flex-col flex" aria-label="Tabs" role="tablist">
                                        <button type="button" class="!m-1 hs-tab-active:bg-primary hs-tab-active:dark:!bg-primary hs-tab-active:border-b-transparent hs-tab-active:text-white dark:hs-tab-active:bg-transparent dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white -mb-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300 active" id="hs-tab-js-behavior-item-1" data-hs-tab="#hs-tab-js-behavior-1" aria-controls="hs-tab-js-behavior-1">
                                            Basic Information
                                        </button>
                                        <button type="button" class="!m-1 hs-tab-active:bg-primary hs-tab-active:dark:!bg-primary hs-tab-active:border-b-transparent hs-tab-active:text-white dark:hs-tab-active:bg-transparent dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white -mb-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" id="hs-tab-js-behavior-item-2" data-hs-tab="#hs-tab-js-behavior-2" aria-controls="hs-tab-js-behavior-2">
                                            Pricing
                                        </button>
                                        <button type="button" class="!m-1 hs-tab-active:bg-primary hs-tab-active:dark:!bg-primary hs-tab-active:border-b-transparent hs-tab-active:text-white dark:hs-tab-active:bg-transparent dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white -mb-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" id="hs-tab-js-behavior-item-3" data-hs-tab="#hs-tab-js-behavior-3" aria-controls="hs-tab-js-behavior-3">
                                            Specification
                                        </button>
                                        <button type="button" class="!m-1 hs-tab-active:bg-primary hs-tab-active:dark:!bg-primary hs-tab-active:border-b-transparent hs-tab-active:text-white dark:hs-tab-active:bg-transparent dark:hs-tab-active:border-b-white/10 dark:hs-tab-active:text-white -mb-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary dark:bg-black/20 dark:border-white/10 dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" id="hs-tab-js-behavior-item-4" data-hs-tab="#hs-tab-js-behavior-4" aria-controls="hs-tab-js-behavior-4">
                                            Other Information
                                        </button>
                                    </nav>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Product Images</div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="product-tags" class="ti-form-label">Product Tags</label>
                                            <select class="ti-form-control" name="product-tags" id="product-tags" multiple>
                                                <option value="Relaxed">Relaxed</option>
                                                <option value="Solid" selected>Solid</option>
                                                <option value="Washed">Washed</option>
                                                <option value="Plain" selected>Plain</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="product-dropzone">
                                                <p class="font-medium mb-3 text-sm">Select Images :</p>
                                                <div class="mb-3">
                                                    <span class="avatar avatar-xl border me-2 bg-light  border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/ecommerce/png/1.png')}}" alt="" class="w-full h-100">
                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-danger avatar-badge  border-defaultborder dark:!border-defaultborder/10"><i class="fe fe-x"></i></a>
                                                    </span>
                                                    <span class="avatar avatar-xl border me-2 bg-light  border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/ecommerce/png/14.png')}}" alt="" class="w-full h-100">
                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-danger avatar-badge  border-defaultborder dark:!border-defaultborder/10"><i class="fe fe-x"></i></a>
                                                    </span>
                                                    <span class="avatar avatar-xl border me-2 bg-light  border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/ecommerce/png/31.png')}}" alt="" class="w-full h-100">
                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-danger avatar-badge  border-defaultborder dark:!border-defaultborder/10"><i class="fe fe-x"></i></a>
                                                    </span>
                                                    <span class="avatar avatar-xl border me-2 bg-light  border-defaultborder dark:border-defaultborder/10">
                                                        <img src="{{asset('build/assets/images/ecommerce/png/36.png')}}" alt="" class="w-full h-100">
                                                        <a href="javascript:void(0);" class="badge rounded-pill bg-danger avatar-badge  border-defaultborder dark:!border-defaultborder/10"><i class="fe fe-x"></i></a>
                                                    </span>
                                                </div>
                                                <input type="file" class="product-Images" name="filepond" multiple data-allow-reorder="true" data-max-file-size="3MB" data-max-files="6">
                                            </div>
                                    </div>
                                    </div>
                            </div>
                            </div>
                        </div>
                        <div class="xl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="p-4 border-b !border-dashed border-defaultborder dark:border-defaultborder/10 tab-content">
                                    <div class="">
                                        <div id="hs-tab-js-behavior-1" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-1">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">General Information :</div>
                                                <button class="ti-btn ti-btn-secondary">Add Product<i class="bi bi-plus-lg ms-2"></i></button>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="product-name-add" class="ti-form-label">Product Name</label>
                                                    <input type="text" class="ti-form-control" id="product-name-add" placeholder="Red Sweat Shirt">
                                                    <label for="product-name-add" class="ti-form-label mt-1 text-xs opacity-50 text-textmuted dark:text-textmuted/50 mb-0">*Product Name should not exceed 30 characters</label>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-size-add" class="ti-form-label">Size</label>
                                                    <select class="ti-form-control" data-trigger name="product-size-add" id="product-size-add">
                                                        <option value="">Select</option>
                                                        <option value="Extra Small" selected>Extra Small</option>
                                                        <option value="Small">Small</option>
                                                        <option value="Medium">Medium</option>
                                                        <option value="Large">Large</option>
                                                        <option value="Extra Large">Extra Large</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-brand-add" class="ti-form-label">Brand</label>
                                                    <select class="ti-form-control" data-trigger name="product-brand-add" id="product-brand-add">
                                                        <option value="">Select</option>
                                                        <option value="Armani" selected>Armani</option>
                                                        <option value="Lacoste">Lacoste</option>
                                                        <option value="Puma">Puma</option>
                                                        <option value="Spykar">Spykar</option>
                                                        <option value="Mufti">Mufti</option>
                                                        <option value="Home Town">Home Town</option>
                                                        <option value="Arrabi">Arrabi</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-category-add" class="ti-form-label">Category</label>
                                                    <select class="ti-form-control" data-trigger name="product-category-add" id="product-category-add">
                                                        <option value="">Category</option>
                                                        <option value="Clothing" selected>Clothing</option>
                                                        <option value="Footwear">Footwear</option>
                                                        <option value="Accesories">Accesories</option>
                                                        <option value="Grooming">Grooming</option>
                                                        <option value="Ethnic & Festive">Ethnic & Festive</option>
                                                        <option value="Jewellery">Jewellery</option>
                                                        <option value="Toys & Babycare">Toys & Babycare</option>
                                                        <option value="Festive Gifts">Festive Gifts</option>
                                                        <option value="Kitchen">Kitchen</option>
                                                        <option value="Dining">Dining</option>
                                                        <option value="Home Decors">Home Decors</option>
                                                        <option value="Stationery">Stationery</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-category-add1" class="ti-form-label">Sub Category</label>
                                                    <select class="ti-form-control" data-trigger name="product-category-add1" id="product-category-add1">
                                                        <option value="">Sub Category</option>
                                                        <option value="Clothing">Chudidar</option>
                                                        <option value="Footwear" selected>Shirt</option>
                                                        <option value="Accesories">T-shirt</option>
                                                        <option value="Grooming">Frock</option>
                                                        <option value="Ethnic & Festive">Night Pant</option>
                                                        <option value="Jewellery">Kurties</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-gender-add" class="ti-form-label">Gender</label>
                                                    <select class="ti-form-control" data-trigger name="product-gender-add" id="product-gender-add">
                                                        <option value="">Select</option>
                                                        <option value="All" selected>All</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12 color-selection">
                                                    <label for="product-color-add" class="ti-form-label" placeholder="">Colors</label>
                                                    <select class="ti-form-control" name="product-color-add" id="product-color-add" multiple>
                                                        <option value="">Red</option>
                                                        <option value="White">White</option>
                                                        <option value="Black">Black</option>
                                                        <option value="Red">Red</option>
                                                        <option value="Orange">Orange</option>
                                                        <option value="Yellow">Yellow</option>
                                                        <option value="Green">Green</option>
                                                        <option value="Blue">Blue</option>
                                                        <option value="Pink">Pink</option>
                                                        <option value="Purple">Purple</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="product-description-add1" class="ti-form-label">Product Description</label>
                                                    <textarea class="ti-form-control" id="product-description-add1" rows="2">Ultra Soft: The fabric is extremely soft and comfortable, keeping you at ease for hours</textarea>
                                                    <label for="product-description-add1" class="ti-form-label mt-1 text-xs opacity-50 text-textmuted dark:text-textmuted/50 mb-0">*Description should not exceed 500 letters</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="hs-tab-js-behavior-2" class="hidden" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-2">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Pricing Details:</div>
                                                <button class="ti-btn ti-btn-secondary">Add Product<i class="bi bi-plus-lg ms-2"></i></button>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-cost-add" class="ti-form-label">Enter Actual Price</label>
                                                    <input type="text" class="ti-form-control" id="product-cost-add" placeholder="$135.00">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-cost-add1" class="ti-form-label">Enter Dealer Price</label>
                                                    <input type="text" class="ti-form-control" id="product-cost-add1" placeholder="$159.00">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label class="ti-form-label">Discount Type</label>
                                                        <div class="grid grid-cols-12 sm:gap-x-6 gap-y-2">
                                                            <div class="xxl:col-span-4 col-span-12 ">
                                                                <div class="box mb-0 border card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                    <div class="box-body px-3 py-2">
                                                                        <div class="flex items-center justify-between mb-0">
                                                                            <div class="flex-grow-1">
                                                                            No Discount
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
                                                            <div class="xxl:col-span-4 col-span-12">
                                                                <div class="box border mb-0 card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                    <div class="box-body px-3 py-2">
                                                                        <div class="flex items-center justify-between mb-0">
                                                                            <div class="flex-grow-1">
                                                                                Percentage %
                                                                            </div>
                                                                            <div class="min-w-fit-content">
                                                                                <div class="flex gap-2">
                                                                                    <input class="form-check-input m-0" type="radio" id="address5" name="default-address">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="xxl:col-span-4 col-span-12">
                                                                <div class="box border mb-0 card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                    <div class="box-body px-3 py-2">
                                                                        <div class="flex items-center justify-between mb-0">
                                                                            <div class="flex-grow-1">
                                                                                Fixed Price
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
                                                        </div>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-discount" class="ti-form-label">Discount Percentage</label>
                                                    <input type="text" class="ti-form-control" id="product-discount" placeholder="0.5%">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="Stock-quantity" class="ti-form-label">Stock Quantity</label>
                                                    <input type="text" class="ti-form-control" id="Stock-quantity" placeholder="30 Items">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="shiping-cost" class="ti-form-label">Shipping Cost</label>
                                                    <input type="text" class="ti-form-control" id="shiping-cost" placeholder="$35.00">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="product-avaialability" class="ti-form-label">Availability Status</label>
                                                    <select class="ti-form-control" data-trigger name="product-size-add" id="product-avaialability">
                                                        <option value="">Select</option>
                                                        <option value="Extra Small" selected>In Stock</option>
                                                        <option value="Small">Out Of Stock</option>
                                                        <option value="Medium">Pre Order</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="hs-tab-js-behavior-3" class="hidden" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-3">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Product Specification :</div>
                                                <button class="ti-btn ti-btn-secondary">Add Product<i class="bi bi-plus-lg ms-2"></i></button>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-type" class="ti-form-label">Packaging Type</label>
                                                    <input type="text" class="ti-form-control" id="product-type" placeholder="Shirt">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-discount" class="ti-form-label">Item Weight</label>
                                                    <input type="text" class="ti-form-control" id="product-discount1" placeholder="250gm">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label class="ti-form-label">Product Features</label>
                                                    <div id="product-features">
                                                        <ul>
                                                            <li>Care Instructions: Machine Wash</li>
                                                            <li>Neckline: The pullover is framed with a Crew Neck</li>
                                                            <li>Fit Type: Regular Fit</li>
                                                            <li>Long Sleeves: The pullover is designed with Long Sleeves.</li>
                                                            <li>Soft Hand feel: The fabric is extremely soft and comfortable, keeping you at ease for hours.</li>
                                                            <li>Solid: The pullover is available in solid pattern.</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="publish-date" class="ti-form-label">Publish Date</label>
                                                    <input type="text" class="ti-form-control" id="publish-date" placeholder="Choose date">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="publish-time" class="ti-form-label">Publish Time</label>
                                                    <input type="text" class="ti-form-control" id="publish-time" placeholder="Choose time">
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="product-status-add" class="ti-form-label">Published Status</label>
                                                    <select class="ti-form-control" data-trigger name="product-status-add" id="product-status-add">
                                                        <option value="">Select</option>
                                                        <option value="Published" selected>Published</option>
                                                        <option value="Scheduled">Scheduled</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12 product-documents-container">
                                                    <p class="font-medium mb-2 text-sm">Warrenty Documents :</p>
                                                    <input type="file" class="product-documents" name="filepond" multiple data-allow-reorder="true" data-max-file-size="3MB" data-max-files="6">
                                                </div>
                                            </div>
                                        </div>
                                        <div id="hs-tab-js-behavior-4" class="hidden" role="tabpanel" aria-labelledby="hs-tab-js-behavior-item-3">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Product Shipping & Handling :</div>
                                                <button class="ti-btn ti-btn-secondary">Add Product<i class="bi bi-plus-lg ms-2"></i></button>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-type1" class="ti-form-label">Packaging Type</label>
                                                    <input type="text" class="ti-form-control" id="product-type1" placeholder="Primary Packaging">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="product-discount" class="ti-form-label">Packaging Details</label>
                                                    <input type="text" class="ti-form-control" id="Packaging-Details" placeholder="Comes in a resusable garment bag">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label class="ti-form-label">Handling Instructions</label>
                                                    <textarea class="ti-form-control" id="product-description-add" rows="2"></textarea>
                                                </div>
                                                <div class="xl:col-span-7 col-span-12 product-documents-container">
                                                    <p class="font-medium mb-2 text-sm">Shipping Methods :</p>
                                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-2">
                                                        <div class="xxl:col-span-4 col-span-12">
                                                            <div class="box mb-0 border card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="flex-grow-1">
                                                                            Standard Shipping
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address2" name="default-address1" checked>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xxl:col-span-4 col-span-12">
                                                            <div class="box border mb-0 card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="flex-grow-1">
                                                                            Expedited Shipping
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address4" name="default-address1">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xxl:col-span-4 col-span-12">
                                                            <div class="box border mb-0 card-style-6 border-defaultborder dark:border-defaultborder/10">
                                                                <div class="box-body px-3 py-2">
                                                                    <div class="flex items-center justify-between mb-0">
                                                                        <div class="flex-grow-1">
                                                                            Overnight Shipping
                                                                        </div>
                                                                        <div class="min-w-fit-content">
                                                                            <div class="flex gap-2">
                                                                                <input class="form-check-input m-0" type="radio" id="address6" name="default-address1">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-5 col-span-12 product-documents-container">
                                                    <label class="ti-form-label">Shipping Restrictions</label>
                                                    <input type="text" class="ti-form-control" id="product-shipping" placeholder="This product cannot be shipped to P.O. boxes or APO/FPO addresses">
                                                </div>
                                            </div>
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1 mt-4">
                                                <div class="font-semibold block text-[15px]">Compliance and Legal :</div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="Return-Policy" class="ti-form-label">Return Policy</label>
                                                    <input type="text" class="ti-form-control" id="Return-Policy" placeholder="30-day Return Policy">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label class="ti-form-label">Safety Information</label>
                                                    <textarea class="ti-form-control" id="product-description-add5" rows="2"></textarea>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label class="ti-form-label">Certifications</label>
                                                    <div>
                                                        <label for="small-file-input" class="sr-only">Choose file</label>
                                                        <input type="file" name="small-file-input" id="small-file-input" class="block w-full border border-gray-200 focus:shadow-sm dark:focus:shadow-white/10 rounded-sm text-sm focus:z-10 focus:outline-0 focus:border-gray-200 dark:focus:border-white/10 dark:border-white/10 dark:text-white/50
                                                        file:border-0
                                                        file:bg-light file:me-4
                                                        file:py-2 file:px-4
                                                        dark:file:bg-black/20 dark:file:text-white/50">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer border-t-0 text-end">
                                    <button class="ti-btn ti-btn-primary">Save Product<i class="bi bi-download ms-2"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Date & Time Picker JS -->
        <script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>

        <!-- Quill Editor JS -->
        <script src="{{asset('build/assets/libs/quill/quill.js')}}"></script>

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

        <!-- Internal Add Products JS -->
        @vite('resources/assets/js/edit-products.js') 

@endsection
