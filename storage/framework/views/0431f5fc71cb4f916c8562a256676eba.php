

<?php $__env->startSection('css'); ?>
    <style>
        span {
            display: inline-block;
            vertical-align: middle;
            line-height: normal;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex h-100 align-items-center justify-content-center">
        <h1 style="color: #5a8dee">Welcome to <?php echo e(env('APP_NAME')); ?> Managment </h1>
    </div>
<?php $__env->startSection('scripts'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/welcome.blade.php ENDPATH**/ ?>