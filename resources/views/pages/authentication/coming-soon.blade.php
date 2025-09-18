
@extends('layouts.custom-master')

@php
// Passing the bodyClass variable from the view to the layout
$bodyClass = 'coming-soon-main relative';
@endphp

@section('styles')



@endsection

@section('content')

            <div class="authentication coming-soon flex justify-center gap-0 my-auto !py-4">
                <div class="auth-main-bg">
                    <div class="bg-container">
                        <img src="{{asset('build/assets/images/media/backgrounds/6.jpg')}}" alt=""> 
                    </div>
                    <div class="auth-shape">
                        <svg xmlns="http://www.w3.org/2000/svg" class="dark:!fill-bodybg2" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                            <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                        </svg>
                    </div>
                </div>
                <div class="md:max-w-[40%] mx-auto my-auto coming-soon-width">
                    <div class="authentication-cover">
                        <div class="p-[3rem] auth-bg-banner text-center">
                            <div class="grid grid-cols-12 sm:gap-x-6 justify-center items-center mx-0 g-0">
                                <div class="xxl:col-span-1 xl:col-span-1 lg:col-span-1 md:col-span-12 sm:col-span-12 col-span-12"></div>
                                <div class="xxl:col-span-10 xl:col-span-10 lg:col-span-10 md:col-span-12 sm:col-span-12 col-span-12">
                                    <div>
                                        <div class="mb-2 flex justify-center">
                                            <a href="{{url('index')}}"> 
                                                <img src="{{asset('build/assets/images/brand-logos/desktop-logo.png')}}" alt="" class="authentication-brand desktop-light">
                                                <img src="{{asset('build/assets/images/brand-logos/desktop-dark.png')}}" alt="" class="authentication-brand desktop-logodark"> 
                                            </a> 
                                        </div>
                                        <p class="text-xs !mb-1 text-textmuted opacity-80">STAY TUNED</p>
                                        <h1 class="!mb-3 !font-semibold">Coming Soon</h1>
                                        <p class="!mb-4 text-base text-textmuted dark:text-textmuted/50">Something remarkable is coming soon stay tuned for the grand reveal An exciting transformation is near get ready for a fresh new experience!</p>
                                        <div class="input-group mb-5">
                                            <input type="email" class="form-control form-control-lg" placeholder="info@gmail.com" aria-label="info@gmail.com" aria-describedby="button-addon2">
                                            <button class="ti-btn ti-btn-primary ti-btn-lg" type="button" id="button-addon2">Subscribe</button>
                                        </div>
                                        <div class="flex gap-4 flex-wrap mt-4 mb-0 xxl:gap-y-0 gap-y-3 justify-center" id="timer">
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-1 xl:col-span-1 lg:col-span-1 md:col-span-12 sm:col-span-12 col-span-12"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endsection

@section('scripts')
	
        <!-- Particles JS -->
        <script src="{{asset('build/assets/libs/particles.js/particles.js')}}"></script>

        <!-- Internal Coming Soon JS -->
        <script src="{{asset('build/assets/coming-soon.js')}}"></script>

@endsection
