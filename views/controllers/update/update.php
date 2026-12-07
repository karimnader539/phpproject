<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../config/_css/edit_code.css" rel="stylesheet" media="screen"> 
     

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
                        <li> <a href="edit_users/user.php" >ادارة المستخدمين</a></li>
                        <li class="dropdown"><a href="edit_code/code.php" class="dropbtn" >تعديل اكواد</a>
                                <div class="dropdown-content">
                                    <a href="edit_code/edit_input_dir/dir.php" >تعديل جهات التوريد</a>
                                    <a href="edit_code/edit_maintainance_co/maintainance_co.php" >تعديل شركات الصيانة</a>
                                    <a href="edit_code/edit_type/type.php">تعديل الانواع</a>                                 
                                    <a href="edit_code/edit_model/model.php" >تعديل الماركة والموديل</a>
                                    <a href="edit_code/edit_output_dir/dir.php" >تعديل جهات الصرف</a>  
                                    <a href="edit_code/edit_out2_receiver/out2_receiver.php">تعديل ظباط العهدة  </a>
                                    
                                </div>
                            </li>
                        
                        <li><a href="../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>
            <h1 align="center">ادارة قواعد البيانات</h1><br>
            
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

    
    
    
    
    