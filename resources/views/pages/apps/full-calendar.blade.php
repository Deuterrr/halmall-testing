
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                <!-- Start::page-header -->
                <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                    <div>
                        <h1 class="page-title font-medium text-lg mb-2">Full Calendar</h1>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0);">
                                        Apps
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Full Calendar</li>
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
                    <div class="xl:col-span-3 col-span-12">
                        <div class="box">
                        <div class="box-header justify-between">
                            <div class="box-title">All Events</div>
                            <button class="ti-btn bg-primary text-white btn-wave"><i class="ri-add-line align-middle me-1 font-medium inline-block"></i>Create New Event</button>
                        </div>
                        <div class="box-body p-0">
                            <ul id="external-events" class="mb-0 p-4 list-none">
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-primary/10 border-primary/10">
                                    <div class="fc-event-main !text-primary">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-primary-transparent text-primary me-2 align-middle"></i>Calendar Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-secondary/10 border-secondary/10"
                                    data-class="bg-secondary/10">
                                    <div class="fc-event-main !text-secondary">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-secondary-transparent text-secondary me-2 align-middle"></i>Birthday Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-success/10 border-success/10"
                                    data-class="bg-success/10 text-success">
                                    <div class="fc-event-main !text-success">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-success-transparent text-success me-2 align-middle"></i>Holiday Calendar
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-info/10 border-info/10"
                                    data-class="bg-info/10 text-info">
                                    <div class="fc-event-main !text-info">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-info-transparent text-info me-2 align-middle"></i>Office Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-warning/10 border-warning/10"
                                    data-class="bg-warning">
                                    <div class="fc-event-main !text-warning">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-warning-transparent text-warning me-2 align-middle"></i>Other Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-danger/10 border-danger/10"
                                    data-class="bg-danger">
                                    <div class="fc-event-main !text-danger">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-danger-transparent text-danger me-2 align-middle"></i>Festival Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-tealmain/10 border-tealmain/10"
                                    data-class="bg-tealmain">
                                    <div class="fc-event-main !text-tealmain">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-teal-transparent text-teal me-2 align-middle"></i>Timeline Events
                                    </div>
                                </li>
                                <li class="fc-event fc-h-event fc-daygrid-event fc-daygriblock-event mb-1 bg-pinkmain/10 border-pinkmain/10"
                                    data-class="bg-pinkmain">
                                    <div class="fc-event-main !text-pinkmain">
                                    <i class="ri-circle-fill p-1 leading-none text-[7px] rounded-full bg-pink-transparent text-pink me-2 align-middle"></i>Others Events
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="box">
                        <div class="box-header justify-between">
                            <div class="box-title">Activity</div>
                            <button class="ti-btn ti-btn-soft-primary ti-btn-sm btn-wave">View All <i class="ri-arrow-right-line"></i></button>
                        </div>
                        <div class="box-body p-0">
                            <div class="table-responsive">
                                <table class="ti-custom-table text-nowrap">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="flex items-start gap-2">
                                                    <div>
                                                        <span class="avatar avatar-md avatar-rounded bg-primary-transparent">
                                                            <i class="ri-group-line text-lg"></i> 
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold mb-1">Monday, Jan 1,2024</span>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Meeting with a client...</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">12:00PM - 1:00PM</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-start gap-2">
                                                    <div>
                                                        <span class="avatar avatar-md avatar-rounded bg-secondary-transparent">
                                                        <i class="ri-gift-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold mb-1">Thursday, Dec 29,2022</span>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Attend A party to..</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">09:30PM - 12:50PM</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-start gap-2">
                                                    <div>
                                                        <span class="avatar avatar-md avatar-rounded bg-success-transparent">
                                                            <i class="ri-briefcase-2-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold mb-1">Wednesday, Jan 3,2024</span>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50">WOrk taget for new ...</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">1:00PM - 2:30PM</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-start gap-2">
                                                    <div>
                                                        <span class="avatar avatar-md avatar-rounded bg-info-transparent">
                                                            <i class="ri-movie-2-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold mb-1">Friday, Jan 20,2024</span>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Watch new movie with..</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">2:30PM - 6:30PM</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">
                                                <div class="flex items-start gap-2">
                                                    <div>
                                                        <span class="avatar avatar-md avatar-rounded bg-warning-transparent">
                                                        <i class="ri-money-rupee-circle-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold mb-1">Saturday, Jan 07,2024</span>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Last day to pay the...</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">8:30AM - 9:00AM</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                        <td>
                                            <div class="flex items-start gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-danger-transparent">
                                                        <i class="ri-stethoscope-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="block font-semibold mb-1">Sunday, Jul 08,2024</span>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Denstist Appointment...</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">9:40AM - 1:30PM</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border-bottom-0 rounded">
                                            <div class="flex items-start gap-2">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-teal-transparent">
                                                        <i class="ri-parent-line text-lg"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="block font-semibold mb-1">Thursday, Jan 15,2024</span>
                                                    <span class="block text-[13px] text-textmuted dark:text-textmuted/50">Go to Park with family...</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="border-bottom-0 text-end rounded">
                                            <div>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 mb-1">12:10PM - 3:40PM</span>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>  
                                </table>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="xl:col-span-9 col-span-12">
                        <div class="box">
                          <div class="box-header">
                              <div class="box-title">Full Calendar</div>
                          </div>
                          <div class="box-body">
                              <div id='calendar2'></div>
                          </div>
                      </div>
                    </div>
                </div>
                <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Moment JS -->
        <script src="{{asset('build/assets/libs/moment/min/moment.min.js')}}"></script>

        <!-- Fullcalendar JS -->
        <script src="{{asset('build/assets/libs/fullcalendar/index.global.min.js')}}"></script>
        @vite('resources/assets/js/fullcalendar.js')

@endsection
