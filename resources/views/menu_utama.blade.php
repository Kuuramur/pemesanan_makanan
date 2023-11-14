@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_utama.css') }}">
@endpush

@section('content')
    <div class="container-fluid no-padding">
        <div class="row">
            <div class="col-4 menu-opsi">
                <p class="m-0 py-3 active">Makanan</p>
            </div>
            <div class="col-4 menu-opsi">
                <p class="m-0 py-3">Minuman</p>
            </div>
            <div class="col-4 menu-opsi">
                <p class="m-0 py-3">Tambahan</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="search py-3">
                    <input class="px-3 py-2" type="search" placeholder="cari menu">
                </div>
            </div>
        </div>
        <div class="label-menu">
            <p>Indomie</p>
        </div>
        <div class="row">
            <div class="col-3">
                <div class="img-preview">
                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                </div>
            </div>
            <div class="col-6 p-0">
                <div>
                    <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                    <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur</p>
                </div>
            </div>
            <div class="col-3"></div>
        </div>
    </div>
@endsection

@push('js')
@endpush
