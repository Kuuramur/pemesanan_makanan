@extends('layouts.main')

@section('content')
    <p class="pb-5">Daftar Meja</p>

    <div class="container-fluid no-padding">
        <div class="row mb-5">
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text">Meja 1 A</p>
                        <small class="item-info">Tersedia</small>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn" type="button" data-toggle="modal" data-target="#menuModal">Buat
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
    <div class="modal fade" id="menuModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
@endsection
