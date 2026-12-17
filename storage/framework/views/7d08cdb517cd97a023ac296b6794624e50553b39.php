<?php $__env->startSection('title', 'Upload Contract'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 py-8 space-y-8">
    <?php if(auth()->guard('admin')->check()): ?>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">Upload Contract</h1>
        <p class="text-sm text-gray-500 mb-6">Upload a dormitory contract (PDF, max 10MB).</p>

        <?php if($errors->any()): ?>
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('contracts.store')); ?>" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tenant / Contract Name</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date_issued" class="block text-sm font-medium text-gray-700 mb-1">Date Issued</label>
                    <input id="date_issued" type="date" name="date_issued" value="<?php echo e(old('date_issued')); ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div>
                    <label for="date_expired" class="block text-sm font-medium text-gray-700 mb-1">Date Expired</label>
                    <input id="date_expired" type="date" name="date_expired" value="<?php echo e(old('date_expired')); ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
            </div>

            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Contract PDF</label>
                <input id="file" type="file" name="file" accept="application/pdf" required
                    class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
            </div>

            <button type="submit" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                Upload Contract
            </button>
        </form>
    </div>
    <?php endif; ?>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Submitted Contracts</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Date Issued</th>
                    <th class="px-4 py-3 text-left">Date Expired</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">File</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-medium"><?php echo e($contract->name); ?></td>
                        <td class="px-4 py-3"><?php echo e($contract->date_issued); ?></td>
                        <td class="px-4 py-3"><?php echo e($contract->date_expired); ?></td>
                        <td class="px-4 py-3 text-center">
                            <?php if($contract->is_approved): ?>
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="<?php echo e(route('contracts.download', $contract->id)); ?>" class="text-cyan-600 hover:underline font-semibold">Download PDF</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No contracts available yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\franc\Desktop\GITHUB\dormitory-master\resources\views/contracts/index.blade.php ENDPATH**/ ?>