<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    body {
        background-color: #f8f9fa;
        color: #231F20;
    }

    .mobile-container {
        background-color: #f8f9fa;
    }

    /* Custom Header styling */
    .cart-header {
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

    .cart-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px; /* balance the back button */
    }

    /* Order type banner */
    .order-type-banner {
        background-color: #ffeef2;
        border: 1px solid #ffccd5;
        border-radius: 8px;
        padding: 12px 16px;
        margin: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .order-type-text {
        font-weight: 700;
        font-size: 13px;
        color: #ff007f;
        margin: 0;
    }

    .order-type-check {
        color: #2ec4b6;
        font-size: 18px;
    }

    /* Cart Items list */
    .cart-items-container {
        padding: 0 16px 12px 16px;
    }

    .cart-item-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        gap: 12px;
        position: relative;
    }

    .item-thumbnail {
        width: 72px;
        height: 72px;
        border-radius: 8px;
        object-fit: cover;
        background-color: #f1f5f9;
    }

    .item-details {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .item-name-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 4px;
    }

    .item-name {
        font-weight: 800;
        font-size: 14px;
        color: #231F20;
        margin: 0;
        text-transform: uppercase;
        max-width: 80%;
    }

    .edit-item-btn {
        background: none;
        border: none;
        color: #64748b;
        font-size: 14px;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
        text-decoration: none;
    }

    .item-customization {
        font-size: 11px;
        color: #ff6b00;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .item-notes {
        font-size: 11px;
        color: #64748b;
        font-style: italic;
        margin-bottom: 10px;
    }

    .item-footer-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
    }

    .item-price {
        font-weight: 800;
        font-size: 14px;
        color: #231F20;
        margin: 0;
    }

    /* Qty controls */
    .qty-controls {
        display: flex;
        align-items: center;
        gap: 12px;
        background-color: #f8f9fa;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        padding: 4px 12px;
    }

    .qty-btn {
        font-size: 14px;
        font-weight: 800;
        color: #ff6b00;
        cursor: pointer;
        user-select: none;
    }

    .qty-val {
        font-size: 13px;
        font-weight: 800;
        min-width: 14px;
        text-align: center;
    }

    /* Global Notes Input bar */
    .global-notes-bar {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 16px;
        margin: 0 16px 16px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .global-notes-content {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #231F20;
    }

    .global-notes-content i {
        color: #ff6b00;
        font-size: 16px;
    }

    .global-notes-arrow {
        color: #94a3b8;
    }

    /* Recommendation Menu Terkait Section */
    .recommendations-section {
        padding: 0 16px 16px 16px;
    }

    .recommendations-title {
        font-size: 14px;
        font-weight: 800;
        color: #231F20;
        margin-bottom: 12px;
    }

    .recommendations-scroll {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 4px;
    }

    .recommendations-scroll::-webkit-scrollbar {
        display: none;
    }

    .rec-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px;
        min-width: 130px;
        max-width: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .rec-img {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        margin-bottom: 8px;
    }

    .rec-name {
        font-weight: 800;
        font-size: 11px;
        color: #231F20;
        margin-bottom: 4px;
        text-transform: uppercase;
        height: 32px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .rec-price {
        font-weight: 800;
        font-size: 11px;
        color: #ff6b00;
        margin: 0;
    }

    /* Payment summary block */
    .summary-card {
        background-color: #ffffff;
        border-top: 1px solid #dee2e6;
        padding: 16px;
        margin-bottom: 100px; /* buffer for bottom footer */
    }

    .summary-title {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        color: #231F20;
        margin-bottom: 12px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
    }

    .summary-row.total-row {
        font-weight: 800;
        color: #231F20;
        border-top: 1px dashed #dee2e6;
        padding-top: 10px;
        margin-top: 10px;
    }

    .summary-total-price {
        color: #ff6b00;
        font-size: 15px;
    }

    /* Sticky bottom footer */
    .cart-footer {
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 480px;
        background-color: #ffffff;
        border-top: 1px solid #dee2e6;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 100;
        box-shadow: 0 -4px 15px rgba(0,0,0,0.04);
    }

    .footer-total-box {
        display: flex;
        flex-direction: column;
    }

    .footer-total-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
    }

    .footer-total-val {
        font-weight: 800;
        font-size: 16px;
        color: #ff6b00;
    }

    .checkout-btn {
        background-color: #ff4500;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 24px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(255, 69, 0, 0.15);
        transition: background-color 0.2s;
    }

    .checkout-btn:active {
        background-color: #e03d00;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Header -->
    <div class="cart-header">
        <a href="<?= base_url('menu') ?>" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="cart-title">Pesanan</h1>
    </div>

    <!-- Tipe Pemesanan -->
    <div class="order-type-banner">
        <p class="order-type-text">
            Tipe Pemesanan: <?= (session()->get('tipe_pesanan') === 'dine_in') ? 'Makan di tempat' : 'Bawa pulang' ?>
        </p>
        <div class="order-type-check">
            <i class="bi bi-check-circle-fill"></i>
        </div>
    </div>

    <!-- Cart Items -->
    <div class="cart-items-container">
        <?php foreach ($cart as $key => $item): ?>
            <div class="cart-item-card" id="cartItem-<?= $key ?>">
                <img src="<?= esc($item['gambar_url']) ?>" alt="Thumbnail" class="item-thumbnail">
                <div class="item-details">
                    <div class="item-name-row">
                        <h3 class="item-name"><?= esc($item['nama']) ?></h3>
                        <a href="<?= base_url('menu/detail/' . $item['id'] . '?tipe=' . $item['tipe']) ?>" class="edit-item-btn">
                            <i class="bi bi-pencil-square"></i> Ubah
                        </a>
                    </div>
                    <?php if (!empty($item['kustomisasi'])): ?>
                        <div class="item-customization"><?= esc($item['kustomisasi']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($item['catatan'])): ?>
                        <div class="item-notes">"<?= esc($item['catatan']) ?>"</div>
                    <?php endif; ?>
                    <div class="item-footer-row">
                        <span class="item-price" id="itemPrice-<?= $key ?>">Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        <div class="qty-controls">
                            <span class="qty-btn" onclick="updateQty('<?= $key ?>', 'minus')">-</span>
                            <span class="qty-val" id="itemQty-<?= $key ?>"><?= esc($item['qty']) ?></span>
                            <span class="qty-btn" onclick="updateQty('<?= $key ?>', 'plus')">+</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Global Notes -->
    <div class="global-notes-bar" onclick="openCatatanModal()">
        <div class="global-notes-content">
            <i class="bi bi-pencil-fill"></i>
            <span id="notesLabel">
                <?= !empty($catatanGlobal) ? 'Catatan: ' . esc($catatanGlobal) : 'Tambah catatan lainnya' ?>
            </span>
        </div>
        <div class="global-notes-arrow">
            <i class="bi bi-chevron-right"></i>
        </div>
    </div>

    <!-- Menu Terkait -->
    <div class="recommendations-section">
        <h3 class="recommendations-title">Menu Terkait</h3>
        <div class="recommendations-scroll">
            <?php foreach ($rekomendasi as $rec): ?>
                <a href="<?= base_url('menu/detail/' . $rec['id_item'] . '?tipe=item') ?>" class="rec-card">
                    <img src="<?= esc($rec['gambar_url']) ?>" alt="Rec Image" class="rec-img">
                    <span class="rec-name"><?= esc($rec['nama_item']) ?></span>
                    <span class="rec-price">Rp<?= number_format($rec['harga'], 0, ',', '.') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Price Summary -->
    <div class="summary-card">
        <h3 class="summary-title">Rincian Pembayaran</h3>
        <div class="summary-row">
            <span>Subtotal (<?= esc($cartCount) ?> menu)</span>
            <span id="subtotalVal">Rp<?= number_format($subtotal, 0, ',', '.') ?></span>
        </div>
        <div class="summary-row">
            <span>Pembulatan</span>
            <span id="pembulatanVal">Rp<?= number_format($pembulatan, 1, ',', '.') ?></span>
        </div>
        <div class="summary-row">
            <span>Biaya lainnya (Pajak PB1 10%)</span>
            <span id="pajakVal">Rp<?= number_format($pajak, 1, ',', '.') ?></span>
        </div>
        <div class="summary-row total-row">
            <span>Total</span>
            <span class="summary-total-price" id="totalVal">Rp<?= number_format($total, 0, ',', '.') ?></span>
        </div>
    </div>

    <!-- Sticky Bottom Footer -->
    <div class="cart-footer">
        <div class="footer-total-box">
            <span class="footer-total-label">Total Pembayaran</span>
            <span class="footer-total-val" id="footerTotalVal">Rp<?= number_format($total, 0, ',', '.') ?></span>
        </div>
        <a href="<?= base_url('payment') ?>" class="checkout-btn">Lanjut Pembayaran</a>
    </div>

    <!-- Modal Catatan Lainnya -->
    <div class="modal fade" id="catatanModal" tabindex="-1" aria-labelledby="catatanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title font-weight-800 fs-6" id="catatanModalLabel" style="font-weight: 800;">Catatan Lainnya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea id="catatanInput" class="form-control" rows="4" placeholder="Tambahkan catatan lain di sini" style="border-radius: 8px; resize: none; font-size: 13px; font-weight: 500;"></textarea>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn w-100" onclick="saveCatatan()" style="background-color: #ff6b00; color: white; font-weight: 800; border-radius: 8px; font-size: 13px; padding: 10px 0;">Tambah</button>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let catatanModalObj = null;

        document.addEventListener('DOMContentLoaded', function() {
            catatanModalObj = new bootstrap.Modal(document.getElementById('catatanModal'));
            
            // Set initial modal value
            document.getElementById('catatanInput').value = `<?= esc($catatanGlobal) ?>`;
        });

        function openCatatanModal() {
            catatanModalObj.show();
        }

        function saveCatatan() {
            const catatan = document.getElementById('catatanInput').value.trim();
            const formData = new FormData();
            formData.append('catatan', catatan);

            fetch('<?= base_url('cart/catatan/save') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    catatanModalObj.hide();
                    const label = document.getElementById('notesLabel');
                    if (data.catatan.length > 0) {
                        label.textContent = 'Catatan: ' + data.catatan;
                    } else {
                        label.textContent = 'Tambah catatan lainnya';
                    }
                }
            })
            .catch(err => console.error(err));
        }

        function updateQty(key, action) {
            const formData = new FormData();
            formData.append('key', key);
            formData.append('action', action);

            fetch('<?= base_url('cart/update') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    if (data.itemQty <= 0) {
                        // Remove item card from UI
                        const card = document.getElementById(`cartItem-${key}`);
                        if (card) card.remove();
                        
                        // If cart is empty, redirect back to menu
                        if (data.cartCount <= 0) {
                            window.location.href = '<?= base_url('menu') ?>';
                            return;
                        }
                    } else {
                        // Update item qty and price
                        document.getElementById(`itemQty-${key}`).textContent = data.itemQty;
                        document.getElementById(`itemPrice-${key}`).textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(data.itemSubtotal);
                    }

                    // Update summary calculations
                    document.getElementById('subtotalVal').textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(data.subtotal);
                    document.getElementById('pembulatanVal').textContent = 'Rp' + new Intl.NumberFormat('id-ID', {minimumFractionDigits: 1, maximumFractionDigits: 1}).format(data.pembulatan);
                    document.getElementById('pajakVal').textContent = 'Rp' + new Intl.NumberFormat('id-ID', {minimumFractionDigits: 1, maximumFractionDigits: 1}).format(data.pajak);
                    
                    const totalStr = 'Rp' + new Intl.NumberFormat('id-ID').format(data.total);
                    document.getElementById('totalVal').textContent = totalStr;
                    document.getElementById('footerTotalVal').textContent = totalStr;
                }
            })
            .catch(err => console.error(err));
        }
    </script>
<?= $this->endSection() ?>
