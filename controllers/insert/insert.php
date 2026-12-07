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
                        
                        <li> <a href="input/insert_in.php" >توريد جهاز</a></li>
                        <li><a href="output/insert_out.php" >صرف جهاز</a></li> 
                        <li><a href="output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="output/edit_out_1.php" >نقل جهاز</a></li>  
                        <li><a href="rubish/insert_rubish.php" >تخريد جهاز</a></li> 
                        <li><a href="discount/insert_discount.php" >خصم جهاز</a></li>
                        <li><a href="back_device/back_device.php" >ارتجاع جهاز</a></li> 
                        <li><a href="../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>
            <h1 align="center">صرف وتوريد الأجهزة</h1>
            <section class="ent-module-grid">
                <a class="ent-module-card" href="input/insert_in.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><div class="ent-module-body"><h3>توريد جهاز</h3><p>تسجيل أجهزة جديدة داخل مخزن الأجهزة.</p></div></a>
                <a class="ent-module-card" href="output/insert_out.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg></span><div class="ent-module-body"><h3>صرف جهاز</h3><p>صرف الأجهزة من المخزن إلى الإدارات والجهات.</p></div></a>
                <a class="ent-module-card" href="output_2/insert_out2.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span><div class="ent-module-body"><h3>صرف ثاني</h3><p>تسليم الأجهزة لعهدة الضباط والمستلمين.</p></div></a>
                <a class="ent-module-card" href="output/edit_out_1.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 16V4m0 0L3 8m4-4 4 4M17 8v12m0 0 4-4m-4 4-4-4"/></svg></span><div class="ent-module-body"><h3>نقل داخلي</h3><p>نقل عهدة جهاز بين الإدارات والجهات المختلفة.</p></div></a>
                <a class="ent-module-card" href="rubish/insert_rubish.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></span><div class="ent-module-body"><h3>تخريد جهاز</h3><p>تحويل الأجهزة التالفة خارج الخدمة للتخريد.</p></div></a>
                <a class="ent-module-card" href="discount/insert_discount.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg></span><div class="ent-module-body"><h3>خصم جهاز</h3><p>تسجيل عمليات خصم الأجهزة من العهدة.</p></div></a>
                <a class="ent-module-card" href="back_device/back_device.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg></span><div class="ent-module-body"><h3>ارتجاع جهاز</h3><p>إعادة الأجهزة المرتجعة إلى المخزن أو الصيانة.</p></div></a>
                <a class="ent-module-card" href="inventory.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><rect x="6" y="14" width="12" height="8"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/></svg></span><div class="ent-module-body"><h3>الجرد والطباعة</h3><p>إعداد وطباعة كشوف الجرد المعتمدة.</p></div></a>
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
