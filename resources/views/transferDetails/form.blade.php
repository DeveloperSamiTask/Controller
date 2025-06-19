@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                        <h5 class="card-title mb-sm-0 me-2" id="formTitle">Formulario de Traslado</h5>
                        <div class="action-btns">
                            <button class="btn btn-primary" id="btn-transfer">Realizar Traslado</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-10 mx-auto">
                                <h5 class="my-4">1. Tipo Movimiento</h5>
                                <div class="row gy-3">
                                    <div class="col-md">
                                        <div class="form-check custom-option custom-option-icon">
                                            <label class="form-check-label custom-option-content" for="customRadioIcon1">
                                                <span class="custom-option-body">
                                                    <i class="mdi mdi-swap-horizontal"></i>
                                                    <span class="custom-option-title">
                                                        Traslado
                                                    </span>
                                                    <small>Traslado entre kioskos</small>
                                                </span>
                                                <input name="customDeliveryRadioIcon" class="form-check-input"
                                                    type="radio" value="1" id="customRadioIcon1" checked="" />
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="form-check custom-option custom-option-icon">
                                            <label class="form-check-label custom-option-content" for="customRadioIcon2">
                                                <span class="custom-option-body">
                                                    <i class="mdi mdi-store-plus"></i>
                                                    <span class="custom-option-title">
                                                        Ingreso Directo
                                                    </span>
                                                    <small>Ingreso directo de productos</small>
                                                </span>
                                                <input name="customDeliveryRadioIcon" class="form-check-input"
                                                    type="radio" value="2" id="customRadioIcon2" />
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="form-check custom-option custom-option-icon">
                                            <label class="form-check-label custom-option-content" for="customRadioIcon3">
                                                <span class="custom-option-body">
                                                    <i class="mdi mdi-store-minus"></i>
                                                    <span class="custom-option-title">
                                                        Salida Directo
                                                    </span>
                                                    <small>Salida directo de productos</small>
                                                </span>
                                                <input name="customDeliveryRadioIcon" class="form-check-input"
                                                    type="radio" value="3" id="customRadioIcon3" />
                                            </label>
                                        </div>
                                    </div>
                                    <hr />
                                </div>
                                <!-- 1. Delivery Address -->
                                <h5 class="mb-4">2. Detalle de Movimiento</h5>
                                <div class="row g-4">
                                    <div class="col-lg-4 col-md-6 col-sm-12 form-floating form-floating-outline">
                                        <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date"
                                            name="date">
                                        <label for="date">Fecha de Movimiento</label>
                                    </div>
                                    <div id="typeMovementWrapper" class="col-md">
                                        <div class="form-floating form-floating-outline">
                                            <select id="type_movement" name="type_movement" class="select2 form-select"
                                                data-allow-clear="true" data-placeholder="Seleccionar tipo de movimiento">
                                                <option value="">Seleccionar</option>
                                            </select>
                                            <label for="type_movement">Tipo de Movimiento</label>
                                        </div>
                                    </div>

                                </div>
                                <hr />

                                <div id="content_origin">
                                    <h5 class="my-4" id="title_origin">3. Kiosko Origen</h5>
                                    <div class="row g-3">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                            <select id="origin_module_id" name="origin_module_id"
                                                class="select2 form-select">
                                                <option value="">Seleccionar modulo</option>
                                                @foreach ($modules as $module)
                                                    <option value="{{ $module->id }}">{{ $module->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="origin_module_id">Modulo</label>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                            <select id="origin_kiosk_id" name="origin_kiosk_id"
                                                class="select2 form-select"></select>
                                            <label for="origin_kiosk_id">Kiosko</label>
                                        </div>
                                    </div>
                                    <hr />
                                </div>

                                <div id="content_destiny">
                                    <h5 class="my-4" id="title_destiny">4. Kiosko Destino</h5>
                                    <div class="row g-3">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                            <select id="destination_module_id" name="destination_module_id"
                                                class="select2 form-select disabled">
                                                <option value="">Seleccionar modulo</option>
                                                @foreach ($modules as $module)
                                                    <option value="{{ $module->id }}">{{ $module->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="destination_module_id">Modulo</label>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-floating form-floating-outline mb-4">
                                            <select id="destination_kiosk_id" name="destination_kiosk_id"
                                                class="select2 form-select disabled"></select>
                                            <label for="destination_kiosk_id">Kiosko</label>
                                        </div>
                                    </div>
                                </div>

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

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Sticky Actions -->


        <div class="modal fade" id="modalTransferDetails" tabindex="-1" aria-labelledby="modalTransferDetailsLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-tall modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="modalTransferDetailsLabel" class="modal-title">Detalles del Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body m-2">
                        <form class="add-new-transfer-details pt-0" id="addNewTransferDetailsForm">
                            <input type="hidden" id="edit_row_index">

                            <div class="form-floating form-floating-outline mb-4">
                                <select id="product_id" name="product_id" class="select2 form-select"></select>
                                <label for="product_id">Producto</label>
                            </div>

                            <div class="form-floating form-floating-outline mb-4">
                                <input type="text" disabled class="form-control" id="measure">
                                <label for="measure">Unidad de Medida</label>
                            </div>

                            <div class="form-floating form-floating-outline mb-4">
                                <input type="number" class="form-control" id="quantity" placeholder="10"
                                    name="quantity">
                                <label for="quantity">Cantidad</label>
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary me-2 data-submit">
                                    <i class="mdi mdi-content-save me-1"></i> Guardar
                                </button>
                                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    <i class="mdi mdi-cancel me-1"></i> Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
    <style>
        .modal-dialog.modal-tall {
            max-height: 90vh;
        }

        .modal-content {
            height: 55%;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // const urlOrderDetails = "{{ route('details.show') }}";
        // const dataOrder = @json($order ?? null);
    </script>
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('vendor/libs/jquery-sticky/jquery-sticky.js') }}"></script>
    <script src="{{ asset('js/form-layouts.js') }}"></script>

@endsection
