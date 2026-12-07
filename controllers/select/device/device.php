<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>query1</title>
    <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    <link href="../../../config/_css/device.css?v=20261201_v5" rel="stylesheet" media="screen">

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
                <li><a href="../device/device.php" class="current">استعلام عن اجهزة</a></li>
                <li> <a href="../rubish/rubish.php"> الاجهزة فى التخريد</a></li>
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
        session_start();
        $userState = $_SESSION['3ohda_userstate'];
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        ?>

    <!-- // ========================= Query Form =================================================================-->

    <p align="center">
        <FONT FACE="arial" SIZE="6"><B> الاستعلامات</B></FONT>
    </p><br>


    <form class="big_form" action="select_device.php" method="post" DIR="rtl">

        <div id="condition">

            <fieldset class="tawrid_field">
                <legend>بيانات التوريد</legend>
                <table DIR="rtl">
                    <tr>
                        <td>رقم مسلسل جهاز</td>
                        <td><input type="text" name="Serial_NO"></td>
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
                        <td>الاستعلام بالملاحظات</td>
                        <td><input type="text" name="Notes"></td>
                    </tr>
                    <tr>
                        <td>&nbsp</td>
                        <td>&nbsp</td>
                    </tr>
                    <tr>
                        <td>الاستعلام بجهة التوريد </td>
                        <td> <?php selectView("input_dir", "Dir_NM", 0, "search"); ?></td>
                    </tr>
                    <tr>
                        <td>الاستعلام بشركة الصيانة </td>
                        <td> <?php selectView("Maintainance_CO", "Maintainance_CO_NM", 0, "search"); ?></td>
                    </tr>
                    <tr>
                        <td>&nbsp</td>
                        <td>&nbsp</td>
                    </tr>
                    <tr>
                        <td>الاستعلام بالفئة </td>
                        <td> <?php selectView_onChange("device_type", "Type_NM", "search"); ?></td>
                    </tr>
                    <tr>
                        <td>الاستعلام الماركة و الموديل </td>
                        <td id="model"><select name="Model_NM" id="Model_NM"><option value=""></option></select></td>
                    </tr>
                    <tr>
                        <td>&nbsp</td>
                        <td>&nbsp</td>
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


            <fieldset class="sarf_field">
                <legend>بيانات الصرف</legend>

                <table>
                    <tr>
                        <td>الجهة الرئيسية</td>
                        <td> <?php selectView_onChange("dir1_output", "Dir1_NM", "search"); ?> </td>
                    </tr>
                    <tr>
                        <td>الجهة الفرعية</td>
                        <td id="dir2"><select name="Dir2_NM" id="Dir2_NM"><option value=""></option></select></td>
                    </tr>
                    <tr>
                        <td>&nbsp</td>
                        <td>للبحث بالمعايير الاتية برجاء تغيير (البحث عن) الى(المصروف فقط) </td>
                    </tr>
                    <tr>
                        <td>الاستعلام برقم سند 1 مخازن</td>
                        <td><input type="text" size="5" name="OUT_NO_1_Store"></td>
                    </tr>
                    <tr>
                        <td>الاستعلام برقم سند 2 مخازن</td>
                        <td><input type="text" size="5" name="OUT_NO_2_Store"></td>
                    </tr>
                    <tr>
                        <td>&nbsp</td>
                        <td>&nbsp</td>
                    </tr>
                    <tr>
                        <td>الاستعلام بتاريخ الصرف</td>
                        <td> <select name="select_date2" id="select_date2" onchange="date_select2()">
                                <option value="date_ between">فترة زمنية </option>
                                <option value="date_equal">تاريخ يوم</option>
                            </select>
                            <table id="date_choose2">
                                <tr>
                                    <td>من</td>
                                    <td><input type="date" name="Output_Date_AF"></td>
                                </tr>
                                <tr>
                                    <td>الى</td>
                                    <td><input type="date" name="Output_Date_BF"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <div class="show_column_table">
                <p>
                <h4> اختار الاعمدة للظهور</h4>
                <h5>بيانات التوريد</h5>
                <table border="2">
                    <tr>
                        <td><input TYPE="checkbox" name="C_Device_ID" CHECKED>مسلسل</td>
                        <td><input TYPE="checkbox" name="C_Dir_ID" CHECKED>جهة التوريد</td>
                        <td><input TYPE="checkbox" name="C_Type_ID" CHECKED>الفئة</td>
                        <td><input TYPE="checkbox" name="C_Model_ID" CHECKED>الماركة والموديل</td>
                        <td><input TYPE="checkbox" name="C_Serial_NO" CHECKED>المسلسل</td>
                        <td><input TYPE="checkbox" name="C_Screen_NO">رقم الشاشة</td>
                        <td><input TYPE="checkbox" name="C_Practice_NO" CHECKED>رقم الممارسة</td>
                        <td><input TYPE="checkbox" name="C_Input_Date" CHECKED>تاريخ التوريد</td>
                    </tr>
                    <tr>
                        <td><input TYPE="checkbox" name="C_NO_1_Store" CHECKED>رقم 1 مخازن</td>
                        <td><input TYPE="checkbox" name="C_NO_2_Store" CHECKED>رقم 2 مخازن</td>
                        <td><input TYPE="checkbox" name="C_Input_PDF" CHECKED>تفصيلى</td>
                        <td><input TYPE="checkbox" name="C_Maintainance_CO_ID" CHECKED>شركة الصيانة</td>
                        <td><input TYPE="checkbox" name="C_Dir1_ID" CHECKED>الجهة الرئيسية</td>
                        <td><input TYPE="checkbox" name="C_Dir2_ID" CHECKED>الجهة الفرعية</td>
                        <td><input TYPE="checkbox" name="C_Notes" CHECKED>ملاحظات</td>

                        <?php
                        if ($userState == "admin") {
                            echo '<td><input TYPE="checkbox" name="C_Edit">تعديل</td>';
                        }
                        ?>
                    </tr>
                </table>
                <div id="out_search">

                </div>

            </div>
        </div>


        <br>
        <div>
            <fieldset class="est2lam_feild">
                <legend> الاستعلام</legend>
                <table>
                    <tr>
                        <td>ظهور</td>
                        <td>
                            <select name="display_table" id="display_table_NUM" onclick="display_conditions()">
                                <option value="5">استعلام شامل تفصيلى</option>
                                <option value="6">استعلام شامل (عددي)</option>
                                <option value="9">استعلام حصري للفئات</option>
                                <option value="4" style="background: #ff6666">يومية مخزن عددية</option>
                                <option value="2" style="background: #ff6666">يومية مخزن تفصيلية </option>
                                <option value="7" style="background: #2c56ba "> عهدة الادارات العامة (عددى)</option>
                                <option value="8" style="background: #2c56ba "> عهدة الادارات العامة (تفصيلى)</option>
                                <option value="1" style="background: #e1d8b9 "> عهدة الجهات الفرعية (تفصيلي)</option>
                                <option value="3" style="background: #ddd">تقرير تفصيلى باجمالى برصيد صنف</option>
                                <option value="10" style="background: #ddd">تتبع صنف</option>
                            </select>
                        </td>
                        <td>البحث عن</td>
                        <td><select name="search_for" id="search_for" onclick="display_output_coloumn()">
                                <option value="1">كل الاجهزة</option>
                                <option value="2">المصروف فقط</option>
                            </select></td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td>اضافة عنوان </td>
                        <td><input type="text" name="report_title"></td>
                        <td>&nbsp&nbsp&nbsp</td>
                        <td><input type="submit" name="Submit_All" value="استعلام"> </td>
                        <td><input type="reset" value="استعلام جديد"></td>
                    </tr>
                </table>
                <table>
                </table>
            </fieldset>
        </div>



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
        xmlhttp.open("GET", "step2Select.php?Type_ID=" + Type_ID, true);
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

    function display_conditions() {
        var display_table_NUM = document.getElementById("display_table_NUM").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("condition").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?display_table_NUM=" + display_table_NUM, true);
        xmlhttp.send();

    }


    function display_output_coloumn() {
        var search_for = document.getElementById("search_for").value;
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("out_search").innerHTML = xmlhttp.responseText;
            }
        };
        xmlhttp.open("GET", "step2Select.php?search_for=" + search_for, true);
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
    </script>
    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>