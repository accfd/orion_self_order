<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    /* Import Google Font Fredoka One untuk Logo Gacoan */
    @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap');

    body {
        background-color: #121212;
    }

    /* Container utama landing page */
    .landing-wrapper {
        position: relative;
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        padding: 30px 24px;
        color: #ffffff;
        z-index: 1;
        overflow-y: auto;
    }

    /* Blurred Background Image */
    .landing-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('<?= base_url('assets/img/bg.png') ?>');
        background-size: cover;
        background-position: center;
        filter: brightness(0.45); /* sharp food background, darkened for readability */
        z-index: -2;
        transform: scale(1.0); /* normal scale since no blur */
    }

    /* Header Logo */
    .logo-section {
        text-align: center;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .logo-container {
        display: block;
        width: 45%;
        max-width: 180px;
        min-width: 130px;
        margin: 0 auto 10px auto;
    }

    /* Logo Image styling */
    .logo-img {
        width: 100%;
        height: auto;
        display: block;
    }

    .outlet-title {
        font-size: 20px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 4px;
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0,0,0,0.6);
    }

    .rating-section {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #ffffff;
        margin-bottom: 30px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.6);
    }

    .rating-stars {
        color: #FFC107; /* Bintang kuning */
        font-size: 12px;
    }

    /* Grid Pilihan Pesanan (Dine In & Take Away) */
    .order-grid {
        display: flex;
        gap: 16px;
        margin-bottom: 30px;
    }

    .order-card {
        flex: 1;
        border: 1px solid rgba(255, 255, 255, 0.4);
        background-color: rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        padding: 30px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }

    .order-card:active, .order-card:hover {
        background-color: rgba(255, 255, 255, 0.15);
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    .order-card-icon {
        font-size: 36px;
        color: #ffffff;
        margin-bottom: 12px;
        line-height: 1;
    }

    .order-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        margin: 0;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* Tombol Tautan Sosial Media / Menu Tambahan */
    .link-buttons-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 30px;
    }

    .gacoan-outline-btn {
        width: 100%;
        border: 1px solid rgba(255, 255, 255, 0.4);
        background-color: rgba(255, 255, 255, 0.04);
        border-radius: 8px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 500;
        padding: 11px 16px;
        text-align: center;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.2s ease;
        backdrop-filter: blur(2px);
    }

    .gacoan-outline-btn:active, .gacoan-outline-btn:hover {
        background-color: rgba(255, 255, 255, 0.12);
        border-color: #ffffff;
        color: #ffffff;
    }

    .gacoan-outline-btn i {
        position: absolute;
        left: 16px;
        font-size: 16px;
    }

    .gacoan-outline-btn span {
        margin: 0 auto;
    }

    /* Customizing Modal Tampilan 100% mirip Halaman 1.1 */
    .gacoan-modal {
        background-color: rgba(0, 0, 0, 0.5);
    }

    .gacoan-modal-dialog {
        max-width: 380px;
        margin: 1.75rem auto;
        padding: 0 16px;
    }

    .gacoan-modal-content {
        background-color: #ffffff;
        border-radius: 18px;
        border: none;
        padding: 24px;
        color: #333333;
    }

    .modal-pager-title {
        font-weight: 700;
        font-size: 18px;
        color: #1e293b;
        margin-bottom: 6px;
        text-align: left;
    }

    .modal-pager-desc {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 20px;
        text-align: left;
    }

    .modal-pager-input {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
        margin-bottom: 24px;
        outline: none;
        transition: border-color 0.2s;
    }

    .modal-pager-input:focus {
        border-color: #E3007E;
    }

    .modal-buttons-row {
        display: flex;
        gap: 12px;
    }

    .btn-modal-cancel {
        flex: 1;
        background-color: #f1f5f9;
        border: none;
        border-radius: 8px;
        color: #475569;
        font-weight: 600;
        font-size: 14px;
        padding: 12px 0;
        transition: background-color 0.2s;
    }

    .btn-modal-cancel:hover {
        background-color: #e2e8f0;
    }

    .btn-modal-submit {
        flex: 1;
        background-color: #E3007E; /* Warna magenta/pink resmi */
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
        padding: 12px 0;
        box-shadow: 0 4px 12px rgba(227, 0, 126, 0.2);
        transition: background-color 0.2s;
    }

    .btn-modal-submit:hover {
        background-color: #c4006c;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <div class="landing-wrapper">
        <!-- Background element -->
        <div class="landing-bg"></div>

        <!-- Section Logo -->
        <div class="logo-section">
            <div class="logo-container">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Mie Gacoan" class="logo-img">
            </div>
            
            <div class="outlet-title"><?= esc($outlet['nama_outlet']) ?></div>
            
            <div class="rating-section">
                <span><?= esc($outlet['rating_outlet'] ?? '4.8') ?>/5</span>
                <div class="rating-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                </div>
            </div>
        </div>

        <!-- Flash Messages (Errors) -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow mb-4" role="alert" style="border-radius: 10px; background-color: rgba(220, 53, 69, 0.9); color: white;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div class="small"><?= esc(session()->getFlashdata('error')) ?></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem 1rem;"></button>
            </div>
        <?php endif; ?>

        <!-- Order Options Grid -->
        <div class="order-grid">
            <div class="order-card" onclick="openDineInModal()">
                <div class="order-card-icon">
                    <!-- Icon Fork & Knife -->
                    <i class="bi bi-utensils"></i>
                </div>
                <div class="order-card-title">Dine<br>In</div>
            </div>
            <div class="order-card" onclick="submitTakeAway()">
                <div class="order-card-icon">
                    <!-- Icon Shopping Bag -->
                    <i class="bi bi-bag"></i>
                </div>
                <div class="order-card-title">Take<br>Away</div>
            </div>
        </div>

        <!-- List Outline Buttons (Aktivitas Sosial/Informasi) -->
        <div class="link-buttons-list">
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-globe"></i>
                <span>Kunjungi Website Kami</span>
            </a>
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-geo-alt"></i>
                <span>Gacoan Cari Lokasi</span>
            </a>
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-tiktok"></i>
                <span>Mie Gacoan Bali & Sumatera</span>
            </a>
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-instagram"></i>
                <span>Mie Gacoan Bali & Sumatera</span>
            </a>
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-people"></i>
                <span>Karir</span>
            </a>
            <a href="#" class="gacoan-outline-btn">
                <i class="bi bi-clipboard-check"></i>
                <span>Rating Kepuasan Pelanggan</span>
            </a>
        </div>
    </div>

    <!-- Hidden form for Take Away -->
    <form id="formTakeAway" action="<?= base_url('order/set-tipe') ?>" method="POST" class="d-none">
        <input type="hidden" name="tipe_pesanan" value="take_away">
        <input type="hidden" name="id_outlet" value="<?= esc($outlet['id_outlet']) ?>">
    </form>

    <!-- Modal Input Pager (Dine In) 100% sesuai Halaman 1.1 -->
    <div class="modal fade gacoan-modal" id="dineInModal" tabindex="-1" aria-labelledby="dineInModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered gacoan-modal-dialog">
            <div class="modal-content gacoan-modal-content shadow-lg">
                <form action="<?= base_url('order/set-tipe') ?>" method="POST" id="formDineIn">
                    <input type="hidden" name="tipe_pesanan" value="dine_in">
                    <input type="hidden" name="id_outlet" value="<?= esc($outlet['id_outlet']) ?>">
                    
                    <div class="modal-pager-title">Masukkan Nomor Pager</div>
                    <div class="modal-pager-desc">Silakan masukkan nomor pager anda</div>
                    
                    <input type="text" 
                           name="nomor_meja" 
                           id="inputNomorMeja" 
                           class="modal-pager-input" 
                           placeholder="Contoh: 101" 
                           required 
                           autocomplete="off">
                    
                    <div class="modal-buttons-row">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-modal-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let dineInModal = null;

        document.addEventListener('DOMContentLoaded', function() {
            dineInModal = new bootstrap.Modal(document.getElementById('dineInModal'));
            
            // Auto focus input ketika modal dibuka
            document.getElementById('dineInModal').addEventListener('shown.bs.modal', function () {
                document.getElementById('inputNomorMeja').focus();
            });
        });

        function openDineInModal() {
            dineInModal.show();
        }

        function submitTakeAway() {
            document.getElementById('formTakeAway').submit();
        }
    </script>
<?= $this->endSection() ?>
