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
@endsection

@push('js')
    <script>
        // autofocus saat modal dibuka
        $('body').on('shown.bs.modal', '#menuModal', function() {
            $('input:visible:enabled:first', this).focus();
            var myBookId = $(this).data('id');
            $("#meja").val(myBookId);
        })

        // set nama meja pada content modal
        $("#menuModal1").click(function() {
            var id = $(this).data('id');
            console.log(id);
            var str = "Meja : " + id
            $("#meja").html(str);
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
