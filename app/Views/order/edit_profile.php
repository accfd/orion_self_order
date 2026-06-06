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
    .edit-profile-header {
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

    .edit-profile-title {
        flex: 1;
        font-weight: 800;
        font-size: 16px;
        text-align: center;
        margin: 0;
        margin-right: 32px;
    }

    /* Form design card */
    .form-wrapper {
        padding: 24px 16px;
    }

    .form-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 16px;
    }

    .form-group-custom {
        margin-bottom: 20px;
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
        text-transform: uppercase;
        letter-spacing: 0.5px;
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

    /* Footer button */
    .edit-profile-footer {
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

    .save-profile-btn {
        width: 100%;
        background-color: #ff6b00;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 12px 0;
        text-align: center;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.15);
        transition: background-color 0.2s;
    }

    .save-profile-btn:active {
        background-color: #e05e00;
    }
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="<?= base_url('profile/edit/save') ?>" method="POST">
        <!-- Header -->
        <div class="edit-profile-header">
            <a href="<?= base_url('profile') ?>" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="edit-profile-title">Edit Profile</h1>
        </div>

        <div class="form-wrapper">
            <div class="form-card">
                <!-- Name Field -->
                <div class="form-group-custom">
                    <label>Name*</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" name="name" class="input-custom" placeholder="Nama Lengkap Anda" value="<?= esc($profil['nama'] ?? '') ?>" required>
                    </div>
                </div>

                <!-- Whatsapp Field -->
                <div class="form-group-custom">
                    <label>Whatsapp Number*</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-telephone"></i>
                        <input type="tel" name="whatsapp" class="input-custom" placeholder="Nomor WhatsApp Aktif" value="<?= esc($profil['telepon'] ?? '') ?>" required>
                    </div>
                </div>

                <!-- Email Field -->
                <div class="form-group-custom">
                    <label>Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="input-custom" placeholder="Alamat Email Anda" value="<?= esc($profil['email'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <div style="height: 100px;"></div> <!-- Spacer -->

        <!-- Sticky footer save button -->
        <div class="edit-profile-footer">
            <button type="submit" class="save-profile-btn">Save</button>
        </div>
    </form>
<?= $this->endSection() ?>
