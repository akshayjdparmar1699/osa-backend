

<?php $__env->startSection('content'); ?>
    <div class="row">
        <!-- Outer Class -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Add Admin User</h5>
                <div class="card-body">
                    <form action="<?php echo e(route('users.store')); ?>" class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST">
                        <?php echo csrf_field(); ?>

                        <!-- Personal Details -->
                        <div class="col-12">
                            <h6 class="fw-normal">Details</h6>
                            <hr class="mt-0">
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Name</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name"
                                    value="<?php echo e(old('name')); ?>" required>
                                <span class="input-group-text">
                                    <i class="bx bx-user"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Email</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>"
                                    placeholder="<?php echo e('example@' . strtolower(env('APP_NAME')) . '.com'); ?>" required>
                                <span class="input-group-text">
                                    <i class="bx bx-mail-send"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Phone</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="tel" name="phone" id="phone" value="<?php echo e(old('phone')); ?>"
                                    class="form-control" pattern="[0-9]{10}" placeholder="e.g. 9988776655" required>
                                <span class="input-group-text">
                                    <i class="bx bx-phone"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Role</small>
                            <div class="input-group input-group-merge mt-2">
                                <select id="role" name="role" class="form-select">
                                    <option value="0">
                                        Select Role
                                    </option>
                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>" <?php if(old('role') == $value): echo 'selected'; endif; ?>>
                                            <?php echo e(strtoupper($key)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 form-password-toggle">
                            <small class="text-light fw-semibold d-block">Password</small>
                            <div class="input-group input-group-merge mt-2">
                                <input class="form-control" type="password" name="password" placeholder="············">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 form-password-toggle">
                            <small class="text-light fw-semibold d-block">Confirm Password</small>
                            <div class="input-group input-group-merge mt-2">
                                <input class="form-control" type="password" name="password_confirmation"
                                    placeholder="············">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if(session('error')): ?>
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong><?php echo e(session('error')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <a href="<?php echo e(route('users.index')); ?>">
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

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/user/create.blade.php ENDPATH**/ ?>