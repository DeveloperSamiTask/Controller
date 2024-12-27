<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo ">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span style="color:var(--bs-primary);">
                    <i class="mdi mdi-archive-cog mdi-36px"></i>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">Controller</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <svg width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M11.4854 4.88844C11.0081 4.41121 10.2344 4.41121 9.75715 4.88844L4.51028 10.1353C4.03297 10.6126 4.03297 11.3865 4.51028 11.8638L9.75715 17.1107C10.2344 17.5879 11.0081 17.5879 11.4854 17.1107C11.9626 16.6334 11.9626 15.8597 11.4854 15.3824L7.96672 11.8638C7.48942 11.3865 7.48942 10.6126 7.96672 10.1353L11.4854 6.61667C11.9626 6.13943 11.9626 5.36568 11.4854 4.88844Z"
                    fill="currentColor" fill-opacity="0.6"></path>
                <path
                    d="M15.8683 4.88844L10.6214 10.1353C10.1441 10.6126 10.1441 11.3865 10.6214 11.8638L15.8683 17.1107C16.3455 17.5879 17.1192 17.5879 17.5965 17.1107C18.0737 16.6334 18.0737 15.8597 17.5965 15.3824L14.0778 11.8638C13.6005 11.3865 13.6005 10.6126 14.0778 10.1353L17.5965 6.61667C18.0737 6.13943 18.0737 5.36568 17.5965 4.88844C17.1192 4.41121 16.3455 4.41121 15.8683 4.88844Z"
                    fill="currentColor" fill-opacity="0.38"></path>
            </svg>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <!-- Header -->
        <li class="menu-header fw-medium mt-4">
            <span class="menu-header-text" data-i18n="Cont">Conteo</span>
        </li>
        @if (Auth::user()->rol == 'Administrador' || Auth::user()->rol == 'Cajero')
            <li class="menu-item {{ setActive('count.index') }}">
                <a href="{{ route('count.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-cash-sync"></i>
                    <div data-i18n="Register count">Registrar conteo</div>
                </a>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador' || Auth::user()->rol == 'Controller')
            <li class="menu-item {{ setActive('count.indexController') }}">
                <a href="{{ route('count.indexController') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-counter"></i>
                    <div data-i18n="Count controller">Controller conteo</div>
                </a>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Pedidos -->
            <li class="menu-item {{ setOpen(['order.index', 'details.index'], 'open') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-basket-plus-outline"></i>
                    <div>Pedidos</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ setActive('order.index') }}">
                        <a href="{{ route('order.index') }}" class="menu-link">
                            <div data-i18n="list">Lista</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('details.index') }}">
                        <a href="{{ route('details.index') }}" class="menu-link">
                            <div data-i18n="New">Nuevo</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Productos -->
            <li class="menu-item {{ setOpen(['products.index', 'productGroups.index'], 'open') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-pot"></i>
                    <div>Productos</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ setActive('products.index') }}">
                        <a href="{{ route('products.index') }}" class="menu-link">
                            <div data-i18n="Products">Productos</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('productGroups.index') }}">
                        <a href="{{ route('productGroups.index') }}" class="menu-link">
                            <div data-i18n="Groups">Grupos</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Distribución -->
            <li class="menu-item {{ setActive('distribution.index') }}">
                <a href="{{ route('distribution.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-database-plus"></i>
                    <div data-i18n="Distribution">Distribución</div>
                </a>
            </li>
        @endif
        @if (Auth::user()->rol == 'Administrador')
            <!-- Traslados -->
            <li class="menu-item {{ setOpen(['transfer.index', 'transferDetails.create'], 'open') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-axis-x-rotate-clockwise"></i>
                    <div>Traslados</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ setActive('transfer.index') }}">
                        <a href="{{ route('transfer.index') }}" class="menu-link">
                            <div data-i18n="list">Lista</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('transferDetails.create') }}">
                        <a href="{{ route('transferDetails.create') }}" class="menu-link">
                            <div data-i18n="New">Nuevo</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Inventario -->
            <li
                class="menu-item {{ setOpen(['modules.index', 'kiosks.index', 'categories.index', 'families.index', 'lines.index', 'groups.index', 'measures.index'], 'open') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-cart-outline"></i>
                    <div>Inventario</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ setActive('modules.index') }}">
                        <a href="{{ route('modules.index') }}" class="menu-link">
                            <div data-i18n="Modules">Modulos</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('kiosks.index') }}">
                        <a href="{{ route('kiosks.index') }}" class="menu-link">
                            <div data-i18n="Kiosks">Kioskos</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('categories.index') }}">
                        <a href="{{ route('categories.index') }}" class="menu-link">
                            <div data-i18n="Categories">Categorias</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('families.index') }}">
                        <a href="{{ route('families.index') }}" class="menu-link">
                            <div data-i18n="Families">Familias</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('lines.index') }}">
                        <a href="{{ route('lines.index') }}" class="menu-link">
                            <div data-i18n="Lines">Lineas</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('groups.index') }}">
                        <a href="{{ route('groups.index') }}" class="menu-link">
                            <div data-i18n="Groups">Grupos</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('measures.index') }}">
                        <a href="{{ route('measures.index') }}" class="menu-link">
                            <div data-i18n="Measures">Medidas</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Recetas -->
            <li class="menu-item {{ setOpen(['recipes.index', 'recipes.formula', 'recipes.sales'], 'open') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-list-box-outline"></i>
                    <div>Recetas</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ setActive('recipes.index') }}">
                        <a href="{{ route('recipes.index') }}" class="menu-link">
                            <div data-i18n="list">Lista</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('recipes.formula') }}">
                        <a href="{{ route('recipes.formula') }}" class="menu-link">
                            <div data-i18n="Formula">Formula</div>
                        </a>
                    </li>
                    <li class="menu-item {{ setActive('recipes.sales') }}">
                        <a href="{{ route('recipes.sales') }}" class="menu-link">
                            <div data-i18n="Sales">Ventas</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Usuarios -->
            <li class="menu-item {{ setActive('users.index') }}">
                <a href="{{ route('users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-account-multiple"></i>
                    <div data-i18n="Users">Usuarios</div>
                </a>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador')
            <!-- Reportes -->
            <li class="menu-header fw-medium mt-4">
                <span class="menu-header-text" data-i18n="Reports">Reportes</span>
            </li>
            <li class="menu-item {{ setActive('reports.kardex') }}">
                <a href="{{ route('reports.kardex') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chart-timeline"></i>
                    <div data-i18n="Kardex">Kardex</div>
                </a>
            </li>
            <li class="menu-item {{ setActive('reports.kiosks') }}">
                <a href="{{ route('reports.kiosks') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chart-bar-stacked"></i>
                    <div data-i18n="Report general">Reporte general</div>
                </a>
            </li>
            <li class="menu-item {{ setActive('reports.comercial') }}">
                <a href="{{ route('reports.comercial') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chart-multiline"></i>
                    <div data-i18n="Report comercial">Reporte comercial</div>
                </a>
            </li>
            <li class="menu-item {{ setActive('reports.palapa') }}">
                <a href="{{ route('reports.palapa-cetico') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chart-scatter-plot"></i>
                    <div data-i18n="Report palapa-cetico">Reporte palapa-cetico</div>
                </a>
            </li>
        @endif

        @if (Auth::user()->rol == 'Administrador' || Auth::user()->rol == 'Controller' || Auth::user()->rol == 'Cajero')
            <li class="menu-item {{ setActive('reports.count') }}">
                <a href="{{ route('reports.count') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-counter"></i>
                    <div data-i18n="Daily count report">Reporte Conteo Diario</div>
                </a>
            </li>
        @endif
    </ul>

</aside>
