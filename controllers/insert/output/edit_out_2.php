<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <style type="text/css"></style>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    </head>

    <body dir="rtl">
        <!-- =================================================== -->
        <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        function selectInternalTransferDir1() {
            $sql = "SELECT Dir1_ID, Dir1_NM
                    FROM dir1_output
                    WHERE is_active=1 AND Dir1_ID NOT IN (3,5,17,20,21)
                    ORDER BY Dir1_NM ASC";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()'><option value=''></option>";
            while ($row = mysql_fetch_assoc($result)) {
                echo "<option value='" . (int) $row['Dir1_ID'] . "'>" . htmlspecialchars($row['Dir1_NM'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
            echo "</select>";
        }
        if (!isset($_POST["Serial_NO"]) || trim($_POST["Serial_NO"]) === "") {
            die("رقم مسلسل الجهاز غير صحيح");
        }
        $Serial_NO = trim($_POST["Serial_NO"]);
        $escapedSerialNo = mysql_real_escape_string($Serial_NO);
        $currentLocationQuery = mysql_query("SELECT Dir1_ID, Dir2_ID FROM device WHERE Serial_NO='$escapedSerialNo' LIMIT 1");
        if (!$currentLocationQuery) {
            die("Database access failed: " . mysql_error());
        }
        $currentLocation = mysql_fetch_assoc($currentLocationQuery);
        if (!$currentLocation) {
            die("رقم مسلسل الجهاز غير صحيح");
        }
        $currentDir1Id = (int) $currentLocation["Dir1_ID"];
        $currentDir2Id = (int) $currentLocation["Dir2_ID"];
        ?>
        <!-- =================================================== -->
        <header id="mainHeader">
                        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <nav class="main-nav">
                <ul>                                  
                    <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                    <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                    <li><a href="../output/insert_out.php" >صرف جهاز</a></li> 
                    <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                    <li><a href="../output/edit_out_1.php"  class="current">نقل داخلى</a></li> 
                    <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                    <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>    
                    <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 

                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <form class="form_output2" action="submit_edit_out.php" method ="post" DIR="rtl" enctype="multipart/form-data" onsubmit="return validateInternalTransfer();">
            <fieldset style="width: 50%">
                <legend>بيانات التوريد</legend>
                <table>
                    <tr><td><b> مسلسل الجهاز</b></td><td><?php echo htmlspecialchars($Serial_NO, ENT_QUOTES, 'UTF-8');?> </td> </tr> <tr><td><input type="hidden"  name="Serial_NO" value="<?php echo htmlspecialchars($Serial_NO, ENT_QUOTES, 'UTF-8');?>"> </td>
                    <tr><td><b>تاريخ الصرف </b></td><td> <input type="date" name="Output_Date"  > </td> </tr>
                    <tr><td><b>الجهة الرئيسية</b></td> <td><?php selectInternalTransferDir1(); ?> </td></tr>
                    <tr><td><b>الجهة الفرعية</b></td><td id="dir2"><?php // selectView("dir2_output", "Dir2_NM") ?></td></tr>
                    <tr><td><b>سند رقم  1 مخازن</b></td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td><b>سند رقم 2 مخازن</b></td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td><b>  مرفق سند الصرف</b></td><td><input type="file" name="Output_PDF" > </td> </tr>
                    <tr><td><b>ملاحظات النقل</b></td><td><textarea name="Notes" rows="3" cols="35"></textarea></td></tr>
                </table> 
            </fieldset>
            <fieldset><legend>ملاحظات الجهاز السابقة</legend><div id="device_notes_history"></div></fieldset>
            
            <table>
                <tr>
                    <td><input type="submit" name="update" value ="حفظ" align="top"> </td>   
                </tr>
            </table>                          
        </form>

        <script type="text/javascript">
            (function () {
                var serialNo = <?php echo json_encode($Serial_NO); ?>;
                var request = new XMLHttpRequest();
                request.onreadystatechange = function () {
                    if (this.readyState === 4) {
                        var history = document.getElementById("device_notes_history");
                        if (this.status === 200) {
                            history.innerHTML = this.responseText;
                        } else {
                            history.textContent = "تعذر تحميل ملاحظات الجهاز.";
                        }
                    }
                };
                request.open("GET", "../../../config/device_note_history.php?Serial_NO=" + encodeURIComponent(serialNo), true);
                request.send();
            })();

            function validateInternalTransfer() {
                var destinationDir1 = document.getElementById("Dir1_ID");
                var destinationDir2 = document.getElementById("Dir2_ID");
                if (destinationDir1 && destinationDir2 &&
                        parseInt(destinationDir1.value, 10) === <?php echo $currentDir1Id; ?> &&
                        parseInt(destinationDir2.value, 10) === <?php echo $currentDir2Id; ?>) {
                    alert("الجهاز موجود بالفعل في نفس الجهة، لم يتم تنفيذ النقل.");
                    return false;
                }
                return confirm("تأكيد");
            }

            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;

                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/step2Select.php?Dir1_ID=" + Dir1_ID + "&internal_transfer=1", true);
                xmlhttp.send();
            }

        </script>

        <br><br>
        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>