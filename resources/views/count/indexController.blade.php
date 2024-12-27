@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Conteo Diario Controller
        </h4>

        <div class="row g-4">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card h-100">
                    <div class="row h-100">
                        <div class="col-4">
                            <div class="d-flex align-items-end h-100 justify-content-center">
                                <img src="{{ asset('img/illustrations/add-new-role-illustration.png') }}" class="img-fluid"
                                    alt="Image" width="100" />
                            </div>
                        </div>
                        <div class="col-8 d-flex flex-column">
                            <div class="card-body  ps-sm-0">
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="module" name="module" class="select2 form-select">
                                        <option value="">Seleccionar kiosko</option>
                                        @foreach ($kiosks as $kiosk)
                                            <option data-table="{{ $kiosk->table_controller_count }}"
                                                data-module={{ $kiosk->module_id }} value="{{ $kiosk->id }}">
                                                {{ $kiosk->name }} - {{ $kiosk->module_name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="module">Kiosko</label>
                                </div>
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="date_filter">
                                    <label for="flatpickr-disabled-range">Fecha conteo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header ">
                    <h4 class="card-title">Conteo Diario</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-black-50" id="table-count">
                            <thead class="text-center">
                                <tr>
                                    <th rowspan="2">PRODUCTO</th>
                                    <th rowspan="2">
                                        CONTEO DEL DIA
                                    </th>
                                    <th rowspan="2">
                                        FECHA
                                    </th>
                                    <th rowspan="2">
                                        OBSERVACION
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center">No hay registros</td>
                                </tr>
                            </tbody>
                        </table>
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

        <script src="{{ asset('js/pages/count_controller.js') }}"></script>

    @endsection
