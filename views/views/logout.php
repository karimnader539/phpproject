
<html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link href="../config/_css/edit_code.css" rel="stylesheet" media="screen">  
    </head>

    <body dir="rtl">

        <header id="mainHeader">
            <img src="../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
        </header>
        <?php
        session_start();
        if (isset($_SESSION["3ohda_userstate"])) {


            unset($_SESSION["3ohda_userstate"]);

            header('REFRESH:1;URL=../index.php');

            echo '<h1 align="center">تم تسجيل الخروج بنجاح  </h1>';
        } else {
            echo '<h2>لا يمكن الدخول الى هذه الصفحة مباشرة</h2>';
        }
        ?>


        <footer id="pageFooter">


            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>

    </body>
</html>
