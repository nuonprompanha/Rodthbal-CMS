<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="/Admin" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{asset('vendor/images/Rodthbal_CMS.png')}}" alt="Rodthbal Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Rodthbal CMS</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                aria-label="Main navigation" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="/Admin" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/Admin/budget" class="nav-link">
                        <i class="nav-icon bi bi-cash-coin"></i>
                        <p>Budget</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-people-group"></i>
                        <p>
                            Members
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('Admin.members.index') }}" class="nav-link">
                                <i class="nav-icon fa-solid fa-list"></i>
                                <p>All Members</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('Admin.members.register') }}" class="nav-link">
                                <i class="nav-icon fa-solid fa-user-plus"></i>
                                <p>Register</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-users-gear"></i>
                        <p>
                            Users Management
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/Admin/users" class="nav-link">
                                <i class="nav-icon fa-solid fa-users"></i>
                                <p>Users Accounts</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('Admin.users.required') }}" class="nav-link">
                                <i class="nav-icon fa-solid fa-user-clock"></i>
                                <p>User Required</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('Admin.users.suspended') }}" class="nav-link">
                                <i class="nav-icon fa-solid fa-users-slash"></i>
                                <p>User Suspend</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>