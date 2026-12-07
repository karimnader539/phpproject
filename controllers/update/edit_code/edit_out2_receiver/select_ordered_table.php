<?php

require_once "../../../../config/connect.php";
require_once "../../../../config/used_functions.php";


if (isset($_GET["order_attribute"])&&!isset($_GET["out2_receiver_SSN"])) {
    $order_attribute = $_GET["order_attribute"];
    $sql = "select out2_receiver_ID,Rank_NM,out2_receiver_NM,Oldest_NUM,Dir1_NM,Dir2_NM,mobile_num1,mobile_num2,out2_receiver_SSN from out2_receiver  NATURAL JOIN dir1_output  NATURAL JOIN dir2_output  NATURAL JOIN rank ORDER BY $order_attribute ASC";
    echo '<table border="3" width=100% ><thead><tr><th>كود</th><th>الرتبة</th> <th>الاسم</th><th>رقم الاقدمية</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>رقم الموبايل1</th><th>رقم الموبايل2</th><th>الرقم القومي</th></tr></thead>';
    displayTableBody($sql, "device_type");
    echo '</table>';
}










