<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>query1</title>
    <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

<body>

    <header id="mainHeader">
        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>


        <nav class="main-nav">
            <ul>
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>

                <li><a href="../device/device.php">استعلام عن اجهزة</a></li>
                <li> <a href="../rubish/rubish.php"> الاجهزة فى التخريد</a></li>
                <li> <a href="../discount/discount.php" class="current"> الاجهزة المخصومة</a></li>
                <li><a href="../output_2/output_2.php"> عهدة الضباط</a> </li>
                <li><a href="../past_out_dir/past_out_dir.php"> الجهات السابقة</a>
                <li><a href="../back_device/back_device.php">مرتجع</a>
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


    <form class="form_output2" action="select_discount.php" method="post" DIR="rtl">
        <fieldset style="width: 25%">
            <legend>نوع الاستعلام</legend>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="serial" onclick="showSearchFields(this.value)">
                    <span style="margin-right: 10px; cursor: pointer;">البحث بالسيريال</span>
                </label>
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="no_store" onclick="showSearchFields(this.value)"
                        checked>
                    <span style="margin-right: 10px; cursor: pointer;">البحث برقم الإذن</span>
                </label>
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="type_model" onclick="showSearchFields(this.value)">
                    <span style="margin-right: 10px; cursor: pointer;">البحث بالفئة والموديل</span>
                </label>
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="date" onclick="showSearchFields(this.value)">
                    <span style="margin-right: 10px; cursor: pointer;">البحث بالتاريخ</span>
                </label>
            </div>
        </fieldset>
        <fieldset style="top: 350px; left: 50px; width: 40%">
            <legend>الاستعلام</legend>
            <table>
                <tr>
                    <td><input type="submit" name="Submit_All" value="استعلام"></td>
                    <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    <td>اضافة عنوان</td>
                    <td><input name="report_title"></td>
                </tr>
                <tr>
                    <td><input type="reset" value="استعلام جديد"></td>
                </tr>
            </table>
        </fieldset>
        <fieldset style="width: 40%" id="no_store_fields">
            <legend>بيانات رقم الإذن</legend>
            <table DIR="rtl">
                <tr>
                    <td>رقم الإذن</td>
                    <td><input type="text" name="NO_9_Store"></td>
                </tr>
            </table>
        </fieldset>
        <fieldset style="width: 40%" id="type_model_fields" style="display:none">
            <legend>بيانات الفئة والموديل</legend>
            <table DIR="rtl">
                <tr>
                    <td>الفئة</td>
                    <td><?php selectView_onChange("device_type", "Type_NM", "search") ?></td>
                </tr>
                <tr>
                    <td>الماركة والموديل</td>
                    <td id="model"><?php selectView("device_model", "Model_NM", 0, "search") ?></td>
                </tr>
            </table>
        </fieldset>

        <fieldset style="width: 40%" id="date_fields" style="display:none">
            <legend>بيانات التاريخ</legend>
            <table DIR="rtl">
                <tr>
                    <td>التاريخ</td>
                    <td>
                        <select name="select_date" id="select_date" onclick="date_select()">
                            <option value="date_ between">فترة زمنية</option>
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

        
        <fieldset style="width: 40%" id="serial_fields">
            <legend>بيانات السيريال</legend>
            <table DIR="rtl">
                <tr>
                    <td>رقم السيريال</td>
                    <td><input type="text" name="Serial_NO"></td>
                </tr>
            </table>
        </fieldset>
        <script type="text/javascript">
        // Call showSearchFields on page load to show default fieldset
        window.onload = function() {
            showSearchFields('Serial_NO');
        }
        </script>
    </form>
    <br>



    <!-- ========================== Script ========================================== -->



    <script type="text/javascript">
    function SelectModel() {
        var Type_ID = document.getElementById("Type_ID").value;
        document.getElementById("model").innerHTML = Type_ID;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("model").innerHTML = xmlhttp.responseText;
                console.log(xmlhttp.responseText);
            }
        };

        xmlhttp.open("GET", "../device/step2Select.php?Type_ID=" + Type_ID, true);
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
        xmlhttp.open("GET", "../device/step2Select.php?select_date=" + select_date, true);
        xmlhttp.send();
    }

    function showSearchFields(value) {
    document.getElementById('no_store_fields').style.display = 'none';
    document.getElementById('type_model_fields').style.display = 'none';
    document.getElementById('date_fields').style.display = 'none';
    document.getElementById('serial_fields').style.display = 'none';

    if (value === 'no_store') {
        document.getElementById('no_store_fields').style.display = 'block';
    } else if (value === 'type_model') {
        document.getElementById('type_model_fields').style.display = 'block';
    } else if (value === 'date') {
        document.getElementById('date_fields').style.display = 'block';
    } else if (value === 'serial') {
        document.getElementById('serial_fields').style.display = 'block';
    }
}

    </script>
    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>