<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    body {
        background-color: #f8f9fa;
        color: #231F20;
    }

    .mobile-container {
        background-color: #f8f9fa;
    }

    /* Header styling */
    .profile-header {
        background-color: #ffffff;
        padding: 16px;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .back-btn {
        color: #231F20;
        font-size: 20px;
        text-decoration: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
    }

    .profile-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px;
    }

    /* User Info card */
    .user-info-card {
        background-color: #ffffff;
        border-bottom: 1px solid #dee2e6;
        padding: 24px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .user-avatar-text {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .user-avatar {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background-color: #ffeef2;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff007f;
        font-size: 24px;
    }

    .user-text-box {
        display: flex;
        flex-direction: column;
    }

    .user-hi {
        font-size: 14px;
        font-weight: 800;
        color: #231F20;
        margin-bottom: 2px;
    }

    .user-detail {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .profile-action-link {
        font-size: 12px;
        font-weight: 800;
        color: #ff6b00;
        text-decoration: none;
        border: 1px solid #ff6b00;
        border-radius: 6px;
        padding: 6px 14px;
        transition: all 0.2s;
    }

    .profile-action-link:active {
        background-color: #ff6b00;
        color: white;
    }

    /* Menu options list */
    .menu-options-list {
        background-color: #ffffff;
        margin-top: 16px;
        border-top: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
    }

    .option-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }

    .option-item:last-child {
        border-bottom: none;
    }

    .option-left {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 13.5px;
        font-weight: 700;
        color: #231F20;
    }

    .option-left i {
        font-size: 18px;
        color: #64748b;
        width: 20px;
        text-align: center;
    }

    .option-arrow {
        color: #cbd5e1;
        font-size: 14px;
    }

    /* Sign out button area */
    .signout-wrapper {
        padding: 24px 20px;
    }

    .signout-btn {
        width: 100%;
        background-color: #fff5f5;
        border: 1px solid #ffccd5;
        border-radius: 8px;
        color: #e53e3e;
        font-weight: 800;
        font-size: 13.5px;
        padding: 12px 0;
        text-align: center;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .signout-btn:active {
        background-color: #ffe3e3;
    }

    /* Watermark ESB */
    .watermark-box {
        margin-top: auto;
        padding: 40px 20px 20px 20px;
        text-align: center;
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Language Choice modal item */
    .lang-option-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
    }

    .lang-option-row:last-child {
        border-bottom: none;
    }

    .lang-option-left {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 700;
        font-size: 13.5px;
    }

    .lang-check {
        color: #2ec4b6;
        font-size: 16px;
        display: none;
    }

    .lang-option-row.active .lang-check {
        display: block;
    }

    /* Sign out modal illustration */
    .confirm-illustration {
        width: 110px;
        height: auto;
        margin: 16px auto;
        display: block;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Header -->
    <div class="profile-header">
        <a href="<?= base_url('menu') ?>" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="profile-title">Profil</h1>
    </div>

    <!-- User Information Panel -->
    <div class="user-info-card">
        <div class="user-avatar-text">
            <div class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="user-text-box">
                <?php if ($profil && !empty($profil['nama'])): ?>
                    <h3 class="user-hi">Hi, <?= esc($profil['nama']) ?></h3>
                    <span class="user-detail"><?= esc($profil['telepon']) ?></span>
                <?php else: ?>
                    <h3 class="user-hi">Masuk sebagai tamu</h3>
                    <span class="user-detail">Lengkapi profil untuk memesan</span>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($profil && !empty($profil['nama'])): ?>
            <a href="<?= base_url('profile/edit') ?>" class="profile-action-link">Edit</a>
        <?php else: ?>
            <a href="<?= base_url('profile/edit') ?>" class="profile-action-link">Masuk</a>
        <?php endif; ?>
    </div>

    <!-- Options List -->
    <div class="menu-options-list">
        <a href="<?= base_url('profile/history') ?>" class="option-item">
            <div class="option-left">
                <i class="bi bi-receipt"></i>
                <span>Order History</span>
            </div>
            <div class="option-arrow">
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
        <div class="option-item" onclick="openLanguageModal()">
            <div class="option-left">
                <i class="bi bi-globe"></i>
                <span>Language</span>
            </div>
            <div class="option-arrow">
                <i class="bi bi-chevron-right"></i>
            </div>
        </div>
        <a href="#" class="option-item" onclick="alert('Kebijakan Privasi Orion Self Order Mie Gacoan.')">
            <div class="option-left">
                <i class="bi bi-shield-check"></i>
                <span>Privacy Policy</span>
            </div>
            <div class="option-arrow">
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <!-- Sign Out Button -->
    <?php if ($profil && !empty($profil['nama'])): ?>
        <div class="signout-wrapper">
            <button type="button" class="signout-btn" onclick="openSignOutModal()">Sign Out</button>
        </div>
    <?php endif; ?>

    <!-- ESB Watermark logo -->
    <div class="watermark-box">
        <span>Powered By ESB</span>
    </div>

    <!-- Language Selection Modal (Halaman 7.2) -->
    <div class="modal fade" id="langModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title font-weight-800 fs-6" style="font-weight: 800;">Pilih Bahasa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 mt-3">
                    <?php $activeLang = session()->get('lang') ?? 'id'; ?>
                    <div class="lang-option-row <?= ($activeLang === 'id') ? 'active' : '' ?>" onclick="setLanguage('id')">
                        <div class="lang-option-left">
                            <span class="fs-5">🇮🇩</span>
                            <span>Indonesia</span>
                        </div>
                        <div class="lang-check"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                    <div class="lang-option-row <?= ($activeLang === 'en') ? 'active' : '' ?>" onclick="setLanguage('en')">
                        <div class="lang-option-left">
                            <span class="fs-5">🇬🇧</span>
                            <span>English</span>
                        </div>
                        <div class="lang-check"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sign Out Confirmation Modal (Halaman 7.6) -->
    <div class="modal fade" id="signoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-body text-center p-4">
                    <!-- Confirm wallet or logout outline icon -->
                    <svg class="confirm-illustration" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="46" fill="#fff5f5" stroke="#ffe3e3" stroke-width="2"/>
                        <circle cx="50" cy="35" r="14" fill="#ffccd5"/>
                        <path d="M26 80C26 62.3269 40.3269 54 50 54C59.6731 54 74 62.3269 74 80" fill="#f8a5c2"/>
                    </svg>
                    <h5 class="font-weight-800 fs-6 mb-2" style="font-weight: 800;">Apakah Anda yakin ingin keluar?</h5>
                    <p class="text-muted fs-7 mb-4">Riwayat transaksi Anda pada sesi ini akan disimpan di sistem.</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn w-50" data-bs-dismiss="modal" style="border: 1.5px solid #ff6b00; color: #ff6b00; font-weight: 800; border-radius: 8px; font-size: 13px;">No</button>
                        <form action="<?= base_url('profile/logout') ?>" method="POST" class="w-50">
                            <button type="submit" class="btn w-100" style="background-color: #ff6b00; color: white; font-weight: 800; border-radius: 8px; font-size: 13px; padding: 7px 0;">Yes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let langModalObj = null;
        let signoutModalObj = null;

        document.addEventListener('DOMContentLoaded', function() {
            langModalObj = new bootstrap.Modal(document.getElementById('langModal'));
            signoutModalObj = new bootstrap.Modal(document.getElementById('signoutModal'));
        });

        function openLanguageModal() {
            langModalObj.show();
        }

        function openSignOutModal() {
            signoutModalObj.show();
        }

        function setLanguage(langCode) {
            const formData = new FormData();
            formData.append('lang', langCode);

            fetch('<?= base_url('profile/language/set') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    langModalObj.hide();
                    window.location.reload();
                }
            })
            .catch(err => console.error(err));
        }
    </script>
<?= $this->endSection() ?>
