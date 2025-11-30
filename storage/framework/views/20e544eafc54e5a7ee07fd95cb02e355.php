

<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row gy-4">
        <!-- User Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
            <!-- User Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="user-avatar-section">
                        <div class=" d-flex align-items-center flex-column">
                            <img class="img-fluid rounded my-4"
                                src="<?php echo e(asset('images/' . strtolower(env('APP_NAME')) . '.png')); ?>" height="110"
                                width="110" alt="User avatar">
                            <div class="user-info text-center">
                                <h5 class="mb-2"><?php echo e($adminUser->name); ?></h5>
                                <span class="badge bg-label-secondary"><?php echo e($adminUser->roles[0]->name); ?></span>
                            </div>
                        </div>
                    </div>
                    <h5 class="pb-2 border-bottom mb-4">Details</h5>
                    <div class="info-container">

                        <form action="<?php echo e(route('users.changeRole', $adminUser->id)); ?>" method="POST"
                            class="fv-plugins-bootstrap5 fv-plugins-framework">
                            <?php echo csrf_field(); ?>

                            <div class="col-md-12 mb-3 fv-plugins-icon-container">
                                <small class="text-light fw-semibold d-block" for="newPassword">Email</small>
                                <div class="input-group input-group-merge">
                                    <input type="text" name="email" id="email" value="<?php echo e($adminUser->email); ?>"
                                        class="form-control" readonly>
                                    <span class="input-group-text">
                                        <i class="bx bx-mail"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3 fv-plugins-icon-container">
                                <small class="text-light fw-semibold d-block" for="newPassword">Role</small>
                                <div class="input-group input-group-merge">
                                    <select id="role" name="role" class="form-select">
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>" <?php if(old('role', $adminUser->roles[0]->id) == $value): echo 'selected'; endif; ?>>
                                                <?php echo e($key); ?>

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

                            <div class="col-md-12 mb-3 fv-plugins-icon-container">
                                <small class="text-light fw-semibold d-block" for="newPassword">Phone</small>
                                <div class="input-group input-group-merge">
                                    <input type="tel" name="phone" id="phone"
                                        value="<?php echo e(old('phone', $adminUser->phone)); ?>" class="form-control"
                                        pattern="[0-9]{10}" placeholder="e.g. 9988776655">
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
                                <div style="inline-block" class="mt-3">
                                    <button type="submit" name="btnChangeRole"
                                        class="btn btn-label-primary me-sm-3 me-1">Save</button>
                                    <a href="<?php echo e(route('users.index')); ?>">
                                        <button type="button" class="btn btn-label-danger">Cancel</button>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /User Card -->
        </div>
        <!--/ User Sidebar -->

        <!-- User Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- Change Password -->
            <div class="card mb-4">
                <h5 class="card-header">Change Password</h5>
                <div class="card-body">
                    <div class="alert alert-warning" role="alert">
                        <h6 class="alert-heading mb-1">Ensure that these requirements are met</h6>
                        <ul>
                            <li>Minimum length required : 8</li>
                            <li>Maximum length allowed : 20</li>
                            <li>Must contain one uppercase letter</li>
                            <li>Must contain one smallcase letter</li>
                            <li>Must contain one special character from : @,#,!,$,&</li>
                        </ul>
                    </div>
                    <form action="<?php echo e(route('users.update', $adminUser->id)); ?>" method="POST"
                        class="fv-plugins-bootstrap5 fv-plugins-framework">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="row">
                            <div class="col-md-12 mb-3 form-password-toggle">
                                <small class="text-light fw-semibold d-block" for="newPassword">Current Password</small>
                                <div class="input-group input-group-merge">
                                    <input class="form-control" type="password" name="current_password"
                                        placeholder="············">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                                <?php $__errorArgs = ['current_password'];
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
                            <div class="col-md-12 mb-3 form-password-toggle">
                                <small class="text-light fw-semibold d-block" for="newPassword">New Password</small>
                                <div class="input-group input-group-merge">
                                    <input class="form-control" type="password" name="password"
                                        placeholder="············">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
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
                            <div class="col-md-12 mb-3 form-password-toggle">
                                <small class="text-light fw-semibold d-block" for="confirmPassword">Confirm New
                                    Password</small>
                                <div class="input-group input-group-merge">
                                    <input class="form-control" type="password" name="password_confirmation"
                                        placeholder="············">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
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
                            <div style="inline-block">
                                <button type="submit" name="btnChangePassWord"
                                    class="btn btn-label-primary me-sm-3 me-1">Save</button>
                                <a href="<?php echo e(route('users.index')); ?>">
                                    <button type="button" class="btn btn-label-danger">Cancel</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!--/ Change Password -->
        </div>
        <!--/ User Content -->
    </div>

    <!-- / Content -->

<?php $__env->startSection('scripts'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/user/edit.blade.php ENDPATH**/ ?>