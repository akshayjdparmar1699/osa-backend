<?php $__env->startSection('content'); ?>
    <div class="row">
        <!-- Outer Class -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Edit Customer</h5>
                <div class="card-body">

                    <form action="<?php echo e(route('customers.update', $customer->id)); ?>"
                        class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework" method="POST">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Personal Details -->
                        <div class="col-12">
                            <h6 class="fw-normal">Details</h6>
                            <hr class="mt-0">
                        </div>

                        <!-- Name -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Name</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="name" class="form-control"
                                    value="<?php echo e(old('name', $customer->name)); ?>" placeholder="Customer Name" required>
                                <span class="input-group-text">
                                    <i class="bx bx-user"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Phone</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="tel" name="phone" class="form-control"
                                    value="<?php echo e(old('phone', $customer->phone)); ?>" pattern="[0-9]{10}"
                                    placeholder="e.g. 9876543210" required>
                                <span class="input-group-text">
                                    <i class="bx bx-phone"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Village -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Village</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="village" class="form-control"
                                    value="<?php echo e(old('village', $customer->village)); ?>" placeholder="Village name" required>
                                <span class="input-group-text">
                                    <i class="bx bx-home"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['village'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Note -->
                        <div class="col-md-12 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Note</small>
                            <div class="input-group input-group-merge mt-2">
                                <textarea name="note" rows="3" class="form-control" placeholder="Optional note..."><?php echo e(old('note', $customer->note)); ?></textarea>
                                <span class="input-group-text">
                                    <i class="bx bx-edit"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['note'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Buttons -->
                        <div class="pt-4">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Update</button>

                            <a href="<?php echo e(route('customers.index')); ?>">
                                <button type="button" class="btn btn-label-secondary">Cancel</button>
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
        <!-- /Outer Class -->
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/customers/edit.blade.php ENDPATH**/ ?>