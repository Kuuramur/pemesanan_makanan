@extends('layouts.main')

@push('css')
<link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')
<div class="container-fluid no-padding">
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
                <p class="item-text-subPesanan">Es Teh Mani</p>
                <small class="item-text-subPesanan">IDR 5.000</small>
            </div>
        </div>
    </div>
    <div class="label-menu d-flex justify-content-end">
        Total: IDR 17.000
    </div>
    <hr style="margin-top: 61px;">
    <div class="row">
        <div class="col">
            <div class="label-menu">
                <p class="mt-3">Pilih Metode Pembayaran Cashless</p>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col d-flex justify-content-center">
            <div class="kotak-logo" style="border-color: #F44336;">
                <img src="{{ asset('images/shopeepay.png') }}">
            </div>
            <div class="kotak-logo" style="border-color: #4B2489;">
                <img src="{{ asset('images/ovo.png') }}" style="width: 44px;
                height: 14px;
                flex-shrink: 0;">
            </div>
            <div class="kotak-logo" style="border-color: #02AED6;">
            <img src="{{ asset('images/gopay.png') }}" style="width: 60.347px;
                height: 13.312px;
                flex-shrink: 0;">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="qr col d-flex-inline justify-content-center">
            <span style="margin-top:49.3px;">Atau Scan QRIS</span>
            <img src="{{ asset('images/QR.png') }}" alt="">
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush