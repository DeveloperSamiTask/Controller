@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Inventario /</span> Grupos
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de grupos</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-groups table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Familia</th>
                            <th>Linea</th>
                            <th>Nombre</th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasGroup"
                aria-labelledby="offcanvasAddGroupLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-group pt-0" id="addNewGroupForm" onsubmit="return false">
                        <input type="hidden" id="groupId" name="groupId">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="GASEOSA" name="name">
                            <label for="name">Nombre</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="family_code" name="family_code" class="select2 form-select form-select-lg">
                              <option value="">Seleccionar familia</option>
                              @foreach ($families as $familie)
                                <option value="{{ $familie->code }}">{{ $familie->name }}</option>
                              @endforeach
                            </select>
                            <label for="family_code">Familia</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="line_code" name="line_code" class="select2 form-select form-select-lg">
                              <option value="">Seleccionar linea</option>
                              @foreach ($lines as $line)
                                <option value="{{ $line->code }}">{{ $line->name }}</option>
                              @endforeach
                            </select>
                            <label for="line_code">Linea</label>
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

    <script src="{{ asset('js/pages/group.js') }}"></script>

@endsection
