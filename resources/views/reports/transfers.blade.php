@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Reporte /</span> Kardex
        </h4>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-1">Filtra por fecha y producto</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-floating form-floating-outline mb-4 col-md-3 col-lg-3">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                id="date">
                            <label for="date">Rango de Fechas</label>
                        </div>
                    </div>
                    <div class="form-floating form-floating-outline mb-4 col-lg-3 col-md-3">
                        <select id="module" name="module" class="select2 form-select">
                            <option value="">Seleccionar modulo</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->name }}</option>
                            @endforeach
                        </select>
                        <label for="module">Modulo</label>
                    </div>
                    <div class="form-floating form-floating-outline mb-4 col-lg-4 col-md-6">
                        <select id="kiosk" name="kiosk" class="select2 form-select"></select>
                        <label for="kiosk">Kiosko</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12">
                        <button type="button" class="form-control btn btn-primary disabled data-search">
                            <span class="tf-icons mdi mdi-database-search-outline me-3"></span> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 card-table" style="display: none">
            <div class="card-header border-bottom">
                <h5 class="card-title">Reporte detallado</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-transfer table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Código</th>
                            <th>Usuario</th>
                            <th>Concepto</th>
                            <th>Tipo Movimiento</th>
                            <th>Fecha Emisión</th>
                            <th>Módulo</th>
                            <th>Kiosko</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('scripts')

    <script>
        const urlTransferReport = "{{ route('reports.transfers.show') }}";
    </script>

    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/transferReport.js') }}"></script>

@endsection
