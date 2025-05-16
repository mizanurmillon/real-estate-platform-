<div id="kt_aside" class="aside aside-default aside-hoverable " data-kt-drawer="true" data-kt-drawer-name="aside"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start"
    data-kt-drawer-toggle="#kt_aside_toggle">

    <!--begin::Brand-->
    <div class="px-10 pb-5 aside-logo flex-column-auto pt-9" id="kt_aside_logo">
        <!--begin::Logo-->
        <a href="{{ route('admin.dashboard') }}" style="display: block; width: 160px; height: auto;">
            <img alt="Logo" src="{{ asset($systemSetting->logo ?? 'backend/media/logos/logo-default.svg') }}"
                class="max-h-50px logo-default theme-light-show" style="width: 100%; height: auto;" />
            <img alt="Logo" src="{{ asset($systemSetting->logo ?? 'backend/media/logos/logo-default.svg') }}"
                class="max-h-50px logo-minimize" style="width: 100%; height: auto;" />
        </a>
        <!--end::Logo-->
    </div>
    <!--end::Brand-->

    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid ps-3 pe-1">
        <!--begin::Aside Menu-->

        <!--begin::Menu-->
        <div class="my-5 menu menu-sub-indention menu-column menu-rounded menu-title-gray-600 menu-icon-gray-400 menu-active-bg menu-state-primary menu-arrow-gray-500 fw-semibold fs-6 mt-lg-2 mb-lg-0"
            id="kt_aside_menu" data-kt-menu="true">

            <div class="mx-4 hover-scroll-y" id="kt_aside_menu_wrapper" data-kt-scroll="true"
                data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
                data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="20px"
                data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer">

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-element-11 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </div>

                <div class="menu-item">
                    <div class="menu-content">
                        <div class="mx-1 my-2 separator"></div>
                    </div>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.our_teams.*') ? 'active' : '' }}"
                        href="{{ route('admin.our_teams.index') }}">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24"
                                height="24" stroke-width="2">
                                <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                <path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1"></path>
                                <path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                <path d="M17 10h2a2 2 0 0 1 2 2v1"></path>
                                <path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                <path d="M3 13v-1a2 2 0 0 1 2 -2h2"></path>
                            </svg>
                        </span>
                        <span class="menu-title">Our Teams</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.our_offices.*') ? 'active' : '' }}"
                        href="{{ route('admin.our_offices.index') }}">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24"
                                height="24" stroke-width="2">
                                <path d="M3 21l18 0"></path>
                                <path d="M5 21v-14l8 -4v18"></path>
                                <path d="M19 21v-10l-6 -4"></path>
                                <path d="M9 9l0 .01"></path>
                                <path d="M9 12l0 .01"></path>
                                <path d="M9 15l0 .01"></path>
                                <path d="M9 18l0 .01"></path>
                            </svg>
                        </span>
                        <span class="menu-title">Our Offices</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.our_services.*') ? 'active' : '' }}"
                        href="{{ route('admin.our_services.index') }}">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24"
                                height="24" stroke-width="2">
                                <path d="M4 13c.325 2.532 1.881 4.781 4 6"></path>
                                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2"></path>
                                <path d="M4 5v4h4"></path>
                                <path d="M12 15h2a1 1 0 0 1 1 1v1a1 1 0 0 1 -1 1h-1a1 1 0 0 0 -1 1v1a1 1 0 0 0 1 1h2">
                                </path>
                                <path d="M18 15v2a1 1 0 0 0 1 1h1"></path>
                                <path d="M21 15v6"></path>
                            </svg>
                        </span>
                        <span class="menu-title">Our Services</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}"
                        href="{{ route('admin.blogs.index') }}">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24"
                                height="24" stroke-width="2">
                                <path
                                    d="M3 4m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z">
                                </path>
                                <path d="M7 8h10"></path>
                                <path d="M7 12h10"></path>
                                <path d="M7 16h10"></path>
                            </svg>
                        </span>
                        <span class="menu-title">Blogs</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"
                        href="{{ route('admin.faqs.index') }}">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24"
                                height="24" stroke-width="2">
                                <path
                                    d="M19.875 6.27c.7 .398 1.13 1.143 1.125 1.948v7.284c0 .809 -.443 1.555 -1.158 1.948l-6.75 4.27a2.269 2.269 0 0 1 -2.184 0l-6.75 -4.27a2.225 2.225 0 0 1 -1.158 -1.948v-7.285c0 -.809 .443 -1.554 1.158 -1.947l6.75 -3.98a2.33 2.33 0 0 1 2.25 0l6.75 3.98h-.033z">
                                </path>
                                <path d="M12 16v.01"></path>
                                <path d="M12 13a2 2 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483"></path>
                            </svg>
                        </span>
                        <span class="menu-title">FAQ</span>
                    </a>
                </div>

                <div data-kt-menu-trigger="click"
                    class="menu-item {{ request()->routeIs(['profile.setting', 'stripe.setting', 'paypal.setting', 'dynamic_page.*', 'system.index', 'mail.setting', 'social.index']) ? 'active show' : '' }} menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="fa-solid fa-gear fs-2"></i>
                        </span>
                        <span class="menu-title">Setting</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a href="{{ route('profile.setting') }}"
                                class="menu-link {{ request()->routeIs('profile.setting') ? 'active' : '' }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Profile Setting</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a href="{{ route('system.index') }}"
                                class="menu-link {{ request()->routeIs('system.index') ? 'active' : '' }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">System Setting</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a href="{{ route('dynamic_page.index') }}"
                                class="menu-link {{ request()->routeIs(['dynamic_page.index', 'dynamic_page.create', 'dynamic_page.update']) ? 'active show' : '' }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Dynamic Page</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a href="{{ route('mail.setting') }}"
                                class="menu-link {{ request()->routeIs('mail.setting') ? 'active' : '' }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Mail Setting</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a href="{{ route('social.index') }}"
                                class="menu-link {{ request()->routeIs('social.index') ? 'active' : '' }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Social Media</span>
                            </a>
                        </div>
                    </div>
                </div>
                 <div data-kt-menu-trigger="click"
                    class="menu-item {{ request()->routeIs(['admin.cms.home.choose.index','admin.cms.more_gives.purpose.index','admin.cms.banner.index','admin.cms.overview.index']) ? 'active show' : '' }} menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="fa-solid fa-list-check" style="font-size:20px;"></i>
                        </span>
                        <span class="menu-title">CMS</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Banner</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.overview.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Overview</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.overview.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.overview.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Overview</span>
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.home.banner.index','admin.cms.home.choose.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Home</span>
                                <span class="menu-arrow"></span>
                            </span>

                           

                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.home.choose.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.home.choose.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Choose</span>
                                    </a>
                                </div>
                            </div>


                        </div>
                    </div>

                    

                </div>
                 <div data-kt-menu-trigger="click"
                    class="menu-item {{ request()->routeIs(['admin.cms.home.banner.index','admin.cms.buying.banner.index','admin.cms.selling.banner.index','admin.cms.commercial.banner.index','admin.cms.contact.banner.index','admin.cms.join.banner.index','admin.cms.about.banner.index','admin.cms.team.banner.index','admin.cms.blog.banner.index','admin.cms.more_gives.banner.index','admin.cms.united_real_state.banner.index','admin.cms.our_office.banner.index','admin.cms.home.choose.index','admin.cms.more_gives.purpose.index']) ? 'active show' : '' }} menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="fa-solid fa-list-check" style="font-size:20px;"></i>
                        </span>
                        <span class="menu-title">CMS</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.home.banner.index','admin.cms.home.choose.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Home</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.home.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.home.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>

                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.home.choose.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.home.choose.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Choose</span>
                                    </a>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.buying.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Buying</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.buying.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.buying.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.selling.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Selling</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.selling.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.selling.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.commercial.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Commercial</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.commercial.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.commercial.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.contact.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Contact</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.contact.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.contact.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.join.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Join</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.join.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.join.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.about.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">About</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.about.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.about.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.team.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">Team</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.team.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.team.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.blog.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">
                                    Blog
                                </span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.blog.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.blog.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 


                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.more_gives.banner.index','admin.cms.more_gives.purpose.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">
                                    More Gives
                                </span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.more_gives.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.more_gives.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.more_gives.purpose.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.more_gives.purpose.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Purpose</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.united_real_state.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">
                                    United Real State
                                </span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.united_real_state.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.united_real_state.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="menu-sub menu-sub-accordion">
                        <div data-kt-menu-trigger="click"
                            class="menu-item {{ request()->routeIs(['admin.cms.our_office.banner.index']) ? 'active show' : '' }} menu-accordion">
                            <span class="menu-link">
                                <span class="menu-title">
                                    Our Office
                                </span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a href="{{ route('admin.cms.our_office.banner.index') }}"
                                        class="menu-link {{ request()->routeIs('admin.cms.our_office.banner.index') ? 'active' : '' }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Banner</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
