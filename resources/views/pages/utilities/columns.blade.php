
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Page Header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Columns</h1>
                            <nav>
                                <ol class="breadcrumb mb-1">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Utilities</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Columns</li>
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
                    <!-- Page Header Close -->

                    <!-- Start::row-1 -->
                    <div class="grid grid-cols-12 gap-6">
                        <div class="col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <h5 class="box-title">Based On Column Count</h5>
                                </div>
                                <div class="box-body">
                                    <div class="relative">
                                        <div class="absolute inset-0 -top-8 -bottom-8 grid grid-cols-1 sm:grid-cols-3 gap-8">
                                            <div class="bg-stripes-primary dark:bg-stripes-primary opacity-75 w-full h-full"></div>
                                            <div class="hidden sm:block bg-stripes-primary dark:bg-stripes-primary opacity-75 w-full h-full"></div>
                                            <div class="hidden sm:block bg-stripes-primary dark:bg-stripes-primary opacity-75 w-full h-full"></div>
                                        </div>
                                        <div class="relative columns-1 sm:columns-3 gap-8">
                                            <div class="relative aspect-w-16 aspect-h-9">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-30.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="relative aspect-w-1 aspect-h-1 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-29.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="relative aspect-w-1 aspect-h-1 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-28.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-1 aspect-h-1 mt-8 sm:mt-0">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-27.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-16 aspect-h-9 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-30.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-1 aspect-h-1 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-26.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-1 aspect-h-1 mt-8 sm:mt-0">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-29.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-1 aspect-h-1 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-31.jpg')}}" alt="Image Description">
                                            </div>
                                            <div class="hidden sm:block relative aspect-w-16 aspect-h-9 mt-8">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-25.jpg')}}" alt="Image Description">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-6">
                        <div class="col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <h5 class="box-title">Based On Column Width</h5>
                                </div>
                                <div class="box-body">
                                    <div class="relative rounded-sm overflow-auto max-h-[800px]">
                                        <div class="relative">
                                            <div class="columns-3xs gap-8 space-y-8">
                                                <div class="relative aspect-w-16 aspect-h-9">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-26.jpg')}}" alt="Image Description">
                                                </div>
                                                <div class="relative aspect-w-1 aspect-h-1">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-27.jpg')}}" alt="Image Description">
                                                </div>
                                                <div class="relative hidden sm:block aspect-w-1 aspect-h-1">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-28.jpg')}}" alt="Image Description">
                                                </div>
                                                <div class="relative hidden sm:block aspect-w-16 aspect-h-9">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-29.jpg')}}" alt="Image Description">
                                                </div>
                                                <div class="relative hidden sm:block aspect-w-16 aspect-h-9">
                                                <img class="w-full object-cover rounded-sm" src="{{asset('build/assets/images/media/media-25.jpg')}}" alt="Image Description">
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
