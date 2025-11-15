<?php
/**
 * Task Manager - Database Configuration
 * Cấu hình kết nối database và session
 */

// Bắt đầu session với cấu hình bảo mật
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,  // Bảo vệ khỏi XSS
        'cookie_samesite' => 'Lax', // Bảo vệ CSRF
        'use_strict_mode' => true,  // Ngăn session fixation
    ]);
}

// Cấu hình database
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Kết nối database với PDO
try {
    $dsn = sprintf(
        "mysql:host=%s;dbname=%s;charset=%s",
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // Trong production, nên log lỗi thay vì hiển thị
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Hiển thị thông báo thân thiện cho user
    die('
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lỗi kết nối</title>
        <style>
            body {
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0;
                padding: 20px;
            }
            .error-container {
                background: white;
                border-radius: 20px;
                padding: 40px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                max-width: 500px;
                text-align: center;
            }
            .error-icon {
                font-size: 64px;
                margin-bottom: 20px;
            }
            h1 {
                color: #333;
                margin-bottom: 15px;
                font-size: 24px;
            }
            p {
                color: #666;
                line-height: 1.6;
                margin-bottom: 10px;
            }
            .error-code {
                background: #f5f5f5;
                padding: 15px;
                border-radius: 10px;
                margin-top: 20px;
                font-family: monospace;
                font-size: 14px;
                color: #c33;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="error-icon">⚠️</div>
            <h1>Không thể kết nối cơ sở dữ liệu</h1>
            <p>Xin lỗi, hệ thống đang gặp sự cố kết nối database.</p>
            <p>Vui lòng kiểm tra:</p>
            <ul style="text-align: left; color: #666;">
                <li>MySQL server đã được khởi động chưa</li>
                <li>Database "todo_app" đã được tạo chưa</li>
                <li>Thông tin kết nối trong config.php đã đúng chưa</li>
            </ul>
            <div class="error-code">
                Error: ' . htmlspecialchars($e->getMessage()) . '
            </div>
        </div>
    </body>
    </html>
    ');
}

/**
 * Helper function: Kiểm tra user đã đăng nhập chưa
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Helper function: Yêu cầu đăng nhập
 * Redirect về login page nếu chưa đăng nhập
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Helper function: Lấy thông tin user hiện tại
 * @param PDO $pdo
 * @return array|null
 */
function getCurrentUser($pdo) {
    if (!isLoggedIn()) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * Helper function: Escape HTML để tránh XSS
 * @param string $text
 * @return string
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Set timezone (tùy chọn)
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>