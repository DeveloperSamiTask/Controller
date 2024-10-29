@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Inventario /</span> Categorias
          </h4>

          <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de categorias</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-categories table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th></th>
                            <th>Codigo</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddCategory"
                aria-labelledby="offcanvasAddCategoryLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasAddCategoryLabel" class="offcanvas-title">Agregar Categoria</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-category pt-0" id="addNewCategoryForm" onsubmit="return false">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="John Doe"
                                name="name" aria-label="John Doe">
                            <label for="name">Nombre</label>
                        </div>
                        {{-- <div class="form-floating form-floating-outline mb-4">
                            <select id="category_id" name="category_id" class="select2 form-select">
                              <option value="">Seleccionar</option>
                              <option value="Australia">Australia</option>
                              <option value="Bangladesh">Bangladesh</option>
                              <option value="Belarus">Belarus</option>
                              <option value="Brazil">Brazil</option>
                              <option value="Canada">Canada</option>
                              <option value="China">China</option>
                              <option value="France">France</option>
                              <option value="Germany">Germany</option>
                              <option value="India">India</option>
                              <option value="Indonesia">Indonesia</option>
                              <option value="Israel">Israel</option>
                            </select>
                            <label for="category_id">Categoria</label>
                        </div> --}}
                        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Guardar</button>
                        <button type="reset" class="btn btn-outline-secondary"
                            data-bs-dismiss="offcanvas">Cancel</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('styles')
@endsection

@section('scripts')

<script src="{{ asset('js/pages/category.js') }}"></script>

@endsection
