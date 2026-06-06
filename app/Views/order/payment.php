<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    body {
        background-color: #f8f9fa;
        color: #231F20;
    }

    .mobile-container {
        background-color: #f8f9fa;
    }

    /* Header */
    .payment-header {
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

    .payment-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px;
    }

    /* Section Label */
    .section-label {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        margin: 20px 16px 8px 16px;
        letter-spacing: 0.5px;
    }

    /* Customer Form Card */
    .form-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin: 0 16px;
    }

    .form-group-custom {
        margin-bottom: 16px;
        position: relative;
    }

    .form-group-custom:last-child {
        margin-bottom: 0;
    }

    .form-group-custom label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 6px;
        display: block;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
    }

    .input-custom {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 12px 10px 36px;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        color: #231F20;
        transition: border-color 0.2s;
    }

    .input-custom:focus {
        border-color: #ff6b00;
    }

    .input-custom[readonly] {
        background-color: #f8f9fa;
        color: #64748b;
    }

    /* Payment Method Cards Grid */
    .payment-grid {
        display: flex;
        gap: 12px;
        margin: 0 16px;
    }

    .payment-card {
        flex: 1;
        background-color: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 16px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .payment-card.selected {
        border-color: #ff6b00;
        background-color: #fffaf7;
    }

    .payment-card-icon {
        font-size: 24px;
        color: #ff6b00;
        margin-bottom: 8px;
    }

    .payment-card-title {
        font-size: 13px;
        font-weight: 800;
        color: #231F20;
        margin: 0;
    }

    /* Sub-options for Online Payment */
    .online-suboptions {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin: 12px 16px 0 16px;
    }

    .qris-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 12px;
    }

    .qris-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .qris-logo-badge {
        background-color: #f1f5f9;
        border-radius: 4px;
        padding: 4px 8px;
        font-weight: 800;
        font-size: 10px;
        color: #0d6efd;
        letter-spacing: 0.5px;
    }

    .qris-text {
        font-size: 13px;
        font-weight: 700;
        color: #231F20;
    }

    .qris-radio {
        accent-color: #ff6b00;
        width: 18px;
        height: 18px;
    }

    .terms-checkbox-row {
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .terms-checkbox {
        accent-color: #ff6b00;
        width: 16px;
        height: 16px;
        margin-top: 2px;
    }

    .terms-text {
        font-size: 11px;
        color: #64748b;
        line-height: 1.4;
        font-weight: 500;
    }

    /* Cashier Section Details */
    .cashier-suboptions {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px 16px;
        margin: 12px 16px 0 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .cashier-illustration {
        width: 100px;
        height: auto;
        margin-bottom: 16px;
    }

    .cashier-instructions {
        font-size: 13px;
        font-weight: 700;
        color: #231F20;
        margin: 0;
    }

    /* Promo Voucher Link Row */
    .promo-voucher-bar {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .promo-left {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #231F20;
    }

    .promo-left i {
        color: #ff6b00;
        font-size: 16px;
    }

    .promo-arrow {
        color: #94a3b8;
        font-size: 14px;
        font-weight: bold;
    }

    /* Voucher applied display */
    .voucher-applied-badge {
        background-color: #e6f9f5;
        border: 1px solid #b3f0e1;
        border-radius: 6px;
        color: #2ec4b6;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 8px;
        display: none;
        align-items: center;
        gap: 6px;
        margin-top: -8px;
        margin-bottom: 16px;
        margin-left: 16px;
        margin-right: 16px;
    }

    /* Sticky Bottom Button */
    .payment-footer {
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 480px;
        background-color: #ffffff;
        border-top: 1px solid #dee2e6;
        padding: 16px 20px;
        z-index: 100;
        box-shadow: 0 -4px 15px rgba(0,0,0,0.04);
    }

    .pay-submit-btn {
        width: 100%;
        background-color: #ff4500;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 0;
        text-align: center;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(255, 69, 0, 0.15);
        transition: background-color 0.2s;
    }

    .pay-submit-btn:active {
        background-color: #e03d00;
    }

    /* Confirmation Modal cartoon styling */
    .confirm-illustration {
        width: 110px;
        height: auto;
        margin: 16px auto;
        display: block;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form id="paymentForm" action="<?= base_url('payment/submit') ?>" method="POST" onsubmit="handleFormSubmit(event)">
        <!-- Hidden input for selected payment method -->
        <input type="hidden" name="metode_bayar" id="metodeBayarInput" value="online">
        <!-- Hidden input for promo voucher code -->
        <input type="hidden" name="voucher" id="voucherCodeInput" value="">

        <!-- Header -->
        <div class="payment-header">
            <a href="<?= base_url('cart') ?>" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="payment-title">Pilih Pembayaran</h1>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mx-3 mt-3 fs-7" style="border-radius: 8px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Form Pemesan -->
        <div class="section-label">Informasi Pemesan</div>
        <div class="form-card">
            <div class="form-group-custom">
                <label>Nama Lengkap*</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-person"></i>
                    <input type="text" name="nama" class="input-custom" placeholder="Contoh: Fuadi Dhiyaulhaq" value="<?= esc($profil['nama'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group-custom">
                <label>Nomor Ponsel (untuk info promo)*</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-telephone"></i>
                    <input type="tel" name="telepon" class="input-custom" placeholder="Contoh: 08123456789" value="<?= esc($profil['telepon'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group-custom">
                <label>Kirim struk ke email</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" class="input-custom" placeholder="Contoh: email@anda.com" value="<?= esc($profil['email'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group-custom">
                <label>Nomor Meja*</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-hash"></i>
                    <input type="text" class="input-custom" value="<?= (session()->get('tipe_pesanan') === 'dine_in') ? 'Dine In - ' . esc($nomorMeja) : 'Take Away' ?>" readonly>
                </div>
            </div>
        </div>

        <!-- Pilihan Metode Pembayaran -->
        <div class="section-label">Metode Pembayaran</div>
        <div class="payment-grid">
            <div class="payment-card selected" id="cardOnline" onclick="selectPaymentMethod('online')">
                <i class="bi bi-phone payment-card-icon"></i>
                <h4 class="payment-card-title">Pembayaran Online</h4>
            </div>
            <div class="payment-card" id="cardCashier" onclick="selectPaymentMethod('kasir')">
                <i class="bi bi-cash-coin payment-card-icon"></i>
                <h4 class="payment-card-title">Bayar di Kasir</h4>
            </div>
        </div>

        <!-- Sub-options: Online / QRIS -->
        <div class="online-suboptions" id="onlineDetails">
            <div class="qris-row">
                <div class="qris-left">
                    <span class="qris-logo-badge">QRIS</span>
                    <span class="qris-text">QRIS</span>
                </div>
                <input type="radio" name="online_type" class="qris-radio" checked>
            </div>
            <div class="terms-checkbox-row">
                <input type="checkbox" id="termsCheckbox" class="terms-checkbox" checked required>
                <label for="termsCheckbox" class="terms-text">
                    Saya setuju dengan Syarat & Ketentuan and Kebijakan Privasi.
                </label>
            </div>
        </div>

        <!-- Sub-options: Cashier -->
        <div class="cashier-suboptions d-none" id="cashierDetails">
            <!-- Simplified cartoon cashier icon using SVG -->
            <svg class="cashier-illustration" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="30" r="18" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="3"/>
                <path d="M25 80C25 60.1177 41.1177 48 50 48C58.8823 48 75 60.1177 75 80" stroke="#cbd5e1" stroke-width="4" stroke-linecap="round"/>
                <rect x="35" y="70" width="30" height="20" rx="3" fill="#ff6b00"/>
                <circle cx="50" cy="80" r="3" fill="#ffffff"/>
            </svg>
            <p class="cashier-instructions">Klik 'Bayar di Kasir' lalu tunjukkan QR ke kasir.</p>
        </div>

        <!-- Promo & Voucher bar -->
        <div class="promo-voucher-bar" onclick="openPromoModal()">
            <div class="promo-left">
                <i class="bi bi-ticket-perforated"></i>
                <span id="promoLabel">Tambah Promo atau Voucher</span>
            </div>
            <div class="promo-arrow">&gt;</div>
        </div>

        <!-- Promo badge applied -->
        <div class="voucher-applied-badge" id="voucherBadge">
            <i class="bi bi-patch-check-fill"></i>
            <span id="appliedCodeText">Voucher applied</span>
            <span style="cursor: pointer; margin-left: auto; font-weight: 800;" onclick="removeVoucher(event)">X</span>
        </div>

        <div style="height: 100px;"></div> <!-- Spacer -->

        <!-- Sticky Footer -->
        <div class="payment-footer">
            <button type="submit" class="pay-submit-btn" id="paySubmitBtn">Bayar</button>
        </div>
    </form>

    <!-- Modal QRIS Confirmation (Halaman 5.2) -->
    <div class="modal fade" id="qrisConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-body text-center p-4">
                    <!-- Premium Staff female cartoon holding tablet icon -->
                    <svg class="confirm-illustration" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="46" fill="#fff5f5" stroke="#ffe3e3" stroke-width="2"/>
                        <circle cx="50" cy="35" r="14" fill="#ffccd5"/>
                        <path d="M26 80C26 62.3269 40.3269 54 50 54C59.6731 54 74 62.3269 74 80" fill="#f8a5c2"/>
                        <rect x="42" y="65" width="16" height="22" rx="2" fill="#2ec4b6"/>
                    </svg>
                    <h5 class="font-weight-800 fs-6 mb-2" style="font-weight: 800;">Proses pembayaran sekarang?</h5>
                    <p class="text-muted fs-7 mb-4">Pastikan data Anda sudah benar untuk proses transaksi online.</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn w-50" data-bs-dismiss="modal" style="border: 1.5px solid #ff6b00; color: #ff6b00; font-weight: 800; border-radius: 8px; font-size: 13px;">Cek Lagi</button>
                        <button type="button" class="btn w-50" onclick="submitFinalForm()" style="background-color: #ff6b00; color: white; font-weight: 800; border-radius: 8px; font-size: 13px;">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cashier Confirmation (Halaman 5.5) -->
    <div class="modal fade" id="cashierConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-body text-center p-4">
                    <!-- Staf holding wallet icon -->
                    <svg class="confirm-illustration" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="46" fill="#fff9db" stroke="#fff3bf" stroke-width="2"/>
                        <circle cx="50" cy="35" r="14" fill="#ffe066"/>
                        <path d="M26 80C26 62.3269 40.3269 54 50 54C59.6731 54 74 62.3269 74 80" fill="#fab005"/>
                        <rect x="44" y="62" width="12" height="18" rx="2" fill="#ffd43b"/>
                    </svg>
                    <h5 class="font-weight-800 fs-6 mb-2" style="font-weight: 800;">Proses pembayaran sekarang?</h5>
                    <p class="text-muted fs-7 mb-4">Tunjukkan QR atau nomor pesanan Anda setelah melakukan konfirmasi.</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn w-50" data-bs-dismiss="modal" style="border: 1.5px solid #ff6b00; color: #ff6b00; font-weight: 800; border-radius: 8px; font-size: 13px;">Cek Lagi</button>
                        <button type="button" class="btn w-50" onclick="submitFinalForm()" style="background-color: #ff6b00; color: white; font-weight: 800; border-radius: 8px; font-size: 13px;">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Voucher Entry -->
    <div class="modal fade" id="voucherModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title font-weight-800 fs-6" style="font-weight: 800;">Masukkan Kode Voucher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3 text-muted" id="voucherInfoText" style="font-size: 12px;">
                        Gunakan kode <strong style="color: #ff6b00;">GACOANHEMAT</strong> untuk potongan harga!
                    </div>
                    <input type="text" id="voucherCodeField" class="form-control text-center text-uppercase" placeholder="Contoh: GACOANHEMAT" style="border-radius: 8px; font-weight: 700; font-size: 14px; padding: 10px 0; border: 1.5px solid #cbd5e1;">
                    <div id="voucherErrorMessage" class="text-danger text-center mt-2 fs-7 d-none"></div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn w-100" onclick="applyVoucher()" style="background-color: #ff6b00; color: white; font-weight: 800; border-radius: 8px; font-size: 13px; padding: 10px 0;">Gunakan Voucher</button>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let qrisModalObj = null;
        let cashierModalObj = null;
        let voucherModalObj = null;
        let selectedMethod = 'online';

        document.addEventListener('DOMContentLoaded', function() {
            qrisModalObj = new bootstrap.Modal(document.getElementById('qrisConfirmModal'));
            cashierModalObj = new bootstrap.Modal(document.getElementById('cashierConfirmModal'));
            voucherModalObj = new bootstrap.Modal(document.getElementById('voucherModal'));
        });

        function selectPaymentMethod(method) {
            selectedMethod = method;
            document.getElementById('metodeBayarInput').value = method;

            const cardOnline = document.getElementById('cardOnline');
            const cardCashier = document.getElementById('cardCashier');
            const onlineDetails = document.getElementById('onlineDetails');
            const cashierDetails = document.getElementById('cashierDetails');
            const submitBtn = document.getElementById('paySubmitBtn');

            if (method === 'online') {
                cardOnline.classList.add('selected');
                cardCashier.classList.remove('selected');
                onlineDetails.classList.remove('d-none');
                cashierDetails.classList.add('d-none');
                submitBtn.textContent = 'Bayar';
            } else {
                cardOnline.classList.remove('selected');
                cardCashier.classList.add('selected');
                onlineDetails.classList.add('d-none');
                cashierDetails.classList.remove('d-none');
                submitBtn.textContent = 'Bayar di Kasir';
            }
        }

        function openPromoModal() {
            voucherModalObj.show();
        }

        function applyVoucher() {
            const code = document.getElementById('voucherCodeField').value.trim().toUpperCase();
            const errMsg = document.getElementById('voucherErrorMessage');

            if (code === '') {
                errMsg.textContent = 'Silakan masukkan kode voucher.';
                errMsg.classList.remove('d-none');
                return;
            }

            // Simple validation since we only have specific seed codes
            const validCodes = ['GACOANHEMAT', 'PROMO10', 'DISKON50'];

            if (validCodes.includes(code)) {
                document.getElementById('voucherCodeInput').value = code;
                document.getElementById('voucherBadge').style.display = 'flex';
                document.getElementById('appliedCodeText').textContent = 'Voucher Aktif: ' + code;
                document.getElementById('promoLabel').textContent = 'Voucher diterapkan';
                
                errMsg.classList.add('d-none');
                voucherModalObj.hide();
            } else {
                errMsg.textContent = 'Kode voucher tidak valid.';
                errMsg.classList.remove('d-none');
            }
        }

        function removeVoucher(e) {
            e.stopPropagation(); // Prevent opening modal
            document.getElementById('voucherCodeInput').value = '';
            document.getElementById('voucherBadge').style.display = 'none';
            document.getElementById('promoLabel').textContent = 'Tambah Promo atau Voucher';
            document.getElementById('voucherCodeField').value = '';
        }

        function handleFormSubmit(e) {
            e.preventDefault();

            // Validate details
            const form = document.getElementById('paymentForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (selectedMethod === 'online') {
                qrisModalObj.show();
            } else {
                cashierModalObj.show();
            }
        }

        function submitFinalForm() {
            // Dismiss modals
            qrisModalObj.hide();
            cashierModalObj.hide();

            // Submit form
            document.getElementById('paymentForm').submit();
        }
    </script>
<?= $this->endSection() ?>
