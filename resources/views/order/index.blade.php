@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Pedido /</span> Lista
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de pedidos</h5>
                <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                    <div class="col-md-3">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                id="flatpickr-range">
                            <label for="flatpickr-range">Rango de Fechas</label>
                        </div>
                    </div>
                    <div class="col-md-3 mov_module"></div>
                    <div class="col-md-3 mov_kiosk"></div>
                    <div class="col-md-3 mov_status"></div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-orders table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Modulo</th>
                            <th>Kiosko</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>


    <!-- Add New Address Modal -->
    <div class="modal fade" id="timeLineModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-simple">
            <div class="modal-content p-3 p-md-5" style="height: 800px;">
                <div class="modal-body overflow-hidden" id="vertical-scrollbar">
                    <div class="row">
                        <div class="col-12">
                            <ul class="timeline timeline-center mt-5" id="timeline">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Add New Address Modal -->
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection


@section('scripts')
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/order.js') }}"></script>
    <script>
        const urlHistory = "{{ route('order.history') }}";
    </script>
@endsection
