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
                        
                        <li> <a href="input_consumed/insert_in_consumed.php" >توريد مستهلك</a></li>
                        <li><a href="output_consumed/insert_out_consumed.php" >صرف مستهلك</a></li> 
                        <li><a href="output_consumed_2/insert_out2_consumed.php">صرف ثاني مستهلك</a></li> 
                      
                        <li><a href="../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>

           <h1 align="center">صرف وتوريد المستهلكات</h1>
            <section class="ent-module-grid">
                <a class="ent-module-card" href="input_consumed/insert_in_consumed.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><div class="ent-module-body"><h3>توريد مستهلك</h3><p>إضافة كميات جديدة لأرصدة مخزن المستهلكات.</p></div></a>
                <a class="ent-module-card" href="output_consumed/insert_out_consumed.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg></span><div class="ent-module-body"><h3>صرف مستهلك</h3><p>صرف كميات من المستهلكات للجهات والإدارات.</p></div></a>
                <a class="ent-module-card" href="output_consumed_2/insert_out2_consumed.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span><div class="ent-module-body"><h3>صرف ثاني مستهلك</h3><p>تسجيل تسليم المستهلكات للمستلمين الفرعيين.</p></div></a>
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
