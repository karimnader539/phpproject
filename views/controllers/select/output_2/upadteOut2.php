<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Entry_Form</title>
    <style type="text/css">
    select {
        width: 300px
    }

    fieldset {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;

    }

    legend {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;
    }

    body {
        font-family: Arial, Tahoma;
        background: #EFEFEF;
    }
    </style>
    <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">

</head>

<body bgcolor="8FDFEF" dir="rtl">

    <!-- =================================================== -->
    <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";

        function selectView_onChange_out2($table, $attribute) {

            echo "<select name='Dir1_ID' id='Dir1_ID' onclick='SelectDir2()'>";
            echo "<option value =''></option>";
            echo "<option value =3 > رئاسه القطاع </option>";
            echo "<option value =5 > ا.ع لرئاسه القوات </option>";
            echo "<option value =17 > ا.ع للامانه العامه</option>";
        }

//        echo '<pre>';
//        print_r($_POST);
//        echo '<pre>';

    if (isset($_POST["upadteOut2_device"])) {
        if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة") {
            $out2_receiver_ID = $_POST["out2_receiver_ID"];
            $out2_receiver_NM = getName("out2_receiver", "out2_receiver_NM", "out2_receiver_ID", $out2_receiver_ID);

            $header = "<h2>نقل عهدة/ " . $out2_receiver_NM . " الى:</h2>";

            $hidden_input1 = '<input type="hidden" name="old_out2_receiver_ID" value="' . $out2_receiver_ID . '">';
            $hidden_input2 = '<input type="hidden" name="upadteOut2_device" value="' . $_POST["upadteOut2_device"] . '">';
            
        } elseif ($_POST["upadteOut2_device"] == "نقل") {
            $Serial_NO = $_POST["Serial_NO"];
            $Device_ID = getName("device", "Device_ID", "Serial_NO", "$Serial_NO");

            $header = "<h2>نقل عهدة الجهاز :  " . $Serial_NO . " </h2>";
            $hidden_input1 = '<input type="hidden" name="Device_ID" value="' . $Device_ID . '">';
            $hidden_input2 = '<input type="hidden" name="upadteOut2_device" value="' . $_POST["upadteOut2_device"] . '">';
        }
    }
        ?>
    <!-- =================================================== -->
    <header id="mainHeader">
        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

        <nav class="main-nav">
            <ul>
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>


    <?php 
        if (isset($_POST["deleteOut2_consumed_device"])) {
            $output_2_ID = $_POST["output_2_ID"];
            $Quantity = getName("consumed_output2", "Quantity", "output_2_ID", $output_2_ID);
            $Type_ID = getName("consumed_output2", "Type_ID", "output_2_ID", $output_2_ID);
            $Model_ID = getName("consumed_output2", "Model_ID", "output_2_ID", $output_2_ID);
            $out2_receiver_ID = getName("consumed_output2", "out2_receiver_ID", "output_2_ID", $output_2_ID);
            $Dir1_ID = getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
            $Dir2_ID = getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
//==================================================================================
            $dir_3ohda_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Dir1_ID='$Dir1_ID' AND Dir2_ID='$Dir2_ID' ";
            $sql = "select Quantity from consumed_dir_3ohda where $dir_3ohda_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_data = mysql_fetch_row($result);
            $dir_3ohda_Quantity = $row_data[0] + $Quantity;

            $sql = "update  consumed_dir_3ohda set Quantity = $dir_3ohda_Quantity WHERE $dir_3ohda_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo '<h4>' . 'تم تعديل عدد الصنف فى عهدة الجهة ' . '</h4>';
//==================================================================================
            $sql = "delete from consumed_output2 where output_2_ID=$output_2_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo '<h4>' . 'تم حذف التسجيل' . '</h4>';
            goto footer;
        } else {
            echo $header;
        }

        ?>
    <br>

    <form action="submit_updatdeOut2.php" method="post" DIR="rtl" enctype="multipart/form-data">
        <?php echo $hidden_input1;
            echo $hidden_input2;
            ?>
        <fieldset style="width: 50%">
            <legend>بيانات الظابط المنقول اليه</legend>
            <table width="100%">
                <tr>
                    <td><b>الجهة الرئيسية</td>
                    <td><?php selectView_onChange_out2("dir1_output", "Dir1_NM") ?> </td>
                </tr>
                <tr>
                    <td><b>الجهة الفرعية</td>
                    <td id="dir2"><select></select></td>
                </tr>
                <tr>
                    <td><b>اسم المستلم</td>
                    <td id="reciever_NM"><select></select></td>
                </tr>
                <tr>
                    <td><b>تاريخ الاستلام </td>
                    <td> <input type="date" name="OUT_2_DT"> </td>
                </tr>
                <tr>
                    <td><b>سند رقم 2 مخازن</td>
                    <td><input type="text" size="5" name="OUT_2_NO_2_Store" required></td>
                </tr>
                <tr>
                    <td><b> مرفق سند الاستلام</td>
                    <td><input type="file" name="OUT_2_PDF"> </td>
                </tr>
            </table>
        </fieldset>

        <br><br>
        <table>
            <tr>
                <td><input type="submit" name="update" value="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
            </tr>
        </table>
    </form>


    <script type="text/javascript">
    function SelectDir2() {
        var Dir1_ID = document.getElementById("Dir1_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("dir2").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "../../insert/output_2/step2Select.php?Dir1_ID=" + Dir1_ID, true);
        xmlhttp.send();
    }

    function Select_receiver_NM() {
        var Dir2_ID = document.getElementById("Dir2_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("reciever_NM").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "../../insert/output_2/step2Select.php?Dir2_ID=" + Dir2_ID, true);
        xmlhttp.send();
    }
    </script>
    <?php
        footer:
        ?>
    <br><br>
    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
</body>

</html>