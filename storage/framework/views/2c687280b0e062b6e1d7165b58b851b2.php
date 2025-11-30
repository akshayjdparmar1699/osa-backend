<?php $__env->startSection('content'); ?>
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Total Customers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2"><?php echo e($totalCustomers); ?></h3>
                            </div>
                        </div>
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="fa-solid fa-users fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Active Customers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h3 class="mb-0 me-2"><?php echo e($activeCustomers); ?></h3>
                            </div>
                        </div>
                        <span class="badge bg-label-success rounded p-2">
                            <i class="fa-solid fa-user-check fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <canvas id="customerChart" height="100"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('customerChart').getContext('2d');
        const customerChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($yearlyCustomers)); ?>,
                datasets: [{
                    label: 'Customers',
                    data: <?php echo json_encode(array_values($yearlyCustomers)); ?>,
                    backgroundColor: ['#0d6efd', '#198754'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    },
                }
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/om-sai-aalubhandar/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>