
@extends('layouts.master')

@section('styles')

        <!-- Swiper CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Blog</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Blog</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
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
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-5 col-span-12">
                            <div class="box overflow-hidden">
                                <div class="box-body p-0">
                                    <div class="p-4 !pb-0">
                                        <div class="swiper swiper-basic">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide"><img src="{{asset('build/assets/images/media/blog/1.jpg')}}" class="block w-full rounded-sm" alt=""></div>
                                                <div class="swiper-slide"><img src="{{asset('build/assets/images/media/blog/2.jpg')}}" class="block w-full rounded-sm" alt=""></div>
                                                <div class="swiper-slide"><img src="{{asset('build/assets/images/media/blog/3.jpg')}}" class="block w-full rounded-sm" alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 pt-3">
                                        <h5 class="font-semibold mb-3"><a href="{{url('blog-details')}}">Exploring the Evolution of
                                                Digital Art</a></h5>
                                        <p class="mb-3">Dive into the transformative journey of digital art, from its early
                                            beginnings to its current prominence. This blog post explores how technology has
                                            revolutionized artistic expression, featuring influential digital artists and
                                            the tools shaping the future of creativity Discover how technology and art converge. <a href="javascript:void(0);"
                                                class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                                More</a></p>
                                        <div class="flex flex-wrap items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="avatar avatar-xs avatar-rounded me-2">
                                                    <img src="{{asset('build/assets/images/faces/11.jpg')}}" alt="">
                                                </div>
                                                <div>
                                                    <p class="!mb-0 font-medium">Alister Chuk</p>
                                                </div>
                                            </div>
                                            <p class="text-textmuted dark:text-textmuted/50 text-xs mb-0">18,Aug 2024 - 11:25</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-7 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-7 col-span-12">
                                    <div class="box shadow-none">
                                        <div class="grid grid-cols-12 gap-x-6 gap-0">
                                            <div class="sm:col-span-8 col-span-12">
                                                <div class="box-body !p-4">
                                                    <h6 class="font-semibold !mb-3">
                                                        <a href="javascript:void(0);">The Intersection of Art and
                                                            Technology</a>
                                                    </h6>
                                                    <span class="block mb-3">
                                                        Discover how technology and art converge to create innovative and
                                                        interactive experiences overcome. <a
                                                            href="javascript:void(0);"
                                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">
                                                            Read More
                                                        </a>
                                                    </span>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Design</span>
                                                        <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Research</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Gaming</span>
                                                    </div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                                <img src="{{asset('build/assets/images/faces/10.jpg')}}" alt="">
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Justin Kim</p>
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 text-xs mb-0">20,Aug 2024 - 16:32</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-4 col-span-12 p-4">
                                                <img src="{{asset('build/assets/images/media/blog/4.jpg')}}"
                                                    class="img-fluid rounded-sm  h-full w-full" alt="...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box shadow-none">
                                        <div class="grid grid-cols-12 gap-x-6 gap-0">
                                            <div class="sm:col-span-8 col-span-12">
                                                <div class="box-body !p-4">
                                                    <h6 class="font-semibold !mb-3">
                                                        <a href="javascript:void(0);">Artistic Trends to Watch in 2024</a>
                                                    </h6>
                                                    <span class="block mb-3">
                                                        Stay ahead of the curve with a look at emerging art trends for the
                                                        coming year. This blog post highlights. <a href="javascript:void(0);"
                                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">
                                                            Read More
                                                        </a>
                                                    </span>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Design</span>
                                                        <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Research</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Gaming</span>
                                                    </div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-xs avatar-rounded mb-1 me-2">
                                                                <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Monika Karen</p>
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 text-xs mb-0">25,Aug 2024 - 11:45</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-4 col-span-12 p-4">
                                                <img src="{{asset('build/assets/images/media/blog/5.jpg')}}"
                                                    class="img-fluid  rounded-sm h-full w-full" alt="...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box shadow-none">
                                        <div class="grid grid-cols-12 gap-x-6 gap-0">
                                            <div class="sm:col-span-8 col-span-12">
                                                <div class="box-body !p-4">
                                                    <h6 class="font-semibold !mb-3">
                                                        <a href="javascript:void(0);">Mastering the Art of Mixed Media</a>
                                                    </h6>
                                                    <span class="block mb-3">
                                                        Learn the ins and outs of mixed media art, combining various
                                                        materials and techniques to create unique. <a
                                                            href="javascript:void(0);"
                                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">
                                                            Read More
                                                        </a>
                                                    </span>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Design</span>
                                                        <span
                                                            class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Research</span>
                                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 rounded-pill">Gaming</span>
                                                    </div>
                                                    <div
                                                        class="flex flex-wrap items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="">
                                                            </div>
                                                            <div>
                                                                <p class="!mb-0 font-medium">Samantha Nans</p>
                                                            </div>
                                                        </div>
                                                        <div class="text-textmuted dark:text-textmuted/50 text-xs mb-0">25,Aug 2024 - 04:25</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-4 col-span-12 p-4">
                                                <img src="{{asset('build/assets/images/media/blog/6.jpg')}}"
                                                    class="img-fluid rounded-sm h-full w-full" alt="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-5 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                CATEGORIES
                                            </div>
                                            <a href="javascript:void(0);" class="text-[13px] text-textmuted dark:text-textmuted/50"> View All<i
                                                    class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush list-style !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-lifebuoy-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-primary-transparent text-primary"></i>
                                                            </span>
                                                            <span class="font-medium">Lifestyle</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">24
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-bus-2-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-secondary-transparent text-secondary"></i>
                                                            </span>
                                                            <span class="font-medium">Travel & Adventure</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">43
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-service-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-success-transparent text-success"></i>
                                                            </span>
                                                            <span class="font-medium">Health & Wellness</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">14
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-macbook-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-info-transparent text-info"></i>
                                                            </span>
                                                            <span class="font-medium">Technology</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">132
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-t-shirt-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-warning-transparent text-warning"></i>
                                                            </span>
                                                            <span class="font-medium">Fashion & Beauty</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">36
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-wallet-3-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-danger-transparent text-danger"></i>
                                                            </span>
                                                            <span class="font-medium">Finance</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">04
                                                            Items</span>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span>
                                                                <i
                                                                    class="ri-home-gear-fill text-sm p-1 rounded-md me-2 inline-block align-middle leading-none bg-teal-transparent text-teal"></i>
                                                            </span>
                                                            <span class="font-medium">Modern Living</span>
                                                        </div>
                                                        <span class="badge bg-primary-transparent rounded-pill">12
                                                            Items</span>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="box">
                                        <div class="box-header justify-between">
                                            <div class="box-title">
                                                POPULAR TAGS
                                            </div>
                                            <a href="javascript:void(0);" class="text-[13px] text-textmuted dark:text-textmuted/50"> View All<i
                                                    class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                        </div>
                                        <div class="box-body py-4">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Travel
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Fitness
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Fashion
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #FoodBlog
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Crafting
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #BookReview
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #TechTalk
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Parenting
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Finance
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #SelfCare
                                                </span>
                                                <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                    #Photography
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                            <div class="box">
                                <a href="javascript:void(0);" class="p-4 pb-0">
                                    <img src="{{asset('build/assets/images/media/blog/10.jpg')}}" class="rounded-sm w-full" alt="...">
                                </a>
                                <div class="box-body">
                                    <a href="{{url('blog-details')}}" class="h6 font-semibold mb-2 block lh-base">The Revival of
                                        Classical Art Techniques in Modern Times.</a>
                                    <p class="mb-4">Explore how traditional art techniques are making a comeback in
                                        contemporary art.<a href="javascript:void(0);"
                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                            More ?</a></p>
                                    <div class="flex flex-wrap items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                <img src="{{asset('build/assets/images/faces/4.jpg')}}" alt="">
                                            </div>
                                            <div>
                                                <p class="!mb-0 font-medium">Charlotte</p>
                                            </div>
                                        </div>
                                        <span class="text-textmuted dark:text-textmuted/50 text-xs mb-0">18,Aug 2024 - 11:25</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                            <div class="box">
                                <a href="javascript:void(0);" class="p-4 pb-0">
                                    <img src="{{asset('build/assets/images/media/blog/11.jpg')}}" class="rounded-sm w-full" alt="...">
                                </a>
                                <div class="box-body">
                                    <a href="{{url('blog-details')}}" class="h6 font-semibold mb-2 lh-base block">The Role of Art
                                        in Mental Health and Wellness.</a>
                                    <p class="mb-4">Examine the profound impact art can have on mental health and
                                        well-being. This post discusses therapeutic art practices<a href="javascript:void(0);"
                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                            More ?</a></p>
                                    <div class="flex flex-wrap items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                            </div>
                                            <div>
                                                <p class="!mb-0 font-medium">Benjamin</p>
                                            </div>
                                        </div>
                                        <span class="text-textmuted dark:text-textmuted/50 text-xs mb-0">18,Aug 2024 - 11:25</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                            <div class="box">
                                <a href="javascript:void(0);" class="p-4 pb-0">
                                    <img src="{{asset('build/assets/images/media/blog/8.jpg')}}" class="rounded-sm w-full" alt="...">
                                </a>
                                <div class="box-body">
                                    <a href="{{url('blog-details')}}" class="font-semibold h6 mb-2 block lh-base">Behind the
                                        Canvas: Interviews with Emerging Artists</a>
                                    <p class="mb-4">Get an inside look at the creative processes and inspirations of
                                        up-and-coming artists.<a href="javascript:void(0);"
                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                            More ?</a></p>
                                    <div class="flex flex-wrap items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="">
                                            </div>
                                            <div>
                                                <p class="!mb-0 font-medium">Isabella</p>
                                            </div>
                                        </div>
                                        <span class="text-textmuted dark:text-textmuted/50 text-xs mb-0">18,Aug 2024 - 11:25</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-6 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12">
                            <div class="box">
                                <a href="javascript:void(0);" class="p-4 pb-0">
                                    <img src="{{asset('build/assets/images/media/blog/9.jpg')}}" class="rounded-sm w-full" alt="...">
                                </a>
                                <div class="box-body">
                                    <a href="{{url('blog-details')}}" class="font-semibold h6 mb-2 block lh-base">The Art of
                                        Collecting: Building Your Own Art Collection</a>
                                    <p class="mb-4">Learn the essentials of starting and growing an art collection. This
                                        post provides advice<a
                                            href="javascript:void(0);"
                                            class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                            More ?</a></p>
                                    <div class="flex flex-wrap items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="avatar avatar-xs avatar-rounded me-2">
                                                <img src="{{asset('build/assets/images/faces/14.jpg')}}" alt="">
                                            </div>
                                            <div>
                                                <p class="!mb-0 font-medium">William</p>
                                            </div>
                                        </div>
                                        <span class="text-textmuted dark:text-textmuted/50 text-xs mb-0">18,Aug 2024 - 11:25</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start::row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-6 xxl:col-span-3 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header flex items-center justify-between">
                                            <div class="box-title">
                                                Featured Blogs
                                            </div>
                                            <div>
                                                <span class="badge bg-primary-transparent">32 Blogs</span>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        <span class="avatar avatar-xl p-1 bg-gray-200 dark:bg-light">
                                                            <img src="{{asset('build/assets/images/media/blog/14.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);"
                                                                class="text-sm font-medium mb-0">Christopher Jack</a>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                There are many variations of passages of Lorem Ipsum
                                                                available
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-[11px]">24,Jul 2024 - 18:27</span>
                                                        </div>
                                                        <div>
                                                            <button class="ti-btn ti-btn-icon ti-btn-light ti-btn-sm rtl-rotate"><i
                                                                    class="ri-arrow-right-s-line"></i></button>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        <span class="avatar avatar-xl p-1 bg-gray-200 dark:bg-light">
                                                            <img src="{{asset('build/assets/images/media/blog/15.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);"
                                                                class="text-sm font-medium mb-0">Sophia Sam</a>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Latin words, combined with a handful of model sentence
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                        </div>
                                                        <div>
                                                            <button class="ti-btn ti-btn-icon ti-btn-light ti-btn-sm rtl-rotate"><i
                                                                    class="ri-arrow-right-s-line"></i></button>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        <span class="avatar avatar-xl p-1 bg-gray-200 dark:bg-light">
                                                            <img src="{{asset('build/assets/images/media/blog/16.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);"
                                                                class="text-sm font-medium mb-0">Anthony Karon</a>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Ipsum omnis non fugit ad voluptate consequuntur, sed
                                                                veritatis nesciunt, asperiores, provident temporibus!
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Sep 2024 - 08:32</span>
                                                        </div>
                                                        <div>
                                                            <button class="ti-btn ti-btn-icon ti-btn-light ti-btn-sm rtl-rotate"><i
                                                                    class="ri-arrow-right-s-line"></i></button>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        <span class="avatar avatar-xl p-1 bg-gray-200 dark:bg-light">
                                                            <img src="{{asset('build/assets/images/media/blog/17.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);"
                                                                class="text-sm font-medium mb-0">Amelia Jackson</a>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Contrary to popular belief, Lorem Ipsum is not simply random
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-[11px]">30,Jul 2024 - 08:32</span>
                                                        </div>
                                                        <div>
                                                            <button class="ti-btn ti-btn-icon ti-btn-light ti-btn-sm rtl-rotate"><i
                                                                    class="ri-arrow-right-s-line"></i></button>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item border-bottom-0">
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        <span class="avatar avatar-xl p-1 bg-gray-200 dark:bg-light">
                                                            <img src="{{asset('build/assets/images/media/blog/18.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <a href="javascript:void(0);"
                                                                class="text-sm font-medium mb-0">Matthew Stuart</a>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                It was popularised in the 1960s with the release of Letraset
                                                                sheets containing
                                                            </p>
                                                            <span class="text-textmuted dark:text-textmuted/50 text-[11px]">3,Aug 2024 - 11:56</span>
                                                        </div>
                                                        <div>
                                                            <button class="ti-btn ti-btn-icon ti-btn-light ti-btn-sm rtl-rotate"><i
                                                                    class="ri-arrow-right-s-line"></i></button>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 xxl:col-span-3 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box"> <a href="javascript:void(0);" class="p-4 pb-0 rounded-5">
                                            <img src="{{asset('build/assets/images/media/blog/15.jpg')}}" class="rounded-md card-img-top"
                                                alt="..."> </a>
                                        <div class="box-body"> <a href="{{url('blog-details')}}"
                                                class="h5 font-semibold mb-2 block lh-base">Art Market Trends</a>
                                            <p class="mb-3">Learn the essentials of starting and<a
                                                    href="javascript:void(0);"
                                                    class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex inline-block">Read
                                                    More ?</a></p>
                                            <div class="flex flex-wrap items-center justify-between">
                                                <div class="flex items-center">
                                                    <div class="avatar avatar-md avatar-rounded me-2"> <img
                                                            src="{{asset('build/assets/images/faces/11.jpg')}}" alt=""> </div>
                                                    <div>
                                                        <p class="!mb-0 font-medium">Tilly</p><span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs mb-0">19,Apr 2024 - 15:45</span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="avatar avatar-sm bg-danger-transparent avatar-rounded"> <i
                                                        class="ri-heart-line text-sm text-danger"></i> </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="xl:col-span-6 xxl:col-span-3 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-body"> <a href="{{url('blog-details')}}"
                                                class="h5 font-semibold mb-2 block lh-base">The Future of Art: Predictions
                                                for the Next Decade</a>
                                            <p class="mb-3">Venture into the future of art as we explore predictions and
                                                trends likely to shape the next decade<a href="javascript:void(0);"
                                                    class="font-medium text-textmuted dark:text-textmuted/50 ms-2 align-middle text-xs underline inline-flex">Read
                                                    More ?</a></p>
                                            <div class="flex flex-wrap items-center justify-between">
                                                <div class="flex items-center">
                                                    <div class="avatar avatar-md avatar-rounded me-2"> <img
                                                            src="{{asset('build/assets/images/faces/16.jpg')}}" alt=""> </div>
                                                    <div>
                                                        <p class="!mb-0 font-medium">Henry Milo</p><span
                                                            class="text-textmuted dark:text-textmuted/50 text-xs mb-0">31,Mar 2024 - 20:13</span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="avatar avatar-sm bg-danger-transparent avatar-rounded"> <i
                                                        class="ri-heart-line text-sm text-danger"></i> </a>
                                            </div>
                                        </div> <a href="javascript:void(0);" class="p-3 pt-0 rounded-5"> <img
                                                src="{{asset('build/assets/images/media/blog/20.jpg')}}" class="rounded-md card-img-bottom"
                                                alt="..."> </a>
                                    </div>
                                </div>
                                <div class="xl:col-span-6 xxl:col-span-3 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box overflow-hidden">
                                        <div class="box-header flex items-center justify-between">
                                            <div class="box-title">
                                                Related Blogs
                                            </div>
                                            <a href="javascript:void(0);" class="text-[13px] text-textmuted dark:text-textmuted/50"> View All<i
                                                    class="ti ti-arrow-narrow-right ms-1"></i> </a>
                                        </div>
                                        <div class="box-body p-0">
                                            <ul class="ti-list-group list-group-flush !border-0">
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-start gap-3">
                                                        <span class="avatar avatar-xl avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/media/blog/14.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <div class="flex items-center justify-between">
                                                                <a href="javascript:void(0);"
                                                                    class="text-sm font-medium mb-0">Christopher Jack</a>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary underline">View
                                                                    All</a>
                                                            </div>
                                                            <p class="mb-1 popular-blog-content text-textmuted dark:text-textmuted/50 truncate">
                                                                There are many variations of passages of Lorem Ipsum
                                                                available
                                                            </p>
                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="text-success badge bg-success-transparent">Music</span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-start gap-3">
                                                        <span class="avatar avatar-xl  avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/media/blog/15.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <div class="flex items-center justify-between">
                                                                <a href="javascript:void(0);"
                                                                    class="text-sm font-medium mb-0">Sophia Sa</a>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary underline">View
                                                                    All</a>
                                                            </div>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Latin words, combined with a handful of model sentence
                                                            </p>
                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="text-primary badge bg-primary-transparent">Nature</span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-start gap-3">
                                                        <span class="avatar avatar-xl  avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/media/blog/16.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <div class="flex items-center justify-between">
                                                                <a href="javascript:void(0);"
                                                                    class="text-sm font-medium mb-0">Anthony Karon</a>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary underline">View
                                                                    All</a>
                                                            </div>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Ipsum omnis non fugit ad voluptate consequuntur, sed
                                                                veritatis nesciunt, asperiores, provident temporibus!
                                                            </p>
                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="text-secondary badge bg-secondary-transparent">Life
                                                                    Style</span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item">
                                                    <div class="flex flex-wrap items-start gap-3">
                                                        <span class="avatar avatar-xl  avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/media/blog/17.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <div class="flex items-center justify-between">
                                                                <a href="javascript:void(0);"
                                                                    class="text-sm font-medium mb-0">Amelia Jackson</a>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary underline">View
                                                                    All</a>
                                                            </div>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                Contrary to popular belief, Lorem Ipsum is not simply random
                                                            </p>
                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="text-primary badge bg-primary-transparent">Nature</span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="ti-list-group-item border-bottom-0">
                                                    <div class="flex flex-wrap items-start gap-3">
                                                        <span class="avatar avatar-xl  avatar-rounded p-1 border border-defaultborder dark:border-defaultborder/10">
                                                            <img src="{{asset('build/assets/images/media/blog/18.jpg')}}" class="img-fluid"
                                                                alt="...">
                                                        </span>
                                                        <div class="flex-auto">
                                                            <div class="flex items-center justify-between">
                                                                <a href="javascript:void(0);"
                                                                    class="text-sm font-medium mb-0">Matthew Stuart</a>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary underline">View
                                                                    All</a>
                                                            </div>
                                                            <p class="!mb-1 popular-blog-content truncate">
                                                                It was popularised in the 1960s with the release of Letraset
                                                                sheets containing
                                                            </p>
                                                            <div class="flex items-center justify-between">
                                                                <span
                                                                    class="text-success badge bg-success-transparent">Music</span>
                                                                <span class="text-textmuted dark:text-textmuted/50 text-[11px]">28,Jul 2024 - 10:45</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mb-3">
                                <button type="button" class="ti-btn bg-primary/10 text-primary ti-btn-loader">
                                    <span class="me-2">Older Blogs</span>
                                    <span class="loading"><i
                                        class="ri-loader-4-line text-[1rem] animate-spin"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!--End::row-2 -->

@endsection

@section('scripts')
	
        <!-- Swiper JS -->
        <script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

        <!-- Blog JS -->
        @vite('resources/assets/js/blog.js')

@endsection
