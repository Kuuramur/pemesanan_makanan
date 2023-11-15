@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')
    <div class="container-fluid no-padding">
        <div class="row">
            <div class="col">
                <div class="label-menu">
                    <p class="mt-3">Rincian Pesanan</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                <div class="img-preview">
                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                </div>
            </div>
            <div class="col-8 p-0">
                <div class=" d-flex justify-content-between">
                    <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                    <p class="label-submenu mb-1 pr-1">IDR 12.000</p>
                </div>
                <p class=" col-8 p-0 desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                    telur</p>
                <div class="d-flex flex-column mt-auto">
                    <div class="ml-auto">
                        <button class="content-add pb-1 pt-1 px-3 mt-3" data-menu-nama="Mie Goreng Rendang"
                            data-menu-harga="IDR 10.000" id="buttonTambahmenuId"> <i class="fas fa-minus minus"></i>
                            <small class="mx-2 qty">1</small>
                            <i class="fas fa-plus plus"></i></button>
                    </div>
                </div>
            </div>

        </div>
        <hr>
        <div class="row">
            <div class="col-3">
                <div class="img-preview">
                    <img src="{{ asset('images/teh.png') }}">
                </div>
            </div>
            <div class="col-8 p-0">
                <div class=" d-flex justify-content-between">
                    <p class="label-submenu mb-1 pr-1">Es Teh Manis</p>
                    <p class="label-submenu mb-1 pr-1">IDR 5.000</p>
                </div>
                <p class=" col-8 p-0 desc-submenu mb-0 pr-1">Teh Manis dengan gula cair</p>
                <div class="d-flex flex-column mt-auto">
                    <div class="ml-auto">
                        <button class="content-add pb-1 pt-1 px-3 mt-3"> <i class="fas fa-minus minus"></i>
                            <small class="mx-2 qty">1</small>
                            <i class="fas fa-plus plus"></i></button>
                    </div>
                </div>

            </div>

        </div>
        <hr>

        <form action="">
            <div class="form-group">
                <label for="exampleFormControlTextarea1" style="font-size: 12px;">Catatan</label>
                <textarea class="form-control catatan" id="catatan" rows="2"></textarea>
            </div>
        </form>

        <div class="label-menu">
            <p>Ringkasan</p>
        </div>
        <div class="d-flex justify-content-between p-0">
            <p class="rincian">Indomie Goreng Spesial</p>
            <small class="rincian">IDR 12.000</small>
        </div>
        <div class="d-flex justify-content-between p-0">
            <p class="rincian">Es Teh Manis</p>
            <small class="rincian">IDR 5.000</small>
        </div>
        <div class="label-menu d-flex justify-content-end">
            Total: IDR 17.000
        </div>
        <div class="total-pesanan d-flex justify-content-center mb-2 pt-3">
            <button type="button" class="btn metode-pembayaran border-0" data-toggle="modal"
                data-target="#metodePembayaran">Pilih
                Metode Pembayaran</button>
        </div>

    </div>
    <!-- Modal -->
    {{-- <div class="modal fade" id="metodePembayaranModal" tabindex="-1" aria-labelledby="metodePembayaranModal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content konten-modal">
                <div class="modal-header" data-dismiss="modal">
                    <h5 class="modal-title" id="exampleModalLabel">Pilih Metode Pembayaran</h5>
                    <button type="button" class="close border-0" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="isi-modal modal-body">
                    <button type="button" class="btn-pembayaran btn btn-secondary btn-lg btn-block"
                        data-dismiss="modal"><img src="{{ asset('images/money.png') }}" class="mr-2">Bayar tunai di
                        kasir</button>
                    <button type="button" id="btn-cashless" class="btn-pembayaran btn btn-secondary btn-lg btn-block"><img
                            src="{{ asset('images/mobile-pay.png') }}" class="mr-2">Cashless</button>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- Modal Add Menu --}}
    <div class="modal fade" id="metodePembayaran" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="d-flex justify-content-center pt-3" data-dismiss="modal">
                    <div class="px-5 py-1 bg-secondary rounded-pill"></div>
                </div>
                <div class="isi-modal modal-body pt-0">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 border-bottom mb-2 pb-2">
                                <button type="button" class="btn-pembayaran btn btn-secondary btn-lg btn-block border-0"
                                    data-dismiss="modal"><img src="{{ asset('images/money.png') }}" class="mr-2">Bayar
                                    tunai di
                                    kasir</button>
                            </div>
                            <div class="col-12">
                                <button onclick="location.href='http://127.0.0.1:8000/pelanggan/cashless';" type="button"
                                    id="btn-cashless"
                                    class="btn-pembayaran btn btn-secondary btn-lg btn-block border-0"><img
                                        src="{{ asset('images/mobile-pay.png') }}" class="mr-2">Cashless</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script type="text/javascript">
        textarea = document.querySelector("#catatan");
        textarea.addEventListener('input', autoResize, false);

        function autoResize() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        }
    </script>
@endpush
