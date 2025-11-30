<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="<?php echo e(asset('images/' . strtolower(env('APP_NAME')) . '.png')); ?>"
                    alt="<?php echo e(strtolower(env('APP_NAME'))); ?> image" width="32" height="32">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2"><?php echo e(env('APP_NAME')); ?></span>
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
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('dashboard-list')): ?>
            <li class="menu-item">
                <a href="<?php echo e(route('dashboard')); ?>" class="menu-link">
                    <i class="menu-icon tf-icons fa-solid fa-house fs-6"></i>
                    <div data-i18n="Calendar"><?php echo e(__('Dashboard')); ?></div>
                </a>
            </li>
        <?php endif; ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer-list')): ?>
            <li class="menu-item">
                <a href="<?php echo e(route('customers.index')); ?>" class="menu-link">
                    <i class="menu-icon tf-icons fa-solid fa-user fs-6"></i>
                    <div data-i18n="Invoice"><?php echo e(__('Customers')); ?></div>
                </a>
            </li>
        <?php endif; ?>

        <?php if(auth()->user()->can('role-list') || auth()->user()->can('user-list')): ?>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-user-shield fs-6"></i>
                    <div>Management</div>
                </a>
                <ul class="menu-sub">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role-list')): ?>
                        <li class="menu-item">
                            <a href="<?php echo e(route('roles.index')); ?>" class="menu-link">
                                <div>Roles</div>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user-list')): ?>
                        <li class="menu-item">
                            <a href="<?php echo e(route('users.index')); ?>" class="menu-link">
                                <div>Users</div>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('activity-list')): ?>
                        <li class="menu-item">
                            <a href="<?php echo e(route('activities.index')); ?>" class="menu-link">
                                <div data-i18n="Invoice">Activity Logs</div>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>

    </ul>
</aside>
<?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>