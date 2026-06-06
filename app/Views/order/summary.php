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
    .summary-header {
        background-color: #ffffff;
        padding: 16px;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .summary-title {
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
    }

    /* Struk Card Container */
    .receipt-wrapper {
        padding: 24px 16px 100px 16px; /* spacing for sticky footer button */
    }

    .receipt-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Status badge */
    .status-badge {
        font-size: 11px;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .status-badge.pending {
        background-color: #fef3c7;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    .status-badge.paid {
        background-color: #d1fae5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    /* Order Numbers */
    .order-number-box {
        text-align: center;
        margin-bottom: 16px;
    }

    .order-number-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .order-number-main {
        font-size: 22px;
        font-weight: 800;
        color: #231F20;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .order-number-sub {
        font-size: 13px;
        font-weight: 700;
        color: #ff6b00;
        margin-top: 2px;
    }

    /* Cashier Barcode/QR */
    .barcode-wrapper {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background-color: #ffffff;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 200px;
    }

    .barcode-img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .barcode-code {
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-top: 8px;
    }

    /* Yellow Information Banner */
    .info-box-yellow {
        background-color: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 8px;
        padding: 12px;
        width: 100%;
        text-align: center;
        margin-bottom: 24px;
    }

    .info-box-text {
        font-size: 12px;
        font-weight: 700;
        color: #b45309;
        margin: 0;
        line-height: 1.5;
    }

    /* Purchase Details divider */
    .receipt-divider {
        width: 100%;
        border-top: 1px dashed #cbd5e1;
        margin: 16px 0;
    }

    /* Receipt Details List */
    .details-list {
        width: 100%;
    }

    .details-item-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 13px;
    }

    .details-item-left {
        display: flex;
        flex-direction: column;
        max-width: 70%;
    }

    .details-item-qty-name {
        font-weight: 800;
        color: #231F20;
    }

    .details-item-notes {
        font-size: 11px;
        color: #64748b;
        font-style: italic;
        margin-top: 2px;
    }

    .details-item-price {
        font-weight: 800;
        color: #231F20;
        text-align: right;
    }

    /* Price breakdown */
    .pricing-summary {
        width: 100%;
        margin-top: 8px;
    }

    .pricing-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }

    .pricing-row.grand-total {
        font-size: 15px;
        font-weight: 800;
        color: #231F20;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed #cbd5e1;
    }

    .pricing-row.grand-total .price-val {
        color: #ff6b00;
    }

    /* Fixed bottom button */
    .summary-footer {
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

    .new-order-btn {
        width: 100%;
        background-color: #ff4500;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 0;
        text-align: center;
        text-decoration: none;
        display: block;
        box-shadow: 0 4px 12px rgba(255, 69, 0, 0.15);
        transition: background-color 0.2s;
    }

    .new-order-btn:active {
        background-color: #e03d00;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <?php
        // Generate pseudo unique 8 letter alphabetic code from transaction ID
        // e.g. CLEFLFHD
        $seed = $transaksi['id_transaksi'] + 172938;
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $code8 = "";
        for($i = 0; $i < 8; $i++) {
            $code8 .= $chars[($seed + $i * 13) % 26];
        }
        
        $isPaid = ($transaksi['id_status'] == 2);
    ?>

    <!-- Header -->
    <div class="summary-header">
        <h1 class="summary-title">Ringkasan Pesanan</h1>
    </div>

    <div class="receipt-wrapper">
        <div class="receipt-card">
            
            <!-- Paid/Unpaid Badge -->
            <span class="status-badge <?= $isPaid ? 'paid' : 'pending' ?>">
                <?= $isPaid ? 'Sudah Dibayar' : 'Belum Dibayar' ?>
            </span>

            <!-- Order numbers -->
            <div class="order-number-box">
                <p class="order-number-label">Nomor Pesanan</p>
                <h2 class="order-number-main"><?= esc($transaksi['nomor_invoice']) ?></h2>
                <div class="order-number-sub"><?= esc($code8) ?></div>
            </div>

            <!-- Barcode for cashier -->
            <div class="barcode-wrapper">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Invoice:<?= esc($transaksi['nomor_invoice']) ?>" alt="Cashier QR Barcode" class="barcode-img">
                <span class="barcode-code"><?= esc($code8) ?></span>
            </div>

            <!-- Yellow instruction block for cashier flow -->
            <?php if (!$isPaid): ?>
                <div class="info-box-yellow">
                    <p class="info-box-text">
                        Silakan tunjukkan QR atau 8 digit nomor pesanan ke staff kasir kami.
                    </p>
                </div>
            <?php else: ?>
                <div class="info-box-yellow" style="background-color: #ecfdf5; border-color: #a7f3d0;">
                    <p class="info-box-text" style="color: #047857;">
                        Pembayaran Lunas. Pesanan Anda sedang diproses. Silakan tunggu di meja Anda.
                    </p>
                </div>
            <?php endif; ?>

            <div class="receipt-divider"></div>

            <!-- Item details lists -->
            <div class="details-list">
                <?php foreach ($items as $item): ?>
                    <div class="details-item-row">
                        <div class="details-item-left">
                            <span class="details-item-qty-name"><?= esc($item['kuantitas']) ?>x <?= esc($item['nama_item']) ?></span>
                            <?php if (!empty($item['nama_pilihan'])): ?>
                                <span class="details-item-notes" style="color: #ff6b00;"><?= esc($item['nama_pilihan']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($item['catatan'])): ?>
                                <span class="details-item-notes">"<?= esc($item['catatan']) ?>"</span>
                            <?php endif; ?>
                        </div>
                        <span class="details-item-price">Rp<?= number_format($item['harga_satuan'] * $item['kuantitas'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($pakets as $paket): ?>
                    <div class="details-item-row">
                        <div class="details-item-left">
                            <span class="details-item-qty-name"><?= esc($paket['kuantitas']) ?>x <?= esc($paket['nama_paket']) ?></span>
                            <?php if (!empty($paket['catatan'])): ?>
                                <span class="details-item-notes">"<?= esc($paket['catatan']) ?>"</span>
                            <?php endif; ?>
                        </div>
                        <span class="details-item-price">Rp<?= number_format($paket['harga_satuan'] * $paket['kuantitas'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="receipt-divider"></div>

            <!-- Cost Breakdown -->
            <div class="pricing-summary">
                <div class="pricing-row">
                    <span>Subtotal</span>
                    <span>Rp<?= number_format($transaksi['total_akhir'] / 1.1, 0, ',', '.') ?></span>
                </div>
                <div class="pricing-row">
                    <span>Pajak PB1 (10%)</span>
                    <span>Rp<?= number_format($pajak, 0, ',', '.') ?></span>
                </div>
                <div class="pricing-row grand-total">
                    <span>Total Pembayaran</span>
                    <span class="price-val">Rp<?= number_format($transaksi['total_akhir'], 0, ',', '.') ?></span>
                </div>
            </div>

        </div>
    </div>

    <!-- Fixed Footer Button -->
    <div class="summary-footer">
        <a href="<?= base_url('?scrt=' . $transaksi['id_outlet']) ?>" class="new-order-btn">Pesan Baru</a>
    </div>
<?= $this->endSection() ?>
