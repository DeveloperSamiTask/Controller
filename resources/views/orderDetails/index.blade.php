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
                                    class="img-fluid" alt="Image" width="100" />
                            </div>
                        </div>
                        <div class="col-8 d-flex flex-column">
                            <div class="card-body  ps-sm-0">
                                <input type="text" id="orderId" value="{{ $order ? $order->id : null}}">
                                <div class="form-floating form-floating-outline mt-4 mb-5">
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

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasOrderDetails" aria-labelledby="offcanvasAddOrderDetailsLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                <form class="add-new-order-details pt-0" id="addNewOrderDetailsForm" onsubmit="return false">
                    <input type="hidden" name="ordetDetailsId" id="ordetDetailsId">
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
        var urlOrderDetails = "{{ route('orderDetails.show') }}";
        var insertOrder = "{{ route('order.store') }}";
        var updateOrderDetails = "{{ route('orderDetails.update') }}";
        const dataOrder = @json($order ?? null);
    </script>

    <script src="{{ asset('js/pages/orderDetails.js') }}"></script>
@endsection
