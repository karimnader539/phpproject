<?php
if (session_id() === "") {
    session_start();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>الماركة والموديل والمستهلكات</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
    <style>
        .primary-actions-bar {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 14px auto 16px;
            max-width: 960px;
        }
        .primary-actions-bar input[type="submit"] {
            padding: 12px 26px;
            font-size: 0.96rem;
            font-weight: 700;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            cursor: pointer;
            color: #fff;
        }
        .btn-add-brand {
            background: linear-gradient(135deg, #13274c 0%, #1e47a8 100%) !important;
        }
        .btn-add-model {
            background: linear-gradient(135deg, #0f4c75 0%, #0284c7 100%) !important;
        }
        .btn-add-consumable {
            background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
        }
        .scope-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 16px auto;
            padding: 8px;
            max-width: 960px;
            background: var(--surface, #fff);
            border: 1px solid var(--platinum-200, #dde5f0);
            border-radius: 12px;
            box-shadow: var(--shadow-xs);
        }
        .scope-tabs a {
            padding: 10px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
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
        .secondary-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px auto 16px;
            max-width: 1080px;
        }
        .secondary-actions input[type="submit"] {
            padding: 8px 15px;
            font-size: 0.86rem;
            background: var(--surface, #fff) !important;
            color: var(--navy-800, #13274c) !important;
            border: 1px solid var(--platinum-300, #cbd5e1) !important;
            box-shadow: var(--shadow-xs) !important;
            cursor: pointer;
        }
        .secondary-actions input[type="submit"]:hover {
            background: var(--royal-50, #f2f6ff) !important;
            border-color: var(--royal-500, #2563eb) !important;
            color: var(--royal-600, #1e47a8) !important;
        }
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 12px auto 18px;
            padding: 14px 18px !important;
            background: var(--surface, #fff) !important;
            border: 1px solid var(--platinum-200, #dde5f0) !important;
            border-radius: 12px !important;
            box-shadow: var(--shadow-xs) !important;
            max-width: 960px !important;
            flex-wrap: wrap;
        }
        .search-bar input[type="text"],
        .search-bar select {
            width: auto !important;
            min-width: 220px;
            margin: 0 !important;
        }
        .msg-box {
            max-width: 780px;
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
        .section-title {
            text-align: center;
            margin: 22px 0 8px;
            color: #1c3a7a;
        }
        .data-table {
            width: 88%;
            margin: 10px auto 24px;
            border-collapse: collapse;
            background: #fff;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #888;
            padding: 8px 10px;
            text-align: center;
        }
        .data-table th {
            background: #e8eef9;
        }
        .status-active {
            color: #17612b;
            font-weight: bold;
        }
        .status-inactive {
            color: #9e1c1c;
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
                <li><a href="../edit_type/type.php"> الانواع</a></li>
                <li><a href="../edit_model/model.php" class="current"> الماركة والموديل</a></li>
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

    $allowedTabs = array("device", "consumable", "consumables_store");
    $activeTab = isset($_REQUEST["tab"]) && in_array($_REQUEST["tab"], $allowedTabs, true)
        ? $_REQUEST["tab"]
        : "device";

    $message = "";
    $messageType = "success";

    // ==================== 1. عمليات الماركات (BRANDS) ====================
    if (isset($_POST["brand_action"])) {
        $brandAction = $_POST["brand_action"];
        $scope = isset($_POST["item_scope"]) && in_array($_POST["item_scope"], array("device", "consumable"), true)
            ? $_POST["item_scope"]
            : "";
        $activeTab = $scope === "consumable" ? "consumable" : "device";
        $scopeLabel = $scope === "consumable" ? "المستهلكات" : "الأجهزة";

        if ($scope === "") {
            $message = "برجاء تحديد المنظومة التابعة لها الماركة (أجهزة أو مستهلكات).";
            $messageType = "error";
        } elseif ($brandAction === "add_brand") {
            $Brand_NM = isset($_POST["Brand_NM"]) && is_string($_POST["Brand_NM"]) ? trim($_POST["Brand_NM"]) : "";
            if ($Brand_NM === "") {
                $message = "برجاء إدخال اسم الماركة.";
                $messageType = "error";
            } else {
                $safeBrandNM = mysql_real_escape_string($Brand_NM);
                $dupRes = mysql_query("SELECT Brand_ID FROM brands WHERE Brand_NM = '$safeBrandNM' AND item_scope = '$scope' LIMIT 1");
                if ($dupRes && mysql_num_rows($dupRes) > 0) {
                    $message = "هذه الماركة مسجلة بالفعل ضمن منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $insRes = mysql_query("INSERT INTO brands (Brand_NM, item_scope, is_active) VALUES ('$safeBrandNM', '$scope', 1)");
                    if (!$insRes) {
                        die("Database access failed: " . mysql_error());
                    }
                    $newBrandId = (int) mysql_insert_id();
                    writeActivityLog("create", "brands", $newBrandId, "تمت إضافة ماركة ضمن منظومة " . $scopeLabel, null, activityLogReadRecord("brands", $newBrandId));
                    $message = "تمت إضافة الماركة بنجاح ضمن منظومة " . $scopeLabel . ".";
                }
            }
        } elseif ($brandAction === "edit_brand") {
            $Brand_ID = isset($_POST["Brand_ID"]) && is_scalar($_POST["Brand_ID"]) ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT) : false;
            $Brand_NM = isset($_POST["Brand_NM"]) && is_string($_POST["Brand_NM"]) ? trim($_POST["Brand_NM"]) : "";
            if ($Brand_ID === false || $Brand_ID <= 0 || $Brand_NM === "") {
                $message = "برجاء اختيار الماركة وإدخال الاسم الجديد.";
                $messageType = "error";
            } else {
                $existsRes = mysql_query("SELECT Brand_ID FROM brands WHERE Brand_ID = $Brand_ID AND item_scope = '$scope' LIMIT 1");
                if (!$existsRes || mysql_num_rows($existsRes) === 0) {
                    $message = "الماركة المحددة لا تتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $safeBrandNM = mysql_real_escape_string($Brand_NM);
                    $dupRes = mysql_query("SELECT Brand_ID FROM brands WHERE Brand_NM = '$safeBrandNM' AND item_scope = '$scope' AND Brand_ID <> $Brand_ID LIMIT 1");
                    if ($dupRes && mysql_num_rows($dupRes) > 0) {
                        $message = "توجد ماركة أخرى بنفس الاسم في منظومة " . $scopeLabel . ".";
                        $messageType = "error";
                    } else {
                        $oldBrand = activityLogReadRecord("brands", $Brand_ID);
                        $updRes = mysql_query("UPDATE brands SET Brand_NM = '$safeBrandNM' WHERE Brand_ID = $Brand_ID AND item_scope = '$scope'");
                        if (!$updRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("update", "brands", $Brand_ID, "تم تعديل ماركة ضمن منظومة " . $scopeLabel, $oldBrand, activityLogReadRecord("brands", $Brand_ID));
                        $message = "تم تعديل الماركة بنجاح ضمن منظومة " . $scopeLabel . ".";
                    }
                }
            }
        } elseif ($brandAction === "تفعيل" || $brandAction === "إلغاء التفعيل") {
            $Brand_ID = isset($_POST["Brand_ID"]) && is_scalar($_POST["Brand_ID"]) ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT) : false;
            if ($Brand_ID === false || $Brand_ID <= 0) {
                $message = "برجاء اختيار ماركة صالحة.";
                $messageType = "error";
            } else {
                $existsRes = mysql_query("SELECT Brand_ID FROM brands WHERE Brand_ID = $Brand_ID AND item_scope = '$scope' LIMIT 1");
                if (!$existsRes || mysql_num_rows($existsRes) === 0) {
                    $message = "الماركة المحددة لا تتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $oldBrand = activityLogReadRecord("brands", $Brand_ID);
                    $isActive = $brandAction === "تفعيل" ? 1 : 0;
                    $updRes = mysql_query("UPDATE brands SET is_active = $isActive WHERE Brand_ID = $Brand_ID AND item_scope = '$scope'");
                    if (!$updRes) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("update", "brands", $Brand_ID, "تم تغيير حالة تفعيل ماركة ضمن منظومة " . $scopeLabel, $oldBrand, activityLogReadRecord("brands", $Brand_ID));
                    $message = ($isActive ? "تم تفعيل الماركة" : "تم إلغاء تفعيل الماركة") . " ضمن منظومة " . $scopeLabel . ".";
                }
            }
        } elseif ($brandAction === "delete_brand") {
            $Brand_ID = isset($_POST["Brand_ID"]) && is_scalar($_POST["Brand_ID"]) ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT) : false;
            if ($Brand_ID === false || $Brand_ID <= 0) {
                $message = "برجاء اختيار ماركة صالحة للحذف.";
                $messageType = "error";
            } else {
                $existsRes = mysql_query("SELECT Brand_ID FROM brands WHERE Brand_ID = $Brand_ID AND item_scope = '$scope' LIMIT 1");
                if (!$existsRes || mysql_num_rows($existsRes) === 0) {
                    $message = "الماركة المحددة لا تتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $usedModel = mysql_query("SELECT 1 FROM device_model WHERE Brand_ID = $Brand_ID LIMIT 1");
                    $usedStore = mysql_query("SELECT 1 FROM consumed_store WHERE Brand_ID = $Brand_ID LIMIT 1");
                    if (($usedModel && mysql_num_rows($usedModel) > 0) || ($usedStore && mysql_num_rows($usedStore) > 0)) {
                        $message = "لا يمكن حذف هذه الماركة لارتباطها بموديلات أو مستهلكات مسجلة؛ يمكنك إلغاء تفعيلها بدلًا من ذلك.";
                        $messageType = "error";
                    } else {
                        $oldBrand = activityLogReadRecord("brands", $Brand_ID);
                        $delRes = mysql_query("DELETE FROM brands WHERE Brand_ID = $Brand_ID AND item_scope = '$scope'");
                        if (!$delRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("delete", "brands", $Brand_ID, "تم حذف ماركة ضمن منظومة " . $scopeLabel, $oldBrand, null);
                        $message = "تم حذف الماركة بنجاح ضمن منظومة " . $scopeLabel . ".";
                    }
                }
            }
        }
    }

    // ==================== 2. عمليات الموديلات (MODELS) ====================
    if (isset($_POST["editmodel"])) {
        $val = $_POST["editmodel"];
        $scope = isset($_POST["item_scope"]) && in_array($_POST["item_scope"], array("device", "consumable"), true)
            ? $_POST["item_scope"]
            : "";
        $activeTab = $scope === "consumable" ? "consumable" : "device";
        $scopeLabel = $scope === "consumable" ? "المستهلكات" : "الأجهزة";

        if ($scope === "") {
            $message = "برجاء تحديد المنظومة التابع لها الموديل (أجهزة أو مستهلكات).";
            $messageType = "error";
        } elseif ($val == "تفعيل" || $val == "إلغاء التفعيل") {
            $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                : false;
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;
            if ($Model_ID !== false && $Model_ID > 0 && $Type_ID !== false && $Type_ID > 0) {
                $modelTypeResult = mysql_query(
                    "SELECT Model_ID FROM device_model WHERE Model_ID = $Model_ID AND Type_ID = $Type_ID AND item_scope = '$scope' LIMIT 1"
                );
                if (!$modelTypeResult) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($modelTypeResult) === 0) {
                    $message = "الموديل المحدد لا يتبع الفئة أو المنظومة المختارة.";
                    $messageType = "error";
                } else {
                    $oldModelRecord = activityLogReadRecord("device_model", $Model_ID);
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "UPDATE device_model SET is_active = $is_active WHERE Model_ID = $Model_ID AND Type_ID = $Type_ID AND item_scope = '$scope'";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("update", "device_model", $Model_ID, "تم تغيير حالة تفعيل موديل ضمن منظومة " . $scopeLabel, $oldModelRecord, activityLogReadRecord("device_model", $Model_ID));
                    $message = ($is_active ? "تم تفعيل الموديل" : "تم إلغاء تفعيل الموديل") . " ضمن منظومة " . $scopeLabel . ".";
                }
            } else {
                $message = "خطأ فى تغيير حالة الموديل.";
                $messageType = "error";
            }
        } elseif ($val == "تعديل") {
            $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                : false;
            $Model_NM = isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"]) ? trim($_POST["Model_NM"]) : "";
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;
            $Brand_ID = isset($_POST["Brand_ID"]) && $_POST["Brand_ID"] !== "" && is_scalar($_POST["Brand_ID"])
                ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT)
                : 0;

            if ($Model_ID === false || $Model_ID <= 0 || $Model_NM === "" || $Type_ID === false || $Type_ID <= 0) {
                $message = "برجاء إدخال جميع بيانات تعديل الموديل بشكل صحيح.";
                $messageType = "error";
            } else {
                $existingModelRes = mysql_query("SELECT Model_ID FROM device_model WHERE Model_ID = $Model_ID AND item_scope = '$scope' LIMIT 1");
                $validType = ($scope === "consumable") ? isAllowedConsumedDeviceType($Type_ID, false) : isAllowedDeviceType($Type_ID, false);
                $validBrand = ($Brand_ID === 0) || ($Brand_ID !== false && isAllowedBrand($Brand_ID, $scope, false));

                if (!$existingModelRes || mysql_num_rows($existingModelRes) === 0) {
                    $message = "الموديل المحدد لا يتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } elseif (!$validType) {
                    $message = "النوع المختار لا يتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } elseif (!$validBrand) {
                    $message = "الماركة المختارة لا تتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $oldModelRecord = activityLogReadRecord("device_model", $Model_ID);
                    $safeModelNM = mysql_real_escape_string($Model_NM);
                    $brandSqlVal = $Brand_ID > 0 ? (int) $Brand_ID : "NULL";
                    $sql = "UPDATE device_model SET Model_NM = '$safeModelNM', Type_ID = $Type_ID, Brand_ID = $brandSqlVal WHERE Model_ID = $Model_ID AND item_scope = '$scope'";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("update", "device_model", $Model_ID, "تم تعديل موديل ضمن منظومة " . $scopeLabel, $oldModelRecord, activityLogReadRecord("device_model", $Model_ID));
                    $message = "تم تعديل الموديل بنجاح ضمن منظومة " . $scopeLabel . ".";
                }
            }
        } elseif ($val == "حذف") {
            $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                : false;
            if ($Model_ID === false || $Model_ID <= 0) {
                $message = "برجاء اختيار موديل صالح للحذف.";
                $messageType = "error";
            } else {
                $existingModelRes = mysql_query("SELECT Model_ID FROM device_model WHERE Model_ID = $Model_ID AND item_scope = '$scope' LIMIT 1");
                if (!$existingModelRes || mysql_num_rows($existingModelRes) === 0) {
                    $message = "الموديل المحدد لا يتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $usageTables = array("device", "consumed_store", "consumed_device", "consumed_output", "consumed_output2", "consumed_dir_3ohda");
                    $inUse = false;
                    foreach ($usageTables as $uTable) {
                        $uRes = mysql_query("SELECT 1 FROM `$uTable` WHERE Model_ID = $Model_ID LIMIT 1");
                        if ($uRes && mysql_num_rows($uRes) > 0) {
                            $inUse = true;
                            break;
                        }
                    }
                    if ($inUse) {
                        $message = "لا يمكن حذف هذا الموديل لارتباطه بسجلات حالية؛ يمكنك إلغاء تفعيله بدلًا من الحذف.";
                        $messageType = "error";
                    } else {
                        $oldModelRecord = activityLogReadRecord("device_model", $Model_ID);
                        $delRes = mysql_query("DELETE FROM device_model WHERE Model_ID = $Model_ID AND item_scope = '$scope'");
                        if (!$delRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("delete", "device_model", $Model_ID, "تم حذف موديل ضمن منظومة " . $scopeLabel, $oldModelRecord, null);
                        $message = "تم حذف الموديل بنجاح ضمن منظومة " . $scopeLabel . ".";
                    }
                }
            }
        } elseif ($val == "اضافة") {
            $Model_NM = isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"]) ? trim($_POST["Model_NM"]) : "";
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;
            $Brand_ID = isset($_POST["Brand_ID"]) && $_POST["Brand_ID"] !== "" && is_scalar($_POST["Brand_ID"])
                ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT)
                : 0;

            if ($Model_NM === "" || $Type_ID === false || $Type_ID <= 0) {
                $message = "برجاء إدخال اسم الموديل واختيار النوع التابع له.";
                $messageType = "error";
            } else {
                $validType = ($scope === "consumable") ? isAllowedConsumedDeviceType($Type_ID, true) : isAllowedDeviceType($Type_ID, true);
                $validBrand = ($Brand_ID === 0) || ($Brand_ID !== false && isAllowedBrand($Brand_ID, $scope, true));

                if (!$validType) {
                    $message = "النوع المختار غير مفعل أو لا يتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } elseif (!$validBrand) {
                    $message = "الماركة المختارة غير مفعلة أو لا تتبع منظومة " . $scopeLabel . ".";
                    $messageType = "error";
                } else {
                    $safeModelNM = mysql_real_escape_string($Model_NM);
                    $dupCheck = mysql_query("SELECT Model_ID FROM device_model WHERE Model_NM = '$safeModelNM' AND Type_ID = $Type_ID AND item_scope = '$scope' LIMIT 1");
                    if ($dupCheck && mysql_num_rows($dupCheck) > 0) {
                        $message = "هذا الموديل مسجل بالفعل لنفس النوع ضمن منظومة " . $scopeLabel . ".";
                        $messageType = "error";
                    } else {
                        $brandSqlVal = $Brand_ID > 0 ? (int) $Brand_ID : "NULL";
                        $sql = "INSERT INTO device_model (Model_NM, Type_ID, item_scope, Brand_ID, is_active)
                                VALUES ('$safeModelNM', $Type_ID, '$scope', $brandSqlVal, 1)";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        $Model_ID = (int) mysql_insert_id();
                        writeActivityLog(
                            "create",
                            "device_model",
                            $Model_ID,
                            "تمت إضافة موديل جديد ضمن منظومة " . $scopeLabel,
                            null,
                            activityLogReadRecord("device_model", $Model_ID)
                        );
                        $message = "تمت إضافة الموديل بنجاح ضمن منظومة " . $scopeLabel . " فقط.";
                    }
                }
            }
        }
    }

    // ==================== 3. عمليات المستهلكات المستقلة (CONSUMABLES STORE) ====================
    if (isset($_POST["consumable_action"])) {
        $cAction = $_POST["consumable_action"];
        $activeTab = "consumables_store";

        if ($cAction === "add_consumable") {
            $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                : false;
            $rawBrand = isset($_POST["Brand_ID"]) && is_scalar($_POST["Brand_ID"]) ? trim((string) $_POST["Brand_ID"]) : "";
            $Brand_ID = ($rawBrand !== "")
                ? filter_var($rawBrand, FILTER_VALIDATE_INT)
                : 0;
            $Consumable_NM = isset($_POST["Consumable_NM"]) && is_string($_POST["Consumable_NM"])
                ? trim($_POST["Consumable_NM"])
                : "";
            $Unit = isset($_POST["Unit"]) && is_string($_POST["Unit"]) ? trim($_POST["Unit"]) : "";
            $rawQty = isset($_POST["Quantity"]) && is_scalar($_POST["Quantity"]) ? trim((string) $_POST["Quantity"]) : "0";
            $Quantity = ($rawQty !== "")
                ? filter_var($rawQty, FILTER_VALIDATE_INT)
                : 0;

            $allowedUnits = array("بالعدد", "بالمتر");
            $nameLen = function_exists("mb_strlen") ? mb_strlen($Consumable_NM, "UTF-8") : strlen($Consumable_NM);

            if ($Type_ID === false || $Type_ID <= 0) {
                $message = "برجاء اختيار نوع المستهلك بشكل صحيح.";
                $messageType = "error";
            } elseif (!isAllowedConsumedDeviceType($Type_ID, true)) {
                $message = "النوع المختار غير مفعل أو لا يتبع منظومة المستهلكات.";
                $messageType = "error";
            } elseif ($Brand_ID !== 0 && ($Brand_ID === false || $Brand_ID <= 0 || !isAllowedBrand($Brand_ID, "consumable", true))) {
                $message = "الماركة المختارة غير مفعلة أو لا تتبع منظومة المستهلكات.";
                $messageType = "error";
            } elseif ($Consumable_NM === "" || $nameLen > 255) {
                $message = "برجاء إدخال اسم المستهلك الجديد بشكل صحيح (بحد أقصى 255 حرفًا).";
                $messageType = "error";
            } elseif (!in_array($Unit, $allowedUnits, true)) {
                $message = "برجاء اختيار وحدة صحيحة من القائمة (بالعدد أو بالمتر).";
                $messageType = "error";
            } elseif ($Quantity === false || $Quantity < 0) {
                $message = "برجاء إدخال رصيد افتتاحي صحيح (رقم صحيح 0 فأكثر).";
                $messageType = "error";
            } else {
                $safeConsumableNM = mysql_real_escape_string($Consumable_NM);
                $safeUnit = mysql_real_escape_string($Unit);
                $brandSqlVal = $Brand_ID > 0 ? (int) $Brand_ID : "NULL";
                $brandDupCond = $Brand_ID > 0 ? ("Brand_ID = " . (int) $Brand_ID) : "Brand_ID IS NULL";

                $txStarted = mysql_query("START TRANSACTION");
                if (!$txStarted) {
                    $message = "تعذر بدء عملية الحفظ في قاعدة البيانات: " . mysql_error();
                    $messageType = "error";
                } else {
                    $dupModelSql = "SELECT Model_ID FROM device_model
                                    WHERE item_scope = 'consumable'
                                      AND Type_ID = " . (int) $Type_ID . "
                                      AND LOWER(TRIM(Model_NM)) = LOWER('$safeConsumableNM')
                                      AND $brandDupCond
                                    LIMIT 1
                                    FOR UPDATE";
                    $dupModelRes = mysql_query($dupModelSql);

                    if (!$dupModelRes) {
                        $err = mysql_error();
                        mysql_query("ROLLBACK");
                        $message = "تعذر التحقق من عدم تكرار اسم المستهلك: " . $err;
                        $messageType = "error";
                    } elseif (mysql_num_rows($dupModelRes) > 0) {
                        mysql_query("ROLLBACK");
                        $message = "هذا المستهلك مسجل بالفعل بنفس الاسم والنوع والماركة ضمن منظومة المستهلكات.";
                        $messageType = "error";
                    } else {
                        $insModelSql = "INSERT INTO device_model (Model_NM, Type_ID, item_scope, Brand_ID, is_active)
                                        VALUES ('$safeConsumableNM', " . (int) $Type_ID . ", 'consumable', $brandSqlVal, 1)";
                        $insModelRes = mysql_query($insModelSql);
                        $newModelId = $insModelRes ? (int) mysql_insert_id() : 0;

                        if (!$insModelRes || $newModelId <= 0) {
                            $err = mysql_error();
                            mysql_query("ROLLBACK");
                            $message = "تعذر تسجيل اسم المستهلك في قائمة موديلات المستهلكات: " . $err;
                            $messageType = "error";
                        } else {
                            $insStoreSql = "INSERT INTO consumed_store (Type_ID, Brand_ID, Model_ID, Quantity, Unit, is_active)
                                            VALUES (" . (int) $Type_ID . ", $brandSqlVal, $newModelId, " . (int) $Quantity . ", '$safeUnit', 1)";
                            $insStoreRes = mysql_query($insStoreSql);
                            $newConsumedId = $insStoreRes ? (int) mysql_insert_id() : 0;

                            if (!$insStoreRes || $newConsumedId <= 0) {
                                $err = mysql_error();
                                mysql_query("ROLLBACK");
                                $message = "تعذر تسجيل المستهلك الجديد في مخزن المستهلكات: " . $err;
                                $messageType = "error";
                            } elseif (!mysql_query("COMMIT")) {
                                $err = mysql_error();
                                mysql_query("ROLLBACK");
                                $message = "تعذر إتمام عملية الحفظ: " . $err;
                                $messageType = "error";
                            } else {
                                writeActivityLog(
                                    "create",
                                    "device_model",
                                    $newModelId,
                                    "تم إنشاء موديل مستهلك تلقائيًا عند إضافة مستهلك جديد",
                                    null,
                                    activityLogReadRecord("device_model", $newModelId)
                                );
                                writeActivityLog(
                                    "create",
                                    "consumed_store",
                                    $newConsumedId,
                                    "تمت إضافة مستهلك جديد في منظومة المستهلكات",
                                    null,
                                    activityLogReadRecord("consumed_store", $newConsumedId)
                                );
                                $message = "تم تسجيل المستهلك الجديد بنجاح داخل منظومة المستهلكات فقط.";
                            }
                        }
                    }
                }
            }
        } elseif ($cAction === "edit_consumable") {
            $Consumed_Device_ID = isset($_POST["Consumed_Device_ID"]) && is_scalar($_POST["Consumed_Device_ID"])
                ? filter_var($_POST["Consumed_Device_ID"], FILTER_VALIDATE_INT)
                : false;
            $Brand_ID = isset($_POST["Brand_ID"]) && $_POST["Brand_ID"] !== "" && is_scalar($_POST["Brand_ID"])
                ? filter_var($_POST["Brand_ID"], FILTER_VALIDATE_INT)
                : 0;
            $Unit = isset($_POST["Unit"]) && is_string($_POST["Unit"]) ? trim($_POST["Unit"]) : "";

            if ($Consumed_Device_ID === false || $Consumed_Device_ID <= 0 || $Unit === "") {
                $message = "برجاء اختيار المستهلك وتحديد الوحدة بشكل صحيح.";
                $messageType = "error";
            } elseif ($Brand_ID !== 0 && ($Brand_ID === false || !isAllowedBrand($Brand_ID, "consumable", false))) {
                $message = "الماركة المختارة لا تتبع منظومة المستهلكات.";
                $messageType = "error";
            } else {
                $curRes = mysql_query("SELECT cs.Consumed_Device_ID, cs.Type_ID, cs.Model_ID FROM consumed_store cs INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID WHERE cs.Consumed_Device_ID = $Consumed_Device_ID AND dt.item_scope = 'consumable' LIMIT 1");
                if (!$curRes || mysql_num_rows($curRes) === 0) {
                    $message = "المستهلك المحدد غير موجود ضمن منظومة المستهلكات.";
                    $messageType = "error";
                } else {
                    $curRow = mysql_fetch_assoc($curRes);
                    $safeUnit = mysql_real_escape_string($Unit);
                    $dupRes = mysql_query("SELECT Consumed_Device_ID FROM consumed_store WHERE Type_ID = " . (int) $curRow["Type_ID"] . " AND Model_ID = " . (int) $curRow["Model_ID"] . " AND Unit = '$safeUnit' AND Consumed_Device_ID <> $Consumed_Device_ID LIMIT 1");
                    if ($dupRes && mysql_num_rows($dupRes) > 0) {
                        $message = "يوجد سجل مستهلك آخر بنفس الموديل والوحدة.";
                        $messageType = "error";
                    } else {
                        $oldStore = activityLogReadRecord("consumed_store", $Consumed_Device_ID);
                        $brandSqlVal = $Brand_ID > 0 ? (int) $Brand_ID : "NULL";
                        $updRes = mysql_query("UPDATE consumed_store SET Brand_ID = $brandSqlVal, Unit = '$safeUnit' WHERE Consumed_Device_ID = $Consumed_Device_ID");
                        if (!$updRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("update", "consumed_store", $Consumed_Device_ID, "تم تعديل بيانات مستهلك", $oldStore, activityLogReadRecord("consumed_store", $Consumed_Device_ID));
                        $message = "تم تعديل بيانات المستهلك بنجاح.";
                    }
                }
            }
        } elseif ($cAction === "تفعيل" || $cAction === "إلغاء التفعيل") {
            $Consumed_Device_ID = isset($_POST["Consumed_Device_ID"]) && is_scalar($_POST["Consumed_Device_ID"])
                ? filter_var($_POST["Consumed_Device_ID"], FILTER_VALIDATE_INT)
                : false;
            if ($Consumed_Device_ID === false || $Consumed_Device_ID <= 0) {
                $message = "برجاء اختيار مستهلك صالح.";
                $messageType = "error";
            } else {
                $curRes = mysql_query("SELECT cs.Consumed_Device_ID FROM consumed_store cs INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID WHERE cs.Consumed_Device_ID = $Consumed_Device_ID AND dt.item_scope = 'consumable' LIMIT 1");
                if (!$curRes || mysql_num_rows($curRes) === 0) {
                    $message = "المستهلك المحدد غير موجود ضمن منظومة المستهلكات.";
                    $messageType = "error";
                } else {
                    $oldStore = activityLogReadRecord("consumed_store", $Consumed_Device_ID);
                    $isActive = $cAction === "تفعيل" ? 1 : 0;
                    $updRes = mysql_query("UPDATE consumed_store SET is_active = $isActive WHERE Consumed_Device_ID = $Consumed_Device_ID");
                    if (!$updRes) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog("update", "consumed_store", $Consumed_Device_ID, "تم تغيير حالة تفعيل مستهلك", $oldStore, activityLogReadRecord("consumed_store", $Consumed_Device_ID));
                    $message = $isActive ? "تم تفعيل المستهلك بنجاح." : "تم إلغاء تفعيل المستهلك بنجاح.";
                }
            }
        } elseif ($cAction === "delete_consumable") {
            $Consumed_Device_ID = isset($_POST["Consumed_Device_ID"]) && is_scalar($_POST["Consumed_Device_ID"])
                ? filter_var($_POST["Consumed_Device_ID"], FILTER_VALIDATE_INT)
                : false;
            if ($Consumed_Device_ID === false || $Consumed_Device_ID <= 0) {
                $message = "برجاء اختيار مستهلك صالح للحذف.";
                $messageType = "error";
            } else {
                $curRes = mysql_query("SELECT cs.Consumed_Device_ID, cs.Type_ID, cs.Model_ID, cs.Quantity FROM consumed_store cs INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID WHERE cs.Consumed_Device_ID = $Consumed_Device_ID AND dt.item_scope = 'consumable' LIMIT 1");
                if (!$curRes || mysql_num_rows($curRes) === 0) {
                    $message = "المستهلك المحدد غير موجود ضمن منظومة المستهلكات.";
                    $messageType = "error";
                } else {
                    $curRow = mysql_fetch_assoc($curRes);
                    $cTypeId = (int) $curRow["Type_ID"];
                    $cModelId = (int) $curRow["Model_ID"];
                    $hasBalance = (int) $curRow["Quantity"] > 0;
                    $hasHistory = false;
                    foreach (array("consumed_device", "consumed_output", "consumed_output2", "consumed_dir_3ohda") as $histTable) {
                        $hRes = mysql_query("SELECT 1 FROM `$histTable` WHERE Type_ID = $cTypeId AND Model_ID = $cModelId LIMIT 1");
                        if ($hRes && mysql_num_rows($hRes) > 0) {
                            $hasHistory = true;
                            break;
                        }
                    }
                    if ($hasBalance || $hasHistory) {
                        $message = "لا يمكن حذف هذا المستهلك لوجود رصيد حالي أو حركات توريد/صرف مسجلة عليه؛ يمكنك إلغاء تفعيله بدلًا من الحذف للحفاظ على البيانات التاريخية.";
                        $messageType = "error";
                    } else {
                        $oldStore = activityLogReadRecord("consumed_store", $Consumed_Device_ID);
                        $delRes = mysql_query("DELETE FROM consumed_store WHERE Consumed_Device_ID = $Consumed_Device_ID");
                        if (!$delRes) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("delete", "consumed_store", $Consumed_Device_ID, "تم حذف مستهلك غير مستخدم من المخزن", $oldStore, null);
                        $message = "تم حذف المستهلك بنجاح.";
                    }
                }
            }
        }
    }

    if ($message !== "") {
        $cssClass = $messageType === "error" ? "msg-box msg-error" : "msg-box msg-success";
        echo '<div class="' . $cssClass . '">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
    }
    ?>

    <p align="center"><FONT FACE="arial" SIZE="6"><B>إدارة الماركات والموديلات والمستهلكات</B></FONT></p>

    <!-- الاختيارات الثلاثة الأساسية المستقلة -->
    <form action="editmodel.php" method="post" DIR="rtl" class="ent-bare-form">
        <input type="hidden" name="tab" value="<?php echo htmlspecialchars($activeTab, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="primary-actions-bar">
            <input type="submit" name="update" value="إضافة ماركة" class="btn-add-brand">
            <input type="submit" name="update" value="إضافة موديل" class="btn-add-model">
            <input type="submit" name="update" value="إضافة مستهلك" class="btn-add-consumable">
        </div>
    </form>

    <!-- تبويبات الفصل التام بين المنظومتين -->
    <div class="scope-tabs">
        <a href="model.php?tab=device" class="<?php echo $activeTab === "device" ? "active-tab" : ""; ?>">منظومة الأجهزة (الماركات والموديلات)</a>
        <a href="model.php?tab=consumable" class="<?php echo $activeTab === "consumable" ? "active-tab" : ""; ?>">منظومة المستهلكات (الماركات والموديلات)</a>
        <a href="model.php?tab=consumables_store" class="<?php echo $activeTab === "consumables_store" ? "active-tab" : ""; ?>">الأصناف المستهلكة المسجلة بالمخزن</a>
    </div>

    <?php
    $searchQuery = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
    $filterTypeId = isset($_GET["filter_type_id"]) && is_scalar($_GET["filter_type_id"]) ? intval($_GET["filter_type_id"]) : 0;

    if ($activeTab === "device" || $activeTab === "consumable") {
        $scope = $activeTab;
        $scopeLabel = $scope === "consumable" ? "المستهلكات" : "الأجهزة";
        ?>
        <form action="editmodel.php" method="post" DIR="rtl" class="ent-bare-form">
            <input type="hidden" name="scope" value="<?php echo $scope; ?>">
            <input type="hidden" name="tab" value="<?php echo $activeTab; ?>">
            <div class="secondary-actions">
                <input type="submit" name="update" value="تعديل ماركة">
                <input type="submit" name="update" value="تفعيل / إلغاء تفعيل ماركة">
                <input type="submit" name="update" value="حذف ماركة">
                <input type="submit" name="update" value="تعديل موديل">
                <input type="submit" name="update" value="تفعيل / إلغاء تفعيل موديل">
                <input type="submit" name="update" value="حذف موديل">
            </div>
        </form>

        <!-- بحث منفصل داخل المنظومة المختارة فقط -->
        <form method="get" action="model.php" DIR="rtl" class="search-bar" style="box-shadow:none;background:transparent;max-width:none;">
            <input type="hidden" name="tab" value="<?php echo $activeTab; ?>">
            <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>" placeholder="بحث في موديلات وماركات <?php echo $scopeLabel; ?> فقط...">
            <select name="filter_type_id">
                <option value="0">كل أنواع <?php echo $scopeLabel; ?></option>
                <?php
                $ftRes = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_NM ASC");
                if ($ftRes) {
                    while ($ftRow = mysql_fetch_assoc($ftRes)) {
                        $sel = ((int) $ftRow["Type_ID"] === $filterTypeId) ? " selected" : "";
                        echo '<option value="' . (int) $ftRow["Type_ID"] . '"' . $sel . '>' . htmlspecialchars($ftRow["Type_NM"], ENT_QUOTES, 'UTF-8') . '</option>';
                    }
                }
                ?>
            </select>
            <button type="submit" style="padding:7px 18px;">بحث</button>
            <a href="model.php?tab=<?php echo $activeTab; ?>" style="padding:7px 14px;text-decoration:none;background:#ddd;color:#000;border-radius:4px;">عرض الكل</a>
        </form>

        <!-- جدول الماركات -->
        <h2 class="section-title">ماركات <?php echo $scopeLabel; ?></h2>
        <?php
        $brandWhere = "item_scope = '$scope'";
        if ($searchQuery !== "") {
            $safeQ = mysql_real_escape_string($searchQuery);
            $brandWhere .= " AND Brand_NM LIKE '%$safeQ%'";
        }
        $brandsRes = mysql_query("SELECT Brand_ID, Brand_NM, is_active FROM brands WHERE $brandWhere ORDER BY Brand_ID ASC");
        if (!$brandsRes) {
            die("Database access failed: " . mysql_error());
        }
        echo '<table class="data-table"><thead><tr><th>كود الماركة</th><th>اسم الماركة</th><th>المنظومة</th><th>الحالة</th></tr></thead><tbody>';
        if (mysql_num_rows($brandsRes) === 0) {
            echo '<tr><td colspan="4">لا توجد ماركات مسجلة حاليًا ضمن منظومة ' . $scopeLabel . '.</td></tr>';
        } else {
            while ($bRow = mysql_fetch_assoc($brandsRes)) {
                $stClass = (int) $bRow["is_active"] === 1 ? "status-active" : "status-inactive";
                $stText = (int) $bRow["is_active"] === 1 ? "مفعل" : "غير مفعل";
                echo '<tr><td>' . (int) $bRow["Brand_ID"] . '</td><td>' . htmlspecialchars($bRow["Brand_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . $scopeLabel . '</td><td class="' . $stClass . '">' . $stText . '</td></tr>';
            }
        }
        echo '</tbody></table>';
        ?>

        <!-- جدول الموديلات -->
        <h2 class="section-title">موديلات <?php echo $scopeLabel; ?></h2>
        <?php
        $modelWhere = array("dm.item_scope = '$scope'", "dt.item_scope = '$scope'");
        if ($filterTypeId > 0) {
            $modelWhere[] = "dm.Type_ID = $filterTypeId";
        }
        if ($searchQuery !== "") {
            $safeQ = mysql_real_escape_string($searchQuery);
            $modelWhere[] = "(dm.Model_NM LIKE '%$safeQ%' OR dt.Type_NM LIKE '%$safeQ%' OR COALESCE(b.Brand_NM, '') LIKE '%$safeQ%')";
        }
        $modelsSql = "SELECT dm.Model_ID, dm.Model_NM, dt.Type_NM, COALESCE(b.Brand_NM, '—') AS Brand_NM, dm.is_active
                      FROM device_model dm
                      INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID
                      LEFT JOIN brands b ON b.Brand_ID = dm.Brand_ID AND b.item_scope = '$scope'
                      WHERE " . implode(" AND ", $modelWhere) . "
                      ORDER BY dm.Model_ID ASC";
        $modelsRes = mysql_query($modelsSql);
        if (!$modelsRes) {
            die("Database access failed: " . mysql_error());
        }
        echo '<table class="data-table"><thead><tr><th>كود الموديل</th><th>الموديل</th><th>الماركة</th><th>النوع</th><th>الحالة</th></tr></thead><tbody>';
        if (mysql_num_rows($modelsRes) === 0) {
            echo '<tr><td colspan="5">لا توجد موديلات مطابقة ضمن منظومة ' . $scopeLabel . '.</td></tr>';
        } else {
            while ($mRow = mysql_fetch_assoc($modelsRes)) {
                $stClass = (int) $mRow["is_active"] === 1 ? "status-active" : "status-inactive";
                $stText = (int) $mRow["is_active"] === 1 ? "مفعل" : "غير مفعل";
                echo '<tr><td>' . (int) $mRow["Model_ID"] . '</td><td>' . htmlspecialchars($mRow["Model_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($mRow["Brand_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($mRow["Type_NM"], ENT_QUOTES, 'UTF-8') . '</td><td class="' . $stClass . '">' . $stText . '</td></tr>';
            }
        }
        echo '</tbody></table>';
    } else {
        // تبويب الأصناف المستهلكة المسجلة بالمخزن
        ?>
        <form action="editmodel.php" method="post" DIR="rtl" class="ent-bare-form">
            <input type="hidden" name="scope" value="consumable">
            <input type="hidden" name="tab" value="consumables_store">
            <div class="secondary-actions">
                <input type="submit" name="update" value="تعديل مستهلك">
                <input type="submit" name="update" value="تفعيل / إلغاء تفعيل مستهلك">
                <input type="submit" name="update" value="حذف مستهلك">
            </div>
        </form>

        <form method="get" action="model.php" DIR="rtl" class="search-bar" style="box-shadow:none;background:transparent;max-width:none;">
            <input type="hidden" name="tab" value="consumables_store">
            <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>" placeholder="بحث في المستهلكات المسجلة...">
            <select name="filter_type_id">
                <option value="0">كل أنواع المستهلكات</option>
                <?php
                $ftRes = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = 'consumable' ORDER BY Type_NM ASC");
                if ($ftRes) {
                    while ($ftRow = mysql_fetch_assoc($ftRes)) {
                        $sel = ((int) $ftRow["Type_ID"] === $filterTypeId) ? " selected" : "";
                        echo '<option value="' . (int) $ftRow["Type_ID"] . '"' . $sel . '>' . htmlspecialchars($ftRow["Type_NM"], ENT_QUOTES, 'UTF-8') . '</option>';
                    }
                }
                ?>
            </select>
            <button type="submit" style="padding:7px 18px;">بحث</button>
            <a href="model.php?tab=consumables_store" style="padding:7px 14px;text-decoration:none;background:#ddd;color:#000;border-radius:4px;">عرض الكل</a>
        </form>

        <h2 class="section-title">المستهلكات المسجلة في مخزن المستهلكات</h2>
        <?php
        $storeWhere = array("dt.item_scope = 'consumable'", "dm.item_scope = 'consumable'");
        if ($filterTypeId > 0) {
            $storeWhere[] = "cs.Type_ID = $filterTypeId";
        }
        if ($searchQuery !== "") {
            $safeQ = mysql_real_escape_string($searchQuery);
            $storeWhere[] = "(dm.Model_NM LIKE '%$safeQ%' OR dt.Type_NM LIKE '%$safeQ%' OR COALESCE(b.Brand_NM, b2.Brand_NM, '') LIKE '%$safeQ%')";
        }
        $storeSql = "SELECT cs.Consumed_Device_ID, dt.Type_NM, COALESCE(b.Brand_NM, b2.Brand_NM, '—') AS Brand_NM, dm.Model_NM, cs.Quantity, cs.Unit, cs.is_active
                     FROM consumed_store cs
                     INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID
                     INNER JOIN device_model dm ON dm.Model_ID = cs.Model_ID
                     LEFT JOIN brands b ON b.Brand_ID = cs.Brand_ID AND b.item_scope = 'consumable'
                     LEFT JOIN brands b2 ON b2.Brand_ID = dm.Brand_ID AND b2.item_scope = 'consumable'
                     WHERE " . implode(" AND ", $storeWhere) . "
                     ORDER BY dt.Type_NM ASC, dm.Model_NM ASC";
        $storeRes = mysql_query($storeSql);
        if (!$storeRes) {
            die("Database access failed: " . mysql_error());
        }
        echo '<table class="data-table"><thead><tr><th>كود الصنف</th><th>نوع المستهلك</th><th>الماركة</th><th>موديل المستهلك</th><th>الرصيد الحالي</th><th>الوحدة</th><th>الحالة</th></tr></thead><tbody>';
        if (mysql_num_rows($storeRes) === 0) {
            echo '<tr><td colspan="7">لا توجد مستهلكات مطابقة للبحث.</td></tr>';
        } else {
            while ($sRow = mysql_fetch_assoc($storeRes)) {
                $stClass = (int) $sRow["is_active"] === 1 ? "status-active" : "status-inactive";
                $stText = (int) $sRow["is_active"] === 1 ? "مفعل" : "غير مفعل";
                echo '<tr><td>' . (int) $sRow["Consumed_Device_ID"] . '</td><td>' . htmlspecialchars($sRow["Type_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($sRow["Brand_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($sRow["Model_NM"], ENT_QUOTES, 'UTF-8') . '</td><td>' . (int) $sRow["Quantity"] . '</td><td>' . htmlspecialchars($sRow["Unit"], ENT_QUOTES, 'UTF-8') . '</td><td class="' . $stClass . '">' . $stText . '</td></tr>';
            }
        }
        echo '</tbody></table>';
    }
    ?>

    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>
