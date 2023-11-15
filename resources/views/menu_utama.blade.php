@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_utama.css') }}">
@endpush

@section('content')
    <div class="container-fluid no-padding">
        <div class="row">
            <div class="img-banner">
                <img src="{{ asset('images/866b73c72fd6da560ccfb94638b2d4d0.png') }}" alt="" srcset="">
            </div>
        </div>
        <div class="row sticky-top">
            <div class="col-4 menu-opsi">
                <p data-target="makanan" class="m-0 py-3 active">Makanan</p>
            </div>
            <div class="col-4 menu-opsi">
                <p data-target="minuman" class="m-0 py-3">Minuman</p>
            </div>
            <div class="col-4 menu-opsi">
                <p data-target="tambahan" class="m-0 py-3">Tambahan</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="search py-3">
                    <input class="px-3 py-2" type="search" placeholder="cari menu">
                </div>
            </div>
        </div>
        <div data-id="makanan">
            <div class="label-menu">
                <p>Indomie</p>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        {{-- <button class="tambah-menu px-3 py-1" type="button">Tambah</button> --}}
                        <button class="edit-menu px-2 pt-1 pb-1">
                            <i class="fas fa-plus plus"></i>
                            <span class="mx-3 qty-Cireng">2</span>
                            <i class="fas fa-minus minus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1">Tambah</button>
                    </div>
                </div>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1">Tambah</button>
                    </div>
                </div>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1">Tambah</button>
                    </div>
                </div>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1">Tambah</button>
                    </div>
                </div>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                            telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1">Tambah</button>
                    </div>
                </div>
            </div>
        </div>
        <div data-id="minuman">
            <div class="label-menu">
                <p>Pop Ice</p>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                            telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1" type="button" data-toggle="modal"
                            data-target="#menuModal">Tambah</button>
                        <button class="edit-menu px-2 pt-1 pb-1" style="display: none;">
                            <i class="fas fa-plus plus"></i>
                            <span class="mx-3 qty-Cireng">1</span>
                            <i class="fas fa-minus minus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div data-id="tambahan">
            <div class="label-menu">
                <p>Cabai</p>
            </div>
            <div class="row mb-3 pb-3 pt-1 menu-item">
                <div class="col-3">
                    <div class="img-preview">
                        <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div>
                        <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                        <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso dan
                            telur
                        </p>
                    </div>
                </div>
                <div class="col-3">
                    <div>
                        <p class="price">IDR 12.000</p>
                    </div>
                </div>
                <div class="col-12 mt-1">
                    <div class="d-flex justify-content-end">
                        <button class="tambah-menu px-3 py-1" type="button" data-toggle="modal"
                            data-target="#menuModal">Tambah</button>
                        <button class="edit-menu px-2 pt-1 pb-1" style="display: none;">
                            <i class="fas fa-plus plus"></i>
                            <span class="mx-3 qty-Cireng">1</span>
                            <i class="fas fa-minus minus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cart d-flex justify-content-center pb-2 fixed-bottom">
        <button class="py-2 px-5 mt-5"><a class="text-decoration-none text-light" href="keranjang">2
                ITEM : 12.000</a></button>
    </div>

    {{-- Modal Add Menu --}}
    {{-- <div class="modal fade" id="menuModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body pt-0">
                    <div class="d-flex justify-content-center pt-3" data-dismiss="modal">
                        <div class="px-5 py-1 bg-secondary rounded-pill"></div>
                    </div>
                    <div class="row mb-2 pt-4">
                        <div class="col-3">
                            <div class="img-preview">
                                <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}">
                            </div>
                        </div>
                        <div class="col-6 p-0">
                            <div>
                                <p class="label-submenu mb-1 pr-1">Indomie Goreng Spesial</p>
                                <p class="desc-submenu mb-0 pr-1">Indomie Goreng dengan toping bawang goreng, sosis, bakso
                                    dan telur</p>
                            </div>
                        </div>
                        <div class="col-3">
                            <div>
                                <p class="price">IDR 12.000</p>
                            </div>
                        </div>
                        <div class="col-12 mt-1">
                            <div class="d-flex justify-content-end">
                                <button class="edit-menu px-2 pt-1 pb-1">
                                    <i class="fas fa-plus plus"></i>
                                    <span class="mx-3 qty-Cireng">1</span>
                                    <i class="fas fa-minus minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <p class="mb-0 pb-1">Catatan</p>
                            <textarea rows="3" class="mt-1"></textarea>
                        </div>
                        <div class="col-12 mt-1">
                            <div class="d-flex justify-content-end">
                                <button class="edit-menu px-3 py-1">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Initial setup
            showMenu('makanan'); // Show the initial menu

            // Handle menu option click
            $('.menu-opsi p').click(function() {
                var target = $(this).data('target');
                showMenu(target); // Show the selected menu
                $('.menu-opsi p').removeClass('active'); // Remove 'active' class from all menu options
                $(this).addClass('active'); // Add 'active' class to the selected menu option
            });

            function showMenu(menuId) {
                // Hide all menus
                $('[data-id]').hide();

                // Show the selected menu
                $('[data-id="' + menuId + '"]').show();
            }
        });
    </script>
@endpush
