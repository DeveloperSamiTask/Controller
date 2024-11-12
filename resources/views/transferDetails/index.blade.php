@extends('layouts/app')
@section('title', $title)
@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Traslado /</span> Detalle
        </h4>

        <div class="row g-4">
            <div class="col-xl-12 col-lg-12 col-md-6">
                <div class="card h-100">
                    <div class="row h-100">
                        <div class="col-4">
                            <div class="d-flex align-items-end h-100 justify-content-center">
                                <img src="{{ asset('img/illustrations/misc-coming-soon-illustration.png') }}"
                                    class="img-fluid" alt="Image" width="80" />
                            </div>
                        </div>
                        <div class="col-8 d-flex flex-column">
                            <input type="hidden" id="transferId" value="{{$transfer->id}}">
                            <div class="mt-4 mb-4">
                                <h4 class="d-inline">Codigo del traslado: </h4>
                                <p class="d-inline">{{ $transfer->code }}</p>
                            </div>
                            <div class="mb-4">
                                <h4 class="d-inline">Kiosko de origen: </h4>
                                <p class="d-inline">{{ $transfer->originKiosk->name }}</p>
                            </div>
                            <div class="mb-4">
                                <h4 class="d-inline">Kiosko de destino: </h4>
                                <p class="d-inline">{{ $transfer->destinationKiosk->name }}</p>
                            </div>
                            <div class="mb-4">
                                <h4 class="d-inline">Fecha de traslado: </h4>
                                <p class="d-inline">{{ $date }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="fw-medium mb-1 mt-5">
                Lista de productos
            </h4>

            <div class="col-12">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-transfer-details table">
                            <thead class="table-light">
                                <tr>
                                    <th>Codigo</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    {{-- <th></th> --}}
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('styles')
@endsection

@section('scripts')
    <script>
        const urlTransferDetails = "{{ route('transferDetails.show') }}";
    </script>

    <script src="{{ asset('js/pages/transferDetails.js') }}"></script>
@endsection
