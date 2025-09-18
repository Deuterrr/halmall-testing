
@extends('layouts.master')

@section('styles')

        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.snow.css')}}">
        <link rel="stylesheet" href="{{asset('build/assets/libs/quill/quill.bubble.css')}}">

@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Mail App</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Email</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Mail App</li>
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

                    <div class="main-mail-container mb-2 gap-2 flex">
                        <div class="mail-navigation border border-defaultborder dark:border-defaultborder/10">
                            <div class="grid items-top p-4 border-b border-defaultborder dark:border-defaultborder/10">
                                <button type="button" class="ti-btn ti-btn-primary flex items-center justify-center"
                                    data-bs-toggle="modal" data-hs-overlay="#mail-Compose">
                                    <i class="ri-add-circle-line text-base align-middle me-1"></i>Compose Mail
                                </button>
                                <div class="hs-overlay hidden ti-modal" id="mail-Compose" tabindex="-1" aria-labelledby="mail-ComposeLabel">
                                    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out md:!max-w-[800px] md:w-full m-3 md:mx-auto">
                                        <div class="ti-modal-content">
                                            <div class="ti-modal-header">
                                                <h6 class="ti-modal-title" id="mail-ComposeLabel">Compose Mail</h6>
                                                <button type="button" class="hs-dropdown-toggle ti-modal-close-btn"
                                                data-hs-overlay="#mail-Compose">
                                                <span class="sr-only">Close</span>
                                                <svg class="w-2.5 h-2.5" width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z"
                                                    fill="currentColor" />
                                                </svg>
                                            </button>
                                            </div>
                                            <div class="ti-modal-body px-4">
                                                <div class="grid grid-cols-12 gap-x-6">
                                                    <div class="xl:col-span-6 col-span-12 mb-2">
                                                        <label for="fromMail" class="ti-form-label">From<sup><i
                                                                    class="ri-star-s-fill text-success text-[8px]"></i></sup></label>
                                                        <input type="email" class="ti-form-control" id="fromMail"
                                                            value="jackmiller2345@gmail.com">
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12 mb-2">
                                                        <label for="toMail" class="ti-form-label">To<sup><i
                                                                    class="ri-star-s-fill text-success text-[8px]"></i></sup></label>
                                                        <select class="form-control" name="toMail" id="toMail" multiple>
                                                            <option value="Choice 1" selected>jay@gmail.com</option>
                                                            <option value="Choice 2">kia@gmail.com</option>
                                                            <option value="Choice 3">don@gmail.com</option>
                                                            <option value="Choice 4">kimo@gmail.com</option>
                                                        </select>
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12 mb-2">
                                                        <label for="mailCC"
                                                            class="ti-form-label text-dark dark:text-defaulttextcolor/80 font-medium">Cc</label>
                                                        <input type="email" class="ti-form-control" id="mailCC">
                                                    </div>
                                                    <div class="xl:col-span-6 col-span-12 mb-2">
                                                        <label for="mailBcc"
                                                            class="ti-form-label text-dark dark:text-defaulttextcolor/80 font-medium">Bcc</label>
                                                        <input type="email" class="ti-form-control" id="mailBcc">
                                                    </div>
                                                    <div class="xl:col-span-12 col-span-12 mb-2">
                                                        <label for="Subject" class="ti-form-label">Subject</label>
                                                        <input type="text" class="ti-form-control" id="Subject"
                                                            placeholder="Subject">
                                                    </div>
                                                    <div class="xl:col-span-12 col-span-12">
                                                        <label class="col-form-label">Content :</label>
                                                        <div class="mail-compose mt-3">
                                                            <div id="mail-compose-editor"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ti-modal-footer">
                                                <button type="button" class="ti-btn ti-btn-light"
                                                data-hs-overlay="#mail-Compose">Cancel</button>
                                                <button type="button" class="ti-btn ti-btn-primary">Send</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <ul class="list-unstyled mail-main-nav" id="mail-main-nav">
                                    <li class="px-0 pt-0">
                                        <span class="text-[11px] text-textmuted dark:text-textmuted/50 opacity-70 font-medium">MAILS</span>
                                    </li>
                                    <li class="active mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path d="M224,56l-96,88L32,56Z" opacity="0.2"></path>
                                                        <path
                                                            d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48Zm-96,85.15L52.57,64H203.43ZM98.71,128,40,181.81V74.19Zm11.84,10.85,12,11.05a8,8,0,0,0,10.82,0l12-11.05,58,53.15H52.57ZM157.29,128,216,74.18V181.82Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap">
                                                    All Mails
                                                </span>
                                                <span class="badge bg-primary avatar-rounded">6,446</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path d="M216,72V208a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V72Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M223.16,68.42l-16-32A8,8,0,0,0,200,32H56a8,8,0,0,0-7.16,4.42l-16,32A8.08,8.08,0,0,0,32,72V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V72A8.08,8.08,0,0,0,223.16,68.42ZM60.94,48H195.06l8,16H52.94ZM208,208H48V80H208V208Zm-42.34-61.66a8,8,0,0,1,0,11.32l-32,32a8,8,0,0,1-11.32,0l-32-32a8,8,0,0,1,11.32-11.32L120,164.69V104a8,8,0,0,1,16,0v60.69l18.34-18.35A8,8,0,0,1,165.66,146.34Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Inbox
                                                </span>
                                                <span class="badge bg-secondary avatar-rounded">26</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path
                                                            d="M223.69,42.18l-58.22,192a8,8,0,0,1-14.92,1.25L108,148,20.58,105.45a8,8,0,0,1,1.25-14.92l192-58.22A8,8,0,0,1,223.69,42.18Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M227.32,28.68a16,16,0,0,0-15.66-4.08l-.15,0L19.57,82.84a16,16,0,0,0-2.49,29.8L102,154l41.3,84.87A15.86,15.86,0,0,0,157.74,248q.69,0,1.38-.06a15.88,15.88,0,0,0,14-11.51l58.2-191.94c0-.05,0-.1,0-.15A16,16,0,0,0,227.32,28.68ZM157.83,231.85l-.05.14,0-.07-40.06-82.3,48-48a8,8,0,0,0-11.31-11.31l-48,48L24.08,98.25l-.07,0,.14,0L216,40Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary ">
                                                    Sent
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path
                                                            d="M216,83.31V208a8,8,0,0,1-8,8H176V152a8,8,0,0,0-8-8H88a8,8,0,0,0-8,8v64H48a8,8,0,0,1-8-8V48a8,8,0,0,1,8-8H172.69a8,8,0,0,1,5.65,2.34l35.32,35.32A8,8,0,0,1,216,83.31Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M219.31,72,184,36.69A15.86,15.86,0,0,0,172.69,32H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V83.31A15.86,15.86,0,0,0,219.31,72ZM168,208H88V152h80Zm40,0H184V152a16,16,0,0,0-16-16H88a16,16,0,0,0-16,16v56H48V48H172.69L208,83.31ZM160,72a8,8,0,0,1-8,8H96a8,8,0,0,1,0-16h56A8,8,0,0,1,160,72Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Drafts
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm-8-80V80a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm20,36a12,12,0,1,1-12-12A12,12,0,0,1,140,172Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Spam
                                                </span>
                                                <span class="badge bg-success avatar-rounded">6</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path
                                                            d="M168,72V224l-56-40L56,224V72a8,8,0,0,1,8-8h96A8,8,0,0,1,168,72Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M160,56H64A16,16,0,0,0,48,72V224a8,8,0,0,0,12.65,6.51L112,193.83l51.36,36.68A8,8,0,0,0,176,224V72A16,16,0,0,0,160,56Zm0,152.46-43.36-31a8,8,0,0,0-9.3,0L64,208.45V72h96ZM208,40V192a8,8,0,0,1-16,0V40H88a8,8,0,0,1,0-16H192A16,16,0,0,1,208,40Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Important
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path d="M200,56V208a8,8,0,0,1-8,8H64a8,8,0,0,1-8-8V56Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Trash
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path d="M216,96v96a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V96Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M224,48H32A16,16,0,0,0,16,64V88a16,16,0,0,0,16,16v88a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V104a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM208,192H48V104H208ZM224,88H32V64H224V88ZM96,136a8,8,0,0,1,8-8h48a8,8,0,0,1,0,16H104A8,8,0,0,1,96,136Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Archive
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="mail-type">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path
                                                            d="M229.06,108.79l-48.7,42,14.88,62.79a8.4,8.4,0,0,1-12.52,9.17L128,189.09,73.28,222.74a8.4,8.4,0,0,1-12.52-9.17l14.88-62.79-48.7-42A8.46,8.46,0,0,1,31.73,94L95.64,88.8l24.62-59.6a8.36,8.36,0,0,1,15.48,0l24.62,59.6L224.27,94A8.46,8.46,0,0,1,229.06,108.79Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M239.18,97.26A16.38,16.38,0,0,0,224.92,86l-59-4.76L143.14,26.15a16.36,16.36,0,0,0-30.27,0L90.11,81.23,31.08,86a16.46,16.46,0,0,0-9.37,28.86l45,38.83L53,211.75a16.38,16.38,0,0,0,24.5,17.82L128,198.49l50.53,31.08A16.4,16.4,0,0,0,203,211.75l-13.76-58.07,45-38.83A16.43,16.43,0,0,0,239.18,97.26Zm-15.34,5.47-48.7,42a8,8,0,0,0-2.56,7.91l14.88,62.8a.37.37,0,0,1-.17.48c-.18.14-.23.11-.38,0l-54.72-33.65a8,8,0,0,0-8.38,0L69.09,215.94c-.15.09-.19.12-.38,0a.37.37,0,0,1-.17-.48l14.88-62.8a8,8,0,0,0-2.56-7.91l-48.7-42c-.12-.1-.23-.19-.13-.5s.18-.27.33-.29l63.92-5.16A8,8,0,0,0,103,91.86l24.62-59.61c.08-.17.11-.25.35-.25s.27.08.35.25L153,91.86a8,8,0,0,0,6.75,4.92l63.92,5.16c.15,0,.24,0,.33.29S224,102.63,223.84,102.73Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Starred
                                                </span>
                                                <span class="badge bg-info avatar-rounded">16</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="px-0">
                                        <span class="text-[11px] text-textmuted dark:text-textmuted/50 opacity-70 font-medium">SETTINGS</span>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        fill="#000000" viewBox="0 0 256 256">
                                                        <path
                                                            d="M230.1,108.76,198.25,90.62c-.64-1.16-1.31-2.29-2-3.41l-.12-36A104.61,104.61,0,0,0,162,32L130,49.89c-1.34,0-2.69,0-4,0L94,32A104.58,104.58,0,0,0,59.89,51.25l-.16,36c-.7,1.12-1.37,2.26-2,3.41l-31.84,18.1a99.15,99.15,0,0,0,0,38.46l31.85,18.14c.64,1.16,1.31,2.29,2,3.41l.12,36A104.61,104.61,0,0,0,94,224l32-17.87c1.34,0,2.69,0,4,0L162,224a104.58,104.58,0,0,0,34.08-19.25l.16-36c.7-1.12,1.37-2.26,2-3.41l31.84-18.1A99.15,99.15,0,0,0,230.1,108.76ZM128,168a40,40,0,1,1,40-40A40,40,0,0,1,128,168Z"
                                                            opacity="0.2"></path>
                                                        <path
                                                            d="M128,80a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160Zm109.94-52.79a8,8,0,0,0-3.89-5.4l-29.83-17-.12-33.62a8,8,0,0,0-2.83-6.08,111.91,111.91,0,0,0-36.72-20.67,8,8,0,0,0-6.46.59L128,41.85,97.88,25a8,8,0,0,0-6.47-.6A111.92,111.92,0,0,0,54.73,45.15a8,8,0,0,0-2.83,6.07l-.15,33.65-29.83,17a8,8,0,0,0-3.89,5.4,106.47,106.47,0,0,0,0,41.56,8,8,0,0,0,3.89,5.4l29.83,17,.12,33.63a8,8,0,0,0,2.83,6.08,111.91,111.91,0,0,0,36.72,20.67,8,8,0,0,0,6.46-.59L128,214.15,158.12,231a7.91,7.91,0,0,0,3.9,1,8.09,8.09,0,0,0,2.57-.42,112.1,112.1,0,0,0,36.68-20.73,8,8,0,0,0,2.83-6.07l.15-33.65,29.83-17a8,8,0,0,0,3.89-5.4A106.47,106.47,0,0,0,237.94,107.21Zm-15,34.91-28.57,16.25a8,8,0,0,0-3,3c-.58,1-1.19,2.06-1.81,3.06a7.94,7.94,0,0,0-1.22,4.21l-.15,32.25a95.89,95.89,0,0,1-25.37,14.3L134,199.13a8,8,0,0,0-3.91-1h-.19c-1.21,0-2.43,0-3.64,0a8.1,8.1,0,0,0-4.1,1l-28.84,16.1A96,96,0,0,1,67.88,201l-.11-32.2a8,8,0,0,0-1.22-4.22c-.62-1-1.23-2-1.8-3.06a8.09,8.09,0,0,0-3-3.06l-28.6-16.29a90.49,90.49,0,0,1,0-28.26L61.67,97.63a8,8,0,0,0,3-3c.58-1,1.19-2.06,1.81-3.06a7.94,7.94,0,0,0,1.22-4.21l.15-32.25a95.89,95.89,0,0,1,25.37-14.3L122,56.87a8,8,0,0,0,4.1,1c1.21,0,2.43,0,3.64,0a8,8,0,0,0,4.1-1l28.84-16.1A96,96,0,0,1,188.12,55l.11,32.2a8,8,0,0,0,1.22,4.22c.62,1,1.23,2,1.8,3.06a8.09,8.09,0,0,0,3,3.06l28.6,16.29A90.49,90.49,0,0,1,222.9,142.12Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Settings
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="px-0">
                                        <span class="text-[11px] text-textmuted dark:text-textmuted/50 opacity-70 font-medium">LABELS</span>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <i
                                                        class="ri-circle-line font-bold align-middle text-[10px] text-primary"></i>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Mail
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <i
                                                        class="ri-circle-line font-bold align-middle text-[10px] text-secondary"></i>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Home
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <i
                                                        class="ri-circle-line font-bold align-middle text-[10px] text-success"></i>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Work
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center">
                                                <span class="me-2 leading-none">
                                                    <i
                                                        class="ri-circle-line font-bold align-middle text-[10px] text-info"></i>
                                                </span>
                                                <span class="flex-auto text-nowrap text-textmuted dark:text-textmuted/50 dark:hover:text-primary">
                                                    Friends
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="px-0">
                                        <span class="text-[11px] text-textmuted dark:text-textmuted/50 opacity-70 font-medium">Up Coming Events</span>
                                    </li>
                                    <li class="p-0 mb-2">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center leading-none p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-2">
                                                    <span class="avatar avatar-md bg-primary-transparent">
                                                        <i class="ri-group-line text-sm"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="text-dark dark:text-defaulttextcolor/80 font-medium !mb-2 text-sm">Blockers For Interview</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 !mb-0">10:30AM-12:30PM</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="p-0 mb-2">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center leading-none p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-2">
                                                    <span class="avatar avatar-md bg-secondary-transparent">
                                                        <i class="ri-calendar-schedule-line text-sm"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="text-dark dark:text-defaulttextcolor/80 font-medium !mb-2 text-sm">Design Team Meeting</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 !mb-0">9:00AM-1:30PM</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="p-0">
                                        <a href="javascript:void(0);">
                                            <div class="flex items-center leading-none p-2 border rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-2">
                                                    <span class="avatar avatar-md bg-success-transparent">
                                                        <i class="ri-gift-2-line text-sm"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="text-dark dark:text-defaulttextcolor/80 font-medium !mb-2 text-sm">Office Anniversary Event</p>
                                                    <p class="text-[13px] text-textmuted dark:text-textmuted/50 !mb-0">10:00AM-6:30PM</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="total-mails border border-defaultborder dark:border-defaultborder/10">
                            <div class="p-4 border-b border-defaultborder dark:border-defaultborder/10 flex-wrap gap-2">
                                <div class="flex gap-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control shadow-none w-full" placeholder="Search Email" aria-describedby="button-addon">
                                        <button  aria-label="button" type="button" class="ti-btn ti-btn-primary" id="button-addon">
                                            <i class="ri-search-line"></i>
                                        </button>
                                    </div>
                                    <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-light me-1 lg:hidden block total-mails-close">
                                        <i class="ri-close-line"></i>
                                    </button>
                                    <div class="ti-dropdown hs-dropdown">
                                        <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-secondary ti-btn-wave ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Recent</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Unread</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Mark All Read</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Spam</a></li>
                                            <li><a class="ti-dropdown-item" href="javascript:void(0);">Delete All</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="px-5 py-2 flex items-center border-b border-defaultborder dark:border-defaultborder/10 flex-wrap gap-2">
                                <div class="me-3">
                                    <input class="form-check-input check-all" type="checkbox" id="checkAll" value=""
                                        aria-label="...">
                                </div>
                                <div class="flex-auto">
                                    <h6 class="font-medium mb-0">All Mails</h6>
                                </div>
                                <nav class="flex space-x-2 rtl:space-x-reverse flex-wrap" aria-label="Tabs" role="tablist">
                                    <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white !py-1 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white active" id="pills-with-brand-color-item-1" data-hs-tab="#pills-with-brand-color-1" aria-controls="pills-with-brand-color-1">
                                        Primary (122)
                                    </button>
                                    <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white !py-1 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-2" data-hs-tab="#pills-with-brand-color-2" aria-controls="pills-with-brand-color-2">
                                        Social
                                    </button>
                                    <button type="button" class="hs-tab-active:bg-primary hs-tab-active:text-white !py-1 px-4 inline-flex items-center gap-2 bg-transparent text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary  dark:text-[#8c9097] dark:text-white/50 dark:hover:text-white" id="pills-with-brand-color-item-3" data-hs-tab="#pills-with-brand-color-3" aria-controls="pills-with-brand-color-3">
                                        Promotion
                                    </button>
                                </nav>
                                <div >
                                    <div id="pills-with-brand-color-1" role="tabpanel" aria-labelledby="pills-with-brand-color-item-1">
                                    </div>
                                    <div id="pills-with-brand-color-2" class="hidden" role="tabpanel" aria-labelledby="pills-with-brand-color-item-2">
                                    </div>
                                    <div id="pills-with-brand-color-3" class="hidden" role="tabpanel" aria-labelledby="pills-with-brand-color-item-3">
                                    </div>
                                </div>
                            </div>
                            <div class="mail-messages" id="mail-messages">
                                <ul class="list-unstyled mb-0 mail-messages-container">
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel1"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-warning me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span class="avatar avatar-md me-2 avatar-rounded mail-msg-avatar">
                                                    <img src="{{asset('build/assets/images/faces/5.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Amelia Turner <span
                                                            class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">1:32PM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Dear Team, kindly review the attached quarterly report before our
                                                        meeting at 2 PM tomorrow. Your insights are appreciated.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="active">
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel2"
                                                    value="" aria-label="..." checked>
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-warning me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span class="avatar avatar-md me-2 avatar-rounded mail-msg-avatar">
                                                    <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Liam Parker <span
                                                            class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]"><span
                                                            class="me-2"><i
                                                                class="ri-attachment-2 align-middle text-[13px]"></i></span>10:27AM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Good day, this is to confirm the successful submission of our
                                                        proposal for the upcoming client presentation. Await further
                                                        instructions.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel3"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-textmuted dark:text-textmuted/50 me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span
                                                    class="avatar avatar-md me-2 avatar-rounded bg-primary mail-msg-avatar">
                                                    OF
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Owen Foster <span
                                                            class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">13 Nov,
                                                            10:27AM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Colleagues, I am requesting a brief meeting tomorrow to discuss a
                                                        necessary adjustment to our project schedule. Your availability
                                                        appreciated.
                                                    </div>
                                                </div>
                                                <span class="badge bg-outline-primary"><i class="ri-inbox-line text-[11px] me-1"></i>Work</span>
                                                <span class="badge bg-outline-secondary"><i class="ri-group-line text-[11px] me-1"></i>Group</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel54"
                                                    value="" aria-label="..." checked>
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-textmuted dark:text-textmuted/50 me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span class="avatar avatar-md me-2 avatar-rounded mail-msg-avatar">
                                                    <img src="{{asset('build/assets/images/faces/7.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-bs-toggle="offcanvas"
                                                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Isabella Carter <span
                                                            class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]"><span
                                                            class="me-2"><i
                                                                class="ri-attachment-2 align-middle text-[13px]"></i></span>24 Oct,
                                                            5:45PM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Greetings, I invite you to join an industry webinar on [Topic] this
                                                        Friday at 3 PM. Your participation would be valuable. RSVP at your
                                                        earliest convenience.
                                                    </div>
                                                </div>
                                                <span class="badge bg-outline-success"><i class="ri-briefcase-line text-[11px] me-1"></i>Social</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel14"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-warning me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span class="avatar avatar-md me-2 avatar-rounded mail-msg-avatar">
                                                    <img src="{{asset('build/assets/images/faces/15.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Mason Wallace <span class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">12
                                                            Sep, 11:24AM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Team, our budget proposal is pending approval. Please review the
                                                        final draft attached and share any last-minute feedback before
                                                        tomorrow's meeting.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel24"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-textmuted dark:text-textmuted/50 me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span
                                                    class="avatar avatar-md me-2 avatar-rounded bg-secondary mail-msg-avatar">
                                                    LP
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);"  data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Leo Phillips <span
                                                            class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]"><span
                                                            class="me-2"><i
                                                                class="ri-attachment-2 align-middle text-[13px]"></i></span>11 Sep,
                                                            10:32AM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Hello Team, let's convene for a project update meeting on Thursday
                                                        at 10 AM. Please come prepared with progress reports and potential
                                                        roadblocks.
                                                    </div>
                                                </div>
                                                <span class="badge bg-outline-info"><i class="ri-checkbox-circle-line text-[11px] me-1"></i>Personal</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel34"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-warning me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span
                                                    class="avatar avatar-md me-2 avatar-rounded bg-success mail-msg-avatar">
                                                    LB
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);" data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Logan Brooks <span class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">08
                                                            Aug, 08:12AM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Dear [Name], I am reaching out to explore potential collaboration
                                                        opportunities between our organizations. Would you be available for
                                                        a brief discussion next week?
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="flex items-top flex-wrap">
                                            <div class="me-3 mt-1">
                                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel44"
                                                    value="" aria-label="...">
                                            </div>
                                            <div>
                                                <i class="ri-star-line text-base text-warning me-3"></i>
                                            </div>
                                            <div class="me-1 leading-none">
                                                <span class="avatar avatar-md me-2 avatar-rounded mail-msg-avatar">
                                                    <img src="{{asset('build/assets/images/faces/13.jpg')}}" alt="">
                                                </span>
                                            </div>
                                            <div class="flex-auto">
                                                <a href="javascript:void(0);"  data-hs-overlay="#offcanvasRight">
                                                    <p class="mb-0 text-[13px] font-medium">
                                                        Jackson Rivera <span class="float-end text-textmuted dark:text-textmuted/50 font-normal text-[11px]">16
                                                            July, 05:52PM</span>
                                                    </p>
                                                </a>
                                                <div class="mail-msg mb-0">
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap truncate mail-msg-content">
                                                        Greetings, your registration for the upcoming training session on
                                                        [Topic] has been confirmed. Details and pre-read materials are
                                                        attached. Ensure your readiness.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Start::mail information offcanvas -->
                    <div class="hs-overlay hidden ti-offcanvas ti-offcanvas-right mail-info-offcanvas" id="offcanvasRight">
                        <div class="ti-offcanvas-body !p-0">
                            <div class="mails-information">
                                <div class="mail-info-header flex flex-wrap gap-2 items-center">
                                    <div class="me-1">
                                        <span class="avatar avatar-md p-1 online bg-light border border-defaultborder dark:border-defaultborder/10 me-2 avatar-rounded mail-msg-avatar">
                                            <img src="{{asset('build/assets/images/faces/12.jpg')}}" alt="">
                                        </span>
                                    </div>
                                    <div class="flex-auto">
                                        <h6 class="mb-0 font-medium">Benjamin</h6>
                                        <span class="text-textmuted dark:text-textmuted/50 text-[13px]">benjamin2194@gmail.com</span>
                                    </div>
                                    <div class="mail-action-icons">
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="hs-tooltip-toggle ti-btn ti-btn-icon ti-btn-outline-light border">
                                                <i class="ri-star-line"></i>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    Starred
                                                </span>
                                            </button>
                                        </div>
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="ti-btn ti-btn-icon ti-btn-outline-light border ms-1">
                                                <i class="ri-inbox-archive-line"></i>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    Archive
                                                </span>
                                            </button>
                                        </div>
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="ti-btn ti-btn-icon ti-btn-outline-light border ms-1">
                                                <i class="ri-spam-2-line"></i>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    Report spam
                                                </span>
                                            </button>
                                        </div>
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="ti-btn ti-btn-icon ti-btn-outline-light border ms-1">
                                                <i class="ri-delete-bin-line"></i>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    Delete
                                                </span>
                                            </button>
                                        </div>
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="ti-btn ti-btn-icon ti-btn-outline-light border ms-1">
                                                <i class="ri-reply-line"></i>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    Reply
                                                </span>
                                            </button>
                                        </div>
                                        <div class="hs-tooltip [--placement:top] inline-block">
                                            <button type="button" class="ti-btn-icon ti-btn ti-btn-outline-light border ms-1" aria-label="Close" data-hs-overlay="#offcanvasRight">
                                                <svg class="w-2.5 h-2.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"></path>
                                                </svg>
                                                <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 !bg-black !text-xs !font-medium !text-white shadow-sm dark:bg-slate-70 hidden" role="tooltip">
                                                    close
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="responsive-mail-action-icons">
                                        <div class="ti-dropdown hs-dropdown">
                                            <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-light ti-btn-wave waves-light waves-effect ti-dropdown-toggle hs-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="ti-dropdown-menu hs-dropdown-menu hidden">
                                                <li>
                                                    <a class="ti-dropdown-item" href="javascript:void(0);">
                                                        <i class="ri-star-line me-1 align-middle inline-block"></i>Starred
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="ti-dropdown-item" href="javascript:void(0);">
                                                        <i class="ri-inbox-archive-line me-1 align-middle inline-block"></i>Archive
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="ti-dropdown-item" href="javascript:void(0);">
                                                        <i class="ri-spam-2-line me-1 align-middle inline-block"></i>Report Spam
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="ti-dropdown-item" href="javascript:void(0);">
                                                        <i class="ri-delete-bin-line me-1 align-middle inline-block"></i>Delete
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="ti-dropdown-item" href="javascript:void(0);">
                                                        <i class="ri-reply-line me-1 align-middle inline-block"></i>Reply
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <button type="button" class="ti-btn ti-btn-icon ti-btn-light ms-1 close-button" aria-label="Close" data-hs-overlay="#offcanvasRight">
                                            <i class="ri-close-line"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mail-info-body p-4" id="mail-info-body">
                                    <div class="flex items-center justify-between mb-3">
                                        <div>
                                            <p class="text-lg font-medium mb-0">Strategic Insights Webinar: Navigating Future Trends.
                                            </p>
                                        </div>
                                        <div class="float-end">
                                            <span class="me-2 text-[13px] text-textmuted dark:text-textmuted/50">Oct-22-2024,03:05PM</span>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                <i class="ri-mail-line me-1"></i>Inbox
                                            </span>
                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                <i class="ri-tv-2-line me-1"></i>Meeting
                                            </span>
                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                <i class="ri-slideshow-4-line me-1"></i>Design
                                            </span>
                                            <span class="badge bg-light text-dark dark:text-defaulttextcolor/80 border border-defaultborder dark:border-defaultborder/10">
                                                <i class="ri-group-line me-1"></i>Team
                                            </span>
                                        </div>
                                    </div>
                                    <div class="main-mail-content mb-4">
                                        <p class="text-sm font-medium mb-4">Greetings Mr Jack &#128400;,</p>
                                        <p class="mb-2 text-textmuted dark:text-textmuted/50">We're excited to invite you to our upcoming webinar, "Navigating
                                            Future Trends," where industry experts will share strategic insights to help you stay
                                            ahead in an ever-evolving landscape. Join us on [Date] at [Time] for an engaging session
                                            that promises to provide actionable knowledge and valuable perspectives.</p>
                                        <span class="block text-textmuted dark:text-textmuted/50 font-meidum">Key Highlights :</span>
                                        <ul class="text-textmuted dark:text-textmuted/50 my-3">
                                            <li class="mb-2">Expert analysis of emerging trends</li>
                                            <li class="mb-2">Practical strategies for staying competitive</li>
                                            <li class="mb-2">Q&amp;A session for personalized insights</li>
                                        </ul>
                                        <p class="mb-2 text-textmuted dark:text-textmuted/50">Earth has a diameter of roughly 8,000 miles (13,000 kilometers)
                                            and is mostly round because gravity generally pulls matter into a ball. But the spin of
                                            our home planet causes it to be squashed at its poles and swollen at the equator, making
                                            the true shape of the Earth an "oblate spheroid.".</p>
                                        <p class="mb-0 mt-4">
                                            <span class="block">Best Regards,</span>
                                            <span class="block">Benjamin</span>
                                        </p>
                                    </div>
                                    <div class="mail-attachments mb-3">
                                        <div class="flex justify-between items-center">
                                            <div class="mb-2 sm:mb-0">
                                                <span class="text-sm font-medium"><i class="ri-attachment-2 me-1 align-middle"></i>Attachments (5.8KB):</span>
                                            </div>
                                            <a href="javascript:void(0);" class="text-primary underline">Download All</a>
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-3">
                                            <div class="flex items-center flex-wrap gap-3 border p-2 rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-1 leading-none">
                                                    <span class="avatar avatar-md bg-light text-dark dark:text-defaulttextcolor/80">
                                                        <i class="ri-file-pdf-2-line text-xl"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);">
                                                        <p class="mb-1 text-[13px] font-medium">
                                                            Instructions_file.pdf
                                                        </p>
                                                    </a>
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap">2.1KB</div>
                                                </div>
                                                <div class="ms-auto ti-btn ti-btn-sm ti-btn-soft-success rounded-circle ti-btn-icon">
                                                    <i class="ri-download-line"></i>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-3 border p-2 rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-1 leading-none">
                                                    <span class="avatar avatar-md bg-light text-dark dark:text-defaulttextcolor/80">
                                                        <i class="ri-file-pdf-line text-xl"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);">
                                                        <p class="mb-1 text-[13px] font-medium">
                                                            Complete_Folder.doc
                                                        </p>
                                                    </a>
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap">1.5KB</div>
                                                </div>
                                                <div class="ms-auto ti-btn ti-btn-sm bg-secondary-transparent rounded-circle ti-btn-icon">
                                                    <i class="ri-download-line"></i>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap gap-3 border p-2 rounded-sm border-defaultborder dark:border-defaultborder/10">
                                                <div class="me-1 leading-none">
                                                    <span class="avatar avatar-md bg-light text-dark dark:text-defaulttextcolor/80">
                                                        <i class="ri-file-pdf-line text-xl"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-auto">
                                                    <a href="javascript:void(0);">
                                                        <p class="mb-1 text-[13px] font-medium">
                                                            src_Folder.doc
                                                        </p>
                                                    </a>
                                                    <div class="text-[13px] text-textmuted dark:text-textmuted/50 text-wrap">1.5KB</div>
                                                </div>
                                                <div class="ms-auto ti-btn ti-btn-sm bg-success-transparent rounded-circle ti-btn-icon">
                                                    <i class="ri-download-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="text-sm font-medium"><i
                                                class="ri-reply-all-line me-1 align-middle inline-block"></i>Reply:</span>
                                    </div>
                                    <div class="mail-reply">
                                        <div id="mail-reply-editor"></div>
                                    </div>
                                </div>
                                <div class="mail-info-footer flex flex-wrap gap-2 items-center justify-between">
                                    <div>
                                        <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-soft-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Print">
                                            <i class="ri-printer-line"></i>
                                        </button>
                                        <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-soft-secondary ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Mark as read">
                                            <i class="ri-mail-open-line"></i>
                                        </button>
                                        <button aria-label="button" type="button" class="ti-btn ti-btn-icon ti-btn-soft-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Reload">
                                            <i class="ri-refresh-line"></i>
                                        </button>
                                    </div>
                                    <div>
                                        <button type="button" class="ti-btn ti-btn-primary">
                                            <i class="ri-share-forward-line me-1 inline-block align-middle"></i>Forward
                                        </button>
                                        <button type="button" class="ti-btn ti-btn-danger ms-1">
                                            <i class="ri-reply-all-line me-1 inline-block align-middle"></i>Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::mail information offcanvas -->

@endsection

@section('scripts')
	
        <!-- Quill Editor JS -->
        <script src="{{asset('build/assets/libs/quill/quill.js')}}"></script>

        <!-- Mail JS -->
        @vite('resources/assets/js/mail.js')

@endsection
