@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">Distribución de Productos</h4>
        <p class="mb-4">
            Gestiona la asignación de productos a kioskos, facilitando el control del inventario disponible.
        </p>

        <div class="row g-4">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card h-100">
                    <div class="row h-100">
                        <div class="col-4">
                            <div class="d-flex align-items-end h-100 justify-content-center">
                                <img src="{{ asset('img/illustrations/add-new-role-illustration.png') }}" class="img-fluid"
                                    alt="Image" width="100" />
                            </div>
                        </div>
                        <div class="col-8 d-flex flex-column">
                            <div class="card-body  ps-sm-0">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="module" name="module" class="select2 form-select">
                                        <option value="">Seleccionar modulo</option>
                                        @foreach ($modules as $module)
                                            <option value="{{ $module->id }}">{{ $module->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="module">Modulo</label>
                                </div>
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="kiosk" name="kiosk" class="select2 form-select"></select>
                                    <label for="kiosk">Kiosko</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="form-floating form-floating-outline mb-4">
                            <div class="select2-secondary">
                                <select id="products" name="products[]" multiple="" class="select2 form-select">
                                </select>
                            </div>
                            <label for="products">Productos</label>
                        </div>
                        <div class="col-12 text-center">
                            <button type="button" disabled id="addProducts"
                                class="btn btn-primary w-100 waves-effect waves-light">
                                <span class="me-1">Agregar al kiosko</span>
                                <i class="mdi mdi-plus scaleX-n1-rtl"></i> </button>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="fw-medium mb-1 mt-5">
                Productos Asignados
            </h4>
            <p class="mb-0 mt-1">
                Visualiza todos los productos asignados a los kioskos y su disponibilidad en tiempo real.
            </p>

            <div class="col-12">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-products table">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Medida</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalUpdatePosition" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Posicion del producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="productId">
                        <div class="row">
                            <div class="col">
                                <label for="nameWithTitle" class="form-label">Posicion</label>
                                <input type="number" id="position" class="form-control"
                                    placeholder="Ingresar la posicion deseada">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" id="savePosition" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('styles')
@endsection

@section('scripts')

    <script src="{{ asset('js/pages/kiosk_product.js') }}"></script>

@endsection
