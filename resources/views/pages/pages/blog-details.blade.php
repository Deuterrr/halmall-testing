
@extends('layouts.master')

@section('styles')

        <!-- GLightbox CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Blog Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Blog</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Blog Details</li>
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
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-body pb-0">
                                            <a href="javascript:void(0);">
                                                <img src="{{asset('build/assets/images/media/blog/19.jpg')}}" class="card-img rounded blog-details-img" alt="...">
                                            </a>
                                            <div class="flex items-center justify-between mb-3 mt-3 flex-wrap gap-2">
                                                <p class="h5 font-semibold mb-0">Virtual Reality and Art: Creating Immersive Experiences</p>
                                                <div class="flex items-center">
                                                    <span class="avatar avatar-sm avatar-rounded me-2 p-1 bg-gray-300 dark:bg-light">
                                                        <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                    </span>
                                                    <div>
                                                        <p class="mb-0 font-medium">Christopher - <span class="text-xs text-textmuted dark:text-textmuted/50 font-normal">Tue,25 Dec 2024 - 11:45</span></p>
                                                        <p class="mb-0 text-textmuted dark:text-textmuted/50"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:flex items-cneter">
                                                <div class="ti-btn-list sm:mt-0 mt-2 blog-icons">
                                                    <button class="ti-btn !rounded-full ti-btn-sm ti-btn-primary btn-wave" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Like"><i class="ri-thumb-up-line me-1"></i>Like</button>
                                                    <button class="ti-btn !rounded-full ti-btn-sm ti-btn-secondary btn-wave" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Share"><i class="ri-share-line me-1"></i>Share</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-body p-6 pt-0">
                                            <h6 class="font-semibold">
                                                The Evolution of Art in the Digital Age
                                            </h6>
                                            <p class="mb-6">
                                                With the advent of digital tools, artists have been able to push the limits of their creativity. VR represents the next step in this evolution, allowing for the creation of art that is not only seen but also experienced.
                                            </p>
                                            <p class="mb-6">
                                                <span class="h6 font-semibold">Creating Immersive Art -</span> VR offers artists a vast array of tools and techniques to create immersive experiences. From 3D modeling software to real-time rendering engines, this section delves into the technologies that are enabling artists to craft virtual worlds.
                                            </p>
                                            <p class="mb-2">
                                                <span class="h6 font-semibold">The Future of Art -</span> What does the future hold for art in the age of VR? This section speculates on how virtual reality might continue to evolve and influence the art world. We’ll discuss potential trends, such as the integration of AI.
                                            </p>
                                            <p class="mb-6">Virtual Reality (VR) is transforming the art world, offering artists and audiences new ways to create, experience, and interact with art. By merging technology with creativity, VR has opened up possibilities for immersive experiences that go beyond traditional boundaries.</p>
                                            <blockquote class="blockquote custom-blockquote blog-blockquote primary mb-6 text-center !px-5">
                                                <h6 class="lh-base text-dark/80 font-medium px-2">While VR offers exciting possibilities, it also presents unique challenges for artists. This section addresses the technical, creative, and logistical obstacles that come with working in virtual reality...</h6>
                                                <footer class="blockquote-footer mt-3 text-sm text-textmuted dark:text-textmuted/50 !p-0 mb-0">Someone famous as <cite title="Source Title">- Maxwell Quasar</cite></footer>
                                                <span class="quote-icon"><i class="ri-chat-quote-fill !text-secondary"></i></span>
                                            </blockquote>
                                            <p class="mb-0">
                                                From enchanting nature's beauty quotes that evoke visions of lush meadows full of brilliantly-colored flowers or dense forests with sky-high trees to famous quotes about nature's ever-present—and absolutely fundamental—role in our lives, these 101 quotes about nature will have you itching to get off your couch and get outside. For famous <b>quotes about nature</b>, we have them here!
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header">
                                            <div class="box-title">
                                                Comments
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0" id="blog-details-comment-list">
                                                <li class="ti-list-group-item border-0 border-b">
                                                    <div class="flex items-start gap-3 flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-lg avatar-rounded  p-1 bg-light border border-defultborder dark:border-defaultborder/10">
                                                                <img src="{{asset('build/assets/images/faces/3.jpg')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto w-2/4">
                                                            <div class="p-4 bg-light border border-defultborder dark:border-defaultborder/10 rounded-sm">
                                                                <span class="font-medium block mb-1">TechEnthusiast21</span>
                                                                <span class="block mb-3 text-textmuted dark:text-textmuted/50">Wow, these 3D images are mind-blowing! The depth and realism are incredible. It's like stepping into another dimension.</span>
                                                                <div class="ti-btn-list flex gap-2 flex-wrap">
                                                                    <button class="ti-btn ti-btn-sm ti-btn-soft-primary btn-wave">Reply<i class="ri-reply-line ms-1"></i></button>
                                                                    <button class="ti-btn ti-btn-sm ti-btn-soft-secondary btn-wave">Report<i class="ri-error-warning-line ms-1"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="ti-list-group-item border-0 pe-0 pb-0">
                                                                <div class="flex items-start gap-3 flex-wrap">
                                                                    <div>
                                                                        <span class="avatar avatar-lg avatar-rounded p-1 bg-light border border-defultborder dark:border-defaultborder/10">
                                                                            <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="flex-auto w-2/4">
                                                                        <div class="p-4 bg-light border border-defultborder dark:border-defaultborder/10 rounded-sm">
                                                                            <span class="font-medium block mb-1 break-all">Karnakaran463</span>
                                                                            <span class="block mb-3 text-textmuted dark:text-textmuted/50">Great job on showcasing the power of 3D technology!</span>
                                                                            <div class="ti-btn-list flex gap-2 flex-wrap">
                                                                                <button class="ti-btn ti-btn-sm ti-btn-soft-primary btn-wave">Reply<i class="ri-reply-line ms-1"></i></button>
                                                                                <button class="ti-btn ti-btn-sm ti-btn-soft-secondary btn-wave">Report<i class="ri-error-warning-line ms-1"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item border-0 border-b">
                                                    <div class="flex items-start gap-3 flex-wrap">
                                                        <div>
                                                            <span class="avatar avatar-lg avatar-rounded  p-1 bg-light borde">
                                                                <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div class="flex-auto w-2/4">
                                                            <div class="p-4 bg-light border border-defultborder dark:border-defaultborder/10 rounded-sm">
                                                                <span class="font-medium block mb-1">ArtsyExplorer</span>
                                                                <span class="block mb-3 text-textmuted dark:text-textmuted/50">The 3D images on your blog are a visual feast! I love how they bring a new level of engagement and interactivity. It's like art coming to life. Can't wait to see more creative uses of 3D in the future!</span>
                                                                <div class="ti-btn-list flex gap-2 flex-wrap">
                                                                    <button class="ti-btn ti-btn-sm ti-btn-soft-primary btn-wave">Reply<i class="ri-reply-line ms-1"></i></button>
                                                                    <button class="ti-btn ti-btn-sm ti-btn-soft-secondary btn-wave">Report<i class="ri-error-warning-line ms-1"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-4 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                Recent Posts
                                            </div>
                                            <a href="javascript:void(0);" class="text-xs text-textmuted dark:text-textmuted/50"> View All<i class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 flex-wrap items-center">
                                                        <span class="avatar avatar-xl">
                                                            <img src="{{asset('build/assets/images/media/blog/14.jpg')}}" class="img-fluid" alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);" class="mb-0 badge bg-primary-transparent">Technology</a>
                                                            <p class="mb-1 popular-blog-content text-truncate font-medium">
                                                                Introduction to AI in Web Development
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">2024-02-19 10:30 AM</span>
                                                        </div>
                                                        <div>
                                                    <a href="javascript:void(0);" class="text-primary text-decoration-underline">View
                                                                    All</a>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 flex-wrap items-center">
                                                        <span class="avatar avatar-xl">
                                                            <img src="{{asset('build/assets/images/media/blog/15.jpg')}}" class="img-fluid" alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);" class="mb-0 badge bg-secondary-transparent">Travel</a>
                                                            <p class="mb-1 popular-blog-content text-truncate font-medium">
                                                                Exploring Beautiful Landscapes in New Zealand
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">2024-02-18 03:45 PM</span>
                                                        </div>
                                                        <div>
                                                    <a href="javascript:void(0);" class="text-primary text-decoration-underline">View
                                                                    All</a>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 flex-wrap items-center">
                                                        <span class="avatar avatar-xl">
                                                            <img src="{{asset('build/assets/images/media/blog/16.jpg')}}" class="img-fluid" alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);" class="mb-0 badge bg-success-transparent">Health & Wellness</a>
                                                            <p class="mb-1 popular-blog-content text-truncate font-medium">
                                                                10 Tips for a Healthy Lifestyle
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">2024-02-17 08:15 AM</span>
                                                        </div>
                                                        <div>
                                                    <a href="javascript:void(0);" class="text-primary text-decoration-underline">View
                                                                    All</a>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex gap-3 flex-wrap items-center">
                                                        <span class="avatar avatar-xl">
                                                            <img src="{{asset('build/assets/images/media/blog/17.jpg')}}" class="img-fluid" alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);" class="mb-0 badge bg-info-transparent">Food & Cooking</a>
                                                            <p class="mb-1 popular-blog-content text-truncate font-medium">
                                                                Delicious Recipes for a Summer BBQ
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-xs">2024-02-16 01:00 PM</span>
                                                        </div>
                                                        <div>
                                                    <a href="javascript:void(0);" class="text-primary text-decoration-underline">View
                                                                    All</a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">
                                            Explore Topics
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <ul class="ti-list-group">
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-leaf-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-primary-transparent text-primary"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Nature</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">21 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-discord-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-secondary-transparent text-secondary"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Sports</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">16 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>                                           
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-bowl-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-success-transparent text-success"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Food</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">06 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>       
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-suitcase-2-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-info-transparent text-info"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Travel</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">18 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>      
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-handbag-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-warning-transparent text-warning"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Fashion</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">09 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>      
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <a href="javascript:void(0);">
                                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                                            <div class="flex items-center">
                                                                <div>
                                                                    <span>
                                                                        <i class="ri-handbag-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-danger-transparent text-danger"></i>
                                                                    </span>
                                                                </div>
                                                                <div>
                                                                    <span class="font-medium ms-2">Beauty</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-primary-transparent rounded-full">11 Items</span>
                                                            </div>
                                                        </div>    
                                                    </a>      
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">
                                            Popular Tags
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="blog-popular-tags">
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#blogger</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#styleblogger</span>
                                                </a>    
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#livecolorfully</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#amwriting</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#analytics</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#designblogger</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#picoftheday</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#adventure</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#landscape</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#fitnessgoals</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#foodblogger</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#vegan</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#portrait</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#canonphotography</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#fineart</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#trending</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#lifestyle</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#Montainviewpoint</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10 !mb-1">#Beauty</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#Nature</span>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">#Art</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="box-title">
                                                Gallery
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3 gap-2">
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-48.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-48.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-49.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-49.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-50.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-50.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-51.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-51.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-52.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-52.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-53.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-53.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-54.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-54.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-4 sm:col-span-6 col-span-6">
                                                    <a href="{{asset('build/assets/images/media/media-55.jpg')}}" class="glightbox box mb-0" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-55.jpg')}}" alt="image" >
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box p-6">
                                        <div class="box-body p-6 bg-light border border-defultborder dark:border-defaultborder/10">
                                            <div class="text-center">
                                                <label class="form-check-label">
                                                    Subscribe to get updates about latest News & Posts
                                                </label>
                                                <div class="input-group mt-4">
                                                    <input type="text" class="form-control shadow-none" placeholder="Email Here" aria-label="blog-email" aria-describedby="blog-subscribe">
                                                    <button class="ti-btn ti-btn-primary btn-wave" type="button" id="blog-subscribe">Subscribe</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Leave a comment
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="blog-first-name" class="ti-form-label">First Name</label>
                                            <input type="text" class="ti-form-control" id="blog-first-name" placeholder="Enter Name">
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="blog-last-name" class="ti-form-label">Last Name</label>
                                            <input type="text" class="ti-form-control" id="blog-last-name" placeholder="Enter Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12"> 
                                            <label for="blog-email" class="ti-form-label">Email ID</label>
                                            <input type="text" class="ti-form-control" id="blog-email" placeholder="Enter Email">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="blog-comment" class="ti-form-label">Write Comment</label>
                                            <textarea class="form-control" id="blog-comment" rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <div class="text-end">
                                        <button class="ti-btn ti-btn-soft-primary">Post Comment</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

@endsection

@section('scripts')
	
        <!-- Gallery JS -->
        <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

        <!-- Blog Details JS -->
        @vite('resources/assets/js/blog-details.js')

@endsection
