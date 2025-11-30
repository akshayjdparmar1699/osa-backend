
<?php $__env->startSection('content'); ?>
    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('Module Name')); ?></th>
                    <th><?php echo e(__('Event')); ?></th>
                    <th><?php echo e(__('Changed By')); ?></th>
                    <th><?php echo e(__('Created At')); ?></th>
                    <th><?php echo e(__('Updates')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration + ($activities->currentPage() - 1) * $activities->perPage()); ?></td>
                        <td>
                            <?php
                                $logColor = match (strtolower($activity->log_name)) {
                                    'customer' => 'info', // light blue
                                    'order' => 'warning', // yellow
                                    'admin' => 'secondary', // gray
                                    'product' => 'success', // green
                                    default => 'dark', // fallback
                                };
                            ?>
                            <span class="badge bg-<?php echo e($logColor); ?>"><?php echo e(strtoupper($activity->log_name)); ?></span>
                        </td>


                        <td>
                            <?php
                                $eventColor = match ($activity->description) {
                                    'created' => 'success',
                                    'updated' => 'primary',
                                    'deleted' => 'danger',
                                    default => 'secondary',
                                };
                            ?>
                            <span class="badge bg-<?php echo e($eventColor); ?>"><?php echo e(ucfirst($activity->description)); ?></span>
                        </td>
                        <td><?php echo e($activity->causer->name ?? '-'); ?></td>
                        <td><?php echo e($activity->created_at ? formatDateTime($activity->created_at) : '-'); ?></td>
                        <td>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('activity-view')): ?>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#infoModal<?php echo e($activity->id); ?>">
                                    <?php echo e(__('Details')); ?>

                                </button>
                            <?php endif; ?>

                            <!-- modal -->
                            <div class="modal fade" id="infoModal<?php echo e($activity->id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo e(__('Activity Details')); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="accordion" id="accordion<?php echo e($activity->id); ?>">
                                                <?php if(count($activity->properties) > 0): ?>
                                                    <?php $__currentLoopData = $activity->properties['attributes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $newValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header"
                                                                id="heading<?php echo e($activity->id); ?><?php echo e($key); ?>">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse<?php echo e($activity->id); ?><?php echo e($key); ?>">
                                                                    <?php echo e(getFieldDisplayName($key)); ?>

                                                                </button>
                                                            </h2>
                                                            <div id="collapse<?php echo e($activity->id); ?><?php echo e($key); ?>"
                                                                class="accordion-collapse collapse"
                                                                data-bs-parent="#accordion<?php echo e($activity->id); ?>">
                                                                <div class="accordion-body">
                                                                    <strong>Old:</strong>
                                                                    <?php echo e($activity->properties['old'][$key] ?? '-'); ?><br>
                                                                    <strong>New:</strong> <?php echo e($newValue ?? '-'); ?>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php else: ?>
                                                    <p class="text-center text-muted"><?php echo e(__('No updates available')); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary"
                                                data-bs-dismiss="modal"><?php echo e(__('Close')); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="alert alert-warning mb-0"><?php echo e(__('No records found')); ?></div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between">
        <?php echo $__env->make('layouts.page_records', ['module' => $activities], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo e($activities->appends($_REQUEST)->links()); ?>

    </div>
    <!-- / Content -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/activity/index.blade.php ENDPATH**/ ?>