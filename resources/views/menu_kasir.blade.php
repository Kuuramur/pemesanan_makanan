@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_kasir.css') }}">
@endpush

@include('layouts.components.alert')

@section('content')
    <p class="pb-5">Daftar Meja</p>

    <div class="container-fluid no-padding">
        <div class="row mb-5">
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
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
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3 flex">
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
    <div class="modal fade" id="menuModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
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
                                    <img src="{{ asset('images/close-circle.svg') }}" class="btn-close ml-2"
                                        data-dismiss="modal">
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
                            <h3 class="py-2 pl-2">Mi Goreng</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieGorengRendang"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Goreng Rendang</h5>
                                                    <p>Mie goreng yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 10.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieGorengRendang mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Goreng Rendang" data-menu-harga="IDR 10.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieGorengRendang mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieGorengRendang"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieGorengOriginal"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Goreng Original</h5>
                                                    <p>Mie goreng yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieGorengOriginal mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Goreng Original" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieGorengOriginal mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieGorengOriginal"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieGorengOriginalJumbo"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Goreng Original Jumbo</h5>
                                                    <p>Mie goreng yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 12.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieGorengOriginalJumbo mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Goreng Original Jumbo"
                                                        data-menu-harga="IDR 12.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieGorengOriginalJumbo mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieGorengOriginalJumbo"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="py-2 pl-2 pt-3">Mi Rebus</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieRebusSoto" id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Rebus Soto</h5>
                                                    <p>Mie rebus yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieRebusSoto mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Rebus Soto" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieRebusSoto mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieRebusSoto"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieRebusKariAyam"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Rebus Kari Ayam</h5>
                                                    <p>Mie rebus yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieRebusKariAyam mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Rebus Kari Ayam" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieRebusKariAyam mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieRebusKariAyam"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieRebusAyamBawang"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Rebus Ayam Bawang</h5>
                                                    <p>Mie rebus yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieRebusAyamBawang mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Rebus Ayam Bawang" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieRebusAyamBawang mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieRebusAyamBawang"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="MieRebusAyamSpesial"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Mie Rebus Ayam Spesial</h5>
                                                    <p>Mie rebus yang memilik berbagai macam varian rasa dan topping
                                                        tambahan </p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-MieRebusAyamSpesial mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Mie Rebus Ayam Spesial"
                                                        data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-MieRebusAyamSpesial mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-MieRebusAyamSpesial"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="py-2 pl-2 pt-3">Nasi Goreng</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="NasiGorengOriginal"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Nasi Goreng Original</h5>
                                                    <p>Nasi Goreng yang terbuat dari rempah-rempah pilihan yang memiliki
                                                        beberapa varian seperti Nasi Goreng Seafood, Nasi Goreng Ayam, dan
                                                        Nasi Goreng Kambing</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 15.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-NasiGorengOriginal mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Nasi Goreng Original" data-menu-harga="IDR 15.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-NasiGorengOriginal mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-NasiGorengOriginal"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="NasiGorengSeafood"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Nasi Goreng Seafood</h5>
                                                    <p>Nasi Goreng yang terbuat dari rempah-rempah pilihan yang memiliki
                                                        beberapa varian seperti Nasi Goreng Seafood, Nasi Goreng Ayam, dan
                                                        Nasi Goreng Kambing</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 18.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-NasiGorengSeafood mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Nasi Goreng Seafood" data-menu-harga="IDR 18.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-NasiGorengSeafood mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-NasiGorengSeafood"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="NasiGorengAyam" id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Nasi Goreng Ayam</h5>
                                                    <p>Nasi Goreng yang terbuat dari rempah-rempah pilihan yang memiliki
                                                        beberapa varian seperti Nasi Goreng Seafood, Nasi Goreng Ayam, dan
                                                        Nasi Goreng Kambing</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 16.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-NasiGorengAyam mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Nasi Goreng Ayam" data-menu-harga="IDR 16.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-NasiGorengAyam mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-NasiGorengAyam"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="NasiGorengKambing"
                                            id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Nasi Goreng Kambing</h5>
                                                    <p>Nasi Goreng yang terbuat dari rempah-rempah pilihan yang memiliki
                                                        beberapa varian seperti Nasi Goreng Seafood, Nasi Goreng Ayam, dan
                                                        Nasi Goreng Kambing</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 18.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-NasiGorengKambing mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Nasi Goreng Kambing" data-menu-harga="IDR 16.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-NasiGorengKambing mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-NasiGorengKambing"></small>
                                                        <i class="fas fa-plus plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="py-2 pl-2 pt-3">Cireng</h3>
                            <div class="container-fluid no-padding">
                                <div class="row">
                                    <div class="col-6 col-xl-4 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="Cireng" id="data-card">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Cireng</h5>
                                                    <p>Cireng original yang memiliki rasa gurih yang bikin nagih</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 5.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah-Cireng mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3" data-menu-nama="Cireng"
                                                        data-menu-harga="IDR 5.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan-Cireng mt-auto"
                                                style="display:none !important;">
                                                <div class="ml-auto">
                                                    <button class="content-edit pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus minus"></i>
                                                        <small class="mx-2 qty-Cireng"></small>
                                                        <i class="fas fa-plus plus"></i>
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
                    <div class="total-pesanan d-flex justify-content-center mb-2 pt-3 mr-3">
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
                                <b id="tgl"></b>
                            </div>
                        </div>
                        <div class="right-side ml-auto">
                            <div class="pemesan">
                                <p class="mb-1">Nama</p>
                                <b id="pemesan"></b>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex px-5 pt-4">
                        <div class="left-side">
                            <div class="info">
                                <p class="mb-1">Jam Pemesanan</p>
                                <b id="time"></b>
                            </div>
                        </div>
                        <div class="right-side ml-auto">
                            <div class="pemesan">
                                <p class="mb-1">Nomor Meja</p>
                                <b id="mejaPesanan"></b>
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
                    <div class="pt-3 mt-auto mb-2">
                        <div class="d-flex justify-content-center label-pilih-metode pt-2">
                            <p>Pilih Metode Pembayaran</p>
                        </div>
                        <div class="d-flex justify-content-center pilih-metode">
                            <button class="mx-4" type="button" data-toggle="modal" data-target="#tunaiModal"><img
                                    src="{{ asset('images/money.png') }}" class="py-3">Tunai</button>
                            <button class="mx-4" type="button" data-toggle="modal" data-target="#cashlessModal"><img
                                    src="{{ asset('images/mobile-pay.png') }}" class="py-3">Cashless</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Method Pembayaran Tunai Modal --}}
    <div class="modal fade" id="tunaiModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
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
                                <tbody id="data-pesanan-tunai">
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex pt-5 justify-content-between">
                            <b class="tunai-label pl-2 pt-1">Total</b>
                            <p class="tunai-price pt-1"></p>
                        </div>
                        <div class="d-flex pt-2 justify-content-between">
                            <b class="tunai-label pl-2 pt-2">Payment</b>
                            <input type="number" class="input-tunai ml-2 px-3 py-1">
                        </div>
                        <div class="d-flex pt-3 pb-4 justify-content-between">
                            <b class="tunai-label pl-2 pt-1">Change</b>
                            <p class="tunai-change pt-1"></p>
                        </div>
                        <div class="mx-auto mt-auto">
                            <button class="btn-cetak mx-auto py-2 px-2 px-xl-5 mt-5" onclick="clearStorage('tunai')">
                                <p class="mx-2 my-1">SELESAI DAN CETAK STRUK</p>
                            </button>
                            <label class="tunai-cancel mt-5" data-dismiss="modal"><u>Cancel</u></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Method Pembayaran Cashless Modal --}}
    <div class="modal fade" id="cashlessModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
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
                                <tbody id="data-pesanan-cashless">
                                </tbody>
                            </table>
                        </div>
                        <p class="text-center qr-label pt-3">WARUNG PAJERO</p>
                        <img src="{{ asset('images/image 9.png') }}" class="mx-auto">
                        <p class="text-center qr-price pt-3"></p>
                        <div class="mx-auto mt-auto">
                            <button class="btn-cetak mx-auto py-2 px-2 px-xl-5" onclick="clearStorage('cashless')">
                                <p class="mx-2 my-1">SELESAI DAN CETAK STRUK</p>
                            </button>
                            <label class="cashless-cancel" data-dismiss="modal"><u>Cancel</u></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script defer>
        showAlert();
        // Inisialisasi objek pesanan
        let pesanan = {};
        let mejaId;
        let namaPemesan = "";

        $('body').on('hidden.bs.modal', '.modal', function() {
            $(this).removeData('bs.modal');
        });
        // autofocus saat modal menu dibuka
        $('body').on('shown.bs.modal', '#menuModal', function() {
            $('input:visible:enabled:first', this).focus();
            var mejaId = $(this).data('meja-id');
            $("#meja").val("Meja : " + mejaId);
            document.querySelector(".modal-input").value = "";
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

        function clearStorage(tipe) {
            try {
                localStorage.setItem(`riwayat_pesanan_${mejaId}`, JSON.stringify(pesanan));
                localStorage.removeItem(`pesanan_${mejaId}`);
                $("#menuModal").modal('hide');
                $("#methodModal").modal('hide');
                $("#cashlessModal").modal('hide');
                showAlert();
            } catch (err) {
                console.log(err.message);
            }
        }

        // modal Method
        $('body').on('shown.bs.modal', '#methodModal', function() {
            let date = new Date();
            document.querySelector('#tgl').innerHTML = date.getDate().toLocaleString('id-ID') + '/' + date
                .getMonth().toLocaleString('id-ID') + '/' + date
                .getFullYear();
            document.querySelector('#time').innerHTML = date.getHours().toLocaleString('id-ID') + ':' + date
                .getMinutes().toLocaleString('id-ID') + " WIB";
            document.querySelector('#mejaPesanan').innerHTML = mejaId.replace("Meja ", "");
            tampilkanInformasiPesananTersimpan('method')
        });

        // modal cashless
        $('body').on('shown.bs.modal', '#cashlessModal', function() {
            tampilkanInformasiPesananTersimpan('cashless');
        });

        // modal tunai
        $('body').on('shown.bs.modal', '#tunaiModal', function() {
            document.querySelector('.tunai-change').innerHTML = "";
            document.querySelector('.input-tunai').value = "";

            $('input:visible:enabled:first', this).focus();
            tampilkanInformasiPesananTersimpan('tunai');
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

                    pemesan.innerHTML = namaPemesan;

                    pesananTersimpan.innerHTML = "";
                    hargaTotal.innerHTML = "";

                    // Menampilkan detail menu
                    for (const menuId in pesanan[mejaId].menu) {
                        pesanan[mejaId].pemesan = namaPemesan;
                        savePesanan();
                        const menu = pesanan[mejaId].menu[menuId];
                        let harga = parseInt(menu.harga);
                        let price = harga * menu.jumlah;
                        pesananTersimpan.innerHTML += `<div class='d-flex justify-content-between pr-2'>
                                <p class='mt-3 mb-0 menu-pesanan'>${menu.jumlah}x ${menu.nama}</p>
                                <p class='mt-3 mb-0 harga-pesanan'>IDR ${price.toLocaleString(['ban', 'id'])}</p>
                            </div>`;
                        totalHarga = totalHarga + price;
                        hargaTotal.innerHTML = "Total : " + totalHarga.toLocaleString(['ban', 'id']);
                    }
                }
            } else if (action.includes('cashless')) {
                let totalHarga = 0;
                let qrPrice = document.querySelector('.qr-price');
                let dataPesanan = document.querySelector('#data-pesanan-cashless');

                dataPesanan.innerHTML = "";

                // Menampilkan detail menu
                for (const menuId in pesanan[mejaId].menu) {
                    const menu = pesanan[mejaId].menu[menuId];
                    let harga = parseInt(menu.harga);
                    let price = harga * menu.jumlah;
                    dataPesanan.innerHTML += `<tr>
                                    <td>${menu.nama}</td>
                                    <td>IDR ${price.toLocaleString(['ban', 'id'])}</td>
                                    <td>${menu.jumlah}</td>
                                </tr>`;
                    totalHarga = totalHarga + price;
                    qrPrice.innerHTML = "TOTAL IDR " + totalHarga.toLocaleString(['ban', 'id']);
                }
            } else if (action.includes('tunai')) {
                let totalHarga = 0;
                let tunaiPrice = document.querySelector('.tunai-price');
                let dataPesanan = document.querySelector('#data-pesanan-tunai');
                dataPesanan.innerHTML = "";

                // Menampilkan detail menu
                for (const menuId in pesanan[mejaId].menu) {
                    const menu = pesanan[mejaId].menu[menuId];
                    let harga = parseInt(menu.harga);
                    let price = harga * menu.jumlah;
                    dataPesanan.innerHTML += `<tr>
                                    <td>${menu.nama}</td>
                                    <td>IDR ${price.toLocaleString(['ban', 'id'])}</td>
                                    <td>${menu.jumlah}</td>
                                </tr>`;
                    totalHarga = totalHarga + price;
                    tunaiPrice.innerHTML = "IDR " + totalHarga.toLocaleString(['ban', 'id']);
                }
            }
        }

        function tunaiCalculate() {
            const tunaiPrice = document.querySelector('.tunai-price').innerText.replace('IDR ', '')
                .replace(
                    '.', '');
            const tunai = document.querySelector('.input-tunai').value;
            const tunaiChange = document.querySelector('.tunai-change');
            if (!parseInt(tunai) == 0) {
                tunaiChange.innerText = "IDR " + (parseInt(tunai) - parseInt(tunaiPrice)).toLocaleString(['ban', 'id']);
            } else {
                tunaiChange.innerText = "";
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

            if (event.target.classList.contains("input-tunai")) {
                tunaiCalculate();
            }

            if (event.target.classList.contains("modal-input")) {
                namaPemesan = document.querySelector('.modal-input').value;
                // localStorage.setItem(pesanan, namaPemesan)
                // pesanan[mejaId].pemesan = namaPemesan;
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
                if (pesanan[mejaId].pemesan != "") {
                    document.querySelector(".modal-input").value = pesanan[mejaId].pemesan;
                }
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
            totalItemElement.innerText = totalItem + " ITEM : " + totalHarga.toLocaleString(['ban', 'id']);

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
            // Hapus pesanan jika jumlahnya kurang dari atau sama dengan 0
            if (!Object.keys(pesanan[mejaId].menu).length > 0) {
                try {
                    localStorage.removeItem(`pesanan_${mejaId}`);
                    pesanan = {};
                } catch (error) {
                    console.log(error.message);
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
