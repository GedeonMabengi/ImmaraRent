<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Bailleur\DashboardController as BailleurDashboardController;
use App\Http\Controllers\Bailleur\PropertyController;
use App\Http\Controllers\Bailleur\TenantController;
use App\Http\Controllers\Bailleur\RentalController;
use App\Http\Controllers\Bailleur\AvocatController as BailleurAvocatController;
use App\Http\Controllers\Bailleur\TenantQuickController;
use App\Http\Controllers\PaymentController as BailleurPaymentController;

use App\Http\Controllers\Avocat\DashboardController as AvocatDashboardController;
use App\Http\Controllers\Avocat\BailleurController as AvocatBailleurController;
use App\Http\Controllers\Avocat\DocumentController as AvocatDocumentController;

use App\Http\Controllers\Locataire\DashboardController as LocataireDashboardController;
use App\Http\Controllers\Locataire\RentalController as LocataireRentalController;
use App\Http\Controllers\Locataire\RentalRequestController;
use App\Http\Controllers\Locataire\PaymentController as LocatairePaymentController;
use App\Http\Controllers\Locataire\ProfileController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DocumentController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (Auth::check()) {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isBailleur()) {
            return redirect()->route('bailleur.dashboard');
        } elseif ($user->isAvocat()) {
            return redirect()->route('avocat.dashboard');
        } elseif ($user->isLocataire()) {
            return redirect()->route('locataire.dashboard');
        }
    }

    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('property-types', PropertyTypeController::class);
        Route::post('/property-types/{propertyType}/toggle-status',
            [PropertyTypeController::class, 'toggleStatus'])
            ->name('property-types.toggle-status');

        Route::resource('users', UserController::class);
        Route::post('/users/{user}/toggle-status',
            [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
});

/*
|--------------------------------------------------------------------------
| Bailleur Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:bailleur'])
    ->prefix('bailleur')
    ->name('bailleur.')
    ->group(function () {

        Route::get('/dashboard', [BailleurDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('properties', PropertyController::class);

        Route::get('/property-types/{propertyType}/info',
            [PropertyController::class, 'getPropertyTypeInfo'])
            ->name('property-types.info');

        Route::resource('tenants', TenantController::class);

        Route::get('/tenants-quick/create',
            [TenantQuickController::class, 'create'])
            ->name('tenants.quick.create');

        Route::post('/tenants-quick',
            [TenantQuickController::class, 'store'])
            ->name('tenants.quick.store');

        Route::get('/tenants-quick/search',
            [TenantQuickController::class, 'search'])
            ->name('tenants.quick.search');

        Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
        Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
        Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
        Route::post('/rentals/{rental}/documents', [RentalController::class, 'addDocument'])->name('rentals.add-document');

        Route::get('/avocats', [BailleurAvocatController::class, 'index'])->name('avocats.index');
        Route::get('/avocats/create', [BailleurAvocatController::class, 'create'])->name('avocats.create');
        Route::post('/avocats', [BailleurAvocatController::class, 'store'])->name('avocats.store');
        Route::post('/avocats/{avocat}/toggle-status',
            [BailleurAvocatController::class, 'toggleStatus'])
            ->name('avocats.toggle-status');
        Route::delete('/avocats/{avocat}',
            [BailleurAvocatController::class, 'destroy'])
            ->name('avocats.destroy');
});

/*
|--------------------------------------------------------------------------
| Paiements Bailleur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:bailleur'])
    ->group(function () {

        // IMPORTANT : mettre avant resource
        Route::get('/payments/pending',
            [BailleurPaymentController::class, 'pending'])
            ->name('payments.pending');

        Route::get('/payments/overdue',
            [BailleurPaymentController::class, 'overdue'])
            ->name('payments.overdue');

        Route::get('/payments/{payment}/receipt',
            [BailleurPaymentController::class, 'receipt'])
            ->name('payments.receipt');

        Route::get('/payments/{payment}/print',
            [BailleurPaymentController::class, 'printReceipt'])
            ->name('payments.print');

        Route::get('/payments-export',
            [BailleurPaymentController::class, 'export'])
            ->name('payments.export');

        Route::resource('payments', BailleurPaymentController::class);
});

/*
|--------------------------------------------------------------------------
| Avocat Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:avocat'])
    ->prefix('avocat')
    ->name('avocat.')
    ->group(function () {

        Route::get('/dashboard', [AvocatDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/bailleurs', [AvocatBailleurController::class, 'index'])
            ->name('bailleurs.index');

        Route::get('/bailleurs/{bailleur}', [AvocatBailleurController::class, 'show'])
            ->name('bailleurs.show');

        Route::get('/bailleurs/{bailleur}/properties',
            [AvocatBailleurController::class, 'properties'])
            ->name('bailleurs.properties');

        Route::get('/bailleurs/{bailleur}/rentals',
            [AvocatBailleurController::class, 'rentals'])
            ->name('bailleurs.rentals');

        Route::get('/documents/{document}/download',
            [AvocatDocumentController::class, 'download'])
            ->name('documents.download');

        Route::get('/documents/{document}/view',
            [AvocatDocumentController::class, 'view'])
            ->name('documents.view');
});

/*
|--------------------------------------------------------------------------
| Locataire Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:locataire'])
    ->prefix('locataire')
    ->name('locataire.')
    ->group(function () {

        Route::get('/dashboard',
            [LocataireDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/rentals',
            [LocataireRentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rentals/{rental}',
            [LocataireRentalController::class, 'show'])
            ->name('rentals.show');

        Route::post('/rentals/{rental}/termination',
            [LocataireRentalController::class, 'requestTermination'])
            ->name('rentals.request-termination');

        Route::delete('/termination-requests/{request}',
            [LocataireRentalController::class, 'cancelTerminationRequest'])
            ->name('termination-requests.cancel');

        Route::get('/rental-requests',
            [RentalRequestController::class, 'index'])
            ->name('rental-requests.index');

        Route::get('/available-properties',
            [RentalRequestController::class, 'availableProperties'])
            ->name('available-properties');

        Route::get('/rental-requests/create/{property}',
            [RentalRequestController::class, 'create'])
            ->name('rental-requests.create');

        Route::post('/rental-requests/{property}',
            [RentalRequestController::class, 'store'])
            ->name('rental-requests.store');

        Route::patch('/rental-requests/{rentalRequest}/cancel',
            [RentalRequestController::class, 'cancel'])
            ->name('rental-requests.cancel');

        Route::get('/payments',
            [LocatairePaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/pay/{rental}',
            [LocatairePaymentController::class, 'showPaymentForm'])
            ->name('payments.pay');

        Route::post('/payments/initiate/{rental}',
            [LocatairePaymentController::class, 'initiatePayment'])
            ->name('payments.initiate');

        Route::get('/payments/confirm/{onlinePayment}',
            [LocatairePaymentController::class, 'confirmPayment'])
            ->name('payments.confirm');

        Route::get('/payments/success/{onlinePayment}',
            [LocatairePaymentController::class, 'success'])
            ->name('payments.success');

        Route::get('/payments/failed/{onlinePayment}',
            [LocatairePaymentController::class, 'failed'])
            ->name('payments.failed');

        Route::get('/payments/history/{rental}',
            [LocatairePaymentController::class, 'history'])
            ->name('payments.history');

        Route::get('/profile',
            [ProfileController::class, 'show'])
            ->name('profile');

        Route::put('/profile',
            [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password',
            [ProfileController::class, 'updatePassword'])
            ->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Notifications & Documents (auth only)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/{id}/read',
        [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::post('/notifications/read-all',
        [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::delete('/notifications/{id}',
        [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

    Route::get('/documents/{document}/download',
        [DocumentController::class, 'download'])
        ->name('documents.download');

    Route::delete('/documents/{document}',
        [DocumentController::class, 'destroy'])
        ->name('documents.destroy');
});
