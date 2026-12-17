<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AroomController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LeaveContractController;
use App\Http\Controllers\LogStatusController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PendingBillsController;
use App\Http\Controllers\PendingContractController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomedController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TenantAuthController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantPortalController;
use App\Http\Controllers\VisitorLogController;

// Public & Tenant-facing routes
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/landing', [LandingController::class, 'index']);

// Admin Authentication
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Tenant Authentication & Unified Resident Portal
Route::get('/tenant/login', [TenantAuthController::class, 'showLoginForm'])->name('tenant.login');
Route::post('/tenant/login', [TenantAuthController::class, 'login'])->name('tenant.login.submit');
Route::get('/tenant/register', [TenantAuthController::class, 'showRegisterForm'])->name('tenant.register');
Route::post('/tenant/register', [TenantAuthController::class, 'register'])->name('tenant.register.submit');
Route::post('/tenant/logout', [TenantAuthController::class, 'logout'])->name('tenant.logout');

Route::middleware('auth:tenant')->prefix('tenant')->group(function () {
    Route::get('/portal', [TenantPortalController::class, 'index'])->name('tenant.portal');
    Route::post('/invoices/{invoice}/proof', [TenantPortalController::class, 'uploadProof'])->name('tenant.upload_proof');
    Route::get('/invoices/{invoice}/receipt', [TenantPortalController::class, 'receipt'])->name('tenant.receipt');
    Route::post('/maintenance', [TenantPortalController::class, 'storeMaintenance'])->name('tenant.maintenance.store');
    Route::post('/amenities', [TenantPortalController::class, 'bookAmenity'])->name('tenant.amenity.book');
    Route::post('/visitors', [TenantPortalController::class, 'storeVisitor'])->name('tenant.visitors.store');
    Route::post('/visitors/{visitor}/checkout', [TenantPortalController::class, 'checkoutVisitor'])->name('tenant.visitors.checkout');
    Route::post('/notifications/read', [TenantPortalController::class, 'markNotificationsRead'])->name('tenant.notifications.read');
});

// Public / Tenant Contracts (view & download only) & Leave Contracts
Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');
Route::get('/contracts/{id}/download', [ContractController::class, 'download'])->name('contracts.download');

Route::get('/leave-contracts', [LeaveContractController::class, 'index'])->name('leave_contracts.index');
Route::get('/leave-contracts/create', [LeaveContractController::class, 'create'])->name('leave_contracts.create');
Route::post('/leave-contracts', [LeaveContractController::class, 'store'])->name('leave_contracts.store');

// Public / Guest Room Reservations
Route::get('/roomeds', [RoomedController::class, 'index'])->name('roomeds.index');
Route::get('/roomeds/{roomed}/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/roomeds/{roomed}/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Service Requests (tenants & admins can view/create; admin actions protected below)
Route::get('/service_requests', [ServiceRequestController::class, 'index'])->name('service_requests.index');
Route::post('/service_requests', [ServiceRequestController::class, 'store'])->name('service_requests.store');

// Admin-only routes
Route::middleware('auth:admin')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');

    // Rooms
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

    // Tenants
    Route::get('/rooms/{room}/tenants/create', [TenantController::class, 'create'])->name('tenants.create');
    Route::post('/rooms/{room}/tenants', [TenantController::class, 'store'])->name('tenants.store');
    Route::get('/tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
    Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
    Route::get('/tenants/{tenant}/view', [TenantController::class, 'view'])->name('tenants.view');
    Route::put('/tenants/{tenant}/update-status', [TenantController::class, 'updateStatus'])->name('tenants.updateStatus');

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // Pending Bills
    Route::get('/pending-bills', [PendingBillsController::class, 'index'])->name('pending_bills.index');
    Route::get('/pending-bills/create', [PendingBillsController::class, 'create'])->name('pending_bills.create');
    Route::post('/pending-bills', [PendingBillsController::class, 'store'])->name('pending_bills.store');
    Route::get('/pending-bills/{pendingBill}/edit', [PendingBillsController::class, 'edit'])->name('pending_bills.edit');
    Route::put('/pending-bills/{pendingBill}', [PendingBillsController::class, 'update'])->name('pending_bills.update');
    Route::delete('/pending-bills/{pendingBill}', [PendingBillsController::class, 'destroy'])->name('pending_bills.destroy');

    // Pending Contracts & Admin Contract Upload
    Route::get('/contracts/create', [ContractController::class, 'create'])->name('contracts.create');
    Route::post('/contracts', [ContractController::class, 'store'])->name('contracts.store');
    Route::get('/pending-contracts', [PendingContractController::class, 'index'])->name('pending-contracts.index');
    Route::post('/pending-contracts/{id}/approve', [PendingContractController::class, 'approve'])->name('pending-contracts.approve');
    Route::post('/pending-contracts/{id}/disapprove', [PendingContractController::class, 'disapprove'])->name('pending-contracts.disapprove');
    Route::get('/pending-contracts/{id}/download', [PendingContractController::class, 'download'])->name('pending-contracts.download');

    // Admin Leave Contracts Review
    Route::get('/admin/leave-contracts', [LeaveContractController::class, 'adminIndex'])->name('admin.leave_contracts.index');
    Route::post('/admin/leave-contracts/{id}/approve', [LeaveContractController::class, 'approve'])->name('admin.leave_contracts.approve');
    Route::post('/admin/leave-contracts/{id}/disapprove', [LeaveContractController::class, 'disapprove'])->name('admin.leave_contracts.disapprove');
    Route::get('/admin/leave-contracts/{id}/download', [LeaveContractController::class, 'download'])->name('admin.leave_contracts.download');

    // Service Requests (Admin actions)
    Route::put('/service_requests/{serviceRequest}', [ServiceRequestController::class, 'update'])->name('service_requests.update');
    Route::post('/service_requests/{serviceRequest}/progress_reports', [ServiceRequestController::class, 'addProgressReport'])->name('service_requests.add_progress_report');
    Route::delete('/service_requests/{serviceRequest}', [ServiceRequestController::class, 'destroy'])->name('service_requests.destroy');

    // Statuses & Log Statuses
    Route::get('/statuses', [StatusController::class, 'index'])->name('statuses.index');
    Route::resource('log-statuses', LogStatusController::class)->except(['show']);

    // Reservations (Admin edit/delete/convert)
    Route::get('/reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::post('/reservations/{reservation}/convert', [ReservationController::class, 'convertToTenant'])->name('reservations.convert');

    // Archives
    Route::get('/arooms', [AroomController::class, 'index'])->name('arooms.index');
    Route::get('/arooms/{aroom}/archives/create', [ArchiveController::class, 'create'])->name('archives.create');
    Route::post('/arooms/{aroom}/archives', [ArchiveController::class, 'store'])->name('archives.store');
    Route::get('/archives/{archive}/edit', [ArchiveController::class, 'edit'])->name('archives.edit');
    Route::put('/archives/{archive}', [ArchiveController::class, 'update'])->name('archives.update');
    Route::delete('/archives/{archive}', [ArchiveController::class, 'destroy'])->name('archives.destroy');

    // Enterprise Billing, Announcements, Inventory, Visitors & Audit Logs
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/invoices', [BillingController::class, 'store'])->name('billing.store');
    Route::get('/billing/invoices/{invoice}/soa', [BillingController::class, 'soa'])->name('billing.soa');
    Route::post('/billing/generate', [BillingController::class, 'generate'])->name('billing.generate');
    Route::post('/billing/proofs/{proof}/approve', [BillingController::class, 'approveProof'])->name('billing.proof.approve');
    Route::post('/billing/proofs/{proof}/reject', [BillingController::class, 'rejectProof'])->name('billing.proof.reject');
    Route::get('/billing/export', [BillingController::class, 'exportCsv'])->name('billing.export');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{asset}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    Route::get('/visitors', [VisitorLogController::class, 'index'])->name('visitors.index');
    Route::post('/visitors', [VisitorLogController::class, 'store'])->name('visitors.store');
    Route::post('/visitors/{visitor}/checkout', [VisitorLogController::class, 'checkout'])->name('visitors.checkout');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware('role:admin')->name('audit_logs.index');
});
