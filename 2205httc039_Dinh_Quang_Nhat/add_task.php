<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'] ?: null;
    $status = $_POST['status'] ?? 'pending';
    
    // Validation
    if (empty($title)) {
        $error = "Tiêu đề không được để trống!";
    } elseif (strlen($title) > 200) {
        $error = "Tiêu đề không được quá 200 ký tự!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_SESSION['user_id'],
                $title,
                $description,
                $due_date,
                $status
            ]);
            $success = "Thêm công việc thành công! Đang chuyển hướng...";
            header("refresh:1;url=dashboard.php");
        } catch (PDOException $e) {
            $error = "Có lỗi xảy ra. Vui lòng thử lại!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm công việc - Task Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .form-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .form-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .form-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group label .required {
            color: #f44336;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input,
        .input-wrapper textarea,
        .input-wrapper select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
        }

        .input-wrapper textarea {
            min-height: 120px;
            resize: vertical;
        }

        .input-wrapper input:focus,
        .input-wrapper textarea:focus,
        .input-wrapper select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .hint-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c33;
            animation: shake 0.5s ease;
        }

        .success-message {
            background: #efe;
            color: #2a7;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #2a7;
            animation: slideDown 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .btn:active {
            transform: translateY(0);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .back-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .status-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .status-option {
            position: relative;
        }

        .status-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .status-option label {
            display: block;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            font-weight: 500;
        }

        .status-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .status-option label:hover {
            border-color: #667eea;
        }

        @media (max-width: 480px) {
            .form-container {
                border-radius: 15px;
            }
            
            .form-header {
                padding: 25px 20px;
            }
            
            .form-header h1 {
                font-size: 24px;
            }
            
            .form-body {
                padding: 30px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .status-selector {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>➕ Thêm công việc mới</h1>
            <p>Tạo công việc để quản lý tốt hơn</p>
        </div>
        
        <div class="form-body">
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    ✓ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">
                        Tiêu đề công việc <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            placeholder="Ví dụ: Hoàn thành báo cáo tháng"
                            required
                            maxlength="200"
                            value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                        >
                    </div>
                    <div class="hint-text">Tối đa 200 ký tự</div>
                </div>
                
                <div class="form-group">
                    <label for="description">Mô tả chi tiết</label>
                    <div class="input-wrapper">
                        <textarea 
                            id="description" 
                            name="description" 
                            placeholder="Mô tả chi tiết về công việc này..."
                        ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="hint-text">Ghi chú thêm thông tin nếu cần</div>
                </div>
                
                <div class="form-group">
                    <label for="due_date">Hạn hoàn thành</label>
                    <div class="input-wrapper">
                        <input 
                            type="date" 
                            id="due_date" 
                            name="due_date"
                            min="<?php echo date('Y-m-d'); ?>"
                            value="<?php echo htmlspecialchars($_POST['due_date'] ?? ''); ?>"
                        >
                    </div>
                    <div class="hint-text">Để trống nếu không có hạn cụ thể</div>
                </div>
                
                <div class="form-group">
                    <label>Trạng thái ban đầu</label>
                    <div class="status-selector">
                        <div class="status-option">
                            <input type="radio" id="status_pending" name="status" value="pending" checked>
                            <label for="status_pending">⏳ Chờ xử lý</label>
                        </div>
                        <div class="status-option">
                            <input type="radio" id="status_progress" name="status" value="in_progress">
                            <label for="status_progress">🔄 Đang làm</label>
                        </div>
                        <div class="status-option">
                            <input type="radio" id="status_completed" name="status" value="completed">
                            <label for="status_completed">✅ Hoàn thành</label>
                        </div>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        💾 Lưu công việc
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        ❌ Hủy bỏ
                    </a>
                </div>
            </form>
            
            <div class="back-link">
                <a href="dashboard.php">← Quay lại Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>