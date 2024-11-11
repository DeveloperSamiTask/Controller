<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CountController;
use App\Http\Controllers\distributionController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductGroupController;
use App\Http\Controllers\RecipesController;
use App\Http\Controllers\UnitMeasurementController;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Constraint\Count;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('admin.dashboard');
});

Route::controller(CountController::class)->group(function () {
    Route::get('Conteo', 'index')->name('count.index');
    Route::get('listProducts', 'listProducts');
    Route::post('updateCount', 'update');
});

Route::controller(OrderController::class)->group(function () {
    Route::get('Pedido', 'index')->name('order.index');
    Route::get('showOrders', 'show');
    Route::post('insertOrder', 'store')->name('order.store');
    Route::post('updateOrder', 'update');
    Route::post('selectOrder', 'select');
    // Route::post('deleteOrder/{order}', 'destroy');
});

Route::controller(OrderDetailsController::class)->group(function () {
    Route::get('PedidoDetalle/{order?}', 'index')->name('orderDetails.index');
    Route::get('showOrderDetails', 'show')->name('orderDetails.show');
    Route::post('insertOrderDetails', 'store')->name('orderDetails.store');
    Route::post('updateOrderDetails', 'update')->name('orderDetails.update');
    Route::post('deleteOrderDetails/{orderDetails}', 'destroy')->name('orderDetails.destroy');
});

Route::controller(KioskController::class)->group(function () {
    Route::get('Kioskos', 'index')->name('kiosks.index');
    Route::get('showKiosks', 'show');
    Route::post('insertKiosk', 'store');
    Route::post('updateKiosk', 'update');
    Route::post('selectKiosk', 'select');
    Route::post('deleteKiosk/{kiosk}', 'destroy');
});

Route::controller(ModuleController::class)->group(function () {
    Route::get('Modulos', 'index')->name('modules.index');
    Route::get('showModules', 'show');
    Route::post('insertModule', 'store');
    Route::post('updateModule', 'update');
    Route::post('selectModule', 'select');
    Route::post('deleteModule/{module}', 'destroy');
});

Route::controller(CategoryController::class)->group(function () {
    Route::get('Categorias', 'index')->name('categories.index');
    Route::get('showCategories', 'show');
    Route::post('insertCategory', 'store');
    Route::post('updateCategory', 'update');
});

Route::controller(FamilyController::class)->group(function () {
    Route::get('Familias', 'index')->name('families.index');
    Route::get('showFamilies', 'show');
    Route::post('insertFamily', 'store');
    Route::post('updateFamily', 'update');
    Route::post('selectFamily', 'selectFamily');
});

Route::controller(LineController::class)->group(function () {
    Route::get('Medidas', 'index')->name('lines.index');
    Route::get('showLines', 'show');
    Route::post('insertLine', 'store');
    Route::post('updateLine', 'update');
    Route::post('selectLine', 'selectLine');
});


Route::controller(GroupController::class)->group(function () {
    Route::get('Grupos', 'index')->name('groups.index');
    Route::get('showGroups', 'show');
    Route::post('insertGroup', 'store');
    Route::post('updateGroup', 'update');
});


Route::controller(UnitMeasurementController::class)->group(function () {
    Route::get('Unidades', 'index')->name('measures.index');
    Route::get('showUnitMeasurements', 'show');
    Route::post('insertMeasure', 'store');
    Route::post('updateMeasure', 'update');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('Productos', 'index')->name('products.index');
    Route::get('showProducts', 'show');
    Route::post('insertProduct', 'store');
    Route::post('updateProduct', 'update');
    Route::post('updatePosition', 'updatePosition');
    Route::post('updateStatus', 'updateStatus');
    Route::delete('deleteProduct/{product}', 'destroy');
});

Route::controller(ProductGroupController::class)->group(function () {
    Route::get('GrupoProductos', 'index')->name('productGroups.index');
    Route::get('showProductGroups', 'show');
    Route::post('insertProductGroups', 'store');
    Route::post('updateProductGroups', 'update');
});

Route::controller(distributionController::class)->group(function () {
    Route::get('Distribucion', 'index')->name('distribution.index');
    Route::post('insertKioskProduct', 'store');
});

Route::controller(RecipesController::class)->group(function () {
    Route::get('Recetas', 'index')->name('recipes.index');
    Route::get('Formula', 'formula')->name('recipes.formula');
    Route::get('showRecipes', 'show');
    Route::post('insertRecipe', 'store');
    Route::post('updateRecipe', 'update');
    Route::post('deleteRecipe/{recipeId}', 'delete');
    Route::post('KioskFormula', 'searchByKiosk');
    Route::post('formulaProducts', 'formulaProducts');
    Route::post('insertFormulaProduct', 'insertFormula');
    Route::post('updateQuantity', 'updateQuantity');
});

Route::controller(KardexController::class)->group(function () {
    Route::get('Reporte', 'index')->name('kardexes.index');
    Route::get('showKardexes', 'show');
});
