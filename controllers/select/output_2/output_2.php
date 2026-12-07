<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"> 
        <title>query1</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
        <style>
            select{
                width: 300px;
            }
        </style>
    </head>

    <body>

        <header id="mainHeader">
            <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

            <nav class="main-nav">
                <ul>
                    <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                    <li><a href="../device/device.php" >استعلام عن اجهزة</a></li>
                    <li> <a href="../rubish/rubish.php" >   الاجهزة فى التخريد</a></li>
                    <li> <a href="../discount/discount.php" >  الاجهزة المخصومة</a></li> 
                    <li><a href="../output_2/output_2.php" class="current">    عهدة الضباط</a> </li>
                    <li><a href="../past_out_dir/past_out_dir.php" >  الجهات السابقة</a>
                    <li><a href="../back_device/back_device.php" >مرتجع</a>
                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <!-- ================================================================== -->
        <?php

        function selectView_onChange_out2($table, $attribute) {
            echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()'>";
            echo "<option value =''></option>";
            echo "<option value =3 > رئاسه القطاع </option>";
            echo "<option value =5 > ا.ع لرئاسه القوات </option>";
            echo "<option value =17 > ا.ع للامانه العامه</option>";
            echo "</select>";
        }

        function selectReceiverNames() {
            require_once "../../../config/connect.php";
            $sql = "SELECT out2_receiver_NM FROM out2_receiver ORDER BY out2_receiver_NM ASC";
            $result = mysql_query($sql);
            if (!$result) {
                die("Error fetching receiver names");
            }
            echo "<select name='out2_receiver_NM' id='out2_receiver_NM'>";
            echo "<option value =''></option>";
            while ($row = mysql_fetch_assoc($result)) {
                echo "<option value='" . $row['out2_receiver_NM'] . "'>" . $row['out2_receiver_NM'] . "</option>";
            }
            echo "</select>";
        }

        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        ?>

        <!-- // ========================= Query Form =================================================================-->

        <p  align="center"> <FONT FACE="arial" SIZE="6" ><B> الاستعلامات</B></FONT></p><br>

<form class ="form_output2" action="select_output_2.php" method="post" DIR="rtl">
    <fieldset style=" width: 60%"> <legend>بيانات التوريد</legend>
        <table DIR="rtl" >
            <tr>
                <td><b>نوع الاستعلام</b></td>
                <td>
                    <input type="radio" name="query_type" value="by_receiver" onclick="toggleQueryType()" checked> باسم المستلم
                    <input type="radio" name="query_type" value="by_dir" onclick="toggleQueryType()"> بالجهة الرئيسية والفرعية
                    <input type="radio" name="query_type" value="by_serial" onclick="toggleQueryType()"> بالرقم التسلسلي
                </td>
            </tr>
            <tr id="dir1_row"><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange_out2("dir1_output", "Dir1_NM") ?> </td></tr>
            <tr id="dir2_row"><td><b>الجهة الفرعية</td><td id="dir2"><select></select></td></tr>                             
            <tr id="receiver_row"><td><b>اسم المستلم</td><td id="reciever_NM"><?php selectReceiverNames(); ?></td></tr> 
            <tr id="serial_row" style="display:none"><td><b>الرقم التسلسلي للجهاز</b></td><td><input type="text" name="Serial_NO" id="Serial_NO" disabled></td></tr>
        </table>
    </fieldset>

    <fieldset style="width: 15%"> <legend> الاستعلام</legend>
        <table>                
            <tr><td><input type="submit" name="Submit_All" value="استعلام"></td></tr>
            <tr><td><input type="reset" value="استعلام جديد"></td></tr>
        </table>
    </fieldset>
</form>
<br> 

<!-- ========================== Script ========================================== -->

<script type="text/javascript">
    function SelectDir2() {
        var Dir1_ID = document.getElementById("Dir1_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("dir2").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?Dir1_ID=" + Dir1_ID, true);
        xmlhttp.send();
    }
    
    function Select_receiver_NM() {
        var Dir2_ID = document.getElementById("Dir2_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("reciever_NM").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?Dir2_ID=" + Dir2_ID, true);
        xmlhttp.send();
    }

    function toggleQueryType() {
        var queryType = document.querySelector('input[name="query_type"]:checked').value;
        var dir1Row = document.getElementById("dir1_row");
        var dir2Row = document.getElementById("dir2_row");
        var receiverRow = document.getElementById("receiver_row");
        var serialRow = document.getElementById("serial_row");
        var serialInput = document.getElementById("Serial_NO");
        if (queryType === "by_receiver") {
            dir1Row.style.display = "none";
            dir2Row.style.display = "none";
            receiverRow.style.display = "";
            serialRow.style.display = "none";
            serialInput.disabled = true;
            serialInput.required = false;
        } else {
            if (queryType === "by_serial") {
                dir1Row.style.display = "none";
                dir2Row.style.display = "none";
                receiverRow.style.display = "none";
                serialRow.style.display = "";
                serialInput.disabled = false;
                serialInput.required = true;
            } else {
                dir1Row.style.display = "";
                dir2Row.style.display = "";
                receiverRow.style.display = "none";
                serialRow.style.display = "none";
                serialInput.disabled = true;
                serialInput.required = false;
            }
        }
    }

    // Initialize the form based on the default selected query type
    toggleQueryType();
</script>
<footer id="pageFooter">
    <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
    <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
</footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>