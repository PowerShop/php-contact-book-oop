<?php
require_once 'ContactBook.php';

$contactBook = new ContactBook();

// ดึงคำค้นหาจาก URL
$searchKeyword = $_GET['search'] ?? '';
$contacts = $contactBook->search($searchKeyword);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Book - สมุดรายชื่อติดต่อ</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .app-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .app-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 15px;
        }

        /* Search Bar */
        .search-container {
            background: white;
            padding: 12px 20px;
            border-bottom: 1px solid #e0e0e0;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .search-box {
            background: #f0f0f0;
            border-radius: 12px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-icon {
            font-size: 1.2rem;
            color: #999;
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-size: 1rem;
            color: #333;
        }

        .search-input::placeholder {
            color: #999;
        }

        .clear-search {
            background: #999;
            color: white;
            border: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }

        .clear-search:hover {
            background: #666;
        }

        /* Stats Bar */
        .stats {
            background: white;
            padding: 12px 20px;
            font-size: 0.9rem;
            color: #666;
            border-bottom: 1px solid #e0e0e0;
        }

        .stats strong {
            color: #667eea;
        }

        /* Contacts List */
        .contacts-list {
            background: white;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s ease;
            position: relative;
        }

        .contact-item:active {
            background: #f8f8f8;
        }

        .contact-item::after {
            content: '›';
            position: absolute;
            right: 20px;
            font-size: 1.5rem;
            color: #ccc;
            font-weight: 300;
        }

        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .contact-info {
            flex: 1;
            min-width: 0;
        }

        .contact-name {
            font-size: 1.05rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .contact-detail {
            font-size: 0.9rem;
            color: #999;
            display: flex;
            align-items: center;
            gap: 5px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Empty State */
        .no-results {
            background: white;
            padding: 80px 30px;
            text-align: center;
        }

        .no-results-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.2;
        }

        .no-results h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .no-results p {
            color: #999;
            font-size: 0.95rem;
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

        /* Alphabet Index */
        .alphabet-index {
            position: fixed;
            right: calc(50% - 240px + 5px);
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 2px;
            z-index: 50;
        }

        .alphabet-letter {
            font-size: 0.7rem;
            color: #667eea;
            font-weight: 600;
            padding: 2px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                max-width: 100%;
            }

            .bottom-nav {
                max-width: 100%;
            }

            .alphabet-index {
                right: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- App Header -->
        <div class="app-header">
            <div class="app-title">รายชื่อ</div>
            <div class="app-subtitle"><?= $contactBook->getTotalContacts() ?> รายการ</div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" class="search-box">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="ค้นหา" 
                    value="<?= htmlspecialchars($searchKeyword) ?>"
                >
                <?php if (!empty($searchKeyword)): ?>
                    <a href="index.php" class="clear-search">×</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Stats -->
        <?php if (!empty($searchKeyword)): ?>
            <div class="stats">
                พบ <strong><?= count($contacts) ?></strong> รายการจาก "<?= htmlspecialchars($searchKeyword) ?>"
            </div>
        <?php endif; ?>

        <!-- Contacts List -->
        <?php if (empty($contacts)): ?>
            <div class="no-results">
                <div class="no-results-icon">🔍</div>
                <h2>ไม่พบรายชื่อ</h2>
                <p>ลองค้นหาด้วยคำอื่นดูนะ</p>
            </div>
        <?php else: ?>
            <div class="contacts-list">
                <?php foreach ($contacts as $contact): ?>
                    <a href="detail.php?id=<?= $contact->getId() ?>" class="contact-item">
                        <div class="avatar">
                            <?= htmlspecialchars($contact->getAvatar()) ?>
                        </div>
                        <div class="contact-info">
                            <div class="contact-name">
                                <?= htmlspecialchars($contact->getName()) ?>
                            </div>
                            <div class="contact-detail">
                                <?= htmlspecialchars($contact->getFormattedPhone()) ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Alphabet Index -->
        <div class="alphabet-index">
            <?php foreach (range('A', 'Z') as $letter): ?>
                <div class="alphabet-letter"><?= $letter ?></div>
            <?php endforeach; ?>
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
