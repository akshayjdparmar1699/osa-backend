

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/select2/select2.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/tagify/tagify.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="row">
        <!-- Select2 -->
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header"> <?php echo e(strtoupper($roleWithPermissions->name)); ?> Permissions </h5>
                <div class="card-body">
                    <div class="row">

                        <form action="<?php echo e(route('roles.update', $roleWithPermissions->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            
                            <?php if($roleWithPermissions->id != 1): ?>
                                <div class="row">
                                    <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4 mb-4">
                                            <div class="text-body h4 mb-0"><?php echo e(getModuleDisplayName($value)); ?>

                                            </div>

                                            <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if($value == explode('-', $permission->name)[0]): ?>
                                                    <div class="mt-2">
                                                        <input class="form-check-input me-1" type="checkbox"
                                                            id="permission<?php echo e($permission->id); ?>" name="permission[]"
                                                            value="<?php echo e($permission->id); ?>" <?php if(in_array($permission->id, $assignedPermissionIds)): echo 'checked'; endif; ?>>
                                                        <label class="form-check-label"
                                                            for="permission<?php echo e($permission->id); ?>"><?php echo e($permission->title); ?></label>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <div class="alert alert-danger mt-3" role="alert">
                                                    No records found!
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <div class="pt-4">
                                    <button type="submit"
                                        class="btn btn-label-primary me-sm-3 me-1"><?php echo e(__('Save')); ?></button>
                                    <a href="<?php echo e(route('roles.show', $roleWithPermissions->id)); ?>">
                                        <button type="button" class="btn btn-label-danger"><?php echo e(__('Reset')); ?></button>
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-primary mt-3" role="alert">
                                    <?php echo e(__('Super admin is Granted with all the permissions by default')); ?>

                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Select2 -->
    </div>
    

    <?php $__env->startSection('scripts'); ?>
        <script src="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.js')); ?>"></script>

        <script src="<?php echo e(asset('assets/js/forms-typeahead.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/vendor/libs/select2/select2.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/vendor/libs/tagify/tagify.js')); ?>"></script>

        <script src="<?php echo e(asset('assets/vendor/libs/bloodhound/bloodhound.js')); ?>"></script>

        <script src="<?php echo e(asset('assets/js/forms-selects.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/forms-tagify.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/forms-typeahead.js')); ?>"></script>
    <?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/role/show.blade.php ENDPATH**/ ?>