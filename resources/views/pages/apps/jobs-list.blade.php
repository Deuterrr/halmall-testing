
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Job List</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Job List</li>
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
                            <div class="box overflow-hidden">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        All Jobs List
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{url('job-post')}}" class="ti-btn ti-btn-primary btn-wave !m-0">
                                            <i class="ri-add-line me-1 align-middle"></i>Post Job
                                        </a> 
                                        <div>
                                            <input class="ti-form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                        </div>
                                        <div class="ti-dropdown hs-dropdown">
                                            <a href="javascript:void(0);" class="ti-btn ti-btn-primary btn-wave ti-dropdown-toggle hs-dropdown-toggle !m-0" data-bs-toggle="dropdown" aria-expanded="false">
                                                Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                            </a>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Posted Date</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Status</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Department</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Job Type</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Newest</a></li>
                                                <li><a class="ti-dropdown-item" href="javascript:void(0);">Oldest</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table ti-custom-table ti-custom-table-head ti-custom-table-hover text-nowrap">
                                            <thead>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <th scope="row" class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob1" value="" aria-label="..."></th>
                                                    <th scope="col">Job Title</th>
                                                    <th scope="col">Company</th>
                                                    <th scope="col">Department</th>
                                                    <th scope="col">Applications</th>
                                                    <th scope="col">Vacancies</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Job Type</th>
                                                    <th scope="col">Posted Date</th>
                                                    <th scope="col">Expires on</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob22" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-primary-transparent border border-primary/25">
                                                                <i class="ri-html5-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> HTML Developer - Fresher</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/8.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Salesforce.Inc</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Development
                                                    </td>
                                                    <td>10</td>
                                                    <td>15</td>
                                                    <td><span class="badge rounded-full bg-primary-transparent">Approved</span></td>
                                                    <td>Full Time</td>
                                                    <td>
                                                        Oct 12 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Nov 12 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob33" value="" aria-label="..." checked></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-secondary-transparent border border-secondary/25">
                                                                <i class="ri-reactjs-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> React Lead Developer</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/10.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Hitachi.pvt.Ltd</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Design
                                                    </td>  
                                                    <td>31</td>
                                                    <td>50</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-danger-transparent">Rejected</span>
                                                    </td>
                                                    <td>Full Time</td>
                                                    <td>
                                                        Nov 07 2024
                                                    </td>
                                                    <td><span class="badge bg-danger-transparent"><i class="bi bi-clock me-1"></i>Dec 07 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob44" value="" aria-label="..." checked></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-success-transparent border border-success/25">
                                                                <i class="ri-vuejs-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> Vuejs Frontend Developer</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Heineken N.V.</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Management
                                                    </td>
                                                    <td>15</td>
                                                    <td>35</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>Part Time</td>
                                                    <td>
                                                        Dec 15 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Jan 15 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob55" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-info-transparent border border-info/25">
                                                                <i class="ri-wordpress-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> Wordpress Developer - Remote</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Siemens AG</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Marketing
                                                    </td>
                                                    <td>20</td>
                                                    <td>60</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-primary-transparent">Approved</span>
                                                    </td>
                                                    <td>Part Time</td>
                                                    <td>
                                                        Jan 12 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Feb 12 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob2" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-warning-transparent border border-warning/25">
                                                                <i class="ri-html5-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> HTML Developer - Fresher</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Kellogg Company</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Development
                                                    </td>
                                                    <td>10</td>
                                                    <td>15</td>
                                                    <td><span class="badge rounded-full bg-primary-transparent">Approved</span></td>
                                                    <td>Full Time</td>
                                                    <td>
                                                        Oct 12 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Nov 12 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob3" value="" aria-label="..." checked></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-primary-transparent border border-primary/25">
                                                                <i class="ri-reactjs-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> React Lead Developer</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/4.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">Dropbox.Inc</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Design
                                                    </td>  
                                                    <td>31</td>
                                                    <td>50</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-danger-transparent">Rejected</span>
                                                    </td>
                                                    <td>Full Time</td>
                                                    <td>
                                                        Nov 07 2024
                                                    </td>
                                                    <td><span class="badge bg-danger-transparent"><i class="bi bi-clock me-1"></i>Dec 07 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob4" value="" aria-label="..." checked></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-danger-transparent border border-danger/25">
                                                                <i class="ri-vuejs-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> Vuejs Frontend Developer</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">SAP Concur Technologies</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Management
                                                    </td>
                                                    <td>15</td>
                                                    <td>35</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-warning-transparent">Pending</span>
                                                    </td>
                                                    <td>Part Time</td>
                                                    <td>
                                                        Dec 15 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Jan 15 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-4"><input class="form-check-input" type="checkbox" id="checkboxNoLabeljob5" value="" aria-label="..."></td>
                                                    <td>
                                                        <div class="flex">
                                                            <span class="avatar avatar-md avatar-rounded bg-info-transparent border border-info/25">
                                                                <i class="ri-wordpress-line text-[25px]"></i>
                                                            </span>
                                                            <div class="ms-2">
                                                                <p class="font-medium !mb-0 flex items-center"><a href="{{url('job-details')}}"> Wordpress Developer - Remote</a></p>
                                                                <p class="text-xs text-textmuted dark:text-textmuted/50 mb-0">Remote/Onsite</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <span class="avatar avatar-sm p-1 me-1 bg-light avatar-rounded">
                                                                <img src="{{asset('build/assets/images/company-logos/7.png')}}" alt="">
                                                            </span>
                                                            <a href="javascript:void(0);" class="font-medium mb-0">TikTok Pte. Ltd</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        Marketing
                                                    </td>
                                                    <td>20</td>
                                                    <td>60</td>
                                                    <td>
                                                        <span class="badge rounded-full bg-primary-transparent">Approved</span>
                                                    </td>
                                                    <td>Part Time</td>
                                                    <td>
                                                        Jan 12 2024
                                                    </td>
                                                    <td><span class="badge bg-primary-transparent"><i class="bi bi-clock me-1"></i>Feb 12 2024</span></td>
                                                    <td>
                                                        <a href="{{url('job-details')}}" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-info btn-wave waves-effect waves-light">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-icon ti-btn-sm ti-btn-soft-danger btn-wave waves-effect waves-light">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-top-0">
                                    <div class="flex items-center flex-wrap overflow-auto">
                                        <div class="mb-2 sm:mb-0">
                                            Showing <b>1</b> to <b>10</b> of <b>10</b> entries <i class="bi bi-arrow-right ms-2 font-medium"></i>
                                        </div>
                                        <div class="ms-auto">
                                            <nav aria-label="..." >
                                                <ul class="ti-pagination float-end mb-3">
                                                    <li class="page-item disabled">
                                                        <a class="page-link px-3 py-[0.375rem]">Previous</a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">1</a></li>
                                                    <li class="page-item " aria-current="page">
                                                        <a class="page-link active px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">2</a>
                                                    </li>
                                                    <li class="page-item " aria-current="page">
                                                        <a class="page-link px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">3</a>
                                                    </li>
                                                    <li class="page-item " aria-current="page">
                                                        <a class="page-link px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">4</a>
                                                    </li>
                                                    <li class="page-item " aria-current="page">
                                                        <a class="page-link px-3 py-[0.375rem]"
                                                            href="javascript:void(0);">5</a>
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

@endsection

@section('scripts')
	


@endsection
