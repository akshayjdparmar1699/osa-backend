<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="col-md">
        <div class="card card-action mb-4">
            <div class="card-header">
                <h5 class="card-action-title">Customers</h5>
                <div class="card-action-element">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="card-expand">
                                <i class="tf-icons bx bx-fullscreen"></i>
                            </a>
                        </li>

                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="card-collapsible">
                                <i class="tf-icons bx bx-chevron-up"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <form action="<?php echo e(route('customers.index')); ?>" method="GET">
                    <div class="d-flex row">
                        <!-- Search by Name -->
                        <div class="col-md-3 mt-3">
                            <div class="form-group">
                                <input type="search" name="search" class="form-control" placeholder="Search by Name"
                                    value="<?php echo e($filter['search'] ?? ''); ?>">
                            </div>
                        </div>

                        <!-- Filter by Status -->
                        <div class="col-md-2 mt-3">
                            <select id="status" name="status" class="form-select">
                                <option value="" <?php if(($filter['status'] ?? '') == ''): echo 'selected'; endif; ?>>Select Status</option>
                                <option value="1" <?php if(($filter['status'] ?? '') == '1'): echo 'selected'; endif; ?>>Active</option>
                                <option value="0" <?php if(($filter['status'] ?? '') == '0'): echo 'selected'; endif; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-4 mt-3">
                            <button type="submit" class="btn rounded-pill btn-label-danger">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                            <a class="ms-2" href="<?php echo e(route('customers.index')); ?>">
                                <button type="button" class="btn rounded-pill btn-label-primary">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </a>
                        </div>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer-add')): ?>
                            <div class="col-md-3 mt-3 text-end">
                                <a href="<?php echo e(route('customers.create')); ?>">
                                    <button class="btn rounded-pill btn-primary" type="button">
                                        Add Customer
                                    </button>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>


                <div class="row mt-4">
                    <div class="card-content collapse show">
                        <div class="table-responsive">
                            <table class="table table-bordered table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Village</th>
                                        <th class="text-center">Note</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="text-center"><?php echo e($loop->iteration); ?></td>

                                            <td class="text-center"><?php echo e($customer->name); ?></td>

                                            <td class="text-center"><?php echo e($customer->phone); ?></td>

                                            <td class="text-center"><?php echo e($customer->village); ?></td>

                                            <td class="text-center"><?php echo e($customer->note ?? '-'); ?></td>

                                            <td class="text-center">
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer-status')): ?>
                                                    <form method="POST"
                                                        action="<?php echo e(route('customers.changeStatus', $customer->id)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <label class="switch switch-danger me-0">
                                                            <input type="checkbox" class="switch-input show_confirm"
                                                                <?php if($customer->is_active): echo 'checked'; endif; ?>>
                                                            <span class="switch-toggle-slider">
                                                                <span class="switch-on"><i class="bx bx-check"></i></span>
                                                                <span class="switch-off"><i class="bx bx-x"></i></span>
                                                            </span>
                                                            <span class="switch-label"></span>
                                                        </label>
                                                    </form>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-center">
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer-edit')): ?>
                                                    <a href="<?php echo e(route('customers.edit', $customer->id)); ?>" target="_blank"
                                                        class="link-primary">
                                                        <i class="bx bx-edit bx-burst-hover bx-sm me-1"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer-delete')): ?>
                                                    <form style="display:inline-block" method="POST"
                                                        action="<?php echo e(route('customers.destroy', $customer->id)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <a type="button" class="link-danger show_confirm_role">
                                                            <i class="bx bx-trash bx-tada-hover bx-sm text-center"></i>
                                                        </a>
                                                    </form>
                                                <?php endif; ?>
                                            </td>

                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="12" class="text-center">
                                                <div class="alert alert-danger mt-3" role="alert">
                                                    No records found!
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <?php echo $__env->make('layouts.page_records', ['module' => $customers], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo e($customers->appends($_REQUEST)->links()); ?>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php $__env->startSection('scripts'); ?>
        <script src="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.js')); ?>"></script>

        <script type="text/javascript">
            $('.show_confirm').click(function(event) {
                var form = $(this).closest("form");
                event.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You are about to change customer status.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, update it!",
                    customClass: {
                        confirmButton: "btn btn-label-success me-3",
                        cancelButton: "btn btn-label-secondary",
                    },
                    buttonsStyling: false,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        </script>
    <?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/customers/index.blade.php ENDPATH**/ ?>