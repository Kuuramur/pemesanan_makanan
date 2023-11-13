@extends('layouts.main')

@section('content')
    <p class="pb-5">Daftar Meja</p>

    <div class="container-fluid p-0 m-0">
        <div class="row mb-5">
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 1 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 1 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row  mb-5">
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 2 A</p>
                        <small class="item-info text-danger">Tidak Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn inv text-secondary" disabled>Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 2 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row  mb-5">
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 3 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 3 B</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row  mb-5">
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 4 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Buat Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 p-0 m-0">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2">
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
@endsection
