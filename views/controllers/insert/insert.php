<!DOCTYPE html>


<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../config/_css/select_consumed.css" rel="stylesheet" media="screen"> 
     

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
            <h1 align="center">صرف وتوريد الاجهزة </h1><br>

            <!--            <img src="../config/_images/Main_Form.jpg">-->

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
    </body>
