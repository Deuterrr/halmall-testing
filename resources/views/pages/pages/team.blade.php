
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Team</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Team</li>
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
                    <div class="sm:max-w-[75%] mx-auto">
                        <div class="grid grid-cols-12 sm:gap-x-6">
                            <div class="xl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6 mb-4">
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-primary-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/1.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Jessica White</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Director</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Design
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Work
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Illustration
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-secondary-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/2.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Daniel Lewis</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Manager</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Team
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Work
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Meating
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-success-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/3.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Isabella King</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Frontend Developer</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Design
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Developing
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Work
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-info-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/4.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Ethan Evans</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Freelance</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Mail
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Work
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Design
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-warning-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/5.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Liam Nelson</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Manager</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Team
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Work
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Managing
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-danger-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/6.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Grace Mitchell</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Backed Developer</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Developing
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Work
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Team
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-purple-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/7.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Benjamin Adams</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Desinger</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Design
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        UI/UX
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Frontend
                                                    </span>
                                                </div>
                                                <div class="flex  flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-3 xl:col-span-6 md:col-span-6 sm:col-span-12 col-span-12 mb-lg-0 mb-4">
                                    <div class="box team-member">
                                        <div class="box-body text-center p-2">
                                            <div class="mb-4 leading-none bg-light px-4 py-3">
                                                <span class="avatar avatar-xxl bg-teal-transparent avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/team/8.png')}}" class="card-img" alt="...">
                                                </span>
                                            </div>
                                            <div class="text-center p-4 pt-0">
                                                <h6 class="mb-0 font-semibold">Olivia Martin</h6>
                                                <p class="mb-2 text-textmuted dark:text-textmuted/50">Team Lead</p>
                                                <div class="flex items-center  justify-center gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Team
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                        Leader
                                                    </span>
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border rounded-full border border-defaultborder/10">
                                                    Developement
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap justify-center mt-3">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-primary btn-wave"><i class="ri-twitter-x-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-secondary btn-wave ms-2"><i class="ri-facebook-fill"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-success btn-wave ms-2"><i class="ri-instagram-line"></i></a>
                                                    <a aria-label="anchor" href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-info btn-wave ms-2"><i class="ri-linkedin-fill"></i></a>
                                                </div>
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
	


@endsection
