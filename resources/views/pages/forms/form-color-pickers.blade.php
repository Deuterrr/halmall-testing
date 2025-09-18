
@extends('layouts.master')

@section('styles')

        <!-- Prism CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/prismjs/themes/prism-coy.min.css')}}">

        <link rel="stylesheet" href="{{asset('build/assets/libs/@simonwep/pickr/themes/classic.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/@simonwep/pickr/themes/monolith.min.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/@simonwep/pickr/themes/nano.min.css')}}">

@endsection

@section('content')
	
                    <!-- Page Header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Color Pickers</h1>
                            <nav>
                                <ol class="breadcrumb mb-1 flex-wrap">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Forms</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Form Elements</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Color Pickers</li>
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
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Color Picker
                                    </div>
                                    <div class="prism-toggle">
                                        <button type="button"
                                            class="ti-btn !py-1 !px-2 ti-btn-soft-primary !text-[0.75rem] !font-medium btn-wave">Show
                                            Code<i class="ri-code-line ms-2 inline-block align-middle"></i></button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <input type="color" class="form-control form-control-color "
                                        id="exampleColorInput" value="#136ad0" title="Choose your color">
                                </div>
                                <div class="box-footer hidden border-t-0">
                                    <!-- Prism Code -->
                                    <pre class="language-html"><code class="language-html">&lt;input type="color" class="form-control form-control-color border-0"
        id="exampleColorInput" value="#136ad0" title="Choose your color"&gt;</code></pre>
                                    <!-- Prism Code -->
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12 xl:col-span-6">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Tailwind colorpicker
                                    </div>
                                    <div class="prism-toggle">
                                        <button type="button"
                                            class="ti-btn !py-1 !px-2 ti-btn-soft-primary !text-[0.75rem] !font-medium btn-wave">Show
                                            Code<i class="ri-code-line ms-2 inline-block align-middle"></i></button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <input type="color"
                                        class="p-1 h-10 w-10 block bg-white dark:bg-bodybg border border-gray-200 cursor-pointer rounded-sm 
                                        disabled:opacity-50 disabled:pointer-events-none dark:bg-bgdark dark:border-white/10"
                                        id="hs-color-input" value="#5a66f1" title="Choose your color">
                                </div>
                                <div class="box-footer hidden border-t-0">
                                    <!-- Prism Code -->
                                    <pre class="language-html"><code class="language-html">
    &lt;input type="color" class="p-1 h-10 w-10 block bg-white dark:bg-bodybg border border-gray-200 cursor-pointer rounded-sm 
    disabled:opacity-50 disabled:pointer-events-none dark:bg-bgdark dark:border-white/10" id="hs-color-input" value="#5a66f1"
    title="Choose your color"&gt;
                                    </code></pre>
                                    <!-- Prism Code -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!--Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Classic
                                    </div>
                                    <div class="prism-toggle">
                                        <button type="button"
                                            class="ti-btn !py-1 !px-2 ti-btn-soft-primary !text-[0.75rem] !font-medium btn-wave">Show
                                            Code<i class="ri-code-line ms-2 inline-block align-middle"></i></button>
                                    </div>
                                </div>
                                <div class="box-body flex justify-between">
                                    <div>
                                        <div class="theme-container hidden"></div>
                                        <div class="pickr-container example-picker"></div>
                                    </div>
                                    <div>
                                        <div class="theme-container1 hidden"></div>
                                        <div class="pickr-container1 example-picker"></div>
                                    </div>
                                    <div>
                                        <div class="theme-container2 hidden"></div>
                                        <div class="pickr-container2 example-picker"></div>
                                    </div>
                                </div>
                                <div class="box-footer hidden border-t-0">
                                    <!-- Prism Code -->
                                    <pre class="language-html"><code class="language-html">
    &lt;div&gt;
    &lt;div class="theme-container hidden"&gt;&lt;/div&gt;
    &lt;div class="pickr-container example-picker"&gt;&lt;/div&gt;
    &lt;/div&gt;
    &lt;div&gt;
    &lt;div class="theme-container1 hidden"&gt;&lt;/div&gt;
    &lt;div class="pickr-container1 example-picker"&gt;&lt;/div&gt;
    &lt;/div&gt;
    &lt;div&gt;
    &lt;div class="theme-container2 hidden"&gt;&lt;/div&gt;
    &lt;div class="pickr-container2 example-picker"&gt;&lt;/div&gt;
    &lt;/div&gt;
                                    </code></pre>
                                    <!-- Prism Code -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-2 -->

@endsection

@section('scripts')
	
        <!-- Prism JS -->
        <script src="{{asset('build/assets/libs/prismjs/prism.js')}}"></script>
        @vite('resources/assets/js/prism-custom.js')

        <!-- Color Picker JS -->
        @vite('resources/assets/js/color-picker.js')

@endsection
