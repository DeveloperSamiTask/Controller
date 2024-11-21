@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">Distribución de Productos</h4>
        <p class="mb-4">
            Gestiona la asignación de productos a kioskos, facilitando el control del inventario disponible.
        </p>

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

                                <h4 class="fw-medium mb-1 mt-2 mb-4">
                                    Recetas Asignadas
                                </h4>
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="kiosk" name="kiosk" class="select2 form-select">
                                        <option value="">Seleccionar kiosko</option>
                                        @foreach ($kiosks as $row)
                                            <option data-module="{{ $row->module->id }}"
                                                data-table="{{ $row->module->table_recipe }}" value="{{ $row->id }}">
                                                {{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="kiosk">kiosko</label>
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

            <div class="col-12">
                <!-- Payment accordion -->
                <div class="card card-action mb-4">
                    <div class="card-header align-items-center flex-wrap gap-2">
                        <h5 class="card-action-title mb-0">RECETAS</h5>
                        <div class="card-action-element">
                            <button class="btn btn-outline-primary" type="button" id="saveData">
                                GUARDAR DATA
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="accordion accordion-arrow-left" id="recipeAccordion">

                        </div>

                    </div>
                </div>
                <!--/ Payment accordion -->
            </div>
        </div>
    </div>

@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js') }}"></script>

    <script src="{{ asset('js/pages/sales_recipes.js') }}"></script>

@endsection
