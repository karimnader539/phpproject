<?php

require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";


if (isset($_GET["Type_ID"])) {
    $Type_ID = intval($_GET["Type_ID"]);
    if ($Type_ID > 0 && !isAllowedDeviceType($Type_ID, false)) {
        http_response_code(400);
        die("الفئة المختارة غير تابعة لمنظومة الأجهزة.");
    }
    selectView("device_model", "Model_NM", $Type_ID, "search");
}
if (isset($_GET["Dir1_ID"])) {
    $Dir1_ID = $_GET["Dir1_ID"];
    selectView("dir2_output", "Dir2_NM", $Dir1_ID, "search");
}

if (isset($_GET["select_date"])) {
    if ($_GET["select_date"] == "date_equal") {
        echo '<tr><td>يوم</td><td><input type="date" name="Input_Date" > </td> </tr>  ';
    } else {
        echo '<tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
              <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>';
    }
}
if (isset($_GET["select_date2"])) {
    if ($_GET["select_date2"] == "date_equal") {
        echo '<tr><td>يوم</td><td><input type="date" name="Output_Date" > </td> </tr>  ';
    } else {
        echo '<tr><td>من</td><td><input type="date" name="Output_Date_AF" ></td></tr>
              <tr><td>الى</td><td><input type="date" name="Output_Date_BF" ></td></tr>';
    }
}




if (isset($_GET["display_table_NUM"])) {

    $display_table_NUM = $_GET["display_table_NUM"];
    if ($display_table_NUM == 3 || $display_table_NUM == 10) {
        //تقرير تفصيليى برصيد صنف
        echo '<fieldset class="tawrid_field"> <legend>بيانات التوريد</legend>
                <table DIR="rtl" >';
        echo '<tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام بالفئة </td><td>';
        selectView_onChange("device_type", "Type_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        echo '<select name="Model_NM" id="Model_NM"><option value=""></option></select>';
        echo'</td></tr>';
    } elseif ($display_table_NUM == 2 || $display_table_NUM == 4) {
        //يومية مخزن عددى وتفصيل
        echo '<fieldset class="tawrid_field"> <legend>بيانات التوريد</legend>               
                <table DIR="rtl">';
        echo '<tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام بالفئة </td><td>';
        selectView_onChange("device_type", "Type_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        echo '<select name="Model_NM" id="Model_NM"><option value=""></option></select>';
        echo'</td></tr>';
        echo '<tr><td>الاستعلام بتاريخ التوريد</td><td> <select name="select_date" id="select_date" onclick="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose">
                                <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                            </table></td></tr>';
    } elseif ($display_table_NUM == 7 || $display_table_NUM == 8) {
        // عهدة الادارات العامة
        echo '<fieldset class="tawrid_field"> <legend>بيانات التوريد</legend>                
                <table DIR="rtl" >';
        echo '<tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM");
        echo '</td></tr>';
        echo '<tr><td>&nbsp</td><td>&nbsp</td></tr>';
        echo '</table>
                
            </fieldset><br><br>';
    } elseif ($display_table_NUM == 1) {
        // عهدة الجهات الفرعية تفصيلي
        echo '<fieldset class="tawrid_field"> <legend>بيانات التوريد</legend>                
                    <table DIR="rtl">';
        echo '<tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM");
        echo '</td></tr>';
        echo '<tr><td>الجهة الفرعية</td><td id="dir2">';
        echo '<select name="Dir2_NM" id="Dir2_NM"><option value=""></option></select>';
        echo '</td></tr>  ';
        echo '<tr><td>&nbsp</td><td>&nbsp</td></tr>';

        echo '</table>               
            </fieldset>';
    } else {
        session_start();
        $userState = $_SESSION['3ohda_userstate'];
        echo '<fieldset class="tawrid_field"> <legend>بيانات التوريد</legend>               
                <table DIR="rtl">';
        echo'       
                    <tr><td>رقم مسلسل جهاز</td><td><input type="text" name="Serial_NO" ></td></tr>
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" name="NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" name="NO_2_Store" ></td></tr>
                    <tr><td>الاستعلام برقم الممارسة </td><td><input type="text" name="Practice_NO" ></td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>
                    <tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM", 0, "search");
        echo'</td></tr>
                    <tr><td>الاستعلام بشركة الصيانة </td><td>';
        selectView("Maintainance_CO", "Maintainance_CO_NM", 0, "search");
        echo'</td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr> 
                    <tr><td>الاستعلام بالفئة </td><td>';
        selectView_onChange("device_type", "Type_NM", "search");
        echo'</td></tr>
                    <tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        echo '<select name="Model_NM" id="Model_NM"><option value=""></option></select>';
        echo'</td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>                    
                    <tr><td>الاستعلام بتاريخ التوريد</td><td> <select name="select_date" id="select_date" onclick="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose">
                                <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                            </table></td></tr>';

        echo '         </table>                
            </fieldset>';

        echo '     
            <fieldset class="sarf_field" > <legend>بيانات الصرف</legend>
                <table>
                    <tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM", "search");
        echo '</td></tr>
                    <tr><td>الجهة الفرعية</td><td id="dir2">';
        echo '<select name="Dir2_NM" id="Dir2_NM"><option value=""></option></select>';
        echo '</td></tr>    
                    <tr><td>&nbsp</td><td>للبحث بالمعايير الاتية برجاء تغيير (البحث عن) الى(المصروف فقط) </td></tr>     
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>                   
                    <tr><td>الاستعلام بتاريخ الصرف</td><td> <select name="select_date2" id="select_date2" onclick="date_select2()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose2">
                                <tr><td>من</td><td><input type="date" name="Output_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Output_Date_BF" ></td></tr>
                            </table></td>
                    </tr>
                </table>                
            </fieldset>';
        if ($display_table_NUM == 5) {//استعلام شامل تفصيلي
            echo ' <div class="show_column_table"><p><h4> اختار الاعمدة للظهور</h4>
            <h5>بيانات التوريد</h5>
                <table border="2">
                    <tr><td><input TYPE="checkbox" name="C_Device_ID" CHECKED>مسلسل</td><td><input TYPE="checkbox" name="C_Dir_ID" CHECKED>جهة التوريد</td><td><input TYPE="checkbox" name="C_Type_ID" CHECKED>الفئة</td><td><input TYPE="checkbox" name="C_Model_ID" CHECKED>الماركة والموديل</td><td><input TYPE="checkbox" name="C_Serial_NO" CHECKED>المسلسل</td><td><input TYPE="checkbox" name="C_Screen_NO" >رقم الشاشة</td><td><input TYPE="checkbox" name="C_Practice_NO" CHECKED>رقم الممارسة</td><td><input TYPE="checkbox" name="C_Input_Date" CHECKED>تاريخ التوريد</td></tr>
                    <tr><td><input TYPE="checkbox" name="C_NO_1_Store" CHECKED>رقم 1 مخازن</td><td><input TYPE="checkbox" name="C_NO_2_Store" CHECKED>رقم 2 مخازن</td><td><input TYPE="checkbox" name="C_Input_PDF" CHECKED>تفصيلى</td><td><input TYPE="checkbox" name="C_Maintainance_CO_ID" CHECKED>شركة الصيانة</td><td><input TYPE="checkbox" name="C_Dir1_ID" CHECKED>الجهة الرئيسية</td><td><input TYPE="checkbox" name="C_Dir2_ID" CHECKED>الجهة الفرعية</td>';

            if ($userState == "admin") {
                echo '<td><input TYPE="checkbox" name="C_Edit">تعديل</td>';
            }

            echo'</tr></table>
                     <div id="out_search" ></div></div>';
        }
    }
}

if (isset($_GET['search_for'])) {

    $search_for = $_GET['search_for'];
    if ($search_for == 2) {
        echo' <h5>بيانات الصرف</h5>         
        <table border="1"><tr><td><input TYPE="checkbox" name="C_Output_Date">تاريخ الصرف</td><td><input TYPE="checkbox" name="C_OUT_NO_1_Store">رقم 1 مخازن (مصروف)</td><td><input TYPE="checkbox" name="C_OUT_NO_2_Store">رقم2 مخازن (مصروف)</td><td><input TYPE="checkbox" name="C_Output_PDF">سند الصرف</td></tr></table>';
    } else {
        echo '';
    }
}





