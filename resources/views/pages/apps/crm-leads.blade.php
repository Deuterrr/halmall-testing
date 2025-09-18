
@extends('layouts.master')

@section('styles')

        <!-- FlatPickr CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Leads</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">CRM</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Leads</li>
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
                                <div class="box-header flex items-center justify-between flex-wrap gap-3">
                                    <div class="box-title">
                                        Leads<span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-sm ms-1 text-xs align-middle">30</span>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="ti-btn ti-btn-primary ti-btn-sm" data-hs-overlay="#create-contact"><i class="ri-add-line font-medium align-middle"></i>Create Lead</button>
                                        <button type="button" class="ti-btn ti-btn-soft-success ti-btn-sm">Export As CSV</button>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm btn-wave waves-effect !m-0 waves-light ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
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
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="col">
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel" value="" aria-label="...">
                                                    </th>
                                                    <th scope="col">Contact Name</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Phone</th>
                                                    <th scope="col">Lead Status</th>
                                                    <th scope="col">Company</th>
                                                    <th scope="col">Lead Source</th>
                                                    <th scope="col">Tags</th>
                                                    <th scope="col">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel1" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Charlotte</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Charlotte2981@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1678-28993-223</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">New</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Wcsrm Software</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Social Media
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">New Lead</span>
                                                            <span class="badge bg-primary-transparent">Prospect</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Thomas</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Thomas289@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>8122-2342-4453</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Follow-up</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Spice Infotech</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Direct mail
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">Customer</span>
                                                            <span class="badge bg-danger-transparent">Hot Lead</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel33" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Matthew</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Matthew789@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1902-2001-3023</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Closed</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/4.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Logitech ecostics</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Blog Articles
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-success-transparent">Partner</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel3" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/6.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Isabella</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Isabella290@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1603-2032-1123</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Contacted</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Initech Info</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Affiliates
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">LostCustomer</span>
                                                            <span class="badge bg-secondary-transparent">Influencer</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel4" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Sophia</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Sophia1993@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1129-2302-1092</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">New</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Massive Dynamic</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Organic search
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-pink-transparent">Subscriber</span>
                                                            <span class="badge bg-success-transparent">Partner</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel5" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Jack Miller</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>JackMiller345@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>9923-2344-2003</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Follow-up</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Globex Corporation</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Social media
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-danger-transparent">Hot Lead</span>
                                                            <span class="badge bg-info-transparent">Referral</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel6" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Michael</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Michael78@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>7891-2093-1994</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Closed</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/8.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Acme Corporation</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Blog Articles
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-warning-transparent">Trial User</span>
                                                            <span class="badge bg-purple-transparent">Cold Lead</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel7" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Olivia</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Olivia678@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1899-2993-0923</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Disqualified</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/9.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Soylent Corp</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Organic search
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-success-transparent">Influencer</span>
                                                            <span class="badge bg-info-transparent">Partner</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel8" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">Emily</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Emily289@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>1768-2332-4934</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Qualified</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/10.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Umbrella Corporation</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Affiliates
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">New Lead</span>
                                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Lost Customer</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="crm-contact border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel9" value="" aria-label="...">
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-rounded avatar-sm">
                                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="block font-medium">James</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>James186@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50"></i>4788-7822-4786</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Contacted</span>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center gap-2">
                                                            <div class="leading-none">
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>Hooli Technologies</div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Direct mail
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">New Lead</span>
                                                            <span class="badge bg-pink-transparent">Subscriber</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1.5"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-t-0">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <div>
                                            Showing 10 Entries <i class="bi bi-arrow-right ms-2 font-medium"></i>
                                        </div>
                                        <div class="ms-auto">
                                            <nav aria-label="..." class="me-4 sm:mb-0 mb-2">
                                                <ul class="ti-pagination">
                                                    <li class="page-item disabled">
                                                        <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">1</a></li>
                                                    <li class="page-item " aria-current="page">
                                                        <a class="page-link active px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">2</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: Create Contact -->
                    <div class="hs-overlay hidden ti-modal" id="create-contact" tabindex="-1">
                        <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out min-h-[calc(100%-3.5rem)]">
                            <div class="ti-modal-content">
                                <div class="ti-modal-header">
                                    <h6 class="ti-modal-title">Create Lead</h6>
                                    <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#create-contact">
                                        <span class="sr-only">Close</span>
                                        <i class="ri-close-line text-textmuted dark:!text-textmuted/20"></i>
                                    </button>
                                </div>
                                <div class="ti-modal-body px-4">
                                    <div class="grid grid-cols-12 gap-x-6 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="mb-0 text-center">
                                                <span class="avatar avatar-xxl avatar-rounded">
                                                    <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="" id="profile-img">
                                                    <span class="badge rounded-pill bg-primary avatar-badge">
                                                        <input type="file" name="photo" class="absolute w-full h-full opacity-0" id="profile-change">
                                                        <i class="fe fe-camera"></i>
                                                    </span>
                                                </span>
                                                
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="contact-name" class="ti-form-label">Contact Name</label>
                                            <input type="text" class="ti-form-control" id="contact-name" placeholder="Contact Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="contact-mail" class="ti-form-label">Email</label>
                                            <input type="email" class="ti-form-control" id="contact-mail" placeholder="Enter Email">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="contact-phone" class="ti-form-label">Phone No</label>
                                            <input type="tel" class="ti-form-control" id="contact-phone" placeholder="Enter Phone Number">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="company-name" class="ti-form-label">Company Name</label>
                                            <input type="text" class="ti-form-control" id="company-name" placeholder="Company Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Lead Status</label>
                                            <select class="form-control" name="choices-multiple-remove-button3" id="choices-multiple-remove-button3">
                                                <option value="">Select Status</option>
                                                <option value="Choice 1">New</option>
                                                <option value="Choice 2">Follow-up</option>
                                                <option value="Choice 3">Closed</option>
                                                <option value="Choice 4">Contacted</option>
                                                <option value="Choice 5">Disqualified</option>
                                                <option value="Choice 6">Qualified</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Lead Source</label>
                                            <select class="form-control" name="choices-multiple-remove-button1" id="choices-multiple-remove-button1">
                                                <option value="Choice 1">Social Media</option>
                                                <option value="Choice 2">Direct mail</option>
                                                <option value="Choice 3">Blog Articles</option>
                                                <option value="Choice 4">Affiliates</option>
                                                <option value="Choice 5">Organic search</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Tags</label>
                                            <select class="form-control" name="choices-multiple-remove-button2" id="choices-multiple-remove-button2" multiple>
                                                <option value="Choice 1">New Lead</option>
                                                <option value="Choice 2">Prospect</option>
                                                <option value="Choice 3">Customer</option>
                                                <option value="Choice 4">Hot Lead</option>
                                                <option value="Choice 5">Partner</option>
                                                <option value="Choice 6">LostCustomer</option>
                                                <option value="Choice 7">Influencer</option>
                                                <option value="Choice 8">Subscriber</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="ti-modal-footer">
                                    <button type="button" class="ti-btn ti-btn-light"
                                    data-hs-overlay="#create-contact">Cancel</button>
                                    <button type="button" class="ti-btn ti-btn-primary">Create Contact</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: Create Contact -->

@endsection

@section('scripts')
	
        <!-- Flat Picker JS -->
        <script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>

        <!-- CRM Contacts JS -->
        @vite('resources/assets/js/crm-leads.js')

@endsection
