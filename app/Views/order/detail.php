<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
    body {
        background-color: #ffffff;
        color: #231F20;
    }

    .mobile-container {
        background-color: #ffffff;
    }

    /* Full Width Image Container */
    .detail-img-container {
        position: relative;
        width: 100%;
        height: 250px;
        background-color: #f1f5f9;
        overflow: hidden;
    }

    .detail-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Circular Floating Close Button */
    .floating-close-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #231F20;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        border: none;
        cursor: pointer;
        z-index: 10;
    }

    /* Floating Expand Button */
    .floating-expand-btn {
        position: absolute;
        bottom: 16px;
        right: 16px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #231F20;
        border: none;
        cursor: pointer;
        z-index: 10;
        font-size: 14px;
    }

    /* Title & Price Box */
    .detail-info-box {
        padding: 20px 20px 14px 20px;
        border-bottom: 8px solid #f1f5f9;
    }

    .detail-title {
        font-weight: 800;
        font-size: 18px;
        color: #231F20;
        text-transform: uppercase;
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }

    .detail-price {
        font-weight: 800;
        font-size: 16px;
        color: #231F20;
        margin: 0;
    }

    /* Customization Sections */
    .customization-section {
        padding: 16px 20px;
        border-bottom: 8px solid #f1f5f9;
    }

    .section-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .section-title {
        font-weight: 800;
        font-size: 13.5px;
        color: #231F20;
        margin: 0;
        text-transform: uppercase;
    }

    .section-subtitle {
        font-size: 11px;
        color: #ff6b00;
        margin-top: 2px;
        font-weight: 600;
    }

    .section-satisfied-badge {
        color: #2ec4b6; /* Green check circle */
        font-size: 18px;
        display: none;
    }

    .section-satisfied-badge.active {
        display: block;
    }

    /* Option Choices */
    .option-choice-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
    }

    .option-choice-row:last-child {
        border-bottom: none;
    }

    .option-label {
        font-size: 13px;
        font-weight: 700;
        color: #231F20;
    }

    /* Custom Checked Box (orange box with white tick) */
    .option-checkbox-box {
        width: 20px;
        height: 20px;
        border-radius: 4px;
        border: 2.5px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }

    .option-choice-row.selected .option-checkbox-box {
        background-color: #ff6b00;
        border-color: #ff6b00;
    }

    .option-checkbox-box i {
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: none;
    }

    .option-choice-row.selected .option-checkbox-box i {
        display: block;
    }

    /* Notes Area */
    .notes-section {
        padding: 20px;
        padding-bottom: 100px; /* buffer for bottom bar */
    }

    .notes-title {
        font-weight: 800;
        font-size: 13px;
        color: #231F20;
        margin-bottom: 2px;
    }

    .notes-subtitle {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .notes-textarea {
        width: 100%;
        height: 80px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13px;
        outline: none;
        resize: none;
        color: #231F20;
        font-weight: 500;
        transition: border-color 0.2s;
    }

    .notes-textarea:focus {
        border-color: #ff6b00;
    }

    /* Sticky Bottom Order Bar */
    .bottom-order-bar {
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 480px;
        background-color: #ffffff;
        border-top: 1px solid #dee2e6;
        padding: 14px 20px;
        z-index: 100;
        box-shadow: 0 -4px 15px rgba(0,0,0,0.04);
    }

    .qty-counter-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .qty-label {
        font-weight: 700;
        font-size: 13px;
        color: #231F20;
    }

    .qty-counter-controls {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .qty-circle-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #231F20;
        font-weight: 800;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s;
    }

    .qty-circle-btn:active {
        background-color: #f1f5f9;
        border-color: #94a3b8;
    }

    .qty-number {
        font-weight: 800;
        font-size: 14px;
        min-width: 12px;
        text-align: center;
    }

    .submit-order-btn {
        width: 100%;
        background-color: #ff4500; /* Solid Orange-Red */
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 0;
        text-align: center;
        cursor: pointer;
        transition: background-color 0.2s;
        box-shadow: 0 4px 12px rgba(255, 69, 0, 0.15);
    }

    .submit-order-btn:active {
        background-color: #e03d00;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form id="customizationForm" onsubmit="submitCustomization(event)">
        <input type="hidden" name="id" value="<?= esc($menu['id_item'] ?? $menu['id_paket']) ?>">
        <input type="hidden" name="tipe" value="<?= esc($tipe) ?>">

        <!-- Top full width image container -->
        <div class="detail-img-container">
            <img src="<?= esc($menu['gambar_url']) ?>" alt="Menu Image" class="detail-img">
            <a href="<?= base_url('menu') ?>" class="floating-close-btn">
                <i class="bi bi-x-lg"></i>
            </a>
            <button type="button" class="floating-expand-btn">
                <i class="bi bi-arrows-angle-expand"></i>
            </button>
        </div>

        <!-- Title and base price -->
        <div class="detail-info-box">
            <h1 class="detail-title"><?= esc($menu['nama_item'] ?? $menu['nama_paket']) ?></h1>
            <p class="detail-price">Rp<?= number_format($menu['harga'], 0, ',', '.') ?></p>
        </div>

        <!-- Customization option groups -->
        <?php foreach ($options as $optIdx => $option): ?>
            <?php 
                $grup = $option['grup']; 
                $choices = $option['pilihan'];
                $isNoodle = ($grup['id_grup'] == 2);
            ?>
            <div class="customization-section" data-group-id="<?= $grup['id_grup'] ?>" data-max-choices="<?= $grup['maks_pilihan'] ?>">
                <div class="section-header-row">
                    <div>
                        <h3 class="section-title"><?= esc($grup['nama_grup']) ?></h3>
                        <span class="section-subtitle">Harus dipilih maks. <?= $grup['maks_pilihan'] ?></span>
                    </div>
                    <!-- Green satisfied checkmark circle -->
                    <div class="section-satisfied-badge" id="satisfied-badge-<?= $grup['id_grup'] ?>">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>

                <!-- List of choices under this group -->
                <div class="options-choices-list">
                    <?php foreach ($choices as $choiceIdx => $choice): ?>
                        <?php
                            // Auto select first choice if only 1 option in group, or if dimsum/beverages defaults in packet
                            $isDefault = false;
                            if ($tipe === 'item' && $grup['id_grup'] == 1 && $choiceIdx === 0) {
                                $isDefault = true; 
                            } elseif ($tipe === 'paket') {
                                if ($grup['id_grup'] == 3 && $choice['id_pilihan'] == 9) $isDefault = true; // Udang Keju
                                if ($grup['id_grup'] == 4 && $choice['id_pilihan'] == 12) $isDefault = true; // Ice Orange
                            }
                        ?>
                        <div class="option-choice-row <?= $isDefault ? 'selected' : '' ?>" 
                             data-choice-id="<?= $choice['id_pilihan'] ?>"
                             onclick="selectChoice(this, <?= $grup['id_grup'] ?>, <?= $grup['maks_pilihan'] ?>)">
                            
                            <span class="option-label"><?= esc($choice['nama_pilihan']) ?></span>
                            
                            <!-- Custom tick box checkmark -->
                            <div class="option-checkbox-box">
                                <i class="bi bi-check"></i>
                            </div>
                            
                            <input type="checkbox" 
                                   name="customization[]" 
                                   value="<?= $choice['id_pilihan'] ?>" 
                                   class="d-none choice-checkbox"
                                   <?= $isDefault ? 'checked' : '' ?>>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Catatan / Notes Section -->
        <div class="notes-section">
            <h4 class="notes-title">Catatan</h4>
            <p class="notes-subtitle">Opsional</p>
            <textarea name="catatan" class="notes-textarea" placeholder="Contoh: Sedikit gula"></textarea>
        </div>

        <!-- Sticky Bottom Qty & Add Button -->
        <div class="bottom-order-bar">
            <div class="qty-counter-row">
                <span class="qty-label">Jumlah Pesanan</span>
                <div class="qty-counter-controls">
                    <div class="qty-circle-btn" onclick="updateQty('minus')">-</div>
                    <span id="qtyVal" class="qty-number">1</span>
                    <input type="hidden" name="qty" id="qtyInput" value="1">
                </div>
            </div>
            
            <button type="submit" class="submit-order-btn">
                Tambah Pesanan - <span id="totalPriceBtn">Rp<?= number_format($menu['harga'], 0, ',', '.') ?></span>
            </button>
        </div>
    </form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        const basePrice = <?= (float)$menu['harga'] ?>;
        let currentQty = 1;

        document.addEventListener('DOMContentLoaded', function() {
            // Run satisfaction badge check initially
            checkSatisfiedBadges();
        });

        function selectChoice(rowElement, groupId, maxChoices) {
            const list = rowElement.closest('.options-choices-list');
            const checkbox = rowElement.querySelector('.choice-checkbox');

            if (maxChoices === 1) {
                // Radio behavior: unselect all others in this list
                list.querySelectorAll('.option-choice-row').forEach(row => {
                    row.classList.remove('selected');
                    row.querySelector('.choice-checkbox').checked = false;
                });
                
                // Select this one
                rowElement.classList.add('selected');
                checkbox.checked = true;
            } else {
                // Standard checkbox toggle behavior
                rowElement.classList.toggle('selected');
                checkbox.checked = !checkbox.checked;
            }

            checkSatisfiedBadges();
        }

        function checkSatisfiedBadges() {
            document.querySelectorAll('.customization-section').forEach(section => {
                const groupId = section.getAttribute('data-group-id');
                const selectedCount = section.querySelectorAll('.option-choice-row.selected').length;
                const badge = document.getElementById(`satisfied-badge-${groupId}`);

                if (selectedCount > 0) {
                    badge.classList.add('active');
                } else {
                    badge.classList.remove('active');
                }
            });
        }

        function updateQty(action) {
            if (action === 'plus') {
                currentQty++;
            } else {
                if (currentQty > 1) currentQty--;
            }

            document.getElementById('qtyVal').textContent = currentQty;
            document.getElementById('qtyInput').value = currentQty;

            // Recalculate price
            const totalPrice = basePrice * currentQty;
            document.getElementById('totalPriceBtn').textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(totalPrice);
        }

        function submitCustomization(e) {
            e.preventDefault();

            // Validate that required sections (max_choice = 1) have at least 1 selection
            let isValid = true;
            document.querySelectorAll('.customization-section').forEach(section => {
                const title = section.querySelector('.section-title').textContent;
                const selectedCount = section.querySelectorAll('.option-choice-row.selected').length;
                if (selectedCount === 0) {
                    alert(`Silakan pilih kustomisasi untuk ${title} terlebih dahulu.`);
                    isValid = false;
                }
            });

            if (!isValid) return;

            const form = document.getElementById('customizationForm');
            const formData = new FormData(form);

            fetch('<?= base_url('cart/add') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Redirect back to menu page
                    window.location.href = '<?= base_url('menu') ?>';
                } else {
                    alert('Gagal: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            });
        }
    </script>
<?= $this->endSection() ?>
