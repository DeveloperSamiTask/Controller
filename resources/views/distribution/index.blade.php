@extends('layouts/app')
@section('title', $title)
@section('content')


    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="mb-1">Distribución de Productos</h4>
        <p class="mb-4">
            Gestiona la asignación de productos a kioskos, facilitando el control del inventario disponible.
        </p>
        <!-- Role cards -->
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
                                        <option value="">Seleccionar modulo</option>
                                        @foreach ($modules as $module)
                                            <option value="{{ $module->id }}">{{ $module->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="module">Modulo</label>
                                </div>
                                <div class="form-floating form-floating-outline mb-4">
                                    <select id="kiosk" name="kiosk" class="select2 form-select">
                                        <option value="">Seleccionar kiosko</option>

                                    </select>
                                    <label for="kiosk">Kiosko</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card h-100">

                    <div class="card-body">

                        <div class="form-floating form-floating-outline mb-4">
                            <select id="products" name="products" multiple class="select2 form-select"
                                placeholder= "Seleccionar productos">
                            </select>
                            <label for="products">Productos</label>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary w-100 waves-effect waves-light">
                                <span class="me-1">Agregar al kiosko</span>
                                <i class="mdi mdi-plus scaleX-n1-rtl"></i> </button>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="fw-medium mb-1 mt-5">
                Productos Asignados
            </h4>
            <p class="mb-0 mt-1">
                Visualiza todos los productos asignados a los kioskos y su disponibilidad en tiempo real.
            </p>

            <div class="col-12">
                <!-- Role Table -->
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-products table">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>Producto</th>
                                    <th>Medida</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <!--/ Role Table -->
            </div>
        </div>
        <!--/ Role cards -->

        <!-- Add Role Modal -->
        <!-- Add Role Modal -->
        <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
                <div class="modal-content p-3 p-md-5">
                    <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-body p-md-0">
                        <div class="text-center mb-4">
                            <h3 class="role-title mb-2 pb-0">Add New Role</h3>
                            <p>Set role permissions</p>
                        </div>
                        <!-- Add role form -->
                        <form id="addRoleForm" class="row g-3" onsubmit="return false">
                            <div class="col-12 mb-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="modalRoleName" name="modalRoleName" class="form-control"
                                        placeholder="Enter a role name" tabindex="-1" />
                                    <label for="modalRoleName">Role Name</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <h5>Role Permissions</h5>
                                <!-- Permission table -->
                                <div class="table-responsive">
                                    <table class="table table-flush-spacing">
                                        <tbody>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Administrator Access
                                                    <i class="mdi mdi-information-outline" data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        title="Allows a full access to the system"></i>
                                                </td>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll" />
                                                        <label class="form-check-label" for="selectAll">
                                                            Select All
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    User Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="userManagementRead" />
                                                            <label class="form-check-label" for="userManagementRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="userManagementWrite" />
                                                            <label class="form-check-label" for="userManagementWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="userManagementCreate" />
                                                            <label class="form-check-label" for="userManagementCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Content Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="contentManagementRead" />
                                                            <label class="form-check-label" for="contentManagementRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="contentManagementWrite" />
                                                            <label class="form-check-label" for="contentManagementWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="contentManagementCreate" />
                                                            <label class="form-check-label" for="contentManagementCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Disputes Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dispManagementRead" />
                                                            <label class="form-check-label" for="dispManagementRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dispManagementWrite" />
                                                            <label class="form-check-label" for="dispManagementWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dispManagementCreate" />
                                                            <label class="form-check-label" for="dispManagementCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Database Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dbManagementRead" />
                                                            <label class="form-check-label" for="dbManagementRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dbManagementWrite" />
                                                            <label class="form-check-label" for="dbManagementWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="dbManagementCreate" />
                                                            <label class="form-check-label" for="dbManagementCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Financial Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="finManagementRead" />
                                                            <label class="form-check-label" for="finManagementRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="finManagementWrite" />
                                                            <label class="form-check-label" for="finManagementWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="finManagementCreate" />
                                                            <label class="form-check-label" for="finManagementCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Reporting
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="reportingRead" />
                                                            <label class="form-check-label" for="reportingRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="reportingWrite" />
                                                            <label class="form-check-label" for="reportingWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="reportingCreate" />
                                                            <label class="form-check-label" for="reportingCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    API Control
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="apiRead" />
                                                            <label class="form-check-label" for="apiRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="apiWrite" />
                                                            <label class="form-check-label" for="apiWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="apiCreate" />
                                                            <label class="form-check-label" for="apiCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">
                                                    Repository Management
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="repoRead" />
                                                            <label class="form-check-label" for="repoRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="repoWrite" />
                                                            <label class="form-check-label" for="repoWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="repoCreate" />
                                                            <label class="form-check-label" for="repoCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap fw-medium">Payroll</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="payrollRead" />
                                                            <label class="form-check-label" for="payrollRead">
                                                                Read
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="payrollWrite" />
                                                            <label class="form-check-label" for="payrollWrite">
                                                                Write
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="payrollCreate" />
                                                            <label class="form-check-label" for="payrollCreate">
                                                                Create
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Permission table -->
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary me-sm-3 me-1">
                                    Submit
                                </button>
                                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    Cancel
                                </button>
                            </div>
                        </form>
                        <!--/ Add role form -->
                    </div>
                </div>
            </div>
        </div>
        <!--/ Add Role Modal -->

        <!-- / Add Role Modal -->
    </div>
    <!-- / Content -->

@endsection

@section('styles')
@endsection

@section('scripts')

    <script src="{{ asset('js/pages/kiosk_product.js') }}"></script>

@endsection
