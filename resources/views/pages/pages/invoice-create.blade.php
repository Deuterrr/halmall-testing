
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Create Invoice</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Invoice</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create Invoice</li>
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
                        <div class="xxl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="box-header md:flex block">
                                <div class="box-title">Create Invoice</div>
                                    <div class="ms-auto mt-md-0 mt-2">
                                        <button class="ti-btn ti-btn-sm ti-btn-primary !m-1">Save As PDF<i class="ri-file-pdf-line ms-1 align-middle inline-block"></i></button>
                                        <button class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-secondary !m-1"><i class="bi bi-plus-lg"></i></button>
                                        <button class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-success !m-1"><i class="bi bi-download"></i></button>
                                    </div>
                                </div>  
                                <div class="box-body">
                                    <div class="p-4 bg-light border rounded-sm border-defaultborder dark:border-defaultborder/10 mb-4">
                                        <div class="grid grid-cols-12 xl:gap-x-6 items-center">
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
                                            <div class="grid grid-cols-12 items-center mb-4">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="invoice-number" class="ti-form-label mb-0 ">Invoice ID :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                    <input type="text" class="ti-form-control" id="invoice-number" placeholder="Inv No" value="#SPK120219890">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 items-center mb-3">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="invoice-number" class="ti-form-label mb-0 ">Invoice Title :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                <input type="text" class="ti-form-control" placeholder="Choose date" value="SHOPPING INVOICE">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 items-center">
                                                <div class="xl:col-span-4 col-span-12">
                                                    <label for="invoice-number" class="ti-form-label mb-0 ">Due Amount :</label>
                                                </div>
                                                <div class="xl:col-span-8 col-span-12">
                                                    <input type="text" class="ti-form-control" placeholder="Choose date"  value="$2,570.42">
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="grid grid-cols-12 sm:gap-x-6">
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12">
                                                    <p class="font-semibold mb-2">
                                                        Billing To :
                                                    </p>
                                                    <div class="grid grid-cols-12 gap-y-2">
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="Company-Name" placeholder="Company Name" value="WCSRM SOFTWARE">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <textarea class="form-control" id="company-address" placeholder="Enter Address" rows="4"></textarea>
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="company-mail" placeholder="Company Email" value="">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="company-phone" placeholder="Phone Number" value="">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <textarea class="ti-form-control" id="invoice-subject" placeholder="Subject" rows="4"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-4 col-span-12">
                                                </div>
                                                <div class="xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-6 col-span-12 mt-sm-0 mt-3">
                                                    <p class="font-semibold mb-2">
                                                    Shipped To :
                                                    </p>
                                                    <div class="grid grid-cols-12 gap-y-2">
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="customer-Name" placeholder="Customer Name" value="Jack Miller">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <textarea class="ti-form-control" id="customer-address" placeholder="Enter Address" rows="3"></textarea>
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="customer-mail" placeholder="Customer Email" value="">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="customer-phone" placeholder="Phone Number" value="">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <input type="text" class="ti-form-control" id="zip-code" placeholder="Zip Code" value="">
                                                        </div>
                                                        <div class="xl:col-span-12 col-span-12">
                                                            <p class="font-semibold mb-2 mt-2">
                                                                Currency :
                                                            </p>
                                                            <select class="form-control" data-trigger name="invoice-currency" id="invoice-currency">
                                                                <option value="">Select Currency</option>
                                                                <option value="Armani">USD - (United States Dollar)</option>
                                                                <option value="Lacoste">BHD - (Bahraini Dinar)</option>
                                                                <option value="Puma">KWD - (Kuwaiti Dinar)</option>
                                                                <option value="Spykar">CHF - (Swiss Franc)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="table-responsive"> 
                                                <table class="ti-custom-table nowrap text-nowrap border border-defaultborder dark:border-defaultborder/10 mt-4"> 
                                                    <thead>
                                                        <tr class="bordr-b border-defaultborder dark:border-defaultborder/10">
                                                            <th>PRODUCT NAME</th>
                                                            <th>DESCRIPTION</th>
                                                            <th>QUANTITY</th>
                                                            <th>PRICE PER UNIT</th> 
                                                            <th>TOTAL</th>
                                                            <th>ACTION</th>
                                                        </tr> 
                                                    </thead> 
                                                    <tbody>
                                                        <tr class="bordr-b border-defaultborder dark:border-defaultborder/10"> 
                                                            <td>
                                                                <input type="text" class="ti-form-control" placeholder="Enter Product Name">
                                                            </td>
                                                            <td>
                                                                <textarea rows="1" class="ti-form-control" placeholder="Enter Description"></textarea>
                                                            </td>
                                                            <td class="invoice-quantity-container">
                                                                <div class="input-group border border-defaultborder dark:border-defaultborder/10 rounded-sm flex-nowrap">
                                                                    <button class="ti-btn ti-btn-icon ti-btn-primary input-group-text flex-auto product-quantity-minus"><i class="ri-subtract-line"></i></button>
                                                                    <input type="text" class="form-control form-control-sm border-0 text-center w-full" aria-label="quantity" id="product-quantity4" value="1">
                                                                    <button class="ti-btn ti-btn-icon ti-btn-primary input-group-text flex-auto product-quantity-plus"><i class="ri-add-line"></i></button>
                                                                </div>
                                                            </td>
                                                            <td><input class="ti-form-control" placeholder="" type="text" value="$60.00"></td>
                                                            <td><input class="ti-form-control" placeholder="" type="text" value="$120.00"></td>
                                                            <td>
                                                                <button class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger"><i class="ri-delete-bin-5-line"></i></button>
                                                            </td>
                                                        </tr> 
                                                        <tr class="bordr-b border-defaultborder dark:border-defaultborder/10"> 
                                                            <td>
                                                                <input type="text" class="ti-form-control" placeholder="Enter Product Name">
                                                            </td>
                                                            <td>
                                                                <textarea rows="1" class="ti-form-control" placeholder="Enter Description"></textarea>
                                                            </td>
                                                            <td class="invoice-quantity-container">
                                                                <div class="input-group border border-defaultborder dark:border-defaultborder/10 rounded-sm flex-nowrap">
                                                                    <button class="ti-btn ti-btn-icon ti-btn-primary input-group-text flex-auto product-quantity-minus"><i class="ri-subtract-line"></i></button>
                                                                    <input type="text" class="form-control form-control-sm border-0 text-center w-full" aria-label="quantity" id="product-quantity5" value="1">
                                                                    <button class="ti-btn ti-btn-icon ti-btn-primary input-group-text flex-auto product-quantity-plus"><i class="ri-add-line"></i></button>
                                                                </div>
                                                            </td>
                                                            <td><input class="ti-form-control" placeholder="Enter Amount" type="text"></td>
                                                            <td><input class="ti-form-control" placeholder="Enter Amount" type="text"></td>
                                                            <td>
                                                                <button class="ti-btn ti-btn-sm ti-btn-icon ti-btn-soft-danger"><i class="ri-delete-bin-5-line"></i></button>
                                                            </td>
                                                        </tr> 
                                                        <tr class="bordr-b border-defaultborder dark:border-defaultborder/10">
                                                            <td colspan="6" class="border-b-0"><a class="ti-btn ti-btn-light" href="javascript:void(0);"><i class="bi bi-plus-lg"></i> Add Product</a></td>
                                                        </tr>
                                                        <tr class="bordr-b border-defaultborder dark:border-defaultborder/10">
                                                            <td colspan="4"></td>
                                                            <td colspan="2">
                                                                <table class="ti-custom-table table-sm text-nowrap mb-0 table-borderless">
                                                                    <tbody>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-1">
                                                                                <div class="font-medium">Sub Total :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$1209.89">
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-1">
                                                                                <div class="font-medium">Avail Discount :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$29.98">
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-1">
                                                                                <div class="font-medium">Coupon Discount <span class="text-success">(10%)</span> :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$129.00">
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0" class="!py-1">
                                                                            <th scope="row">
                                                                                <div class="font-medium">Vat <span class="text-danger">(20%)</span> :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$258.00">
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-1">
                                                                                <div class="font-medium">Due Till Date :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$0.00">
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="!border-0">
                                                                            <th scope="row" class="!py-1">
                                                                                <div class="text-sm font-medium">Total :</div>
                                                                            </th>
                                                                            <td class="!py-1">
                                                                                <input type="text" class="ti-form-control invoice-amount-input !w-auto" placeholder="Enter Amount" value="$1,071.89">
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
                                                <textarea class="form-control" id="invoice-note" rows="4">Once the invoice has been verified by the accounts payable team and recorded, the only task left is to send it for approval before releasing the payment</textarea>
                                            </div>    
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer text-end">
                                    <button class="ti-btn ti-btn-secondary !m-1"><i class="ri-eye-line me-1 align-middle inline-block"></i>Preview</button>
                                    <button class="ti-btn ti-btn-primary !m-1">Send Invoice <i class="ri-send-plane-2-line ms-1 align-middle inline-block"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">
                                    Invoice Payment
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="grid grid-cols-12 gap-y-2">
                                                <div class="xxl:col-span-6 col-span-12 xxl:pe-2">
                                                    <div class="box mb-0 border border-defaultborder dark:border-defaultborder/10 card-style-6">
                                                        <div class="box-body px-3 py-2">
                                                            <div class="flex items-center justify-between mb-0">
                                                                <div class="grow">
                                                                UPI Payment
                                                                </div>
                                                                <div class="min-w-fit-content">
                                                                    <div class="flex gap-2">
                                                                        <input class="form-check-input" type="radio" id="address1" name="default-address" checked>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xxl:col-span-6 col-span-12 xxl:ps-2">
                                                    <div class="box border border-defaultborder dark:border-defaultborder/10 mb-0 card-style-6">
                                                        <div class="box-body px-3 py-2">
                                                            <div class="flex items-center justify-between mb-0">
                                                                <div class="grow">
                                                                    Credit Card
                                                                </div>
                                                                <div class="min-w-fit-content">
                                                                    <div class="flex gap-2">
                                                                        <input class="form-check-input" type="radio" id="address2" name="default-address">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <input type="text" class="ti-form-control" placeholder="Card Holder Name">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <input type="text" class="ti-form-control" id="invoice-payment-cardname" placeholder="Card Number" value="1234 5678 9087 XXXX">
                                            <label for="invoice-payment-cardname" class="ti-form-label mb-0"><a class="text-danger font-semibold text-[11px]" href="javascript:void(0);">Enter valid card number*</a></label>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <input type="text" class="ti-form-control mb-0" placeholder="Enter OTP">
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                    <div class="grid grid-cols-12 gap-y-2">
                                        <div class="xxl:col-span-6 col-span-12 xxl:pe-2">
                                            <label for="invoice-number" class="ti-form-label mb-2 ">Isuue Date :</label>
                                            <input type="text" class="ti-form-control" id="invoice-date-issued" placeholder="Choose date">
                                        </div>
                                        <div class="xxl:col-span-6 col-span-12 xxl:ps-2">
                                            <label for="invoice-number" class="ti-form-label mb-2 ">Due Date :</label>
                                            <input type="text" class="ti-form-control" id="invoice-date-due" placeholder="Choose date">
                                        </div>
                                        </div>
                                    </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <div class="alert alert-success" role="alert">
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
	
        <!-- Internal Create Invoice JS -->
        @vite('resources/assets/js/create-invoice.js')

@endsection
