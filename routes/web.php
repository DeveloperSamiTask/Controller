<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CountController;
use App\Http\Controllers\distributionController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductGroupController;
use App\Http\Controllers\RecipesController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\TransferDetailsController;
use App\Http\Controllers\UnitMeasurementController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::redirect('/', 'admin.dashboard');


Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('admin.dashboard');
    });

    Route::controller(CountController::class)->group(function () {
        Route::get('Conteo', 'index')->name('count.index');
        Route::get('Conteo_Controller', 'indexController')->name('count.indexController');
        Route::get('listProducts', 'listProducts');
        Route::post('updateCount', 'update');
        Route::get('Reporte/Conteo', 'report')->name('reports.count');
        Route::get('Reporte/getCountByDateRange', 'dailyCount');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('Pedido', 'index')->name('order.index');
        Route::get('showOrders', 'show')->name('order.show');
        Route::post('insertOrder', 'store')->name('order.store');
        Route::post('updateOrder', 'update')->name('order.update');
        Route::post('selectOrder', 'select')->name('order.select');
        Route::get('historyOrder', 'timeLineOrder')->name('order.history');
        Route::post('upload-signature', 'signature');
    });

    Route::controller(OrderDetailsController::class)->group(function () {
        Route::get('PedidoDetalle/{order?}', 'index')->name('details.index');
        Route::get('showDetalle', 'show')->name('details.show');
        Route::post('insertDetalle', 'store')->name('details.store');
        Route::post('updateDetalle', 'update')->name('details.update');
        Route::post('deleteDetalle/{orderDetails}', 'destroy')->name('details.destroy');
        Route::post('quantityOrder', 'quantity')->name('details.quantity');
        Route::post('statusOrder', 'status')->name('details.status');
    });

    Route::controller(KioskController::class)->group(function () {
        Route::get('Kioskos', 'index')->name('kiosks.index');
        Route::get('showKiosks', 'show');

        Route::post('insertKiosk', 'store');
        Route::post('updateKiosk', 'update');
        Route::post('selectKiosk', 'select');
        Route::post('selectKiosk', 'select');
        Route::post('deleteKiosk/{kiosk}', 'destroy');
        Route::post('getKioskProducts', 'getKioskProducts');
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
        Route::post('importProducts', 'import')->name('products.import');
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

    Route::controller(TransferController::class)->group(function () {
        Route::get('Traslado', 'index')->name('transfer.index');
        Route::get('showTransfer', 'show');
        Route::post('insertTransfer', 'store');
    });

    Route::controller(TransferDetailsController::class)->group(function () {
        Route::get('TrasladoDetalle/{transfer}', 'index')->name('transferDetails.index');
        Route::get('showTransferDetails', 'show')->name('transferDetails.show');
        Route::get('TrasladoNuevo', 'create');
        Route::get('FormularioTraslado', 'formTransfer')->name('transferDetails.create');
        // Route::post('insertTransferDetails', 'store');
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


        Route::get('Ventas', 'sales')->name('recipes.sales');
        Route::get('getFormulas', 'getFormulas');
        Route::post('insertSales', 'insertSales');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('Usuarios', 'index')->name('users.index');
        Route::get('showUsers', 'show');
        Route::post('insertUser', 'store');
        Route::post('updateUser', 'update');
    });

    Route::group(['prefix' => 'Reportes', 'as' => 'reports.'], function () {
        Route::get('Kardex', [ReportController::class, 'kardex'])->name('kardex');
        Route::get('showKardex', [ReportController::class, 'showKardex'])->name('kardex.show');
        Route::get('Kioskos', [ReportController::class, 'kiosks'])->name('kiosks');
        Route::get('showKioskos', [ReportController::class, 'showKiosks'])->name('kiosks.show');
        Route::post('downloadKiosks', [ReportController::class, 'downloadKiosks'])->name('kiosks.download');
        Route::get('Comercial', [ReportController::class, 'comercial'])->name('comercial');
        Route::get('showComercial', [ReportController::class, 'showComercial'])->name('comercial.show');
        Route::post('downloadComercial', [ReportController::class, 'downloadComercial'])->name('comercial.download');
        Route::get('Palapa-Cetico', [ReportController::class, 'palapaCetico'])->name('palapa-cetico');
        Route::get('showPalapaCetico', [ReportController::class, 'showPalapaCetico'])->name('palapa-cetico.show');
        Route::post('downloadPalapaCetico', [ReportController::class, 'downloadPalapaCetico'])->name('palapa-cetico.download');
        Route::get('Translados', [ReportController::class, 'transfers'])->name('transfers');
        Route::get('showTransfers', [ReportController::class, 'showTransfers'])->name('transfers.show');

    });

    Route::controller(MovementController::class)->group(function () {
        Route::get('Movimientos', 'index')->name('movements.index');
        Route::get('table_movements', 'show');
        Route::get('Nuevo_Movimiento', 'new');
        Route::post('updateMovement', 'update');
        Route::post('deleteMovement/{movement}', 'destroy');
    });
});

require __DIR__ . '/auth.php';

Route::get('/sesiones', function () {
    return response()->json([
        'session' => auth()->user(),
        'session_data' => session()->all(),
        'session_id'   => session()->getId(),
        'cookie'       => request()->cookie('laravel_session'), // Nombre de la cookie de sesión
    ]);
});
