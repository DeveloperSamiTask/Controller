@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">Registrar traslado</h4>
        <p class="mb-4">
            Los traslados generados llegaran al kiosko de destino automaticamente para ser procesados y atentidos.
        </p>

        <div class="row g-4">
            <div class="col-xl-12 col-lg-12 col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-1">Kisko de Origen</h5>
                    </div>
                    <div class="card-body">
                        {{-- <div class="divOrderCode form-floating form-floating-outline mt-3 mb-4" style="display: none">
                                <input type="text" class="form-control" id="orderCode" disabled>
                                <label for="orderCode">Codigo del pedido</label>
                            </div> --}}
                        <div class="row h-100">

                            <div class="col-lg-4 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                <select id="origin_module_id" name="origin_module_id" class="select2 form-select">
                                    <option value="">Seleccionar modulo</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                                    @endforeach
                                </select>
                                <label for="origin_module_id">Modulo</label>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                <select id="origin_kiosk_id" name="origin_kiosk_id" class="select2 form-select"></select>
                                <label for="origin_kiosk_id">Kiosko</label>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 form-floating form-floating-outline">
                                <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date"
                                    name="date">
                                <label for="date">Fecha conteo</label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <h4 class="fw-medium mb-1 mt-4">
                Lista de productos
            </h4>
            <p class="mb-0 mt-1">
                Visualiza todos los productos que se requieren trasladar en tiempo real.
            </p>

            <div class="col-12">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-transfer-details table">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-1">Kisko de Destino</h5>
                    </div>
                    <div class="card-body">
                        {{-- <div class="divOrderCode form-floating form-floating-outline mt-3 mb-4" style="display: none">
                                <input type="text" class="form-control" id="orderCode" disabled>
                                <label for="orderCode">Codigo del pedido</label>
                            </div> --}}
                        <div class="row h-100">

                            <div class="col-lg-4 col-md-4 col-sm-12 form-floating form-floating-outline mb-4">
                                <select id="destination_module_id" name="destination_module_id"
                                    class="select2 form-select disabled">
                                    <option value="">Seleccionar modulo</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                                    @endforeach
                                </select>
                                <label for="destination_module_id">Modulo</label>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 form-floating form-floating-outline mb-4">
                                <select id="destination_kiosk_id" name="destination_kiosk_id"
                                    class="select2 form-select disabled"></select>
                                <label for="destination_kiosk_id">Kiosko</label>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <button type="button"
                                    class="form-control btn btn-primary disabled data-transfer">Trasladar</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasTransferDetails"
            aria-labelledby="offcanvasAddTransferDetailsLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                <form class="add-new-transfer-details pt-0" id="addNewTransferDetailsForm" onsubmit="return false">
                    <input type="hidden" id="edit_row_index">
                    <div class="form-floating form-floating-outline mb-4">
                        <select id="product_id" name="product_id" class="select2 form-select"></select>
                        <label for="product_id">Producto</label>
                    </div>

                    <div class="form-floating form-floating-outline mb-4">
                        <input type="number" class="form-control" id="quantity" placeholder="10" name="quantity">
                        <label for="quantity">Cantidad</label>
                    </div>
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
                </form>
            </div>
        </div>

    </div>

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('scripts')
    <script>
        // const urlOrderDetails = "{{ route('details.show') }}";
        // const dataOrder = @json($order ?? null);
    </script>
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>

    <script src="{{ asset('js/pages/transferDetailsCreate.js') }}"></script>
@endsection
