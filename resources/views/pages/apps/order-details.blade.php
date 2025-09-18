
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Order Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Ecommerce</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Order Details</li>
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
                        <div class="xl:col-span-8 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xl:col-span-12 col-span-12">
                                    <div class="box">
                                        <div class="box-header flex justify-between">
                                            <div class="box-title">
                                                Item Summery
                                            </div>
                                            <div class="flex flex-wrap gap-2 items-center">
                                                <div>
                                                    <input class="form-control" type="text" placeholder="Search Here" aria-label=".form-control-sm example">
                                                </div>
                                                <div class="ti-dropdown hs-dropdown">
                                                    <a href="javascript:void(0);" class="ti-btn ti-btn-primary ti-btn-sm btn-wave waves-effect waves-light ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> Sort By<i class="ri-arrow-down-s-line align-middle ms-1 inline-block"></i>
                                                    </a>
                                                    <ul class="ti-dropdown-menu hs-dropdown-menu hidden" role="menu">
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Low Price</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">High Price</a></li>
                                                        <li><a class="ti-dropdown-item" href="javascript:void(0);">Quantity</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-body p-0">
                                            <div class="table-responsive">
                                                <table class="table text-nowrap">
                                                    <thead>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="col">Item</th>
                                                            <th scope="col">Category</th>
                                                            <th scope="col">Tracking ID</th>
                                                            <th scope="col">Price</th>
                                                            <th scope="col">Color</th>
                                                            <th scope="col">Quantity</th>
                                                            <th scope="col">Total Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-3">
                                                                        <span class="avatar avatar-lg bg-light">
                                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/3.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <div class="mb-1 text-sm font-semibold">
                                                                            <a href="javascript:void(0);">Alarm Clock</a>
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <span
                                                                                class="text-textmuted dark:text-textmuted/50">Dolce &amp; Gabbana</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="">Electronics</span>
                                                            </td>
                                                            <td><a href="javascript:void(0);"
                                                                    class="text-primary">SPK1218153635</a></td>
                                                            <td>
                                                                <span class="text-[15px] font-semibold">$1,249</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-primary-transparent">Navy Blue</span>
                                                            </td>
                                                            <td>1</td>
                                                            <td>$1,249</td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-3">
                                                                        <span class="avatar avatar-lg bg-light">
                                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/9.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <div class="mb-1 text-sm font-semibold">
                                                                            <a href="javascript:void(0);">Ladies Stylish Shoe</a>
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <span
                                                                                class="text-textmuted dark:text-textmuted/50">Adidas</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="">Footware</span>
                                                            </td>
                                                            <td><a href="javascript:void(0);"
                                                                    class="text-primary">SPK3789423789</a></td>
                                                            <td>
                                                                <span class="text-[15px] font-semibold">$499</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary-transparent">Orange</span>
                                                            </td>
                                                            <td>2</td>
                                                            <td>$998</td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-3">
                                                                        <span class="avatar avatar-lg bg-light">
                                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/2.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <div class="mb-1 text-sm font-semibold">
                                                                            <a href="javascript:void(0);">
                                                                                ComfortSeat Wooden Sofa</a>
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <span
                                                                                class="text-textmuted dark:text-textmuted/50">Reformation</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="">Furniture</span>
                                                            </td>
                                                            <td><a href="javascript:void(0);"
                                                                    class="text-primary">SPK1120324532</a></td>
                                                            <td>
                                                                <span class="text-[15px] font-semibold">$799</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-success-transparent">Light Green</span>
                                                            </td>
                                                            <td>1</td>
                                                            <td>$799</td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-3">
                                                                        <span class="avatar avatar-lg bg-light">
                                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/6.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <div class="mb-1 text-sm font-semibold">
                                                                            <a href="javascript:void(0);">
                                                                                ComfortWalk Ultra Men's Shoe</a>
                                                                        </div>
                                                                        <div class="mb-1">
                                                                        <span
                                                                                class="text-textmuted dark:text-textmuted/50">Urban Outfitters</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="">Footware</span>
                                                            </td>
                                                            <td><a href="javascript:void(0);"
                                                                    class="text-primary">SPK1120324532</a></td>
                                                            <td>
                                                                <span class="text-[15px] font-semibold">$799</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-info-transparent">Purple</span>
                                                            </td>
                                                            <td>1</td>
                                                            <td>$799</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="flex items-center">
                                                                    <div class="me-3">
                                                                        <span class="avatar avatar-lg bg-light">
                                                                            <img src="{{asset('build/assets/images/ecommerce/jpg/8.jpg')}}"
                                                                                alt="">
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <div class="mb-1 text-sm font-semibold">
                                                                            <a href="javascript:void(0);">
                                                                            Red Flower Pot</a>
                                                                        </div>
                                                                        <div class="mb-1">
                                                                        <span
                                                                                class="text-textmuted dark:text-textmuted/50">Patagonia</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="">Decoration</span>
                                                            </td>
                                                            <td><a href="javascript:void(0);"
                                                                    class="text-primary">SPK1120324532</a></td>
                                                            <td>
                                                                <span class="text-[15px] font-semibold">$799</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-warning-transparent">Yellow</span>
                                                            </td>
                                                            <td>1</td>
                                                            <td>$799</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <div class="ti-btn-list float-end flex gap-2">
                                                <button type="button" class="ti-btn ti-btn-secondary btn-wave ti-btn-sm"
                                                    onclick="javascript:window.print();"><i
                                                        class="ri-printer-line me-1 align-middle inline-block"></i>Print</button>
                                                <button type="button" class="ti-btn ti-btn-primary btn-wave ti-btn-sm"><i
                                                        class="ri-share-forward-line me-1 align-middle inline-block"></i>Share
                                                    Details</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body !p-0">
                                            <div class="flex items-center justify-between p-3 border-b border-defaultborder dark:border-defaultborder/10">
                                                <span class="text-[17px] font-semibold">Order Summary</span>
                                                <span class="avatar avatar-sm bg-light border border-defaultborder dark:border-defaultborder/10"><i
                                                        class="ri-box-3-line text-dark dark:!text-defaulttextcolor/80 text-lg"></i></span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-semibold">Total Items :</div>
                                                            </td>
                                                            <td class="text-end"> 06 </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-semibold">Applied Coupon :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="badge bg-success-transparent">SP0578A</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-semibold">Delivery Fees :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-danger">+$29</span> </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-semibold">Sub Total :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">$3,799</span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Total Price :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-base font-semibold">$3,129</span> </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body !p-0">
                                            <div class="flex items-center justify-between p-3 border-b border-defaultborder dark:border-defaultborder/10">
                                                <span class="text-[17px] font-semibold">Delivery Address</span>
                                                <span class="avatar avatar-sm bg-light border border-defaultborder dark:border-defaultborder/10"><i class="ri-map-pin-user-line text-dark dark:!text-defaulttextcolor/80 text-lg"></i></span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Adress Line :</div>
                                                            </td>
                                                            <td class="text-end"> 14 Angle colony </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Flat/Building Name :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">srinivas Nivas</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">District Name :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">Hyderabad</span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">State Name :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">Telangana</span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Pincode :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">535124</span> </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 col-span-12">
                                    <div class="box">
                                        <div class="box-body p-0">
                                            <div class="flex items-center justify-between p-3 border-b border-defaultborder dark:border-defaultborder/10">
                                                <span class="text-[17px] font-semibold">Customer Details</span>
                                                <span class="avatar avatar-sm bg-light border border-defaultborder dark:border-defaultborder/10"><i class="ri-profile-line text-dark dark:!text-defaulttextcolor/80 text-lg"></i></span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Full Name :</div>
                                                            </td>
                                                            <td class="text-end"> Lucas Hayes  </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Email Id :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium text-primary underline">lucas123@gmail.com</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Phone Number :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">+12764845456</span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Available Time :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">9:00 AM - 6:00 PM</span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="font-semibold">Billing Adress :</div>
                                                            </td>
                                                            <td class="text-end"> <span class="text-sm font-medium">sr nagar,Vizag,535124</span> </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Order Tracking
                                    </div>
                                    <p class="mb-0">
                                        <span class="">Order ID :</span>
                                        <span class="text-primary">#115876</span>
                                    </p>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 border-b border-defaultborder dark:border-defaultborder/10 mb-2">
                                        <div class="md:col-span-12 col-span-12">
                                            <p class="mb-1 text-[17px] font-semibold">Out For Delivery</p>
                                            <p class="mb-4">
                                                <span class="text-textmuted dark:text-textmuted/50">Estimated Delivery Date :</span>
                                                <span class="text-dark dark:!text-defaulttextcolor/80 font-semibold">Monday, Jun 20</span>
                                            </p>
                                            <div class="p-4 rounded-sm border border-defaultborder dark:border-defaultborder/10 mb-4">
                                                <div class="flex">
                                                    <div class="progress progress-sm mb-4 w-25" role="progressbar" aria-label="Basic example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar" style="width: 100%"></div>
                                                    </div>
                                                    <div class="progress progress-sm mb-4 w-25" role="progressbar" aria-label="Basic example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar bg-secondary" style="width: 100%"></div>
                                                    </div>
                                                    <div class="progress progress-sm mb-4 w-25" role="progressbar" aria-label="Basic example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar bg-success" style="width: 100%"></div>
                                                    </div>
                                                    <div class="progress progress-sm mb-4 w-25" role="progressbar" aria-label="Basic example" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar bg-info" style="width: 50%"></div>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                                    <div class="xl:col-span-6 col-span-12">
                                                        <span class="mb-0 me-1 project-category category1">Preparing</span>
                                                        <span class="text-success font-semibold text-[13px]">
                                                            <span class="">(Completed)</span>
                                                        </span>
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12">
                                                        <span class="mb-0 me-1 project-category category2">Pickup</span>
                                                        <span class="text-success font-semibold text-[13px]">
                                                            <span class="">(Completed)</span>
                                                        </span>
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12">
                                                        <span class="mb-0 me-1 project-category category3">In Transit</span>
                                                        <span class="text-success font-semibold text-[13px]">
                                                            <span class="">(Completed)</span>
                                                        </span>
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12">
                                                        <span class="mb-0 me-1 project-category category4">Delivered</span>
                                                        <span class="text-info font-semibold text-[13px]">
                                                            <span class="">(Pending)</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-1 text-[17px] font-semibold">Shipment Progress :</p>
                                    <div class="order-track">
                                        <div class="hs-accordion-group" data-hs-accordion-always-open="">
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-one">
                                                <a href="javascript:void(0);" class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-one">
                                                    <div class="flex items-center mb-0 leading-none">
                                                        <div class="me-2 p-1 flex items-center justify-contet-center bg-primary-transparent rounded-full">
                                                            <i class="ri-circle-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="flex-fill ps-3">
                                                            <p class="font-semibold mb-1 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">June, 29 11:30 AM </p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-one"
                                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 ps-[3rem] pb-[1rem]"
                                                aria-labelledby="hs-basic-no-arrow-heading-one">
                                                    <div class="">
                                                        <p class="mb-0 text-textmuted">Label Created At
                                                            <a href="javascript:void(0);" class="font-weight-semibold text-primary">Hyderabad Office</a>
                                                            <span class="text-dark dark:!text-defaulttextcolor/80 font-semibold">SDNWS-NSW</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-two">
                                                <a href="javascript:void(0);" class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-two">
                                                    <div class="flex items-center mb-0 leading-none">
                                                        <div
                                                            class="me-2 p-1 flex items-center justify-contet-center bg-primary-transparent rounded-full">
                                                            <i class="ri-circle-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="flex-fill ps-3">
                                                            <p class="font-semibold mb-1 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">June, 30 12:43 AM</p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-two"
                                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 ps-[3rem] pb-[1rem]"
                                                aria-labelledby="hs-basic-no-arrow-heading-two">
                                                    <div class="">
                                                        <p class="mb-0 text-textmuted">Arrived at Hyderabad Local Fecility <span
                                                                class="font-semibold text-dark dark:!text-defaulttextcolor/80">- SUNDAY LOCAL CENTER</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-three">
                                                <a href="javascript:void(0);"
                                                class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-three">
                                                    <div class="flex items-center mb-0 leading-none">
                                                        <div
                                                            class="me-2 p-1 flex items-center justify-contet-center bg-primary-transparent rounded-full">
                                                            <i class="ri-circle-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="flex-fill ps-3">
                                                            <p class="font-semibold mb-1 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">June, 31 10:03 AM</p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-three"
                                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 ps-[3rem] pb-[1rem]"
                                                aria-labelledby="hs-basic-no-arrow-heading-three">
                                                    <div class="">
                                                        <p class="mb-0 text-textmuted">Product Taken By Delivery Agent <span
                                                                class="font-semibold text-dark dark:!text-defaulttextcolor/80">- Mr.Sudheerjan</span>
                                                        </p>
                                                        <span class="text-dark dark:!text-defaulttextcolor/80">Ph No: +8736497847</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-four">
                                                <a href="javascript:void(0);"
                                                class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-three">
                                                    <div class="flex items-center  leading-none">
                                                        <div
                                                            class="me-2 p-1 flex items-center justify-contet-center bg-primary-transparent rounded-full">
                                                            <i class="ri-circle-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="flex-fill ps-3">
                                                            <p class="font-semibold mb-1 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">July, 5 12:43 AM</p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-four"
                                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 ps-[3rem] pb-[1rem]"
                                                aria-labelledby="hs-basic-no-arrow-heading-three">
                                                    <div class="text-dark dark:!text-defaulttextcolor/80 mb-3">
                                                        <p class="mb-0">Arrived at Regional Hub <span
                                                                class="font-weight-semibold">Phoenix, AZ</span></p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Hyedrabad</span>
                                                    </div>
                                                    <div class="text-dark dark:!text-defaulttextcolor/80 mb-3">
                                                        <p class="mb-0">Departed from FedEx Distribution Center<span
                                                                class="font-weight-semibold">Memphis, TN</span> </p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Hyderbad</span>
                                                    </div>
                                                    <div class="text-dark dark:!text-defaulttextcolor/80">
                                                        <p class="mb-0">Arrived Salisnagar Near to your location </p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Hyderabad</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-five">
                                                <a href="javascript:void(0);"
                                                class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-three">
                                                    <div class="flex mb-2 leading-none">
                                                        <div
                                                            class="me-2 p-1 flex items-center justify-contet-center bg-primary-transparent rounded-full">
                                                            <i class="ri-circle-fill text-[10px]"></i>
                                                        </div>
                                                        <div class="flex-fill ps-3">
                                                            <p class="font-semibold mb-0 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">Out For Delivery</p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-five"
                                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 ps-[3rem] pb-[1rem]"
                                                aria-labelledby="hs-basic-no-arrow-heading-three">
                                                    <div class="text-dark dark:!text-defaulttextcolor/80">
                                                        <p class="mb-2">Your order is out for devlivery</p>
                                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">Nov 03, 2024, 15:36
                                                            (expected)</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hs-accordion mt-3 active" id="hs-basic-no-arrow-heading-six">
                                                <a href="javascript:void(0);"
                                                class="hs-accordion-toggle hs-accordion-active:text-primary items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                                aria-controls="hs-basic-no-arrow-collapse-three">
                                                    <div class="flex mb-2 leading-none">
                                                        <div
                                                        class="me-2 p-1 flex items-center justify-contet-center bg-light text-textmuted dark:text-textmuted/50 rounded-full">
                                                        <i class="ri-circle-fill text-[10px]"></i>
                                                    </div>
                                                        <div class="flex-fill flex justify-between items-center ps-3">
                                                            <p class="font-semibold mb-0 text-[15px] !text-defaulttextcolor dark:!text-defaulttextcolor/80">Delivered</p>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div id="hs-basic-no-arrow-collapse-six"
                                                class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                                aria-labelledby="hs-basic-no-arrow-heading-three">
                                                    
                                                </div>
                                            </div>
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
