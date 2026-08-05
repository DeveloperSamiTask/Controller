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
            <div class="card-datatable text-nowrap">
                <table class="datatables-orders table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Usuario</th>
                            <th>Modulo</th>
                            <th>Kiosko</th>
                            <th>Atencion</th>
                            <th>Fecha Entrega</th>
                            <th>Fecha Emision</th>
                            <th>observacion</th>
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

    <div class="modal fade" id="uploadSignatureModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="signatureForm" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Subir Firma Aceptada</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="record_id" id="record_id">
                        <div class="mb-3">
                            <label for="signature" class="form-label">Archivo de firma</label>
                            <input class="form-control" type="file" name="signature" id="signature" required
                                accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Subir</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel">Firma registrada</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalSignatureImage" src="" alt="Firma" class="img-fluid rounded" />
                </div>
            </div>
        </div>
    </div>

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection


@section('scripts')
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/order.js') }}?v={{ filemtime(public_path('js/pages/order.js')) }}"></script>
    <script>
        const urlHistory = "{{ route('order.history') }}";
        const currentUserRole = "{{ Auth::user()->rol }}";
    </script>
@endsection
