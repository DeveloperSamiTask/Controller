@extends('layouts/guest')
@section('title', $title)

@section('content')
    <div class="authentication-inner py-4">
        <!-- Login -->
        <div class="card p-2">
            <!-- Logo -->
            <div class="app-brand justify-content-center mt-5">
                <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
                    <span class="app-brand-logo demo">
                        <span style="color:var(--bs-primary);">
                            <i class="mdi mdi-archive-cog mdi-36px"></i>
                        </span>
                    </span>
                    <span class="app-brand-text demo menu-text fw-bold ms-2">Controller</span>
                </a>
            </div>
            <!-- /Logo -->

            <div class="card-body mt-2">
                <h4 class="mb-4">Sistema controller! 👋</h4>

                <form id="formAuthentication" class="mb-3" action="{{route('auth.login.attempt')}}" method="POST">
                    @csrf
                    <div class="form-floating form-floating-outline mb-3">
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="admin@gmail.com" autofocus="">
                        <label for="email">Correo electronico</label>
                    </div>
                    <div class="mb-3">
                        <div class="form-password-toggle">
                            <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                    <input type="password" id="password" class="form-control"
                                        name="password"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password">
                                    <label for="password">Contraseña</label>
                                </div>
                                <span class="input-group-text cursor-pointer"><i
                                        class="mdi mdi-eye-off-outline"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 d-flex justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember-me">
                            <label class="form-check-label" for="remember-me">
                                Recordarme
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary d-grid w-100 data-submit" type="submit">Iniciar sesion</button>
                    </div>
                </form>
            </div>
        </div>
        </div>
@endsection
