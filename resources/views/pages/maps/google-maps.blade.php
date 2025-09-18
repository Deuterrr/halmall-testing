
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Page Header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Google Maps</h1>
                            <nav>
                                <ol class="breadcrumb mb-1">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Maps</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Google Maps</li>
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
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Basic Map</div>
                                </div>
                                <div class="box-body">
                                    <div id="google-map"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Overlay Map</div>
                                </div>
                                <div class="box-body">
                                    <div id="google-map-overlay"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Layers Map</div>
                                </div>
                                <div class="box-body">
                                    <div id="map-layers"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Map With Markers</div>
                                </div>
                                <div class="box-body">
                                    <div id="map-markers"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Map With Streetview Panaroma</div>
                                </div>
                                <div class="box-body">
                                    <div id="streetview-map"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Map With Geo Fencing</div>
                                </div>
                                <div class="box-body">
                                    <div id="map-geofencing"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Google Maps API -->
        <script src="https://maps.google.com/maps/api/js?key=AIzaSyCW16SmpzDNLsrP-npQii6_8vBu_EJvEjA"></script>

        <!-- Google Maps JS -->
        <script src="{{asset('build/assets/libs/gmaps/gmaps.min.js')}}"></script>
        @vite('resources/assets/js/google-maps.js')

@endsection
