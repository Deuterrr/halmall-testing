
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Faq's</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Faq's</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="flex flex-wrap gap-2"> 
                            <button class="ti-btn ti-btn-soft-primary btn-wave  waves-effect waves-light !me-2 !mb-2"> 
                                <i class="bx bx-crown align-middle"></i> Plan Upgrade 
                            </button> 
                            <button class="ti-btn ti-btn-soft-secondary btn-wave me-0 waves-effect waves-light !mb-2"> 
                                <i class="ri-upload-cloud-line align-middle"></i> Export Report 
                            </button> 
                        </div>
                    </div>
                    <!-- End::page-header -->

                    <div class="container">
                        <!-- Start:: row-1 -->
                        <div class="grid grid-cols-12 gap-x-6">
                            <div class="xl:col-span-12 col-span-12">
                                <div class="grid grid-cols-12 gap-x-6">
                                    <div class="xl:col-span-12 col-span-12">
                                        <div class="bg-white dark:bg-bodybg rounded overflow-hidden mb-4">
                                            <div class="block faq-header p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                                <div class="text-center">
                                                    <h3 class="text-primary underline font-semibold mb-2">FAQs</h3>
                                                    <h4 class="mb-2 font-semibold">Frequently Asked Questions</h4>
                                                    <p class="text-sm mb-2 text-textmuted dark:text-textmuted/50">Whenever you're facing technical issues, seeking advice, or simply looking for guidance, our platform is here to lend a helping hand.</p>
                                                </div>
                                            </div>
                                            <div class="p-4">
                                                <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-3 col-span-12">
                                                    <nav class="flex flex-col space-y-2 whitespace-nowrap gap-3" aria-label="Tabs" data-hs-tabs-vertical="true" role="tablist">
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10  rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300 active" data-hs-tab="#theme-customization">
                                                        Order Placement
                                                        </button>
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10  rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#user-management">
                                                        Order Status
                                                        </button>
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10 rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#data-export">
                                                        Shipping and Delivery
                                                        </button>
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10 rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#troubleshooting">
                                                        Returns and Cancellations
                                                        </button>
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10 rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#security-authentication">
                                                        Product and Pricing
                                                        </button>
                                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white dark:hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-white dark:bg-bodybg text-center border text-defaulttextcolor border-defaultborder dark:border-defaultborder/10 rounded-sm hover:text-primary dark:text-[#8c9097] font-semibold text-[0.8125rem] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#general-settings">
                                                        Account and Privacy
                                                        </button>
                                                    </nav>
                                                </div>
                                                <div class="xl:col-span-9 col-span-12">
                                                    <div class="mt-1">
                                                    <div id="theme-customization" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-primary-transparent"><i class="ri-box-3-line text-lg"></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Order Placing</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help with Order Placing</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-one">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-one">
                                                                    1. How do I place an order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-one"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-one">
                                                                    <p class="">
                                                                        You can place an order by selecting the items you wish to purchase, adding them to your cart, and proceeding to checkout. Follow the prompts to enter your shipping and payment information. 
                                                                    </p>
                                                                </div>
                                                                </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-two">
                                                            <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-two">
                                                                2. Can I modify my order after placing it? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                            </button>
                                                            <div id="hs-basic-with-title-and-arrow-stretched-collapse-two"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-two">
                                                                <p class="">
                                                                    Once your order has been placed, it may be possible to make changes before it is processed. Please contact our customer support team as soon as possible to request any modifications. 
                                                                </p>
                                                            </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-two">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-three">
                                                                    3. What payment methods do you accept? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-three"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-three">
                                                                    <p class="">
                                                                        We accept a variety of payment methods including credit/debit cards, PayPal, and other online payment gateways. Please refer to our payment options at checkout for more details. 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-two">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-four">
                                                                4. How do I use a discount code or gift card? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-four"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-four">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    During checkout, you’ll see a field where you can enter your discount code or gift card number. Simply type in the code and click “Apply” to see the updated total. Make sure to check the terms and conditions of the discount code or gift card for any restrictions. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="user-management" class="hidden" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-secondary-transparent"><i class="ri-hourglass-line text-lg"></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Order Status</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help To Know Order Status</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-five">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-five">
                                                                    1. How can I check the status of my order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-five"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-five">
                                                                    <p class="">
                                                                        You can check your order status by logging into your account and navigating to the "Orders" section. You will find updates on your order’s progress, including shipping details. 
                                                                    </p>
                                                                </div>
                                                                </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-six">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-six">
                                                                    2. What does "Pending" mean for my order status? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-six"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-six">
                                                                    <p class="">
                                                                        The "Pending" status indicates that your order has been received but has not yet been processed or confirmed. We are currently reviewing your order details and preparing it for processing. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-seven">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-seven">
                                                                    3. What is "Partially Shipped" status? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-seven"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-seven">
                                                                    <p class="">
                                                                        "Partially Shipped" indicates that part of your order has been shipped, while the remaining items are still being processed. This may happen if you ordered multiple items and some are available sooner than others. 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-eight">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-eight">
                                                                4. Why is my order delayed? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-eight"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-eight">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    Delays can occur for a variety of reasons, including high order volumes, shipping carrier delays, or unexpected issues such as weather conditions. We strive to deliver your order as quickly as possible and will notify you of any significant delays. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="data-export" class="hidden" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-success-transparent"><i class="ri-truck-line text-lg"></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Shipping & Delevery</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help to know Delevery Details.</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-nine">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-nine">
                                                                    1. How long will it take to receive my order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-nine"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-nine">
                                                                    <p class="">
                                                                        Delivery times vary based on your location and the shipping method selected. Estimated delivery times will be provided at checkout and in your order confirmation email. 
                                                                    </p>
                                                                </div>
                                                                </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-ten">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-ten">
                                                                    2. Can I track my shipment? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-ten"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-ten">
                                                                    <p class="">
                                                                        Yes, once your order has been shipped, you will receive a tracking number via email. You can use this number to track your shipment through our courier’s website. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-eleven">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-eleven">
                                                                    3. What should I do if my order hasn’t arrived? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-eleven"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-eleven">
                                                                    <p class="">
                                                                        If your order has not arrived within the estimated delivery time, please contact our customer support team for assistance. Make sure to have your order number ready. 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twelve">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twelve">
                                                                4. What shipping methods do you offer? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-twelve"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[htwelve] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twelve">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    We offer various shipping methods including standard, expedited, and express shipping. The available options will be presented to you at checkout based on your location and the items in your cart. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="troubleshooting" class="hidden" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-warning-transparent"><i class="ri-close-circle-line text-lg"></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Return & Cancellations</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help to with Cancellations Details.</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-thirteen">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-thirteen">
                                                                    1. Can I cancel my order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-thirteen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-thirteen">
                                                                    <p class="">
                                                                        Orders can be cancelled if they have not yet been processed. Please contact customer support as soon as possible to cancel your order. 
                                                                    </p>
                                                                </div>
                                                                </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-fourteen">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-fourteen">
                                                                    2. How do I return an item? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-fourteen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-fourteen">
                                                                    <p class="">
                                                                        If you are not satisfied with your purchase, you can return it within the specified return period. Please visit our returns page for instructions on how to initiate a return. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-fifteen">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-fifteen">
                                                                    3. Will I receive a refund for my cancelled order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-fifteen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-fifteen">
                                                                    <p class="">
                                                                        Yes, if your order is cancelled, a refund will be issued to your original payment method. The time it takes for the refund to appear will depend on your payment provider. 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-sixteen">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-sixteen">
                                                                4. What is your return policy? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-sixteen"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[htwelve] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-sixteen">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    We accept returns within 30 days of the delivery date for most items, provided they are unused, in their original packaging, and with all tags attached. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="security-authentication" class="hidden" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-info-transparent"><i class="ri-price-tag-3-line text-lg"></i></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Product Pricing</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help to with Product Pricing.</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-seventeen">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-seventeen">
                                                                    1. Are all products available for immediate purchase? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-seventeen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-seventeen">
                                                                    <p class="">
                                                                        While most products are available for immediate purchase, some items may be on backorder or have limited stock. Availability will be indicated on the product page. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-eighteen">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-eighteen">
                                                                    2. Do you offer discounts or promotions? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-eighteen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-eighteen">
                                                                    <p class="">
                                                                        Yes, we periodically offer discounts and promotions. Sign up for our newsletter or follow us on social media to stay informed about upcoming deals. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-nineteen">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-nineteen">
                                                                    3. Do you offer customization or personalization options? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-nineteen"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-nineteen">
                                                                    <p class="">
                                                                        Yes, we offer customization and personalization options for select products. You can find these options on the product page, where you can specify your preferences 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twenty">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twenty">
                                                                4. Can I request a sample before purchasing? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-twenty"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[htwelve] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twenty">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    For certain products, such as fabric swatches or paint samples, we offer sample requests. Please check the product page or contact our customer support team to inquire about sample availability and request process. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="general-settings" class="hidden" role="tabpanel">
                                                        <div class="flex mb-3 items-center justify-between">
                                                            <div class="flex items-center gap-3 leading-none">
                                                                <span class="avatar avatar-md bg-danger-transparent"><i class="ri-settings-2-line text-lg"></i></span>
                                                                <div>
                                                                    <p class="!mb-1 text-[15px] font-semibold">Acount Privacy</p>
                                                                    <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Get help to with Acount Privacy.</span>
                                                                </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="font-medium underline text-primary">View All <i class="ri-arrow-right-line"></i></a>
                                                        </div>
                                                        <div class="hs-accordion-group py-2">
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twentyone">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twentyone">
                                                                    1. Do I need an account to place an order? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-twentyone"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twentyone">
                                                                    <p class="">
                                                                        You can place an order as a guest, but creating an account allows you to track orders, save shipping information, and receive special offers.  
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twentytwo">
                                                                <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twentytwo">
                                                                    2. Is my payment information secure? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-twentytwo"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twentytwo">
                                                                    <p class="">
                                                                        Yes, you can set a default landing page. In the "User Settings" or "General Settings," find the option to specify the default page users will see upon login. 
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twentythree">
                                                                    <button
                                                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twentythree">
                                                                    3. What should I do if I forget my password? 
                                                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m18 15-6-6-6 6" />
                                                                    </svg>
                                                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="m6 9 6 6 6-6" />
                                                                    </svg>
                                                                    </button>
                                                                    <div id="hs-basic-with-title-and-arrow-stretched-collapse-twentythree"
                                                                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                                    aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twentythree">
                                                                    <p class="">
                                                                        If you've forgotten your password, click on the "Forgot Password" link on the login page. Enter your registered email address, and we'll send you a link to reset your password. Follow the instructions in the email to set a new password. 
                                                                    </p>
                                                                    </div>
                                                            </div>
                                                            <div class="hs-accordion border rounded-sm px-4 mb-3 border-defaultborder dark:border-defaultborder/10" id="hs-basic-with-title-and-arrow-stretched-heading-twentyfour">
                                                                <button
                                                                class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                                aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-twentyfour">
                                                                4. How do I update my account information? 
                                                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m18 15-6-6-6 6" />
                                                                </svg>
                                                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    htwelve="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="m6 9 6 6 6-6" />
                                                                </svg>
                                                                </button>
                                                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-twentyfour"
                                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[htwelve] duration-300"
                                                                aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-twentyfour">
                                                                <p class="text-gray-800 dark:text-gray-200">
                                                                    To update your account information, log in to your account and navigate to the "Account Settings" or "Profile" section. Here, you can update your personal details, contact information, and preferences. Be sure to save your changes before exiting. 
                                                                </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="box shadow-none bg-primary-transparent">
                                                <div class="box-body !p-6 text-center">
                                                    <div>
                                                        <div class="avatar-list-stacked mb-2 justify-center">
                                                            <span class="avatar avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img" class="p-1 bg-light">
                                                            </span>
                                                            <span class="avatar avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/8.jpg')}}" alt="img" class="p-1 bg-light">
                                                            </span>
                                                            <span class="avatar avatar-rounded">
                                                                <img src="{{asset('build/assets/images/faces/2.jpg')}}" alt="img" class="p-1 bg-light">
                                                            </span>
                                                        </div>
                                                        <h5 class="font-semibold mb-2">Still Have Questions? We're Here to Help!</h5>
                                                        <span class="block text-[13px] text-textmuted dark:text-textmuted/50 mb-2">
                                                            Contact our support team for personalized assistance. Your satisfaction is our priority!
                                                            Write your question below and we'll get back to you shortly.
                                                        </span>
                                                        <button class="ti-btn ti-btn-primary ">Chat With Us</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End:: row-1 -->
                    </div>

@endsection

@section('scripts')
	


@endsection
