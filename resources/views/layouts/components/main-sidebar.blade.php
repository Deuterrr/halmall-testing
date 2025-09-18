<aside class="app-sidebar" id="sidebar">
    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{ url('index') }}" class="header-logo">
            <img src="{{ asset('build/assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo">
            <img src="{{ asset('build/assets/images/brand-logos/toggle-dark.png') }}" alt="logo" class="toggle-dark">
            <img src="{{ asset('build/assets/images/brand-logos/desktop-dark.png') }}" alt="logo"
                class="desktop-dark">
            <img src="{{ asset('build/assets/images/brand-logos/desktop-white.png') }}" alt="logo"
                class="desktop-white">
            <img src="{{ asset('build/assets/images/brand-logos/toggle-logo.png') }}" alt="logo"
                class="toggle-logo">
            <img src="{{ asset('build/assets/images/brand-logos/toggle-white.png') }}" alt="logo"
                class="toggle-white">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-col sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                    viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <!-- Start::slide__category -->
                {{-- <li class="slide__category"><span class="category-name">Dashboards</span></li> --}}
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <path
                                d="M104,216V152h48v64h64V120a8,8,0,0,0-2.34-5.66l-80-80a8,8,0,0,0-11.32,0l-80,80A8,8,0,0,0,40,120v96Z"
                                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Dashboards</span>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Dashboards</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index') }}" class="side-menu__item">Sales</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index2') }}" class="side-menu__item">Analytics</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index3') }}" class="side-menu__item">Ecommerce</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index4') }}" class="side-menu__item">CRM</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index5') }}" class="side-menu__item">Crypto</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index6') }}" class="side-menu__item">NFT</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index7') }}" class="side-menu__item">Projects</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index8') }}" class="side-menu__item">Jobs</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index9') }}" class="side-menu__item">HRM</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index10') }}" class="side-menu__item">Courses</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index11') }}" class="side-menu__item">Stocks</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index12') }}" class="side-menu__item">Medical</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index13') }}" class="side-menu__item">POS System</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index14') }}" class="side-menu__item">Podcast</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index15') }}" class="side-menu__item">School</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('index16') }}" class="side-menu__item">Social Media</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Web Apps</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <rect x="48" y="48" width="64" height="64" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <rect x="144" y="48" width="64" height="64" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <rect x="48" y="144" width="64" height="64" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <rect x="144" y="144" width="64" height="64" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Apps</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Apps</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('full-calendar') }}" class="side-menu__item">Full Calendar</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('gallery') }}" class="side-menu__item">Gallery</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('sweet-alerts') }}" class="side-menu__item">Sweet Alerts</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Ecommerce
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('add-products') }}" class="side-menu__item">Add Product</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('cart') }}" class="side-menu__item">Cart</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('checkout') }}" class="side-menu__item">Checkout</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('edit-products') }}" class="side-menu__item">Edit Products</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('order-details') }}" class="side-menu__item">Order Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('orders') }}" class="side-menu__item">Orders</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('products') }}" class="side-menu__item">Products</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('product-details') }}" class="side-menu__item">Product
                                        Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('products-list') }}" class="side-menu__item">Products List</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('wishlist') }}" class="side-menu__item">Wishlist</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Projects
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('projects-list') }}" class="side-menu__item">Projects List</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('projects-overview') }}" class="side-menu__item">Project
                                        Overview</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('projects-create') }}" class="side-menu__item">Create Project</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Task
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('task-kanban-board') }}" class="side-menu__item">Kanban Board</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('task-list-view') }}" class="side-menu__item">List View</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('task-details') }}" class="side-menu__item">Task Details</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Jobs
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('job-details') }}" class="side-menu__item">Job Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('job-company-search') }}" class="side-menu__item">Search
                                        Company</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('job-search') }}" class="side-menu__item">Search Jobs</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('job-post') }}" class="side-menu__item">Job Post</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('jobs-list') }}" class="side-menu__item">Jobs List</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('job-candidate-search') }}" class="side-menu__item">Search
                                        Candidate</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('job-candidate-details') }}" class="side-menu__item">Candidate
                                        Details</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">NFT
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('nft-marketplace') }}" class="side-menu__item">Market Place</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('nft-details') }}" class="side-menu__item">NFT Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('nft-create') }}" class="side-menu__item">Create NFT</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('nft-wallet-integration') }}" class="side-menu__item">Wallet
                                        Integration</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('nft-live-auction') }}" class="side-menu__item">Live Auction</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">CRM
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('crm-contacts') }}" class="side-menu__item">Contacts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crm-companies') }}" class="side-menu__item">Companies</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crm-deals') }}" class="side-menu__item">Deals</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crm-leads') }}" class="side-menu__item">Leads</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Crypto
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('crypto-transactions') }}"
                                        class="side-menu__item">Transactions</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crypto-currency-exchange') }}" class="side-menu__item">Currency
                                        Exchange</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crypto-buy-sell') }}" class="side-menu__item">Buy & Sell</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crypto-marketcap') }}" class="side-menu__item">Marketcap</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('crypto-wallet') }}" class="side-menu__item">Wallet</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <polyline points="32 176 128 232 224 176" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polyline points="32 128 128 184 224 128" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polygon points="32 80 128 136 224 80 128 24 32 80" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Nested Menu</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Nested Menu</a>
                        </li>
                        <li class="slide">
                            <a href="javascript:void(0);" class="side-menu__item">Nested-1</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Nested-2
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="javascript:void(0);" class="side-menu__item">Nested-2.1</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="javascript:void(0);" class="side-menu__item">Nested-2.2
                                        <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                                    <ul class="slide-menu child3">
                                        <li class="slide">
                                            <a href="javascript:void(0);" class="side-menu__item">Nested-2.2.1</a>
                                        </li>
                                        <li class="slide">
                                            <a href="javascript:void(0);" class="side-menu__item">Nested-2.2.2</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Crafted</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <rect x="40" y="88" width="176" height="128" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <circle cx="128" cy="152" r="12" />
                            <path d="M88,88V56a40,40,0,0,1,80,0V88" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Authentication</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Authentication</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('coming-soon') }}" class="side-menu__item">Coming Soon</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Create Password
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('create-password-basic') }}" class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('create-password-cover') }}" class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Lock Screen
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('lockscreen-basic') }}" class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('lockscreen-cover') }}" class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Reset Password
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('reset-password-basic') }}" class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('reset-password-cover') }}" class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Sign Up
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('sign-up-basic') }}" class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('sign-up-cover') }}" class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Sign In
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('sign-in-basic') }}" class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('sign-in-cover') }}" class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Two Step Verification
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('two-step-verification-basic') }}"
                                        class="side-menu__item">Basic</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('two-step-verification-cover') }}"
                                        class="side-menu__item">Cover</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('under-maintenance') }}" class="side-menu__item">Under Maintenance</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <circle cx="128" cy="128" r="96" fill="none" stroke="currentColor"
                                stroke-miterlimit="10" stroke-width="16" />
                            <line x1="128" y1="136" x2="128" y2="80" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <circle cx="128" cy="172" r="12" />
                        </svg>
                        <span class="side-menu__label">Error</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Error</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('error401') }}" class="side-menu__item">401 - Error</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('error404') }}" class="side-menu__item">404 - Error</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('error500') }}" class="side-menu__item">500 - Error</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <rect x="32" y="48" width="192" height="160" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="80" y1="96" x2="176" y2="96" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="80" y1="128" x2="176" y2="128" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="80" y1="160" x2="176" y2="160" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Pages</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 pages-ul">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Pages</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Blog
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('blog') }}" class="side-menu__item">Blog</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('blog-details') }}" class="side-menu__item">Blog Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('blog-create') }}" class="side-menu__item">Create Blog</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('chat') }}" class="side-menu__item">Chat</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Email
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('mail') }}" class="side-menu__item">Mail App</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('mail-settings') }}" class="side-menu__item">Mail Settings</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('emptypage') }}" class="side-menu__item">Empty</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('faqs') }}" class="side-menu__item">FAQ's</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('file-manager') }}" class="side-menu__item">File Manager</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Invoice
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('invoice-create') }}" class="side-menu__item">Create Invoice</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('invoice-details') }}" class="side-menu__item">Invoice
                                        Details</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('invoice-list') }}" class="side-menu__item">Invoice List</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('pricing') }}" class="side-menu__item">Pricing</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('profile') }}" class="side-menu__item">Profile</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('profile-settings') }}" class="side-menu__item">Profile Settings</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('landing') }}" class="side-menu__item">Landing Page</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('reviews') }}" class="side-menu__item">Reviews</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('search-results') }}" class="side-menu__item">Search</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('team') }}" class="side-menu__item">Team</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('terms-conditions') }}" class="side-menu__item">Terms & Conditions</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('timeline') }}" class="side-menu__item">Timeline</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('to-do-list') }}" class="side-menu__item">To Do List</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Modules</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <path d="M32,216V56a8,8,0,0,1,8-8H216a8,8,0,0,1,8,8V216l-32-16-32,16-32-16L96,216,64,200Z"
                                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="144" y1="112" x2="192" y2="112" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="144" y1="144" x2="192" y2="144" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <rect x="64" y="96" width="48" height="64" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Forms</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Forms</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('form-advanced') }}" class="side-menu__item">Form Advanced</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Form Elements
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('form-inputs') }}" class="side-menu__item">Inputs</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-check-radios') }}" class="side-menu__item">Checks &
                                        Radios</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-input-group') }}" class="side-menu__item">Input Group</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-select') }}" class="side-menu__item">Form Select</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-range') }}" class="side-menu__item">Range Slider</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-input-masks') }}" class="side-menu__item">Input Masks</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-file-uploads') }}" class="side-menu__item">File
                                        Uploads</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-datetime-pickers') }}" class="side-menu__item">Date,Time
                                        Picker</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-color-pickers') }}" class="side-menu__item">Color
                                        Pickers</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('advanced-select') }}" class="side-menu__item">Advanced
                                        Select</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('input-number') }}" class="side-menu__item">Input Number</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('passwords') }}" class="side-menu__item">Passwords</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('counters-markup') }}" class="side-menu__item">Counters &
                                        Markup</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('form-switch') }}" class="side-menu__item">Form Switch</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('form-layout') }}" class="side-menu__item">Form Layouts</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('form-wizard') }}" class="side-menu__item">Form Wizards</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('quill-editor') }}" class="side-menu__item">Quill Editor</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('form-validation') }}" class="side-menu__item">Validation</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('form-select2') }}" class="side-menu__item">Select2</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <rect x="24" y="56" width="208" height="40" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <path d="M216,96v96a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V96" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="104" y1="136" x2="152" y2="136" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Ui Elements</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 mega-menu">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Ui Elements</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('alerts') }}" class="side-menu__item">Alerts</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('badge') }}" class="side-menu__item">Badge</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('breadcrumb') }}" class="side-menu__item">Breadcrumb</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('buttons') }}" class="side-menu__item">Buttons</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('buttongroup') }}" class="side-menu__item">Button Group</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('cards') }}" class="side-menu__item">Cards</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('dropdowns') }}" class="side-menu__item">Dropdowns</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('images-figures') }}" class="side-menu__item">Images & Figures</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('indicators') }}" class="side-menu__item">Indicators</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('listgroup') }}" class="side-menu__item">List Group</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('navs-tabs') }}" class="side-menu__item">Navs & Tabs</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('object-fit') }}" class="side-menu__item">Object Fit</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('pagination') }}" class="side-menu__item">Pagination</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('popovers') }}" class="side-menu__item">Popovers</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('progress') }}" class="side-menu__item">Progress</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('skeleton') }}" class="side-menu__item">Skeleton</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('spinners') }}" class="side-menu__item">Spinners</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('toasts') }}" class="side-menu__item">Toasts</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('tooltips') }}" class="side-menu__item">Tooltips</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('typography') }}" class="side-menu__item">Typography</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <path
                                d="M40.49,205.52,93,61.14a7.79,7.79,0,0,1,12.84-2.85l91.88,91.88A7.79,7.79,0,0,1,194.86,163L50.48,215.51A7.79,7.79,0,0,1,40.49,205.52Z"
                                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <path d="M168,72s0-24,24-24,24-24,24-24" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <line x1="144" y1="16" x2="144" y2="40" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="216" y1="112" x2="232" y2="128" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="216" y1="80" x2="240" y2="72" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="78.09" y1="102.09" x2="153.91" y2="177.91" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="101.11" y1="197.11" x2="58.89" y2="154.89" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Advanced UI</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Advanced Ui</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('accordions-collpase') }}" class="side-menu__item">Accordions &
                                Collapse</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('draggable-cards') }}" class="side-menu__item">Draggable Cards</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('media-player') }}" class="side-menu__item">Media Player</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('modals-closes') }}" class="side-menu__item">Modals & Closes</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('navbar') }}" class="side-menu__item">Navbar</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('offcanvas') }}" class="side-menu__item">Offcanvas</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('ratings') }}" class="side-menu__item">Ratings</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('ribbons') }}" class="side-menu__item">Ribbons</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('scrollspy') }}" class="side-menu__item">Scrollspy</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('sortable-list') }}" class="side-menu__item">Sortable JS</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('swiperjs') }}" class="side-menu__item">Swiper JS</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('tour') }}" class="side-menu__item">Tour</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <circle cx="128" cy="96" r="80" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <circle cx="128" cy="96" r="48" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polyline points="176 160 176 240 127.99 216 80 240 80 160.01" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Utilities</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Utilities</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('avatars') }}" class="side-menu__item">Avatars</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('borders') }}" class="side-menu__item">Borders</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('colors') }}" class="side-menu__item">Colors</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('columns') }}" class="side-menu__item">Columns</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('css-grid') }}" class="side-menu__item">Grid</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('flex') }}" class="side-menu__item">Flex</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide">
                    <a href="{{ url('widgets') }}" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <rect x="32" y="80" width="192" height="48" rx="8" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <path d="M208,128v72a8,8,0,0,1-8,8H56a8,8,0,0,1-8-8V128" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="128" y1="80" x2="128" y2="208" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <path
                                d="M176.79,31.21c9.34,9.34,9.89,25.06,0,33.82C159.88,80,128,80,128,80s0-31.88,15-48.79C151.73,21.32,167.45,21.87,176.79,31.21Z"
                                fill="none" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="16" />
                            <path
                                d="M79.21,31.21c-9.34,9.34-9.89,25.06,0,33.82C96.12,80,128,80,128,80s0-31.88-15-48.79C104.27,21.32,88.55,21.87,79.21,31.21Z"
                                fill="none" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Widgets</span>
                    </a>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Tools & Components</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <circle cx="128" cy="128" r="96" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polygon points="176 80 112 112 80 176 144 144 176 80" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Maps</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Maps</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('vector-maps') }}" class="side-menu__item">Vector Maps</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('leaflet-maps') }}" class="side-menu__item">Leaflet Maps</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('google-maps') }}" class="side-menu__item">Google Maps</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide">
                    <a href="{{ url('icons') }}" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <polyline points="48 139.59 48 216 208 216 208 139.59" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <path d="M54,40H202a8,8,0,0,1,7.69,5.8L224,96H32L46.34,45.8A8,8,0,0,1,54,40Z"
                                fill="none" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="16" />
                            <path d="M96,96v16a32,32,0,0,1-64,0V96" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <path d="M160,96v16a32,32,0,0,1-64,0V96" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <path d="M224,96v16a32,32,0,0,1-64,0V96" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Icons</span>
                    </a>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <polyline points="224 208 32 208 32 48" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polyline points="200 72 128 144 96 112 32 176" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                            <polyline points="200 112 200 72 160 72" fill="none" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Charts</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Charts</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Apex Charts
                                <i class="ri-arrow-right-s-line side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="{{ url('apex-line-charts') }}" class="side-menu__item">Line
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-area-charts') }}" class="side-menu__item">Area
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-column-charts') }}" class="side-menu__item">Column
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-bar-charts') }}" class="side-menu__item">Bar Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-mixed-charts') }}" class="side-menu__item">Mixed
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-rangearea-charts') }}" class="side-menu__item">Range
                                        Area Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-timeline-charts') }}" class="side-menu__item">Timeline
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-funnel-charts') }}" class="side-menu__item">Funnel
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-candlestick-charts') }}"
                                        class="side-menu__item">CandleStick
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-boxplot-charts') }}" class="side-menu__item">Boxplot
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-bubble-charts') }}" class="side-menu__item">Bubble
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-scatter-charts') }}" class="side-menu__item">Scatter
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-heatmap-charts') }}" class="side-menu__item">Heatmap
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-treemap-charts') }}" class="side-menu__item">Treemap
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-pie-charts') }}" class="side-menu__item">Pie Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-radialbar-charts') }}" class="side-menu__item">Radialbar
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-radar-charts') }}" class="side-menu__item">Radar
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-polararea-charts') }}" class="side-menu__item">Polararea
                                        Charts</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ url('apex-slope-charts') }}" class="side-menu__item">Slope
                                        Charts</a>
                                </li>
                            </ul>
                        </li>
                        <li class="slide">
                            <a href="{{ url('chartjs-charts') }}" class="side-menu__item">Chartjs Charts</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('echarts') }}" class="side-menu__item">Echart Charts</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 256 256">
                            <rect width="256" height="256" fill="none" />
                            <path d="M32,56H224a0,0,0,0,1,0,0V192a8,8,0,0,1-8,8H40a8,8,0,0,1-8-8V56A0,0,0,0,1,32,56Z"
                                fill="none" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="16" />
                            <line x1="32" y1="104" x2="224" y2="104" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="32" y1="152" x2="224" y2="152" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                            <line x1="88" y1="104" x2="88" y2="200" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="16" />
                        </svg>
                        <span class="side-menu__label">Tables</span>
                        <i class="ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Tables</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('tables') }}" class="side-menu__item">Tables</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('grid-tables') }}" class="side-menu__item">Grid JS Tables</a>
                        </li>
                        <li class="slide">
                            <a href="{{ url('data-tables') }}" class="side-menu__item">Data Tables</a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->

            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
