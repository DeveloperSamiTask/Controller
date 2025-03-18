@extends('layouts/app')
@section('title', $title)
@section('content')
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title">Filtro de búsqueda</h5>
                <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                    <div class="col-md-3">
                        <div class="form-floating form-floating-outline">
                            <select id="module" name="module" class="select2 form-select">
                                <option value="">Seleccionar Modulo</option>
                                @foreach ($kiosks as $kiosk)
                                    <option data-table="{{ $kiosk['table'] }}" data-module={{ $kiosk['module_id'] }}
                                        value="{{ $kiosk['table'] }}">
                                        {{ $kiosk['name'] }}</option>
                                @endforeach
                            </select>
                            <label for="module"> Modulo</label>
                        </div>
                    </div>
                    <div class="col-md-3 module_kiosk"></div>
                    <div class="col-md-3">
                        <div class="form-floating form-floating-outline">
                            <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                    id="flatpickr-range">
                                <label for="flatpickr-range">Rango de Fechas</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-entries table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>SKU</th>
                            <th>Producto</th>
                            <th>Conteo Total</th>
                            <th>Kiosko</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>

    <script src="{{ asset('js/pages/count_report.js') }}"></script>

@endsection
