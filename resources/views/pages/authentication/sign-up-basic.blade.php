
@extends('layouts.custom-master')

@php
// Passing the bodyClass variable from the view to the layout
$bodyClass = 'authentication-background authenticationcover-background relative';
@endphp

@section('styles')



@endsection

@section('content')

        <div class="auth-main-bg">
            <img src="{{asset('build/assets/images/media/backgrounds/6.jpg')}}" alt=""> 
        </div>
	
        <div class="container py-4">
            <div class="grid grid-cols-12 justify-center authentication authentication-basic items-center h-full">
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-3 md:col-span-3 sm:col-span-2 col-span-12"></div>
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-8 col-span-12 ">
                    <div class="mb-4 flex justify-center auth-logo"> 
                        <a href="{{url('index')}}"> 
                            <img src="{{asset('build/assets/images/brand-logos/desktop-dark.png')}}" alt="logo" class="desktop-dark"> 
                        </a> 
                    </div>
                    <div class="box my-4 border z-10 relative border-defaultborder dark:border-defaultborder/10">
                        <div class="box-body p-0">
                            <div class="p-[3rem]">
                                <div class="flex items-center justify-center mb-3">
                                    <span class="auth-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" id="password"><path fill="#6446fe" d="M59,8H5A1,1,0,0,0,4,9V55a1,1,0,0,0,1,1H59a1,1,0,0,0,1-1V9A1,1,0,0,0,59,8ZM58,54H6V10H58Z" class="color1d1f47 svgShape"></path><path fill="#6446fe" d="M36,35H28a3,3,0,0,1-3-3V27a3,3,0,0,1,3-3h8a3,3,0,0,1,3,3v5A3,3,0,0,1,36,35Zm-8-9a1,1,0,0,0-1,1v5a1,1,0,0,0,1,1h8a1,1,0,0,0,1-1V27a1,1,0,0,0-1-1Z" class="color0055ff svgShape"></path><path fill="#6446fe" d="M36 26H28a1 1 0 0 1-1-1V24a5 5 0 0 1 10 0v1A1 1 0 0 1 36 26zm-7-2h6a3 3 0 0 0-6 0zM32 31a1 1 0 0 1-1-1V29a1 1 0 0 1 2 0v1A1 1 0 0 1 32 31z" class="color0055ff svgShape"></path><path fill="#6446fe" d="M59 8H5A1 1 0 0 0 4 9v8a1 1 0 0 0 1 1H20.08a1 1 0 0 0 .63-.22L25.36 14H59a1 1 0 0 0 1-1V9A1 1 0 0 0 59 8zm-1 4H25l-.21 0a1.09 1.09 0 0 0-.42.2L19.73 16H6V10H58zM50 49H14a1 1 0 0 1-1-1V39a1 1 0 0 1 1-1H50a1 1 0 0 1 1 1v9A1 1 0 0 1 50 49zM15 47H49V40H15z" class="color1d1f47 svgShape"></path><circle cx="19.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><circle cx="24.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><circle cx="29.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><circle cx="34.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><circle cx="39.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><circle cx="44.5" cy="43.5" r="1.5" fill="#6446fe" class="color0055ff svgShape"></circle><path fill="#6446fe" d="M60 9a1 1 0 0 0-1-1H28.81l2.37-2.37A19.22 19.22 0 0 1 60 31zM35.19 56l-2.37 2.37A19.22 19.22 0 0 1 4 33V55a1 1 0 0 0 1 1z" opacity=".3" class="color0055ff svgShape"></path></svg>
                                    </span>
                                </div>
                                <p class="h4 !font-semibold !mb-0 text-center">Sign Up</p>
                                <p class="!mb-3 text-textmuted dark:text-textmuted/50 font-normal text-center">Join us by creating a free account !</p>
                                <div class="grid grid-cols-12 gap-y-3">
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="signup-firstname" class="ti-form-label text-dark">Full Name</label>
                                        <div class="relative">
                                            <input type="email" class="form-control form-control-lg" id="signup-firstname"
                                                placeholder="Enter Email ID">
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="signup-password" class="ti-form-label text-dark">Password</label>
                                        <div class="relative">
                                            <input type="password" class="form-control form-control-lg" id="signup-password"
                                                placeholder="Password">
                                            <a href="javascript:void(0);" class="show-password-button text-muted"
                                                onclick="createpassword('signup-password',this)" id="button-addon2"><i
                                                    class="ri-eye-off-line align-middle"></i></a>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="signup-confirmpassword" class="ti-form-label text-dark">Confirm
                                            Password</label>
                                        <div class="relative">
                                            <input type="password" class="form-control form-control-lg" id="signup-confirmpassword"
                                                placeholder="Confirm Password">
                                            <a href="javascript:void(0);" class="show-password-button text-muted"
                                                onclick="createpassword('signup-confirmpassword',this)" id="button-addon3"><i
                                                    class="ri-eye-off-line align-middle"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center my-3 authentication-barrier">
                                    <span class="opacity-40 text-[11px]">OR SignIn With</span>
                                </div>
                                <div class="flex items-center justify-center gap-3 mb-3 flex-wrap">
                                    <button
                                        class="ti-btn ti-btn-primary ti-btn-md ti-btn-icon"> <i
                                            class="ti ti-brand-google text-lg"></i> 
                                    </button> 
                                    <button
                                        class="ti-btn ti-btn-secondary ti-btn-md ti-btn-icon"> <i class="ti ti-mail  text-lg"></i>
                                    </button> 
                                    <button class="ti-btn ti-btn-success ti-btn-md ti-btn-icon"> <i
                                            class="ti ti-brand-facebook  text-lg"></i> 
                                    </button> 
                                </div>
                                <div class="grid mt-4">
                                    <a href="{{url('index')}}" class="ti-btn ti-btn-primary">Create Account</a>
                                </div>
                                <div class="text-center mb-3">
                                    <p class="text-textmuted dark:text-textmuted/50 mt-3 !mb-0">Already have an account? <a href="{{url('sign-in-basic')}}"
                                            class="text-primary">Sign In</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-3 md:col-span-3 sm:col-span-2 col-span-12"></div>
            </div>
        </div>

@endsection

@section('scripts')
	
        <!-- Particles JS -->
        <script src="{{asset('build/assets/libs/particles.js/particles.js')}}"></script>

        @vite('resources/assets/js/basic-password.js')

        <!-- Show Password JS -->
        <script src="{{asset('build/assets/show-password.js')}}"></script>

@endsection
