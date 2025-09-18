
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Candidate Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Candidate Details</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light me-2">
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade
                            </button>
                            <button type="button" class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light">
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report
                            </button>
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="lg:col-span-8 col-span-12">
                            <div class="xl:col-span-12 col-span-12">
                                <div class="box job-profile-card">
                                    <div class="profile-banner-img">
                                        <img src="{{asset('build/assets/images/media/media-75.jpg')}}" class="rounded-t-sm w-full" alt="...">
                                    </div>
                                    <div class="box-body p-6 pb-0 relative">
                                        <span class="avatar avatar-xxl avatar-rounded bg-light">
                                            <img src="{{asset('build/assets/images/faces/team/5.png')}}" class="rounded-circle img-fluid"
                                                alt="img">
                                        </span>
                                        <div class="mt-[3rem] mb-3 flex items-start flex-wrap gap-3 justify-between">
                                            <div>
                                                <h5 class="font-semibold mb-1">AlexJohnson</h5>
                                                <a href="javascript:void(0);"
                                                    class="font-medium text-textmuted dark:text-textmuted/50"><i
                                                        class="bi bi-briefcase me-1"></i> Software Developer</a>
                                                <div class="flex text-sm mt-3">
                                                    <div>
                                                        <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>Banglore,
                                                            Karnataka</p>
                                                        <p><i class="bi bi-briefcase me-2"></i>5 Year Experience</p>
                                                    </div>
                                                    <div class="ms-4">
                                                        <p class="mb-1"><i class="bi bi-coin me-2"></i>Package (Yearly) :
                                                            <span class="font-medium" data-bs-toggle="tooltip"
                                                                data-bs-original-title="Current Salary">$10,000</span> -
                                                            <span class="font-medium" data-bs-toggle="tooltip"
                                                                data-bs-original-title="Expected Salary">$20,000</span></p>
                                                        <p><i class="bi bi-mortarboard me-2"></i>Graduate</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex mb-0 flex-wrap gap-4">
                                                <div class="ti-btn-list mb-2"> <a href="javascript:void(0);"
                                                        class="ti-btn ti-btn-primary"><i class="bi bi-download me-1"></i>
                                                        Download CV</a> <a aria-label="anchor" href="javascript:void(0);"
                                                        class="ti-btn ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                        <i class="ri-heart-line"></i> </a> <a aria-label="anchor" href="javascript:void(0);"
                                                        class="ti-btn ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light">
                                                        <i class="ri-share-line"></i> </a> </div>
                                            </div>
                                        </div>
                                        <div
                                            class="grid xxl:grid-cols-5 xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-x-6">
                                            <div class="col">
                                                <div
                                                    class="p-2 border bg-white dark:bg-bodybg border-defaultborder dark:border-defaultborder/10 flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                    <div>
                                                        <span
                                                            class="avatar avatar-md avatar-rounded border leading-none me-2 bg-primary">
                                                            <i class="ri-briefcase-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs">Experience
                                                            Level</span>
                                                        <p class="font-medium text-sm !mb-0">5 Years</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div
                                                    class="p-2 border bg-white dark:bg-bodybg border-defaultborder dark:border-defaultborder/10 flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                    <div>
                                                        <span
                                                            class="avatar avatar-md avatar-rounded border leading-none me-2 bg-secondary">
                                                            <i class="ri-macbook-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-xs">Notice
                                                            Period</span>
                                                        <p class="font-medium text-sm !mb-0">3 Months</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div
                                                    class="p-2 border bg-white dark:bg-bodybg border-defaultborder dark:border-defaultborder/10 flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                    <div>
                                                        <span
                                                            class="avatar avatar-md avatar-rounded border leading-none me-2 bg-success">
                                                            <i class="ri-home-office-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-xs">Work
                                                            Type</span>
                                                        <p class="font-medium text-sm !mb-0">Remote Work</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div
                                                    class="p-2 border bg-white dark:bg-bodybg border-defaultborder dark:border-defaultborder/10 flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                    <div>
                                                        <span
                                                            class="avatar avatar-md avatar-rounded border leading-none me-2 bg-info">
                                                            <i class="ri-calendar-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-xs">Working
                                                            Days</span>
                                                        <p class="font-medium text-sm !mb-0">Full Time</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div
                                                    class="p-2 border bg-white dark:bg-bodybg border-defaultborder dark:border-defaultborder/10 flex gap-2 rounded-sm mb-4 items-center flex-wrap">
                                                    <div>
                                                        <span
                                                            class="avatar avatar-md avatar-rounded border leading-none me-2 bg-warning">
                                                            <i class="ri-global-line text-lg"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs">Languages</span>
                                                        <p class="font-medium text-sm !mb-0">Telugu, English</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Candidate Profile Information
                                    </div>
                                </div>
                                <div class="box-body p-0 candidate-edu-timeline">
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                    class="bi bi-briefcase text-sm font-semibold"></i></span> Career
                                            Objective :</h5>
                                        <div class="ms-4 ps-3">
                                            <p class="opacity-90">Est amet sit vero sanctus labore no sed ipsum ipsum
                                                nonumy. Sit ipsum sanctus ea magna est. Aliquyam sed amet. Kasd diam rebum
                                                sit ipsum ipsum erat et kasd.Est amet sit vero sanctus labore no sed ipsum
                                                ipsum nonumy vero sanctus labore.A officiis optio temporibus minima
                                                facilis...</p>
                                            <p class="mb-0 opacity-90">Sit ipsum sanctus ea magna est. Aliquyam sed amet.
                                                Kasd diam rebum sit ipsum ipsum erat et kasd.Est amet sit vero sanctus
                                                labore no sed ipsum ipsum nonumy vero sanctus labore..</p>
                                        </div>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <div class="grid grid-cols-12 gap-x-6">
                                            <div class="xl:col-span-6 col-span-12">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-mortarboard text-sm font-semibold"></i></span>
                                                    Education :</h5>
                                                <div class="ms-4 ps-3">
                                                    <p class="font-medium text-sm !mb-0">Bachelors of science in computer
                                                        science</p>
                                                    <div class="flex gap-2">
                                                        <p class="mb-0">Dwayne University</p>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50"><i
                                                                class="bi bi-geo-alt text-xs"></i> Nellore</p>
                                                    </div>
                                                    <p class="mb-4"> (2019 Mar - 2024 Apr)</p>
                                                    <p class="font-medium text-sm !mb-0">Intermediate (MPC)</p>
                                                    <div class="flex gap-2">
                                                        <p class="mb-0">Sprect College</p>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50"><i
                                                                class="bi bi-geo-alt text-xs"></i> Warangal</p>
                                                    </div>
                                                    <p class="mb-0"> (2017 Mar - 2019 Apr)</p>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-award text-sm font-semibold"></i></span>
                                                    Certifications :</h5>
                                                <div class="ms-4 ps-3">
                                                    <p class="font-medium text-sm !mb-0">Web Development (3 Months)</p>
                                                    <p class="mb-4">EMC Solutions Pvt Ltd</p>
                                                    <p class="font-medium text-sm !mb-0">Python Development (6 Months)</p>
                                                    <p class="mb-0">Dabre Services Pvt Ltd</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-6 border-b border-defaultborder dark:border-defaultborder/10">
                                        <div class="grid grid-cols-12 gap-x-6">
                                            <div class="xl:col-span-6 col-span-12">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-journal-medical text-sm font-semibold"></i></span>
                                                    Publications :</h5>
                                                <div class="ms-3">
                                                    <ol class="list-group border-0 list-bullets">
                                                        <li class="!border-0 !py-1"><span class="font-medium">“One of a Kind
                                                                Design,”</span> Web Design Book, Poulin Publishing, 2018
                                                        </li>
                                                        <li class="!border-0 !py-1"><span class="font-medium">“Website Design
                                                                in 2019,”</span> A List Apart, June 2019</li>
                                                        <li class="!border-0 !py-1"><span class="font-medium">“Usable
                                                                Information Architecture,”</span> SitePoint, Feb 2019</li>
                                                    </ol>
                                                </div>
                                            </div>
                                            <div class="xl:col-span-6 col-span-12">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-activity text-sm font-semibold"></i></span>
                                                    Activities and Interests :</h5>
                                                <div class="ms-3">
                                                    <ol class="list-group border-0 list-bullets">
                                                        <li class="!border-0 !py-1">Community Involvement</li>
                                                        <li class="!border-0 !py-1">Yoga</li>
                                                        <li class="!border-0 !py-1">Travel</li>
                                                        <li class="!border-0 !py-1">Art</li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Experience Overview
                                    </div>
                                </div>
                                <div class="box-body p-0 candidate-edu-timeline">
                                    <div class="grid grid-cols-12 gap-x-6">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="p-4">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-briefcase text-sm font-semibold"></i></span>
                                                    Experience :</h5>
                                                <div class="ms-4 ps-3">
                                                    <p class="font-medium text-sm !mb-0">Full Stack Developer (2019 Mar -
                                                        2024 Apr)</p>
                                                    <div class="flex gap-2">
                                                        <p>Spotech Technical Solutions</p>
                                                        <p class="mb-0 text-xs text-textmuted dark:text-textmuted/50"><i
                                                                class="bi bi-geo-alt text-[11px]"></i> Kondapur, Hyderabad
                                                        </p>
                                                    </div>
                                                    <p class="font-medium mb-2">Responsibilities :</p>
                                                    <ol class="list-group border-0 list-bullets">
                                                        <li class="!border-0 py-1">Design thoughtful, beautiful, and useful
                                                            software user interfaces and experiences in a team environment..
                                                        </li>
                                                        <li class="!border-0 py-1">Create user-centered designs by
                                                            considering market analysis, customer feedback, and usability
                                                            findings.</li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="p-4">
                                                <h5 class="font-medium text-[17px] flex items-center gap-2"><span
                                                        class="avatar avatar-rounded bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 avatar-sm"><i
                                                            class="bi bi-people text-sm font-semibold"></i></span> Volunteer
                                                    Experience :</h5>
                                                <div class="ms-4 ps-3">
                                                    <p class="font-medium text-sm !mb-0">Volunteer in the Student
                                                        Organization</p>
                                                    <p class="mb-2 text-textmuted dark:text-textmuted/50"><i
                                                            class="bi bi-geo-alt text-xs"></i> Warangal, 2015</p>
                                                    <ol class="list-group border-0 list-bullets">
                                                        <li class="!border-0 py-1">In charge of Organizing activities for
                                                            approximately 100+ internation schools in 2015</li>
                                                        <li class="!border-0 py-1">In charge of Organizing activities for
                                                            approximately 100+ internation schools in 2015</li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Skills
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="popular-tags gap-2 flex flex-wrap">
                                        <a href="javascript:void(0);"
                                            class="badge border border-defaultborder dark:border-defaultborder/10 bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 text-xs align-middle"><span
                                                class="avatar avatar-sm align-middle me-2 bg-primary-transparent"><i
                                                    class="ri-html5-line text-base"></i></span>HTML</a>
                                        <a href="javascript:void(0);"
                                            class="badge border border-defaultborder dark:border-defaultborder/10 bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 text-xs align-middle"><span
                                                class="avatar avatar-sm align-middle me-2 bg-secondary-transparent"><i
                                                    class="ri-css3-line text-base"></i></span>CSS</a>
                                        <a href="javascript:void(0);"
                                            class="badge border border-defaultborder dark:border-defaultborder/10 bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 text-xs align-middle"><span
                                                class="avatar avatar-sm align-middle me-2 bg-success-transparent"><i
                                                    class="ri-nodejs-line text-base"></i></span>Javascript</a>
                                        <a href="javascript:void(0);"
                                            class="badge border border-defaultborder dark:border-defaultborder/10 bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 text-xs align-middle"><span
                                                class="avatar avatar-sm align-middle me-2 bg-info-transparent"><i
                                                    class="ri-vuejs-line text-base"></i></span>Vuejs</a>
                                        <a href="javascript:void(0);"
                                            class="badge border border-defaultborder dark:border-defaultborder/10 bg-light text-defaulttextcolor dark:text-defaulttextcolor/80 text-xs align-middle"><span
                                                class="avatar avatar-sm align-middle me-2 bg-warning-transparent"><i
                                                    class="ri-reactjs-line text-base"></i></span>React</a>
                                    </div>
                                </div>
                            </div>
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">
                                        Tools Used
                                    </div>
                                </div>
                                <div class="box-body flex flex-wrap gap-2">
                                    <span
                                        class="avatar me-2 avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/1.png')}}" alt="">
                                    </span>
                                    <span
                                        class="avatar me-2 avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/2.png')}}" alt="">
                                    </span>
                                    <span
                                        class="avatar me-2 avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/3.png')}}" alt="">
                                    </span>
                                    <span
                                        class="avatar me-2 avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/4.png')}}" alt="">
                                    </span>
                                    <span
                                        class="avatar me-2 avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/5.png')}}" alt="">
                                    </span>
                                    <span
                                        class="avatar avatar-rounded bg-white dark:bg-bodybg shadow-sm border border-primary/25 p-2">
                                        <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                    </span>
                                </div>
                            </div>
                            <div class="box overflow-hidden">
                                <div class="box-header">
                                    <div class="box-title">
                                        Personal Information
                                    </div>
                                </div>
                                <div class="box-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-responsive">
                                            <tbody>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Full Name</span>
                                                    </td>
                                                    <td>: Brenda Simpson</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Email</span>
                                                    </td>
                                                    <td>: brendra@gmail.com</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">D.O.B</span>
                                                    </td>
                                                    <td>: 13 Jan 2024</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Gender</span>
                                                    </td>
                                                    <td>: Female</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Age</span>
                                                    </td>
                                                    <td>: 35</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Mobile </span>
                                                    </td>
                                                    <td>: +91 7865343874</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Mother Tongue </span>
                                                    </td>
                                                    <td>: Telugu</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Marital Status </span>
                                                    </td>
                                                    <td>: Unmarried</td>
                                                </tr>
                                                <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Blood Group </span>
                                                    </td>
                                                    <td>: o +ve</td>
                                                </tr>
                                                <tr>
                                                    <td class="w-[50%]">
                                                        <span class="font-medium">Address </span>
                                                    </td>
                                                    <td> Akshya Nagar 1st Block 1st Cross, Rammurthy nagar, Bangalore-560016
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="box-footer border-top-0">
                                    <div class="flex items-center">
                                        <p class="text-[15px] mb-0 me-4 font-medium">Social :</p>
                                        <div class="ti-btn-list mb-0 flex gap-1 flex-wrap">
                                            <button aria-label="button" type="button"
                                                class="ti-btn btn-sm ti-btn-icon ti-btn-soft-primary btn-wave waves-effect waves-light xxl:mb-0">
                                                <i class="ri-facebook-line"></i>
                                            </button>
                                            <button aria-label="button" type="button"
                                                class="ti-btn btn-sm ti-btn-icon ti-btn-soft-secondary btn-wave waves-effect waves-light xxl:mb-0">
                                                <i class="ri-twitter-x-line"></i>
                                            </button>
                                            <button aria-label="button" type="button"
                                                class="ti-btn btn-sm ti-btn-icon ti-btn-soft-warning btn-wave waves-effect waves-light xxl:mb-0">
                                                <i class="ri-instagram-line"></i>
                                            </button>
                                            <button aria-label="button" type="button"
                                                class="ti-btn btn-sm ti-btn-icon ti-btn-soft-success btn-wave waves-effect waves-light xxl:mb-0">
                                                <i class="ri-github-line"></i>
                                            </button>
                                            <button aria-label="button" type="button"
                                                class="ti-btn btn-sm ti-btn-icon ti-btn-soft-danger btn-wave waves-effect waves-light xxl:mb-0">
                                                <i class="ri-youtube-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box border border-primary/10 bg-primary-transparent">
                                <div class="box-body">
                                    <div class="">
                                        <h5 class="font-medium mb-3 text-primary"><i
                                                class="ri-notification-3-line me-2 p-2 bg-primary text-fixed-white text-[15px] leading-none align-middle !rounded-full"></i>Get
                                            Latest Alerts</h5>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" placeholder="Email Here"
                                                aria-label="blog-email" aria-describedby="blog-subscribe">
                                            <button class="ti-btn ti-btn-primary" type="button"
                                                id="blog-subscribe">Subscribe</button>
                                        </div>
                                        <label class="form-check-label">
                                            By Subscribing you accept to <a href="javascript:void(0);"
                                                class="text-success"><u>privacy policy</u></a>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-medium mb-0">Related Profiles</h4>
                                <p class="mb-4">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                <div class="swiper swiper-related-jobs">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                        <div class="btn-list float-end">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                                    <i class="ri-download-line text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                        Download Resume
                                                                    </span>
                                                                </a>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-heart-3-line text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                        Add to Wishlist
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div>
                                                                <span class="avatar avatar-lg avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/1.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <h5 class="font-medium mb-0 flex items-center"><a
                                                                        href="{{url('job-candidate-details')}}"> Charlotte</a>
                                                                </h5>
                                                                <div class="flex gap-2 flex-wrap">
                                                                    <a href="javascript:void(0);">UI Developer</a>
                                                                    <p class="mb-0 text-xs text-textmuted dark:text-textmuted/50">
                                                                        <i class="bi bi-geo-alt text-[11px]"></i> Kondapur, Hyderabad
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                        <div class="flex items-center flex-wrap gap-3 mb-4">
                                                            <p class="mb-0 grow">
                                                                <span class="text-textmuted dark:text-textmuted/50">Package (Yearly) :</span>
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle">$2,300
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Current
                                                                        </span>
                                                                    </span>
                                                                </span> -
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle"> $3,678
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Expected
                                                                        </span>
                                                                    </span>
                                                                </span>
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="text-textmuted dark:text-textmuted/50"> Languages:</span>
                                                                <span class="font-medium"> English, Hindi, Telugu</span>
                                                            </p>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <h6 class="mb-0 font-medium">Skills :</h6>
                                                            <div class="popular-tags grow">
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">HTML</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">CSS</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Javascript</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                            </div>
                                                            <div class="flex gap-1 flex-wrap">
                                                                <div class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-primary-transparent">1 year bond accepted
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">1year bond accepted
                                                                        </span>
                                                                    </a>
                                                                </div>
                                                                <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-secondary-transparent">
                                                                    <i class="bi bi-briefcase me-1"></i>Exp : 2 Years
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                        <div class="btn-list float-end">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                                    <i class="ri-download-line text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                        Download Resume
                                                                    </span>
                                                                </a>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                        Add to Wishlist
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div>
                                                                <span class="avatar avatar-lg avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <h5 class="font-medium mb-0 flex items-center">
                                                                    <a href="{{url('job-candidate-details')}}"> Isabella</a>
                                                                </h5>
                                                                <div class="flex gap-2 flex-wrap">
                                                                    <a href="javascript:void(0);">Web Developer</a>
                                                                    <p class="mb-0 text-xs text-textmuted dark:text-textmuted/50">
                                                                        <i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Hyderabad
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                        <div class="flex items-center flex-wrap gap-3 mb-4">
                                                            <p class="mb-0 grow">
                                                                <span class="text-textmuted dark:text-textmuted/50">Package (Yearly) :</span>
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle">$3,600
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Current
                                                                        </span>
                                                                    </span>
                                                                </span> -
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle">$4,700
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Expected
                                                                        </span>
                                                                    </span>
                                                                </span>
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="text-textmuted dark:text-textmuted/50"> Languages :</span>
                                                                <span class="font-medium"> English, Telugu</span>
                                                            </p>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <h6 class="mb-0 font-medium">Skills :</h6>
                                                            <div class="popular-tags grow">
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React Native</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                            </div>
                                                            <div class="flex gap-1 flex-wrap">
                                                                <div class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-primary-transparent">2 year bond accepted
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2 year bond accepted
                                                                        </span>
                                                                    </a>
                                                                </div>
                                                                <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-secondary-transparent">
                                                                    <i class="bi bi-briefcase me-1"></i>Exp : 4 Years
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="box">
                                                <div class="box-body">
                                                    <div class="p-4 bg-light border border-b-0 border-defaultborder dark:border-defaultborder/10">
                                                        <div class="btn-list float-end">
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary text-fixed-white">
                                                                    <i class="ri-download-line text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip">
                                                                        Download Resume
                                                                    </span>
                                                                </a>
                                                            </div>
                                                            <div class="hs-tooltip ti-main-tooltip">
                                                                <a href="javascript:void(0);" class="hs-tooltip-toggle avatar avatar-rounded avatar-sm bg-primary-transparent border border-defaultborder dark:border-defaultborder/10">
                                                                    <i class="ri-heart-3-fill text-primary text-[0.875rem]"></i>
                                                                    <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm "
                                                                        role="tooltip">
                                                                        Add to Wishlist
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <div>
                                                                <span class="avatar avatar-lg avatar-rounded">
                                                                    <img src="{{asset('build/assets/images/faces/21.jpg')}}" alt="">
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <h5 class="font-medium mb-0 flex items-center">
                                                                    <a href="{{url('job-candidate-details')}}"> Abigail</a>
                                                                </h5>
                                                                <div class="flex gap-2 flex-wrap">
                                                                    <a href="javascript:void(0);">Python Developer</a>
                                                                    <p class="mb-0 text-xs text-textmuted dark:text-textmuted/50">
                                                                        <i class="bi bi-geo-alt text-[11px]"></i> Gachibowli, Chennai
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10">
                                                        <div class="flex items-center flex-wrap gap-3 mb-4">
                                                            <p class="mb-0 grow">
                                                                <span class="text-textmuted dark:text-textmuted/50">Package (Yearly) :</span>
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle">$4,300
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Current
                                                                        </span>
                                                                    </span>
                                                                </span> -
                                                                <span class="hs-tooltip ti-main-tooltip">
                                                                    <span class="fw-medium hs-tooltip-toggle">$5,000
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">
                                                                            Expected
                                                                        </span>
                                                                    </span>
                                                                </span>
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="text-textmuted dark:text-textmuted/50"> Languages:</span>
                                                                <span class="font-medium"> English,  Hindi</span>
                                                            </p>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <h6 class="mb-0 font-medium">Skills :</h6>
                                                            <div class="popular-tags grow">
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Python</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">Java</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-light text-defaulttextcolor dark:text-defaulttextcolor/80">React</a>
                                                                <a href="javascript:void(0);" class="badge !rounded-full bg-primary-transparent">More</a>
                                                            </div>
                                                            <div class="flex gap-1 flex-wrap">
                                                                <div class="hs-tooltip ti-main-tooltip">
                                                                    <a href="javascript:void(0);" class="hs-tooltip-toggle badge badge-md !rounded-full bg-primary-transparent">2 year bond accepted
                                                                        <span class="hs-tooltip-content  ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm " role="tooltip">2year bond accepted
                                                                        </span>
                                                                    </a>
                                                                </div>
                                                                <a href="javascript:void(0);" class="badge badge-md !rounded-full bg-secondary-transparent">
                                                                    <i class="bi bi-briefcase me-1"></i>Exp : 4 Years
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-button-next !bg-light !text-defaulttextcolor"></div>
                                    <div class="swiper-button-prev !bg-light !text-defaulttextcolor"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Candidate Details JS -->
        @vite('resources/assets/js/job-candidate-details.js')

@endsection
