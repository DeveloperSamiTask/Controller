@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Dashboard /</span> Productos
          </h4>

          <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de productos</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-products table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th></th>
                            <th>Codigo</th>
                            <th>Codigo2</th>
                            <th>Codigo3</th>
                            <th>Nombre</th>
                            <th>Categoria</th>
                            <th>Unidad de medida</th>
                            <th>Stock minimo</th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddProduct"
                aria-labelledby="offcanvasAddProductLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasAddProductLabel" class="offcanvas-title">Agregar Producto</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-product pt-0" id="addNewProductForm" onsubmit="return false">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="code" placeholder="John Doe"
                                name="code" aria-label="John Doe">
                            <label for="code">Codigo</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="code_2" placeholder="John Doe"
                                name="code_2" aria-label="John Doe">
                            <label for="code_2">Codigo 2</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" idcode_3" placeholder="John Doe"
                                name="code_3" aria-label="John Doe">
                            <label for="code_3">Codigo_3</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="John Doe"
                                name="name" aria-label="John Doe">
                            <label for="name">Nombre</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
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
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="familie" name="familie_id" class="select2 form-select">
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
                            <label for="familie">Familia</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="group_id" name="group_id" class="select2 form-select">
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
                            <label for="group_id">Grupo</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="line_id" name="line_id" class="select2 form-select">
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
                            <label for="line_id">Linea</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <select id="unit_measurement_id" name="unit_measurement_id" class="select2 form-select">
                              <option value="">Seleccionar</option>
                              <option value="gr">Gramos</option>
                              <option value="kg">Kilogramos</option>
                              <option value="lt">Litros</option>
                            </select>
                            <label for="unit_measurement_id">Unidad de medida</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" id="add-user-company" class="form-control" placeholder="Web Developer"
                                aria-label="jdoe1" name="companyName">
                            <label for="add-user-company">Stock minimo</label>
                        </div>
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

<script src="{{ asset('js/pages/product.js') }}"></script>

@endsection
