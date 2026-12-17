<?php $__env->startSection('title', 'Resident Portal'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <h1 class="font-display text-2xl font-bold text-slate-900">Welcome, <?php echo e($tenant->first_name); ?> <?php echo e($tenant->last_name); ?></h1>
        <p class="text-sm text-slate-500">Room <?php echo e($tenant->room->room_number ?? 'Unassigned'); ?> &bull; <?php echo e($tenant->email); ?></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-display text-lg font-bold text-slate-900">My Invoices</h2>
            <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="border border-slate-200 rounded-xl p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-bold text-slate-900"><?php echo e($inv->invoice_number); ?></span>
                            <span class="text-xs text-slate-500 ml-2">Period: <?php echo e($inv->billing_period); ?> | Due: <?php echo e($inv->due_date); ?></span>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full <?php echo e($inv->status === 'PAID' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'); ?>">
                            <?php echo e($inv->status); ?>

                        </span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between text-sm">
                        <span>Total: <strong>₱<?php echo e(number_format($inv->total_centavos / 100, 2)); ?></strong> | Paid: <strong>₱<?php echo e(number_format($inv->paid_centavos / 100, 2)); ?></strong></span>
                        <a href="<?php echo e(route('tenant.receipt', $inv)); ?>" target="_blank" class="text-cyan-600 hover:underline font-semibold">View / Print Full SOA</a>
                    </div>

                    <?php
                        $elecDiff = max(0, (int)$inv->elec_curr_reading - (int)$inv->elec_prev_reading);
                        $waterDiff = max(1, (int)$inv->water_curr_reading - (int)$inv->water_prev_reading);
                    ?>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs space-y-1">
                        <div class="flex justify-between"><span>Monthly Rental</span><span class="font-semibold">₱<?php echo e(number_format($inv->base_rent_centavos / 100, 2)); ?></span></div>
                        <div class="flex justify-between text-amber-900">
                            <span>Electricity (<?php echo e($inv->elec_prev_reading); ?> &rarr; <?php echo e($inv->elec_curr_reading); ?> = <?php echo e($elecDiff); ?> kWh &times; ₱<?php echo e(number_format($inv->elec_rate_centavos / 100, 2)); ?>)</span>
                            <span class="font-semibold">₱<?php echo e(number_format($inv->electricity_centavos / 100, 2)); ?></span>
                        </div>
                        <div class="flex justify-between text-sky-800"><span>Drinking Water</span><span class="font-semibold">₱<?php echo e(number_format($inv->drinking_water_centavos / 100, 2)); ?></span></div>
                        <div class="flex justify-between text-sky-800">
                            <span>Water (<?php echo e($inv->water_prev_reading); ?> &rarr; <?php echo e($inv->water_curr_reading); ?> = <?php echo e($waterDiff); ?> cu. min. 1 &times; ₱<?php echo e(number_format($inv->water_rate_centavos / 100, 2)); ?>)</span>
                            <span class="font-semibold">₱<?php echo e(number_format($inv->water_centavos / 100, 2)); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Internet Fee<?php echo e($inv->internet_exempted ? ' (*Exempted; own connection)' : ''); ?></span>
                            <span class="font-semibold"><?php echo e($inv->internet_exempted ? '—' : '₱' . number_format($inv->internet_fee_centavos / 100, 2)); ?></span>
                        </div>
                        <div class="flex justify-between"><span>Maintenance Fee</span><span class="font-semibold">₱<?php echo e(number_format($inv->maintenance_fee_centavos / 100, 2)); ?></span></div>
                        <?php if($inv->late_fee_centavos > 0): ?>
                            <div class="flex justify-between text-rose-700"><span>Late Fee</span><span class="font-semibold">₱<?php echo e(number_format($inv->late_fee_centavos / 100, 2)); ?></span></div>
                        <?php endif; ?>
                        <div class="flex justify-between border-t border-slate-200 pt-1.5 font-bold text-emerald-900">
                            <span>TOTAL AMOUNT DUE (CHINABANK: Elena Juanich Lazaro / 628602092827)</span>
                            <span>₱<?php echo e(number_format($inv->total_centavos / 100, 2)); ?></span>
                        </div>
                    </div>

                    <?php if($inv->status !== 'PAID'): ?>
                        <form method="POST" action="<?php echo e(route('tenant.upload_proof', $inv)); ?>" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-2 pt-2 border-t border-slate-100">
                            <?php echo csrf_field(); ?>
                            <input type="number" step="0.01" name="amount_php" value="<?php echo e(number_format($inv->balance_centavos / 100, 2, '.', '')); ?>" required class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                            <select name="payment_method" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                                <option value="GCASH">GCash</option>
                                <option value="QR_PH">QR Ph</option>
                                <option value="BANK_TRANSFER">Bank Transfer</option>
                            </select>
                            <input type="text" name="reference_number" placeholder="Ref #" required class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                            <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required class="text-xs">
                            <button type="submit" class="sm:col-span-4 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold rounded-lg">
                                Submit Payment Proof
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-500">No invoices found.</p>
            <?php endif; ?>
        </div>

        
        <div class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Announcements</h2>
                <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ann): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <h3 class="text-sm font-bold text-slate-800"><?php echo e($ann->title); ?></h3>
                        <p class="text-xs text-slate-600 mt-1"><?php echo e($ann->body); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-500">No announcements.</p>
                <?php endif; ?>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Submit Maintenance Request</h2>
                <form method="POST" action="<?php echo e(route('tenant.maintenance.store')); ?>" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="name" required placeholder="Describe issue (e.g. Wi-Fi down)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl">Submit Request</button>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Book Amenity</h2>
                <form method="POST" action="<?php echo e(route('tenant.amenity.book')); ?>" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <select name="amenity" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        <option value="LAUNDRY">Laundry</option>
                        <option value="STUDY_ROOM">Study Room</option>
                        <option value="GYM">Gym</option>
                    </select>
                    <input type="date" name="booking_date" value="<?php echo e(date('Y-m-d')); ?>" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="time_slot" value="09:00 AM - 10:00 AM" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl">Book Slot</button>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">My Visitor Log</h2>
                <form method="POST" action="<?php echo e(route('tenant.visitors.store')); ?>" class="space-y-2.5">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="visitor_name" required placeholder="Visitor Full Name" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="purpose" required placeholder="Purpose of Visit" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="id_presented" placeholder="ID Presented (optional)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl">Log Visitor Check-In</button>
                </form>
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $visitors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between text-xs bg-slate-50 p-2.5 rounded-lg">
                            <div>
                                <div class="font-bold text-slate-800"><?php echo e($v->visitor_name); ?></div>
                                <div class="text-slate-500"><?php echo e($v->purpose); ?> &bull; <?php echo e($v->time_out ? 'Out' : 'Active'); ?></div>
                            </div>
                            <?php if(!$v->time_out): ?>
                                <form method="POST" action="<?php echo e(route('tenant.visitors.checkout', $v)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-2.5 py-1 bg-slate-900 text-white font-semibold rounded-lg">Check Out</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-slate-500">No visitors logged yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\franc\Desktop\GITHUB\dormitory-master\resources\views/tenant-portal/index.blade.php ENDPATH**/ ?>