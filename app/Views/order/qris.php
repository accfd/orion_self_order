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
    .qris-header {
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

    .qris-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px;
    }

    /* Timer section */
    .timer-container {
        text-align: center;
        padding: 24px 16px 12px 16px;
    }

    .timer-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .timer-countdown {
        font-size: 28px;
        font-weight: 800;
        color: #ff007f; /* pink/magenta countdown */
        letter-spacing: 1px;
    }

    /* QR Code Card */
    .qris-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin: 0 24px 20px 24px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .qris-brand-logo {
        width: 90px;
        height: auto;
        margin-bottom: 16px;
    }

    .qr-image-wrapper {
        border: 2px solid #231F20;
        border-radius: 8px;
        padding: 8px;
        background-color: #ffffff;
        margin-bottom: 16px;
        width: 200px;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qr-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .qris-merchant-name {
        font-weight: 800;
        font-size: 14px;
        color: #231F20;
        margin-bottom: 4px;
        text-transform: uppercase;
    }

    .qris-total-price {
        font-weight: 800;
        font-size: 18px;
        color: #ff6b00;
        margin: 0;
    }

    /* Action Buttons */
    .actions-row {
        display: flex;
        gap: 12px;
        margin: 0 24px 24px 24px;
    }

    .btn-status-check {
        flex: 1;
        background-color: #ff6b00;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 0;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.15);
        transition: background-color 0.2s;
    }

    .btn-status-check:active {
        background-color: #e05e00;
    }

    .btn-share-square {
        width: 48px;
        height: 48px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #231F20;
        font-size: 18px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-share-square:active {
        background-color: #f1f5f9;
    }

    /* Instructions Box */
    .instructions-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin: 0 24px 30px 24px;
    }

    .instructions-title {
        font-size: 13px;
        font-weight: 800;
        color: #231F20;
        margin-bottom: 12px;
        text-transform: uppercase;
    }

    .instruction-steps {
        padding-left: 20px;
        margin: 0;
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .instruction-steps li {
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .instruction-steps li:last-child {
        margin-bottom: 0;
    }

    /* Simulation Alert Floating */
    .simulation-box {
        background-color: #e6f7ff;
        border: 1.5px dashed #91d5ff;
        border-radius: 12px;
        padding: 16px;
        margin: 0 24px 40px 24px;
        text-align: center;
    }

    .simulation-title {
        font-weight: 800;
        font-size: 13px;
        color: #0050b3;
        margin-bottom: 6px;
    }

    .simulation-btn {
        background-color: #1890ff;
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: 800;
        font-size: 12px;
        padding: 8px 16px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .simulation-btn:active {
        background-color: #096dd9;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Header -->
    <div class="qris-header">
        <a href="<?= base_url('payment/' . $transaksi['id_transaksi']) ?>" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="qris-title">Pembayaran QRIS</h1>
    </div>

    <!-- Timer Countdown -->
    <div class="timer-container">
        <p class="timer-label">Selesaikan pembayaran dalam waktu</p>
        <span id="countdownTimer" class="timer-countdown">09:56</span>
    </div>

    <!-- QRIS QR Card -->
    <div class="qris-card">
        <!-- SVG QRIS merchant logo -->
        <svg class="qris-brand-logo" viewBox="0 0 160 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="160" height="50" rx="6" fill="#0D47A1"/>
            <text x="15" y="32" fill="#FFFFFF" font-family="'Poppins', sans-serif" font-weight="900" font-size="22" letter-spacing="1.5">QRIS</text>
            <path d="M125 15 L140 25 L125 35 Z" fill="#FFC107"/>
        </svg>

        <div class="qr-image-wrapper">
            <!-- Dynamically generated or fallback mockup QR code representing transaction info -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=Invoice:<?= esc($transaksi['nomor_invoice']) ?>" alt="QR Code QRIS" class="qr-image">
        </div>

        <h3 class="qris-merchant-name">MIE GACOAN - PADANG KHATIB</h3>
        <p class="qris-total-price">Rp<?= number_format($transaksi['total_akhir'], 0, ',', '.') ?></p>
    </div>

    <!-- Action Buttons -->
    <div class="actions-row">
        <button type="button" class="btn-status-check" onclick="checkStatus()">Cek Status Pembayaran</button>
        <button type="button" class="btn-share-square" onclick="shareQRIS()">
            <i class="bi bi-share"></i>
        </button>
    </div>

    <!-- Cara Pembayaran -->
    <div class="instructions-card">
        <h3 class="instructions-title">Cara Pembayaran</h3>
        <ol class="instruction-steps">
            <li>Ambil tangkapan layar (screenshot) kode QR QRIS di atas.</li>
            <li>Buka aplikasi m-banking atau e-wallet (GoPay, OVO, Dana, LinkAja) pilihan Anda.</li>
            <li>Pilih opsi bayar, lalu unggah (upload) tangkapan layar kode QR tadi dari galeri ponsel.</li>
            <li>Periksa nama merchant (MIE GACOAN - PADANG KHATIB) dan jumlah pembayaran, lalu selesaikan transaksi.</li>
        </ol>
    </div>

    <!-- Simulator Button for testing -->
    <div class="simulation-box">
        <div class="simulation-title">Panel Simulasi Pembayaran</div>
        <p class="text-muted fs-7 mb-2">Simulasikan pembayaran sukses untuk melanjutkan alur checkout.</p>
        <button type="button" class="simulation-btn" onclick="triggerSimulatePay()">BAYAR SEKARANG (SIMULASI)</button>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        // Start countdown timer from 10 minutes (600 seconds)
        let totalSeconds = 596; // 09:56

        const timerInterval = setInterval(function() {
            if (totalSeconds <= 0) {
                clearInterval(timerInterval);
                document.getElementById('countdownTimer').textContent = "00:00";
                alert("Waktu pembayaran QRIS telah habis. Silakan buat pesanan baru.");
                window.location.href = "<?= base_url('menu') ?>";
                return;
            }

            totalSeconds--;
            let mins = Math.floor(totalSeconds / 60);
            let secs = totalSeconds % 60;
            
            let minStr = mins < 10 ? '0' + mins : mins;
            let secStr = secs < 10 ? '0' + secs : secs;

            document.getElementById('countdownTimer').textContent = minStr + ':' + secStr;
        }, 1000);

        function checkStatus() {
            alert("Memeriksa status pembayaran... Silakan tekan tombol SIMULASI jika ingin langsung melunasi.");
        }

        function shareQRIS() {
            if (navigator.share) {
                navigator.share({
                    title: 'QRIS Mie Gacoan',
                    text: 'Selesaikan pembayaran pesanan Mie Gacoan Padang Khatib senilai Rp<?= number_format($transaksi['total_akhir'], 0, ',', '.') ?>',
                    url: window.location.href
                }).catch(err => console.log(err));
            } else {
                alert("Tautan QRIS disalin ke papan klip!");
            }
        }

        function triggerSimulatePay() {
            const formData = new FormData();
            formData.append('id_transaksi', '<?= esc($transaksi['id_transaksi']) ?>');

            fetch('<?= base_url('payment/simulate-pay') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alert("Simulasi Pembayaran Berhasil! Pesanan Anda telah lunas.");
                    // Redirect to cashier receipt / summary page (which shows paid status or code)
                    window.location.href = '<?= base_url('order/summary/' . $transaksi['id_transaksi']) ?>';
                } else {
                    alert("Gagal memproses simulasi: " + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert("Kesalahan jaringan.");
            });
        }
    </script>
<?= $this->endSection() ?>
