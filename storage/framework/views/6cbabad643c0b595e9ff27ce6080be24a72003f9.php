<?php $__env->startSection('title', 'Service Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-screen-xl mx-auto px-4 py-8 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Service Requests</h1>
        <p class="text-sm text-gray-500">Submit maintenance requests and track progress reports</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('service_requests.store')); ?>" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <?php echo csrf_field(); ?>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">New Service Request</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Request Title</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required
                    placeholder="e.g., Leaky faucet" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="tenant_id" class="block text-sm font-medium text-gray-700 mb-1">Tenant</label>
                <select id="tenant_id" name="tenant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tenant->id); ?>" data-room-id="<?php echo e($tenant->room_id); ?>" <?php echo e(old('tenant_id') == $tenant->id ? 'selected' : ''); ?>>
                            <?php echo e($tenant->first_name); ?> <?php echo e($tenant->last_name); ?> (Room <?php echo e($tenant->room->room_number ?? 'N/A'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="hidden" id="room_id" name="room_id" value="<?php echo e(old('room_id', $tenants->first()->room_id ?? '')); ?>">
            </div>

            <div>
                <label for="date_issued" class="block text-sm font-medium text-gray-700 mb-1">Date Issued</label>
                <input id="date_issued" type="date" name="date_issued" value="<?php echo e(old('date_issued', date('Y-m-d'))); ?>" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-2 px-4 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Submit Request
                </button>
            </div>
        </div>
    </form>

    
    <div class="space-y-4">
        <h2 class="text-xl font-bold text-gray-800">In Progress</h2>
        <?php $__empty_1 = true; $__currentLoopData = $inProgressRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800"><?php echo e($req->name); ?></h3>
                        <p class="text-sm text-gray-500">
                            Tenant: <?php echo e($req->tenant->first_name ?? 'Unknown'); ?> <?php echo e($req->tenant->last_name ?? ''); ?> |
                            Room <?php echo e($req->room->room_number ?? 'N/A'); ?> |
                            Issued: <?php echo e($req->date_issued); ?>

                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">In Progress</span>
                        <?php if(auth()->guard('admin')->check()): ?>
                            <form method="POST" action="<?php echo e(route('service_requests.update', $req)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg">
                                    Mark Completed
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('service_requests.destroy', $req)); ?>" onsubmit="return confirm('Delete this request?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg">
                                    Delete
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($req->progressReports->isNotEmpty()): ?>
                    <div class="border-t border-gray-100 pt-3 space-y-2">
                        <p class="text-xs font-semibold uppercase text-gray-500">Progress Reports</p>
                        <?php $__currentLoopData = $req->progressReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="text-sm bg-gray-50 rounded-lg p-3">
                                <span class="font-semibold text-gray-700"><?php echo e($report->date); ?>:</span>
                                <span class="text-gray-600"><?php echo e($report->description); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check()): ?>
                    <form method="POST" action="<?php echo e(route('service_requests.add_progress_report', $req)); ?>" class="border-t border-gray-100 pt-3 flex flex-col sm:flex-row gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="date" name="date" value="<?php echo e(date('Y-m-d')); ?>" required class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                        <input type="text" name="description" required placeholder="Add progress report..." class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                            Add Report
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-gray-500 bg-white border border-gray-200 rounded-xl p-6 text-center">No in-progress service requests.</p>
        <?php endif; ?>
    </div>

    
    <div class="space-y-4">
        <h2 class="text-xl font-bold text-gray-800">Completed</h2>
        <?php $__empty_1 = true; $__currentLoopData = $completedRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800"><?php echo e($req->name); ?></h3>
                        <p class="text-sm text-gray-500">
                            Tenant: <?php echo e($req->tenant->first_name ?? 'Unknown'); ?> <?php echo e($req->tenant->last_name ?? ''); ?> |
                            Room <?php echo e($req->room->room_number ?? 'N/A'); ?> |
                            Issued: <?php echo e($req->date_issued); ?>

                        </p>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 self-start">Completed</span>
                </div>
                <?php if($req->progressReports->isNotEmpty()): ?>
                    <div class="border-t border-gray-100 pt-3 space-y-2">
                        <?php $__currentLoopData = $req->progressReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="text-sm bg-gray-50 rounded-lg p-3">
                                <span class="font-semibold text-gray-700"><?php echo e($report->date); ?>:</span>
                                <span class="text-gray-600"><?php echo e($report->description); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-gray-500 bg-white border border-gray-200 rounded-xl p-6 text-center">No completed service requests.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tenantSelect = document.getElementById('tenant_id');
        const roomInput = document.getElementById('room_id');
        function syncRoomId() {
            const selected = tenantSelect.options[tenantSelect.selectedIndex];
            if (selected) {
                roomInput.value = selected.getAttribute('data-room-id') || '';
            }
        }
        if (tenantSelect && roomInput) {
            syncRoomId();
            tenantSelect.addEventListener('change', syncRoomId);
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\franc\Desktop\GITHUB\dormitory-master\resources\views/servicerequests/index.blade.php ENDPATH**/ ?>