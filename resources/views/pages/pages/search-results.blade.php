
@extends('layouts.master')

@section('styles')

        <!-- GLightbox CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Search</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Search</li>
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
                                <div class="box-body p-0">
                                    <div class="input-group p-3 pb-2">
                                        <input type="text" class="form-control form-control-lg"
                                            placeholder="Search Here ..." aria-label="Search Here ..."
                                            aria-describedby="button-addon1">
                                        <button class="ti-btn ti-btn-primary btn-wave" type="button"
                                            id="button-addon1">Search</button>
                                    </div>
                                    <div class="text-textmuted dark:text-textmuted/50 me-2 px-3 mb-3">About 12,546,90000 results (0.56 Seconds)</div>
                                    <div class="flex items-center justify-between flex-wrap gap-3 px-3">
                                        <nav class="flex space-x-2 rtl:space-x-reverse gap-x-2 mb-4 flex-wrap gap-2" aria-label="Tabs" role="tablist">
                                            <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white py-2 border border-defaultborder dark:border-defaultborder/10 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-textmuted rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white active" id="pills-with-brand-color-item-1" data-hs-tab="#search-all">
                                                <i class="ri-search-line me-2 "></i>All
                                            </button>
                                            <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white py-2 border border-defaultborder dark:border-defaultborder/10 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-textmuted rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-2" data-hs-tab="#search-images">
                                                <i class="ri-image-line me-2"></i>Images
                                            </button>
                                            <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white py-2 border border-defaultborder dark:border-defaultborder/10 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-textmuted rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-3" data-hs-tab="#search-books">
                                                <i class="ri-book-line me-2"></i>Books
                                            </button>
                                            <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white py-2 border border-defaultborder dark:border-defaultborder/10 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-textmuted rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-3" data-hs-tab="#search-news">
                                                <i class="ri-newspaper-line me-2"></i>News
                                            </button>
                                            <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white py-2 border border-defaultborder dark:border-defaultborder/10 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-textmuted rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-3" data-hs-tab="#search-videos">
                                                <i class="ri-live-line me-2"></i>Videos
                                            </button>
                                        </nav>
                                        <div class="ms-auto flex gap-2 mb-3">
                                            <div class="ti-dropdown hs-dropdown"> <a href="javascript:void(0);"
                                                    class="ti-btn ti-btn-light text-textmuted dark:text-textmuted/50 ti-dropdown-toggle hs-dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="true"> Sort By <i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i></a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Alphabets</a>
                                                    </li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">First Word</a>
                                                    </li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Numeric</a></li>
                                                </ul>
                                            </div>
                                            <div class="ti-dropdown hs-dropdown"> <a href="javascript:void(0);"
                                                    class="ti-btn ti-btn-primary ti-dropdown-toggle hs-dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="true"> Filter By <i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i></a>
                                                <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Alphabets</a>
                                                    </li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">First Word</a>
                                                    </li>
                                                    <li><a class="ti-dropdown-item" href="javascript:void(0);">Numeric</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="col-xl-12 col-span-12">
                            <div class="">
                                <div id="search-all" role="tabpanel">
                                    <div class="grid grid-cols-12 gap-x-6">
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">Tech Unleashed</a></span>
                                                            <a href="javascript:void(0);" class="link-success">
                                                                http://www.besttechgadgets.com</a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <h6 class="font-semibold mb-1"><a href="javascript:void(0)"
                                                                    class="searched-item-main-link">The Latest Gadgets Revolutionizing the Industry</a></h6>
                                                            <span class="block text-textmuted dark:text-textmuted/50">Discover cutting-edge
                                                                technology and must-have gadgets. Stay ahead in the tech
                                                                world with our carefully curated list of innovative
                                                                devices.</span>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Shop
                                                                Now</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Top
                                                                10 Picks</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">Guilt-Free Goodness</a></span>
                                                            <a href="javascript:void(0);"
                                                                class="link-success">http://www.healthyrecipeshub.com</a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <h6 class="font-semibold mb-1"><a href="javascript:void(0)"
                                                                    class="searched-item-main-link"> Tasty Recipes for a Health-Conscious Lifestyle</a></h6>
                                                            <span class="block text-textmuted dark:text-textmuted/50">Find a variety of
                                                                nutritious recipes to support your well-being. From
                                                                breakfast to dinner, we have a tasty meals
                                                                that prioritize your health.</span>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Browse
                                                                Recipes</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Nutrition
                                                                Tips</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">Globetrotter’s Dream</a></span>
                                                            <a href="javascript:void(0);"
                                                                class="link-success">http://www.travelexplorer.com</a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <h6 class="font-semibold mb-1"><a href="javascript:void(0)"
                                                                    class="searched-item-main-link">Experience Unforgettable Adventures Across Continents</a></h6>
                                                            <span class="block text-textmuted dark:text-textmuted/50">Plan your next adventure
                                                                with Travel Explorer. Discover hidden gems, travel tips,
                                                                and  destinations to create memories that last a
                                                                lifetime.</span>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Explore
                                                                Destinations</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Travel
                                                                Guides</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">A Blissful Journey Through the Lens</a></span>
                                                            <a href="javascript:void(0);"
                                                                class="link-success">http://www.natureblissphotos.com</a>
                                                        </div>
                                                        <div class="mb-3">
                                                            <span class="mb-2 block"><a href="javascript:void(0)"
                                                                    class="font-medium">Search Related Images :</a></span>
                                                            <div class="flex items-start gap-3 flex-wrap">
                                                                <div>
                                                                    <figure class="figure mb-0">
                                                                        <a class="avatar "
                                                                            href="javascript:void(0);">
                                                                            <img class="img-fluid rounded card-img"
                                                                                src="{{asset('build/assets/images/media/media-59.jpg')}}"
                                                                                alt="...">
                                                                        </a>
                                                                    </figure>
                                                                </div>
                                                                <div>
                                                                    <figure class="figure mb-0">
                                                                        <a class="avatar "
                                                                            href="javascript:void(0);">
                                                                            <img class="img-fluid rounded card-img"
                                                                                src="{{asset('build/assets/images/media/media-60.jpg')}}"
                                                                                alt="...">
                                                                        </a>
                                                                    </figure>
                                                                </div>
                                                                <div>
                                                                    <figure class="figure mb-0">
                                                                        <a class="avatar "
                                                                            href="javascript:void(0);">
                                                                            <img class="img-fluid rounded card-img"
                                                                                src="{{asset('build/assets/images/media/media-61.jpg')}}"
                                                                                alt="...">
                                                                        </a>
                                                                    </figure>
                                                                </div>
                                                                <div>
                                                                    <figure class="figure mb-0">
                                                                        <a class="avatar "
                                                                            href="javascript:void(0);">
                                                                            <img class="img-fluid rounded card-img"
                                                                                src="{{asset('build/assets/images/media/media-62.jpg')}}"
                                                                                alt="...">
                                                                        </a>
                                                                    </figure>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Shop
                                                                Now</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Trend
                                                                Alerts</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">Style Revolution</a></span>
                                                            <a href="javascript:void(0);"
                                                                class="link-success">http://www.fashionfinds.com</a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <h6 class="font-semibold mb-1"><a href="javascript:void(0)"
                                                                    class="searched-item-main-link">Upgrade Your Wardrobe with the Hottest Trends</a></h6>
                                                            <span class="block text-textmuted dark:text-textmuted/50">Stay in vogue with Fashion
                                                                Finds. Explore a curated selection of clothing,
                                                                accessories, and style tips to express your unique
                                                                fashion sense.</span>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Shop
                                                                Now</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Trend
                                                                Alerts</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="xl:col-span-4 col-span-12">
                                        <div class="box overflow-hidden">
                                            <div class="box-body">
                                                <div class="flex items-start justify-between p-3 bg-light flex-wrap xxl:flex-nowrap">
                                                    <div>
                                                        <div class="mb-2">
                                                            <span class="block font-medium"><a
                                                                    href="javascript:void(0);">Interstellar Reading</a></span>
                                                            <a href="javascript:void(0);"
                                                                class="link-success">http://www.sci-fibooks.com</a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <h6 class="font-semibold mb-1"><a href="javascript:void(0)"
                                                                    class="searched-item-main-link"> The Best Science Books for a Journey Beyond Earth</a></h6>
                                                            <span class="block text-textmuted dark:text-textmuted/50">Dive into the realms of
                                                                imagination with our collection of mind-bending science
                                                                fiction novels. Embark on epic adventures beyond the
                                                                stars.</span>
                                                        </div>
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Explore
                                                                Books</a>
                                                            <a href="javascript:void(0);"
                                                                class="link-primary link-offset-2 link-underline-opacity-10 link-underline-opacity-100-hover text-decoration-underline">Author
                                                                Interviews</a>
                                                        </div>
                                                    </div>
                                                    <div class="ti-dropdown hs-dropdown">
                                                        <a aria-label="anchor" href="javascript:void(0);" class="ti-dropdown-toggle hs-dropdown-toggle !p-0"
                                                            data-bs-toggle="dropdown">
                                                            <i class="ri-more-2-fill !text-[1.25rem] text-textmuted dark:text-textmuted/50"></i>
                                                        </a>
                                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Week</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Day</a></li>
                                                            <li><a class="ti-dropdown-item"
                                                                    href="javascript:void(0);">Year</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    <nav aria-label="..." class="me-4 mb-4">
                                        <ul class="ti-pagination justify-end">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                            </li>
                                            <li class="page-item"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">1</a></li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link active px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">2</a>
                                            </li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">3</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                                <div id="search-images" class="hidden" role="tabpanel">
                                    <div class="box">
                                        <div class="box-body pb-0">
                                            <div class="flex gap-3 mb-3 flex-wrap">
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-25.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Background</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-26.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Green Nature</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-27.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Templates</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-28.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Decoration</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-29.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Technology</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-30.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Web Page</span>
                                                    </div>
                                                    <div class="border p-2 flex gap-2 items-center rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                    <span class="avatar avatar-sm">
                                                        <img src="{{asset('build/assets/images/media/media-31.jpg')}}" alt="img">
                                                    </span>
                                                    <span>Responsive</span>
                                                    </div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-40.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-40.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Tech Gadgets</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Innovative Marvels</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-41.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-41.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Healthy Recipes</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Nutrient Nourish</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-42.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-42.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border  avatar-rounded rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Travel Explorer</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Global Wander</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-43.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-43.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Fashion Finds</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Chic Styles</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-44.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-44.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Nature Photography</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Wild Beauty</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-45.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-45.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Future Tales</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Innovative Marvels</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-46.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-46.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Science Fiction Books</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Future Tales</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="lg:col-span-3 md:col-span-3 sm:col-span-6 col-span-12">
                                                    <a href="{{asset('build/assets/images/media/media-60.jpg')}}"
                                                        class="glightbox box search-images-card border border-defaultborder dark:border-defaultborder/10" data-gallery="gallery1">
                                                        <img src="{{asset('build/assets/images/media/media-60.jpg')}}" alt="image">
                                                        <div class="p-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <div class="avatar avatar-sm bg-light border avatar-rounded rounded-sm  border-defaultborder dark:border-defaultborder/10">
                                                                    <img src="{{asset('build/assets/images/company-logos/6.png')}}" alt="">
                                                                </div>
                                                                <div class="figure-caption text-[13px] mb-1 font-semibold text-dark">
                                                                    Fitness Fanatics</div>
                                                            </div>
                                                            <div class="text-xs text-textmuted dark:text-textmuted/50">Active Vibes</div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12 mb-4 flex justify-center">
                                                    <button class="ti-btn ti-btn-soft-info btn-loader flex justify-center mx-auto">
                                                        <span class="me-2">Loading</span>
                                                        <span class="loading"><i class="ri-loader-4-line text-[1rem] animate-spin"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="search-books" class="hidden" role="tabpanel">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10">
                                                                            <img src="{{asset('build/assets/images/media/books/6.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">The Universe in a Nutshell</a></h6>
                                                                        <a href="javascript:void(0);">F. Scott
                                                                            Fitzgerald</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent">Classic</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent">Fiction</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-success-transparent">Jazz
                                                                    Age</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">May 10, 1925</span></div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10 ">
                                                                            <img src="{{asset('build/assets/images/media/books/1.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">Quantum Physics for Dummies</a></h6>
                                                                        <a href="javascript:void(0);">Harper Lee</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent">Fiction</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent">Legal</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-success-transparent">Southern
                                                                    Gothic</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">July 11, 1960</span></div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10">
                                                                            <img src="{{asset('build/assets/images/media/books/2.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">The Immortal Life of Henrietta Lacks</a></h6>
                                                                        <a href="javascript:void(0);">George Orwell</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent">Dystopian</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent">Political</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-success-transparent">Science
                                                                    Fiction</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">June 8, 1949</span></div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10">
                                                                            <img src="{{asset('build/assets/images/media/books/3.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">An Intimate History</a>
                                                                        </h6>
                                                                        <a href="javascript:void(0);">J.R.R. Tolkien</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent">Fantasy</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent">Adventure</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">September 21, 1937</span>
                                                                </div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10">
                                                                            <img src="{{asset('build/assets/images/media/books/4.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">The Big Picture</a></h6>
                                                                        <a href="javascript:void(0);">Dan Brown</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent">Mystery</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent">Thriller</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-success-transparent">Conspiracy</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">March 18, 2003</span></div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                    <div class="box shadow-none border  border-defaultborder dark:border-defaultborder/10">
                                                        <div class="box-body">
                                                            <div
                                                                class="flex items-start flex-wrap gap-3 justify-between">
                                                                <div class="flex items-center">
                                                                    <div>
                                                                        <span
                                                                            class="avatar avatar-lg avatar-rounded bg-primary bg-opacity-10">
                                                                            <img src="{{asset('build/assets/images/media/books/5.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div class="ms-2">
                                                                        <h6
                                                                            class="font-medium mb-0 flex items-center">
                                                                            <a href="javascript:void(0);">Why Evolution Is True</a></h6>
                                                                        <a href="javascript:void(0);">Jane Austen</a>
                                                                    </div>
                                                                </div>
                                                                <div class="ti-btn-list">
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-primary/10  !me-0 text-primary"> <i class="ri-heart-3-fill align-middle"></i> <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top"> Add to favourite </span> </a>
                                                                    </div>
                                                                    <div class="hs-tooltip ti-main-tooltip !me-0">
                                                                        <a href="javascript:void(0);" class="ti-btn ti-btn-sm ti-btn-icon bg-secondary/10  !me-0 text-secondary"><i
                                                                            class="ri-star-fill"></i><span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm" role="tooltip" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(928px, -379px);" data-popper-placement="top">Featured Book</span> </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="popular-tags my-3">
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-primary-transparent text-primary">Classic</a>
                                                                <a href="javascript:void(0);"
                                                                    class="badge rounded-full bg-secondary-transparent text-secondary">Romance</a>
                                                            </div>
                                                            <div class="flex justify-between flex-wrap gap-2">
                                                                <div><span class="text-textmuted dark:text-textmuted/50">Published On</span> - <span
                                                                        class="font-medium mb-0">January 28, 1813</span></div>
                                                                <a href="javascript:void(0);"
                                                                    class="text-primary font-semibold text-sm">
                                                                    Preview <i class="fe fe-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12 flex justify-center">
                                                    <button class="ti-btn ti-btn-soft-info btn-loader mx-auto flex justify-center">
                                                        <span class="me-2">Loading</span>
                                                        <span class="loading"><i class="ri-loader-4-line text-[1rem] animate-spin"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="search-news" class="hidden" role="tabpanel">
                                    <div class="grid grid-cols-12 sm:gap-x-6">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-26.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-primary-transparent mb-2">Business</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">Scientists Discover New
                                                                Species of Glowing Fish in Unexplored Ocean Depths</span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-27.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-secondary-transparent mb-2">Technical</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">Tech Giants Collaborate on
                                                                Revolutionary AI Project for Environmental Conservation</span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-28.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-success-transparent mb-2">Gaming</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">Historic Space Mission:
                                                                Astronauts Successfully Land on Mars</span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-29.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-info-transparent mb-2">News</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">Global Summit Addresses
                                                                Cybersecurity Threats in an Interconnected World</span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-30.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-warning-transparent mb-2">Cultural</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">Cultural Phenomenon:
                                                                Virtual Reality Concerts Take the Music Industry by Storm</span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-31.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-danger-transparent mb-2">Music</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">
                                                                Record-Breaking Heatwave Sweeps Across Europe
                                                                </span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-32.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-danger-transparent mb-2">Social</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">
                                                                New Legislation Aims to Tackle Growing Plastic Waste Crisis
                                                                </span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="box">
                                                <div class="box-body">
                                                <div class="flex gap-3 items-center flex-wrap">
                                                    <span class="avatar avatar-xxl"><img src="{{asset('build/assets/images/media/media-33.jpg')}}" alt="img"></span>
                                                    <div>
                                                        <a href="javascript:void(0);" class="stretched-link"></a>
                                                        <span class="badge bg-primary-transparent mb-2">Nature</span>
                                                        <div class="mb-1">
                                                            <span class="h6 !font-semibold mb-0">
                                                                Global Leaders Gather to Address Rising Geopolitical Tension
                                                                </span>
                                                        </div>
                                                        <div class="flex gap-4 items-center">
                                                            <span class="block text-[13px]"><i class="ri-shield-user-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                            <span class="block text-[13px]"><i class="ri-calendar-line text-textmuted dark:text-textmuted/50 me-1"></i>25,Jan 2024 - 12:45AM</span>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    <nav aria-label="..." class="me-4 sm:mb-0 !mb-4">
                                        <ul class="ti-pagination justify-end !mb-4">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]">Previous</a>
                                            </li>
                                            <li class="page-item"><a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">1</a></li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link active px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">2</a>
                                            </li>
                                            <li class="page-item " aria-current="page">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]"
                                                    href="javascript:void(0);">3</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link bg-white dark:bg-bodybg px-3 py-[0.375rem]" href="javascript:void(0);">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                                <div id="search-videos" class="hidden" role="tabpanel">
                                    <div class="box">
                                        <div class="box-body pb-0">
                                            <div class="grid grid-cols-12 gap-x-6 gap-y-4">
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/HWvHA2FY8Ok?si=Bf-6pyMAcBG-_dR0"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Valex - Bootstrap 5 Admin & Dashboard HTML Template</div>
                                                            </div>
                                                            <a href="https://www.spruko.com/demo/valex/" target="_blank"
                                                                class="text-xs link-primary underline">https://www.spruko.com/demo/valex/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/Zx1HjMhcQdE?si=Nhbu6XA2PoyAlYhy"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Azea - Admin & Dashboard Bootstrap 5 HTML5 Template</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/azea/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/azea/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/JP_os1DC1MQ?si=qyUJRBl7ZJBhR_P5"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    XINTRA - HTML Installation & Usage process</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/xintra/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/xintra/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/-lDlbQ7DiCI?si=-GRS_5Dco6Qc5ius"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Sash - Admin and Dashboard Multipurpose HTML Advanced
                                                                    Template</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/sash/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/sash/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/JP_os1DC1MQ?si=qyUJRBl7ZJBhR_P5"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Xintra - Bootstrap 5 Admin & Dashboard HTML5 Template</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/xintra/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/xintra/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/bVRW4Li8inE?si=pOpS9ep2Hn3cGL3y"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Zanex - Bootstrap 5 Admin & Dashboard HTML5 Template</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/zanex/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/zanex/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/HyFRnNIovUA?si=F--5ve0s5zfLuZK5"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Dayone - Bootstrap 5 HRM, Employee & Project Admin Dashboard HTML Template</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/dayone/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/dayone/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <div class="p-4 border border-defaultborder dark:border-defaultborder/10 rounded-sm">
                                                        <div class="ratio  aspect-video">
                                                            <iframe
                                                                src="https://www.youtube.com/embed/prSkLfxlFDY?si=IKoJ0AUUYA9-UToN"
                                                                title="YouTube video player"
                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                allowfullscreen></iframe>
                                                        </div>
                                                        <div class="p-2 bg-light">
                                                            <div class="flex items-center gap-1">
                                                                <div
                                                                    class="figure-caption text-[13px] font-medium text-defaulttextcolor truncate">
                                                                    Uhelp - Installation Process - Helpdesk Technical Assistance Laravel Support Ticketing System</div>
                                                            </div>
                                                            <a href="https://spruko.com/demo/zanex/" target="_blank"
                                                                class="text-xs link-primary underline">https://spruko.com/demo/Uhelp/</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12 flex justify-center my-4">
                                                    <button type="button" class="ti-btn bg-info/10 text-info ti-btn-loader">
                                                        <span class="me-2">Loading</span> <span class="loading"><i
                                                                class="ri-loader-4-line text-[1rem] animate-spin"></i></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

@endsection

@section('scripts')
	
        <!-- Search Results JS -->
        <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>
        @vite('resources/assets/js/search-results.js')

@endsection
