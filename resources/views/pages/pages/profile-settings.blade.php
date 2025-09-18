
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Profile Settings</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">
                                            Pages
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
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
                        <div class="xl:col-span-3 col-span-12">
                            <div class="box">
                                <div class="box-body">
                                    <nav class="flex flex-col space-y-2 whitespace-nowrap gap-3" aria-label="Tabs" data-hs-tabs-vertical="true" role="tablist">
                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor  rounded-sm hover:text-primary dark:bg-light dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300 active" data-hs-tab="#account-pane">
                                            Account Setting
                                        </button>
                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor  rounded-sm hover:text-primary dark:bg-light dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#notification-tab-pane">
                                            Notification
                                        </button>
                                        <button type="button" class="hs-tab-active:bg-primary  hs-tab-active:text-white -me-px py-2 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center text-defaulttextcolor rounded-sm hover:text-primary dark:bg-light dark:text-[#8c9097] dark:text-white/50 dark:hover:text-gray-300" data-hs-tab="#security-tab-pane">
                                            Security
                                        </button>
                                    </nav>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title"> Change Password </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 gap-y-3">
                                        <div class="xl:col-span-12 col-span-12"> <label for="Current-Password" class="ti-form-label">Current
                                                Password :</label> <input type="text" class="ti-form-control"
                                                id="Current-Password" placeholder="Enter Password..."> </div>
                                        <div class="xl:col-span-12 col-span-12"> <label for="New-Password" class="ti-form-label">New Password
                                                :</label> <input type="text" class="ti-form-control" id="New-Password"
                                                placeholder="Enter Password..."> </div>
                                        <div class="xl:col-span-12 col-span-12"> <label for="Confirm-Password" class="ti-form-label">Confirm
                                                Password :</label> <input type="text" class="ti-form-control"
                                                id="Confirm-Password" placeholder="Enter Password..."> </div>
                                    </div>
                                </div>
                                <div class="box-footer text-end"> <a href="javascript:void(0);"
                                        class="ti-btn ti-btn-primary btn-wave waves-effect waves-light"> Update </a> </div>
                            </div>
                        </div>
                        <div class="xl:col-span-9 col-span-12">
                            <div class="box">
                                <div class="p-4 border-b border-t !border-dashed border-defaultborder dark:border-defaultborder/10 tab-content">
                                    <div class="">
                                        <div id="account-pane" role="tabpanel">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Account Settings :</div>
                                                <div class="ti-btn ti-btn-primary ti-btn-sm"><i
                                                        class="ri-loop-left-line leading-none me-2"></i>Restore Changes</div>
                                            </div>
                                            <div class="grid grid-cols-12 sm:gap-x-6 gap-y-4">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <div class="flex items-start flex-wrap gap-3">
                                                        <div>
                                                            <span class="avatar avatar-xxl">
                                                                <img src="{{asset('build/assets/images/faces/9.jpg')}}" alt="">
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium block mb-2">Profile Picture</span>
                                                            <div class="ti-btn-list mb-2">
                                                                <button type="button" class="ti-btn ti-btn-sm ti-btn-primary btn-wave"><i
                                                                        class="ri-upload-2-line me-1"></i>Change Image</button>
                                                                <button type="button" class="ti-btn ti-btn-sm ti-btn-danger btn-wave"><i
                                                                        class="ri-delete-bin-line me-1"></i>Remove</button>
                                                            </div>
                                                            <span class="block text-[12px] text-textmuted dark:text-textmuted/50">Use JPEG, PNG, or GIF. Best
                                                                size: 200x200 pixels. Keep it under 5MB</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="profile-user-name" class="ti-form-label">User Name :</label>
                                                    <input type="text" class="ti-form-control" id="profile-user-name" value=""
                                                        placeholder="Enter Name">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="profile-email" class="ti-form-label">Email :</label>
                                                    <input type="email" class="ti-form-control" id="profile-email" value=""
                                                        placeholder="Enter Email">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="profile-designation" class="ti-form-label">Designation :</label>
                                                    <input type="text" class="ti-form-control" id="profile-designation" value=""
                                                        placeholder="Enter Designation">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="profile-language" class="ti-form-label">Language :</label>
                                                    <select class="form-control" data-trigger id="profile-language">
                                                        <option>Us English</option>
                                                        <option>Arabic</option>
                                                        <option>Korean</option>
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="profile-phn-no" class="ti-form-label">Phone No :</label>
                                                    <input type="text" class="ti-form-control" id="profile-phn-no" value=""
                                                        placeholder="Enter Number">
                                                </div>
                                                <div class="xl:col-span-6 col-span-12">
                                                    <label for="website" class="ti-form-label">Website :</label>
                                                    <input type="text" class="ti-form-control !bg-light" id="website"
                                                        placeholder="https://" value="https://www.website.com">
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <label for="profile-address" class="ti-form-label">Address :</label>
                                                    <textarea class="form-control" id="profile-address" rows="3"
                                                        placeholder="Address"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="notification-tab-pane" class="hidden" role="tabpanel">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Notifications Settings:</div>
                                                <div class="ti-btn ti-btn-primary ti-btn-sm"><i
                                                        class="ri-loop-left-line leading-none me-2"></i>Restore Changes</div>
                                            </div>
                                            <div class="grid grid-cols-12sm:gap-x-6 gap-y-3">
                                                <div class="xl:col-span-12 col-span-12">
                                                    <p class="text-sm !mb-1 font-medium">Configure Notifications</p>
                                                    <p class="text-[12px] mb-0 text-textmuted dark:text-textmuted/50">Users can tailor their experience to
                                                        receive alerts for the types of events that matter to them.</p>
                                                </div>
                                                <div class="xl:col-span-12 col-span-12">
                                                    <div class="flex items-top justify-between mt-3">
                                                        <div class="mail-notification-settings">
                                                            <p class="text-sm !mb-1 font-medium">Push Notifications</p>
                                                            <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">Alerts sent to the user's mobile
                                                                device or desktop.</p>
                                                        </div>
                                                        <div class="toggle on toggle-success mb-0 float-sm-end"
                                                            id="push-notifications">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-top justify-between mt-3">
                                                        <div class="mail-notification-settings">
                                                            <p class="text-sm !mb-1 font-medium">Email Notifications</p>
                                                            <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">Messages sent to the user's email
                                                                address.</p>
                                                        </div>
                                                        <div class="toggle toggle-success mb-0 float-sm-end"
                                                            id="email-notifications">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-top justify-between mt-3">
                                                        <div class="mail-notification-settings">
                                                            <p class="text-sm !mb-1 font-medium">In-App Notifications</p>
                                                            <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">Alerts that appear within the
                                                                application interface.</p>
                                                        </div>
                                                        <div class="toggle toggle-success mb-0 float-sm-end"
                                                            id="in-app-notifications">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-top justify-between mt-3">
                                                        <div class="mail-notification-settings">
                                                            <p class="text-sm !mb-1 font-medium">SMS Notifications</p>
                                                            <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">Text messages sent to the user's
                                                                mobile phone.</p>
                                                        </div>
                                                        <div class="toggle toggle-success on mb-0 float-sm-end"
                                                            id="sms-notifications">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="security-tab-pane" class="hidden" role="tabpanel">
                                            <div class="flex justify-between items-center mb-4 flex-wrap gap-1">
                                                <div class="font-semibold block text-[15px]">Security Settings :</div>
                                                <div class="ti-btn ti-btn-primary ti-btn-sm"><i
                                                        class="ri-loop-left-line leading-none me-2"></i>Restore Changes</div>
                                            </div>
                                            <div class="sm:flex block items-top justify-between">
                                                <div class="w-2/4">
                                                    <p class="text-sm !mb-1 font-medium">Verification</p>
                                                    <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">Control how your profile information is
                                                        verified for security purposes.</p>
                                                </div>
                                                <div class="flex gap-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="email-notifications01" checked>
                                                        <label class="form-check-label" for="email-notifications01">
                                                            Email
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="sms-notifications01">
                                                        <label class="form-check-label" for="sms-notifications01">
                                                            SMS
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="phone-notifications">
                                                        <label class="form-check-label" for="phone-notifications">
                                                            Phone
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:flex block items-top justify-between mt-4">
                                                <div class="w-2/4">
                                                    <p class="text-sm !mb-1 font-medium">Login Verification</p>
                                                    <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">This helps protect accounts from
                                                        unauthorized access, even if a password is compromised.</p>
                                                </div>
                                                <a href="javascript:void(0);" class="link-primary underline">Set
                                                    Up Verification</a>
                                            </div>
                                            <div class="sm:flex block items-top justify-between mt-4">
                                                <div class="w-2/4">
                                                    <p class="text-sm !mb-1 font-medium">Password Verification</p>
                                                    <p class="text-[12px] !mb-0 text-textmuted dark:text-textmuted/50">This additional step helps ensure that the
                                                        person attempting to modify account details is the legitimate account
                                                        owner.</p>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="personal-details">
                                                    <label class="form-check-label" for="personal-details">
                                                        Require Personal Details
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer border-t-0">
                                    <div class="ti-btn-list float-end flex gap-2 flex-wrap">
                                        <button type="button" class="ti-btn ti-btn-secondary btn-wave">Deactivate Account</button>
                                        <button type="button" class="ti-btn ti-btn-primary btn-wave">Save Changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	


@endsection
