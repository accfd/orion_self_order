<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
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
            --gacoan-dark: #231F20;
            --gacoan-light: #F8F9FA;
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
            align-items: center;
        }
        .error-container {
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            background-color: var(--gacoan-light);
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            text-align: center;
        }
        .error-icon {
            font-size: 80px;
            color: var(--gacoan-red);
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        .error-title {
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--gacoan-dark);
        }
        .error-message {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .btn-retry {
            background-color: var(--gacoan-red);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 30px;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(232, 0, 13, 0.2);
            transition: all 0.2s;
        }
        .btn-retry:hover {
            background-color: #c0000a;
            color: white;
            transform: translateY(-2px);
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <i class="bi bi-qr-code-scan error-icon"></i>
        <div class="error-title">QR Code Tidak Valid</div>
        <div class="error-message"><?= esc($message) ?></div>
        <a href="javascript:window.location.reload()" class="btn-retry">
            <i class="bi bi-arrow-clockwise me-2"></i>Coba Lagi
        </a>
    </div>
</body>
</html>
