<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\University\DepartmentController;
use App\Http\Controllers\Api\University\CourseController;
use App\Http\Controllers\Api\University\StudentController;
use App\Http\Controllers\Api\University\ProfessorController;
use App\Http\Controllers\Api\University\EnrollmentController;
use App\Http\Controllers\Api\University\SemesterController;
use App\Http\Controllers\Api\University\ScheduleController;
use App\Http\Controllers\Api\Restaurant\MenuCategoryController;
use App\Http\Controllers\Api\Restaurant\MenuItemController;
use App\Http\Controllers\Api\Restaurant\TableController;
use App\Http\Controllers\Api\Restaurant\OrderController;
use App\Http\Controllers\Api\Restaurant\ReservationController;
use App\Http\Controllers\Api\Delivery\DriverController;
use App\Http\Controllers\Api\Delivery\ShipmentController;
use App\Http\Controllers\Api\Delivery\DeliveryZoneController;
use App\Http\Controllers\Api\Sales\CustomerController;
use App\Http\Controllers\Api\Sales\SupplierController;
use App\Http\Controllers\Api\Sales\ProductController;
use App\Http\Controllers\Api\Sales\SaleController;
use App\Http\Controllers\Api\Sales\PurchaseController;
use App\Http\Controllers\Api\Inventory\WarehouseController;
use App\Http\Controllers\Api\Inventory\InventoryController;
use App\Http\Controllers\Api\Accounting\AccountController;
use App\Http\Controllers\Api\HR\EmployeeController;
use App\Http\Controllers\Api\HR\AttendanceController;
use App\Http\Controllers\Api\HR\LeaveController;
use App\Http\Controllers\Api\HR\PayrollController;
use App\Http\Controllers\Api\CRM\ContactController;
use App\Http\Controllers\Api\CRM\DealController;
use App\Http\Controllers\Api\CRM\ActivityController;
use App\Http\Controllers\Api\POS\PosController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/shipments/track/{trackingNumber}', [ShipmentController::class, 'track']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Business
    Route::apiResource('businesses', BusinessController::class);
    Route::get('/businesses/{business}/dashboard', [BusinessController::class, 'dashboard']);

    // Users & Roles
    Route::apiResource('users', UserController::class);
    Route::put('/users/{user}/toggle-active', [UserController::class, 'toggleActive']);
    Route::get('/roles', [UserController::class, 'roles']);
    Route::post('/roles', [UserController::class, 'createRole']);
    Route::put('/roles/{role}', [UserController::class, 'updateRole']);
    Route::delete('/roles/{role}', [UserController::class, 'deleteRole']);
    Route::get('/permissions', [UserController::class, 'permissions']);
    Route::post('/permissions', [UserController::class, 'createPermission']);

    // === UNIVERSITY MODULE ===
    Route::apiResource('departments', DepartmentController::class);
    Route::apiResource('semesters', SemesterController::class);
    Route::apiResource('courses', CourseController::class);
    Route::apiResource('professors', ProfessorController::class);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('enrollments', EnrollmentController::class);
    Route::apiResource('schedules', ScheduleController::class);

    // === RESTAURANT MODULE ===
    Route::apiResource('menu-categories', MenuCategoryController::class);
    Route::apiResource('menu-items', MenuItemController::class);
    Route::put('/menu-items/{menu_item}/toggle-availability', [MenuItemController::class, 'toggleAvailability']);
    Route::apiResource('tables', TableController::class);
    Route::apiResource('restaurant-orders', OrderController::class);
    Route::put('/restaurant-orders/{restaurant_order}/status', [OrderController::class, 'updateStatus']);
    Route::apiResource('reservations', ReservationController::class);

    // === DELIVERY MODULE ===
    Route::apiResource('drivers', DriverController::class);
    Route::put('/drivers/{driver}/toggle-availability', [DriverController::class, 'toggleAvailability']);
    Route::put('/drivers/{driver}/location', [DriverController::class, 'updateLocation']);
    Route::apiResource('shipments', ShipmentController::class);
    Route::put('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus']);
    Route::put('/shipments/{shipment}/assign-driver', [ShipmentController::class, 'assignDriver']);
    Route::apiResource('delivery-zones', DeliveryZoneController::class);

    // === SALES MODULE ===
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('products', ProductController::class);
    Route::get('/product-categories', [ProductController::class, 'categories']);
    Route::post('/product-categories', [ProductController::class, 'storeCategory']);
    Route::put('/product-categories/{product_category}', [ProductController::class, 'updateCategory']);
    Route::delete('/product-categories/{product_category}', [ProductController::class, 'destroyCategory']);
    Route::apiResource('sales', SaleController::class);
    Route::apiResource('purchases', PurchaseController::class);

    // === INVENTORY MODULE ===
    Route::apiResource('warehouses', WarehouseController::class);
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::post('/inventory', [InventoryController::class, 'store']);
    Route::put('/inventory/{inventory}', [InventoryController::class, 'update']);
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust']);
    Route::get('/inventory/movements', [InventoryController::class, 'movements']);

    // === ACCOUNTING MODULE ===
    Route::apiResource('accounts', AccountController::class);
    Route::get('/transactions', [AccountController::class, 'transactions']);
    Route::post('/transactions', [AccountController::class, 'storeTransaction']);
    Route::get('/invoices', [AccountController::class, 'invoices']);
    Route::post('/invoices', [AccountController::class, 'storeInvoice']);
    Route::put('/invoices/{invoice}', [AccountController::class, 'updateInvoice']);

    // === HR MODULE ===
    Route::apiResource('employees', EmployeeController::class);
    Route::get('/attendance', [AttendanceController::class, 'index']);
    Route::post('/attendance', [AttendanceController::class, 'store']);
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut']);
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update']);
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy']);
    Route::apiResource('leaves', LeaveController::class)->except(['update']);
    Route::put('/leaves/{leave}/approve', [LeaveController::class, 'approve']);
    Route::put('/leaves/{leave}/reject', [LeaveController::class, 'reject']);
    Route::apiResource('payrolls', PayrollController::class);
    Route::put('/payrolls/{payroll}/approve', [PayrollController::class, 'approve']);
    Route::put('/payrolls/{payroll}/mark-paid', [PayrollController::class, 'markPaid']);

    // === CRM MODULE ===
    Route::apiResource('contacts', ContactController::class);
    Route::apiResource('deals', DealController::class);
    Route::apiResource('crm-activities', ActivityController::class);

    // === POS MODULE ===
    Route::get('/pos/sessions', [PosController::class, 'sessions']);
    Route::post('/pos/sessions', [PosController::class, 'openSession']);
    Route::get('/pos/sessions/{pos_session}', [PosController::class, 'showSession']);
    Route::put('/pos/sessions/{pos_session}/close', [PosController::class, 'closeSession']);
    Route::get('/pos/transactions', [PosController::class, 'transactions']);
    Route::post('/pos/transactions', [PosController::class, 'createTransaction']);
    Route::get('/pos/transactions/{pos_transaction}', [PosController::class, 'showTransaction']);
});
