@extends('layouts.main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/menu_pesanan.css') }}">
@endpush

@section('content')
    <p class="pb-5">Daftar Pesanan</p>

    <div class="container-fluid no-padding">
        <div class="row mb-5">
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1 mb-3">
                        <p class="item-text-pesanan font-weight-bold" id="meja-id">Meja 2 A</p>
                        <small class="item-info">Online</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Goreng</p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Ayam Gepuk </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-end px-1">
                        <p class="item-text-subPesanan font-weight-bold mt-3">Total: IDR 24.000</p>
                    </div>
                    <small class="item-info d-flex justify-content-end" style="color: red;">Belum Bayar</small>
                    <div class="d-flex justify-content-end "><button class="content-btn mt-5" id="selesaiModal1"
                            type="button" data-id="Meja 1 A" data-toggle="modal" data-target="#selesaiModal">Selesaikan
                            Pesanan</button></div>

                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1 mb-3">
                        <p class="item-text-pesanan font-weight-bold" id="meja-id">Meja 1 A</p>
                        <small class="item-info-2" style="color: black;"> Offline</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Nasi Goreng</p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-between px-1">
                        <p class="item-text-subPesanan">1x Nasi Rames </p>
                        <small class="item-text-subPesanan">IDR 12.000</small>
                    </div>
                    <div class="d-flex justify-content-end px-1">
                        <p class="item-text-subPesanan font-weight-bold mt-3">Total: IDR 24.000</p>
                    </div>
                    <small class="item-info d-flex justify-content-end" style="color: green;">Sudah Bayar</small>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Selesaikan Pesanan</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3 col-lg-4 p-0 m-0 mb-4">
                <div class="content-item bg-white pt-4 px-4 pb-3 mx-2 mr-3">
                    <div class="d-flex justify-content-between px-1 mb-3">
                        <p class="item-text-pesanan font-weight-bold" id="meja-id">Meja 3 C</p>
                        <small class="item-info">Tersedia</small>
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
                        <p class="item-text-subPesanan font-weight-bold mt-3">Total: IDR 24.000</p>
                    </div>
                    <small class="item-info d-flex justify-content-end" style="color: green;">Sudah Bayar</small>
                    <div class="d-flex justify-content-end mt-5">
                        <button class="content-btn">Selesaikan Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="selesaiModal" role="dialog" tabindex="-1" aria-labelledby="selesaiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content konten-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="selesaiModalLabel">Selesaikan Pesanan Meja 2 A?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>

                </div>
                <div class="modal-body">
                    <div class="d-flex p-3 flex-column justify-content-center">
                        <div class="table-fixed">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Item</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">QTY</th>
                                    </tr>
                                </thead>
                                <tbody id="data-pesanan">
                                    <tr>
                                        <td>Ayam Goreng</td>
                                        <td>IDR 12.000</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td>Ayam Gepuk</td>
                                        <td>IDR 12.000</td>
                                        <td>1</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="qr-price pt-3 ml-auto font-weight-bold" style="font-size: 20px;">TOTAL IDR 24.000</p>
                        <button class="btn-cetak mx-auto py-2 px-5 mt-5" data-dismiss="modal" onclick="clearStorage()">
                            <p class="mx-2 my-1">SELESAIKAN PESANAN</p>
                        </button>
                    </div>
                </div>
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
