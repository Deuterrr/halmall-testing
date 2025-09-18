
@extends('layouts.master')

@section('styles')

<!-- glightbox Css -->
<link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

<!-- Swiper Css -->
<link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')

<!-- Start::page-header -->
<div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
    <div>
        <h1 class="page-title font-medium text-lg mb-2">Daftar Pesanan</h1>
        <nav aria-label="nav1">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Pesanan</li>
            </ol>
        </nav>
    </div>
</div>
<!-- End::page-header -->

<div class="box">
    <div class="box-header justify-between">
        <div class="box-title">
            All Orders List
        </div>
    </div>
    <div class="box-body p-0">
        
        <div class="p-4">
            <div id="allorders-pane" role="tabpanel" >
                <div class="grid grid-cols-12 sm:gap-x-6">
                    <div class="xxl:col-span-12 xl:col-span-12 col-span-12">
                        <div class="rounded border border-defaultborder dark:border-defaultborder/10 box">
                            <div class="px-3 py-2 border-b border-defaultborder dark:border-defaultborder/10 bg-light flex flex-col items-center justify-between">
                                <span class="font-semibold">No.Pesanan : #139845</span>
                            </div>
                            <div class="border-b border-defaultborder dark:border-defaultborder/10 flex flex-wrap items-center justify-between p-3">
                                <div class="xl:w-1/2 items-center">
                                    <div>
                                        <p class="mb-1 font-semibold text-[15px]">Pembelian oleh Wahyudi Hidayat</p>
                                        <p class="mb-1 font-semibold text-[15px]">Total : Rp 500.000</p>
                                        <p class="mb-1 text-textmuted dark:text-textmuted/50 text-[13px]">Tgl Pesanan : 02/09/2024 12:12:00</p>
                                        
                                        {{-- <p>Mohon kirim sebelum 27/08/2025 untuk menghindari keterlambatan pengiriman.</p> --}}
                                    </div>
                                </div>
                                <div class="xl:w-1/2 items-center">
                                    <div class="p2 gap-2 flex-wrap">
                                        <button type="button" class="ti-btn ti-btn-success label-ti-btn">
                                            <i class="ri-chat-smile-line label-ti-btn-icon  me-2"></i>
                                            Terima
                                        </button>
                                        
                                        <button type="button" class="ti-btn ti-btn-danger label-ti-btn">
                                            <i class="fe fe-x label-ti-btn-icon me-2"></i>
                                            Tolak
                                        </button> 
                                    </div>
                                    <div class="p2">
                                        <p class="mt-1 badge bg-danger-transparent rounded-full text-[13px]">Mohon terima sebelum 27/08/2025</p>
                                    </div>
                                     
                                </div>
                                
                            </div>
                            <div class="items-center justify-between p-3">
                                
                                <div class="hs-accordion active" id="hs-basic-with-title-and-arrow-stretched-heading-one">
                                    <button type="button"
                                    class="hs-accordion-toggle hs-accordion-active:text-primary py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-primary dark:text-gray-200 dark:hover:text-gray-400 dark:focus:outline-none dark:focus:text-gray-400"
                                    aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-one">
                                    Tampilkan Rincian
                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m18 15-6-6-6 6" />
                            </svg>
                        </button>
                        <div id="hs-basic-with-title-and-arrow-stretched-collapse-one"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                        aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-one">
                        <table class="ti-custom-table ti-custom-table-head">
                            <thead>
                                <tr class="border-b border-primary/30">
                                    <th scope="col" class="text-start">Produk</th>
                                    <th scope="col" class="text-start">Jumlah</th>
                                    <th scope="col" class="text-start">Harga</th>
                                    <th scope="col" class="text-start">PV</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-primary/30">
                                    <th scope="row" class="text-start">
                                        #0007
                                    </th>
                                    <td>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">26-04-2022</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <span class="avatar avatar-xs me-2 online avatar-rounded">
                                                <img src="http://127.0.0.1:8001/build/assets/images/faces/3.jpg" alt="img">
                                            </span>Mayor Kelly
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary/10 text-primary">Booked</span></td>
                                </tr>
                                <tr class="border-b border-primary/30">
                                    <th scope="row" class="text-start">
                                        #0008
                                    </th>
                                    <td>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">15-02-2022</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <span class="avatar avatar-xs me-2 online avatar-rounded">
                                                <img src="http://127.0.0.1:8001/build/assets/images/faces/6.jpg" alt="img">
                                            </span>Wicky Kross
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary/10 text-primary">Booked</span></td>
                                </tr>
                                <tr>
                                    <th scope="row" class="text-start">
                                        #0009
                                    </th>
                                    <td>
                                        <span class="badge bg-light text-dark dark:text-defaulttextcolor/80">23-05-2022</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <span class="avatar avatar-xs me-2 online avatar-rounded">
                                                <img src="http://127.0.0.1:8001/build/assets/images/faces/1.jpg" alt="img">
                                            </span>Julia Cam
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary/10 text-primary">Booked</span></td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>
</div>

</div>
</div>
</div>

@endsection

@section('scripts')

<!-- Orders JS -->
@vite('resources/assets/js/orders.js')

@endsection