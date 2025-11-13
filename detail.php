<?php
require_once 'ContactBook.php';

$contactBook = new ContactBook();

// ดึง ID จาก URL
$contactId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$contact = $contactBook->getContactById($contactId);

// ถ้าไม่พบรายชื่อติดต่อ redirect กลับไปหน้าแรก
if (!$contact) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($contact->getName()) ?> - Contact Detail</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            padding-bottom: 80px;
            max-width: 480px;
            margin: 0 auto;
            box-shadow: 0 0 40px rgba(0,0,0,0.1);
        }

        .container {
            width: 100%;
        }

        /* App Header */
        .app-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 20px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-button {
            background: rgba(255,255,255,0.2);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-size: 1.5rem;
            transition: all 0.2s ease;
            backdrop-filter: blur(10px);
        }

        .back-button:active {
            background: rgba(255,255,255,0.3);
            transform: scale(0.95);
        }

        .header-title {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        /* Profile Section */
        .profile-section {
            background: white;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 auto 20px;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .profile-name {
            font-size: 1.6rem;
            color: #333;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .profile-company {
            font-size: 1rem;
            color: #999;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            padding: 15px;
            gap: 10px;
            background: white;
            border-bottom: 8px solid #f5f5f5;
        }

        .action-btn {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 15px;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.2s ease;
        }

        .action-btn:active {
            background: #f8f8f8;
            transform: scale(0.98);
        }

        .action-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .action-btn.call .action-icon {
            background: #34c759;
            color: white;
        }

        .action-btn.message .action-icon {
            background: #667eea;
            color: white;
        }

        .action-btn.email .action-icon {
            background: #ff9500;
            color: white;
        }

        .action-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #666;
        }

        /* Contact Details */
        .details-section {
            background: white;
            margin-top: 8px;
        }

        .section-header {
            padding: 15px 20px 10px;
            font-size: 0.8rem;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .detail-row {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-icon {
            font-size: 1.3rem;
            min-width: 30px;
            text-align: center;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 3px;
        }

        .detail-value {
            font-size: 1rem;
            color: #333;
            word-break: break-word;
        }

        .detail-value a {
            color: #667eea;
            text-decoration: none;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            max-width: 480px;
            width: 100%;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding: 5px;
            text-decoration: none;
            color: #999;
            transition: all 0.2s ease;
        }

        .nav-item.active {
            color: #667eea;
        }

        .nav-icon {
            font-size: 1.5rem;
        }

        .nav-label {
            font-size: 0.7rem;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            body {
                max-width: 100%;
            }

            .bottom-nav {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- App Header -->
        <div class="app-header">
            <a href="index.php" class="back-button">‹</a>
            <div class="header-title">รายละเอียด</div>
        </div>

        <!-- Profile Section -->
        <div class="profile-section">
            <div class="profile-avatar">
                <?= htmlspecialchars($contact->getAvatar()) ?>
            </div>
            <h1 class="profile-name">
                <?= htmlspecialchars($contact->getName()) ?>
            </h1>
            <div class="profile-company">
                <?= htmlspecialchars($contact->getCompany()) ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="tel:<?= htmlspecialchars($contact->getPhone()) ?>" class="action-btn call">
                <div class="action-icon">📞</div>
                <div class="action-label">โทร</div>
            </a>
            <a href="sms:<?= htmlspecialchars($contact->getPhone()) ?>" class="action-btn message">
                <div class="action-icon">💬</div>
                <div class="action-label">ข้อความ</div>
            </a>
            <a href="mailto:<?= htmlspecialchars($contact->getEmail()) ?>" class="action-btn email">
                <div class="action-icon">✉️</div>
                <div class="action-label">อีเมล</div>
            </a>
        </div>

        <!-- Contact Details -->
        <div class="details-section">
            <div class="section-header">ข้อมูลการติดต่อ</div>
            
            <div class="detail-row">
                <div class="detail-icon">📱</div>
                <div class="detail-content">
                    <div class="detail-label">มือถือ</div>
                    <div class="detail-value">
                        <a href="tel:<?= htmlspecialchars($contact->getPhone()) ?>">
                            <?= htmlspecialchars($contact->getFormattedPhone()) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">✉️</div>
                <div class="detail-content">
                    <div class="detail-label">อีเมล</div>
                    <div class="detail-value">
                        <a href="mailto:<?= htmlspecialchars($contact->getEmail()) ?>">
                            <?= htmlspecialchars($contact->getEmail()) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="details-section">
            <div class="section-header">ข้อมูลเพิ่มเติม</div>
            
            <div class="detail-row">
                <div class="detail-icon">🏢</div>
                <div class="detail-content">
                    <div class="detail-label">บริษัท</div>
                    <div class="detail-value">
                        <?= htmlspecialchars($contact->getCompany()) ?>
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">📍</div>
                <div class="detail-content">
                    <div class="detail-label">ที่อยู่</div>
                    <div class="detail-value">
                        <?= nl2br(htmlspecialchars($contact->getAddress())) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <div class="bottom-nav">
            <a href="index.php" class="nav-item active">
                <div class="nav-icon">👥</div>
                <div class="nav-label">รายชื่อ</div>
            </a>
            <a href="#" class="nav-item">
                <div class="nav-icon">⭐</div>
                <div class="nav-label">รายการโปรด</div>
            </a>
            <a href="#" class="nav-item">
                <div class="nav-icon">📞</div>
                <div class="nav-label">ล่าสุด</div>
            </a>
            <a href="#" class="nav-item">
                <div class="nav-icon">⚙️</div>
                <div class="nav-label">ตั้งค่า</div>
            </a>
        </div>
    </div>
</body>
</html>
