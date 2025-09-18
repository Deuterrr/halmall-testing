
@extends('layouts.master')

@section('styles')

        <!-- dragula css-->
        <link rel="stylesheet" href="{{asset('build/assets/libs/dragula/dragula.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Projects Overview</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Projects</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Projects Overview</li>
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

                    <!-- Start::row-1 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-8 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Project Overview
                                    </div>
                                    <div>
                                        <a href="{{url('projects-create')}}" class="ti-btn ti-btn-sm ti-btn-primary btn-wave"><i
                                                class="ri-add-line align-middle me-1 font-medium"></i>Create Project</a>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="flex items-center mb-4 gap-2 flex-wrap"> <span
                                            class="avatar avatar-lg me-1 bg-primary-transparent"><i
                                                class="ri-stack-line text-2xl leading-none"></i></span>
                                        <div>
                                            <h6 class="font-medium mb-2 task-title"> Blockchain-Based Voting System Development
                                            </h6> <span class="badge bg-success-transparent"> In progress</span> <span
                                                class="text-textmuted dark:text-textmuted/50 text-xs"><i
                                                    class="ri-circle-fill text-success mx-2 text-[9px]"></i>Last Updated 1 Day
                                                Ago</span>
                                        </div>
                                        <div class="flex flex-wrap rightIcons float-end ms-auto">
                                            <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-primary my-1 !ms-2 ti-btn-sm">
                                                <i class="ri-edit-box-line"></i>
                                            </button>
                                            <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-secondary my-1 !ms-2 ti-btn-sm">
                                                <i class="ri-links-fill"></i>
                                            </button>
                                            <div class="ti-dropdown hs-dropdown !ms-2">
                                                <button aria-label="button" class="ti-btn ti-btn-icon ti-btn-success my-1 ti-btn-sm ti-dropdown-toggle hs-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden !mt-[0.15rem]">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Download</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Edit</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex gap-4 mb-3">
                                        <div class="flex gap-2"> <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Type :</span>
                                            <span class="text-primary">UI/UX Design</span>
                                        </div>
                                        <div class="flex gap-2"> <span class="block text-textmuted dark:text-textmuted/50 text-[13px]">Start Date
                                                :</span>
                                            <span class="text-dark dark:text-defaulttextcolor/80 font-semibold">02/10/2024</span>
                                        </div>
                                    </div>
                                    <div class="text-[15px] font-medium mb-2">Project Description :</div>
                                    <p class="text-textmuted dark:text-textmuted/50 task-description">A secure and transparent voting platform that leverages blockchain technology to ensure the integrity of elections. This system allows voters to cast their ballots in a decentralized manner, where each vote is recorded on the blockchain, making it tamper-proof and verifiable.</p>
                                    <div class="mb-3">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="text-[15px] font-medium">Key Tasks :</div> <a href="javascript:void(0);"
                                                    class="ti-btn ti-btn-soft-primary btn-wave ti-btn-sm waves-effect waves-light">See
                                                    More</a>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-2">
                                            <div class="xl:col-span-6 col-span-12">
                                                <ul class="ti-list-group">
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Identify the key requirements for the voting system</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Research blockchain technologies suitable for voting.
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Plan for scalability, security, and privacy.
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <ul class="ti-list-group">
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Research latest web development trends.</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Implement additional security measures as needed.
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><i
                                                                    class="ri-link text-[15px] text-primary leading-none p-1 bg-primary-transparent !rounded-full"></i>
                                                            </div>
                                                            <div class="font-medium">Test the network’s performance and reliability.
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            </div>
                                    </div>
                                    <div class="text-[15px] font-medium mb-2">Skills :</div>
                                    <div>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Teamwork</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Graphic Design</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Responsive Design</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Web Accessibility</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Front-End Build Tools</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">RESTful APIs</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Performance Testing</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Angular</span>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border mb-1 border-defaultborder dark:border-defaultborder/10">Vue.js</span>
                                    </div>
                                    <div class="text-[15px] font-medium mb-2 mt-3">Team :</div>
                                    <div class="flex items-center flex-wrap gap-4">
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">Robert Fox</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">Web Developer</span>
                                            </div>
                                        </div>
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">
                                                    Simon Cowall</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">Ui Tester</span>
                                            </div>
                                        </div>
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">
                                                    Meisha Kerr</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">React Developer</span>
                                            </div>
                                        </div>
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">
                                                    Jessica</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">UX Designer</span>
                                            </div>
                                        </div>
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">
                                                    Amanda B</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">HTML Developer</span>
                                            </div>
                                        </div>
                                        <div class="p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10 flex items-center">
                                            <span class="avatar avatar-sm avatar-rounded me-2"><img
                                                    src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img"></span>
                                            <div class="flex flex-col leading-none">
                                                <span class="mb-1">
                                                    Stathman</span>
                                                <span class="text-[11px] text-textmuted dark:text-textmuted/50">Web Developer</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="xl:col-span-12 col-span-12">
                                <div class="grid grid-cols-12 gap-x-6">
                                    <div class="xl:col-span-4 col-span-12">
                                        <div class="box">
                                            <div class="box-header justify-between">
                                                <div class="box-title">Project Categories</div>
                                                <div class="ti-btn ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                    <i class="ri-add-line align-middle me-1 font-medium"></i>Add More
                                                </div>
                                            </div>
                                            <div class="box-body">
                                                <ul class="ti-list-group">
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center"> <span
                                                                    class="text-primary me-2 text-base"><i
                                                                        class="ri-loop-left-line"></i></span>
                                                                <div class="font-medium">In Progress</div>
                                                            </div>
                                                            <div class="flex items-center"> <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-sm me-2">8 card</span>
                                                                <div class="font-medium">60%</div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center"> <span
                                                                    class="text-secondary me-2 text-base"><i
                                                                        class="ri-error-warning-line"></i></span>
                                                                <div class="font-medium">Need Review</div>
                                                            </div>
                                                            <div class="flex items-center"> <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-sm me-2">5 card</span>
                                                                <div class="font-medium">54%</div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center"> <span
                                                                    class="text-success me-2 text-base"><i
                                                                        class="ri-checkbox-circle-line"></i></span>
                                                                <div class="font-medium">Completed</div>
                                                            </div>
                                                            <div class="flex items-center"> <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-sm me-2">7 card</span>
                                                                <div class="font-medium">15%</div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center"> <span
                                                                    class="text-info me-2 text-base"><i
                                                                        class="ri-arrow-left-circle-line"></i></span>
                                                                <div class="font-medium">Backlog</div>
                                                            </div>
                                                            <div class="flex items-center"> <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-sm me-2">12 card</span>
                                                                <div class="font-medium">20%</div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center"> <span
                                                                    class="text-warning me-2 text-base"><i
                                                                        class="ri-arrow-left-circle-line"></i></span>
                                                                <div class="font-medium">Pending</div>
                                                            </div>
                                                            <div class="flex items-center"> <span
                                                                    class="text-textmuted dark:text-textmuted/50 text-sm me-2">10 card</span>
                                                                <div class="font-medium">32%</div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="mt-3 text-center">
                                                    <button type="button" class="ti-btn ti-btn-primary ti-btn-sm btn-wave waves-effect waves-light">View All</button> </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 col-span-12">
                                        <div class="box">
                                            <div class="box-header justify-between">
                                                <div class="box-title">Project Goals</div>
                                                <div class="ti-btn ti-btn-sm ti-btn-light btn-wave"><i
                                                        class="ri-add-line align-middle me-1 font-medium"></i>Add Goal</div>
                                            </div>
                                            <div class="box-body">
                                                <ul class="ti-list-group">
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2">
                                                                <input class="form-check-input form-checked-success" type="checkbox" value="" id="successChecked1" checked>
                                                            </div>
                                                            <div class="font-medium text-sm">Enhance user experience</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><input
                                                                    class="form-check-input form-checked-success"
                                                                    type="checkbox" value="" id="successChecked2"></div>
                                                            <div class="font-medium text-sm">Boost inventory accuracy</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><input
                                                                    class="form-check-input form-checked-success"
                                                                    type="checkbox" value="" id="successChecked3"></div>
                                                            <div class="font-medium text-sm">Reduce manual errors</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><input
                                                                    class="form-check-input form-checked-success"
                                                                    type="checkbox" value="" id="successChecked4"></div>
                                                            <div class="font-medium text-sm">Improve data security</div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center">
                                                            <div class="me-2"><input
                                                                    class="form-check-input form-checked-success"
                                                                    type="checkbox" value="" id="successChecked5"
                                                                    checked></div>
                                                            <div class="font-medium text-sm">Increase operational efficiency
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="my-5 mb-2 text-center">
                                                    <button type="button" class="ti-btn ti-btn-success ti-btn-sm btn-wave my-2">View All</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-header">
                                                <div class="box-title">
                                                    Project Documents
                                                </div>
                                            </div>
                                            <div class="box-body p-0">
                                                <ul class="ti-list-group list-group-flush border-0">
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div class="leading-none">
                                                                <div class="avatar avatar-md bg-light">
                                                                    <div class="avatar avatar-sm svg-primary">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M213.66,66.34l-40-40A8,8,0,0,0,168,24H88A16,16,0,0,0,72,40V56H56A16,16,0,0,0,40,72V216a16,16,0,0,0,16,16H168a16,16,0,0,0,16-16V200h16a16,16,0,0,0,16-16V72A8,8,0,0,0,213.66,66.34ZM136,192H88a8,8,0,0,1,0-16h48a8,8,0,0,1,0,16Zm0-32H88a8,8,0,0,1,0-16h48a8,8,0,0,1,0,16Zm64,24H184V104a8,8,0,0,0-2.34-5.66l-40-40A8,8,0,0,0,136,56H88V40h76.69L200,75.31Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <a href="javascript:void(0);"><span
                                                                        class="block font-medium">Full Project</span></a>
                                                                <span
                                                                    class="block text-textmuted dark:text-textmuted/50 text-xs font-normal">0.45MB</span>
                                                            </div>
                                                            <div class="ti-btn-list flex gap-2">
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave"><i
                                                                        class="ri-edit-line"></i></button>
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave"><i
                                                                        class="ri-delete-bin-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div class="leading-none">
                                                                <div class="avatar avatar-md bg-light">
                                                                    <div class="avatar avatar-sm svg-secondary">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M245,110.64A16,16,0,0,0,232,104H216V88a16,16,0,0,0-16-16H130.67L102.94,51.2a16.14,16.14,0,0,0-9.6-3.2H40A16,16,0,0,0,24,64V208h0a8,8,0,0,0,8,8H211.1a8,8,0,0,0,7.59-5.47l28.49-85.47A16.05,16.05,0,0,0,245,110.64ZM93.34,64,123.2,86.4A8,8,0,0,0,128,88h72v16H69.77a16,16,0,0,0-15.18,10.94L40,158.7V64Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <a href="javascript:void(0);"><span
                                                                        class="block font-medium">assets.doc</span></a>
                                                                <span
                                                                    class="block text-textmuted dark:text-textmuted/50 text-xs font-normal">0.99MB</span>
                                                            </div>
                                                            <div class="ti-btn-list flex gap-2">
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave"><i
                                                                        class="ri-edit-line"></i></button>
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave"><i
                                                                        class="ri-delete-bin-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div class="leading-none">
                                                                <div class="avatar avatar-md bg-light">
                                                                    <div class="avatar avatar-sm svg-success"> <svg
                                                                            xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M216,40H72A16,16,0,0,0,56,56V72H40A16,16,0,0,0,24,88V200a16,16,0,0,0,16,16H184a16,16,0,0,0,16-16V184h16a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM172,72a12,12,0,1,1-12,12A12,12,0,0,1,172,72Zm12,128H40V88H56v80a16,16,0,0,0,16,16H184Zm32-32H72V120.69l30.34-30.35a8,8,0,0,1,11.32,0L163.31,140,189,114.34a8,8,0,0,1,11.31,0L216,130.07V168Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <a href="javascript:void(0);"><span
                                                                        class="block font-medium">image-1.png</span></a>
                                                                <span
                                                                    class="block text-textmuted dark:text-textmuted/50 text-xs font-normal">245KB</span>
                                                            </div>
                                                            <div class="ti-btn-list flex gap-2">
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave"><i
                                                                        class="ri-edit-line"></i></button>
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave"><i
                                                                        class="ri-delete-bin-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div class="leading-none">
                                                                <div class="avatar avatar-md bg-light">
                                                                    <div class="avatar avatar-sm svg-info">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M213.66,82.34l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H92a4,4,0,0,0,4-4V208H88.27A8.17,8.17,0,0,1,80,200.53,8,8,0,0,1,88,192h8V176H88.27A8.17,8.17,0,0,1,80,168.53,8,8,0,0,1,88,160h8V144H88.27A8.17,8.17,0,0,1,80,136.53,8,8,0,0,1,88,128h8v-7.73a8.18,8.18,0,0,1,7.47-8.25,8,8,0,0,1,8.53,8v8h7.73a8.17,8.17,0,0,1,8.25,7.47,8,8,0,0,1-8,8.53h-8v16h7.73a8.17,8.17,0,0,1,8.25,7.47,8,8,0,0,1-8,8.53h-8v16h7.73a8.17,8.17,0,0,1,8.25,7.47,8,8,0,0,1-8,8.53h-8v20a4,4,0,0,0,4,4h84a16,16,0,0,0,16-16V88A8,8,0,0,0,213.66,82.34ZM152,88V44l44,44Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <a href="javascript:void(0);"><span
                                                                        class="block font-medium">documentation.zip</span></a>
                                                                <span class="block text-textmuted dark:text-textmuted/50 text-xs font-normal">2MB</span>
                                                            </div>
                                                            <div class="ti-btn-list flex gap-2">
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave"><i
                                                                        class="ri-edit-line"></i></button>
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave"><i
                                                                        class="ri-delete-bin-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="ti-list-group-item">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div class="leading-none">
                                                                <div class="avatar avatar-md bg-light">
                                                                    <div class="avatar avatar-sm svg-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                            height="32" fill="#000000"
                                                                            viewBox="0 0 256 256">
                                                                            <path
                                                                                d="M44,120H212a4,4,0,0,0,4-4V88a8,8,0,0,0-2.34-5.66l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40v76A4,4,0,0,0,44,120ZM152,44l44,44H152Zm72,108.53a8.18,8.18,0,0,1-8.25,7.47H192v16h15.73a8.17,8.17,0,0,1,8.25,7.47,8,8,0,0,1-8,8.53H192v15.73a8.17,8.17,0,0,1-7.47,8.25,8,8,0,0,1-8.53-8V152a8,8,0,0,1,8-8h32A8,8,0,0,1,224,152.53ZM64,144H48a8,8,0,0,0-8,8v55.73A8.17,8.17,0,0,0,47.47,216,8,8,0,0,0,56,208v-8h7.4c15.24,0,28.14-11.92,28.59-27.15A28,28,0,0,0,64,144Zm-.35,40H56V160h8a12,12,0,0,1,12,13.16A12.25,12.25,0,0,1,63.65,184ZM128,144H112a8,8,0,0,0-8,8v56a8,8,0,0,0,8,8h15.32c19.66,0,36.21-15.48,36.67-35.13A36,36,0,0,0,128,144Zm-.49,56H120V160h8a20,20,0,0,1,20,20.77C147.58,191.59,138.34,200,127.51,200Z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex-auto">
                                                                <a href="javascript:void(0);"><span
                                                                        class="block font-medium">landing.pdf</span></a>
                                                                <span
                                                                    class="block text-textmuted dark:text-textmuted/50 text-xs font-normal">3.46MB</span>
                                                            </div>
                                                            <div class="ti-btn-list flex gap-2">
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave"><i
                                                                        class="ri-edit-line"></i></button>
                                                                <button aria-label="button" type="button"
                                                                    class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave"><i
                                                                        class="ri-delete-bin-line"></i></button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Project Details
                                    </div>
                                    <div>
                                        <button type="button" class="ti-btn ti-btn-light ti-btn-sm btn-wave"><i
                                                class="ri-add-line align-middle me-1 font-medium"></i>Add New</button>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <tbody>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span><i
                                                                class="ri-loop-right-line me-2 text-[15px] leading-none p-1 text-primary bg-primary-transparent rounded-full"></i>Status</span>
                                                    </td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-primary-transparent">Ongoing</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span><i class="ri-group-line text-[15px] leading-none p-1 text-secondary bg-secondary-transparent rounded-full me-2"></i>Assigned</span>
                                                    </td>
                                                    <td>:</td>
                                                    <td>
                                                            <div class="avatar-list-stacked">
                                                                <span class="avatar avatar-sm avatar-rounded"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-custom-class="tooltip-primary"
                                                                    data-bs-original-title="Simon">
                                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                                </span>
                                                                <span class="avatar avatar-sm avatar-rounded"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-custom-class="tooltip-primary"
                                                                    data-bs-original-title="Sasha">
                                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                                </span>
                                                                <span class="avatar avatar-sm avatar-rounded"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-custom-class="tooltip-primary"
                                                                    data-bs-original-title="Anagha">
                                                                    <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img">
                                                                </span>
                                                                <span class="avatar avatar-sm avatar-rounded"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-custom-class="tooltip-primary"
                                                                    data-bs-original-title="Hishen">
                                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                                                </span>
                                                            </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span><i
                                                                class="ri-calendar-line text-[15px] leading-none p-1 text-success bg-success-transparent rounded-full me-2"></i>Timeline</span>
                                                    </td>
                                                    <td>:</td>
                                                    <td>
                                                        <span>22,Dec 2024 - 10,Feb 2024</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span><i class="ri-briefcase-line text-[15px] leading-none p-1 text-info bg-info-transparent rounded-full me-2"></i>Project
                                                            Type</span>
                                                    </td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-secondary-transparent">Dashboard</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <span><i class="ri-user-3-line text-[15px] leading-none p-1 text-warning bg-warning-transparent rounded-full me-2"></i>Project
                                                            Manager</span>
                                                    </td>
                                                    <td>:</td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <div class="me-2 leading-none">
                                                                <span class="avatar avatar-sm avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <span class="block text-sm font-medium">S.K.Jacob</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="border-bottom-0 rounded">
                                                        <span><i class="ri-price-tag-3-line text-[15px] leading-none p-1 text-danger bg-danger-transparent rounded-full me-2"></i>Tags</span>
                                                    </td>
                                                    <td class="border-bottom-0 rounded">:</td>
                                                    <td class="border-bottom-0 rounded">
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">Dashboard</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">Medium</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">Launch</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">SpaceX</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Project Discussions</div>
                                </div>
                                <div class="box-body">
                                    <ul class="list-unstyled profile-timeline">
                                        <li>
                                            <div>
                                                <span
                                                    class="avatar avatar-md bg-primary-transparent avatar-rounded profile-timeline-avatar">
                                                    <span class="avatar avatar-sm bg-primary avatar-rounded"><i class="ri-slideshow-4-line text-base"></i></span>
                                                </span>
                                                <p class="mb-2">
                                                    <span class="font-medium">Project Kick-off Meeting To Ui developers.</span>
                                                    <span class="float-end text-[11px] text-textmuted dark:text-textmuted/50">15,Nov
                                                        2024 - 12:15</span>
                                                </p>
                                                <p class="text-textmuted dark:text-textmuted/50 mb-0">
                                                    Discuss project scope, objectives, timelines and important Design elements.
                                                </p>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span
                                                class="avatar avatar-md bg-secondary-transparent avatar-rounded profile-timeline-avatar">
                                                <span class="avatar avatar-sm bg-secondary avatar-rounded"><i class="ri-file-image-line text-base"></i></span>
                                            </span>
                                                <p class="text-textmuted dark:text-textmuted/50 mb-2">
                                                    <span class="text-dark dark:text-defaulttextcolor/80"><b>Alicia Keys</b> shared a Releted Images of Project.
                                                        </span><span class="float-sm-end text-[11px] text-textmuted dark:text-textmuted/50">21,Dec
                                                        2024 - 15:32</span>
                                                </p>
                                                <div class="p-2 rounded-sm bg-light border  border-defaultborder dark:border-defaultborder/10">
                                                    <div class="grid grid-cols-12 sm:gap-x-4 gap-y-4">
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="box border border-defaultborder dark:border-defaultborder/10 shadow-none mb-0 rounded-sm">
                                                                <div class="box-body">
                                                                    <div class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                        <div class="svg-warning text-warning me-3 bg-light avatar avatar-md border  border-defaultborder dark:border-defaultborder/10">
                                                                        <img src="{{asset('build/assets/images/media/file-manager/3.png')}}" alt="img">
                                                                        </div>
                                                                        <div>
                                                                            <p class="text-sm font-medium mb-1 leading-none">
                                                                                <a href="javascript:void(0);">Zip File</a>
                                                                            </p>
                                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">
                                                                                246 Files
                                                                            </span>
                                                                        </div>
                                                                        <div class="float-end ms-auto">
                                                                            <div class="ti-dropdown hs-dropdown">
                                                                                <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                                </a>
                                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Rename</a></li>
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Hide Folder</a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="xl:col-span-6 col-span-12">
                                                            <div class="box border shadow-none mb-0 border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                                <div class="box-body">
                                                                    <div class="mb-0 folder-svg-container flex flex-wrap items-center">
                                                                        <div class="svg-warning text-warning me-3 bg-light avatar avatar-md border p-1  border-defaultborder dark:border-defaultborder/10">
                                                                        <img src="{{asset('build/assets/images/media/file-manager/1.png')}}" alt="img">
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
                                                                            <div class="ti-dropdown hs-dropdown">
                                                                                <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-2-fill font-semibold text-textmuted dark:text-textmuted/50"></i>
                                                                                </a>
                                                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Delete</a></li>
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Rename</a></li>
                                                                                    <li class="before:!hidden !mb-0 !ps-0"><a class="ti-dropdown-item" href="javascript:void(0);">Hide Folder</a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span
                                                class="avatar avatar-md bg-success-transparent avatar-rounded profile-timeline-avatar">
                                                <span class="avatar avatar-sm bg-success avatar-rounded"><i class="ri-database-2-line text-base"></i></span>
                                            </span>
                                                <p class="mb-1">
                                                The list of technolgies used in this Project.<span
                                                        class="float-end text-[11px] text-textmuted dark:text-textmuted/50">24,Dec 2024 - 14:34</span>
                                                </p>
                                                <p class="text-textmuted dark:text-textmuted/50">Technology id developing rapidly keep up your work.
                                                </p>
                                                    <div class="popular-tags mt-3 gap-2 flex flex-wrap">
                                                        <a href="javascript:void(0);" class="badge border  border-defaultborder dark:border-defaultborder/10 bg-light text-dark dark:text-defaulttextcolor/80 text-xs align-middle"><span class="avatar avatar-sm align-middle me-2 bg-primary-transparent"><i class="ri-html5-line text-base"></i></span>HTML</a>
                                                        <a href="javascript:void(0);" class="badge border  border-defaultborder dark:border-defaultborder/10 bg-light text-dark dark:text-defaulttextcolor/80 text-xs align-middle"><span class="avatar avatar-sm align-middle me-2 bg-secondary-transparent"><i class="ri-css3-line text-base"></i></span>CSS</a>
                                                        <a href="javascript:void(0);" class="badge border  border-defaultborder dark:border-defaultborder/10 bg-light text-dark dark:text-defaulttextcolor/80 text-xs align-middle"><span class="avatar avatar-sm align-middle me-2 bg-success-transparent"><i class="ri-nodejs-line text-base"></i></span>Javascript</a>
                                                    </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span
                                                class="avatar avatar-md bg-info-transparent avatar-rounded profile-timeline-avatar">
                                                <span class="avatar avatar-sm bg-info avatar-rounded"><i class="ri-file-list-3-line text-base"></i></span>
                                            </span>
                                            <p class="mb-2">
                                                <span class="text-dark dark:text-defaulttextcolor/80"><b>
                                                    Meisha Kerr</b> plans for ongoing support, updates.
                                                </span>
                                                <span class="float-end text-[11px] text-textmuted dark:text-textmuted/50">05,Jan
                                                    2024 - 09:17</span>
                                            </p>
                                            <p class="text-textmuted dark:text-textmuted/50 mb-3">
                                                We set up a dedicated team to handle ongoing support and maintenance, with plans to release regular update.
                                            </p>
                                            <p class="text-textmuted dark:text-textmuted/50 mb-0">
                                                Future updates will include support for additional wearable devices.
                                            </p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="box-footer">
                                    <div class="sm:flex items-center leading-none bg-light p-2 rounded-sm">
                                        <div class="sm:me-3 mb-2 sm:mb-0 shrink-0">
                                            <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt=""
                                                class="avatar avatar-md avatar-rounded">
                                        </div>
                                        <div class="flex-auto sm:me-2">
                                            <div class="input-group">
                                                <input type="text" class="form-control !py-2 sm:w-2/4 border-e-0 !border-defaultborder dark:!border-defaultborder/10 shadow-none" placeholder="Post Anything" aria-label="Recipient's username with two button addons">
                                                <button aria-label="button" type="button" class="ti-btn bg-white dark:!bg-bodybg !text-defaulttextcolor dark:!text-defaulttextcolor/80 text-white/40 !border-e-0 !border-defaultborder dark:!border-defaultborder/10 btn-wave waves-effect waves-light"><i class="bi bi-emoji-smile"></i></button>
                                                <button aria-label="button" type="button" class="ti-btn bg-white dark:!bg-bodybg !text-defaulttextcolor dark:!text-defaulttextcolor/80 text-white/40 !border-e-0 !border-defaultborder dark:!border-defaultborder/10  btn-wave waves-effect waves-light"><i class="bi bi-paperclip"></i></button>
                                                <button aria-label="button" type="button" class="ti-btn bg-white dark:!bg-bodybg !text-defaulttextcolor dark:!text-defaulttextcolor/80 text-white/40 !border-e !border-defaultborder dark:!border-defaultborder/10  btn-wave waves-effect waves-light"><i class="bi bi-camera"></i></button>
                                                <button class="ti-btn ti-btn-primary btn-wave waves-effect waves-light" type="button">Post</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
        
        <!-- Dragula JS -->
        <script src="{{asset('build/assets/libs/dragula/dragula.min.js')}}"></script>

        <!--Project Overview JS -->
        @vite('resources/assets/js/project-overview.js')

@endsection
