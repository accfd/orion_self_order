<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    body {
        background-color: #f8f9fa;
        color: #231F20;
    }

    .mobile-container {
        background-color: #f8f9fa;
    }

    /* Top Header Section (Storefront area) */
    .top-store-section {
        background-color: #e9ecef;
        padding: 24px 16px;
        position: relative;
        text-align: center;
        border-bottom: 1px solid #dee2e6;
    }

    /* Storefront Building Cartoon Graphic */
    .store-cartoon {
        width: 100px;
        height: auto;
        margin: 0 auto;
        opacity: 0.85;
    }

    /* Top Right Circle Buttons */
    .top-right-actions {
        position: absolute;
        top: 16px;
        right: 16px;
        display: flex;
        gap: 8px;
    }

    .circle-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #231F20;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: background-color 0.2s;
    }

    .circle-action-btn:active {
        background-color: #f1f5f9;
    }

    .circle-action-btn i {
        font-size: 16px;
    }

    /* Info Outlet & Meja Card */
    .outlet-info-card {
        background-color: #ffffff;
        border-radius: 12px;
        padding: 16px;
        margin: -16px 16px 12px 16px;
        position: relative;
        z-index: 10;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        color: inherit;
    }

    .outlet-info-text {
        display: flex;
        flex-direction: column;
    }

    .outlet-info-name {
        font-weight: 700;
        font-size: 15px;
        color: #231F20;
        margin-bottom: 2px;
    }

    .outlet-info-hours {
        font-size: 12px;
        color: #64748b;
    }

    .outlet-info-caret {
        color: #94a3b8;
        font-size: 18px;
    }

    /* Orange Table Number Badge */
    .table-number-badge {
        background-color: #fff1e6;
        border: 1px solid #ffd8be;
        border-radius: 8px;
        color: #ff6b00;
        font-weight: 700;
        font-size: 13px;
        padding: 8px 12px;
        margin: 0 16px 16px 16px;
        text-align: center;
        letter-spacing: 0.5px;
    }

    /* Categories Tabs (Plain uppercase text scrollable) */
    .categories-tabs-wrapper {
        border-bottom: 1px solid #dee2e6;
        background-color: #ffffff;
        position: sticky;
        top: 0;
        z-index: 90;
    }

    .categories-tabs-container {
        overflow-x: auto;
        white-space: nowrap;
        display: flex;
        scrollbar-width: none;
    }

    .categories-tabs-container::-webkit-scrollbar {
        display: none;
    }

    .category-tab {
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        cursor: pointer;
        display: inline-block;
        border-bottom: 3px solid transparent;
        transition: all 0.2s;
        text-transform: uppercase;
    }

    /* Camelcase specifically for favorite category */
    .category-tab[data-category-id="1"] {
        text-transform: none;
    }

    .category-tab.active {
        color: #ff6b00;
        border-bottom-color: #ff6b00;
    }

    /* Main Menu Wrapper */
    .menu-content-wrapper {
        padding: 16px 16px 90px 16px;
    }

    .category-title-header {
        font-size: 15px;
        font-weight: 800;
        color: #231F20;
        margin-bottom: 14px;
        padding-left: 2px;
    }

    /* Horizontal Scroll for Favorites */
    .favorites-horizontal-container {
        overflow-x: auto;
        scrollbar-width: none;
        margin-bottom: 24px;
        padding-bottom: 4px;
    }

    .favorites-horizontal-container::-webkit-scrollbar {
        display: none;
    }

    .favorites-horizontal-wrapper {
        display: flex;
        gap: 12px;
    }

    /* Menu Card Styles */
    .menu-item-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    /* Highlight Card Border when item is in cart */
    .menu-item-card.in-cart {
        border-color: #ff6b00;
        box-shadow: 0 0 0 1px #ff6b00;
    }

    /* Favorites Fixed Width */
    .favorites-horizontal-wrapper .menu-item-card {
        width: 150px;
        flex: 0 0 150px;
    }

    /* Standard Grid 2 Column */
    .menu-grid-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .menu-card-image-box {
        width: 100%;
        height: 110px;
        background-color: #f1f5f9;
        overflow: hidden;
        cursor: pointer;
    }

    .menu-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-card-details {
        padding: 10px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .menu-card-title {
        font-weight: 700;
        font-size: 12.5px;
        color: #231F20;
        margin-bottom: 4px;
        text-transform: uppercase;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 34px;
        line-height: 1.35;
    }

    .menu-card-price {
        font-weight: 700;
        font-size: 13px;
        color: #231F20;
        margin-bottom: 12px;
        margin-top: auto;
    }

    /* Outline Tambah Button */
    .tambah-outline-btn {
        width: 100%;
        background-color: #ffffff;
        border: 1px solid #ff6b00;
        color: #ff6b00;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        padding: 6px 0;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .tambah-outline-btn:active {
        background-color: #fff1e6;
    }

    /* Counter Controls on Menu Card when in-cart */
    .card-qty-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        border: 1px solid #ff6b00;
        border-radius: 8px;
        overflow: hidden;
    }

    .card-qty-btn {
        width: 32px;
        height: 28px;
        background-color: transparent;
        border: none;
        color: #ff6b00;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .card-qty-btn:active {
        background-color: #fff1e6;
    }

    .card-qty-val {
        font-weight: 700;
        font-size: 13px;
        color: #231F20;
    }

    /* Lengkapi makananmu juga (Horizontal recommendations) */
    .recommendations-section {
        background-color: #ffffff;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px;
        margin: 0 -16px 24px -16px;
    }

    .recommendations-title {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 12px;
    }

    .recommendations-scroll {
        overflow-x: auto;
        white-space: nowrap;
        display: flex;
        gap: 12px;
        scrollbar-width: none;
    }

    .recommendations-scroll::-webkit-scrollbar {
        display: none;
    }

    .rec-item-card {
        flex: 0 0 200px;
        width: 200px;
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #e2e8f0;
    }

    .rec-item-img {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        object-fit: cover;
    }

    .rec-item-info {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        overflow: hidden;
    }

    .rec-item-name {
        font-weight: 700;
        font-size: 11px;
        color: #231F20;
        text-transform: uppercase;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rec-item-price {
        font-size: 11px;
        color: #231F20;
        font-weight: 500;
    }

    .rec-add-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid #ff6b00;
        background-color: #ffffff;
        color: #ff6b00;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* Orange Bottom Floating Cart Bar */
    .floating-cart-bar {
        position: fixed;
        bottom: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 480px;
        background-color: #ff4500; /* Solid orange-red */
        color: #ffffff;
        z-index: 1000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 20px;
        transition: bottom 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .floating-cart-bar.active {
        bottom: 0;
    }

    .floating-cart-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .floating-cart-icon-box {
        position: relative;
        font-size: 22px;
        color: #ffffff;
    }

    .floating-cart-badge {
        position: absolute;
        top: -6px;
        right: -8px;
        background-color: #ff4500;
        border: 2px solid #ffffff;
        border-radius: 50%;
        color: #ffffff;
        font-size: 9px;
        font-weight: 800;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-cart-price-box {
        display: flex;
        flex-direction: column;
    }

    .floating-cart-label {
        font-size: 10px;
        opacity: 0.9;
        margin-bottom: -2px;
    }

    .floating-cart-price {
        font-weight: 800;
        font-size: 16px;
    }

    .floating-checkout-btn {
        background-color: transparent;
        border: none;
        color: #ffffff;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        cursor: pointer;
        letter-spacing: 0.5px;
        text-decoration: none;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Top grey area with storefront graphic and circle headers -->
    <div class="top-store-section">
        <!-- Cartoon storefront building -->
        <svg class="store-cartoon" viewBox="0 0 100 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="30" width="60" height="40" fill="#ced4da" rx="2" />
            <rect x="25" y="35" width="50" height="35" fill="#e9ecef" rx="1" />
            <!-- Roof stripes -->
            <path d="M15 30 L85 30 L75 15 L25 15 Z" fill="#6c757d" />
            <path d="M25 15 L35 30 M45 15 L50 30 M65 15 L65 30" stroke="#adb5bd" stroke-width="2" />
            <!-- Door & windows -->
            <rect x="42" y="50" width="16" height="20" fill="#6c757d" />
            <circle cx="54" cy="60" r="1.5" fill="#ffffff" />
            <rect x="28" y="42" width="10" height="10" fill="#adb5bd" />
            <rect x="62" y="42" width="10" height="10" fill="#adb5bd" />
        </svg>

        <!-- Search and Hamburger icons top right -->
        <div class="top-right-actions">
            <div class="circle-action-btn" onclick="toggleSearchBox()">
                <i class="bi bi-search"></i>
            </div>
            <a href="<?= base_url('profile') ?>" class="circle-action-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
    </div>

    <!-- Info Outlet Card -->
    <a href="#" class="outlet-info-card" onclick="openOutletInfoModal(event)">
        <div class="outlet-info-text">
            <span class="outlet-info-name"><?= esc($outlet['nama_outlet']) ?></span>
            <span class="outlet-info-hours">Buka hari ini, 00:00-23:59</span>
        </div>
        <div class="outlet-info-caret">
            <i class="bi bi-chevron-right"></i>
        </div>
    </a>

    <!-- Table Number Header -->
    <div class="table-number-badge">
        <?php if (session()->get('tipe_pesanan') === 'dine_in'): ?>
            Nomor Meja: Dine In - <?= esc(session()->get('nomor_meja')) ?>
        <?php else: ?>
            Nomor Meja: Take Away
        <?php endif; ?>
    </div>

    <!-- Hidden Search Box (Toggles) -->
    <div id="searchContainer" class="px-3 mb-3 d-none">
        <div class="position-relative">
            <input type="text" id="menuSearchInput" class="form-control" placeholder="Cari menu..." style="border-radius: 20px; padding-left: 38px; font-size: 13px;">
            <i class="bi bi-search position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%);"></i>
        </div>
    </div>

    <!-- Sticky Tab Kategori Scrollable -->
    <div class="categories-tabs-wrapper">
        <div class="categories-tabs-container" id="tabsContainer">
            <?php foreach ($kategori as $index => $kat): ?>
                <div class="category-tab <?= $index === 0 ? 'active' : '' ?>" 
                     data-category-id="<?= esc($kat['id_kategori']) ?>"
                     onclick="switchCategory(<?= esc($kat['id_kategori']) ?>, this)">
                    <?= esc($kat['nama_kategori']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Main Menu Content Area -->
    <div class="menu-content-wrapper">
        <?php foreach ($kategori as $index => $kat): ?>
            <?php 
                $idKat = (int)$kat['id_kategori'];
                $items = $menuData[$idKat] ?? [];
            ?>
            <div class="menu-category-block <?= $index === 0 ? '' : 'd-none' ?>" 
                 id="categoryBlock-<?= $idKat ?>" 
                 data-block-category-id="<?= $idKat ?>">
                
                <h2 class="category-title-header"><?= esc($kat['nama_kategori']) ?></h2>

                <?php if (empty($items)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-1 mb-2 d-block"></i>
                        Menu tidak tersedia.
                    </div>
                <?php else: ?>
                    
                    <?php if ($idKat === 1): // Favorit banyak orang: Horizontal Scroll ?>
                        <div class="favorites-horizontal-container">
                            <div class="favorites-horizontal-wrapper">
                                <?php foreach ($items as $item): ?>
                                    <?php 
                                        $isPaket = isset($item['id_paket']);
                                        $idMenu = $isPaket ? $item['id_paket'] : $item['id_item'];
                                        $tipeMenu = $isPaket ? 'paket' : 'item';
                                        $namaMenu = $isPaket ? $item['nama_paket'] : $item['nama_item'];
                                        
                                        // Cari apakah item ini sudah ada di keranjang untuk mengganti tombol
                                        $inCartQty = 0;
                                        $cartKey = '';
                                        foreach ($cart as $cartItem) {
                                            if ($cartItem['id'] == $idMenu && $cartItem['tipe'] == $tipeMenu) {
                                                $inCartQty = $cartItem['qty'];
                                                $cartKey = $cartItem['key'];
                                                break;
                                            }
                                        }
                                    ?>
                                    <div class="menu-item-card <?= $inCartQty > 0 ? 'in-cart' : '' ?>" data-menu-name="<?= strtolower(esc($namaMenu)) ?>">
                                        <div class="menu-card-image-box" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">
                                            <img src="<?= esc($item['gambar_url']) ?>" alt="<?= esc($namaMenu) ?>" class="menu-card-img" loading="lazy">
                                        </div>
                                        <div class="menu-card-details">
                                            <div class="menu-card-title" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">
                                                <?= esc($namaMenu) ?>
                                            </div>
                                            <div class="menu-card-price">
                                                Rp<?= number_format($item['harga'], 0, ',', '.') ?>
                                            </div>
                                            
                                            <!-- Tombol Custom Outline atau Counter Qty -->
                                            <?php if ($inCartQty > 0): ?>
                                                <div class="card-qty-controls">
                                                    <button class="card-qty-btn" onclick="updateCardQty('<?= $cartKey ?>', 'minus')">-</button>
                                                    <span class="card-qty-val"><?= $inCartQty ?></span>
                                                    <button class="card-qty-btn" onclick="updateCardQty('<?= $cartKey ?>', 'plus')">+</button>
                                                </div>
                                            <?php else: ?>
                                                <button class="tambah-outline-btn" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">Tambah</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Lengkapi makananmu juga (Rekomendasi di bawah favorit) -->
                        <div class="recommendations-section">
                            <div class="recommendations-title">Lengkapi makananmu juga</div>
                            <div class="recommendations-scroll">
                                <div class="rec-item-card">
                                    <img src="https://images.unsplash.com/photo-1607532941433-304659e8198a?auto=format&fit=crop&q=80&w=100" class="rec-item-img">
                                    <div class="rec-item-info">
                                        <span class="rec-item-name">UDANG KEJU</span>
                                        <span class="rec-item-price">Rp10.455</span>
                                    </div>
                                    <div class="rec-add-btn" onclick="goToDetail(3, 'item')">
                                        <i class="bi bi-plus-lg"></i>
                                    </div>
                                </div>
                                <div class="rec-item-card">
                                    <img src="https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=100" class="rec-item-img">
                                    <div class="rec-item-info">
                                        <span class="rec-item-name">MIE GACOAN LV 1</span>
                                        <span class="rec-item-price">Rp11.363</span>
                                    </div>
                                    <div class="rec-add-btn" onclick="goToDetail(17, 'item')">
                                        <i class="bi bi-plus-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php else: // Kategori normal: Grid 2 Kolom ?>
                        <div class="menu-grid-container">
                            <?php foreach ($items as $item): ?>
                                <?php 
                                    $isPaket = isset($item['id_paket']);
                                    $idMenu = $isPaket ? $item['id_paket'] : $item['id_item'];
                                    $tipeMenu = $isPaket ? 'paket' : 'item';
                                    $namaMenu = $isPaket ? $item['nama_paket'] : $item['nama_item'];
                                    
                                    // Cari kuantitas di keranjang
                                    $inCartQty = 0;
                                    $cartKey = '';
                                    foreach ($cart as $cartItem) {
                                        if ($cartItem['id'] == $idMenu && $cartItem['tipe'] == $tipeMenu) {
                                            $inCartQty = $cartItem['qty'];
                                            $cartKey = $cartItem['key'];
                                            break;
                                        }
                                    }
                                ?>
                                <div class="menu-item-card <?= $inCartQty > 0 ? 'in-cart' : '' ?>" data-menu-name="<?= strtolower(esc($namaMenu)) ?>">
                                    <div class="menu-card-image-box" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">
                                        <img src="<?= esc($item['gambar_url']) ?>" alt="<?= esc($namaMenu) ?>" class="menu-card-img" loading="lazy">
                                    </div>
                                    <div class="menu-card-details">
                                        <div class="menu-card-title" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">
                                            <?= esc($namaMenu) ?>
                                        </div>
                                        <div class="menu-card-price">
                                            Rp<?= number_format($item['harga'], 0, ',', '.') ?>
                                        </div>
                                        
                                        <!-- Tombol Custom Outline atau Counter Qty -->
                                        <?php if ($inCartQty > 0): ?>
                                            <div class="card-qty-controls">
                                                <button class="card-qty-btn" onclick="updateCardQty('<?= $cartKey ?>', 'minus')">-</button>
                                                <span class="card-qty-val"><?= $inCartQty ?></span>
                                                <button class="card-qty-btn" onclick="updateCardQty('<?= $cartKey ?>', 'plus')">+</button>
                                            </div>
                                        <?php else: ?>
                                            <button class="tambah-outline-btn" onclick="goToDetail(<?= $idMenu ?>, '<?= $tipeMenu ?>')">Tambah</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Solid Orange Bottom Floating Cart Bar -->
    <div id="cartBar" class="floating-cart-bar <?= $cartCount > 0 ? 'active' : '' ?>">
        <div class="floating-cart-left">
            <div class="floating-cart-icon-box">
                <i class="bi bi-bag"></i>
                <span id="cartBarBadge" class="floating-cart-badge"><?= $cartCount ?></span>
            </div>
            <div class="floating-cart-price-box">
                <span class="floating-cart-label">Total</span>
                <span id="cartBarPrice" class="floating-cart-price">Rp<?= number_format($cartSubtotal, 0, ',', '.') ?></span>
            </div>
        </div>
        <a href="<?= base_url('cart') ?>" class="floating-checkout-btn">
            CHECK OUT (<span id="cartBarCount"><?= $cartCount ?></span>)
        </a>
    </div>

    <!-- Info Outlet Modal (Replikasi Halaman 2.2 & 2.2.1) -->
    <div class="modal fade" id="outletModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px; margin: 1.75rem auto; padding: 0 16px;">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <!-- Header Info Outlet -->
                <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <span class="fw-bold" style="font-size: 15px;">Info Outlet</span>
                    <button class="btn btn-link p-0 text-dark" onclick="openShareModal()" style="font-size: 18px;">
                        <i class="bi bi-share"></i>
                    </button>
                </div>
                <!-- Body Info Outlet -->
                <div class="p-3">
                    <h5 class="fw-bold text-dark" style="font-size: 16px; margin-bottom: 8px;">Mie Gacoan - Padang Khatip</h5>
                    <p class="text-muted" style="font-size: 11.5px; line-height: 1.4; margin-bottom: 16px;">
                        JL. KHATIB SULAIMAN, ULAK KARANG SELATAN, KEC. PADANG UTARA, KOTA PADANG, SUMATERA BARAT 25137
                    </p>
                    
                    <div class="d-flex gap-2 mb-4">
                        <a href="tel:081371077711" class="btn btn-outline-secondary flex-grow-1" style="border-radius: 8px; font-size: 11.5px; font-weight: 600; padding: 8px 0;">
                            <i class="bi bi-telephone me-1"></i> Hubungi outlet
                        </a>
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline-secondary flex-grow-1" style="border-radius: 8px; font-size: 11.5px; font-weight: 600; padding: 8px 0;">
                            <i class="bi bi-geo-alt me-1"></i> Kunjungi outlet
                        </a>
                    </div>

                    <h6 class="fw-bold text-dark mb-2" style="font-size: 13px;">Jam Operasional</h6>
                    <div style="font-size: 11.5px;">
                        <div class="d-flex justify-content-between py-1 border-bottom text-muted"><span>SENIN</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom text-muted"><span>SELASA</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom text-muted"><span>RABU</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom text-muted"><span>KAMIS</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom text-muted"><span>JUMAT</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom text-dark fw-bold"><span>SABTU</span><span>Buka 24 Jam</span></div>
                        <div class="d-flex justify-content-between py-1 text-muted"><span>MINGGU</span><span>Buka 24 Jam</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Share to Your Friend Modal (Halaman 2.2.1) -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true" style="background-color: rgba(0,0,0,0.4);">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px; margin: auto; padding: 16px;">
            <div class="modal-content" style="border-radius: 18px; border: none; overflow: hidden; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-dark" style="font-size: 15px;">Share to Your Friend</span>
                    <button type="button" class="btn-close" onclick="closeShareModal()" style="font-size: 12px;"></button>
                </div>
                
                <div class="d-flex align-items-center gap-2 p-2 border rounded mb-4" style="background-color: #f8f9fa;">
                    <svg width="24" height="24" viewBox="0 0 100 80" fill="none">
                        <rect width="100" height="80" rx="10" fill="#ced4da" />
                    </svg>
                    <div class="overflow-hidden" style="line-height: 1.2;">
                        <div class="fw-bold text-dark text-truncate" style="font-size: 11.5px;">Mie Gacoan - Padang Khatip</div>
                        <div class="text-muted text-truncate" style="font-size: 10px;">https://esborder.qs.esb.co.id/MBSS/9146</div>
                    </div>
                </div>

                <div class="row text-center g-3" style="font-size: 10px; font-weight: 600; color: #475569;">
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa;">
                            <i class="bi bi-twitter fs-5"></i>
                        </div>
                        <div class="mt-1">X</div>
                    </div>
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa; color: #1877F2;">
                            <i class="bi bi-facebook fs-5"></i>
                        </div>
                        <div class="mt-1">Facebook</div>
                    </div>
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa; color: #25D366;">
                            <i class="bi bi-whatsapp fs-5"></i>
                        </div>
                        <div class="mt-1">WhatsApp</div>
                    </div>
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa; color: #06C755;">
                            <i class="bi bi-chat-fill fs-5"></i>
                        </div>
                        <div class="mt-1">LINE</div>
                    </div>
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa;">
                            <i class="bi bi-link-45deg fs-5"></i>
                        </div>
                        <div class="mt-1">Copy Link</div>
                    </div>
                    <div class="col-4">
                        <div class="mx-auto d-flex align-items-center justify-content-center border rounded-circle" style="width: 42px; height: 42px; background-color: #f8f9fa;">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>
                        <div class="mt-1">E-Mail</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let outletModal = null;
        let shareModal = null;
        let currentCategoryId = 1;

        document.addEventListener('DOMContentLoaded', function() {
            outletModal = new bootstrap.Modal(document.getElementById('outletModal'));
            shareModal = new bootstrap.Modal(document.getElementById('shareModal'));
            
            // Search Input Logic
            document.getElementById('menuSearchInput').addEventListener('input', function(e) {
                let val = e.target.value.toLowerCase().trim();
                let cards = document.querySelectorAll('.menu-item-card');
                
                if (val.length > 0) {
                    // Show all blocks and filter card-by-card
                    document.querySelectorAll('.menu-category-block').forEach(b => {
                        b.classList.remove('d-none');
                        let count = 0;
                        b.querySelectorAll('.menu-item-card').forEach(c => {
                            let name = c.getAttribute('data-menu-name') || '';
                            if (name.includes(val)) {
                                c.classList.remove('d-none');
                                count++;
                            } else {
                                c.classList.add('d-none');
                            }
                        });
                    });
                } else {
                    switchCategory(currentCategoryId, document.querySelector(`.category-tab[data-category-id="${currentCategoryId}"]`));
                }
            });
        });

        function toggleSearchBox() {
            let search = document.getElementById('searchContainer');
            search.classList.toggle('d-none');
            if (!search.classList.contains('d-none')) {
                document.getElementById('menuSearchInput').focus();
            }
        }

        function openOutletInfoModal(e) {
            e.preventDefault();
            outletModal.show();
        }

        function openShareModal() {
            outletModal.hide();
            shareModal.show();
        }

        function closeShareModal() {
            shareModal.hide();
        }

        function switchCategory(idKat, el) {
            currentCategoryId = idKat;
            
            // Toggle active tabs
            document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
            
            // Toggle active sections
            document.querySelectorAll('.menu-category-block').forEach(b => {
                b.classList.add('d-none');
                b.querySelectorAll('.menu-item-card').forEach(c => c.classList.remove('d-none'));
            });
            
            let activeBlock = document.getElementById(`categoryBlock-${idKat}`);
            if (activeBlock) {
                activeBlock.classList.remove('d-none');
            }
            
            // Scroll category list horizontally to keep selected tab centered if needed
            el.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }

        function goToDetail(id, tipe) {
            window.location.href = `<?= base_url('menu/detail') ?>/${id}?tipe=${tipe}`;
        }

        function updateCardQty(key, action) {
            let formData = new FormData();
            formData.append('key', key);
            formData.append('action', action);

            fetch('<?= base_url('cart/update') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Reload the menu to show updated session state cleanly
                    window.location.reload();
                }
            })
            .catch(err => console.error(err));
        }
    </script>
<?= $this->endSection() ?>
