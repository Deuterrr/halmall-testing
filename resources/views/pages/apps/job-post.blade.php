
@extends('layouts.master')

@section('styles')



@endsection

@section('content')
	
                    <!-- Start::page-header -->
                    <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
                        <div>
                            <h1 class="page-title font-medium text-lg mb-2">Job Post</h1>
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Jobs</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Job Post</li>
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
                        <div class="xxl:col-span-9 xl:col-span-8 col-span-12">
                            <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Post New Job
                                    </div>                       
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 gap-y-4"> 
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="job-title" class="ti-form-label">Job Title</label>
                                            <input type="text" class="form-control" id="job-title" placeholder="Job Title" value="UI/UX Developer">
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label class="ti-form-label">Job Category</label> 
                                            <select class="form-control" data-trigger name="Category-select">
                                                <option value="Choice 1">Development</option>
                                                <option value="Choice 2">Marketing</option>
                                                <option value="Choice 3">IT Software</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-6 col-span-12">
                                            <label class="ti-form-label">Working Experience</label> 
                                            <select class="form-control" data-trigger name="Experience">
                                                <option value="Choice 1">0 - 1 Years</option>
                                                <option value="Choice 2">1 - 3 Years</option>
                                                <option value="Choice 3">3 - 5 Years</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-6 col-span-12">
                                            <label class="ti-form-label">Job Type</label> 
                                            <select class="form-control" data-trigger name="jobtype">
                                                <option value="Choice 1">Contract</option>
                                                <option value="Choice 2">Freelance</option>
                                                <option value="Choice 3">Full Time</option>
                                                <option value="Choice 4">Part Time</option>
                                                <option value="Choice 5">Internship</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-6 col-span-12">
                                            <label class="ti-form-label">Priority</label> 
                                            <select class="form-control" data-trigger name="Priority">
                                                <option value="Choice 1">Normal</option>
                                                <option value="Choice 2">Urgent</option>
                                            </select>
                                        </div>  
                                        <div class="xl:col-span-6 col-span-12"> 
                                            <label class="ti-form-label">Vacancies</label> 
                                            <select class="form-control" data-trigger name="Vacancies">
                                                <option value="Choice 2">15</option> 
                                                <option value="Choice 3">20</option>
                                                <option value="Choice 4">30</option>
                                                <option value="Choice 5">40</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-6 col-span-12"> 
                                            <label class="ti-form-label">Salary</label> 
                                            <select class="form-control" data-trigger name="Salary">
                                                <option value="Choice 2">0 - $2,00,000 / Year</option> 
                                                <option value="Choice 3">$2,00,000 - $3,00,000 / Year</option>
                                                <option value="Choice 4">$3,00,000 - $5,00,000 / Year</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="skills" class="ti-form-label">Skills :</label>
                                            <select class="form-control" name="skills" id="skills" multiple>
                                            <option value="Choice 1" selected>HTML</option>
                                            <option value="Choice 2" selected>CSS</option>
                                            <option value="Choice 3" selected>JavaScript</option>
                                            <option value="Choice 4">React</option>
                                            </select>
                                        </div>      
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="job-deadline" class="ti-form-label">Job Deadline</label>
                                            <input type="text" class="form-control" id="job-deadline" placeholder="Job Deadline">
                                        </div>  
                                        <div class="xl:col-span-6 col-span-12"> 
                                            <label class="ti-form-label">Gender Requirement</label> 
                                            <select class="form-control" data-trigger name="gender">
                                                <option value="Choice 2">No Preferences</option> 
                                                <option value="Choice 3">Male Only</option>
                                                <option value="Choice 4">Female Only</option>
                                            </select>
                                        </div>                                      
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="language" class="ti-form-label">Languages :</label>
                                            <select class="form-control" name="language" id="language" multiple>
                                            <option value="Choice 1" selected>English</option>
                                            <option value="Choice 2">French</option>
                                            <option value="Choice 3">Arabic</option>
                                            <option value="Choice 4" selected>Hindi</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <label for="qualification" class="ti-form-label">Qualification :</label>
                                            <select class="form-control" name="Qualification" id="qualification" multiple>
                                            <option value="Choice 1" selected>Graduate</option>
                                            <option value="Choice 2">Diploma</option>
                                            <option value="Choice 3" selected>MBA</option>
                                            <option value="Choice 4" selected>MCA</option>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="job-description" class="ti-form-label">Job Description :</label>
                                            <textarea class="form-control" id="job-description" rows="4">Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet.</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer text-end">
                                    <a href="javascript:void(0);" class="ti-btn ti-btn-primary btn-wave waves-effect waves-light">
                                        <i class="bi bi-plus-circle"></i> Post Job
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-3 xl:col-span-4 col-span-12">
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Assign To Employer</div>
                                </div>
                                <div class="box-body">
                                    <div class="xl:col-span-12 col-span-12">
                                        <label class="ti-form-label">Employer Name</label> 
                                        <select class="form-control" data-trigger name="Category-select">
                                            <option value="Choice 1">Alice Angel</option>
                                            <option value="Choice 2">Justin  Roy</option>
                                            <option value="Choice 3">Georgia Kate</option>
                                            <option value="Choice 4">Jacob Jace</option>
                                        </select>
                                    </div>                                 
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-header">
                                    <div class="box-title">Company Details</div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12  gap-y-3">
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="Company-Name" class="ti-form-label">Company Name</label> 
                                            <input type="text" class="form-control" id="Company-Name" placeholder="Company Name" value="Tech Innovators Ltd.">
                                        </div>                                 
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="Company-Website" class="ti-form-label">Company Website</label> 
                                            <input type="text" class="form-control" id="Company-Website" placeholder="Company Website" value="http//www.techinnovatorltd.com">
                                        </div>  
                                        <div class="xl:col-span-12 col-span-12"> 
                                            <label class="ti-form-label">Country</label> 
                                            <select class="form-control" data-trigger name="Country">
                                                <option value="Choice 2">India</option> 
                                                <option value="Choice 3">USA</option>
                                                <option value="Choice 4">Germany</option>
                                                <option value="Choice 5">Spain</option>
                                                <option value="Choice 6">Urgentina</option>
                                            </select>
                                        </div> 
                                        <div class="xl:col-span-12 col-span-12">
                                            <label for="Company-Address" class="ti-form-label">Address</label> 
                                            <input type="text" class="form-control" id="Company-Address" placeholder="Company Address" value="USA">
                                        </div>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

@endsection

@section('scripts')
	
        <!-- Date & Time Picker JS -->
        <script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
        
        <!-- Job Post JS -->
        @vite('resources/assets/js/jobs-post.js')

@endsection
