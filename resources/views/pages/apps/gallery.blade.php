
@extends('layouts.master')

@section('styles')

        <!-- GLightbox CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Gallery</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Apps
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2"> 
                            <button class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light !me-2 !mb-2 "> 
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade 
                            </button> 
                            <button class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light !mb-2"> 
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report 
                            </button> 
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start::row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-40.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-40.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-41.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-41.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-42.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-42.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-43.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-43.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-44.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-44.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-45.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-45.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-46.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-46.jpg')}}" alt="image" >
                            </a>
                        </div>
                        <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                            <a href="{{asset('build/assets/images/media/media-60.jpg')}}" class="glightbox box" data-gallery="gallery1">
                                <img src="{{asset('build/assets/images/media/media-60.jpg')}}" alt="image" >
                            </a>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Gallery JS -->
        <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>
        @vite('resources/assets/js/gallery.js')

@endsection
