<!DOCTYPE html>

<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
<link href="../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">

    </head>


    <body>


        <?php
        session_start();

        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
                <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع </p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>



                <nav class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" title="HomePage" >الصفحة الرئيسية</a></li>
                        <li><a href="edit_input_dir/dir.php" > جهات التوريد</a></li>
                        <li><a href="edit_maintainance_co/maintainance_co.php" > شركات الصيانة</a></li>
                        <li><a href="edit_type/type.php"> النوع</a></li>
                        <li><a href="edit_model/model.php" > الماركة والموديل</a></li>
                        <li><a href="edit_output_dir/dir.php" > جهات الصرف</a></li>    
                        <li><a href="edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>                                      


                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>
            <h1 align="center">إدارة الأكواد الأساسية</h1>
            <section class="ent-module-grid">
                <a class="ent-module-card" href="edit_model/model.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/></svg></span><div class="ent-module-body"><h3>الماركة والموديل والمستهلكات</h3><p>إدارة مستقلة لماركات وموديلات الأجهزة والأصناف المستهلكة.</p></div></a>
                <a class="ent-module-card" href="edit_type/type.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h10"/></svg></span><div class="ent-module-body"><h3>الأنواع</h3><p>إدارة أنواع الأجهزة وأنواع المستهلكات بشكل مفصول بالكامل.</p></div></a>
                <a class="ent-module-card" href="edit_input_dir/dir.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9 12 4l9 5v11H3V9Z"/></svg></span><div class="ent-module-body"><h3>جهات التوريد</h3><p>إضافة وتعديل جهات التوريد المعتمدة.</p></div></a>
                <a class="ent-module-card" href="edit_output_dir/dir.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg></span><div class="ent-module-body"><h3>جهات الصرف</h3><p>إدارة الإدارات الرئيسية والفرعية لجهات الصرف.</p></div></a>
                <a class="ent-module-card" href="edit_maintainance_co/maintainance_co.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4Z"/></svg></span><div class="ent-module-body"><h3>شركات الصيانة</h3><p>إدارة قائمة شركات ومراكز الصيانة المتعاقدة.</p></div></a>
                <a class="ent-module-card" href="edit_out2_receiver/out2_receiver.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span><div class="ent-module-body"><h3>ضباط العهدة</h3><p>إدارة بيانات ضباط ومستلمي العهدة.</p></div></a>
            </section>



            <?php
        } else {

            echo '<header id="mainHeader">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; ">الادارة العامة للأمانة القطاع&nbsp&nbsp&nbsp </p>
                <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../../../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>


        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>





