@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Inventario /</span> Recetas
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de recetas</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-kiosks table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Kiosko</th>
                            <th>Nombre</th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasKiosk" aria-labelledby="offcanvasAddKioskLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-kiosk pt-0" id="addNewKioskForm" onsubmit="return false">
                        <input type="hidden" id="recipeId" name="recipeId">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="ARROZ CON POLLO"
                                name="name">
                            <label for="name">Nombre</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="kioskId" name="kioskId" class="select2 form-select form-select-lg">
                                <option value="">Seleccionar kiosko</option>
                                @foreach ($kiosks as $kiosk)
                                    <option value="{{ $kiosk->id }}">{{ $kiosk->name }}</option>
                                @endforeach
                            </select>
                            <label for="kioskId">Kiosko</label>
                        </div>
                        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                    </form>
                </div>
            </div>

        </div>

    </div>
@endsection

@section('styles')
@endsection

@section('scripts')

    <script src="{{ asset('js/pages/recipes.js') }}"></script>

@endsection
