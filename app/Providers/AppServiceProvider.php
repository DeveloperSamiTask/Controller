<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $menus = [
            [
                'roles' => ['Administrador', 'Supervisor', 'Cajero'],
                'route' => 'count.index',
                'icon' => 'mdi mdi-cash-sync',
                'text' => 'Registrar conteo',
                'dataI18n' => 'Register count',
            ],
            [
                'roles' => ['Administrador', 'Controller'],
                'route' => 'count.indexController',
                'icon' => 'mdi mdi-counter',
                'text' => 'Controller conteo',
                'dataI18n' => 'Count controller',
            ],
            [
                'roles' => ['Administrador', 'Controller', 'Supervisor', 'Almacen'],
                'icon' => 'mdi mdi-basket-plus-outline',
                'text' => 'Pedidos',
                'dataI18n' => 'Orders',
                'submenu' => [
                    [
                        'route' => 'order.index',
                        'text' => 'Lista',
                        'dataI18n' => 'list',
                    ],
                    [
                        'route' => 'details.index',
                        'text' => 'Nuevo',
                        'dataI18n' => 'New',
                    ],
                ],
            ],
            [
                'roles' => ['Administrador'],
                'icon' => 'mdi mdi-pot',
                'text' => 'Productos',
                'dataI18n' => 'Products',
                'submenu' => [
                    [
                        'route' => 'products.index',
                        'text' => 'Productos',
                        'dataI18n' => 'Products',
                    ],
                    [
                        'route' => 'productGroups.index',
                        'text' => 'Grupos',
                        'dataI18n' => 'Groups',
                    ],
                ],
            ],

            [
                'roles' => ['Administrador', 'Controller'],
                'icon' => 'mdi mdi-cached',
                'text' => 'Movimientos',
                'dataI18n' => 'Movements',
                'submenu' => [
                    [
                        'route' => 'distribution.index',
                        'text' => 'Distribución',
                        'dataI18n' => 'Distribution',
                    ],
                    [
                        'route' => 'movements.index',
                        'text' => 'Lista',
                        'dataI18n' => 'List',
                    ],
                ],
            ],
            [
                'roles' => ['Administrador', 'Supervisor', 'Controller', 'Almacen'],
                'icon' => 'mdi mdi-axis-x-rotate-clockwise',
                'text' => 'Traslados',
                'dataI18n' => 'Transfers',
                'submenu' => [
                    [
                        'route' => 'transfer.index',
                        'text' => 'Lista',
                        'dataI18n' => 'List',
                    ],
                    [
                        'route' => 'transferDetails.create',
                        'text' => 'Nuevo',
                        'dataI18n' => 'New',
                    ],
                ],
            ],
            [
                'roles' => ['Administrador', 'Controller'],
                'icon' => 'mdi mdi-group',
                'text' => 'Modulos',
                'dataI18n' => 'Modules',
                'submenu' => [
                    [
                        'route' => 'modules.index',
                        'text' => 'Modulos',
                        'dataI18n' => 'Modules',
                    ],
                    [
                        'route' => 'kiosks.index',
                        'text' => 'Kioskos',
                        'dataI18n' => 'Kiosks',
                    ],
                    [
                        'route' => 'categories.index',
                        'text' => 'Categorias',
                        'dataI18n' => 'Categories',
                    ],
                    [
                        'route' => 'families.index',
                        'text' => 'Familias',
                        'dataI18n' => 'Families',
                    ],
                    [
                        'route' => 'lines.index',
                        'text' => 'Lineas',
                        'dataI18n' => 'Lines',
                    ],
                    [
                        'route' => 'groups.index',
                        'text' => 'Grupos',
                        'dataI18n' => 'Groups',
                    ],
                    [
                        'route' => 'measures.index',
                        'text' => 'Medidas',
                        'dataI18n' => 'Measures',
                    ],
                ],
            ],
            [
                'roles' => ['Administrador', 'Controller'],
                'icon' => 'mdi mdi-list-box-outline',
                'text' => 'Recetas',
                'dataI18n' => 'Recipes',
                'submenu' => [
                    [
                        'route' => 'recipes.index',
                        'text' => 'Lista',
                        'dataI18n' => 'List',
                    ],
                    [
                        'route' => 'recipes.formula',
                        'text' => 'Formula',
                        'dataI18n' => 'Formula',
                    ],
                    [
                        'route' => 'recipes.sales',
                        'text' => 'Ventas',
                        'dataI18n' => 'Sales',
                    ],
                ],
            ],
            [
                'roles' => ['Administrador', 'Controller', 'Supervisor'],
                'header' => true,
                'text' => 'Reportes',
                'dataI18n' => 'Reports',
            ],
            [
                'roles' => ['Administrador', 'Controller'],
                'route' => 'reports.transfers',
                'icon' => 'mdi mdi-swap-horizontal',
                'text' => 'Reporte Traslados',
                'dataI18n' => 'Transfers Report',
            ],
            [
                'roles' => ['Administrador', 'Controller', 'Supervisor'],
                'route' => 'reports.kardex',
                'icon' => 'mdi mdi-chart-timeline',
                'text' => 'Kardex',
                'dataI18n' => 'Kardex',
            ],
            [
                'roles' => ['Administrador', 'Supervisor', 'Controller'],
                'route' => 'reports.kiosks',
                'icon' => 'mdi mdi-chart-bar-stacked',
                'text' => 'Reporte general',
                'dataI18n' => 'Report general',
            ],
            [
                'roles' => ['Administrador'],
                'route' => 'reports.comercial',
                'icon' => 'mdi mdi-chart-multiline',
                'text' => 'Reporte comercial',
                'dataI18n' => 'Report comercial',
            ],
            [
                'roles' => ['Administrador'],
                'route' => 'reports.palapa-cetico',
                'icon' => 'mdi mdi-chart-scatter-plot',
                'text' => 'Reporte palapa-cetico',
                'dataI18n' => 'Report palapa-cetico',
            ],
            [
                'roles' => ['Administrador', 'Supervisor', 'Controller', 'Cajero'],
                'route' => 'reports.count',
                'icon' => 'mdi mdi-counter',
                'text' => 'Reporte Conteo Diario',
                'dataI18n' => 'Daily count report',
            ],
            [
                'roles' => ['Administrador'],
                'header' => true,
                'text' => 'Usuarios',
                'dataI18n' => 'Users',
            ],
            [
                'roles' => ['Administrador'],
                'route' => 'users.index',
                'icon' => 'mdi mdi-account-multiple',
                'text' => 'Usuarios',
                'dataI18n' => 'Users',
            ],
        ];

        view::share('menus', $menus);
    }
}
