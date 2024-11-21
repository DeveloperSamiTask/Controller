@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Reporte /</span> Palapa - Cetico
        </h4>


        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-1">Generar reporte para palapa y cetico</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="form-floating form-floating-outline col-lg-4 col-md-4 col-sm-12">
                        <select id="module" name="module" class="select2 form-select">
                            <option value="">Seleccionar Modulo</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->name }}</option>
                            @endforeach
                        </select>
                        <label for="module">Modulo</label>
                    </div>
                    <div class="form-floating form-floating-outline col-lg-4 col-md-4 col-sm-12">
                        <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date">
                        <label for="date">Fecha</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <button type="button" class="form-control btn btn-primary data-search disabled">
                            <span class="tf-icons mdi mdi-database-search-outline me-3"></span> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Reporte detallado</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-palapa-cetico table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Stock Inicial</th>
                            <th>Ingreso</th>
                            <th>Salida</th>
                            <th>Venta</th>
                            <th>Stock Final</th>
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
        const urlPalapaCetico = "{{ route('reports.palapa-cetico.show') }}";
    </script>

    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/reportPalapaCetico.js') }}"></script>

@endsection
