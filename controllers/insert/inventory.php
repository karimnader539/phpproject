<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>جرد</title>

    <link href="../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    <style>
    table {
        width: 95%;
        margin: 30px auto;
        border-collapse: collapse;
        background: white;
        direction: rtl;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 8px;
        text-align: center;
        font-family: Arial, Tahoma, sans-serif;
        font-size: 15px;
    }

    th {
        background-color: #eeeeee;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f7f7f7;
    }
    form {
    width: 100% !important;
    max-width: none !important;
    min-width: 100% !important;
    margin: 20px 0 !important;
    padding: 20px !important;
    box-sizing: border-box !important;
    float: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    direction: rtl !important;
}

.search-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
body {
    margin: 10px !important;
    padding: 10px !important;
}

.print-signatures {
    display: none;
}

@media print {

    @page {
        size: A4 landscape;
        margin: 10mm;
    }

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        background: white !important;
    }

    body * {
        visibility: hidden;
    }

    #mainHeader,
    #mainHeader *,
    #printArea,
    #printArea * {
        visibility: visible;
    }

    #mainHeader {
        display: block !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 135px !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        border-bottom: 2px solid #000 !important;
        box-sizing: border-box !important;
    }

    #mainHeader .main-logo {
        position: absolute !important;
        left: 20px !important;
        top: 18px !important;
        width: 90px !important;
        height: 90px !important;
        object-fit: contain !important;
        margin: 0 !important;
        transform: scale(1.7) !important;
        transform-origin: center center !important;
    }

    #mainHeader p:nth-of-type(1) {
        position: absolute !important;
        right: 25px !important;
        top: 37px !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: Arial, Tahoma, sans-serif !important;
        font-size: 25px !important;
        font-weight: bold !important;
        color: #2c56ba !important;
        text-align: right !important;
        direction: rtl !important;
        line-height: 1.2 !important;
    }

    #mainHeader p:nth-of-type(2) {
        position: absolute !important;
        right: 25px !important;
        top: 75px !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: Arial, Tahoma, sans-serif !important;
        font-size: 15px !important;
        font-weight: bold !important;
        color: #000 !important;
        text-align: right !important;
        direction: rtl !important;
        line-height: 1.2 !important;
    }

    #mainHeader p:nth-of-type(3) {
        position: absolute !important;
        right: 25px !important;
        top: 95px !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: Arial, Tahoma, sans-serif !important;
        font-size: 15px !important;
        font-weight: bold !important;
        color: #000 !important;
        text-align: right !important;
        direction: rtl !important;
        line-height: 1.2 !important;
    }

    #mainHeader .main-nav {
        display: none !important;
    }

    form {
        display: none !important;
    }

    .print-btn,
    .no-print {
        display: none !important;
    }

    #printArea {
        position: absolute !important;
        top: 190px !important;
        left: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        direction: rtl !important;
        box-sizing: border-box !important;
    }

    #printArea > h1 {
        text-align: center !important;
        font-family: Arial, Tahoma, sans-serif !important;
        font-size: 24px !important;
        font-weight: bold !important;
        color: #000 !important;
        margin: 5px 0 15px 0 !important;
        padding: 0 !important;
    }

    #printArea table {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        table-layout: auto !important;
        margin: 8px auto !important;
        font-family: Arial, Tahoma, sans-serif !important;
        font-size: 14px !important;
        direction: rtl !important;
    }

    #printArea th,
    #printArea td {
        border: 1px solid #000 !important;
        padding: 7px 6px !important;
        text-align: center !important;
        vertical-align: middle !important;
        color: #000 !important;
        background: white !important;
        white-space: normal !important;
        word-wrap: break-word !important;
        line-height: 1.3 !important;
    }

    #printArea th {
        font-weight: bold !important;
        background: #eeeeee !important;
    }

    #printArea tr {
        page-break-inside: avoid !important;
    }
#printArea tr {
    page-break-inside: avoid !important;
}

.print-signatures {
    display: flex !important;
    width: 100% !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    margin-top: 35px !important;
    padding: 0 20px !important;
    box-sizing: border-box !important;
    direction: ltr !important;
}

.print-signature {
    width: 300px !important;
    margin: 0 !important;
    padding: 0 !important;
    font-family: Arial, Tahoma, sans-serif !important;
    font-size: 17px !important;
    font-weight: bold !important;
    line-height: 1.8 !important;
    direction: rtl !important;
    text-align: right !important;
}

.print-signature-right {
    width: 300px !important;
    margin: 0 !important;
    padding: 0 !important;
    font-family: Arial, Tahoma, sans-serif !important;
    font-size: 17px !important;
    font-weight: bold !important;
    line-height: 1.8 !important;
    direction: rtl !important;
    text-align: right !important;
}

.print-signature div:nth-child(1) {
    margin-right: 50px !important;
}

.print-signature div:nth-child(2) {
    margin-right: 100px !important;
}

.print-signature div:nth-child(3) {
    margin-right: 60px !important;
}

.print-signature-right div:nth-child(1) {
    margin-right: 0 !important;
}

.print-signature-right div:nth-child(2) {
    margin-right: 50px !important;
}

.print-signature-right div:nth-child(3) {
    margin-right: 35px !important;
}
</style>
</head>

<body dir="rtl">

<header id="mainHeader">

    <img src="../../config/_images/لوجو ألوان جديد.png"
         alt="شعار الأمن المركزي"
         class="main-logo">

    <p style="font-size:25pt; color:#2c56ba">
        <b>قطاع الأمن المركزى</b>
    </p>

    <p style="font-size:15pt; padding-right:20px">
        الادارة العامة للأمانة القطاع
    </p>

    <p style="font-size:15pt; padding-right:20px">
        ادارة تكنولوجيا المعلومات
    </p>

    <nav class="main-nav">
    <ul>
        <li>
            <a href="../../index.php">الصفحة الرئيسية</a>
        </li>

        <li>
            <a href="inventory.php" class="current">جرد</a>
        </li>
    </ul>
</nav>

</header>

<div id="printArea">

<h1 align="center">جرد مخزن إدارة تكنولوجيا المعلومات</h1>

<?php

require_once "../../config/connect.php";
require_once "../../config/used_functions.php";

$Serial_Search = isset($_GET['Serial_NO']) ? trim($_GET['Serial_NO']) : '';
$Type_Search = isset($_GET['Type_ID']) ? intval($_GET['Type_ID']) : 0;
$Date_From = isset($_GET['Date_From']) ? trim($_GET['Date_From']) : '';
$Date_To = isset($_GET['Date_To']) ? trim($_GET['Date_To']) : '';

$sql = "SELECT
            device.Device_ID,
            device.Serial_NO,
            device.Practice_NO,
            device.Input_Date,
            device.NO_1_Store,
            device.NO_2_Store,
            device_type.Type_NM,
            device_model.Model_NM,
            input_dir.Dir_NM
        FROM device
        JOIN device_type
            ON device.Type_ID = device_type.Type_ID
        JOIN device_model
            ON device.Model_ID = device_model.Model_ID
        JOIN input_dir
            ON device.Dir_ID = input_dir.Dir_ID
        WHERE input_dir.Dir_NM LIKE '%تكنولوجيا المعلومات%'
          AND device_type.item_scope = 'device'
          AND device_model.item_scope = 'device'";

if ($Serial_Search != '') {
    $Serial_Search = mysql_real_escape_string($Serial_Search);
    $sql .= " AND device.Serial_NO LIKE '%$Serial_Search%'";
}

if ($Type_Search > 0) {
    $sql .= " AND device.Type_ID = $Type_Search";
}

if ($Date_From != '') {
    $Date_From = mysql_real_escape_string($Date_From);
    $sql .= " AND device.Input_Date >= '$Date_From'";
}

if ($Date_To != '') {
    $Date_To = mysql_real_escape_string($Date_To);
    $sql .= " AND device.Input_Date <= '$Date_To'";
}

$sql .= " ORDER BY device.Input_Date DESC";

$result = mysql_query($sql);

if (!$result) {
    die("SQL Error: " . mysql_error());
}

if (!$result) {
    die("SQL Error: " . mysql_error());
}



$type_sql = "SELECT Type_ID, Type_NM
             FROM device_type
             WHERE item_scope = 'device'
               AND is_active = 1
             ORDER BY Type_NM";

$type_result = mysql_query($type_sql);

if (!$type_result) {
    die("Type SQL Error: " . mysql_error());
}
?>

<form method="get">

    <div class="search-right">

        <input
            type="text"
            name="Serial_NO"
            value="<?php echo htmlspecialchars($Serial_Search); ?>"
            placeholder="ادخل الرقم المسلسل"
            style="width:300px; padding:10px; font-size:16px; text-align:center;"
        >
        <label style="font-size:16px; margin-right:10px;">
    من تاريخ
</label>

<input
    type="date"
    name="Date_From"
    value="<?php echo htmlspecialchars($Date_From); ?>"
    style="padding:10px; font-size:16px; margin-right:10px;"
>

<label style="font-size:16px; margin-right:10px;">
    إلى تاريخ
</label>

<input
    type="date"
    name="Date_To"
    value="<?php echo htmlspecialchars($Date_To); ?>"
    style="padding:10px; font-size:16px; margin-right:10px;"
>

        <select
            name="Type_ID"
            style="width:220px; padding:10px; font-size:16px;"
        >

            <option value="0">كل الأنواع</option>

            <?php
            while ($type_row = mysql_fetch_assoc($type_result)) {
            ?>

                <option
                    value="<?php echo $type_row['Type_ID']; ?>"
                    <?php if ($Type_Search == $type_row['Type_ID']) echo 'selected'; ?>
                >
                    <?php echo $type_row['Type_NM']; ?>
                </option>

            <?php
            }
            ?>

        </select>

    </div>


    <div class="search-left">

    <button
        type="submit"
        style="padding:10px 25px; font-size:16px;"
    >
        بحث
    </button>

    <a
        href="inventory.php"
        style="
            display:inline-block;
            padding:10px 25px;
            font-family:Arial, Tahoma, sans-serif;
            font-size:16px;
            text-decoration:none;
            color:white;
            background-color:#2f5cc0;
            border-radius:6px;
        "
    >
        عرض الكل
    </a>

    <button
        type="button"
        class="print-btn no-print"
        onclick="window.print();"
        style="
            padding:10px 25px;
            background-color:red;
            color:white;
            border:none;
            border-radius:5px;
            font-family:Arial, Tahoma, sans-serif;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
        "
    >
        🖨 طباعة الاستعلام
    </button>

</div>
</form>


<table border="1" width="95%" align="center">

    <tr>
        <th>م</th>
        <th>الفئة</th>
        <th>الماركة والموديل</th>
        <th>الرقم المسلسل</th>
        <th>تاريخ التوريد</th>
        <th>رقم سند 1 مخازن</th>
        <th>رقم سند 2 مخازن</th>
        <th>رقم الممارسة</th>
        <th>جهة التوريد</th>
    </tr>

<?php

$i = 1;

while ($row = mysql_fetch_assoc($result)) {

?>

    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['Type_NM']; ?></td>
        <td><?php echo $row['Model_NM']; ?></td>
        <td><?php echo $row['Serial_NO']; ?></td>
        <td><?php echo $row['Input_Date']; ?></td>
        <td><?php echo $row['NO_1_Store']; ?></td>
        <td><?php echo $row['NO_2_Store']; ?></td>
        <td><?php echo $row['Practice_NO']; ?></td>
        <td><?php echo $row['Dir_NM']; ?></td>
    </tr>

<?php

    $i++;

}

?>
</table>

<div class="print-signatures">

    <div class="print-signature">
        <div>عميد /</div>
        <div>أحمد بهاء الدين</div>
        <div>مدير إدارة تكنولوجيا المعلومات</div>
    </div>

    <div class="print-signature-right">
        <div>رائد /</div>
        <div>أكرم الأسدي</div>
        <div>رئيس قسم العهده</div>
    </div>

</div>

</div>
    <script src="../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>