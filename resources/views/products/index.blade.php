@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Dashboard /</span> Productos
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title">Lista de productos</h5>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importProductsModal">
                    <i class="mdi mdi-file-excel-outline me-1"></i> Importar Excel
                </button>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-products table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>SKU</th>
                            <th>STARSOFT</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Familia</th>
                            <th>Linea</th>
                            <th>Grupo</th>
                            <th>MEDIDA</th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="modal fade" id="importProductsModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form id="importProductsForm">
                            <div class="modal-header">
                                <h5 class="modal-title">Importar productos desde Excel</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-3">El archivo debe tener una columna llamada <strong>NOMBRE</strong>. Se importará como Producto Venta, Peluches - Juguetes - Publicidad, Merchandising, unidad NIU, grupo de producto Otros y se asignará a Tiendita.</p>
                                <label for="productsFile" class="form-label">Archivo de productos</label>
                                <input type="file" class="form-control" id="productsFile" name="file" accept=".xlsx,.xls,.csv" required>
                                <div class="form-text">Formatos permitidos: XLSX, XLS y CSV. Máximo 5 MB.</div>
                                <div id="importProductsError" class="alert alert-danger mt-3 d-none"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-success" id="importProductsButton">Importar productos</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="offcanvas offcanvas-end" style="width: 50%;" tabindex="-1" id="offcanvasProduct"
                aria-labelledby="offcanvasAddProductLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-product pt-0" id="productForm" onsubmit="return false">
                        <input type="hidden" id="productId" name="productId">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <input type="text" class="form-control" id="sku_starsoft" name="sku_starsoft"
                                        placeholder="0102001015">
                                    <label for="sku_starsoft">SKU Starsoft</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <input type="text" class="form-control" id="description" name="description"
                                        placeholder="INCA KOLA 500 ML - PQT X 15 UND">
                                    <label for="description">Nombre</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="category" name="category" class="select2 form-select">
                                        <option value="">Seleccionar categoría</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->code }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="category">Categoria</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="family" name="family" class="select2 form-select">
                                        <option value="">Seleccionar familia</option>
                                        @foreach ($families as $family)
                                            <option value="{{ $family->code }}">{{ $family->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="family">Familia</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="line" name="line" class="select2 form-select">
                                        <option value="">Seleccione una linea</option>
                                    </select>
                                    <label for="line">Linea</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="group" name="group" class="select2 form-select">
                                        <option value="">Seleccionar un grupo</option>
                                    </select>
                                    <label for="group">Grupo</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="measure" name="measure" class="select2 form-select">
                                        <option value="">Seleccionar unidad de medida</option>
                                        @foreach ($measures as $measure)
                                            <option value="{{ $measure->code }}">{{ $measure->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="measure">Unidad de medida</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="product_group" name="product_group" class="select2 form-select">
                                        <option value="">Seleccionar grupo del producto</option>
                                        @foreach ($productGroups as $productGroup)
                                            <option value="{{ $productGroup->id }}">{{ $productGroup->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="product_group">Grupo del producto</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <div class="select2-secondary">
                                        <select id="kiosk" name="kiosk[]" class="select2 form-select" multiple="">
                                            @foreach ($kiosks as $kiosk)
                                                <option value="{{ $kiosk->id }}">{{ $kiosk->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label for="kiosk">Asignar kioskos</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <input type="text" id="d_parafait" class="form-control"
                                        placeholder="INCA KOLA PERSONAL"name="d_parafait">
                                    <label for="d_parafait">Descripción parafait</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12">
                                <div class="form-floating form-floating-outline mb-4">
                                    <input type="text" id="d_book" class="form-control" placeholder="INCA KOLA"
                                        name="d_book">
                                    <label for="d_book">Descripción cuaderno</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                        <button type="reset" class="btn btn-outline-secondary"
                            data-bs-dismiss="offcanvas">Cancelar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
@endsection

@section('scripts')

    <script src="{{ asset('js/pages/product.js') }}"></script>

@endsection
