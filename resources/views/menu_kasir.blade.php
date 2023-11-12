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
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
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
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieGorengSpecial">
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
                                            <div class="d-flex flex-column btn-tambah mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Goreng Special"
                                                        data-menu-harga="IDR 12.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan" style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus"></i>
                                                        <small class="mx-2">2</small>
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieGoreng">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Goreng</h5>
                                                    <p>Indomie Goreng dengan toping bawang goreng</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 8.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Goreng" data-menu-harga="IDR 8.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan" style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus"></i>
                                                        <small class="mx-2">2</small>
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieSotoSpecial">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Soto Special</h5>
                                                    <p>Indomie Soto dengan toping bawang goreng, sosis, bakso dan
                                                        telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 10.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Soto Special" data-menu-harga="IDR 10.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan" style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus"></i>
                                                        <small class="mx-2">2</small>
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3 p-2">
                                        <div class="card py-3 px-4 px-md-3" data-menu-id="IndomieSoto">
                                            <div class="d-flex flex-row justify-content-around">
                                                <div class="img">
                                                    <img src="{{ asset('images/e9f69d816ed8051c6004f6ae387ea466.png') }}"
                                                        alt="" srcset="">
                                                </div>
                                                <div class="label-content pl-3 pl-md-2">
                                                    <h5>Indomie Soto</h5>
                                                    <p>Indomie Soto dengan toping telur</p>
                                                </div>
                                                <div class="harga">
                                                    <h5>IDR 7.000</h5>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column btn-tambah mt-auto">
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-3"
                                                        data-menu-nama="Indomie Soto" data-menu-harga="IDR 7.000"
                                                        id="buttonTambahmenuId">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row btn-catatan" style="display:none !important;">
                                                <div>
                                                    <button class="content-add pb-1 pt-1 px-3">Catatan</button>
                                                </div>
                                                <div class="ml-auto">
                                                    <button class="content-add pb-1 pt-1 px-2">
                                                        <i class="fas fa-minus"></i>
                                                        <small class="mx-2">2</small>
                                                        <i class="fas fa-plus"></i>
                                                    </button>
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tambahkan elemen berikut di tempat yang sesuai dalam halaman Anda -->
                    <div class="total-pesanan d-flex justify-content-center mb-2 pt-5 mr-3">
                        <button class="px-5 py-2" id="total-pesanan" style="display:none;">
                            <p class="mt-1 mx-5 mb-1" id="total-item">1 ITEM : 12.000</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script defer>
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
        // Inisialisasi objek pesanan
        let pesanan = {};

        // Fungsi untuk menampilkan atau menyembunyikan button totalItem
        function toggleTotalItemButton() {
            const totalPesananButton = document.querySelector('#total-pesanan');
            if (Object.keys(pesanan).length > 0) {
                totalPesananButton.style.display = 'block';
            } else {
                totalPesananButton.style.display = 'none';
            }
        }

        // Fungsi untuk memuat pesanan dari localStorage
        function loadPesanan() {
            const pesananString = localStorage.getItem('pesanan');
            if (pesananString) {
                pesanan = JSON.parse(pesananString);
                updatePesananInfo();
                toggleTotalItemButton();
            }
        }

        // Fungsi untuk menyimpan pesanan ke localStorage
        function savePesanan() {
            localStorage.setItem('pesanan', JSON.stringify(pesanan));
            toggleTotalItemButton();
        }

        // Memuat pesanan saat halaman dimuat
        document.addEventListener("DOMContentLoaded", function() {
            loadPesanan();
        });

        // Fungsi untuk memperbarui informasi pesanan
        function updatePesananInfo() {
            const totalItemElement = document.querySelector('#total-item');

            // Menghitung total item dan total harga dari pesanan
            let totalItem = 0;
            let totalHarga = 0;

            for (const meja in pesanan) {
                for (const menuId in pesanan[meja].menu) {
                    totalItem += pesanan[meja].menu[menuId].jumlah;
                    totalHarga += pesanan[meja].menu[menuId].jumlah * pesanan[meja].menu[menuId].harga;
                }
            }

            // Perbarui tampilan elemen total item dan total harga
            totalItemElement.innerText = totalItem + " ITEM : " + totalHarga.toLocaleString();

            // Simpan pesanan ke localStorage
            savePesanan();
        }

        // Fungsi untuk menambahkan menu ke pesanan
        function tambahMenu(menuId, menuNama, menuHarga, pemesan, meja) {
            // Mengecek apakah pesanan untuk meja tersebut sudah ada
            if (!pesanan[meja]) {
                // Jika belum, inisialisasi pesanan dengan format yang diinginkan
                pesanan[meja] = {
                    pemesan: pemesan,
                    menu: {}
                };
            }

            // Mengecek apakah menu sudah ada di pesanan untuk meja tersebut
            if (!pesanan[meja].menu[menuId]) {
                // Jika belum, inisialisasi menu dengan format yang diinginkan
                pesanan[meja].menu[menuId] = {
                    nama: menuNama,
                    harga: menuHarga,
                    jumlah: 1
                };
            } else {
                // Jika sudah ada, tingkatkan jumlahnya
                pesanan[meja].menu[menuId].jumlah += 1;
            }

            // Perbarui informasi pesanan
            updatePesananInfo();
        }

        // Fungsi untuk mengurangkan jumlah menu dalam pesanan
        function kurangMenu(id) {
            // Mengecek apakah menu sudah ada di pesanan
            if (pesanan[id].menu.menuId == id) {
                pesanan[id].menu.jumlah -= 1;

                // Hapus menu jika jumlahnya kurang dari atau sama dengan 0
                if (pesanan[id].menu.jumlah <= 0) {
                    delete pesanan[id];
                }
            }

            // Perbarui informasi pesanan
            updatePesananInfo();
        }

        // Event listener untuk button tambah
        document.addEventListener("click", function(event) {
            if (event.target.classList.contains("content-add")) {
                const menuCard = event.target.closest('.card');
                const menuId = menuCard.getAttribute('data-menu-id');
                const menuNama = menuCard.querySelector('.label-content h5').innerText;
                const menuHargaString = menuCard.querySelector('.harga h5').innerText.replace('IDR ', '')
                    .replace(
                        '.', '');
                const namaPemesan = document.querySelector('.modal-input').value;
                const namaMeja = document.getElementById('meja-id').innerText;
                const menuHarga = parseInt(menuHargaString);

                // Panggil fungsi tambahMenu
                tambahMenu(menuId, menuNama, menuHarga, namaPemesan, namaMeja);
            }
        });

        // Event listener untuk button kurang
        document.addEventListener("click", function(event) {
            if (event.target.classList.contains("content-add") && event.target.innerHTML.includes("Minus")) {
                const menuCard = event.target.closest('.card');
                const menuId = menuCard.getAttribute('data-menu-id');

                // Panggil fungsi kurangMenu
                kurangMenu(menuId);
            }
        });
    </script>
@endpush
