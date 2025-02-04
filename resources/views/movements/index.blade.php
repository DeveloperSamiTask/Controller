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
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                id="flatpickr-range">
                            <label for="flatpickr-range">Rango de Fechas</label>
                        </div>
                    </div>
                    <div class="col-md-3 mov_kiosk"></div>
                    <div class="col-md-3 mov_"></div>
                    <div class="col-md-3 mov_type"></div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="table-movements table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Doc. Ingreso</th>
                            <th>Tipo Mov.</th>
                            <th>F. Movimiento</th>
                            <th>Nota</th>
                            <th>Codigo Prod.</th>
                            <th>Nombre Pord.</th>
                            <th>Cantidad</th>
                            <th>Kiosko</th>
                            <th>Menu</th>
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
    <script src="{{ asset('vendor/libs/autosize/autosize.js') }}"></script>
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('js/pages/movements.js') }}"></script>
@endsection
