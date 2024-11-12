@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">Registrar pedido</h4>
        <p class="mb-4">
            Los pedidos generados llegaran a almacen automaticamente para ser procesados y atentidos.
        </p>

        <div class="row g-4">
            <div class="col-xl-12 col-lg-12 col-md-6">
                <div class="card h-100">
                    <div class="row h-100">
                        <div class="col-4">
                            <div class="d-flex align-items-end h-100 justify-content-center">
                                <img src="{{ asset('img/illustrations/misc-coming-soon-illustration.png') }}"
                                    class="img-fluid" alt="Image" width="80" />
                            </div>
                        </div>
                        <div class="col-8 d-flex flex-column">
                            <input type="hidden" id="orderId" value="{{ $order ? $order->id : null }}">

                            @if ($order && $order->id)
                                <div class="mt-4 mb-4">
                                    <h4 class="d-inline">Codigo del pedido: </h4>
                                    <p class="d-inline">{{ $order->code }}</p>
                                </div>
                                <div class="mt-4 mb-4">
                                    <h4 class="d-inline">Modulo: </h4>
                                    <p class="d-inline">{{ $order->module->name }}</p>
                                </div>
                                <div class="mt-4 mb-4">
                                    <h4 class="d-inline">Kiosko: </h4>
                                    <p class="d-inline">{{ $order->kiosk->name }}</p>
                                </div>
                            @else
                                <div class="card-body  ps-sm-0">
                                    <div class="divOrderCode form-floating form-floating-outline mt-3 mb-4" style="display: none">
                                        <input type="text" class="form-control" id="orderCode" disabled>
                                        <label for="orderCode">Codigo del pedido</label>
                                    </div>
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
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="fw-medium mb-1 mt-5">
                Lista de productos
            </h4>
            <p class="mb-0 mt-1">
                Visualiza todos los productos pedidos a almacen en tiempo real.
            </p>

            <div class="col-12">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-order-details table">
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

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasOrderDetails"
            aria-labelledby="offcanvasAddOrderDetailsLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                <form class="add-new-order-details pt-0" id="addNewOrderDetailsForm" onsubmit="return false">
                    <input type="hidden" name="orderDetailsId" id="orderDetailsId">
                    <div class="form-floating form-floating-outline mb-4">
                        <select id="product_id" name="product_id" class="select2 form-select"></select>
                        <label for="product_id">Producto</label>
                    </div>

                    <div class="form-floating form-floating-outline mb-4">
                        <input type="number" class="form-control" id="quantity" placeholder="10" name="quantity">
                        <label for="quantity">Cantidad</label>
                    </div>
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                </form>
            </div>
        </div>

    </div>

@endsection

@section('styles')
@endsection

@section('scripts')
    <script>
        const urlOrderDetails = "{{ route('details.show') }}";
        const dataOrder = @json($order ?? null);
    </script>

    <script src="{{ asset('js/pages/orderDetails.js') }}"></script>
@endsection
