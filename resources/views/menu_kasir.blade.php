@extends('layouts.main')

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
                        <button class="content-btn" id="menuModal1" type="button" data-id="Meja 1 A" data-toggle="modal"
                            data-target="#menuModal">Buat
                            Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 1 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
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
                        <p class="item-text">Meja 2 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 3 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 3 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 4 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 4 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl dialog-modal">
            <div class="modal-content konten-modal">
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
                                            <input class="modal-input" type="text" autofocus>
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
                    <!-- Tambahkan elemen berikut di tempat yang sesuai dalam halaman Anda -->
                    <div class="total-pesanan d-flex justify-content-center mb-2 pt-5 mr-3" style="display: none;">
                        <button class="px-5 py-2">
                            <p class="mt-1 mx-5 mb-1">1 ITEM : 12.000</p>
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
                        <div class="d-flex justify-content-end mr-4">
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
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Item</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">QTY</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nasi Goreng Spesial</td>
                                    <td>IDR 12.000</td>
                                    <td>1</td>
                                </tr>
                            </tbody>
                        </table>
                        <p class="text-center qr-label pt-3">WARUNG PAJERO</p>
                        <img src="{{ asset('images/image 9.png') }}" class="mx-auto">
                        <p class="text-center qr-price pt-3">TOTAL IDR 17.000</p>
                        <button class="btn-cetak mx-auto py-2 px-5">
                            <p class="mx-2 my-1">SELESAI DAN CETAK STRUK</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // autofocus saat modal dibuka
        $('body').on('shown.bs.modal', '#menuModal', function() {
            $('input:visible:enabled:first', this).focus();
            var myBookId = $(this).data('id');
            $("#meja").val(myBookId);
        })

        let mejaId;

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
                // Mengecek apakah pesanan untuk meja tersebut sudah ada
                if (pesanan[mejaId]) {
                    // Menampilkan informasi pesanan
                    let pesananTersimpan = document.querySelector('.pesanan');
                    let hargaTotal = document.querySelector('.harga-total');
                    let pemesan = document.querySelector('#pemesan');

                    pemesan.innerHTML = pesanan[mejaId].pemesan;

                    pesananTersimpan.innerHTML = "";

                    let totalHarga = 0;
                    // Menampilkan detail menu
                    for (const menuId in pesanan[mejaId].menu) {
                        const menu = pesanan[mejaId].menu[menuId];
                        let harga = parseInt(menu.harga);
                        pesananTersimpan.innerHTML += `<div class='d-flex justify-content-between pr-4'>
                                <p class='mt-3 mb-0 menu-pesanan'>${menu.jumlah}x ${menu.nama}</p>
                                <p class='mt-3 mb-0 harga-pesanan'>IDR ${harga}</p>
                            </div>`;
                        totalHarga = totalHarga + harga;
                        hargaTotal.innerHTML = "Total : " + totalHarga;
                    }
                }
            } else if (action.includes('cashless')) {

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
        document.addEventListener("DOMContentLoaded", function() {
            const contentAddButtons = document.querySelectorAll(".content-add");

            contentAddButtons.forEach((button) => {
                button.addEventListener("click", function() {
                    // Ambil informasi menu dari elemen terkait
                    const menuInfo = this.closest(".card").querySelector(".label-content h5")
                        .innerText;
                    const harga = this.closest(".card").querySelector(".harga h5").innerText;

                    // Buat objek data yang ingin Anda simpan
                    const data = {
                        menu: menuInfo,
                        harga: harga,
                    };

                    // Dapatkan data yang sudah ada di dalam browser storage
                    const existingData = JSON.parse(localStorage.getItem("pesanan")) || [];

                    // Tambahkan data baru ke dalam array
                    existingData.push(data);

                    // Simpan kembali data ke dalam browser storage
                    localStorage.setItem("pesanan", JSON.stringify(existingData));

                    // Tampilkan pesan sukses atau lakukan tindakan lain yang diinginkan
                    alert("Menu ditambahkan ke pesanan!");

                    // Contoh lain: Update tampilan jumlah pesanan di header atau sidebar
                    // const jumlahPesanan = existingData.length;
                    // document.getElementById("jumlah-pesanan").innerText = jumlahPesanan;
                });
            });
        });
    </script>
@endpush
