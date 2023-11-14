<aside class="sidebar">
    <div class="header-sidebar pt-5 px-4 mb-5">
        <p>Warung Pajero</p>
    </div>
    <div class="menu-sidebar mx-3">
        <ul>
            <a href="menu_kasir">
                <li class="item-menu {{ request()->is('kasir/menu_kasir') ? 'active-menu' : '' }} mb-2 p-2">Menu Utama
                </li>
            </a>
            <a href="menu_pesanan">
                <li class="item-menu {{ request()->is('kasir/menu_pesanan') ? 'active-menu' : '' }} p-2">Daftar Pesanan
                </li>
            </a>
        </ul>
    </div>
    <div class="mt-auto ml-auto mb-3 px-3">
        <button class="btn-holder">Keluar</button>
    </div>
</aside>
