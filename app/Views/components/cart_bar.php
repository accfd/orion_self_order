<!-- Floating Cart Bar Component -->
<div id="cartBar" class="cart-bar-container <?= ($cartCount ?? 0) > 0 ? 'active' : '' ?>">
    <div class="cart-bar-content">
        <div class="cart-bar-info">
            <span id="cartBarQty" class="cart-bar-qty"><?= $cartCount ?? 0 ?> Item</span>
            <span class="cart-bar-separator">|</span>
            <span id="cartBarSubtotal" class="cart-bar-subtotal">Rp <?= number_format($cartSubtotal ?? 0, 0, ',', '.') ?></span>
        </div>
        <a href="<?= base_url('cart') ?>" class="cart-bar-btn">
            Lihat Pesanan
            <i class="bi bi-arrow-right-short ms-1"></i>
        </a>
    </div>
</div>

<style>
    /* Styling for Floating Cart Bar */
    .cart-bar-container {
        position: fixed;
        bottom: -100px; /* Sembunyikan secara default */
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 480px; /* Sesuai batas lebar mobile-container */
        padding: 16px 20px;
        z-index: 1000;
        transition: bottom 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none; /* Cegah interaksi area luar bar */
    }

    .cart-bar-container.active {
        bottom: 0px; /* Tampilkan di bagian bawah */
    }

    .cart-bar-content {
        pointer-events: auto; /* Aktifkan interaksi pada bar itu sendiri */
        background-color: var(--gacoan-red, #E8000D);
        border-radius: 14px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 10px 30px rgba(232, 0, 13, 0.35);
        color: #ffffff;
    }

    .cart-bar-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 15px;
    }

    .cart-bar-separator {
        opacity: 0.7;
    }

    .cart-bar-qty {
        font-size: 13px;
        font-weight: 500;
        background-color: rgba(255, 255, 255, 0.2);
        padding: 2px 10px;
        border-radius: 20px;
    }

    .cart-bar-subtotal {
        font-size: 16px;
    }

    .cart-bar-btn {
        background-color: var(--gacoan-yellow, #F9C013);
        color: var(--gacoan-dark, #231F20) !important;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        padding: 8px 16px;
        text-decoration: none;
        display: flex;
        align-items: center;
        transition: transform 0.2s;
    }

    .cart-bar-btn:active {
        transform: scale(0.95);
    }
</style>
