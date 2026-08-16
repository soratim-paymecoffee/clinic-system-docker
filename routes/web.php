<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentBookingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\MedicineCategoryController;
use App\Http\Controllers\IllCategoryController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\IllTypeController;
use App\Http\Controllers\IllInvoiceController;
use App\Http\Controllers\MedicineInvoiceController;
use App\Http\Controllers\RoomInvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PublicHomeController::class, 'index'])->name('home');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Every logged-in role: profile + appointments
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');
});

// Admin + Receptionist: create/store FIRST (must be registered before the wildcard 'show' route below)
Route::middleware(['auth', 'role:admin,receptionist'])->group(function () {
    Route::resource('patients', PatientController::class)->only(['create', 'store', 'edit', 'update']);
    Route::resource('ill-invoices', IllInvoiceController::class)->only(['create', 'store']);
    Route::resource('medicine-invoices', MedicineInvoiceController::class)->only(['create', 'store']);
    Route::resource('room-invoices', RoomInvoiceController::class)->only(['create', 'store']);

    Route::patch('/ill-invoices/{illInvoice}/toggle-status', [IllInvoiceController::class, 'toggleStatus'])->name('ill-invoices.toggleStatus');
    Route::patch('/medicine-invoices/{medicineInvoice}/toggle-status', [MedicineInvoiceController::class, 'toggleStatus'])->name('medicine-invoices.toggleStatus');
    Route::patch('/room-invoices/{roomInvoice}/toggle-status', [RoomInvoiceController::class, 'toggleStatus'])->name('room-invoices.toggleStatus');
});

// Admin + Receptionist + Doctor: index/show (registered AFTER create, so 'create' isn't swallowed as an {id})
Route::middleware(['auth', 'role:admin,receptionist,doctor'])->group(function () {
    Route::resource('patients', PatientController::class)->only(['index', 'show']);
    Route::resource('ill-invoices', IllInvoiceController::class)->only(['index', 'show']);
    Route::resource('medicine-invoices', MedicineInvoiceController::class)->only(['index', 'show']);
    Route::resource('room-invoices', RoomInvoiceController::class)->only(['index', 'show']);
});

// Admin only: master/catalog data + deletion
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('departments', DepartmentController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::resource('medicine-categories', MedicineCategoryController::class);
    Route::resource('ill-categories', IllCategoryController::class);
    Route::resource('doctors', DoctorController::class);
    Route::post('/doctors/{doctor}/create-login', [DoctorController::class, 'createLogin'])->name('doctors.createLogin');
    Route::resource('rooms', RoomController::class);
    Route::patch('/rooms/{room}/check-out', [RoomController::class, 'checkOut'])->name('rooms.checkOut');
    Route::resource('medicines', MedicineController::class);
    Route::resource('ill-types', IllTypeController::class);

    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');

    Route::resource('patients', PatientController::class)->only(['destroy']);
    Route::resource('ill-invoices', IllInvoiceController::class)->only(['destroy']);
    Route::resource('medicine-invoices', MedicineInvoiceController::class)->only(['destroy']);
    Route::resource('room-invoices', RoomInvoiceController::class)->only(['destroy']);
});

Route::get('/book-appointment', [AppointmentBookingController::class, 'create'])->name('booking.create');
Route::post('/book-appointment', [AppointmentBookingController::class, 'store'])->name('booking.store');
Route::get('/book-appointment/success/{appointment}', [AppointmentBookingController::class, 'success'])->name('booking.success');

require __DIR__ . '/auth.php';
