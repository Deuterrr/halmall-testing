
@extends('layouts.master')

@section('styles')

        <!-- GLightbox CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between flex-wrap gap-2 page-header-breadcrumb">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Chat</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Chat</li>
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

                    <div class="main-chart-wrapper lg:gap-2 gap-0 mb-2 lg:flex">
                        <div class="chat-info border border-defaultborder dark:border-defaultborder/10">
                            <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <span class="text-sm font-medium">Online</span>
                                    <a href="javascript:void(0);" class="text-primary underline">View All<i
                                            class="ri-arrow-right-line ms-1"></i></a>
                                </div>
                                <div class="flex gap-2 mt-2 flex-wrap">
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                    </span>
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img">
                                    </span>
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                    </span>
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                    </span>
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img">
                                    </span>
                                    <span
                                        class="avatar avatar-md avatar-rounded p-1 bg-light border border-primary/25">
                                        <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img"   >
                                    </span>
                                    <span class="avatar avatar-md avatar-rounded bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                        +5
                                    </span>
                                </div>
                            </div>
                            <div class="chat-search p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                <div class="input-group"> <input type="text" class="form-control !bg-light dark:!bg-light border-0"
                                        placeholder="Search Chat" aria-describedby="button-addon8"> <button
                                        aria-label="button" class="ti-btn ti-btn-light" type="button" id="button-addon8"><i
                                            class="ri-search-line text-textmuted dark:text-textmuted/50"></i></button> </div>
                            </div>
                            <nav class="flex space-x-2 rtl:space-x-reverse p-4 flex-wrap sm:flex-nowrap" aria-label="Tabs" role="tablist">
                                <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.35rem] px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white active w-full" data-hs-tab="#users-tab-pane">
                                    FRIENDS
                                </button>
                                <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.35rem] px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white w-full" data-hs-tab="#groups-tab-pane">
                                    GROUPS
                                </button>
                                <button type="button" class="hs-tab-active:bg-primary justify-center hs-tab-active:text-white py-[0.35rem] px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white w-full" data-hs-tab="#contacts-tab-pane">
                                    CONTACTS
                                </button>
                            </nav>
                            <div class="">
                                <div id="users-tab-pane" class="chat-users-tab p-4 pt-0" role="tabpanel">
                                    <ul class="list-unstyled border rounded-sm border-defaultborder dark:border-defaultborder/10 mb-0 chat-users-tab" id="chat-msg-scroll">
                                        <li class="pb-0">
                                            <p class="text-textmuted dark:text-textmuted/50 text-[11px] font-medium mb-2 op-7">ACTIVE CHATS</p>
                                        </li>
                                        <li class="checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'JaneDoe','5','online')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            JaneDoe <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">1:32PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate"> Hi there! How's your day
                                                                going? &#128522;</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-msg-unread checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'AlexJohnson','2','online')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            AlexJohnson <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">12:24PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0 chat-msg-typing ">
                                                            <span class="chat-msg truncate">Typing...</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                            <span class="badge bg-primary rounded-full float-end">2</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'SarahDavis','10','online')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            SarahDavis <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">1:16PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Hey! It's going well,
                                                                thanks! How about you? &#9749;</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="checkforactive active">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'DavidMiller','8','online')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            DavidMiller <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">12:45PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Hey, have you seen any good
                                                                movies lately?</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="pb-0">
                                            <p class="text-textmuted dark:text-textmuted/50 text-[11px] font-medium mb-2 op-7">ALL CHATS</p>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'LiamNelson','11','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            LiamNelson <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">11:54AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Do you have any exciting
                                                                plans for the weekend? &#127916;</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'OliviaMartin','3','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            OliviaMartin <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">9:45AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Work is dragging...</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'JacksonLewis','6','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            JacksonLewis <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">8:31AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">I'm thinking of checking
                                                                out a new restaurant. </span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'HenryPhillips','4','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            HenryPhillips <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">7:23AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Weekend plans?</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'IsabellaKing','13','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            IsabellaKing <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">10:22AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Hey, I'm thinking of
                                                                starting a new hobby. Any suggestions?</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);"
                                                onclick="changeTheInfo(this,'SophiaWalker','15','offline')">
                                                <div class="flex items-top">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            SophiaWalker <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">9:10AM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate">Got any Netflix
                                                                recommendations? </span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div id="groups-tab-pane" class="hidden chat-groups-tab p-4 pt-0" role="tabpanel">
                                    <ul class="list-unstyled border rounded-sm border-defaultborder dark:border-defaultborder/10 !mb-0">
                                        <li class="pb-0">
                                            <p class="text-textmuted dark:text-textmuted/50 text-[11px] font-medium mb-1 op-7">MY CHAT GROUPS</p>
                                        </li>
                                        <li>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="!mb-0">1) Workplace Wizards</p>
                                                    <p class="!mb-0"><span class="badge bg-success-transparent">4
                                                            Online</span></p>
                                                </div>
                                                <div class="avatar-list-stacked my-auto">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="img">
                                                    </span>
                                                    <a class="avatar avatar-sm bg-primary text-fixed-white avatar-rounded"
                                                        href="javascript:void(0);">
                                                        +19
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="!mb-0">2) ProgrammingPioneers </p>
                                                    <p class="!mb-0"><span class="badge bg-secondary-transparent">32
                                                            Online</span></p>
                                                </div>
                                                <div class="avatar-list-stacked my-auto">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="img">
                                                    </span>
                                                    <a class="avatar avatar-sm bg-primary text-fixed-white avatar-rounded"
                                                        href="javascript:void(0);">
                                                        +123
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="!mb-0">3) GoodTimesGroup</p>
                                                    <p class="!mb-0"><span class="badge bg-warning-transparent">3
                                                            Online</span></p>
                                                </div>
                                                <div class="avatar-list-stacked my-auto">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="img">
                                                    </span>
                                                    <a class="avatar avatar-sm bg-primary text-fixed-white avatar-rounded"
                                                        href="javascript:void(0);">
                                                        +15
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="!mb-0">4) The Hangout Haven</p>
                                                    <p class="!mb-0"><span class="badge bg-danger-transparent">5
                                                            Online</span></p>
                                                </div>
                                                <div class="avatar-list-stacked my-auto">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="img">
                                                    </span>
                                                    <a class="avatar avatar-sm bg-primary text-fixed-white avatar-rounded"
                                                        href="javascript:void(0);">
                                                        +28
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="!mb-0">5) The Family Room</p>
                                                    <p class="!mb-0"><span class="badge bg-light text-dark dark:text-defaulttextcolor/80">0 Online</span>
                                                    </p>
                                                </div>
                                                <div class="avatar-list-stacked my-auto">
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="img">
                                                    </span>
                                                    <span class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="img">
                                                    </span>
                                                    <a class="avatar avatar-sm bg-primary text-fixed-white avatar-rounded"
                                                        href="javascript:void(0);">
                                                        +53
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="pb-0">
                                            <p class="text-textmuted dark:text-textmuted/50 text-[11px] font-medium mb-1 op-7">GROUP CHATS</p>
                                        </li>
                                        <li class="checkforactive">
                                            <a href="javascript:void(0);" onclick="changeTheInfo(this,'BookLoversUnited &#128525;','17','online')">
                                                <div class="flex items-top flex-wrap">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/17.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            BookLoversUnited &#128525; <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">12:24PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0 chat-msg-typing ">
                                                            <span class="chat-msg truncate">Hira Typing...</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                            <span
                                                                class="badge bg-success-transparent rounded-circle float-end">2</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-msg-unread checkforactive">
                                            <a href="javascript:void(0);" onclick="changeTheInfo(this,'TogetherForever','18','online')">
                                                <div class="flex items-top  flex-wrap">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/18.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            TogetherForever <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">1:16PM</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span class="chat-msg truncate"><span
                                                                    class="group-indivudial">Rams:</span>Happy to be part of
                                                                this group</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);" onclick="changeTheInfo(this,'The Idea Exchange Hub &#128526;','19','offline')">
                                                <div class="flex items-top  flex-wrap">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/19.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            The Idea Exchange Hub &#128526; <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">3 days
                                                                ago</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span
                                                                class="chat-msg truncate text-textmuted dark:text-textmuted/50">Simon,Melissa,Amanda,Patrick,Siddique</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);" onclick="changeTheInfo(this,'TechieTribe','20','offline')">
                                                <div class="flex items-top flex-wrap">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/20.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            TechieTribe <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">5 days
                                                                ago</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span
                                                                class="chat-msg truncate">Kamalan,Subha,Ambrose,Kiara,Jackson</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="chat-inactive checkforactive">
                                            <a href="javascript:void(0);" onclick="changeTheInfo(this,'The Chill Squad','21','offline')">
                                                <div class="flex items-top flex-wrap">
                                                    <div class="me-1 leading-none">
                                                        <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                            <img src="{{asset('build/assets/images/faces/21.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <p class="!mb-0 font-medium">
                                                            The Chill Squad <span
                                                                class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">12 days
                                                                ago</span>
                                                        </p>
                                                        <p class="text-[13px] !mb-0">
                                                            <span
                                                                class="chat-msg truncate">Subman,Rajen,Kairo,Dibasha,Alexa</span>
                                                            <span class="chat-read-icon float-end align-middle"><i
                                                                    class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div id="contacts-tab-pane" class="hidden chat-contacts-tab p-4 pt-0" role="tabpanel">
                                    <div class="chat-contacts-tab1">
                                        <ul class="list-unstyled border rounded-sm  border-defaultborder dark:border-defaultborder/10 mb-0 chat-contacts-tab">
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">A</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            AmandaClark
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">B</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            BenjaminAdams
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">C</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            ChloeHarris
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">D</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm bg-primary">
                                                            DS
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            DanielLewis
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">E</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            DavidMiller
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">J</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            JohnSmith
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">L</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm bg-primary">
                                                            LP
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            LauraWilson
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            LiamNelson
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">N</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            Noah Russell
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="text-dark font-semibold dark:text-defaulttextcolor/80">W</span>
                                            </li>
                                            <li>
                                                <div class="flex items-center gap-4">
                                                    <div class="leading-none">
                                                        <span class="avatar avatar-rounded avatar-sm">
                                                            <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                        </span>
                                                    </div>
                                                    <div class="flex-auto">
                                                        <span class="block font-semibold">
                                                            Wyatt Thompson
                                                        </span>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown  [--placement:bottom-right] rtl:[--placement:bottom-left]">
                                                        <a aria-label="anchor" href="javascript:void(0);"
                                                            data-bs-toggle="dropdown"
                                                            class="ti-btn ti-btn-icon ti-btn-sm ti-btn-outline-light ti-dropdown-toggle hs-dropdown-toggle">
                                                            <i class="ri-more-2-fill"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-message-2-line me-2"></i>Chat</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-phone-line me-2"></i>Audio Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-live-line me-2"></i>Video Call</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-edit-line me-2"></i>Edit</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-spam-2-line me-2"></i>Block</a></li>
                                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                                        class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                                    </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="main-chat-area border border-defaultborder dark:border-defaultborder/10">
                            <div class="flex items-center main-chat-head flex-wrap">
                                <div class="me-2 leading-none">
                                    <span class="avatar avatar-md online avatar-rounded chatstatusperson">
                                        <img class="chatimageperson" src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img">
                                    </span>
                                </div>
                                <div class="flex-auto">
                                    <p class="!mb-0 font-medium text-sm leading-none">
                                        <a href="javascript:void(0);" data-bs-toggle="offcanvas"
                                            data-hs-overlay="#offcanvasRight" aria-controls="offcanvasRight"
                                            class="chatnameperson responsive-userinfo-open">Aria Robinson</a>
                                    </p>
                                    <p class="text-textmuted dark:text-textmuted/50 !mb-0 chatpersonstatus">online</p>
                                </div>
                                <div class="flex flex-wrap rightIcons">
                                    <button aria-label="button" type="button"
                                        class="ti-btn ti-btn-soft-primary !ms-2 !my-0 ti-btn-sm ti-btn-icon">
                                        <i class="ti ti-phone"></i>
                                    </button>
                                    <button aria-label="button" type="button"
                                        class="ti-btn ti-btn-soft-secondary !ms-2 !my-0 ti-btn-sm ti-btn-icon">
                                        <i class="ti ti-video"></i>
                                    </button>
                                    <button aria-label="button" type="button"
                                        class="ti-btn ti-btn-outline-light !ms-2 !my-0 responsive-userinfo-open ti-btn-sm ti-btn-icon">
                                        <i class="ti ti-user-circle" id="responsive-chat-close"></i>
                                    </button>
                                    <div class="ti-dropdown hs-dropdown !ms-2">
                                        <button aria-label="button"
                                            class="ti-btn ti-btn-soft-success my-1 btn-wave waves-light ti-btn-sm ti-btn-icon !mb-0 ti-dropdown-toggle hs-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                        class="ri-user-3-line me-1"></i>Profile</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                        class="ri-format-clear me-1"></i>Clear Chat</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                        class="ri-user-unfollow-line me-1"></i>Delete User</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                        class="ri-user-forbid-line me-1"></i>Block User</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);"><i
                                                        class="ri-error-warning-line me-1"></i>Report</a></li>
                                        </ul>
                                    </div>
                                    <button aria-label="button" type="button"
                                        class="ti-btn ti-btn-icon ti-btn-outline-light my-1 !ms-2 responsive-chat-close ti-btn-sm">
                                        <i class="ri-close-line"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 pt-0">
                                <div class="chat-content border p-4 bg-light rounded-sm  border-defaultborder dark:border-defaultborder/10" id="main-chat-content">
                                    <div class="chat-content-background">
                                        <img src="{{asset('build/assets/images/media/svg/pattern-1.svg')}}" alt=""> 
                                    </div>
                                    <ul class="list-unstyled">
                                        <li class="chat-day-label">
                                            <span>Today</span>
                                        </li>
                                        <li class="chat-item-start">
                                            <div class="chat-list-inner">
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded chatstatusperson">
                                                        <img class="chatimageperson" src="{{asset('build/assets/images/faces/8.jpg')}}"
                                                            alt="img">
                                                    </span>
                                                </div>
                                                <div class="ms-3">
                                                    <span class="chatting-user-info">
                                                        <span class="chatnameperson">Aria Robinson</span> <span
                                                            class="msg-sent-time">11:48 PM</span>
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">Hey there! &#128522; How's it going?</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-end">
                                            <div class="chat-list-inner">
                                                <div class="me-3">
                                                    <span class="chatting-user-info">
                                                        <span class="msg-sent-time"><span
                                                                class="chat-read-mark align-middle inline-flex"><i
                                                                    class="ri-check-double-line"></i></span>11:50PM</span>
                                                        You
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">Hey! I'm good, thanks. Just finished some work.
                                                                How about you?</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="img">
                                                    </span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-start">
                                            <div class="chat-list-inner">
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded chatstatusperson">
                                                        <img class="chatimageperson" src="{{asset('build/assets/images/faces/8.jpg')}}"
                                                            alt="img">
                                                    </span>
                                                </div>
                                                <div class="ms-3">
                                                    <span class="chatting-user-info">
                                                        <span class="chatnameperson">Aria Robinson</span> <span
                                                            class="msg-sent-time">11:51 PM</span>
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">Not too bad, just chilling. Have any exciting
                                                                plans for the weekend?</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-end">
                                            <div class="chat-list-inner">
                                                <div class="me-3">
                                                    <span class="chatting-user-info">
                                                        <span class="msg-sent-time"><span
                                                                class="chat-read-mark align-middle inline-flex"><i
                                                                    class="ri-check-double-line"></i></span>11:52 PM</span>
                                                        You
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">Not really, just relaxing. Maybe catch up on
                                                                some movies. You?</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="img">
                                                    </span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-start">
                                            <div class="chat-list-inner">
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded chatstatusperson">
                                                        <img class="chatimageperson" src="{{asset('build/assets/images/faces/8.jpg')}}"
                                                            alt="img">
                                                    </span>
                                                </div>
                                                <div class="ms-3">
                                                    <span class="chatting-user-info">
                                                        <span class="chatnameperson">Aria Robinson</span> <span
                                                            class="msg-sent-time">11:55 PM</span>
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">Same here. Thinking of trying out that new cafe
                                                                downtown. Heard they have amazing coffee.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-end">
                                            <div class="chat-list-inner">
                                                <div class="me-3">
                                                    <span class="chatting-user-info">
                                                        <span class="msg-sent-time"><span
                                                                class="chat-read-mark align-middle inline-flex"><i
                                                                    class="ri-check-double-line"></i></span>11:52 PM</span>
                                                        You
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div class="">
                                                            <p class="!mb-0">Oh, nice! Let me know how it is. I might check
                                                                it out too.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded">
                                                        <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="img">
                                                    </span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="chat-item-start">
                                            <div class="chat-list-inner">
                                                <div class="chat-user-profile">
                                                    <span class="avatar avatar-md online avatar-rounded">
                                                        <img class="chatimageperson" src="{{asset('build/assets/images/faces/8.jpg')}}"
                                                            alt="img">
                                                    </span>
                                                </div>
                                                <div class="ms-3">
                                                    <span class="chatting-user-info chatnameperson">
                                                        Aria Robinson <span class="msg-sent-time">11:45 PM</span>
                                                    </span>
                                                    <div class="main-chat-msg">
                                                        <div>
                                                            <p class="!mb-0">No spoilers, promise! Enjoy the binge-watching
                                                                session. &#128516;</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="chat-footer">
                                <a aria-label="anchor" class="ti-btn ti-btn-icon me-2 ti-btn-success emoji-picker"
                                    href="javascript:void(0)">
                                    <i class="ri-emotion-line"></i>
                                </a>
                                <input class="form-control chat-message-space !py-2" placeholder="Type your message here..."
                                    type="text">
                                <a aria-label="anchor" class="ti-btn ti-btn-primary ms-2 ti-btn-icon btn-send"
                                    href="javascript:void(0)">
                                    <i class="ri-send-plane-2-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Start::chat user details offcanvas -->
                    <div class="hs-overlay hidden ti-offcanvas ti-offcanvas-right" id="offcanvasRight">
                        <div class="ti-offcanvas-body">
                        <button type="button"
                            class="ti-btn  btn-wave flex-shrink-0 p-0 transition-none text-gray-500 hover:text-gray-700 focus:ring-gray-400 focus:ring-offset-white text-textmuted dark:text-textmuted dark:text-textmuted/50/50 dark:hover:text-white/80 dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                            data-hs-overlay="#offcanvasRight">
                            <span class="sr-only">Close modal</span>
                            <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z"
                                    fill="currentColor"></path>
                            </svg>
                        </button>
                        <div class="chat-user-details" id="chat-user-details">
                            <div class="text-center mb-5">
                                <span class="avatar avatar-rounded online avatar-xxl me-2 mb-3 chatstatusperson">
                                    <img class="chatimageperson" src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                </span>
                                <p class="!mb-1 text-[15px] font-medium text-dark dark:!text-defaulttextcolor/80 leading-none chatnameperson">Amelia Turner</p>
                                <p class="text-[13px] text-textmuted dark:!text-textmuted/50"><span class="chatnameperson">emaileyjackson2134</span>@gmail.com</p>
                                <p class="text-center !mb-0">
                                    <button type="button" aria-label="button"
                                        class="ti-btn ti-btn-icon rounded-full ti-btn-soft-primary btn-wave"><i
                                            class="ri-phone-line"></i></button>
                                    <button type="button" aria-label="button"
                                        class="ti-btn ti-btn-icon rounded-full ti-btn-soft-secondary ms-2 btn-wave"><i
                                            class="ri-video-add-line"></i></button>
                                    <button type="button" aria-label="button"
                                        class="ti-btn ti-btn-icon rounded-full ti-btn-soft-success ms-2 btn-wave"><i
                                            class="ri-chat-1-line"></i></button>
                                </p>
                            </div>
                            <div class="mb-4">
                                <div class="font-medium mb-4">Shared Files
                                    <span class="badge bg-secondary rounded-full ms-1">04</span>
                                    <span class="float-end text-[11px]"><a href="javascript:void(0);" class="text-[13px] text-textmuted dark:text-textmuted/50"> View
                                            All<i class="ti ti-arrow-narrow-right ms-1"></i> </a></span>
                                </div>
                                <ul class="shared-files ti-list-group list-unstyled">
                                    <li class="ti-list-group-item">
                                        <div class="flex items-center">
                                            <div class="me-2 bg-primary-transparent rounded">
                                                <span class="shared-file-icon">
                                                    <i class="ti ti-file-text text-primary"></i>
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <p class="text-sm font-medium !mb-0">Project Details.pdf</p>
                                                <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[11px]">24,Oct 2024 - 14:24PM</p>
                                            </div>
                                            <div class="text-lg">
                                                <a aria-label="anchor" href="javascript:void(0)"><i
                                                        class="ri-download-2-line text-textmuted dark:text-textmuted/50"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ti-list-group-item">
                                        <div class="flex items-center">
                                            <div class="me-2 bg-secondary-transparent rounded">
                                                <span class="shared-file-icon">
                                                    <i class="ri-image-line text-secondary"></i>
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <p class="text-sm font-medium !mb-0">Img_02.Jpg</p>
                                                <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[11px]">22,Oct 2024 - 10:19AM</p>
                                            </div>
                                            <div class="text-lg">
                                                <a aria-label="anchor" href="javascript:void(0)"><i
                                                        class="ri-download-2-line text-textmuted dark:text-textmuted/50"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ti-list-group-item">
                                        <div class="flex items-center">
                                            <div class="me-2 bg-success-transparent rounded">
                                                <span class="shared-file-icon">
                                                    <i class="ri-image-line text-success"></i>
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <p class="text-sm font-medium !mb-0">Img_15.Jpg</p>
                                                <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[11px]">22,Oct 2024 - 10:18AM</p>
                                            </div>
                                            <div class="text-lg">
                                                <a aria-label="anchor" href="javascript:void(0)"><i
                                                        class="ri-download-2-line text-textmuted dark:text-textmuted/50"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ti-list-group-item">
                                        <div class="flex items-center">
                                            <div class="me-2 bg-info-transparent rounded">
                                                <span class="shared-file-icon">
                                                    <i class="ri-video-line text-info"></i>
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <p class="text-sm font-medium !mb-0">Video_15_02_2022.MP4</p>
                                                <p class="!mb-0 text-textmuted dark:text-textmuted/50 text-[11px]">22,Oct 2024 - 10:18AM</p>
                                            </div>
                                            <div class="text-lg">
                                                <a aria-label="anchor" href="javascript:void(0)"><i class="ri-download-2-line text-textmuted dark:text-textmuted/50"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="mb-0">
                                <div class="font-medium mb-4">Photos &amp; Media
                                    <span class="badge bg-primary-transparent rounded-circle ms-1">22</span>
                                    <span class="float-end text-[11px]"><a href="javascript:void(0);" class="text-[13px] text-textmuted dark:text-textmuted/50"> View
                                            All<i class="ti ti-arrow-narrow-right ms-1"></i> </a></span>
                                </div>
                                <div class="grid grid-cols-12 gap-x-6 gap-y-3">
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-40.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-40.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-41.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-41.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-42.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-42.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-43.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-43.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-44.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-44.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-45.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-45.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-46.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-46.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-60.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-60.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                    <div class="lg:col-span-4 md:col-span-4 sm:col-span-6 col-span-12">
                                        <a href="{{asset('build/assets/images/media/media-61.jpg')}}" class="glightbox box mb-0"
                                            data-gallery="gallery1">
                                            <img src="{{asset('build/assets/images/media/media-61.jpg')}}" alt="image">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <!-- End::chat user details offcanvas -->

@endsection

@section('scripts')

        <!-- Emojji Picker JS -->
        <script src="{{asset('build/assets/libs/fg-emoji-picker/fgEmojiPicker.js')}}"></script>

        <!-- Gallery JS -->
        <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

        <!-- Chat JS -->
        @vite('resources/assets/js/chat.js')

@endsection
