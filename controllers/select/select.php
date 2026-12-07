<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen"> 


    </head>
    <body>

        <?php
        session_start();

        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
                        <img src="../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع </p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

                <nav class="main-nav">
                    <ul>
                        <li><a href="../../index.php" title="HomePage" >الصفحة الرئيسية</a></li>
                        <li><a href="device/device.php" >استعلام عن اجهزة</a></li>
                        <li> <a href="rubish/rubish.php" > استعلام عن الاجهزة فى التخريد</a></li>
                        <li> <a href="discount/discount.php" >استعلام عن الاجهزة المخصومة</a></li> 
                        <li><a href="output_2/output_2.php" > استعلام عن  عهدة الضباط</a> </li>
                        <li><a href="past_out_dir/past_out_dir.php" >الاستعلام عن الجهات السابقة</a>

                        <li><a href="../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>
            <h1 align="center">الاستعلامات والتقارير</h1>
            <section class="ent-module-grid">
                <a class="ent-module-card" href="device/device.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></span><div class="ent-module-body"><h3>استعلام عن أجهزة</h3><p>بحث تفصيلي في سجل الأجهزة والمخزن والعهدة.</p></div></a>
                <a class="ent-module-card" href="../select_consumed/consumed/consumed.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/></svg></span><div class="ent-module-body"><h3>استعلام عن مستهلكات</h3><p>تقارير أرصدة وحركات منظومة المستهلكات.</p></div></a>
                <a class="ent-module-card" href="rubish/rubish.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></span><div class="ent-module-body"><h3>الأجهزة في التخريد</h3><p>عرض وتتبع الأجهزة المحولة للتخريد.</p></div></a>
                <a class="ent-module-card" href="discount/discount.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg></span><div class="ent-module-body"><h3>الأجهزة المخصومة</h3><p>استعراض سجل الأجهزة المخصومة من العهدة.</p></div></a>
                <a class="ent-module-card" href="output_2/output_2.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span><div class="ent-module-body"><h3>عهدة الضباط</h3><p>الاستعلام عن العهدة المسلمة للضباط والمستلمين.</p></div></a>
                <a class="ent-module-card" href="past_out_dir/past_out_dir.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg></span><div class="ent-module-body"><h3>الجهات السابقة</h3><p>تتبع تاريخ تنقل الأجهزة بين الإدارات السابقة.</p></div></a>
                <a class="ent-module-card" href="back_device/back_device.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg></span><div class="ent-module-body"><h3>الأجهزة المرتجعة</h3><p>سجل عمليات الارتجاع والصيانة المرتبطة بها.</p></div></a>
            </section>

            <?php
        } else {

            echo '<header id="mainHeader">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; ">الادارة العامة للأمانة القطاع&nbsp&nbsp&nbsp </p>
                <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>


        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>





