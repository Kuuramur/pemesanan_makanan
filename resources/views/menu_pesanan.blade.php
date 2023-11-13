@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_pesanan.css') }}">
@endpush

@section('content')
    <p class="pb-5">Daftar Pesanan</p>

    <div class="container-fluid no-padding">
        <div class="row mb-5">
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-pesanan" id="meja-id">Meja 2 A</p>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Goreng</p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Goreng </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-end px-1">
                        <p class="item-text-subPesanan font-weight-bold">Total: IDR 24.000</p>
                    </div>
                    <button class="content-btn mt-5" id="selesaiModal1" type="button" data-id="Meja 1 A"
                        data-toggle="modal" data-target="#selesaiModal">Selesaikan
                        Pesanan</button>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-pesanan" id="meja-id">Meja 1 A</p>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Nasi Goreng</p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Nasi Goreng </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-end px-1">
                        <p class="item-text-subPesanan font-weight-bold">Total: IDR 24.000</p>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Selesaikan Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white rounded-lg pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-pesanan" id="meja-id">Meja 3 C</p>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Burung Goreng</p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Goreng </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">2x Ayam Geprek </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Mie Goreng </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>

                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Goreng </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-end px-1">
                        <p class="item-text-subPesanan font-weight-bold">Total: IDR 24.000</p>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Selesaikan Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="selesaiModal" role="dialog" tabindex="-1" aria-labelledby="selesaiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="selesaiModalLabel">Selesaikan Pesanan?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>

                </div>
                <div class="modal-body">
                    <!-- Tambahkan elemen berikut di tempat yang sesuai dalam halaman Anda -->
                    <div class="container-fluid no-padding">
                        <div class="row mb-3">
                            <div class="col-md-4 font-weight-bold">Meja 2 A</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">1x Ayam Goreng</div>
                            <div class="col-md-4 ml-auto">IDR 12.000</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn" style="background-color: #066243; color:white;">Selesaikan
                        Pesanan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // autofocus saat modal dibuka
        $('body').on('shown.bs.modal', '#selesaiModal', function() {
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
