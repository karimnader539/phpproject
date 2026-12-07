<html>
    <head>
        <meta charset="UTF-8">
        <title>Edit_Users</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
        <link href="../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">

    </head>

    <body dir="rtl">
        <?php
        session_start();
        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
                <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
                <?php if ($_SESSION['3ohda_userstate'] == "admin") { ?>

                    <nav class="main-nav">
                        <ul>  
                            <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                            <li><a href="user.php" title="edituser" class="current">ادارة المستخدمين</a></li>
                            <li class="dropdown"><a href="../edit_code/code.php" class="dropbtn" >تعديل اكواد</a>
                                <div class="dropdown-content">
                                    <a href="../edit_code/edit_input_dir/dir.php" >تعديل جهات التوريد</a>
                                    <a href="../edit_code/edit_maintainance_co/maintainance_co.php" >تعديل شركات الصيانة</a>
                                    <a href="../edit_code/edit_type/type.php">تعديل النوع</a>
                                    <a href="../edit_code/edit_model/model.php" >تعديل الماركة والموديل</a>
                                    <a href="../edit_code/edit_output_dir/dir.php" >تعديل جهات الصرف</a>
                                    <a href="../edit_code/edit_out2_receiver/out2_receiver.php">تعديل ظباط العهدة  </a>
  
                                </div>
                            </li>
                            <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                        </ul>
                    </nav>
                </header>
             <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6" ><B>تعديل المستخدمين</B></FONT></p>

                <?php
                require_once "../../../config/connect.php";
                require_once "../../../config/activity_logger.php";

                if (isset($_POST["edit"])) {


                    if ($_POST["edit"] == "حذف") {
                        if (filter_var($_POST["User_ID"], FILTER_VALIDATE_INT)) {
                            $User_ID = $_POST["User_ID"];
                            $oldUserRecord = activityLogReadRecord("user", $User_ID);
                            $sql = "delete from user where User_ID = $User_ID ";
                            $result = mysql_query($sql);
                            if (!$result)
                                die("Database access failed: " . mysql_error());
                            writeActivityLog(
                                "delete",
                                "user",
                                $User_ID,
                                "تم حذف حساب مستخدم",
                                $oldUserRecord,
                                null
                            );
                            echo "تم حذف المستخدم رقم" . $User_ID . "<br><br>";
                        } else {
                            echo 'خطأ فى الحذف' . "<br><br>";
                        }
                    } elseif ($_POST["edit"] == "تعديل") {
                        if (filter_var($_POST["User_ID"], FILTER_VALIDATE_INT) && filter_var($_POST["UserName"], FILTER_SANITIZE_STRING)) {
                            $User_ID = $_POST["User_ID"];
                            $UserName = $_POST["UserName"];
                            $Password = $_POST["Password"];
                            $state = $_POST["state"];
                            $oldUserRecord = activityLogReadRecord("user", $User_ID);
                            $sql = "update user set UserName = '$UserName', Password = '$Password', state = '$state'  where User_ID = $User_ID ";

                            $result = mysql_query($sql);
                            if (!$result)
                                die("Database access failed: " . mysql_error());
                            writeActivityLog(
                                "update",
                                "user",
                                $User_ID,
                                "تم تعديل حساب مستخدم",
                                $oldUserRecord,
                                activityLogReadRecord("user", $User_ID)
                            );
                            echo "تم تعديل المستخدم رقم" . $User_ID . "<br><br>";
                        } else {
                            echo 'خطأ فى  التعديل' . "<br><br>";
                        }
                    } elseif ($_POST["edit"] == "اضافة") {

                        if (filter_var($_POST["User_ID"], FILTER_VALIDATE_INT)) {

                            $User_ID = $_POST["User_ID"];
                        } else {

                            $sql = "select max(User_ID) from user";
                            $result = mysql_query($sql);
                            if (!$result)
                                die("Database access failed: " . mysql_error());
                            $row_data = mysql_fetch_row($result);
                            $User_ID = $row_data[0] + 1;
                        }
                        if (filter_var($_POST["UserName"], FILTER_SANITIZE_STRING)) {
                            $UserName = $_POST["UserName"];
                            $Password = $_POST["Password"];
                            $state = $_POST["state"];
                            $sql = " insert into user values ('$User_ID','$UserName','$Password','$state')";
                            $result = mysql_query($sql);
                            if (!$result)
                                die("Database access failed: " . mysql_error());
                            writeActivityLog(
                                "create",
                                "user",
                                $User_ID,
                                "تم إنشاء حساب مستخدم",
                                null,
                                activityLogReadRecord("user", $User_ID)
                            );
                            echo "تم اضافة المستخدم " . "<br><br>";
                        } else {
                            echo 'خطأ فى الاضافة' . "<br><br>";
                        }
                    }
                }
                $sql = "select * from user ORDER BY User_ID ASC";

                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());

                $row_count = mysql_num_rows($result);
                ?>





                <form dir="rtl"><table border='3' width='50%' dir="rtl"> <thead><tr><th>كود</th> <th>اسم المستخدم</th><th>كلمة المرور</th><th>الحالة</th> </tr></thead>
                        <?php
                        for ($i = 0; $i < $row_count; $i++) {
                            $row_data = mysql_fetch_row($result);
                            echo"<tr><td>" . $row_data[0] . "</td><td>" . $row_data[1] . "</td><td>" . $row_data[2] . "</td><td>" . $row_data[3] . "</td></tr>";
                        }
                        echo "</table></form>";
                        ?>


                        <P><form action="edituser.php" method="post" DIR="rtl">
                            <table>
                                <tr><td><input type="submit" name="update" value="حذف مستخدم"></td>
                                    <td> <input type="submit" name="update" value="تعديل مستخدم"></td>
                                    <td><input type="submit" name="update" value="اضافة مستخدم"></td></tr>
                            </table>
                        </form></p>


                        <?php
                    } else {
                        echo "</header>";
                        echo "<h1 align='center'> الصفحة غير متاحة لهذا المستخدم " . "<br></h1>";
                    }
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
