@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Usuario /</span> Lista
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Lista de usuarios</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-users table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Nombre</th>
                            <th>Nombre de usuario</th>
                            <th>Correo electronico</th>
                            <th>Rol</th>
                            <th>Kioskos permitidos</th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasUser"
                aria-labelledby="offcanvasAddUserLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasTitle" class="offcanvas-title"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 h-100">
                    <form class="add-new-user pt-0" id="addNewUserForm" onsubmit="return false">
                        <input type="hidden" id="userId" name="userId">
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="name" placeholder="JUAN PEREZ" name="name">
                            <label for="name">Nombre</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="text" class="form-control" id="username" placeholder="JPEREZ" name="username">
                            <label for="username">Nombre de usuario</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <input type="email" class="form-control" id="email" placeholder="juanperez@gmail.com" name="email">
                            <label for="email">Correo electronico</label>
                        </div>

                        <div class="form-floating form-floating-outline mb-4">
                            <input type="password" class="form-control" id="password" placeholder="********" name="password">
                            <label for="password">Contraseña</label>
                        </div>

                        <div class="form-floating form-floating-outline mb-4">
                            <select id="rol" name="rol" class="select2 form-select">
                                <option value="">Seleccionar rol</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Supervisor">Supervisor</option>
                                <option value="Controller">Controller</option>
                                <option value="Almacen">Almacen</option>
                                <option value="Cajero">Cajero</option>
                            </select>
                        </div>
                        <div class="form-floating form-floating-outline mb-4">
                            <div class="select2-secondary">
                                <select id="kiosks" name="kiosks[]" multiple="" class="select2 form-select">
                                    <option value="">Seleccionar kiosko</option>
                                    @foreach ($kiosks as $kiosk)
                                        <option value="{{$kiosk->id}}">{{$kiosk->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label for="kiosks">Kioskos</label>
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
    <script>
        const allKiosk = "{{$kiosks}}";
    </script>
    <script src="{{ asset('js/pages/user.js') }}"></script>

@endsection
