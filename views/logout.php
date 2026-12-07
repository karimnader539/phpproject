<?php
session_start();
if (isset($_SESSION["3ohda_userstate"])) {
    if (!empty($_SESSION["3ohda_userid"]) || !empty($_SESSION["3ohda_username"])) {
        require_once "../config/activity_logger.php";
        writeActivityLog("logout", "auth", null, "تم تسجيل الخروج بنجاح");
    }
    $_SESSION = array();
    session_destroy();
    header('Refresh:1;URL=../index.php');
    $logoutSuccess = true;
} else {
    $logoutSuccess = false;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>تسجيل الخروج — قطاع الأمن المركزي</title>
        <style>
            *, *::before, *::after { box-sizing: border-box; }
            body {
                margin: 0;
                min-height: 100vh;
                padding: 24px 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                direction: rtl;
                font-family: 'Cairo', 'Segoe UI', Tahoma, Arial, sans-serif;
                background: linear-gradient(150deg, #fafcff 0%, #f2f5fb 52%, #e7eef9 100%);
                color: #0c172a;
            }
            .logout-card {
                width: 100%;
                max-width: 430px;
                background: #ffffff;
                border: 1px solid #dce4f0;
                border-radius: 20px;
                box-shadow: 0 18px 44px rgba(10, 23, 48, 0.12);
                overflow: hidden;
                text-align: center;
            }
            .logout-head {
                padding: 24px 24px 20px;
                background: linear-gradient(145deg, #060f20 0%, #0f2042 62%, #173c91 100%);
                color: #ffffff;
                border-bottom: 2px solid rgba(218, 182, 98, 0.45);
            }
            .logout-head img {
                width: 74px;
                height: 86px;
                object-fit: contain;
                background: transparent;
                border: none;
                border-radius: 0;
                padding: 0;
                margin-bottom: 10px;
            }
            .logout-head h1 { margin: 0; font-size: 1.25rem; }
            .logout-head p { margin: 4px 0 0; font-size: 0.82rem; color: #efe0b4; }
            .logout-body { padding: 28px 26px; }
            .logout-msg {
                margin: 0 0 18px;
                padding: 12px 16px;
                border-radius: 10px;
                font-weight: 700;
                font-size: 0.98rem;
            }
            .logout-ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #059669; }
            .logout-warn { background: #fffbeb; border: 1px solid #fde68a; color: #b45309; }
            .back-btn {
                display: inline-block;
                padding: 10px 24px;
                border-radius: 10px;
                background: linear-gradient(135deg, #0f2042 0%, #1d4ed8 100%);
                color: #ffffff;
                text-decoration: none;
                font-weight: 700;
                font-size: 0.9rem;
            }
            .logout-foot {
                padding: 12px 18px;
                border-top: 1px solid #edf2f8;
                background: #f8fafd;
                color: #64748b;
                font-size: 0.78rem;
            }
        </style>
    </head>
    <body dir="rtl">
        <main class="logout-card">
            <header class="logout-head">
                <img src="../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" decoding="async">
                <h1>قطاع الأمن المركزي</h1>
                <p>الإدارة العامة للأمانة • إدارة تكنولوجيا المعلومات</p>
            </header>
            <section class="logout-body">
                <?php
                if ($logoutSuccess) {
                    echo '<div class="logout-msg logout-ok">تم تسجيل الخروج بنجاح</div>';
                    echo '<a class="back-btn" href="../index.php">تسجيل الدخول مرة أخرى</a>';
                } else {
                    echo '<div class="logout-msg logout-warn">لا يمكن الدخول إلى هذه الصفحة مباشرة</div>';
                    echo '<a class="back-btn" href="../index.php">العودة للصفحة الرئيسية</a>';
                }
                ?>
            </section>
            <footer class="logout-foot">
                جميع الحقوق محفوظة لإدارة تكنولوجيا المعلومات بقطاع الأمن المركزي &copy; 2025
            </footer>
        </main>
        <script>
            try {
                sessionStorage.removeItem("ohda_role");
                sessionStorage.removeItem("ohda_username");
            } catch (e) {}
        </script>
    </body>
</html>
