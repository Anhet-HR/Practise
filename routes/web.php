<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\cards\CardBasic;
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
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\tables\Basic as TablesBasic;
use App\Http\Controllers\Company\CompanyController;
use App\Http\Controllers\DealerLocation\DealerLocationController;
use App\Http\Controllers\FuelType\FuelTypeController;
use App\Http\Controllers\Segment\SegmentController;
use App\Http\Controllers\Transmission\TransmissionController;
use App\Http\Controllers\VehicleModel\VehicleModelController;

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
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
    Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

    // ========== DEALER LOCATION ==========
    Route::get('/dealer-locations', [DealerLocationController::class, 'index'])->name('dealer-locations.index');
    Route::get('/dealer-locations/create', [DealerLocationController::class, 'create'])->name('dealer-locations.create');
    Route::post('/dealer-locations', [DealerLocationController::class, 'store'])->name('dealer-locations.store');
    Route::get('/dealer-locations/{dealerLocation}', [DealerLocationController::class, 'show'])->name('dealer-locations.show');
    Route::get('/dealer-locations/{dealerLocation}/edit', [DealerLocationController::class, 'edit'])->name('dealer-locations.edit');
    Route::put('/dealer-locations/{dealerLocation}', [DealerLocationController::class, 'update'])->name('dealer-locations.update');
    Route::delete('/dealer-locations/{dealerLocation}', [DealerLocationController::class, 'destroy'])->name('dealer-locations.destroy');

    // ========== SEGMENTS ==========
    Route::get('/segments', [SegmentController::class, 'index'])->name('segments.index');
    Route::get('/segments/create', [SegmentController::class, 'create'])->name('segments.create');
    Route::post('/segments', [SegmentController::class, 'store'])->name('segments.store');
    Route::get('/segments/{segment}', [SegmentController::class, 'show'])->name('segments.show');
    Route::get('/segments/{segment}/edit', [SegmentController::class, 'edit'])->name('segments.edit');
    Route::put('/segments/{segment}', [SegmentController::class, 'update'])->name('segments.update');
    Route::delete('/segments/{segment}', [SegmentController::class, 'destroy'])->name('segments.destroy');
    Route::get('segments/check-code/{code}', [SegmentController::class, 'checkCode'])->name('segments.check-code');

    // ========== TRANSMISSIONS ==========
    Route::get('/transmissions', [TransmissionController::class, 'index'])->name('transmissions.index');
    Route::get('/transmissions/create', [TransmissionController::class, 'create'])->name('transmissions.create');
    Route::post('/transmissions', [TransmissionController::class, 'store'])->name('transmissions.store');
    Route::get('/transmissions/{transmission}', [TransmissionController::class, 'show'])->name('transmissions.show');
    Route::get('/transmissions/{transmission}/edit', [TransmissionController::class, 'edit'])->name('transmissions.edit');
    Route::put('/transmissions/{transmission}', [TransmissionController::class, 'update'])->name('transmissions.update');
    Route::delete('/transmissions/{transmission}', [TransmissionController::class, 'destroy'])->name('transmissions.destroy');

    // ========== FUEL TYPES ==========
    Route::get('/fuel-types', [FuelTypeController::class, 'index'])->name('fuel-types.index');
    Route::get('/fuel-types/create', [FuelTypeController::class, 'create'])->name('fuel-types.create');
    Route::post('/fuel-types', [FuelTypeController::class, 'store'])->name('fuel-types.store');
    Route::get('/fuel-types/{fuelType}', [FuelTypeController::class, 'show'])->name('fuel-types.show');
    Route::get('/fuel-types/{fuelType}/edit', [FuelTypeController::class, 'edit'])->name('fuel-types.edit');
    Route::put('/fuel-types/{fuelType}', [FuelTypeController::class, 'update'])->name('fuel-types.update');
    Route::delete('/fuel-types/{fuelType}', [FuelTypeController::class, 'destroy'])->name('fuel-types.destroy');

    // ========== VEHICLE MODELS ==========
    Route::get('/vehicle-models', [VehicleModelController::class, 'index'])->name('vehicle-models.index');
    Route::get('/vehicle-models/create', [VehicleModelController::class, 'create'])->name('vehicle-models.create');
    Route::post('/vehicle-models', [VehicleModelController::class, 'store'])->name('vehicle-models.store');
    Route::get('/vehicle-models/{vehicleModel}', [VehicleModelController::class, 'show'])->name('vehicle-models.show');
    Route::get('/vehicle-models/{vehicleModel}/edit', [VehicleModelController::class, 'edit'])->name('vehicle-models.edit');
    Route::put('/vehicle-models/{vehicleModel}', [VehicleModelController::class, 'update'])->name('vehicle-models.update');
    Route::delete('/vehicle-models/{vehicleModel}', [VehicleModelController::class, 'destroy'])->name('vehicle-models.destroy');

    // ========== LEAD TYPES (STATIC VIEWS) ==========
    Route::get('/lead-types', function () {
        return view('lead-types.index');
    })->name('lead-types.index');
    
    Route::get('/lead-types/create', function () {
        return view('lead-types.create');
    })->name('lead-types.create');
    
    Route::get('/lead-types/{id}', function ($id) {
        return view('lead-types.show');
    })->name('lead-types.show');
    
    Route::get('/lead-types/{id}/edit', function ($id) {
        return view('lead-types.edit');
    })->name('lead-types.edit');

    // ========== LEAD SOURCES (STATIC VIEWS) ==========
    Route::get('/lead-sources', function () {
        return view('lead-sources.index');
    })->name('lead-sources.index');
    
    Route::get('/lead-sources/create', function () {
        return view('lead-sources.create');
    })->name('lead-sources.create');
    
    Route::get('/lead-sources/{id}', function ($id) {
        return view('lead-sources.show');
    })->name('lead-sources.show');
    
    Route::get('/lead-sources/{id}/edit', function ($id) {
        return view('lead-sources.edit');
    })->name('lead-sources.edit');

    // ========== LEAD TYPE SIMPLE (STATIC VIEWS) ==========
    Route::get('/lead-type-simple', function () {
        return view('lead-type-simple.index');
    })->name('lead-type-simple.index');
    
    Route::get('/lead-type-simple/create', function () {
        return view('lead-type-simple.create');
    })->name('lead-type-simple.create');
    
    Route::get('/lead-type-simple/{id}', function ($id) {
        return view('lead-type-simple.show');
    })->name('lead-type-simple.show');
    
    Route::get('/lead-type-simple/{id}/edit', function ($id) {
        return view('lead-type-simple.edit');
    })->name('lead-type-simple.edit');

    // ========== LEAD STATUS (STATIC VIEWS) ==========
    Route::get('/lead-status', function () {
        return view('lead-status.index');
    })->name('lead-status.index');
    
    Route::get('/lead-status/create', function () {
        return view('lead-status.create');
    })->name('lead-status.create');
    
    Route::get('/lead-status/{id}', function ($id) {
        return view('lead-status.show');
    })->name('lead-status.show');
    
    Route::get('/lead-status/{id}/edit', function ($id) {
        return view('lead-status.edit');
    })->name('lead-status.edit');

    // ========== STATUS SOURCE (STATIC VIEWS) ==========
    Route::get('/status-source', function () {
        return view('status-source.index');
    })->name('status-source.index');
    
    Route::get('/status-source/create', function () {
        return view('status-source.create');
    })->name('status-source.create');
    
    Route::get('/status-source/{id}', function ($id) {
        return view('status-source.show');
    })->name('status-source.show');
    
    Route::get('/status-source/{id}/edit', function ($id) {
        return view('status-source.edit');
    })->name('status-source.edit');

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
