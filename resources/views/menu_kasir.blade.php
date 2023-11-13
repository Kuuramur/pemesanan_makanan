@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_kasir.css') }}">
@endpush

@section('content')
    <p class="pb-5">Daftar Meja</p>

    <div class="container-fluid no-padding">
        <div class="row mb-5">
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 1 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 1 A" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 1 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 1 B" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 2 A</p>
                        <small class="item-info text-danger">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn inv text-secondary" disabled>Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 2 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 2 B" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 3 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 3 A" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 3 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 3 B" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 4 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 4 A" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text" id="meja-id">Meja 4 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-meja-id="Meja 4 B" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Modal -->
    <div class="modal fade" id="menuModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-6 p-0 pl-1">
                                <div class="mb-3 mb-2 d-flex flex-column">
                                    <p class="mt-3 mb-1 modal-text" id="meja">Meja : </p>
                                    <div class="d-flex flex-row">
                                        <div class="mt-auto mr-1 test">
                                            <p class="modal-text mb-2">Nama : </p>
                                        </div>
                                        <div class="test">
                                            <input class="modal-input" required type="text" autofocus>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-end px-3 pt-4">
                                    <input class="modal-search p-2" type="search" name="" id=""
                                        placeholder="Cari Menu...">
                                </div>
                            </div>
                        </div>
                        <div class="row pt-3">
                            <div class="col-4 text-center modal-menu px-4 px-xl-5">
                                <div data-target="makanan" class="modal-menu-item mx-lg-5 pt-3 pb-2 active-modal-menu">
                                    <label>Makanan</label>
                                </div>
                            </div>
                            <div class="col-4 text-center modal-menu px-4 px-xl-5">
                                <div data-target="minuman" class="modal-menu-item mx-lg-5 pt-3 pb-2">
                                    <label>Minuman</label>
                                </div>
                            </div>
                            <div class="col-4 text-center modal-menu px-4 px-xl-5">
                                <div data-target="tambahan" class="modal-menu-item mx-lg-5 pt-3 pb-2">
                                    <label>Tambahan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wrapper-modal">
                        <div class="content-item menu-section px-4 pt-3 pb-2" data-id="makanan">
                            <h3 class="py-2 pl-2">Indomie</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieGorengSpecial"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Goreng Special</h5>
                                                    <p>Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                                                        telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 12.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-IndomieGorengSpecial mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Goreng Special"
                                                        data-menu-harga="IDR 12.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-IndomieGorengSpecial mt-auto"
                                                style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-IndomieGorengSpecial"></small>
                                                        <i class="fas fa-plus plus plus plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieGoreng" id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Goreng</h5>
                                                    <p>Indomie Goreng dengan toping bawang goreng</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-IndomieGoreng mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Goreng" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-IndomieGoreng mt-auto"
                                                style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-IndomieGoreng"></small>
                                                        <i class="fas fa-plus plus plus plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieSotoSpecial"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Soto Special</h5>
                                                    <p>Indomie Soto dengan toping bawang goreng, sosis, bakso dan
                                                        telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 10.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-IndomieSotoSpecial mt-auto"
                                                id="btn-tambah-IndomieSotoSpecial">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Soto Special" data-menu-harga="IDR 10.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-IndomieSotoSpecial mt-auto"
                                                style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-IndomieSotoSpecial"></small>
                                                        <i class="fas fa-plus plus plus plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieSoto" id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Soto</h5>
                                                    <p>Indomie Soto dengan toping telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 7.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-IndomieSoto mt-auto"
                                                id="btn-tambah-IndomieSoto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Soto" data-menu-harga="IDR 7.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-IndomieSoto mt-auto"
                                                style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus minus"></i>
                                                        <small class="mx-2 qty-IndomieSoto"></small>
                                                        <i class="fas fa-plus plus plus plus plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content-item menu-section px-4 pt-3 pb-2" data-id="minuman" style="display:none;">
                            <h3 class="py-2 pl-2">POP ICE</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Goreng Special</h5>
                                                    <p>Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                                                        telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 12.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3">Tambah</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content-item menu-section px-4 pt-3 pb-2" data-id="tambahan" style="display:none;">
                            <h3 class="py-2 pl-2">Sambal</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Goreng Special</h5>
                                                    <p>Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                                                        telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 12.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3">Tambah</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="total-pesanan d-flex justify-content-center mb-2 pt-5 mr-3">
                        <button class="px-5 py-2" id="total-pesanan" style="display:none;" type="button"
                            data-meja-id="Meja 4 B" data-toggle="modal" data-target="#methodModal">
                            <p class="mt-1 mx-5 mb-1" id="total-item"></p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Method Pembayaran Modal --}}
    <div class="modal fade" id="methodModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body d-flex flex-column">
                    <div class="d-flex px-5 pt-5">
                        <div class="left-side">
                            <div class="info">
                                <p class="mb-1">Tanggal</p>
                                <b id="tgl">11/7/2023</b>
                            </div>
                        </div>
                        <div class="right-side ml-auto">
                            <div class="pemesan">
                                <p class="mb-1">Nama</p>
                                <b id="pemesan">Suparto</b>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex px-5 pt-4">
                        <div class="left-side">
                            <div class="info">
                                <p class="mb-1">Jam Pemesanan</p>
                                <b id="time">11:45 WIB</b>
                            </div>
                        </div>
                        <div class="right-side ml-auto">
                            <div class="pemesan">
                                <p class="mb-1">Nomor Meja</p>
                                <b id="mejaPesanan">1 B</b>
                            </div>
                        </div>
                    </div>
                    <div class="pl-5 pr-4 pt-4">
                        <div class="label-co">
                            <b>Rincian Pemesanan</b>
                        </div>
                        <div class="co">
                            <div class="pesanan">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mr-3">
                            <p class="mt-3 mb-0 harga-total"></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-auto mb-2">
                        <div class="d-flex justify-content-center label-pilih-metode pt-2">
                            <p>Pilih Metode Pembayaran</p>
                        </div>
                        <div class="d-flex justify-content-center pilih-metode">
                            <button class="mx-4" type="button" data-toggle="modal"><img
                                    src="{{ asset('images/money.png') }}" class="py-3">Tunai</button>
                            <button class="mx-4" type="button" data-toggle="modal" data-target="#cashlessModal"><img
                                    src="{{ asset('images/mobile-pay.png') }}" class="py-3">Cashless</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Method Pembayaran Cashless Modal --}}
    <div class="modal fade" id="cashlessModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex p-3 flex-column justify-content-center">
                        <div class="table-fixed">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Item</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">QTY</th>
                                    </tr>
                                </thead>
                                <tbody id="data-pesanan">
                                </tbody>
                            </table>
                        </div>
                        <p class="text-center qr-label pt-3">WARUNG PAJERO</p>
                        <img src="{{ asset('images/image 9.png') }}" class="mx-auto">
                        <p class="text-center qr-price pt-3">TOTAL IDR 17.000</p>
                        <button class="btn-cetak mx-auto py-2 px-5" onclick="clearStorage()">
                            <p class="mx-2 my-1">SELESAI DAN CETAK STRUK</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script defer>
        // Inisialisasi objek pesanan
        let pesanan = {};
        let mejaId;

        // autofocus saat modal menu dibuka
        $('body').on('shown.bs.modal', '#menuModal', function() {
            $('input:visible:enabled:first', this).focus();
            var mejaId = $(this).data('meja-id');
            $("#meja").val("Meja : " + mejaId);
            toggleTotalItemButton();
            loadPesanan();
            loadMenu();
        });

        function loadMenu() {
            console.log(pesanan[mejaId]);
            // Mengecek apakah pesanan untuk meja tersebut sudah ada
            let dataCards = document.querySelectorAll('#data-card');
            for (i = 0; i < dataCards.length; ++i) {
                let dataCardId = dataCards[i].getAttribute('data-menu-id');
                let btnTambah = document.querySelector(`.btn-tambah-${dataCardId}`);
                let btnCatatan = document.querySelector(`.btn-catatan-${dataCardId}`);
                let qtyPesanan = document.querySelector(`.qty-${dataCardId}`);
                btnCatatan.setAttribute('style', 'display:none !important');
                btnTambah.style.display = '';
                qtyPesanan.innerHTML = '';
                if (pesanan[mejaId]) {
                    for (const menuId in pesanan[mejaId].menu) {
                        const menu = menuId;
                        if (menu == dataCardId) {
                            console.log("a" + menu);
                            qtyPesanan.innerHTML = pesanan[mejaId].menu[menuId].jumlah;
                            btnTambah.setAttribute('style', 'display:none !important');
                            btnCatatan.style.display = '';
                        }
                    }
                }
            };
        }

        function clearStorage() {
            try {
                localStorage.removeItem(`pesanan_${mejaId}`);
                $("#menuModal").modal('hide');
                $("#methodModal").modal('hide');
                $("#cashlessModal").modal('hide');
            } catch (err) {
                console.log(err.message);
            }
        }

        // modal Method
        $('body').on('shown.bs.modal', '#methodModal', function() {
            let date = new Date();
            document.querySelector('#tgl').innerHTML = date.getDate() + '/' + date.getMonth() + '/' + date
                .getFullYear();
            document.querySelector('#time').innerHTML = date.getHours() + ' : ' + date.getMinutes();
            document.querySelector('#mejaPesanan').innerHTML = mejaId.replace("Meja ", "");
            tampilkanInformasiPesananTersimpan('method')
        });

        // modal cashless
        $('body').on('shown.bs.modal', '#cashlessModal', function() {
            tampilkanInformasiPesananTersimpan('cashless');
        });

        // Fungsi untuk menampilkan informasi pesanan yang sudah tersimpan
        function tampilkanInformasiPesananTersimpan(action) {

            // Mengecek actoin fungsi dipanggil untuk tampil dimana
            if (action.includes('method')) {
                let totalHarga = 0;

                // Mengecek apakah pesanan untuk meja tersebut sudah ada
                if (pesanan[mejaId]) {
                    // Menampilkan informasi pesanan
                    let pesananTersimpan = document.querySelector('.pesanan');
                    let hargaTotal = document.querySelector('.harga-total');
                    let pemesan = document.querySelector('#pemesan');

                    pemesan.innerHTML = pesanan[mejaId].pemesan;

                    pesananTersimpan.innerHTML = "";
                    hargaTotal.innerHTML = "";

                    // Menampilkan detail menu
                    for (const menuId in pesanan[mejaId].menu) {
                        const menu = pesanan[mejaId].menu[menuId];
                        let harga = parseInt(menu.harga);
                        let price = harga * menu.jumlah;
                        pesananTersimpan.innerHTML += `<div class='d-flex justify-content-between'>
                                <p class='mt-3 mb-0 menu-pesanan'>${menu.jumlah}x ${menu.nama}</p>
                                <p class='mt-3 mb-0 harga-pesanan'>IDR ${price}</p>
                            </div>`;
                        totalHarga = totalHarga + price;
                        hargaTotal.innerHTML = "Total : " + totalHarga;
                    }
                }
            } else if (action.includes('cashless')) {
                let totalHarga = 0;
                let qrPrice = document.querySelector('.qr-price');
                let dataPesanan = document.querySelector('#data-pesanan');

                dataPesanan.innerHTML = "";

                // Menampilkan detail menu
                for (const menuId in pesanan[mejaId].menu) {
                    const menu = pesanan[mejaId].menu[menuId];
                    let harga = parseInt(menu.harga);
                    let price = harga * menu.jumlah;
                    dataPesanan.innerHTML += `<tr>
                                    <td>${menu.nama}</td>
                                    <td>IDR ${price}</td>
                                    <td>${menu.jumlah}</td>
                                </tr>`;
                    totalHarga = totalHarga + price;
                    qrPrice.innerHTML = "TOTAL IDR " + totalHarga;
                }
            }
        }

        // Set nama meja pada modal saat tombol Card diklik
        function loadMeja() {
            $(".content-btn").click(function() {
                mejaId = $(this).data('meja-id');
                console.log(mejaId);
                $("#meja").html("Meja : " + mejaId);
            });
        }

        // Fungsi untuk melakukan pencarian menu berdasarkan nama
        function cariMenu() {
            const inputSearch = document.querySelector('.modal-search');
            const filter = inputSearch.value.toUpperCase();
            const menuItems = document.querySelectorAll('.label-content h5');
            console.log(menuItems);
            menuItems.forEach(function(item) {
                const textValue = item.innerHTML;
                const parentCard = item.closest('.col-6');

                if (textValue.toUpperCase().indexOf(filter) > -1) {
                    // Tampilkan card jika nama menu sesuai dengan kriteria pencarian
                    parentCard.style.display = "";
                } else {
                    // Sembunyikan card jika nama menu tidak sesuai dengan kriteria pencarian
                    parentCard.style.display = "none";
                }
            });
        }

        // Event listener untuk input search
        document.addEventListener("input", function(event) {
            if (event.target.classList.contains("modal-search")) {
                cariMenu();
            }
        });

        // section menu
        document.addEventListener("DOMContentLoaded", function() {
            const modalMenuItems = document.querySelectorAll(".modal-menu-item");
            const menuSection = document.querySelectorAll(".menu-section");

            loadMeja();

            modalMenuItems.forEach((menuItem) => {
                menuItem.addEventListener("click", function(event) {
                    event.preventDefault();

                    // Hapus kelas aktif dari semua modal-menu-item
                    modalMenuItems.forEach((item) => {
                        item.classList.remove("active-modal-menu");
                    });

                    // Tambahkan kelas aktif pada modal-menu-item yang diklik
                    menuItem.classList.add("active-modal-menu");

                    // Ambil id dari modal-menu-item yang diklik
                    const targetId = menuItem.getAttribute("data-target");

                    // Sembunyikan semua content-item
                    menuSection.forEach((item) => {
                        item.style.display = "none";
                        if (targetId == item.getAttribute("data-id")) {
                            item.style.display = "";
                        }
                    });
                });
            });
        });

        // add menu to cart

        // Fungsi untuk menampilkan atau menyembunyikan button totalItem
        function toggleTotalItemButton() {
            const totalPesananButton = document.querySelector('#total-pesanan');
            if (Object.keys(pesanan).length > 0) {
                totalPesananButton.style.display = 'block';
            } else {
                totalPesananButton.style.display = 'none';
            }
        }

        // Fungsi untuk memuat pesanan dari localStorage
        function loadPesanan() {
            console.log(mejaId);
            let namaMeja = mejaId.replace("Meja : ", "");
            let pesananString = localStorage.getItem(`pesanan_${namaMeja}`);

            console.log(pesananString);
            if (pesananString) {
                pesanan = JSON.parse(pesananString);
                updatePesananInfo();
                toggleTotalItemButton();
            } else {
                pesanan = {};
                toggleTotalItemButton();
            }
        }

        // Fungsi untuk menyimpan pesanan ke localStorage
        function savePesanan() {
            const namaMeja = $("#meja").text().replace("Meja : ", "");

            // Menggunakan namaMeja sebagai kunci penyimpanan
            localStorage.setItem(`pesanan_${namaMeja}`, JSON.stringify(pesanan));
            toggleTotalItemButton();
        }

        // Fungsi untuk memperbarui informasi pesanan
        function updatePesananInfo() {
            const totalItemElement = document.querySelector('#total-item');

            // Menghitung total item dan total harga dari pesanan
            let totalItem = 0;
            let totalHarga = 0;

            for (const meja in pesanan) {
                for (const menuId in pesanan[meja].menu) {
                    totalItem += pesanan[meja].menu[menuId].jumlah;
                    totalHarga += pesanan[meja].menu[menuId].jumlah * pesanan[meja].menu[menuId].harga;
                }
            }

            // Perbarui tampilan elemen total item dan total harga
            totalItemElement.innerText = totalItem + " ITEM : " + totalHarga.toLocaleString();

            // Simpan pesanan ke localStorage
            savePesanan();
        }


        // Fungsi untuk menambahkan menu ke pesanan
        function tambahMenu(menuId, menuNama, menuHarga, pemesan) {
            // Mengecek apakah pesanan untuk meja tersebut sudah ada
            if (!pesanan[mejaId]) {
                // Jika belum, inisialisasi pesanan dengan format yang diinginkan
                pesanan[mejaId] = {
                    pemesan: pemesan,
                    menu: {}
                };
            }

            // Mengecek apakah menu sudah ada di pesanan untuk meja tersebut
            if (!pesanan[mejaId].menu[menuId]) {
                // Jika belum, inisialisasi menu dengan format yang diinginkan
                pesanan[mejaId].menu[menuId] = {
                    nama: menuNama,
                    harga: menuHarga,
                    jumlah: 1
                };
            } else {
                // Jika sudah ada, tingkatkan jumlahnya
                pesanan[mejaId].menu[menuId].jumlah += 1;
            }

            loadMenu();
            // Perbarui informasi pesanan
            updatePesananInfo();
        }

        // Fungsi untuk mengurangkan jumlah menu dalam pesanan
        function kurangMenu(menuId) {
            // Mengecek apakah menu sudah ada di pesanan
            if (pesanan[mejaId].menu[menuId]) {
                pesanan[mejaId].menu[menuId].jumlah -= 1;

                // Hapus menu jika jumlahnya kurang dari atau sama dengan 0
                if (pesanan[mejaId].menu[menuId].jumlah <= 0) {
                    delete pesanan[mejaId].menu[menuId];
                }
            }

            loadMenu();
            // Perbarui informasi pesanan
            updatePesananInfo();
        }

        // Event listener untuk button tambah
        document.addEventListener("click", function(event) {
            if (event.target.classList.contains("content-add") || event.target.classList.contains("plus")) {
                const menuCard = event.target.closest('.card');
                const menuId = menuCard.getAttribute('data-menu-id');
                const menuNama = menuCard.querySelector('.label-content h5').innerText;
                const menuHargaString = menuCard.querySelector('.harga h5').innerText.replace('IDR ', '')
                    .replace(
                        '.', '');
                const namaPemesan = document.querySelector('.modal-input').value;
                const menuHarga = parseInt(menuHargaString);

                // Panggil fungsi tambahMenu
                tambahMenu(menuId, menuNama, menuHarga, namaPemesan);
            } else if (event.target.classList.contains("minus")) {
                const menuCard = event.target.closest('.card');
                const menuId = menuCard.getAttribute('data-menu-id');

                // Panggil fungsi kurangMenu
                kurangMenu(menuId);
            }
        });
    </script>
@endpush
