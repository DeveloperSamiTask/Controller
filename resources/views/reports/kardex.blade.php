@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Reporte /</span> Kardex
        </h4>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title">Reporte detallado</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-kardexes table">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Codigo</th>
                            <th>Concepto</th>
                            <th>Fecha</th>
                            <th>Modulo</th>
                            <th>Kiosko</th>
                            <th>Producto</th>
                            <th>Stock anterior</th>
                            <th>Cantidad</th>
                            <th>Stock Actual</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>
    </div>
@endsection

@section('styles')
@endsection

@section('scripts')

    <script>
        const urlKardex = "{{ route('reports.kardex.show') }}";
    </script>

    <script src="{{ asset('js/pages/kardex.js') }}"></script>

@endsection
