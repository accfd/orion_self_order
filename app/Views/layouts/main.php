<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Orion Self Order - Mie Gacoan' ?></title>
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --gacoan-red: #E8000D;
            --gacoan-yellow: #F9C013;
            --gacoan-dark: #231F20;
            --gacoan-light: #F8F9FA;
            --gacoan-gray: #6C757D;
            --gacoan-card-bg: #FFFFFF;
            --gacoan-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --gacoan-border-radius: 16px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: var(--gacoan-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* Container simulating mobile viewport */
        .mobile-container {
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            background-color: var(--gacoan-light);
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .content-area {
            flex: 1;
            padding: 20px;
        }

        /* Buttons custom */
        .btn-gacoan-primary {
            background-color: var(--gacoan-red);
            color: white;
            border: none;
            border-radius: var(--gacoan-border-radius);
            font-weight: 600;
            padding: 12px 24px;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 15px rgba(232, 0, 13, 0.2);
        }

        .btn-gacoan-primary:hover, .btn-gacoan-primary:focus {
            background-color: #c0000a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(232, 0, 13, 0.3);
        }

        .btn-gacoan-secondary {
            background-color: var(--gacoan-yellow);
            color: var(--gacoan-dark);
            border: none;
            border-radius: var(--gacoan-border-radius);
            font-weight: 600;
            padding: 12px 24px;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 15px rgba(249, 192, 19, 0.2);
        }

        .btn-gacoan-secondary:hover, .btn-gacoan-secondary:focus {
            background-color: #dfa708;
            color: var(--gacoan-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249, 192, 19, 0.3);
        }

        .btn-gacoan-outline {
            background-color: transparent;
            color: var(--gacoan-red);
            border: 2px solid var(--gacoan-red);
            border-radius: var(--gacoan-border-radius);
            font-weight: 600;
            padding: 12px 24px;
            transition: all 0.2s ease-in-out;
        }

        .btn-gacoan-outline:hover {
            background-color: var(--gacoan-red);
            color: white;
        }

        /* Form elements */
        .form-control-gacoan {
            border-radius: var(--gacoan-border-radius);
            padding: 12px 16px;
            border: 1.5px solid #dee2e6;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-control-gacoan:focus {
            border-color: var(--gacoan-red);
            box-shadow: 0 0 0 0.25rem rgba(232, 0, 13, 0.15);
        }

        /* Custom styles from views */
        <?= $this->renderSection('styles') ?>
    </style>
</head>
<body>
    <div class="mobile-container">
        <!-- Main Content -->
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom script from views -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>
