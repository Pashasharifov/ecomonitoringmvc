    <?php

    use App\Http\Controllers\ActionController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\CompanyController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\NotificationController;
    use App\Http\Controllers\WasteTypeController;
    use App\Http\Controllers\CarController;
    use App\Http\Controllers\OrganizationController;
    use App\Http\Controllers\UtilizerController;
    use App\Http\Controllers\SosController;
    use App\Http\Controllers\OrderController;
    use App\Http\Controllers\DeliveryController;
    use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        // users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'info'])->name('users.info');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // companies
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{company}', [CompanyController::class, 'info'])->name('companies.info');
        Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

        //notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        //waste_types
        Route::get('/waste-types', [WasteTypeController::class, 'index'])->name('waste-types.index');
        Route::get('/waste-type/create', [WasteTypeController::class, 'create'])->name('waste-types.create');
        Route::post('/waste-types', [WasteTypeController::class, 'store'])->name('waste-types.store');
        Route::get('/waste-types/{wasteType}', [WasteTypeController::class, 'info'])->name('waste-types.info');
        Route::get('/waste-types/{wasteType}/edit', [WasteTypeController::class, 'edit'])->name('waste-types.edit');
        Route::put('/waste-types/{wasteType}', [WasteTypeController::class, 'update'])->name('waste-types.update');
        Route::delete('/waste-types/{wasteType}', [WasteTypeController::class, 'destroy'])->name('waste-types.destroy');
        Route::post('waste-types/{wasteType}/toggle-status', [WasteTypeController::class, 'toggleStatus'])->name("waste-types.toggle-status");

        //cars
        Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
        Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
        Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
        Route::get('/cars/{car}', [CarController::class, 'info'])->name('cars.info');
        Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
        Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
        Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');

        //organizations
        Route::resource('organizations', OrganizationController::class);
        //utilizers
        Route::resource('utilizers', UtilizerController::class);
        Route::post('utilizers/{utilizer}/toggle-status', [UtilizerController::class, 'toggleStatus'])
            ->name('utilizers.toggle-status');
        //orders
        Route::resource('orders', OrderController::class);
        //deliveries
        Route::resource('deliveries', DeliveryController::class);
        Route::post('deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.updateStatus');
        //actions
        Route::resource('actions', ActionController::class);
        Route::post('actions/{action}/update-location', [ActionController::class, 'updateLocation'])
            ->name('actions.update-location');
        Route::post('actions/{action}/end', [ActionController::class, 'endAction'])
            ->name('actions.end');
        Route::get('/sos', [SosController::class, 'index'])->name('sos.index');
    });
