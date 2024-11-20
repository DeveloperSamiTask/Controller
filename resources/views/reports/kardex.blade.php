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
                    <div class="form-floating form-floating-outline col-lg-3 col-md-6">
                        <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date_init">
                        <label for="date">Fecha de inicio</label>
                    </div>
                    <div class="form-floating form-floating-outline col-lg-3 col-md-6">
                        <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date_finish">
                        <label for="date">Fecha fin</label>
                    </div>
                    <div class="form-floating form-floating-outline mb-4 col-lg-4 col-md-6">
                        <select id="product" name="product" class="select2 form-select">
                            <option value="">Seleccionar producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->description }}</option>
                            @endforeach
                        </select>
                        <label for="product">Producto</label>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12">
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
                                <th>Fecha</th>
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
