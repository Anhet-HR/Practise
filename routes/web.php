<?php

use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\Company\CompanyController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\DealerLocation\DealerLocationController;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\FuelType\FuelTypeController;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\Lead\EnquiryTypeController;
use App\Http\Controllers\Lead\LeadSourceController;
use App\Http\Controllers\Lead\LeadStatusController;
use App\Http\Controllers\Lead\LeadTypeController;
use App\Http\Controllers\Lead\StatusSourceController;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Segment\SegmentController;
use App\Http\Controllers\tables\Basic as TablesBasic;
use App\Http\Controllers\Transmission\TransmissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\VehicleModel\VehicleModelController;
use Illuminate\Support\Facades\Route;

// Main Page Route
// Route::get('/', [Analytics::class, 'index'])->name('dashboard-analytics');

// layout
Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

// pages
Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

// authentication
Route::get('/login', [LoginBasic::class, 'index'])->name('login');
Route::post('/login', [LoginBasic::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [Analytics::class, 'index'])->name('dashboard');

    // ========== COMPANY MASTER ==========

    Route::prefix('companies')->name('companies.')->group(function () {

        Route::get('/', [CompanyController::class, 'index'])->name('index')->middleware('permission:companies:view');
        Route::get('/create', [CompanyController::class, 'create'])->name('create')->middleware('permission:companies:create');
        Route::post('/', [CompanyController::class, 'store'])->name('store')->middleware('permission:companies:create');
        Route::get('/{company}', [CompanyController::class, 'show'])->name('show')->middleware('permission:companies:view');
        Route::get('/{company}/edit', [CompanyController::class, 'edit'])->name('edit')->middleware('permission:companies:edit');
        Route::put('/{company}', [CompanyController::class, 'update'])->name('update')->middleware('permission:companies:edit');
        Route::delete('/{company}', [CompanyController::class, 'destroy'])->name('destroy')->middleware('permission:companies:delete');

    });

    // =============== Roles And Permisson Routes ================
    Route::prefix('roles')->name('roles.')->group(function () {

        Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('permission:roles:view');
        Route::get('create', [RoleController::class, 'create'])->name('create')->middleware('permission:roles:create');
        Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('permission:roles:create');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('permission:roles:edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('permission:roles:edit');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('permission:roles:delete');

    });

    Route::prefix('permissions')->name('permissions.')->group(function () {

        Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('permission:permissions:view');

        Route::middleware(['permission:permissions:create'])->group(function () {
            Route::get('create', [PermissionController::class, 'create'])->name('create');
            Route::post('/', [PermissionController::class, 'store'])->name('store');
        });

        Route::middleware(['permission:permissions:edit'])->group(function () {
            Route::get('/{permission}/edit', [PermissionController::class, 'edit'])->name('edit');
            Route::put('/{permission}', [PermissionController::class, 'update'])->name('update');
        });

        Route::middleware(['permission:permissions:delete'])->group(function () {
            Route::delete('/{permission}', [PermissionController::class, 'destroy'])->name('destroy');
        });

    });

    Route::prefix('users')->name('users.')->group(function () {

        Route::get('/', [UserController::class, 'index'])->name('index')->middleware('permission:users:view');
        Route::get('create', [UserController::class, 'create'])->name('create')->middleware('permission:users:create');
        Route::get('{user}', [UserController::class, 'show'])->name('show')->middleware('permission:users:view');
        Route::post('', [UserController::class, 'store'])->name('store')->middleware('permission:users:create');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit')->middleware('permission:users:edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update')->middleware('permission:users:edit');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy')->middleware('permission:users:delete');

    });

    Route::get('users/{user}/roles', [UserRoleController::class, 'edit'])->name('users.roles.edit')->middleware('permission:users:edit');
    Route::post('users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update')->middleware('permission:users:edit');

    // ========== DEALER LOCATION ==========
    Route::prefix('dealer-locations')->name('dealer-locations.')->group(function () {

        Route::get('/', [DealerLocationController::class, 'index'])->name('index')->middleware('permission:dealer-locations:view');
        Route::get('create', [DealerLocationController::class, 'create'])->name('create')->middleware('permission:dealer-locations:create');
        Route::post('/', [DealerLocationController::class, 'store'])->name('store')->middleware('permission:dealer-locations:create');
        Route::get('/{dealerLocation}', [DealerLocationController::class, 'show'])->name('show')->middleware('permission:dealer-locations:view');
        Route::get('/{dealerLocation}/edit', [DealerLocationController::class, 'edit'])->name('edit')->middleware('permission:dealer-locations:edit');
        Route::put('/{dealerLocation}', [DealerLocationController::class, 'update'])->name('update')->middleware('permission:dealer-locations:edit');
        Route::delete('/{dealerLocation}', [DealerLocationController::class, 'destroy'])->name('destroy')->middleware('permission:dealer-locations:delete');

    });

    // ========== SEGMENTS ==========

    Route::prefix('segments')->name('segments.')->group(function () {

        Route::get('/', [SegmentController::class, 'index'])->name('index')->middleware('permission:segments:view');
        Route::get('/create', [SegmentController::class, 'create'])->name('create')->middleware('permission:segments:create');
        Route::post('/', [SegmentController::class, 'store'])->name('store')->middleware('permission:segments:create');
        Route::get('/{segment}', [SegmentController::class, 'show'])->name('show')->middleware('permission:segments:view');
        Route::get('/{segment}/edit', [SegmentController::class, 'edit'])->name('edit')->middleware('permission:segments:edit');
        Route::put('/{segment}', [SegmentController::class, 'update'])->name('update')->middleware('permission:segments:edit');
        Route::delete('/{segment}', [SegmentController::class, 'destroy'])->name('destroy')->middleware('permission:segments:delete');
        Route::get('/check-code/{code}', [SegmentController::class, 'checkCode'])->name('check-code')->middleware('permission:segments:checkcode');

    });

    // ========== TRANSMISSIONS ==========
    Route::prefix('transmissions')->name('transmissions.')->group(function () {

        Route::get('/', [TransmissionController::class, 'index'])
            ->name('index')
            ->middleware('permission:transmissions:view');

        Route::get('/create', [TransmissionController::class, 'create'])
            ->name('create')
            ->middleware('permission:transmissions:create');

        Route::post('/', [TransmissionController::class, 'store'])
            ->name('store')
            ->middleware('permission:transmissions:create');

        Route::get('/{transmission}', [TransmissionController::class, 'show'])
            ->name('show')
            ->middleware('permission:transmissions:view');

        Route::get('/{transmission}/edit', [TransmissionController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:transmissions:edit');

        Route::put('/{transmission}', [TransmissionController::class, 'update'])
            ->name('update')
            ->middleware('permission:transmissions:edit');

        Route::delete('/{transmission}', [TransmissionController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:transmissions:delete');

    });

    // ========== FUEL TYPES ==========
    Route::prefix('fuel-types')->name('fuel-types.')->group(function () {

        Route::get('/', [FuelTypeController::class, 'index'])
            ->name('index')
            ->middleware('permission:fuel-types:view');

        Route::get('/create', [FuelTypeController::class, 'create'])
            ->name('create')
            ->middleware('permission:fuel-types:create');

        Route::post('/', [FuelTypeController::class, 'store'])
            ->name('store')
            ->middleware('permission:fuel-types:create');

        Route::get('/{fuelType}', [FuelTypeController::class, 'show'])
            ->name('show')
            ->middleware('permission:fuel-types:view');

        Route::get('/{fuelType}/edit', [FuelTypeController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:fuel-types:edit');

        Route::put('/{fuelType}', [FuelTypeController::class, 'update'])
            ->name('update')
            ->middleware('permission:fuel-types:edit');

        Route::delete('/{fuelType}', [FuelTypeController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:fuel-types:delete');

    });

    // ========== VEHICLE MODELS ==========
    Route::prefix('vehicle-models')->name('vehicle-models.')->group(function () {

        Route::get('/', [VehicleModelController::class, 'index'])
            ->name('index')
            ->middleware('permission:vehicle-models:view');

        Route::get('/create', [VehicleModelController::class, 'create'])
            ->name('create')
            ->middleware('permission:vehicle-models:create');

        Route::post('/', [VehicleModelController::class, 'store'])
            ->name('store')
            ->middleware('permission:vehicle-models:create');

        Route::get('/{vehicleModel}', [VehicleModelController::class, 'show'])
            ->name('show')
            ->middleware('permission:vehicle-models:view');

        Route::get('/{vehicleModel}/edit', [VehicleModelController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:vehicle-models:edit');

        Route::put('/{vehicleModel}', [VehicleModelController::class, 'update'])
            ->name('update')
            ->middleware('permission:vehicle-models:edit');

        Route::delete('/{vehicleModel}', [VehicleModelController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:vehicle-models:delete');

    });

    // ========== ENQUIRY TYPES ==========
    Route::prefix('enquiry-types')->name('enquiry-types.')->group(function () {

        Route::get('/', [EnquiryTypeController::class, 'index'])
            ->name('index')
            ->middleware('permission:enquiry-types:view');

        Route::get('/create', [EnquiryTypeController::class, 'create'])
            ->name('create')
            ->middleware('permission:enquiry-types:create');

        Route::post('/', [EnquiryTypeController::class, 'store'])
            ->name('store')
            ->middleware('permission:enquiry-types:create');

        Route::get('/{enquiryType}/edit', [EnquiryTypeController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:enquiry-types:edit');

        Route::put('/{enquiryType}', [EnquiryTypeController::class, 'update'])
            ->name('update')
            ->middleware('permission:enquiry-types:edit');

        Route::delete('/{enquiryType}', [EnquiryTypeController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:enquiry-types:delete');
    });

    // ========== LEAD TYPES ==========
    Route::prefix('lead-types')->name('lead-types.')->group(function () {

        Route::get('/', [LeadTypeController::class, 'index'])
            ->name('index')
            ->middleware('permission:lead-types:view');

        Route::get('/create', [LeadTypeController::class, 'create'])
            ->name('create')
            ->middleware('permission:lead-types:create');

        Route::post('/', [LeadTypeController::class, 'store'])
            ->name('store')
            ->middleware('permission:lead-types:create');

        Route::get('/{leadType}/edit', [LeadTypeController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:lead-types:edit');

        Route::put('/{leadType}', [LeadTypeController::class, 'update'])
            ->name('update')
            ->middleware('permission:lead-types:edit');

        Route::delete('/{leadType}', [LeadTypeController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:lead-types:delete');
    });

    // ========== LEAD STATUSES ==========
    Route::prefix('lead-statuses')->name('lead-statuses.')->group(function () {

        Route::get('/', [LeadStatusController::class, 'index'])
            ->name('index')
            ->middleware('permission:lead-statuses:view');

        Route::get('/create', [LeadStatusController::class, 'create'])
            ->name('create')
            ->middleware('permission:lead-statuses:create');

        Route::post('/', [LeadStatusController::class, 'store'])
            ->name('store')
            ->middleware('permission:lead-statuses:create');

        Route::get('/{leadStatus}/edit', [LeadStatusController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:lead-statuses:edit');

        Route::put('/{leadStatus}', [LeadStatusController::class, 'update'])
            ->name('update')
            ->middleware('permission:lead-statuses:edit');

        Route::delete('/{leadStatus}', [LeadStatusController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:lead-statuses:delete');
    });

    // ========== LEAD SOURCES ==========
    Route::prefix('lead-sources')->name('lead-sources.')->group(function () {

        Route::get('/', [LeadSourceController::class, 'index'])
            ->name('index')
            ->middleware('permission:lead-sources:view');

        Route::get('/create', [LeadSourceController::class, 'create'])
            ->name('create')
            ->middleware('permission:lead-sources:create');

        Route::post('/', [LeadSourceController::class, 'store'])
            ->name('store')
            ->middleware('permission:lead-sources:create');

        Route::get('/{leadSource}/edit', [LeadSourceController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:lead-sources:edit');

        Route::put('/{leadSource}', [LeadSourceController::class, 'update'])
            ->name('update')
            ->middleware('permission:lead-sources:edit');

        Route::delete('/{leadSource}', [LeadSourceController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:lead-sources:delete');
    });

    // ========== STATUS SOURCES ==========
    Route::prefix('status-sources')->name('status-sources.')->group(function () {

        Route::get('/', [StatusSourceController::class, 'index'])
            ->name('index')
            ->middleware('permission:status-sources:view');

        Route::get('/create', [StatusSourceController::class, 'create'])
            ->name('create')
            ->middleware('permission:status-sources:create');

        Route::post('/', [StatusSourceController::class, 'store'])
            ->name('store')
            ->middleware('permission:status-sources:create');

        Route::get('/{statusSource}/edit', [StatusSourceController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:status-sources:edit');

        Route::put('/{statusSource}', [StatusSourceController::class, 'update'])
            ->name('update')
            ->middleware('permission:status-sources:edit');

        Route::delete('/{statusSource}', [StatusSourceController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:status-sources:delete');
    });
});

// cards
Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

// User Interface
Route::get('/ui/accordion', [Accordion::class, 'index'])->name('ui-accordion');
Route::get('/ui/alerts', [Alerts::class, 'index'])->name('ui-alerts');
Route::get('/ui/badges', [Badges::class, 'index'])->name('ui-badges');
Route::get('/ui/buttons', [Buttons::class, 'index'])->name('ui-buttons');
Route::get('/ui/carousel', [Carousel::class, 'index'])->name('ui-carousel');
Route::get('/ui/collapse', [Collapse::class, 'index'])->name('ui-collapse');
Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])->name('ui-dropdowns');
Route::get('/ui/footer', [Footer::class, 'index'])->name('ui-footer');
Route::get('/ui/list-groups', [ListGroups::class, 'index'])->name('ui-list-groups');
Route::get('/ui/modals', [Modals::class, 'index'])->name('ui-modals');
Route::get('/ui/navbar', [Navbar::class, 'index'])->name('ui-navbar');
Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])->name('ui-offcanvas');
Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])->name('ui-pagination-breadcrumbs');
Route::get('/ui/progress', [Progress::class, 'index'])->name('ui-progress');
Route::get('/ui/spinners', [Spinners::class, 'index'])->name('ui-spinners');
Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])->name('ui-tabs-pills');
Route::get('/ui/toasts', [Toasts::class, 'index'])->name('ui-toasts');
Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])->name('ui-tooltips-popovers');
Route::get('/ui/typography', [Typography::class, 'index'])->name('ui-typography');

// extended ui
Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

// icons
Route::get('/icons/boxicons', [Boxicons::class, 'index'])->name('icons-boxicons');

// form elements
Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

// form layouts
Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

// tables
Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');
