<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>الصفحة الرئيسية</title>
    <link href="../config/_css/edit_code.css" rel="stylesheet" media="screen">
</head>

<body>
    <?php
        session_start();
        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
    <header id="mainHeader" style="padding: 45px; font-size: 1.2em;">
        <img src="../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <div class="main-header-text">
            <p class="main-title" style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p class="main-subtitle" style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p class="main-subtitle" style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="main_page.php" title="HomePage" class="current">الصفحة الرئيسية</a></li>
                <li class="dropdown"><a href="../controllers/insert/insert.php" class="dropbtn">صرف وتوريد جهاز</a>
                    <div class="dropdown-content">
                        <a href="../controllers/insert/input/insert_in.php">توريد جهاز</a>
                        <a href="../controllers/insert/output/insert_out.php">صرف جهاز</a>
                        <a href="../controllers/insert/output_2/insert_out2.php">صرف ثاني</a>
                        <a href="../controllers/insert/output/edit_out_1.php">نقل داخلى</a>
                        <a href="../controllers/insert/rubish/insert_rubish.php">تخريد جهاز</a>
                        <a href="../controllers/insert/discount/insert_discount.php">خصم جهاز</a>
                        <a href="../controllers/insert/back_device/back_device.php">ارتجاع جهاز</a>
                    </div>
                </li>
                <li class="dropdown"><a href="../controllers/insert_consumed/insert_consumed.php" class="dropbtn">صرف
                        وتوريد مستهلك</a>
                    <div class="dropdown-content">
                        <a href="../controllers/insert_consumed/input_consumed/insert_in_consumed.php">توريد مستهلك</a>
                        <a href="../controllers/insert_consumed/output_consumed/insert_out_consumed.php">صرف مستهلك</a>
                        <a href="../controllers/insert_consumed/output_consumed_2/insert_out2_consumed.php">صرف ثاني
                            مستهلك</a>
                    </div>
                </li>
                <li class="dropdown"><a href="../controllers/select/device/device.php" class="dropbtn">الاستعلامات</a>
                    <div class="dropdown-content">
                        <a href="../controllers/select/device/device.php">استعلام عن اجهزة</a>
                        <a href="../controllers/select/rubish/rubish.php"> استعلام عن الاجهزة فى التخريد</a>
                        <a href="../controllers/select/discount/discount.php">استعلام عن الاجهزة المخصومة</a>
                        <a href="../controllers/select/output_2/output_2.php"> استعلام عن عهدة الضباط</a>
                        <a href="../controllers/select/past_out_dir/past_out_dir.php">الاستعلام عن الجهات السابقة</a>
                        <a href="../controllers/select/back_device/back_device.php">الاستعلام عن الاجهزة المرتجعة </a>
                    </div>
                </li>
                <li class="dropdown"><a href="../controllers/select_consumed/consumed/consumed.php"
                        class="dropbtn">استعلامات المستهلك</a>
                    <div class="dropdown-content">
                        <a href="../controllers/select_consumed/consumed/consumed.php">استعلام عن مستهلك</a>
                    </div>
                </li>
                <?php if ($_SESSION['3ohda_userstate'] == "admin") { ?>
                <li class="dropdown"><a href="../controllers/update/update.php" class="dropbtn">ادارة قواعد البيانات</a>
                    <div class="dropdown-content">
                        <a href="../controllers/update/edit_users/user.php">ادارة المستخدمين</a>
                        <a href="../controllers/update/edit_code/code.php">تعديل اكواد</a>
                    </div>
                </li>
                <?php
                        }
                        ?>
                <li><a href="logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <h1 align="center">قاعدة بيانات عهده الحاسب الالى</h1><br>
    <?php
        } else {
            echo '<header id="mainHeader">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; ">الادارة العامة للأمانة القطاع&nbsp&nbsp&nbsp </p>
                <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>
    <!-- <br>
    <h2 style="position : relative;left : -500px"> عميد / </h2>
    <h2 style="position : relative;left : -600px"> أحمد بهاء الدين </h2>
    <h2 style="position : relative;left : -610px"> مدير ادارة تكنولوجيا المعلومات</h2>
    <br> -->

    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
</body>

</html>