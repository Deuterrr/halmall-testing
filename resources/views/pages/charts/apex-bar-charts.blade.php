
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Page Header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Apex Bar Charts</h1>
                            <nav>
                                <ol class="breadcrumb mb-1">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Charts</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apex Charts</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Apex Bar Charts</li>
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
                                    <div class="box-title">Basic Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-basic"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Grouped Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-group"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Stacked Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-stacked"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">100% Stacked Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-full"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Bar Chart With Negative Values</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-negative"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Bar Chart With Markers</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-markers"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Reversed Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-reversed"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Bar With Category DataLabels</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-categories"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Patterned Bar Chart</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-pattern"></div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-6 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Bar With Image Fill</div>
                                </div>
                                <div class="box-body">
                                    <div id="bar-image"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')

        <!-- Apex Charts JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Internal Apex Bar Charts JS -->
        @vite('resources/assets/js/apexcharts-bar.js')

@endsection
