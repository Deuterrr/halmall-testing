
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Companies</h1>
                            <nav aria-label="nav1">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">CRM</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Companies</li>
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
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Companies <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded ms-1 text-xs align-middle">14</span>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="ti-btn ti-btn-primary ti-btn-sm btn-wave !m-0" data-hs-overlay="#create-contact"><i class="ri-add-line me-1 font-medium align-middle"></i>Add Company</button>
                                        <button type="button" class="ti-btn ti-btn-soft-success ti-btn-sm btn-wave !m-0">Export As CSV</button>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-light ti-btn-sm btn-wave !m-0 ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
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
                                                <tr  class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="col">
                                                        <input class="form-check-input" type="checkbox" id="checkboxNoLabel" value="" aria-label="...">
                                                    </th>
                                                    <th scope="col">Company Name</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Phone</th>
                                                    <th scope="col">Company Size</th>
                                                    <th scope="col">Industry</th>
                                                    <th scope="col">Key Contact</th>
                                                    <th scope="col">Total Deals</th>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Diageo plc</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Diageo2981@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1678-28993-223</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">Corporate</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Information Technology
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
                                                        258
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">The Kraft Heinz Solutions</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Kraf289@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>8122-2342-4453</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-danger-transparent">Small Business</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Telecommunications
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
                                                        335
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/4.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Xiaomi Corporation</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Xiaomi789@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1902-2001-3023</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-success-transparent">Micro Business</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Logistics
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
                                                        685
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Huawei Technologies Co., Ltd.</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Huawei290@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1603-2032-1123</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Startup</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Information Technology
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
                                                        425
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Electronic Arts Inc.</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Electronicarts1993@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1129-2302-1092</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-pink-transparent">Large Enterprise</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Professional Services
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
                                                        516
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Novartis International AG</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Novartisp345@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>9923-2344-2003</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-danger-transparent">Small Business</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Education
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
                                                        127
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/8.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Industria de Diseño.ltd</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Industria78@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>7891-2093-1994</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-primary-transparent">Corporate</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Telecommunications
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
                                                        368
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/9.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">AstraZeneca PLC</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>AstraZenec678@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1899-2993-0923</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-warning-transparent">Medium Size</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Manufacturing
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
                                                        563
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/10.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Novartis International AG</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Novartis289@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>1768-2332-4934</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-success-transparent">Micro Business</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Healthcare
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
                                                        185
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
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
                                                                <span class="avatar avatar-sm p-1 bg-light avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <a data-hs-overlay="#offcanvasExample">Union Pacific Corporation</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block mb-1"><i class="ri-mail-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>Unionpacific186@gmail.com</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="block"><i class="ri-phone-line me-2 align-middle text-sm text-textmuted dark:text-textmuted/50 inline-block"></i>4788-7822-4786</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">Startup</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Information Technology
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
                                                        240
                                                    </td>
                                                    <td>
                                                        <div class="ti-btn-list">
                                                            <a data-hs-overlay="#offcanvasExample" class="ti-btn ti-btn-sm ti-btn-soft-primary ti-btn-icon"><i class="ri-eye-line"></i></a>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-success ti-btn-icon !me-1"><i class="ri-pencil-line"></i></button>
                                                            <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-soft-danger ti-btn-icon contact-delete"><i class="ri-delete-bin-line"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-top-0">
                                    <div class="flex flex-wrap items-center">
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

                    <!-- Start:: Company Details Offcanvas -->
                    <div class="hs-overlay hidden ti-offcanvas ti-offcanvas-right" tabindex="-1" id="offcanvasExample"
                    aria-labelledby="offcanvasExample">
                        <div class="ti-offcanvas-body !p-0">
                            <div class="sm:flex items-top p-6 border-b !border-dashed border-defaultborder dark:border-defaultborder/10 main-profile-cover">
                                <div>
                                    <span class="avatar avatar-xxl avatar-rounded me-3 bg-light p-2">
                                        <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                    </span>
                                </div>
                                <div class="flex-fill main-profile-info flex-grow">
                                    <div class="flex items-center justify-between">
                                        <h6 class="font-medium mb-1">Wcsrm Software</h6>
                                        <button type="button"
                                        class="ti-btn  btn-wave flex-shrink-0 p-0 transition-none crm-contact-close-btn text-gray-500 hover:text-gray-700 focus:ring-gray-400 focus:ring-offset-white text-textmuted dark:text-textmuted/50 dark:hover:text-white/80 dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                                        data-hs-overlay="#offcanvasExample">
                                        <span class="sr-only">Close modal</span>
                                        <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </button>
                                    </div>
                                    <p class="mb-1 text-textmuted dark:text-textmuted/50 opacity-70">Telecommunications</p>
                                    <p class="text-xs mb-4 opacity-50">
                                        <span class="me-3 inline-flex"><i class="ri-building-line me-1 align-middle"></i>Georgia</span>
                                        <span><i class="ri-map-pin-line me-1 align-middle"></i>Washington D.C</span>
                                    </p>
                                    <div class="flex mb-0">
                                        <div class="me-4">
                                            <p class="font-medium text-xl text-shadow mb-0">113</p>
                                            <p class="mb-0 text-[11px] opacity-50">Deals</p>
                                        </div>
                                        <div class="me-4">
                                            <p class="font-medium text-xl text-shadow mb-0">$12.2k</p>
                                            <p class="mb-0 text-[11px] opacity-50">Contributions</p>
                                        </div>
                                        <div class="me-4">
                                            <p class="font-medium text-xl text-shadow mb-0">$10.67k</p>
                                            <p class="mb-0 text-[11px] opacity-50">Comitted</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 border-b !border-dashed border-defaultborder dark:border-defaultborder/10">
                                <div class="mb-0">
                                    <p class="text-[15px] mb-2 font-medium">Professional Bio :</p>
                                    <p class="text-textmuted dark:text-textmuted/50 opacity-80 mb-0">
                                        <b class="text-black/75 dark:text-white">Wcsrm</b> Technologies is a leading technology company specializing in innovative software solutions for businesses worldwide. With a strong focus on cutting-edge technologies and a team of skilled professionals.
                                    </p>
                                </div>
                            </div>
                            <div class="p-6 border-b !border-dashed border-defaultborder dark:border-defaultborder/10">
                                <p class="text-sm mb-2 me-4 font-medium">Contact Information :</p>
                                <div class="">
                                    <div class="flex items-center mb-2">
                                        <div class="me-2">
                                            <span class="avatar avatar-sm avatar-rounded bg-light text-textmuted dark:text-textmuted/50">
                                                <i class="ri-mail-line align-middle text-sm"></i>
                                            </span>
                                        </div>
                                        <div>
                                            wcsrm2981@gmail.com
                                        </div>
                                    </div>
                                    <div class="flex items-center mb-2">
                                        <div class="me-2">
                                            <span class="avatar avatar-sm avatar-rounded bg-light text-textmuted dark:text-textmuted/50">
                                                <i class="ri-phone-line align-middle text-sm"></i>
                                            </span>
                                        </div>
                                        <div>
                                            1678-28993-223
                                        </div>
                                    </div>
                                    <div class="flex items-center mb-0">
                                        <div class="me-2">
                                            <span class="avatar avatar-sm avatar-rounded bg-light text-textmuted dark:text-textmuted/50">
                                                <i class="ri-map-pin-line align-middle text-sm"></i>
                                            </span>
                                        </div>
                                        <div>
                                            MIG-1-11, Monroe Street, Georgetown, Washington D.C, USA,20071
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 border-b !border-dashed border-defaultborder dark:border-defaultborder/10 flex items-center flex-wrap gap-4">
                                <p class="text-sm mb-0 font-medium">Social Networks :</p>
                                <div class="ti-btn-list mb-0 flex gap-2">
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light mb-0">
                                        <i class="ri-facebook-line font-medium"></i>
                                    </button>
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-secondary btn-wave waves-effect waves-light mb-0">
                                        <i class="ri-twitter-x-line font-medium"></i>
                                    </button>
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-warning btn-wave waves-effect waves-light mb-0">
                                        <i class="ri-instagram-line font-medium"></i>
                                    </button>
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success btn-wave waves-effect waves-light mb-0">
                                        <i class="ri-github-line font-medium"></i>
                                    </button>
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger btn-wave waves-effect waves-light mb-0">
                                        <i class="ri-youtube-line font-medium"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-6 border-b !border-dashed border-defaultborder dark:border-defaultborder/10 flex items-center gap-3">
                                <div class="text-sm font-medium">Company Size:</div>
                                <div>
                                    <span class="badge bg-primary-transparent m-1">Corporate</span> - 1001+ Employees
                                </div>
                            </div>
                            <div class="p-6 flex items-center gap-3">
                                <div class="text-sm font-medium">
                                    Key Contact :
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="leading-none">
                                        <span class="avatar avatar-rounded avatar-sm">
                                            <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img">
                                        </span>
                                    </div>
                                    <div class="font-medium">Lisa Convay</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: Company Details Offcanvas -->

                    <!-- Start:: Add Company -->
                    <div class="hs-overlay hidden ti-modal" id="create-contact" tabindex="-1">
                        <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out min-h-[calc(100%-3.5rem)] flex items-center">
                            <div class="ti-modal-content">
                                <div class="ti-modal-header">
                                    <h6 class="ti-modal-title">Add Company</h6>
                                    <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#create-contact">
                                        <span class="sr-only">Close</span>
                                        <i class="ri-close-line text-textmuted dark:!text-textmuted/20"></i>
                                    </button>
                                </div>
                                <div class="ti-modal-body px-4">
                                    <div class="grid grid-cols-12 gap-x-6 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="mb-0 text-center">
                                                <span class="avatar avatar-xxl avatar-rounded p-2 bg-light">
                                                    <img src="{{asset('build/assets/images/company-logos/11.png')}}" alt="" id="profile-img">
                                                    <span class="badge rounded-pill bg-primary avatar-badge">
                                                        <input type="file" name="photo" class="position-absolute w-full h-full opacity-0" id="profile-change">
                                                        <i class="fe fe-camera"></i>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="company-name" class="ti-form-label">Company Name</label>
                                            <input type="text" class="ti-form-control" id="company-name" placeholder="Contact Name">
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="company-lead-score" class="ti-form-label">Total Deals</label>
                                            <input type="number" class="ti-form-control" id="company-lead-score" placeholder="Total Deals">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="company-mail" class="ti-form-label">Email</label>
                                            <input type="email" class="ti-form-control" id="company-mail" placeholder="Enter Email">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="company-phone" class="ti-form-label">Phone No</label>
                                            <input type="number" class="ti-form-control" id="company-phone" placeholder="Enter Phone Number">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="key-contact" class="ti-form-label">Key Contact</label>
                                            <input type="text" class="ti-form-control" id="key-contact" placeholder="Contact Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Industry</label>
                                            <select class="form-control" data-trigger id="choices-single-default1"  name="choices-multiple-remove-button2">
                                                <option value="">Select Industry</option>
                                                <option value="Choice 1">Information Technology</option>
                                                <option value="Choice 2">Telecommunications</option>
                                                <option value="Choice 3">Logistics</option>
                                                <option value="Choice 4">Professional Services</option>
                                                <option value="Choice 5">Education</option>
                                                <option value="Choice 6">Education</option>
                                                <option value="Choice 7">Manufacturing</option>
                                                <option value="Choice 8">Healthcare</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label class="ti-form-label">Company Size</label>
                                            <select class="form-control" data-trigger id="choices-single-default2"  name="choices-multiple-remove-button3">
                                                <option value="">Company Size</option>
                                                <option value="Choice 1">Corporate</option>
                                                <option value="Choice 2">Small Business</option>
                                                <option value="Choice 3">Micro Business</option>
                                                <option value="Choice 4">Startup</option>
                                                <option value="Choice 5">Large Enterprise</option>
                                                <option value="Choice 6">Medium Size</option>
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
                    <!-- End:: Add Company -->

@endsection

@section('scripts')
	
        <!-- CRM Contacts JS -->
        @vite('resources/assets/js/crm-companies.js')

@endsection
