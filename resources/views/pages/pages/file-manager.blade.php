
@extends('layouts.master')

@section('styles')

    <!-- Dropzone Css -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/dropzone/dropzone.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">File Manager</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">File Manager</li>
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

                    <!-- Start:: row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-3 xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-body p-0">
                                    <div class="flex gap-3 items-center border-b border-defaultborder dark:border-defaultborder/10 p-4 flex-wrap">
                                        <span class="avatar avatar-xl online p-1 bg-gray-200 dark:bg-light"><img
                                                src="{{asset('build/assets/images/faces/14.jpg')}}" alt="img"></span>
                                        <div class="main-profile-info">
                                            <h6 class="font-semibold mb-1">Lucas Hayes</h6>
                                            <p class="text-textmuted dark:text-textmuted/50 text-[11px] mb-1">Ui Designer</p>
                                            <p class="mb-0">lucashayes12@mail.com </p>
                                        </div>
                                    </div>
                                    <ul class="list-unstyled files-main-nav p-4" id="files-main-nav">
                                        <li class="active files-type">
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-folder-2-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        My Files
                                                    </span>
                                                    <span class="badge bg-primary">322</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="files-type">
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-star-s-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        favourites
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="files-type">
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-share-forward-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Shared Files
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="files-type">
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-delete-bin-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Recycle Bin
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="files-type">
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-history-fill text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Recent Files
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-settings-3-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Settings
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-questionnaire-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Help Center
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-folder-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Version
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <div class="flex items-center">
                                                    <div class="me-2">
                                                        <i class="ri-logout-box-line text-base"></i>
                                                    </div>
                                                    <span class="flex-auto text-nowrap">
                                                        Log out
                                                    </span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="text-xs text-textmuted dark:text-textmuted/50 ps-2 mb-2">Favourite Files</li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <div class="flex items-center justify-between flex-wrap">
                                                    <div class="flex items-center">
                                                        <span class="me-2 leading-none">
                                                            <i
                                                                class="ri-circle-line align-middle text-[10px] font-semibold text-primary"></i>
                                                        </span>
                                                        <span class="flex-auto text-nowrap">
                                                            Doc-Snippets.docx
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50">17.92 GB</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <div class="flex items-center justify-between flex-wrap">
                                                    <div class="flex items-center">
                                                        <span class="me-2 leading-none">
                                                            <i
                                                                class="ri-circle-line align-middle text-[10px] font-semibold text-secondary"></i>
                                                        </span>
                                                        <span class="flex-auto text-nowrap">
                                                            Img-favorite.img
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50">22.7 GB</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <div class="flex items-center justify-between flex-wrap">
                                                    <div class="flex items-center">
                                                        <span class="me-2 leading-none">
                                                            <i
                                                                class="ri-circle-line align-middle text-[10px] font-semibold text-info"></i>
                                                        </span>
                                                        <span class="flex-auto text-nowrap">
                                                            Vid-Populatshows.mkv
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-textmuted dark:text-textmuted/50">32.65 GB</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="text-xs text-textmuted dark:text-textmuted/50 ps-2">Storage Used</li>
                                        <li class="p-4 bg-light rounded-sm mt-2">
                                            <div class="flex items-start gap-3">
                                                <div>
                                                    <span
                                                        class="avatar avatar-md bg-success-transparent svg-success">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 256 256">
                                                            <rect width="256" height="256" fill="none" />
                                                            <ellipse cx="128" cy="80" rx="88" ry="48"
                                                                opacity="0.2" />
                                                            <ellipse cx="128" cy="80" rx="88" ry="48" fill="none"
                                                                stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="16" />
                                                            <path
                                                                d="M40,80v48c0,26.51,39.4,48,88,48s88-21.49,88-48V80"
                                                                fill="none" stroke="currentColor"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="16" />
                                                            <path
                                                                d="M40,128v48c0,26.51,39.4,48,88,48s88-21.49,88-48V128"
                                                                fill="none" stroke="currentColor"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="16" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <div class=" mb-2">
                                                        <p class="mb-0"><span class="font-bold text-sm">69.42GB</span>
                                                            Used</p>
                                                        <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">58% Used - 51.04Gb free</p>
                                                    </div>
                                                    <div class="progress progress-xs bg-gray-300 dark:bg-light">
                                                        <div class="progress-bar bg-success progress-bar-animated progress-bar-striped"
                                                            role="progressbar" style="width: 58%" aria-valuenow="58"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div class="filemanager-dropzone"> 
                                        <label class="ti-form-label">Drop File here
                                            :</label>
                                            <form data-single="true" method="post" action="https://httpbin.org/post" class="dropzone !bg-primary/10 border-dashed !border-inputborder"></form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body p-0">
                                    <div class="file-manager-folders">
                                        <div
                                            class="flex p-4 flex-wrap gap-2 items-center justify-between border-b border-defaultborder dark:border-defaultborder/10">
                                            <div class="flex-auto">
                                                <h6 class="font-medium mb-0">Folders</h6>
                                            </div>
                                            <div class="flex gap-2 flex-wrap sm:justify-end w-9/12">
                                                <input class="form-control w-3/6" type="text"
                                                    placeholder="Search Here" aria-label=".form-control-sm example">
                                                <button
                                                    class="ti-btn ti-btn-md ti-btn-primary flex items-center justify-center btn-wave waves-light"
                                                    data-bs-toggle="modal" data-hs-overlay="#create-folder">
                                                    <i class="ri-add-circle-line align-middle me-1"></i>Create Folder
                                                </button>
                                                <div class="hs-overlay hidden ti-modal" id="create-folder">
                                                    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
                                                        <div class="ti-modal-content">
                                                            <div class="ti-modal-header">
                                                                <h6 class="ti-modal-title" id="staticBackdropLabel">Create
                                                                    Folder
                                                                </h6>
                                                                <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#create-folder">
                                                                    <span class="sr-only">Close</span>
                                                                    <i class="ri-close-line"></i>
                                                                </button>
                                                            </div>
                                                            <div class="ti-modal-body">
                                                                <label for="create-folder1" class="ti-form-label">Folder
                                                                    Name</label>
                                                                <input type="text" class="form-control" id="create-folder1"
                                                                    placeholder="Folder Name">
                                                            </div>
                                                            <div class="ti-modal-footer">
                                                                <button type="button"
                                                                class="hs-dropdown-toggle ti-btn  ti-btn-sm btn-wave  ti-btn-light align-middle"
                                                                data-hs-overlay="#create-folder">
                                                                Close
                                                            </button>
                                                                <button type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-success">Create</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button
                                                    class="ti-btn ti-btn-sm ti-btn-secondary btn-w-md flex items-center justify-center btn-wave waves-light"
                                                    data-bs-toggle="modal" data-hs-overlay="#create-file">
                                                    <i class="ri-add-circle-line align-middle me-1"></i>Create File
                                                </button>
                                                <div class="hs-overlay hidden ti-modal" id="create-file">
                                                    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
                                                        <div class="ti-modal-content">
                                                            <div class="ti-modal-header">
                                                                <h6 class="ti-modal-title" id="staticBackdropLabel1">Create
                                                                    File
                                                                </h6>
                                                                <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#create-file">
                                                                    <span class="sr-only">Close</span>
                                                                    <i class="ri-close-line"></i>
                                                                </button>
                                                            </div>
                                                            <div class="ti-modal-body">
                                                                <label for="create-file1" class="ti-form-label">File
                                                                    Name</label>
                                                                <input type="text" class="form-control" id="create-file1"
                                                                    placeholder="File Name">
                                                            </div>
                                                            <div class="ti-modal-footer">
                                                                <button type="button"
                                                                class="hs-dropdown-toggle ti-btn  ti-btn-sm btn-wave  ti-btn-light align-middle"
                                                                data-hs-overlay="#create-file">
                                                                Close
                                                            </button>
                                                                <button type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-success">Create</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-4 file-folders-container">
                                            <div class="flex mb-4 items-center justify-between">
                                                <p class="mb-0 font-medium text-sm">Most Recent</p>
                                                <a href="javascript:void(0);" class="text-xs text-textmuted dark:text-textmuted/50 font-medium"> View All<i
                                                        class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border border-defaultborder dark:border-defaultborder/10  shadow-none">
                                                        <div class="box-body p-1">
                                                            <span class="filestar"><i
                                                                    class="ri-star-line text-sm text-textmuted dark:text-textmuted/50"></i></span>
                                                            <div class="text-center">
                                                                <div class="p-4 bg-light mb-2">
                                                                    <div
                                                                        class="avatar avatar-lg bg-primary-transparent border border-primary/10 svg-primary mb-2">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM156,88a12,12,0,1,1-12,12A12,12,0,0,1,156,88Zm60,112H40V160.69l46.34-46.35a8,8,0,0,1,11.32,0h0L165,181.66a8,8,0,0,0,11.32-11.32l-17.66-17.65L173,138.34a8,8,0,0,1,11.31,0L216,170.07V200Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="block font-medium">uipodcost.jpg</a>
                                                                    <span class="text-xs text-textmuted dark:text-textmuted/50">16 Sep 2022</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border border-defaultborder dark:border-defaultborder/10  shadow-none">
                                                        <div class="box-body p-1">
                                                            <span class="filestar"><i
                                                                    class="ri-star-line text-sm text-warning"></i></span>
                                                            <div class="text-center">
                                                                <div class="p-4 bg-light mb-2">
                                                                    <div
                                                                        class="avatar avatar-lg bg-secondary-transparent border svg-secondary border-secondary/10 mb-2">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M245,110.64A16,16,0,0,0,232,104H216V88a16,16,0,0,0-16-16H130.67L102.94,51.2a16.14,16.14,0,0,0-9.6-3.2H40A16,16,0,0,0,24,64V208h0a8,8,0,0,0,8,8H211.1a8,8,0,0,0,7.59-5.47l28.49-85.47A16.05,16.05,0,0,0,245,110.64ZM93.34,64,123.2,86.4A8,8,0,0,0,128,88h72v16H69.77a16,16,0,0,0-15.18,10.94L40,158.7V64Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="block font-medium">mainfile.doc</a>
                                                                    <span class="text-xs text-textmuted dark:text-textmuted/50">19 Aug 2023</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border border-defaultborder dark:border-defaultborder/10  shadow-none">
                                                        <span class="filestar"><i
                                                                class="ri-star-line text-sm text-textmuted dark:text-textmuted/50"></i></span>
                                                        <div class="box-body p-1">
                                                            <div class="text-center">
                                                                <div class="p-4 bg-light mb-2">
                                                                    <div
                                                                        class="avatar avatar-lg bg-success-transparent border svg-success border-success/10 mb-2">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M44,120H212a4,4,0,0,0,4-4V88a8,8,0,0,0-2.34-5.66l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40v76A4,4,0,0,0,44,120ZM152,44l44,44H152Zm72,108.53a8.18,8.18,0,0,1-8.25,7.47H192v16h15.73a8.17,8.17,0,0,1,8.25,7.47,8,8,0,0,1-8,8.53H192v15.73a8.17,8.17,0,0,1-7.47,8.25,8,8,0,0,1-8.53-8V152a8,8,0,0,1,8-8h32A8,8,0,0,1,224,152.53ZM64,144H48a8,8,0,0,0-8,8v55.73A8.17,8.17,0,0,0,47.47,216,8,8,0,0,0,56,208v-8h7.4c15.24,0,28.14-11.92,28.59-27.15A28,28,0,0,0,64,144Zm-.35,40H56V160h8a12,12,0,0,1,12,13.16A12.25,12.25,0,0,1,63.65,184ZM128,144H112a8,8,0,0,0-8,8v56a8,8,0,0,0,8,8h15.32c19.66,0,36.21-15.48,36.67-35.13A36,36,0,0,0,128,144Zm-.49,56H120V160h8a20,20,0,0,1,20,20.77C147.58,191.59,138.34,200,127.51,200Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="block font-medium">sourcemedia.pdf</a>
                                                                    <span class="text-xs text-textmuted dark:text-textmuted/50">15 Oct 2024</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border border-defaultborder dark:border-defaultborder/10  shadow-none">
                                                        <span class="filestar"><i
                                                                class="ri-star-line text-sm text-textmuted dark:text-textmuted/50"></i></span>
                                                        <div class="box-body p-1">
                                                            <div class="text-center">
                                                                <div class="p-4 bg-light mb-2">
                                                                    <div
                                                                        class="avatar avatar-lg bg-info-transparent border svg-info border-info/10 mb-2">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M232,208a8,8,0,0,1-8,8H32a8,8,0,0,1,0-16H224A8,8,0,0,1,232,208Zm0-152V168a16,16,0,0,1-16,16H40a16,16,0,0,1-16-16V56A16,16,0,0,1,40,40H216A16,16,0,0,1,232,56Zm-68,56a8,8,0,0,0-3.41-6.55l-40-28A8,8,0,0,0,108,84v56a8,8,0,0,0,12.59,6.55l40-28A8,8,0,0,0,164,112Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="block font-medium">moviesfile.mp3</a>
                                                                    <span class="text-xs text-textmuted dark:text-textmuted/50">12 Jan 2021</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex mb-3 items-center justify-between">
                                                <p class="mb-0 font-medium text-sm">Folders</p>
                                                <a href="javascript:void(0);" class="text-xs text-textmuted dark:text-textmuted/50 font-medium"> View All<i
                                                        class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border shadow-none border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                <div
                                                                    class="svg-warning text-warning me-3 bg-light avatar avatar-lg border border-defaultborder dark:border-defaultborder/10">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <path
                                                                            d="M69.77,112H208V88a8,8,0,0,0-8-8H130.67a8,8,0,0,1-4.8-1.6L98.13,57.6a8,8,0,0,0-4.8-1.6H40a8,8,0,0,0-8,8V208l30.18-90.53A8,8,0,0,1,69.77,112Z"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M32,208V64a8,8,0,0,1,8-8H93.33a8,8,0,0,1,4.8,1.6l27.74,20.8a8,8,0,0,0,4.8,1.6H200a8,8,0,0,1,8,8v24"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <path
                                                                            d="M32,208l30.18-90.53A8,8,0,0,1,69.77,112H232a8,8,0,0,1,7.59,10.53L211.09,208Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-sm font-medium mb-1 leading-none">
                                                                        <a href="javascript:void(0);">Images</a>
                                                                    </p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">
                                                                        246 Files
                                                                    </span>
                                                                </div>
                                                                <div class="float-end ms-auto">
                                                                    <div class="ti-dropdown hs-dropdown !p-0">
                                                                        <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i
                                                                                class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                        </a>
                                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Delete</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Rename</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Hide
                                                                                    Folder</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="progress progress-xs mt-3">
                                                                    <div class="progress-bar bg-primary progress-bar-animated progress-bar-striped"
                                                                        role="progressbar" style="width: 65%"
                                                                        aria-valuenow="65" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border shadow-none border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                <div
                                                                    class="svg-warning text-warning me-3 bg-light avatar avatar-lg border border-defaultborder dark:border-defaultborder/10">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <path
                                                                            d="M69.77,112H208V88a8,8,0,0,0-8-8H130.67a8,8,0,0,1-4.8-1.6L98.13,57.6a8,8,0,0,0-4.8-1.6H40a8,8,0,0,0-8,8V208l30.18-90.53A8,8,0,0,1,69.77,112Z"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M32,208V64a8,8,0,0,1,8-8H93.33a8,8,0,0,1,4.8,1.6l27.74,20.8a8,8,0,0,0,4.8,1.6H200a8,8,0,0,1,8,8v24"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <path
                                                                            d="M32,208l30.18-90.53A8,8,0,0,1,69.77,112H232a8,8,0,0,1,7.59,10.53L211.09,208Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-sm font-medium mb-1 leading-none">
                                                                        <a href="javascript:void(0);">Docs</a>
                                                                    </p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">
                                                                        17 Files
                                                                    </span>
                                                                </div>
                                                                <div class="float-end ms-auto">
                                                                    <div class="ti-dropdown hs-dropdown !p-0">
                                                                        <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                        </a>
                                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Rename</a></li>
                                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Hide Folder</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="progress progress-xs mt-3">
                                                                    <div class="progress-bar bg-secondary progress-bar-animated progress-bar-striped"
                                                                        role="progressbar" style="width: 58%"
                                                                        aria-valuenow="58" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border shadow-none border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                <div
                                                                    class="svg-warning text-warning me-3 bg-light avatar avatar-lg border border-defaultborder dark:border-defaultborder/10">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <path
                                                                            d="M69.77,112H208V88a8,8,0,0,0-8-8H130.67a8,8,0,0,1-4.8-1.6L98.13,57.6a8,8,0,0,0-4.8-1.6H40a8,8,0,0,0-8,8V208l30.18-90.53A8,8,0,0,1,69.77,112Z"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M32,208V64a8,8,0,0,1,8-8H93.33a8,8,0,0,1,4.8,1.6l27.74,20.8a8,8,0,0,0,4.8,1.6H200a8,8,0,0,1,8,8v24"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <path
                                                                            d="M32,208l30.18-90.53A8,8,0,0,1,69.77,112H232a8,8,0,0,1,7.59,10.53L211.09,208Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-sm font-medium mb-1 leading-none">
                                                                        <a href="javascript:void(0);">Videos</a>
                                                                    </p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">
                                                                        473 Files
                                                                    </span>
                                                                </div>
                                                                <div class="float-end ms-auto">
                                                                    <div class="ti-dropdown hs-dropdown !p-0">
                                                                        <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i
                                                                                class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                        </a>
                                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Delete</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Rename</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Hide
                                                                                    Folder</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="progress progress-xs mt-3">
                                                                    <div class="progress-bar bg-info progress-bar-animated progress-bar-striped"
                                                                        role="progressbar" style="width: 90%"
                                                                        aria-valuenow="90" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-3 col-span-12">
                                                    <div class="box border shadow-none border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                <div
                                                                    class="svg-warning text-warning me-3 bg-light avatar avatar-lg border border-defaultborder dark:border-defaultborder/10">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <path
                                                                            d="M69.77,112H208V88a8,8,0,0,0-8-8H130.67a8,8,0,0,1-4.8-1.6L98.13,57.6a8,8,0,0,0-4.8-1.6H40a8,8,0,0,0-8,8V208l30.18-90.53A8,8,0,0,1,69.77,112Z"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M32,208V64a8,8,0,0,1,8-8H93.33a8,8,0,0,1,4.8,1.6l27.74,20.8a8,8,0,0,0,4.8,1.6H200a8,8,0,0,1,8,8v24"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <path
                                                                            d="M32,208l30.18-90.53A8,8,0,0,1,69.77,112H232a8,8,0,0,1,7.59,10.53L211.09,208Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-sm font-medium mb-1 leading-none">
                                                                        <a href="javascript:void(0);">Apps</a>
                                                                    </p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-xs">
                                                                        165 Files
                                                                    </span>
                                                                </div>
                                                                <div class="float-end ms-auto">
                                                                    <div class="ti-dropdown hs-dropdown !p-0">
                                                                        <a href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i
                                                                                class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                        </a>
                                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Delete</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Rename</a>
                                                                            </li>
                                                                            <li><a class="ti-dropdown-item"
                                                                                    href="javascript:void(0);">Hide
                                                                                    Folder</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="progress progress-xs mt-3">
                                                                    <div class="progress-bar bg-success progress-bar-animated progress-bar-striped"
                                                                        role="progressbar" style="width: 32%"
                                                                        aria-valuenow="32" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex mb-3 items-center justify-between">
                                                <p class="mb-0 font-medium text-sm">Recent Files</p>
                                                <a href="javascript:void(0);" class="text-xs text-textmuted dark:text-textmuted/50 font-medium"> View All<i
                                                        class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <div class="table-responsive border border-defaultborder dark:border-defaultborder/10">
                                                        <table class="table text-nowrap table-hover">
                                                            <thead>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="col">File Name</th>
                                                                    <th scope="col">Category</th>
                                                                    <th scope="col">Size</th>
                                                                    <th scope="col">Date Modified</th>
                                                                    <th scope="col">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="files-list">
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row">
                                                                        <div class="flex items-center">
                                                                            <div class="me-0">
                                                                                <span
                                                                                    class="avatar avatar-md svg-primary text-primary">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 256 256">
                                                                                        <rect width="256" height="256"
                                                                                            fill="none" />
                                                                                        <path
                                                                                            d="M112,175.67V168a8,8,0,0,0-8-8H48a8,8,0,0,0-8,8v40a8,8,0,0,0,8,8h56a8,8,0,0,0,8-8v-8.82L144,216V160Z"
                                                                                            opacity="0.2" />
                                                                                        <polyline
                                                                                            points="112 175.67 144 160 144 216 112 199.18"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <rect x="40" y="160" width="72"
                                                                                            height="56" rx="8" fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polygon
                                                                                            points="152 32 152 88 208 88 152 32"
                                                                                            opacity="0.2" />
                                                                                        <polyline
                                                                                            points="152 32 152 88 208 88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M176,224h24a8,8,0,0,0,8-8V88L152,32H56a8,8,0,0,0-8,8v88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                            <div>
                                                                                <a href="javascript:void(0);"
                                                                                    data-bs-toggle="offcanvas"
                                                                                    data-bs-target="#offcanvasRight"
                                                                                    aria-controls="offcanvasRight">VID-00292312-SPK823.mp4</a>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <td>Videos</td>
                                                                    <td>87MB</td>
                                                                    <td>22,Nov 2024</td>
                                                                    <td>
                                                                        <div class="hstack gap-2 text-[15px]">
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info"><i
                                                                                    class="ri-eye-line"></i></a>
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger"><i
                                                                                    class="ri-delete-bin-line"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row">
                                                                        <div class="flex items-center">
                                                                            <div class="me-0">
                                                                                <span
                                                                                    class="avatar avatar-md svg-secondary text-secondary">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 256 256">
                                                                                        <rect width="256" height="256"
                                                                                            fill="none" />
                                                                                        <polygon
                                                                                            points="152 224 104 152 76.36 193.46 60 168 24 224 152 224"
                                                                                            opacity="0.2" />
                                                                                        <polygon
                                                                                            points="152 224 104 152 76.36 193.46 60 168 24 224 152 224"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polygon
                                                                                            points="152 32 152 88 208 88 152 32"
                                                                                            opacity="0.2" />
                                                                                        <polyline
                                                                                            points="152 32 152 88 208 88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M192,224h8a8,8,0,0,0,8-8V88L152,32H56a8,8,0,0,0-8,8v96"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                            <div>
                                                                                <a href="javascript:void(0);"
                                                                                    data-bs-toggle="offcanvas"
                                                                                    data-bs-target="#offcanvasRight"
                                                                                    aria-controls="offcanvasRight">IMG-09123878-SPK734.jpeg</a>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <td>Images</td>
                                                                    <td>1.35MB</td>
                                                                    <td>25,Nov 2024</td>
                                                                    <td>
                                                                        <div class="hstack gap-2 text-[15px]">
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info"><i
                                                                                    class="ri-eye-line"></i></a>
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger"><i
                                                                                    class="ri-delete-bin-line"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="table-active border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row">
                                                                        <div class="flex items-center">
                                                                            <div class="me-0">
                                                                                <span
                                                                                    class="avatar avatar-md svg-success text-success">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 256 256">
                                                                                        <rect width="256" height="256"
                                                                                            fill="none" />
                                                                                        <path
                                                                                            d="M168,192h16a20,20,0,0,0,0-40H168v56"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <line x1="128" y1="152" x2="128"
                                                                                            y2="208" fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polyline
                                                                                            points="56 152 88 152 56 208 88 208"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polygon
                                                                                            points="152 32 152 88 208 88 152 32"
                                                                                            opacity="0.2" />
                                                                                        <path
                                                                                            d="M48,112V40a8,8,0,0,1,8-8h96l56,56v24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polyline
                                                                                            points="152 32 152 88 208 88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                            <div>
                                                                                <a href="javascript:void(0);"
                                                                                    data-bs-toggle="offcanvas"
                                                                                    data-bs-target="#offcanvasRight"
                                                                                    aria-controls="offcanvasRight">AMB-2012.zip</a>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <td>Archives</td>
                                                                    <td>422KB</td>
                                                                    <td>23,Nov 2024</td>
                                                                    <td>
                                                                        <div class="hstack gap-2 text-[15px]">
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info"><i
                                                                                    class="ri-eye-line"></i></a>
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger"><i
                                                                                    class="ri-delete-bin-line"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row">
                                                                        <div class="flex items-center">
                                                                            <div class="me-0">
                                                                                <span
                                                                                    class="avatar avatar-md svg-orange text-orange">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 256 256">
                                                                                        <rect width="256" height="256"
                                                                                            fill="none" />
                                                                                        <polygon
                                                                                            points="48 200 48 160 72 160 96 136 96 224 72 200 48 200"
                                                                                            opacity="0.2" />
                                                                                        <polygon
                                                                                            points="48 200 48 160 72 160 96 136 96 224 72 200 48 200"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M128,152a32.5,32.5,0,0,1,0,56"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polygon
                                                                                            points="152 32 152 88 208 88 152 32"
                                                                                            opacity="0.2" />
                                                                                        <polyline
                                                                                            points="152 32 152 88 208 88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M168,224h32a8,8,0,0,0,8-8V88L152,32H56a8,8,0,0,0-8,8v80"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                            <div>
                                                                                <a href="javascript:void(0);"
                                                                                    data-bs-toggle="offcanvas"
                                                                                    data-bs-target="#offcanvasRight"
                                                                                    aria-controls="offcanvasRight">AUD-1002-2012.mp3</a>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <td>Archives</td>
                                                                    <td>422KB</td>
                                                                    <td>23,Nov 2024</td>
                                                                    <td>
                                                                        <div class="hstack gap-2 text-[15px]">
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info"><i
                                                                                    class="ri-eye-line"></i></a>
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger"><i
                                                                                    class="ri-delete-bin-line"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                                    <th scope="row">
                                                                        <div class="flex items-center">
                                                                            <div class="me-0">
                                                                                <span
                                                                                    class="avatar avatar-md svg-info text-info">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 256 256">
                                                                                        <rect width="256" height="256"
                                                                                            fill="none" />
                                                                                        <polygon
                                                                                            points="152 32 152 88 208 88 152 32"
                                                                                            opacity="0.2" />
                                                                                        <path
                                                                                            d="M48,112V40a8,8,0,0,1,8-8h96l56,56v24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polyline
                                                                                            points="152 32 152 88 208 88"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <polyline
                                                                                            points="216 152 184 152 184 208"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <line x1="208" y1="184" x2="184"
                                                                                            y2="184" fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M48,192H64a20,20,0,0,0,0-40H48v56"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                        <path
                                                                                            d="M112,152v56h16a28,28,0,0,0,0-56Z"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="16" />
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                            <div>
                                                                                <a href="javascript:void(0);"
                                                                                    data-bs-toggle="offcanvas"
                                                                                    data-bs-target="#offcanvasRight"
                                                                                    aria-controls="offcanvasRight">Document-02.pdf</a>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <td>Documents</td>
                                                                    <td>1.69MB</td>
                                                                    <td>2,Dec 2024</td>
                                                                    <td>
                                                                        <div class="hstack gap-2 text-[15px]">
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info"><i
                                                                                    class="ri-eye-line"></i></a>
                                                                            <a href="javascript:void(0);"
                                                                                class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger"><i
                                                                                    class="ri-delete-bin-line"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="5">
                                                                        <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                                                            <ul class="ti-pagination justify-end">
                                                                                <li class="page-item disabled">
                                                                                    <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                                                                </li>
                                                                                <li class="page-item"><a class="page-link px-3 py-[0.375rem]"
                                                                                        href="javascript:void(0);">1</a></li>
                                                                                <li class="page-item " aria-current="page">
                                                                                    <a class="page-link active px-3 py-[0.375rem]"
                                                                                        href="javascript:void(0);">2</a>
                                                                                </li>
                                                                                <li class="page-item">
                                                                                    <a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                                                                </li>
                                                                            </ul>
                                                                        </nav>
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-body pb-0">
                                            <div id="file-manager-storage"></div>
                                        </div>
                                        <div class="box-footer p-0">
                                            <ul class="list-group filemanager-list list-group-flush p-4 !mb-0 list-none">
                                                <li class="px-4 py-2 bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="flex items-center gap-3 flex-wrap">
                                                        <div class="main-card-icon primary">
                                                            <div
                                                                class="avatar avatar-md bg-primary-transparent avatar-rounded border border-primary/10">
                                                                <div class="avatar avatar-sm svg-primary text-primary">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <path
                                                                            d="M97.66,114.34,147.31,164h0L173,138.34a8,8,0,0,1,11.31,0L224,178.06V56a8,8,0,0,0-8-8H40a8,8,0,0,0-8,8V168.69l54.34-54.35A8,8,0,0,1,97.66,114.34Z"
                                                                            opacity="0.2" />
                                                                        <rect x="32" y="48" width="192" height="160" rx="8"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <circle cx="156" cy="100" r="12" />
                                                                        <path
                                                                            d="M147.31,164,173,138.34a8,8,0,0,1,11.31,0L224,178.06"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <path
                                                                            d="M32,168.69l54.34-54.35a8,8,0,0,1,11.32,0L191.31,208"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="font-medium">Media</span>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs block">2,872 files</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-primary mb-0 text-sm">35GB</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="px-4 py-2 bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="flex items-center gap-3 flex-wrap">
                                                        <div class="main-card-icon secondary">
                                                            <div
                                                                class="avatar avatar-md bg-secondary-transparent avatar-rounded border border-secondary/10">
                                                                <div class="avatar avatar-sm svg-secondary text-secondary">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <rect x="24" y="128" width="208" height="80" rx="8"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M184,128h40a8,8,0,0,1,8,8v64a8,8,0,0,1-8,8H32a8,8,0,0,1-8-8V136a8,8,0,0,1,8-8H72"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <line x1="128" y1="24" x2="128" y2="128" fill="none"
                                                                            stroke="currentColor" stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="16" />
                                                                        <polyline points="80 80 128 128 176 80" fill="none"
                                                                            stroke="currentColor" stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="16" />
                                                                        <circle cx="188" cy="168" r="12" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="font-medium">Downloads</span>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs block">644 files</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-secondary mb-0 text-sm">34GB</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="px-4 py-2 bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="flex items-center gap-3 flex-wrap">
                                                        <div class="main-card-icon success">
                                                            <div
                                                                class="avatar avatar-md bg-success-transparent avatar-rounded border border-success/10">
                                                                <div class="avatar avatar-sm svg-success text-success">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <rect x="48" y="48" width="64" height="64" rx="8"
                                                                            opacity="0.2" />
                                                                        <rect x="144" y="48" width="64" height="64" rx="8"
                                                                            opacity="0.2" />
                                                                        <rect x="48" y="144" width="64" height="64" rx="8"
                                                                            opacity="0.2" />
                                                                        <rect x="144" y="144" width="64" height="64" rx="8"
                                                                            opacity="0.2" />
                                                                        <rect x="144" y="144" width="64" height="64" rx="8"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <rect x="48" y="48" width="64" height="64" rx="8"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <rect x="144" y="48" width="64" height="64" rx="8"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <rect x="48" y="144" width="64" height="64" rx="8"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="font-medium">Apps</span>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs block">64 files</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-success mb-0 text-sm">26GB</span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="px-4 py-2 bg-light border border-defaultborder dark:border-defaultborder/10">
                                                    <div class="flex items-center gap-3 flex-wrap">
                                                        <div class="main-card-icon info">
                                                            <div
                                                                class="avatar avatar-md bg-info-transparent avatar-rounded border border-info/10">
                                                                <div class="avatar avatar-sm svg-info text-info">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <polygon points="152 32 152 88 208 88 152 32"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M200,224H56a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h96l56,56V216A8,8,0,0,1,200,224Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <polyline points="152 32 152 88 208 88" fill="none"
                                                                            stroke="currentColor" stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="font-medium">Documents</span>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs block">3,271 files</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-info mb-0 text-sm">29GB </span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="px-4 py-2 bg-light border border-defaultborder dark:border-defaultborder/10 mb-0">
                                                    <div class="flex items-center gap-3 flex-wrap">
                                                        <div class="main-card-icon warning">
                                                            <div
                                                                class="avatar avatar-md bg-warning-transparent avatar-rounded border border-warning/10">
                                                                <div class="avatar avatar-sm svg-warning text-warning">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 256 256">
                                                                        <rect width="256" height="256" fill="none" />
                                                                        <polygon points="152 32 152 88 208 88 152 32"
                                                                            opacity="0.2" />
                                                                        <path
                                                                            d="M200,224H56a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h96l56,56V216A8,8,0,0,1,200,224Z"
                                                                            fill="none" stroke="currentColor"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="16" />
                                                                        <polyline points="152 32 152 88 208 88" fill="none"
                                                                            stroke="currentColor" stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="16" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-auto">
                                                            <span class="font-medium">Audio</span>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs block">5,546 files</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-warning mb-0 text-sm">72GB </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box border-0 shadow-none filemanager-gradient">
                                        <div class="box-body">
                                            <div class="filemanager-upgrade-storage w-full text-center">
                                                <span class="block mb-4"> <img
                                                        src="{{asset('build/assets/images/media/file-manager/2.png')}}" alt="" class="inline-flex"> </span>
                                                <span class="text-[15px] font-semibold text-default">Upgrade To PRO</span>
                                                <span class="text-xs font-medium block text-textmuted dark:text-textmuted/50 mt-2">Upgrade to Pro for
                                                    lightning-fast transfers, enhanced security, unlimited storage</span>
                                                <div class="mt-4 grid"> <button
                                                        class="ti-btn ti-btn-lg ti-btn-primary btn-wave">Upgrade
                                                        Now</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

@endsection

@section('scripts')
	
        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Dropzone JS -->
        <script src="{{asset('build/assets/libs/dropzone/dropzone-min.js')}}"></script>

        <!-- Internal File Manager JS -->
        @vite('resources/assets/js/file-manager.js')

@endsection
