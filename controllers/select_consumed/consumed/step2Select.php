<?php

require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";


if (isset($_GET["Type_ID"])) {
    $Type_ID = isset($_GET["Type_ID"]) && is_scalar($_GET["Type_ID"]) ? intval($_GET["Type_ID"]) : 0;
    if ($Type_ID <= 0 || !isAllowedConsumedDeviceType($Type_ID, false)) {
        http_response_code(400);
        die("الفئة المختارة غير متاحة للمستهلك.");
    }
    selectConsumedModelView($Type_ID, 0, 0, false, "name", "");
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
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>
                <table DIR="rtl" >';
        echo '<tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام بالفئة </td><td>';
        selectConsumedDeviceType();
        echo'</td></tr>';
        echo'<tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        selectConsumedModelView(0, 0, 0, false, "name", "");
        echo'</td></tr>';
    } elseif ($display_table_NUM == 2 || $display_table_NUM == 4) {
        //يومية مخزن عددى وتفصيل
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>               
                <table DIR="rtl">';
        echo '<tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM");
        echo'</td></tr>';
        echo'<tr><td>الاستعلام بالفئة </td><td>';
        selectConsumedDeviceType(0, "SelectModel()", false);
        echo'</td></tr>';
        echo'<tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        selectConsumedModelView(0, 0, 0, false, "name", "");
        echo'</td></tr>';
        echo '<tr><td>الاستعلام بتاريخ التوريد</td><td> <select name="select_date" id="select_date" onclick="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose">
                                <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                            </table></td></tr>';
    } elseif ($display_table_NUM == 7 || $display_table_NUM == 8) {
        // عهدة الادارات العامة
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>                
                <table DIR="rtl" >';
        echo '<tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM");
        echo '</td></tr>';
        echo '<tr><td>&nbsp</td><td>&nbsp</td></tr>';
        echo '</table>
                
            </fieldset><br><br>';
    } elseif ($display_table_NUM == 1) {
        // عهدة الجهات الفرعية تفصيلي
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>                
                    <table DIR="rtl">';
        echo '<tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM");
        echo '</td></tr>';
        echo '<tr><td>الجهة الفرعية</td><td id="dir2">';
        selectView("dir2_output", "Dir2_NM");
        echo '</td></tr>  ';
        echo '<tr><td>&nbsp</td><td>&nbsp</td></tr>';

        echo '</table>               
            </fieldset>';
    } else {
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>               
                <table DIR="rtl">';
        echo'              
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" name="NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" name="NO_2_Store" ></td></tr>
                    <tr><td>الاستعلام برقم المعاملة </td><td><input type="text" name="Practice_NO" ></td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>
                    <tr><td>الاستعلام بجهة التوريد </td><td>';
        selectView("input_dir", "Dir_NM", 0, "search");
        echo'</td></tr>
                    <tr><td>الاستعلام بشركة الصيانة </td><td>';
        selectView("Maintainance_CO", "Maintainance_CO_NM", 0, "search");
        echo'</td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr> 
                    <tr><td>الاستعلام بالفئة </td><td>';
        selectConsumedDeviceType(0, "SelectModel()", false);
        echo'</td></tr>
                    <tr><td>الاستعلام الماركة و الموديل  </td><td id="model">';
        selectConsumedModelView(0, 0, 0, false, "name", "");
        echo'</td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>                    
                    <tr><td>الاستعلام بتاريخ التوريد</td><td> <select name="select_date" id="select_date" onclick="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose">
                                <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                            </table></td></tr>';

        echo '         </table>                
            </fieldset>';

        echo '       <div >
                <table >
                    <tr><td>البحث عن</td><td><select name="search_for" id="search_for" onclick="display_output_coloumn()" ><option value="1">كل الاجهزة</option><option value="2">المصروف فقط</option> </select></td>             
                    </tr>                        
                </table>
                </div>
            <fieldset style=" top : 550px ; left : 50px ; width: 40%" > <legend>بيانات الصرف</legend>
                
                <table>
                
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td>&nbsp</td><td>&nbsp</td></tr>                   
                    <tr><td>الجهة الرئيسية</td> <td>';
        selectView_onChange("dir1_output", "Dir1_NM", "search");
        echo '</td></tr>
                    <tr><td>الجهة الفرعية</td><td id="dir2">';
        selectView("dir2_output", "Dir2_NM", 0, "search");
        echo '</td></tr>                  
                    <tr><td>&nbsp</td><td>&nbsp</td></tr> 
                    <tr><td>الاستعلام بتاريخ الصرف</td><td> <select name="select_date2" id="select_date2" onclick="date_select2()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose2">
                                <tr><td>من</td><td><input type="date" name="Output_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Output_Date_BF" ></td></tr>
                            </table></td>
                    </tr>
                </table>                
            </fieldset>';

        echo '<br><p><h4> اختار الاعمدة للظهور</h4>
            <br><h5>بيانات التوريد</h5>
                <table border="2">
                    <tr><td><input TYPE="checkbox" name="C_Device_ID" CHECKED>مسلسل</td><td><input TYPE="checkbox" name="C_Dir_ID" CHECKED>جهة التوريد</td><td><input TYPE="checkbox" name="C_Type_ID" CHECKED>الفئة</td><td><input TYPE="checkbox" name="C_Model_ID" CHECKED>الماركة والموديل</td><td><input TYPE="checkbox" name="C_Serial_NO" CHECKED>المسلسل</td><td><input TYPE="checkbox" name="C_Practice_NO" CHECKED>رقم الممارسة</td><td><input TYPE="checkbox" name="C_Input_Date" CHECKED>تاريخ التوريد</td></tr>
                    <tr><td><input TYPE="checkbox" name="C_NO_1_Store" CHECKED>رقم 1 مخازن</td><td><input TYPE="checkbox" name="C_NO_2_Store" CHECKED>رقم 2 مخازن</td><td><input TYPE="checkbox" name="C_Input_PDF" CHECKED>تفصيلى</td><td><input TYPE="checkbox" name="C_Maintainance_CO_ID" CHECKED>شركة الصيانة</td><td><input TYPE="checkbox" name="C_Dir1_ID" CHECKED>الجهة الرئيسية</td><td><input TYPE="checkbox" name="C_Dir2_ID" CHECKED>الجهة الفرعية</td></tr></table>
                     <div id="out_search" ></div>';
    }
}

if (isset($_GET['search_for'])) {

    $search_for = $_GET['search_for'];
    if ($search_for == 2) {
        echo' <h5>بيانات الصرف</h5>         
        <table ><tr><td><input TYPE="checkbox" name="C_OUT_NO_1_Store">رقم 1 مخازن (مصروف)</td><td><input TYPE="checkbox" name="C_OUT_NO_2_Store">رقم2 مخازن (مصروف)</td><td><input TYPE="checkbox" name="C_Output_PDF">سند الصرف</td><td><input TYPE="checkbox" name="C_Output_Date">تاريخ الصرف</td></tr></table>';
    } else {
        echo '';
    }
}


if (isset($_GET['display_type'])) {
    $display_type = $_GET['display_type'];
    if ($display_type == 3) {
        echo '<fieldset style="width: 45%"><legend>رصيد مخزن المستهلكات</legend>
                <table DIR="rtl">
                    <tr><td>الاستعلام بفئة المستهلك</td><td>'; selectConsumedDeviceType(0, "SelectModel()", false); echo '</td></tr>
                    <tr><td>الاستعلام بموديل المستهلك</td><td id="model"><select name="Model_NM" id="Model_NM"><option value=""></option></select></td></tr>
                    <tr><td>عرض الأصناف ذات الرصيد صفر</td><td><select name="include_zero"><option value="0">المتوفر بالمخزن فقط (الرصيد > 0)</option><option value="1">كل الأصناف المسجلة بالمخزن</option></select></td></tr>
                </table>
            </fieldset>';
    } elseif ($display_type == 4) {
        echo '<fieldset style="width: 45%"><legend>عهدة المستهلكات (ضباط وجهات)</legend>
                <table DIR="rtl">
                    <tr><td>الاستعلام بفئة المستهلك</td><td>'; selectConsumedDeviceType(0, "SelectModel()", false); echo '</td></tr>
                    <tr><td>الاستعلام بموديل المستهلك</td><td id="model"><select name="Model_NM" id="Model_NM"><option value=""></option></select></td></tr>
                    <tr><td>الجهة الرئيسية</td><td>'; selectView_onChange("dir1_output", "Dir1_NM"); echo '</td></tr>
                    <tr><td>الجهة الفرعية</td><td id="dir2"><select name="Dir2_NM" id="Dir2_NM"><option value=""></option></select></td></tr>
                </table>
            </fieldset>';
    } elseif ($display_type == 2) {
        echo ' <fieldset style="width: 40%" > <legend>بيانات الصرف</legend>
                <table>
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td>الاستعلام بالفئة </td><td>';selectConsumedDeviceType(0, "SelectModel()", false); echo'</td></tr>
                    <tr><td>الاستعلام الماركة و الموديل  </td><td id="model"><select></select></td></tr>
                    <tr><td>الجهة الرئيسية</td> <td>'; selectView_onChange("dir1_output", "Dir1_NM", "search"); echo' </td></tr>
                    <tr><td>الجهة الفرعية</td><td id="dir2"><select></select></td></tr>                  
                    <tr>
                        <td>الاستعلام بتاريخ الصرف</td>
                        <td> <select name="select_date2" id="select_date2" onchange="date_select2()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose2">
                                <tr><td>من</td><td><input type="date" name="Output_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Output_Date_BF" ></td></tr>
                            </table>
                        </td>
                    </tr>
                </table>                
            </fieldset> ';
    } else {
        echo '<fieldset style=" width: 40%"> <legend>بيانات التوريد</legend>
                <table DIR="rtl">
                    <tr><td>الاستعلام بجهة التوريد </td><td>'; selectView("input_dir", "Dir_NM", 0, "search"); echo '</td></tr>
                    <tr><td>الاستعلام برقم سند 1 مخازن</td><td><input type="text" name="NO_1_Store" ></td></tr>
                    <tr><td>الاستعلام برقم سند 2 مخازن</td><td><input type="text" name="NO_2_Store" ></td></tr>
                    <tr><td>الاستعلام برقم الممارسة </td><td><input type="text" name="Practice_NO" ></td></tr>

                    <tr><td>الاستعلام بالفئة </td><td>'; selectConsumedDeviceType(0, "SelectModel()", false); echo'</td></tr>
                    <tr><td>الاستعلام الماركة و الموديل  </td><td id="model"><select></select></td></tr>
                    <tr>
                        <td>الاستعلام بتاريخ التوريد</td>
                        <td> <select name="select_date" id="select_date" onchange="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                            <table  id="date_choose">
                                <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                            </table>
                        </td>
                    </tr>
                </table> 
            </fieldset>';
    }
}