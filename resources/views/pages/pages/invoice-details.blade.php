
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Invoice Details</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Invoice</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Invoice Details</li>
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
                    <div class="grid grid-cols-12 sm:gap-x-6">
                        <div class="xl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header md:flex block">
                                    <div class="box-title">Invoice  Details</div>
                                    <div class="ms-auto md:mt-0 mt-2">
                                        <button type="button" class="ti-btn ti-btn-sm ti-btn-secondary me-1" onclick="javascript:window.print();">Print<i class="ri-printer-line ms-1 align-middle inline-block"></i></button>
                                        <button type="button" class="ti-btn ti-btn-sm ti-btn-primary">Save As PDF<i class="ri-file-pdf-line ms-1 align-middle inline-block"></i></button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="p-4 bg-light border border-defaultborder dark:border-defaultborder/10 rounded-sm mb-4">
                                        <div class="grid grid-cols-12 sm:gap-x-6 items-center">
                                            <div class="xl:col-span-8 col-span-12">
                                                <div class="mb-2">
                                                    <img src="{{asset('build/assets/images/brand-logos/toggle-logo.png')}}" alt="">
                                                </div>
                                                <span class="badge bg-secondary-transparent mb-2">Invoice To</span>
                                                <p class="mb-1 font-semibold text-dark dark:text-defaulttextcolor/80">Nick Tamson K</p>
                                                <p class="text-textmuted dark:text-textmuted/50 mb-1">Office 220, 789 Market Street Downtown District</p>
                                                <p class="text-textmuted dark:text-textmuted/50 mb-1">New York, NY 11201, USA</p>
                                                <p class="text-textmuted dark:text-textmuted/50 mb-0">+1 (234) 567 8901, +44 (987) 654 3210</p>
                                            </div>
                                            <div class="xl:col-span-4 col-span-12">
                                            <div class="grid grid-cols-12  items-center mb-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label class="ti-form-label mb-0 ">Invoice ID :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                    #SPK120219890
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 items-center mb-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label class="ti-form-label mb-0 ">Invoice Title :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                    SHOPPING INVOICE
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 items-center">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label class="ti-form-label mb-0 ">Due Amount :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                    $2,570.42
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <p class="text-textmuted dark:text-textmuted/50 mb-2">
                                                        Billing From :
                                                    </p>
                                                    <p class="font-bold mb-1">
                                                        WCSRM SOFTWARE
                                                    </p>
                                                    <p class="mb-1 text-textmuted dark:text-textmuted/50">
                                                        Mig-1-11,Manroe street
                                                    </p>
                                                    <p class="mb-1 text-textmuted dark:text-textmuted/50">
                                                        Georgetown,Washington D.C,USA,200071
                                                    </p>
                                                    <p class="mb-1 text-textmuted dark:text-textmuted/50">
                                                        wcsrmtrust.ZYNIX@gmail.com
                                                    </p>
                                                    <p class="mb-1 text-textmuted dark:text-textmuted/50">
                                                        (555) 555-1234
                                                    </p>
                                                    <p class="text-textmuted dark:text-textmuted/50">For more information check for <a href="javascript:void(0);" class="text-primary font-medium"><u>GSTIN</u></a> Details.</p>
                                                </div>
                                                <div class="xl:col-span-6 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12 ms-auto mt-sm-0 mt-3">
                                                    <p class="text-textmuted dark:text-textmuted/50 mb-2">
                                                        Billing To :
                                                    </p>
                                                    <p class="font-bold mb-1">
                                                        Jack Miller
                                                    </p>
                                                    <p class="text-textmuted dark:text-textmuted/50 mb-1">
                                                        Lig-22-1,20 Covington Place
                                                    </p>
                                                    <p class="text-textmuted dark:text-textmuted/50 mb-1">
                                                        New Castle,de, United States,19320
                                                    </p>
                                                    <p class="text-textmuted dark:text-textmuted/50 mb-1">
                                                        jackmiller2134@gmail.com
                                                    </p>
                                                    <p class="text-textmuted dark:text-textmuted/50">
                                                        +1 202-918-2132
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="table-responsive">
                                                <table class="table nowrap text-nowrap border border-defaultborder dark:border-defaultborder/10 mt-0 rtl:me-1">
                                                    <thead>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <th scope="col">BRAND NAME</th>
                                                            <th scope="col">DESCRIPTION</th>
                                                            <th scope="col">QUANTITY</th>
                                                            <th scope="col">PRICE PER UNIT</th>
                                                            <th scope="col">TOTAL</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-medium">
                                                                    Dapzem &amp; Co (Sweatshirt)
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-textmuted dark:text-textmuted/50">
                                                                    Branded hoodie ethnic style
                                                                </div>
                                                            </td>
                                                            <td class="product-quantity-container">
                                                                2
                                                            </td>
                                                            <td>
                                                                $60
                                                            </td>
                                                            <td>
                                                                $120
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-medium">
                                                                    Denim Winjo (Jacket)
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-textmuted dark:text-textmuted/50">
                                                                    Vintage pure leather Jacket
                                                                </div>
                                                            </td>
                                                            <td class="product-quantity-container">
                                                                1
                                                            </td>
                                                            <td>
                                                                $249
                                                            </td>
                                                            <td>
                                                                $249
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-medium">
                                                                    Jimmy Lolfiger (Winter Coat)
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-textmuted dark:text-textmuted/50">
                                                                    Unisex jacket for men &amp; women
                                                                </div>
                                                            </td>
                                                            <td class="product-quantity-container">
                                                            1
                                                            </td>
                                                            <td>
                                                                $499
                                                            </td>
                                                            <td>
                                                                $499
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-medium">
                                                                    Blueberry &amp; Co
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-textmuted dark:text-textmuted/50">
                                                                    Light colored sweater form blueberry
                                                                </div>
                                                            </td>
                                                            <td class="product-quantity-container">
                                                                3
                                                            </td>
                                                            <td>
                                                                $299
                                                            </td>
                                                            <td>
                                                                $897
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td>
                                                                <div class="font-medium">
                                                                    Denim Corporation
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-textmuted dark:text-textmuted/50">
                                                                    Flap pockets denim jackets for men
                                                                </div>
                                                            </td>
                                                            <td class="product-quantity-container">
                                                                1
                                                            </td>
                                                            <td>
                                                                $599
                                                            </td>
                                                            <td>
                                                                $599
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                                            <td colspan="3"></td>
                                                            <td colspan="2">
                                                                <table class="ti-custom-table table-sm text-nowrap mb-0 table-borderless">
                                                                    <tbody>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0">Sub Total :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-[15px]">$2,364</p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0">Avail Discount :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-[15px]">$29.98</p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0">Coupon Discount <span class="text-success">(10%)</span> :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-[15px]">$236.40</p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0">Vat <span class="text-danger">(20%)</span> :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-[15px]">$472.80</p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0">Due Till Date :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-[15px]">$0</p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-2">
                                                                                <p class="mb-0 text-sm">Total :</p>
                                                                            </th>
                                                                            <td class="!py-2">
                                                                                <p class="mb-0 font-medium text-base text-success">$2,570.42</p>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div>
                                                <label for="invoice-note" class="ti-form-label">Note:</label>
                                                <textarea class="form-control form-control-light" id="invoice-note" rows="4">Once the invoice has been verified by the accounts payable team and recorded, the only task left is to send it for approval before releasing the payment</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer text-end">
                                    <button type="button" class="ti-btn ti-btn-success">Download <i class="ri-download-2-line ms-1 align-middle"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                        Invoice Payment
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <p class="text-sm font-medium mb-4">
                                            UPI Payment
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Name On Card :</span> Jack Miller
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Card Number :</span> 1234 5678 9087 XXXX
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Total Amount :</span> <span class="text-success font-medium text-sm">$2570.42</span>
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Issue Date :</span> 12,Oct 2024
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Due Date :</span> 29,Dec 2024 - <span class="text-danger text-xs font-medium">30 days due</span>
                                            </p>
                                            <p class="mb-4">
                                                <span class="font-medium text-textmuted dark:text-textmuted/50 text-xs">Invoice Status : <span class="badge bg-warning-transparent">Pending</span></span>
                                            </p>
                                            <div class="alert alert-warning" role="alert">
                                                Please Make sure to pay the invoice bill within 30 days.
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
	
        <script>
            function PrintMe(){
                window.print();
            }
        </script>

@endsection
