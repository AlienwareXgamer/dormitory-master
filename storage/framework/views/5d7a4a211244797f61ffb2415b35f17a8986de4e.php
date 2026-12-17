<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dormitory Management System'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                },
            },
        };
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        @keyframes  fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes  floatSlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(12px, -14px) scale(1.04); }
        }
        main { animation: fadeInUp 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
        .animate-float-slow { animation: floatSlow 14s ease-in-out infinite; }
        button:active, a:active { transform: scale(0.98); }
        .dark body { background-color: #0b1120; color: #f1f5f9; }
        .dark header, .dark footer { background-color: rgba(15, 23, 42, 0.9) !important; border-color: #1e293b !important; }
        .dark .bg-white { background-color: #1e293b !important; color: #f1f5f9; }
        .dark .bg-slate-50, .dark .bg-gray-50 { background-color: #0f172a !important; }
        .dark .bg-slate-100, .dark .bg-gray-100 { background-color: #334155 !important; }
        .dark .border-slate-200, .dark .border-gray-200, .dark .border-slate-200\/90, .dark .border-slate-200\/80 { border-color: #334155 !important; }
        .dark .text-slate-900, .dark .text-gray-800, .dark .text-slate-800 { color: #f8fafc !important; }
        .dark .text-slate-700, .dark .text-gray-700 { color: #cbd5e1 !important; }
        .dark .text-slate-600, .dark .text-slate-500, .dark .text-gray-500, .dark .text-gray-600 { color: #94a3b8 !important; }
        .dark .bg-cyan-50 { background-color: rgba(8, 145, 178, 0.2) !important; }
        .dark .text-cyan-700 { color: #67e8f9 !important; }
        .dark .border-cyan-200\/80 { border-color: rgba(34, 211, 238, 0.3) !important; }
        .dark .hover\:bg-slate-100:hover { background-color: #334155 !important; }
        .dark input, .dark select, .dark textarea { background-color: #0f172a !important; color: #f8fafc !important; border-color: #475569 !important; }
    </style>
</head>
<body class="font-sans bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased transition-colors duration-300 relative">
    
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[56rem] h-[28rem] rounded-full bg-gradient-to-tr from-cyan-200/50 via-sky-200/40 to-emerald-200/30 dark:from-cyan-900/25 dark:via-blue-900/20 dark:to-emerald-900/15 blur-3xl animate-float-slow"></div>
        <div class="absolute -bottom-40 -right-24 w-[36rem] h-[24rem] rounded-full bg-gradient-to-tl from-blue-200/40 via-indigo-200/25 to-transparent dark:from-indigo-950/30 dark:via-cyan-950/20 dark:to-transparent blur-3xl"></div>
    </div>
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="<?php echo e(auth('admin')->check() ? route('home.index') : (auth('tenant')->check() ? route('tenant.portal') : route('landing.index'))); ?>" class="flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-600 to-blue-600 text-white flex items-center justify-center shadow-sm group-hover:shadow transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4a2 2 0 012-2h2a2 2 0 012 2v4M9 9h.01M15 9h.01M9 13h.01M15 13h.01"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg font-bold tracking-tight text-slate-900">Leticia Dormitory</span>
                </a>

                <div class="hidden md:flex items-center gap-3">
                
                <nav class="flex items-center gap-1 text-sm font-medium">
                    <?php if(auth()->guard('admin')->check()): ?>
                        <a href="<?php echo e(route('home.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('home.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Dashboard</a>
                        <a href="<?php echo e(route('rooms.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('rooms.*') || request()->routeIs('tenants.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Rooms</a>
                        <a href="<?php echo e(route('billing.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('billing.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Billing</a>
                        <a href="<?php echo e(route('payments.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('payments.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Payments</a>
                        <a href="<?php echo e(route('service_requests.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('service_requests.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Service Requests</a>
                        <?php if((auth('admin')->user()->role ?? 'admin') === 'admin'): ?>
                            <a href="<?php echo e(route('audit_logs.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('audit_logs.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Audit Logs</a>
                        <?php endif; ?>
                    <?php elseif(auth('tenant')->check()): ?>
                        <a href="<?php echo e(route('tenant.portal')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('tenant.portal') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">My Portal</a>
                        <a href="<?php echo e(route('contracts.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('contracts.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Contracts</a>
                        <a href="<?php echo e(route('leave_contracts.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('leave_contracts.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Request to Leave</a>
                        <a href="<?php echo e(route('service_requests.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('service_requests.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Service Requests</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('landing.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('landing.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Home</a>
                        <a href="<?php echo e(route('roomeds.index')); ?>" class="px-3 py-2 rounded-lg transition-colors <?php echo e(request()->routeIs('roomeds.*') || request()->routeIs('reservations.*') ? 'bg-cyan-50 text-cyan-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'); ?>">Reservations</a>
                    <?php endif; ?>
                </nav>

                
                <div class="flex items-center gap-2">
                    <?php if(auth('tenant')->check()): ?>
                        <?php
                            $tenantUser = auth('tenant')->user();
                            $tenantRoomNum = (string) (optional($tenantUser->room)->room_number ?? '');
                            $tenantNotifs = \App\Models\Announcement::where('audience', 'ALL')
                                ->orWhere(function ($q) use ($tenantRoomNum) {
                                    $q->where('audience', 'ROOM')->where('target_value', $tenantRoomNum);
                                })->latest()->limit(5)->get();
                            $unreadCount = $tenantNotifs->filter(function ($n) use ($tenantUser) {
                                return !$tenantUser->announcements_read_at || $n->created_at->gt($tenantUser->announcements_read_at);
                            })->count();
                        ?>
                        <div class="relative">
                            <button type="button" onclick="document.getElementById('tenant-notif-menu')?.classList.toggle('hidden')"
                                class="relative p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-colors" aria-label="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <?php if($unreadCount > 0): ?>
                                    <span class="absolute -top-0.5 -right-0.5 px-1.5 py-0.2 bg-rose-600 text-white text-[10px] font-bold rounded-full"><?php echo e($unreadCount); ?></span>
                                <?php endif; ?>
                            </button>
                            <div id="tenant-notif-menu" class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-xl shadow-xl p-3 space-y-2 z-50">
                                <div class="flex items-center justify-between px-1">
                                    <span class="text-xs font-bold text-slate-700">Announcements</span>
                                    <?php if($unreadCount > 0): ?>
                                        <form method="POST" action="<?php echo e(route('tenant.notifications.read')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="text-[11px] font-semibold text-cyan-600 hover:underline">Mark all as read</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <?php $__empty_1 = true; $__currentLoopData = $tenantNotifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100">
                                        <div class="text-xs font-bold text-slate-900"><?php echo e($notif->title); ?></div>
                                        <div class="text-[11px] text-slate-600 mt-0.5"><?php echo e($notif->body); ?></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-xs text-slate-500 px-1 py-2">No new announcements.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="button" onclick="toggleDarkMode()" title="Toggle Dark Mode"
                        class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-colors">
                        <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>

                    <?php if(auth()->guard('admin')->check()): ?>
                        <span class="h-5 w-px bg-slate-200 dark:bg-slate-700 mx-1"></span>
                        <span class="px-2.5 py-1 text-[11px] font-bold uppercase rounded-full bg-cyan-50 text-cyan-700"><?php echo e(auth('admin')->user()->role ?? 'admin'); ?></span>
                        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors shadow-sm">
                                Logout
                            </button>
                        </form>
                    <?php elseif(auth('tenant')->check()): ?>
                        <span class="h-5 w-px bg-slate-200 dark:bg-slate-700 mx-1"></span>
                        <span class="px-2.5 py-1 text-[11px] font-bold uppercase rounded-full bg-cyan-50 text-cyan-700">Resident</span>
                        <form method="POST" action="<?php echo e(route('tenant.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors shadow-sm">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <?php if(!request()->routeIs('landing.*', 'admin.login', 'tenant.login', 'roomeds.*', 'reservations.*')): ?>
                            <span class="h-5 w-px bg-slate-200 dark:bg-slate-700 mx-1"></span>
                            <a href="<?php echo e(route('tenant.login')); ?>" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">Resident Login</a>
                            <a href="<?php echo e(route('admin.login')); ?>" class="px-4 py-2 rounded-lg bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 text-white text-sm font-semibold transition-all shadow-sm">
                                Admin Login
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                </div>

                
                <button id="mobile-menu-btn" type="button" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm font-medium">
            <?php if(auth()->guard('admin')->check()): ?>
                <a href="<?php echo e(route('home.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Dashboard</a>
                <a href="<?php echo e(route('rooms.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Rooms</a>
                <a href="<?php echo e(route('billing.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Billing</a>
                <a href="<?php echo e(route('payments.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Payments</a>
                <a href="<?php echo e(route('service_requests.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Service Requests</a>
                <?php if((auth('admin')->user()->role ?? 'admin') === 'admin'): ?>
                    <a href="<?php echo e(route('audit_logs.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Audit Logs</a>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>" class="pt-2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-slate-900 text-white font-semibold">Logout</button>
                </form>
            <?php elseif(auth('tenant')->check()): ?>
                <a href="<?php echo e(route('tenant.portal')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">My Portal</a>
                <a href="<?php echo e(route('contracts.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Contracts</a>
                <a href="<?php echo e(route('leave_contracts.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Request to Leave</a>
                <a href="<?php echo e(route('service_requests.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Service Requests</a>
                <form method="POST" action="<?php echo e(route('tenant.logout')); ?>" class="pt-2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-slate-900 text-white font-semibold">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('landing.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Home</a>
                <a href="<?php echo e(route('roomeds.index')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Reservations</a>
                <?php if(!request()->routeIs('landing.*', 'admin.login', 'tenant.login', 'roomeds.*', 'reservations.*')): ?>
                    <a href="<?php echo e(route('tenant.login')); ?>" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Resident Login</a>
                    <a href="<?php echo e(route('admin.login')); ?>" class="block px-3 py-2 rounded-lg bg-cyan-600 text-white font-semibold text-center mt-2">Admin Login</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </header>

    <main class="flex-1">
        <?php if(session('success')): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="flash-alert flex items-center justify-between gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                    <button type="button" onclick="this.closest('.flash-alert').remove()" class="text-emerald-600 hover:text-emerald-800 font-bold">&times;</button>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="flash-alert flex items-center justify-between gap-3 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span><?php echo e(session('error')); ?></span>
                    </div>
                    <button type="button" onclick="this.closest('.flash-alert').remove()" class="text-rose-600 hover:text-rose-800 font-bold">&times;</button>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="border-t border-slate-200 bg-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <span>&copy; <?php echo e(date('Y')); ?> Dormitory Management System. All rights reserved.</span>
            <span>Built with Laravel &amp; Tailwind CSS</span>
        </div>
    </footer>

    <script>
        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
        setTimeout(function () {
            document.querySelectorAll('.flash-alert').forEach(function (el) {
                el.style.transition = 'opacity 0.4s ease';
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 400);
            });
        }, 5000);
    </script>
</body>
</html>
<?php /**PATH C:\Users\franc\Desktop\GITHUB\dormitory-master\resources\views/layouts/app.blade.php ENDPATH**/ ?>