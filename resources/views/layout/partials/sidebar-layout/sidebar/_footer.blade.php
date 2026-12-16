<!--begin::Footer-->
<div class="aside-footer flex-column-auto px-5 pt-4 border-top border-gray-200" id="kt_aside_footer">
    <div class="d-flex align-items-center justify-content-between gap-2">

        <!--begin::Logout Button-->
        <a href="{{ route('logout') }}" class="btn btn-sm btn-light-danger fw-bold d-flex align-items-center justify-content-center flex-grow-1 py-2.5 rounded-3">
            <i class="ki-duotone ki-entrance-left fs-2 me-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <span>Log Out</span>
        </a>
        <!--end::Logout Button-->

        <!--begin::User Settings Dropdown-->
        <div>
            <button type="button" class="btn btn-sm btn-icon btn-light btn-active-light-primary py-2.5 px-4 rounded-3"
                data-kt-menu-trigger="click"
                data-kt-menu-overflow="true"
                data-kt-menu-placement="top-end"
                title="Pengaturan Akun & Tema">
                <i class="ki-duotone ki-setting-2 fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </button>

            <!--begin::User account menu-->
            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px shadow-lg border border-gray-200" data-kt-menu="true">
                <!--begin::Menu item-->
                <div class="menu-item px-3">
                    <div class="menu-content d-flex align-items-center px-3">
                        <div class="symbol symbol-45px symbol-circle me-4">
                            <img alt="Avatar" src="{{ avatar(session('avatar')) }}" class="object-cover object-top rounded-circle" />
                        </div>
                        <div class="d-flex flex-column overflow-hidden">
                            <div class="fw-bold text-gray-900 fs-6 text-truncate">
                                {{ session('name') }}
                            </div>
                            <a href="{{ route('profile.show') }}" class="fw-semibold text-muted text-hover-primary fs-7 text-truncate">
                                {{ session('email') }}
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Menu item-->

                <div class="separator my-2"></div>

                <div class="menu-item px-4">
                    <a href="{{ route('profile.show') }}" class="menu-link px-4 rounded-2">
                        <i class="ki-outline ki-user fs-4 me-3 text-gray-500"></i>
                        My Profile
                    </a>
                </div>

                <!--begin::Theme Mode Submenu-->
                <div class="menu-item px-4" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-end" data-kt-menu-offset="-15px, 0">
                    <a href="javascript:void(0)" class="menu-link px-4 rounded-2">
                        <span class="menu-title position-relative">
                            Mode Tema
                            <span class="fs-8 rounded bg-light px-2 py-1 position-absolute translate-middle-y top-50 end-0">
                                <span class="theme-light-show">Light</span>
                                <span class="theme-dark-show">Dark</span>
                            </span>
                        </span>
                    </a>
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-3 fs-base w-150px" data-kt-menu="true">
                        <div class="menu-item px-3 my-0">
                            <a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="light">
                                <span class="menu-icon"><i class="ki-outline ki-night-day fs-2"></i></span>
                                <span class="menu-title">Light</span>
                            </a>
                        </div>
                        <div class="menu-item px-3 my-0">
                            <a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="dark">
                                <span class="menu-icon"><i class="ki-outline ki-moon fs-2"></i></span>
                                <span class="menu-title">Dark</span>
                            </a>
                        </div>
                        <div class="menu-item px-3 my-0">
                            <a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="system">
                                <span class="menu-icon"><i class="ki-outline ki-screen fs-2"></i></span>
                                <span class="menu-title">System</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Theme Mode Submenu-->

                <div class="separator my-2"></div>

                <div class="menu-item px-4">
                    <a href="{{ route('logout') }}" class="menu-link px-4 rounded-2 text-danger">
                        <i class="ki-outline ki-exit-right fs-4 me-3 text-danger"></i>
                        Sign Out
                    </a>
                </div>
            </div>
            <!--end::User account menu-->
        </div>
        <!--end::User Settings Dropdown-->

    </div>
</div>
<!--end::Footer-->