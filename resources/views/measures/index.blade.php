@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Inventario /</span> Medidas
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de categorias</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-measures table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCategory"
                aria-labelledby="offcanvasAddCategoryLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-category pt-0" id="addNewCategoryForm" onsubmit="return false">
                        <input type="hidden" id="measureId" name="measureId">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="INSUMO" name="name">
                            <label for="name">Nombre</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="code" placeholder="KGM" name="code">
                            <label for="name">Codigo</label>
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

    <script src="{{ asset('js/pages/measures.js') }}"></script>

@endsection
