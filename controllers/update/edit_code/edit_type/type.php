<?php
if (session_id() === "") {
    session_start();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>الفئات والأنواع</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
    <style>
        .scope-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 16px auto;
            padding: 8px;
            max-width: 680px;
            background: var(--surface, #fff);
            border: 1px solid var(--platinum-200, #dde5f0);
            border-radius: 12px;
            box-shadow: var(--shadow-xs);
        }
        .scope-tabs a {
            padding: 10px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
            background: transparent;
            color: var(--graphite-700, #334155);
            border: 1px solid transparent;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .scope-tabs a:hover {
            background: var(--royal-50, #f2f6ff);
            color: var(--royal-600, #1e47a8);
        }
        .scope-tabs a.active-tab {
            background: linear-gradient(135deg, var(--navy-800, #13274c) 0%, var(--royal-600, #1e47a8) 100%);
            color: #fff;
            box-shadow: 0 3px 10px rgba(23, 58, 138, 0.22);
        }
        .msg-box {
            max-width: 720px;
            margin: 12px auto;
            padding: 12px 16px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
        .msg-success {
            background: #e6f6ea;
            color: #17612b;
            border: 1px solid #9bd3aa;
        }
        .msg-error {
            background: #fdeaea;
            color: #8f1d1d;
            border: 1px solid #e6a1a1;
        }
        .badge-device {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            background: #e3edff;
            color: #1c449c;
            font-weight: bold;
        }
        .badge-consumable {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            background: #fff1db;
            color: #8f4f00;
            font-weight: bold;
        }
    </style>
</head>

<body dir="rtl">

    <header id="mainHeader">
        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px">ادارة تكنولوجيا المعلومات</p>

        <nav class="main-nav">
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php" class="current"> الانواع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>

                <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>

    <?php
    require_once "../../../../config/connect.php";
    require_once "../../../../config/used_functions.php";
    require_once "../../../../config/activity_logger.php";

    $activeScope = isset($_REQUEST["scope"]) && $_REQUEST["scope"] === "consumable" ? "consumable" : "device";
    $message = "";
    $messageType = "success";

    if (isset($_POST["edittype"])) {
        $val = $_POST["edittype"];
        $postScope = isset($_POST["item_scope"]) && in_array($_POST["item_scope"], array("device", "consumable"), true)
            ? $_POST["item_scope"]
            : $activeScope;
        $activeScope = $postScope;
        $scopeLabel = $postScope === "consumable" ? "المستهلك" : "الجهاز";

        if ($val == "تفعيل" || $val == "إلغاء التفعيل") {
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;

            if ($Type_ID !== false && $Type_ID > 0) {
                $checkRes = mysql_query("SELECT Type_ID FROM device_type WHERE Type_ID = $Type_ID AND item_scope = '$postScope' LIMIT 1");
                if (!$checkRes) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($checkRes) === 0) {
                    $message = "النوع المحدد لا يتبع منظومة " . ($postScope === "consumable" ? "المستهلكات" : "الأجهزة") . ".";
                    $messageType = "error";
                } else {
                    $oldTypeRecord = activityLogReadRecord("device_type", $Type_ID);
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "UPDATE device_type SET is_active = $is_active WHERE Type_ID = $Type_ID AND item_scope = '$postScope'";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("update", "device_type", $Type_ID, "تم تغيير حالة تفعيل نوع " . $scopeLabel, $oldTypeRecord, activityLogReadRecord("device_type", $Type_ID));
                    $message = ($is_active ? "تم تفعيل نوع " : "تم إلغاء تفعيل نوع ") . $scopeLabel . " بنجاح.";
                }
            } else {
                $message = "خطأ فى تغيير حالة النوع.";
                $messageType = "error";
            }
        } elseif ($val == "تعديل") {
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;
            $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"])
                ? trim($_POST["Type_NM"])
                : "";

            if ($Type_ID !== false && $Type_ID > 0 && $Type_NM !== "") {
                $checkRes = mysql_query("SELECT Type_ID FROM device_type WHERE Type_ID = $Type_ID AND item_scope = '$postScope' LIMIT 1");
                if (!$checkRes) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($checkRes) === 0) {
                    $message = "النوع المحدد لا يتبع المنظومة المختارة.";
                    $messageType = "error";
                } else {
                    $oldTypeRecord = activityLogReadRecord("device_type", $Type_ID);
                    $safeTypeNM = mysql_real_escape_string($Type_NM);
                    $dupCheck = mysql_query("SELECT Type_ID FROM device_type WHERE Type_NM = '$safeTypeNM' AND Type_ID <> $Type_ID LIMIT 1");
                    if ($dupCheck && mysql_num_rows($dupCheck) > 0) {
                        $message = "يوجد نوع آخر مسجل بنفس الاسم.";
                        $messageType = "error";
                    } else {
                        $sql = "UPDATE device_type SET Type_NM = '$safeTypeNM' WHERE Type_ID = $Type_ID AND item_scope = '$postScope'";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("update", "device_type", $Type_ID, "تم تعديل نوع " . $scopeLabel, $oldTypeRecord, activityLogReadRecord("device_type", $Type_ID));
                        $message = "تم تعديل نوع " . $scopeLabel . " بنجاح.";
                    }
                }
            } else {
                $message = "برجاء اختيار النوع وإدخال الاسم الجديد.";
                $messageType = "error";
            }
        } elseif ($val == "حذف") {
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;

            if ($Type_ID !== false && $Type_ID > 0) {
                $checkRes = mysql_query("SELECT Type_ID FROM device_type WHERE Type_ID = $Type_ID AND item_scope = '$postScope' LIMIT 1");
                if (!$checkRes || mysql_num_rows($checkRes) === 0) {
                    $message = "النوع المحدد غير موجود ضمن المنظومة المختارة.";
                    $messageType = "error";
                } else {
                    $usageTables = array("device_model", "device", "consumed_store", "consumed_device", "consumed_output", "consumed_output2", "consumed_dir_3ohda");
                    $inUse = false;
                    foreach ($usageTables as $uTable) {
                        $uRes = mysql_query("SELECT 1 FROM `$uTable` WHERE Type_ID = $Type_ID LIMIT 1");
                        if ($uRes && mysql_num_rows($uRes) > 0) {
                            $inUse = true;
                            break;
                        }
                    }
                    if ($inUse) {
                        $message = "لا يمكن حذف هذا النوع لارتباطه بموديلات أو سجلات حالية؛ يمكنك إلغاء تفعيله بدلًا من الحذف.";
                        $messageType = "error";
                    } else {
                        $oldTypeRecord = activityLogReadRecord("device_type", $Type_ID);
                        $delRes = mysql_query("DELETE FROM device_type WHERE Type_ID = $Type_ID AND item_scope = '$postScope'");
                        if (!$delRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("delete", "device_type", $Type_ID, "تم حذف نوع " . $scopeLabel, $oldTypeRecord, null);
                        $message = "تم حذف نوع " . $scopeLabel . " بنجاح.";
                    }
                }
            } else {
                $message = "برجاء اختيار نوع صالح للحذف.";
                $messageType = "error";
            }
        } elseif ($val == "اضافة") {
            $entered_type_id = isset($_POST["Type_ID"]) && is_string($_POST["Type_ID"])
                ? trim($_POST["Type_ID"])
                : "";
            if ($entered_type_id !== "") {
                $Type_ID = filter_var($entered_type_id, FILTER_VALIDATE_INT);
            } else {
                $sql = "SELECT COALESCE(MAX(Type_ID), 0) FROM device_type";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                $Type_ID = ((int) $row_data[0]) + 1;
            }
            $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"])
                ? trim($_POST["Type_NM"])
                : "";
            if ($Type_ID !== false && $Type_ID > 0 && $Type_NM !== "") {
                $safeTypeNM = mysql_real_escape_string($Type_NM);
                $dupCheck = mysql_query("SELECT Type_ID FROM device_type WHERE Type_NM = '$safeTypeNM' OR Type_ID = $Type_ID LIMIT 1");
                if ($dupCheck && mysql_num_rows($dupCheck) > 0) {
                    $message = "هذا الاسم أو الكود مسجل بالفعل في جدول الأنواع.";
                    $messageType = "error";
                } else {
                    $sql = "INSERT INTO device_type (Type_ID, Type_NM, item_scope, is_active) VALUES ($Type_ID, '$safeTypeNM', '$postScope', 1)";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("create", "device_type", $Type_ID, "تمت إضافة نوع " . $scopeLabel, null, activityLogReadRecord("device_type", $Type_ID));
                    $message = "تمت إضافة نوع " . $scopeLabel . " بنجاح ضمن منظومة " . ($postScope === "consumable" ? "المستهلكات" : "الأجهزة") . ".";
                }
            } else {
                $message = "خطأ فى الإضافة: برجاء إدخال اسم النوع بشكل صحيح.";
                $messageType = "error";
            }
        }
    }

    if ($message !== "") {
        $cssClass = $messageType === "error" ? "msg-box msg-error" : "msg-box msg-success";
        echo '<div class="' . $cssClass . '">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
    }

    $scopeTitle = $activeScope === "consumable" ? "جدول أنواع المستهلكات" : "جدول أنواع الأجهزة";
    $badgeHtml = $activeScope === "consumable"
        ? '<span class="badge-consumable">منظومة المستهلكات</span>'
        : '<span class="badge-device">منظومة الأجهزة</span>';
    ?>

    <div class="scope-tabs">
        <a href="type.php?scope=device" class="<?php echo $activeScope === "device" ? "active-tab" : ""; ?>">أنواع الأجهزة</a>
        <a href="type.php?scope=consumable" class="<?php echo $activeScope === "consumable" ? "active-tab" : ""; ?>">أنواع المستهلكات</a>
    </div>

    <p align="center"><FONT FACE="arial" SIZE="6"><B><?php echo $scopeTitle; ?></B></FONT></p>

    <form action="edit_type.php" method="post" DIR="rtl">
        <input type="hidden" name="scope" value="<?php echo htmlspecialchars($activeScope, ENT_QUOTES, 'UTF-8'); ?>">
        <table>
            <tr>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="اضافة نوع" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="تعديل نوع" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="تفعيل نوع" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="إلغاء تفعيل نوع" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="حذف نوع" style="display: block; margin: auto;">
                </td>
            </tr>
        </table>
    </form>

    <?php
    $sql = "SELECT Type_ID, Type_NM, is_active FROM device_type WHERE item_scope = '$activeScope' ORDER BY Type_ID ASC";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    echo '<form><table border="3" width="60%"><thead><tr><th>كود</th><th>النوع</th><th>المنظومة</th><th>الحالة</th></tr></thead><tbody>';
    while ($row_data = mysql_fetch_row($result)) {
        $Type_NM = htmlspecialchars($row_data[1], ENT_QUOTES, 'UTF-8');
        $status = (int) $row_data[2] === 1 ? "مفعل" : "غير مفعل";
        echo "<tr><td>" . (int) $row_data[0] . "</td><td>" . $Type_NM . "</td><td>" . $badgeHtml . "</td><td>" . $status . "</td></tr>";
    }
    echo '</tbody></table></form>';
    ?>

    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>
