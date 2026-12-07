<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>query1</title>
    <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    <link href="../../../config/_css/sec_selectConsumed.css" rel="stylesheet" media="screen">

    
</head>

<body>

    <header id="mainHeader">
                <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px"> الادارة العامة للأمانة العامة </p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>


        <nav class="main-nav">
            <ul>
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="consumed.php" class="current">استعلامات</a></li>
                <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>

    </header>
    <!-- ================================================================== -->
    <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        ?>

    <!-- // ========================= Query Form =================================================================-->

    <p align="center">
        <FONT FACE="arial" SIZE="6"><B> الاستعلامات</B></FONT>
    </p><br>


    <form  class="form_output2" action="select_consumed.php" method="post" DIR="rtl">
        <?php if (isset($_GET['debug']) && $_GET['debug'] === '1') { ?>
        <input type="hidden" name="debug" value="1">
        <?php } ?>

        <div  id="display_consumed_condition">
            <fieldset style=" width: 50%">
                <legend>بيانات التوريد</legend>
                <table DIR="rtl">
                    <tr>
                        <td>الاستعلام بجهة التوريد </td>
                        <td> <?php selectView("input_dir", "Dir_NM", 0, "search"); ?></td>
                    </tr>
                    <tr>
                        <td>الاستعلام برقم سند 1 مخازن</td>
                        <td><input type="text" name="NO_1_Store"></td>
                    </tr>
                    <tr>
                        <td>الاستعلام برقم سند 2 مخازن</td>
                        <td><input type="text" name="NO_2_Store"></td>
                    </tr>
                    <tr>
                        <td>الاستعلام برقم الممارسة </td>
                        <td><input type="text" name="Practice_NO"></td>
                    </tr>

                    <tr>
                        <td>الاستعلام بالفئة </td>
                        <td> <?php selectConsumedDeviceType(0, "SelectModel()", false); ?></td>
                    </tr>
                    <tr>
                        <td>الاستعلام الماركة و الموديل </td>
                        <td id="model"><select></select></td>
                    </tr>
                    <tr>
                        <td>الاستعلام بتاريخ التوريد</td>
                        <td> <select name="select_date" id="select_date" onchange="date_select()">
                                <option value="date_ between">فترة زمنية </option>
                                <option value="date_equal">تاريخ يوم</option>
                            </select>
                            <table id="date_choose">
                                <tr>
                                    <td>من</td>
                                    <td><input type="date" name="Input_Date_AF"></td>
                                </tr>
                                <tr>
                                    <td>الى</td>
                                    <td><input type="date" name="Input_Date_BF"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </div>







        <fieldset style="top : 0px ; left : 0px; width: 20%; height: fit-content;">
            <legend> الاستعلام</legend>
            <table>
                <tr>
                    <td>اضافة عنوان<input name="report_title"></td>
                    <td>&nbsp&nbsp&nbsp&nbsp</td>
                </tr>
                <tr>
                    <td><select name="display_type" id="display_type" onchange="select_consumed()">
                            <option value="1">توريد مستهلكات</option>
                            <option value="2">منصرف مستهلكات</option>
                            <option value="3">رصيد مخزن المستهلكات</option>
                            <option value="4">عهدة المستهلكات (ضباط / جهات)</option>
                        </select></td>
                    <td><input type="submit" name="Submit_All" value="استعلام"></td>
                    <td><input type="reset" value="استعلام جديد"></td>
                </tr>
            </table>
        </fieldset>

    </form>
    <br>



    <!-- ========================== Script ========================================== -->



    <script type="text/javascript">
    function SelectModel() {
        var Type_ID = document.getElementById("Type_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("model").innerHTML = xmlhttp.responseText;
                console.log(xmlhttp.responseText);
            }
        };
        xmlhttp.open("GET", "step2Select.php?Type_ID=" + Type_ID + "&consumed=1", true);
        xmlhttp.send();
    }

    function SelectDir2() {
        var Dir1_ID = document.getElementById("Dir1_ID").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("dir2").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?Dir1_ID=" + Dir1_ID, true);
        xmlhttp.send();
    }


    function date_select() {
        var select_date = document.getElementById("select_date").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("date_choose").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?select_date=" + select_date, true);
        xmlhttp.send();
    }

    function date_select2() {
        var select_date2 = document.getElementById("select_date2").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("date_choose2").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?select_date2=" + select_date2, true);
        xmlhttp.send();
    }

    function select_consumed() {
        var display_type = document.getElementById("display_type").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("display_consumed_condition").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?display_type=" + display_type, true);
        xmlhttp.send();
    }
    </script>
    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>