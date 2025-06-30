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
                    <div class="form-floating form-floating-outline mb-4 col-md-6 col-lg-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                id="date">
                            <label for="date">Rango de Fechas</label>
                        </div>
                    </div>
                    <div class="form-floating form-floating-outline mb-4 col-lg-6 col-md-6">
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
                    <div class="form-floating form-floating-outline mb-4 col-lg-4 col-md-6">
                        <select id="product" name="product" class="select2 form-select"></select>
                        <label for="product">Producto</label>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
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
                <table class="datatables-kardexes table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Concepto</th>
                            <th>Fecha Creación</th>
                            <th>Fecha Emisión</th>
                            <th>Modulo</th>
                            <th>Kiosko</th>
                            <th>Producto</th>
                            <th>Stock anterior</th>
                            <th>Cantidad</th>
                            <th>Stock Actual</th>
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
        const urlKardex = "{{ route('reports.kardex.show') }}";
    </script>

    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/kardex.js') }}"></script>

@endsection
