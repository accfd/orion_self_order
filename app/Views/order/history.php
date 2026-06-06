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
    .history-header {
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

    .history-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px;
    }

    /* History Cards list */
    .history-container {
        padding: 16px;
    }

    .history-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .card-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .outlet-name {
        font-weight: 800;
        font-size: 13.5px;
        color: #231F20;
        text-transform: uppercase;
        margin: 0;
    }

    .status-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
    }

    .status-badge.pending {
        background-color: #fef3c7;
        color: #d97706;
    }

    .status-badge.paid {
        background-color: #d1fae5;
        color: #059669;
    }

    .card-middle-row {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 12px;
        line-height: 1.6;
    }

    .invoice-num {
        font-weight: 700;
        color: #475569;
    }

    .card-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 12px;
    }

    .price-box {
        display: flex;
        flex-direction: column;
    }

    .price-label {
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 600;
    }

    .price-val {
        font-weight: 800;
        font-size: 14.5px;
        color: #ff6b00;
    }

    .view-receipt-btn {
        background-color: transparent;
        color: #ff6b00;
        border: 1.5px solid #ff6b00;
        border-radius: 6px;
        font-weight: 800;
        font-size: 12px;
        padding: 6px 14px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .view-receipt-btn:active {
        background-color: #ff6b00;
        color: white;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 16px;
    }

    .empty-text {
        font-size: 13.5px;
        font-weight: 600;
        color: #64748b;
        margin: 0;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Header -->
    <div class="history-header">
        <a href="<?= base_url('profile') ?>" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="history-title">Riwayat Pesanan</h1>
    </div>

    <div class="history-container">
        <?php if (empty($transaksi)): ?>
            <div class="empty-state">
                <i class="bi bi-receipt-cutoff empty-icon"></i>
                <p class="empty-text">Belum ada riwayat transaksi.</p>
            </div>
        <?php else: ?>
            <?php foreach ($transaksi as $tx): ?>
                <?php $isPaid = ($tx['id_status'] == 2); ?>
                <div class="history-card">
                    <div class="card-top-row">
                        <h3 class="outlet-name"><?= esc($tx['nama_outlet']) ?></h3>
                        <span class="status-badge <?= $isPaid ? 'paid' : 'pending' ?>">
                            <?= esc($tx['nama_status']) ?>
                        </span>
                    </div>
                    
                    <div class="card-middle-row">
                        <div>Invoice: <span class="invoice-num"><?= esc($tx['nomor_invoice']) ?></span></div>
                        <div>Tipe: <strong><?= ($tx['tipe_pesanan'] === 'dine_in') ? 'Dine In' : 'Take Away' ?></strong></div>
                        <div>Waktu: <?= esc($tx['waktu_transaksi']) ?></div>
                    </div>

                    <div class="card-bottom-row">
                        <div class="price-box">
                            <span class="price-label">Total Pembayaran</span>
                            <span class="price-val">Rp<?= number_format($tx['total_akhir'], 0, ',', '.') ?></span>
                        </div>
                        <a href="<?= base_url('order/summary/' . $tx['id_transaksi']) ?>" class="view-receipt-btn">Lihat Struk</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?= $this->endSection() ?>
