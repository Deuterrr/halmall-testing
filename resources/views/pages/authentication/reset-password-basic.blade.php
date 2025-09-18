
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
            <div class="grid grid-cols-12 justify-center items-center authentication authentication-basic h-full">
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-3 md:col-span-3 sm:col-span-2 col-span-12"></div>
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-8 col-span-12 px-3">
                    <div class="mb-4 flex justify-center auth-logo"> 
                        <a href="{{url('index')}}"> 
                            <img src="{{asset('build/assets/images/brand-logos/desktop-dark.png')}}" alt="logo" class="desktop-dark"> 
                        </a> 
                    </div>
                    <div class="box my-4 border z-10 relative border-defaultborder dark:border-defaultborder/10">
                        <div class="box-body p-0">
                            <div class="p-[3rem]">
                                <div class="flex items-center justify-center mb-4">
                                    <span class="auth-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" id="filedata">
                                            <g fill="#000000" class="color000000 svgShape">
                                              <path fill="#6446fe" d="M52 6a6 6 0 0 0-4.47 2l-.08.09a1.56 1.56 0 0 0-.16.2 2.14 2.14 0 0 0-.19.26 2.61 2.61 0 0 0-.2.3c-.06.09-.11.18-.16.27a1.39 1.39 0 0 0-.11.21 4 4 0 0 0-.21.47c0 .09-.07.18-.1.27l-.06.2a3.84 3.84 0 0 0-.16.67 2 2 0 0 0-.05.35A4.17 4.17 0 0 0 46 12v1a1 1 0 0 0 1 1H57a1 1 0 0 0 1-1V12A6 6 0 0 0 52 6zm-4 6a4 4 0 0 1 8 0zM42 56a3.82 3.82 0 0 1-.9-.1l-.29-.08a4.09 4.09 0 0 1-.71-.3l-.32-.19a3.32 3.32 0 0 1-.47-.37l0 0a3.25 3.25 0 0 1-.26-.27 2.5 2.5 0 0 1-.26-.33 1.92 1.92 0 0 1-.23-.35 1.74 1.74 0 0 1-.1-.19 2.56 2.56 0 0 1-.11-.24 2.08 2.08 0 0 1-.12-.32 1.27 1.27 0 0 1-.06-.18 1.42 1.42 0 0 1 0-.22A3.84 3.84 0 0 1 38 52V51a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v1a6 6 0 0 0 6 6H42a1 1 0 0 0 0-2zM12 56a4 4 0 0 1-4-4H36a5.44 5.44 0 0 0 0 .57 2.54 2.54 0 0 0 .07.47 1.65 1.65 0 0 0 .06.32c0 .16.08.3.12.45l0 .08a4.87 4.87 0 0 0 .21.53.89.89 0 0 0 .08.17 1.63 1.63 0 0 0 .11.23 1.82 1.82 0 0 0 .15.27l.27.41c.11.15.23.3.35.44l.05.06z" class="color1d1f47 svgShape"></path>
                                              <path fill="#6446fe" d="M38.14,53.05h0a.83.83,0,0,1-.06-.21A1.42,1.42,0,0,0,38.14,53.05ZM52,6H17a6,6,0,0,0-6,6V51a1,1,0,0,0,1,1H36a5.44,5.44,0,0,0,0,.57,2.54,2.54,0,0,0,.07.47,1.65,1.65,0,0,0,.06.32c0,.16.08.3.12.45l0,.08a4.87,4.87,0,0,0,.21.53.89.89,0,0,0,.08.17,1.63,1.63,0,0,0,.11.23,1.82,1.82,0,0,0,.15.27l.27.41c.11.15.23.3.35.44l.05.06a5.93,5.93,0,0,0,.43.44A6,6,0,0,0,42,58h0l.57,0A6.19,6.19,0,0,0,48,51.78V12a4,4,0,0,1,4-4,1,1,0,0,0,0-2ZM46,51.78A4.15,4.15,0,0,1,42.4,56L42,56a3.82,3.82,0,0,1-.9-.1l-.29-.08a3.15,3.15,0,0,1-.71-.3,3.37,3.37,0,0,1-.32-.19,3.32,3.32,0,0,1-.47-.37l0,0a3.25,3.25,0,0,1-.26-.27,2.1,2.1,0,0,1-.26-.33,2.64,2.64,0,0,1-.23-.35,1.14,1.14,0,0,1-.1-.19,2.56,2.56,0,0,1-.11-.24,2.08,2.08,0,0,1-.12-.32l0-.09s0-.07,0-.1a.83.83,0,0,1-.06-.21A3.84,3.84,0,0,1,38,52V51a1,1,0,0,0-1-1H13V12a4,4,0,0,1,4-4H47.53l-.08.09a1.56,1.56,0,0,0-.16.2,2.14,2.14,0,0,0-.19.26,2.61,2.61,0,0,0-.2.3c-.06.09-.11.18-.16.27a1.39,1.39,0,0,0-.11.21,4,4,0,0,0-.21.47c0,.09-.07.18-.1.27l-.06.2a3.84,3.84,0,0,0-.16.67,2,2,0,0,0-.05.35A4.17,4.17,0,0,0,46,12Zm-7.91,1a1.42,1.42,0,0,0,0,.22h0A.83.83,0,0,1,38.09,52.83Z" class="color1d1f47 svgShape"></path>
                                              <path fill="#6446fe" d="M35,41H23a3,3,0,0,1-3-3V30a3,3,0,0,1,3-3H35a3,3,0,0,1,3,3v8A3,3,0,0,1,35,41ZM23,29a1,1,0,0,0-1,1v8a1,1,0,0,0,1,1H35a1,1,0,0,0,1-1V30a1,1,0,0,0-1-1Z" class="color0055ff svgShape"></path>
                                              <path fill="#6446fe" d="M34 29H24a1 1 0 0 1-1-1V25a6 6 0 0 1 12 0v3A1 1 0 0 1 34 29zm-9-2h8V25a4 4 0 0 0-8 0zM28 37a1 1 0 0 1-.71-.29l-2-2a1 1 0 0 1 1.42-1.42L28 34.59l3.29-3.3a1 1 0 0 1 1.42 1.42l-4 4A1 1 0 0 1 28 37z" class="color0055ff svgShape"></path>
                                              <path fill="#6446fe" d="M52,6a6,6,0,0,0-4.47,2l-.08.09a1.56,1.56,0,0,0-.16.2,2.14,2.14,0,0,0-.19.26,2.61,2.61,0,0,0-.2.3c-.06.09-.11.18-.16.27a1.39,1.39,0,0,0-.11.21,4,4,0,0,0-.21.47c0,.09-.07.18-.1.27l-.06.2a3.84,3.84,0,0,0-.16.67,2,2,0,0,0-.05.35A4.17,4.17,0,0,0,46,12v1a1,1,0,0,0,1,1H57a1,1,0,0,0,1-1V12A6,6,0,0,0,52,6Zm-4,6a4,4,0,0,1,8,0Z" class="color1d1f47 svgShape"></path>
                                              <path fill="#6446fe" d="M33.19 58l-.37.37A19.23 19.23 0 0 1 5.63 31.18L11 25.81V50H7a1 1 0 0 0-1 1v1a6 6 0 0 0 6 6zM64 19.23a19.16 19.16 0 0 1-5.63 13.59L48 43.19V14h9a1 1 0 0 0 1-1V12a6 6 0 0 0-6-6H30.81l.37-.37A19.23 19.23 0 0 1 64 19.23z" opacity=".3" class="color0055ff svgShape"></path>
                                            </g>
                                          </svg>                                </span>
                                 </div>
                                <p class="h4 !font-semibold !mb-0 text-center">Reset Password</p>
                                <p class="!mb-3 text-textmuted dark:text-textmuted/50 !font-normal text-center">Hello Jack !</p>
                                <div class="grid grid-cols-12 gap-y-3">
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="reset-password" class="ti-form-label text-dark">Current Password</label>
                                        <div class="relative">
                                            <input type="password" class="form-control form-control-lg" id="reset-password" placeholder="current password">
                                            <a href="javascript:void(0);" class="show-password-button text-textmuted dark:text-textmuted/50"  onclick="createpassword('reset-password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></a>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="reset-newpassword" class="ti-form-label text-dark">New Password</label>
                                        <div class="relative">
                                            <input type="password" class="form-control form-control-lg" id="reset-newpassword" placeholder="new password">
                                            <a href="javascript:void(0);" class="show-password-button text-textmuted dark:text-textmuted/50" onclick="createpassword('reset-newpassword',this)" id="button-addon21"><i class="ri-eye-off-line align-middle"></i></a>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-12 col-span-12">
                                        <label for="reset-confirmpassword" class="ti-form-label text-dark">Confirm Password</label>
                                        <div class="relative">
                                            <input type="password" class="form-control form-control-lg" id="reset-confirmpassword" placeholder="confirm password">
                                            <a href="javascript:void(0);" class="show-password-button text-textmuted dark:text-textmuted/50"  onclick="createpassword('reset-confirmpassword',this)" id="button-addon22"><i class="ri-eye-off-line align-middle"></i></a>
                                        </div>
                                        <div class="mt-3">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                                                <label class="form-check-label text-textmuted dark:text-textmuted/50 !font-normal text-xs" for="defaultCheck1">
                                                    Remember password ?
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid mt-4">
                                    <a href="{{url('sign-in-basic')}}" class="ti-btn ti-btn-primary">Create</a>
                                </div>
                                <div class="text-center">
                                    <p class="text-textmuted dark:text-textmuted/50 mt-3 !mb-0">Already have an account? <a href="{{url('sign-in-basic')}}" class="text-primary">Sign In</a></p>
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
