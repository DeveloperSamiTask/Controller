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
                        <div class="col-4 d-none d-md-block">
                            <div class="d-flex align-items-end h-100 justify-content-center">
                                <img src="{{ asset('img/illustrations/misc-coming-soon-illustration.png') }}"
                                    class="img-fluid" alt="Image" width="80" />
                            </div>
                        </div>
                        <div class="col-12 col-md-8 d-flex flex-column">
                            <input type="hidden" id="orderId" value="{{ $order ? $order->id : null }}">
                            <input type="hidden" id="userId" value="{{ $order ? $order->user_id : null }}">
                            @if ($order && $order->id)
                                <div class="card-body position-relative">
                                    <div class="mt-3 mb-2">
                                        <h5 class="d-inline">Código del Pedido:</h5>
                                        <p class="d-inline">{{ $order->code }}</p>
                                    </div>

                                    <div class="mt-3 mb-2">
                                        <h5 class="d-inline">Módulo - Kiosko:</h5>
                                        <p class="d-inline">{{ $order->module->name }} - {{ $order->kiosk->name }}</p>
                                    </div>

                                    <div class="mt-3 mb-3">
                                        <h5 class="d-inline">Fecha:</h5>
                                        <p class="d-inline">
                                            {{ \Carbon\Carbon::parse($order->date)->translatedFormat('j F Y') }}
                                        </p>
                                    </div>

                                    <div class="mt-3 mb-2">
                                        <h5 class="d-inline">Atencion:</h5>
                                        <p class="d-inline">
                                            {{ $order->fulfillment_type === 'purchase' ? 'Comprar' : 'Despachar' }}
                                        </p>
                                    </div>

                                    <div class="mt-3 mb-2">
                                        <h5 class="d-inline">Fecha de entrega requerida:</h5>
                                        <p class="d-inline">
                                            {{ $order->required_date?->format('d/m/Y') ?? 'Sin fecha' }}
                                        </p>
                                    </div>

                                    @if ($order->observation)
                                        <div class="mt-3 mb-2">
                                            <h5 class="d-inline">Observaciones:</h5>
                                            <p class="d-inline">{{ $order->observation }}</p>
                                        </div>
                                    @endif

                                    <!-- Botón dinámico según estado -->
                                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-3" id="statusButtonContainer">
                                        <!-- El botón se insertará aquí dinámicamente -->
                                    </div>
                                </div>
                            @else
                                <div class="card-body">
                                    <!-- Código de Pedido (Oculto por defecto) -->
                                    <div class="divOrderCode form-floating form-floating-outline mt-3 mb-4"
                                        style="display: none">
                                        <input type="text" class="form-control" id="orderCode" disabled>
                                        <label for="orderCode">Código del Pedido</label>
                                    </div>

                                    <!-- Selección de Módulo -->
                                    <div class="form-floating form-floating-outline mb-4">
                                        <select id="module" name="module" class="select2 form-select">
                                            <option value="">Seleccionar módulo</option>
                                            @foreach ($modules as $module)
                                                <option value="{{ $module->id }}">{{ $module->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="module">Módulo</label>
                                    </div>

                                    <div class="row">
                                        <!-- Selección de Kiosko -->
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-floating form-floating-outline mb-4">
                                                <select id="kiosk" name="kiosk" class="select2 form-select"></select>
                                                <label for="kiosk">Kiosko</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-floating form-floating-outline mb-4">
                                                <select id="fulfillment_type" class="form-select" required>
                                                    <option value="">Seleccionar</option>
                                                    <option value="purchase">Comprar</option>
                                                    <option value="dispatch">Despachar</option>
                                                </select>
                                                <label for="fulfillment_type">Atencion</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-floating form-floating-outline mb-4">
                                                <input type="date" id="required_date" class="form-control" required>
                                                <label for="required_date">Fecha de entrega requerida</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-floating form-floating-outline mb-4">
                                                <textarea class="form-control" placeholder="Observaciones" id="observation"></textarea>
                                                <label for="observation">Observaciones (opcional)</label>
                                            </div>
                                        </div>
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
                                    <th>Medida</th>
                                    <th>Observacion</th>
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
                    <div class="form-floating form-floating-outline mb-4">
                        <textarea class="form-control" id="item_observation" name="item_observation"
                            placeholder="Observacion del producto" style="height: 100px"></textarea>
                        <label for="item_observation">Observacion (opcional)</label>
                    </div>
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
                </form>
            </div>
        </div>

        <!-- Enable OTP Modal -->
        <div class="modal fade" id="modalQuantity" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body p-md-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-4">
                            <h3 class="mb-2 pb-1">Cambiar cantidad</h3>
                        </div>

                        <form id="formQuantity" class="row g-3">
                            <input type="hidden" id="product_modal" name="product_modal">
                            <input type="hidden" id="measure_modal" name="measure_modal">
                            <div class="form-floating form-floating-outline mb-4">
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="mdi mdi-counter fs-3"></i></span>
                                    <div class="form-floating form-floating-outline">
                                        <input type="text" id="quantity_modal" name="quantity_modal"
                                            class="form-control" />
                                        <label for="quantity_modal">Cantidad</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="reset" class="btn btn-outline-secondary  me-1" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary me-sm-3">
                                    Actualizar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Enable OTP Modal -->

    </div>

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('scripts')
    <script>
        const urlOrderDetails = "{{ route('details.show') }}";
        const urlQuantity = "{{ route('details.quantity') }}";
        const urlStatus = "{{ route('details.status') }}";
        const urlDelete = "{{ route('details.destroy', ':id') }}";
        const role = @json(auth()->user()->rol);
        const userId = @json(auth()->user()->id);
        const kiosksAllowed = "{{ auth()->user()->kiosks_allowed }}".split(',');

        const kiosk = @json($order->kiosk_id);

        let status = parseInt(@json($order->status ?? 0));

        let buttonContainer = document.getElementById("statusButtonContainer");

        let buttons = {
            0: [{
                    text: "Aprobar Pedido",
                    class: "btn btn-primary",
                    icon: "mdi mdi-clipboard-check",
                    action: 1
                },
                {
                    text: "Cancelar Pedido",
                    class: "btn btn-danger",
                    icon: "mdi mdi-close-circle",
                    action: 3
                }
            ],
            1: [],
            2: [],
            3: []
        };

        if (buttonContainer && buttons[status] && buttons[status].length > 0) {
            buttons[status].forEach(btn => {
                let button =
                    `<button class="${btn.class} ms-2" onclick="changeStatus(${btn.action})"><i class="${btn.icon}"></i>&nbsp; ${btn.text}</button>`;
                buttonContainer.innerHTML += button;
            });
        }

        function changeStatus(newStatus) {
            let orderId = document.getElementById("orderId").value;
            fetch(urlStatus, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        orderId: orderId,
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    Toast.fire({
                        icon: data.icon,
                        title: data.message,
                    });
                    location.reload();
                })
                .catch(error => {
                    Toast.fire({
                        icon: data.icon,
                        title: data.message,
                    });
                });
        }

        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            },
        });
    </script>

    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/orderDetails.js') }}?v={{ filemtime(public_path('js/pages/orderDetails.js')) }}"></script>
@endsection
