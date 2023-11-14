@extends('layouts.main')

@push('css')
<link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">

@endpush

@section('content')
<div class="container-fluid no-padding">
    <div class="row" style="padding: 70px 0; text-align:center;">
        <div class="col center">
        <img src="{{ asset('images/jempol.png') }}" style="width: 200px; height: 200px;">
        <p class="mt-4" style="font-size: 25px;">Pembayaran Berhasil</p>
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush