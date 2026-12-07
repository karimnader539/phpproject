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
                <li><a href="../device/device.php"> استعلام عن اجهزة</a></li>
                <li> <a href="../rubish/rubish.php" class="current"> الاجهزة فى التخريد</a></li>
                <li> <a href="../discount/discount.php"> الاجهزة المخصومة</a></li>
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

    <p align="center">
        <FONT FACE="arial" SIZE="6"><B>الاستعلامات</B></FONT>
    </p><br>

    <form class="form_output2" action="select_rubish.php" method="post" DIR="rtl">
        <fieldset style="width: 25%">
            <legend>نوع الاستعلام</legend>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="serial" onclick="showSearchFields(this.value)"
                        checked>
                    <span style="margin-right: 10px; cursor: pointer;">البحث بالسيريال</span>
                </label>
                <label style="cursor: pointer; padding: 5px;">
                    <input type="radio" name="search_type" value="no_store" onclick="showSearchFields(this.value)">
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
        <fieldset style="top : 350px ; left : 50px; width: 40%">
            <legend> الاستعلام</legend>
            <table>
                <tr>
                    <td>اضافة عنوان<input name="report_title"></td>
                    <td>&nbsp&nbsp&nbsp&nbsp</td>
                </tr>
                <tr>
                    <td><select name="display_type">
                            <option value="1"> تفصيلى</option>
                            <option value="2"> عددي</option>
                        </select></td>
                    <td><input type="submit" name="Submit_All" value="استعلام"></td>
                    <td><input type="reset" value="استعلام جديد"></td>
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


        <fieldset style="width: 40%" id="no_store_fields" style="display:none;">
            <legend>بيانات رقم الإذن</legend>
            <table DIR="rtl">
                <tr>
                    <td>رقم الإذن</td>
                    <td><input type="text" name="NO_8_Store"></td>
                </tr>
            </table>
        </fieldset>


        <fieldset style="width: 40%" id="type_model_fields" style="display:none;">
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
                    <td>نوع البحث بالتاريخ</td>
                    <td>
                        <select name="select_date" id="select_date" onchange="date_select()">
                            <option value="date_between">فترة زمنية</option>
                            <option value="date_equal">تاريخ يوم</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div id="date_choose">
                            <!-- سيتم تحديثه عن طريق JavaScript -->
                        </div>
                    </td>
                </tr>
            </table>
        </fieldset>


    </form>

    <script type="text/javascript">
    function showSearchFields(value) {
        document.getElementById('serial_fields').style.display = 'none';
        document.getElementById('no_store_fields').style.display = 'none';
        document.getElementById('type_model_fields').style.display = 'none';
        document.getElementById('date_fields').style.display = 'none';

        if (value === 'serial') {
            document.getElementById('serial_fields').style.display = 'block';
        } else if (value === 'no_store') {
            document.getElementById('no_store_fields').style.display = 'block';
        } else if (value === 'type_model') {
            document.getElementById('type_model_fields').style.display = 'block';
        } else if (value === 'date') {
            document.getElementById('date_fields').style.display = 'block';
        }
    }

    function SelectModel() {
        var Type_ID = document.getElementById("Type_ID").value;

        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("model").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "../device/step2Select.php?Type_ID=" + Type_ID, true);
        xmlhttp.send();
    }

    function date_select() {
        const dateType = document.getElementById("select_date").value;
        const dateChoose = document.getElementById("date_choose");

        if (dateType === "date_equal") {
            dateChoose.innerHTML = `
                <table border="1" style="width: 100%">
                    <tr>
                        <td>التاريخ</td>
                        <td><input type="date" name="Input_Date" required></td>
                    </tr>
                </table>`;
        } else if (dateType === "date_between") {
            dateChoose.innerHTML = `
                <table border="1" style="width: 100%">
                    <tr>
                        <td>من</td>
                        <td><input type="date" name="Input_Date_AF" required></td>
                    </tr>
                    <tr>
                        <td>الى</td>
                        <td><input type="date" name="Input_Date_BF" required></td>
                    </tr>
                </table>`;
        }
    }

    window.onload = function() {
        showSearchFields('serial');
    }
    </script>

    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>