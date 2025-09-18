
@extends('layouts.master')

@section('styles')

        <!-- FlatPickr CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">

        <link rel="stylesheet" href="{{asset('build/assets/libs/dragula/dragula.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Deals</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">CRM</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Deals</li>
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
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <div class="flex items-center flex-wrap gap-2 justify-between">
                                        <div class="flex items-center">
                                            <span class="font-medium text-base me-1">Deals</span><span class="badge bg-light text-dark dark:text-defaulttextcolor/80 align-middle">16</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" class="ti-btn ti-btn-primary ti-btn-sm" data-hs-overlay="#create-contact"><i class="ri-add-line me-1 font-medium align-middle"></i>New Deal</button>
                                            <button type="button" class="ti-btn ti-btn-soft-success ti-btn-sm">Export As CSV</button>
                                            <div class="ti-dropdown hs-dropdown">
                                                <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm btn-wave waves-effect waves-light ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                </a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Newest</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Date Added</a></li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">A - Z</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box lead-discovered">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px] text-dark dark:text-defaulttextcolor/80"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-primary-transparent text-primary me-2 align-middle"></i>Discovered</div>
                                        </div>
                                        <div class="">
                                            <span class="text-primary font-semibold text-sm ms-4">$25,238</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box lead-qualified">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px]"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-secondary-transparent text-secondary me-2 align-middle"></i>Qualified</div>
                                        </div>
                                        <div class="">
                                            <span class="text-warning font-semibold text-sm ms-4">$32,453</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box contact-initiated">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px]"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-success-transparent text-success me-2 align-middle"></i>Initiated</div>
                                        </div>
                                        <div  class="">
                                            <span class="text-success font-semibold text-sm ms-4">$13,756</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box need-identified">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px]"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-info-transparent text-info me-2 align-middle"></i>Identified</div>
                                        </div>
                                        <div class="">
                                            <span class="text-info font-semibold text-sm ms-4">$47,093</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box negotiation">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px]"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-danger-transparent text-danger me-2 align-middle"></i>Negotiation</div>
                                        </div>
                                        <div class="">
                                            <span class="text-danger font-semibold text-sm ms-4">$26,146</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 md:col-span-4 col-span-12">
                            <div class="box deal-finalized">
                                <div class="box-body p-2">
                                    <div class="flex items-top flex-wrap justify-between p-3 rounded-sm main-card">
                                        <div>
                                            <div class="font-medium text-[15px]"><i class="ri-circle-fill p-1 leading-none text-[7px] rounded-sm bg-warning-transparent text-warning me-2 align-middle"></i>Finalized</div>
                                        </div>
                                        <div class="">
                                            <span class="text-warning font-semibold text-sm ms-4">$1,74,679</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <!-- Start::row-3 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-2 col-span-12" id="leads-discovered">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Service Upgrade</span>
                                                <a href="javascript:void(0);" class="company-name">Wcsrm Software</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$12,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>21,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Product Demo</span>
                                                <a href="javascript:void(0);" class="company-name">Acme Corporation LTD</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$50,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>18,Apr 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Website Redesign</span>
                                                <a href="javascript:void(0);" class="company-name">Embark Technologies</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$20,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>12,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Consulting Services</span>
                                                <a href="javascript:void(0);" class="company-name">Adam Johnson</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$10,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>29,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 col-span-12" id="leads-qualified">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Event Sponsorship</span>
                                                <a href="javascript:void(0);" class="company-name">Initech Info</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$10,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>21,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Sales Training</span>
                                                <a href="javascript:void(0);" class="company-name">Soylent Corp</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$6,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>10,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Content Creation</span>
                                                <a href="javascript:void(0);" class="company-name">Hooli Technologies</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$3,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>25,Aug 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 col-span-12" id="contact-initiated">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">E-commerce Integration</span>
                                                <a href="javascript:void(0);" class="company-name">Spice Infotech</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$12,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>15,Sep 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Ad Campaign</span>
                                                <a href="javascript:void(0);" class="company-name">Umbrella Corp</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$5,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>17,Jun 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 col-span-12" id="needs-identified">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Webinar Series</span>
                                                <a href="javascript:void(0);" class="company-name">Massive Dynamic</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$9,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>16,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">SEO Audit</span>
                                                <a href="javascript:void(0);" class="company-name">Logitech ecostics</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$3,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>16,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Loyalty Program</span>
                                                <a href="javascript:void(0);" class="company-name">Globex Corp</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$12,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>26,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">CRM Integration</span>
                                                <a href="javascript:void(0);" class="company-name">CrystalClear Consulting</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$10,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>14,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 col-span-12" id="negotiation">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/16.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Media Analytics</span>
                                                <a href="javascript:void(0);" class="company-name">GlobalConnect</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$9,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>18,Mar 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/21.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Lead Nurturing Strategy</span>
                                                <a href="javascript:void(0);" class="company-name">AlphaTech Solutions</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$4,000</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>16,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Website Maintenance</span>
                                                <a href="javascript:void(0);" class="company-name">RedRock Industries</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$7,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>30,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Newsletter Campaign</span>
                                                <a href="javascript:void(0);" class="company-name">CoreTech Solutions</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$2,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>12,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Graphic Design</span>
                                                <a href="javascript:void(0);" class="company-name">TechPro Services</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$5,500</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>10,Jul 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-2 col-span-12" id="deal-finalized">
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">CRM Training</span>
                                                <a href="javascript:void(0);" class="company-name">BlueSky Industries</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$4,200</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>15,May 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-2">
                                            <div class="leading-none">
                                                <span class="avatar avatar-sm avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="block text-textmuted dark:text-textmuted/50">Market Research</span>
                                                <a href="javascript:void(0);" class="company-name">BrightStar Solutions</a>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 rounded-sm bg-light border border-defaultborder dark:border-defaultborder/10 flex items-center justify-between flex-wrap">
                                            <div>$10,700</div>
                                            <div class="text-textmuted dark:text-textmuted/50 text-xs"><i class="ri-calendar-line me-1"></i>28,Jun 2024</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-3 -->

                    <!-- Start:: New Deal -->
                    <div class="hs-overlay hidden ti-modal" id="create-contact" tabindex="-1">
                        <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out min-h-[calc(100%-3.5rem)] flex items-center">
                            <div class="ti-modal-content">
                                <div class="ti-modal-header">
                                    <h6 class="ti-modal-title">New Deal</h6>
                                    <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#create-contact"><span class="sr-only">Close</span><i class="ri-close-line"></i></button>
                                </div>
                                <div class="ti-modal-body px-4">
                                    <div class="grid grid-cols-12 gap-x-6 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="mb-0 text-center">
                                                <span class="avatar avatar-xxl avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="" id="profile-img">
                                                    <span class="badge rounded-full bg-primary avatar-badge">
                                                        <input type="file" name="photo" class="absolute w-full h-full opacity-0" id="profile-change">
                                                        <i class="fe fe-camera"></i>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="deal-name" class="ti-form-label">Contact Name</label>
                                            <input type="text" class="ti-form-control" id="deal-name" placeholder="Contact Name">
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="deal-lead-score" class="ti-form-label">Deal Value</label>
                                            <input type="number" class="ti-form-control" id="deal-lead-score" placeholder="Deal Value">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="company-name" class="ti-form-label">Company Name</label>
                                            <input type="text" class="ti-form-control" id="company-name" placeholder="Company Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Last Contacted</label>
                                            <div class="input-group flex-nowrap">
                                                <div class="input-group-text text-textmuted dark:text-textmuted/50 border-end-0">
                                                    <i class="ri-calendar-line"></i>
                                                </div>
                                                <input type="text" class="ti-form-control border-s-0" id="targetDate" placeholder="Choose date and time">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ti-modal-footer">
                                    <button type="button" class="ti-btn ti-btn-light"
                                    data-hs-overlay="#create-contact">Cancel</button>
                                    <button type="button" class="ti-btn ti-btn-primary">Create Deal</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: New Deal -->

@endsection

@section('scripts')
	
        <!-- Dragula JS -->
        <script src="{{asset('build/assets/libs/dragula/dragula.min.js')}}"></script>

        <!-- Flat Picker JS -->
        <script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>

        <!-- CRM Deals JS -->
        @vite('resources/assets/js/crm-deals.js')

@endsection
