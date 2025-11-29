<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('images/' . strtolower(env('APP_NAME')) . '.png') }}"
                    alt="{{ strtolower(env('APP_NAME')) }} image" width="32" height="32">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">{{ env('APP_NAME') }}</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
            <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1 overflow-auto">
        <!-- Apps & Pages -->
        @can('dashboard-list')
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons fa-solid fa-house fs-6"></i>
                    <div data-i18n="Calendar">{{ __('Dashboard') }}</div>
                </a>
            </li>
        @endcan

        @can('customer-list')
            <li class="menu-item">
                <a href="{{ route('customers.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons fa-solid fa-user fs-6"></i>
                    <div data-i18n="Invoice">{{ __('Customers') }}</div>
                </a>
            </li>
        @endcan

        @if (auth()->user()->can('role-list') || auth()->user()->can('user-list'))
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-user-shield fs-6"></i>
                    <div>Management</div>
                </a>
                <ul class="menu-sub">
                    @can('role-list')
                        <li class="menu-item">
                            <a href="{{ route('roles.index') }}" class="menu-link">
                                <div>Roles</div>
                            </a>
                        </li>
                    @endcan

                    @can('user-list')
                        <li class="menu-item">
                            <a href="{{ route('users.index') }}" class="menu-link">
                                <div>Users</div>
                            </a>
                        </li>
                    @endcan

                    @can('activity-list')
                        <li class="menu-item">
                            <a href="{{ route('activities.index') }}" class="menu-link">
                                <div data-i18n="Invoice">Activity Logs</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif

    </ul>
</aside>
