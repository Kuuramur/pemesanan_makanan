@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')
    <div class="container-fluid no-padding">
        <div class="row">
            <div class="col">
                <div class="label-menu">
                    <p class="mt-3">11/7/2023</p>
                </div>
                <div class="label-menu d-flex justify-content-between">
                    <p class="mt-0">20.23 WIB</p>
                    <p class="mt-0">3A</p>
                </div>
            </div>
        </div>
        <hr class="mt-0">
        <div class="row">
            <div class="col">
                <div class="label-menu">
                    <p class="mt-3">Ringkasan</p>
                </div>
            </div>
        </div>
        <div class="row mt-0">
            <div class="col">
                <div class="d-flex justify-content-between ">
                    <p class="item-text-subPesanan">1x Burung Goreng</p>
                    <small class="item-text-subPesanan">IDR 12.000</small>
                </div>
            </div>
        </div>
        <div class="row mt-0">
            <div class="col">
                <div class="d-flex justify-content-between ">
                    <p class="item-text-subPesanan">Es Teh Manis</p>
                    <small class="item-text-subPesanan">IDR 5.000</small>
                </div>
            </div>
        </div>
        <div class="label-menu d-flex justify-content-end">
            Total: IDR 17.000
        </div>
        <hr style="margin-top: 61px;">

        <div class=" d-flex justify-content-end">
            Total: IDR 17.000
        </div>
        <div class="d-flex justify-content-end mt-1">
            Bayar (QRIS): IDR 17.000
        </div>
        <div class="total-pesanan d-flex justify-content-center mb-2 pt-3">
            <button type="button" class="btn metode-pembayaran" style="width: 50%; background-color:#D9D9D9;"
                data-toggle="modal" data-target="#metodePembayaranModal">
                <a class="text-decoration-none" style=" color:#5E5E5E;" href="menu_utama">Kembali</a>
            </button>
            <button type="button" class="btn metode-pembayaran" style="width: 50%;" data-toggle="modal"
                data-target="#metodePembayaranModal">Unduh</button>

        </div>
    </div>
@endsection

@push('js')
@endpush
