<?php
session_start();
$loginError = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once "../config/connect.php";

    $username = isset($_POST["username"]) ? filter_var($_POST["username"], FILTER_SANITIZE_STRING) : "";
    $password = isset($_POST["password"]) ? filter_var($_POST["password"], FILTER_SANITIZE_STRING) : "";
    $username = mysql_real_escape_string($username);
    $password = mysql_real_escape_string($password);
    $sql = "SELECT User_ID, UserName, state FROM user WHERE UserName = '$username' AND Password = '$password'";

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }

    $row_data = mysql_fetch_row($result);
    if (is_array($row_data) && !empty($row_data[2])) {
        session_regenerate_id(true);
        $_SESSION['3ohda_userid'] = (int) $row_data[0];
        $_SESSION['3ohda_username'] = $row_data[1];
        $_SESSION['3ohda_userstate'] = $row_data[2];
        require_once "../config/activity_logger.php";
        writeActivityLog("login", "auth", null, "تم تسجيل الدخول بنجاح");
        header("Location: ../views/main_page.php");
        exit;
    }

    $loginError = "invalid_credentials";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>تسجيل الدخول — قطاع الأمن المركزي</title>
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
            .status-card {
                width: 100%;
                max-width: 440px;
                background: #ffffff;
                border: 1px solid #dce4f0;
                border-radius: 20px;
                box-shadow: 0 18px 44px rgba(10, 23, 48, 0.12);
                overflow: hidden;
                text-align: center;
            }
            .status-head {
                padding: 24px 24px 20px;
                background: linear-gradient(145deg, #060f20 0%, #0f2042 62%, #173c91 100%);
                color: #ffffff;
                border-bottom: 2px solid rgba(218, 182, 98, 0.45);
            }
            .status-head img {
                width: 74px;
                height: 86px;
                object-fit: contain;
                background: transparent;
                border: none;
                border-radius: 0;
                padding: 0;
                margin-bottom: 10px;
            }
            .status-head h1 { margin: 0; font-size: 1.25rem; }
            .status-head p { margin: 4px 0 0; font-size: 0.82rem; color: #efe0b4; }
            .status-body { padding: 28px 26px; }
            .err-msg {
                margin: 0 0 20px;
                padding: 12px 16px;
                border-radius: 10px;
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: #dc2626;
                font-size: 0.98rem;
                font-weight: 700;
            }
            .retry-btn {
                display: inline-block;
                padding: 11px 28px;
                border-radius: 10px;
                background: linear-gradient(135deg, #0f2042 0%, #1d4ed8 100%);
                color: #ffffff;
                text-decoration: none;
                font-weight: 700;
                font-size: 0.94rem;
            }
            .status-foot {
                padding: 12px 18px;
                border-top: 1px solid #edf2f8;
                background: #f8fafd;
                color: #64748b;
                font-size: 0.78rem;
            }
        </style>
    </head>
    <body dir="rtl">
        <main class="status-card">
            <header class="status-head">
                <img src="_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" decoding="async">
                <h1>قطاع الأمن المركزي</h1>
                <p>الإدارة العامة للأمانة • إدارة تكنولوجيا المعلومات</p>
            </header>
            <section class="status-body">
                <?php
                if ($loginError === "invalid_credentials") {
                    echo '<div class="err-msg">خطأ في اسم المستخدم أو كلمة المرور</div>';
                    echo '<a class="retry-btn" href="../index.php">المحاولة مرة أخرى</a>';
                } elseif ($_SERVER['REQUEST_METHOD'] != 'POST') {
                    echo '<div class="err-msg">لا يمكن الدخول إلى هذه الصفحة مباشرة</div>';
                    echo '<a class="retry-btn" href="../index.php">العودة لتسجيل الدخول</a>';
                }
                ?>
            </section>
            <footer class="status-foot">
                جميع الحقوق محفوظة لإدارة تكنولوجيا المعلومات بقطاع الأمن المركزي &copy; 2025
            </footer>
        </main>
    </body>
</html>