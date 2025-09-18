
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <div class="container">
                        <!-- Start::page-header -->
                        <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                            <div>
                                <h1 class="page-title font-medium text-lg mb-2">Terms &amp; Conditions</h1>
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript:void(0);">
                                                Pages
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page">Terms &amp; Condition</li>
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
                        <div class="grid grid-cols-12 justify-center">
                            <div class="xl:col-span-12 col-span-12">
                                <div class="box overflow-hidden">
                                    <div class="box-body !p-6">
                                        <div class="box rounded-md overflow-hidden shadow-none terms-main-card">
                                            <div class="terms-main-card-background">
                                                <img src="{{asset('build/assets/images/media/backgrounds/2.png')}}" alt=""> 
                                            </div>
                                            <div class="box-body text-center !p-[2.5rem]">
                                                    <div class="max-w-[59%] mx-auto">
                                                        <div class="text-fixed-white text-center">
                                                            <p class="h4 mb-3 font-semibold text-fixed-white">Zynix Terms &amp;
                                                                Conditions</p>
                                                            <p class="text-[15px] mb-0 opacity-80">Welcome to the Zynix Admin Template. Please
                                                                review the following basic terms &amp; conditions. Please note that
                                                                your use of our template has some important terms to follow and
                                                                adhere to.</p>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <span class="block font-medium text-primary text-base">Last Updated - 21,May
                                                2024</span>
                                        </div>
                                        <h5 class="font-medium mb-3">Welcome to Zynix,</h5>
                                        <p>These terms and conditions outline the rules and regulations for using our website.</p>

                                        <p>By accessing our site, you agree to comply with these terms and conditions. If you do not agree with any part of these terms, please do not continue to use Website Name.</p>
                                        <p>Our website, like many interactive sites, uses cookies to enhance your experience. Cookies help us remember your details during your visits, enabling certain functionalities on our website. Additionally, some of our affiliate and advertising partners may also use cookies.</p>
                                        <ul class="terms-list list-unstyled mb-0">
                                            <li>
                                                <p class="mb-1"><strong>Acceptance of Terms :</strong></p> By using our
                                                services, you agree to comply with these terms and any additional terms that may
                                                apply.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Eligibility :</strong></p> You must be at least 18 years
                                                old to use our services. By using our services, you represent and warrant that
                                                you meet this requirement.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Account Registration :</strong></p> To access certain
                                                features of our services, you may be required to register for an account. You
                                                agree to provide accurate and complete information during the registration
                                                process.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>User Conduct :</strong></p> You are solely responsible
                                                for your conduct while using our services. Unacceptable behavior, including but
                                                not limited to harassment, abuse, or violation of third-party rights, may result
                                                in the suspension or termination of your account.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Intellectual Property :</strong></p> All content,
                                                trademarks, and intellectual property on our website are owned by [Your Company
                                                Name]. You may not use, reproduce, or distribute any content from our services
                                                without our prior written consent.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Privacy :</strong></p> We are committed to protecting
                                                your privacy. Our Privacy Policy explains how we collect, use, and disclose your
                                                information. By using our services, you consent to the practices outlined in the
                                                Privacy Policy.
                                                <ul class="mt-2">
                                                    <li>We may collect personal information, such as your name, email address,
                                                        and location, to provide a personalized experience.</li>
                                                    <li>Your information will not be shared with third parties without your
                                                        explicit consent.</li>
                                                    <li>We use cookies to enhance user experience and track website usage.</li>
                                                </ul>
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Termination :</strong></p> We reserve the right to
                                                terminate or suspend your account at any time for any reason without notice.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Disclaimer :</strong></p> Our services are provided "as
                                                is" without warranties of any kind. We do not guarantee the accuracy,
                                                completeness, or reliability of the content on our website. Use information at
                                                your own risk.
                                                <ul class="mt-2">
                                                    <li>This includes but is not limited to:</li>
                                                    <li>Any errors or omissions in the content</li>
                                                    <li>Any loss or damage of any kind incurred as a result of the use of the
                                                        content</li>
                                                    <li>Any unauthorized access to or use of our servers and/or any personal
                                                        information stored therein</li>
                                                </ul>
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Changes to Terms :</strong></p> We may update these
                                                terms and conditions from time to time. Any changes will be effective
                                                immediately upon posting. It is your responsibility to review the terms
                                                periodically.
                                            </li>

                                            <li>
                                                <p class="mb-1"><strong>Contact :</strong></p> If you have any questions or
                                                concerns regarding these terms, please contact us at [Your Contact Email].
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="box-footer">
                                        <div class="flex gap-2 items-center justify-end">
                                            <button type="button" class="ti-btn ti-btn-outline-danger">Decline</button>
                                            <button type="button" class="ti-btn ti-btn-primary">Accept</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End::row-1 -->
                    </div>

@endsection

@section('scripts')
	


@endsection
