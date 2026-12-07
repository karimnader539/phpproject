<?php
if (session_id() === "") {
    session_start();
}
require_once "../../../../config/connect.php";
require_once "../../../../config/used_functions.php";
require_once "../../../../config/activity_logger.php";

header("Content-Type: application/json; charset=utf-8");

$action = isset($_REQUEST["action"]) && is_string($_REQUEST["action"]) ? trim($_REQUEST["action"]) : "";
$scope = isset($_REQUEST["scope"]) && is_string($_REQUEST["scope"]) ? trim($_REQUEST["scope"]) : "";

if (!in_array($scope, array("device", "consumable"), true)) {
    http_response_code(400);
    echo json_encode(array("error" => "المنظومة المحددة غير صحيحة."), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "add_consumable_type" && $scope === "consumable") {
    if (!isset($_SESSION["3ohda_userstate"]) || $_SESSION["3ohda_userstate"] !== "admin") {
        http_response_code(403);
        echo json_encode(array("error" => "إضافة نوع مستهلك جديد متاحة للمدير فقط."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $typeName = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"]) ? trim($_POST["Type_NM"]) : "";
    if ($typeName === "") {
        http_response_code(400);
        echo json_encode(array("error" => "برجاء إدخال اسم نوع المستهلك الجديد."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $safeTypeName = mysql_real_escape_string($typeName);
    $dupRes = mysql_query("SELECT Type_ID, item_scope FROM device_type WHERE Type_NM = '$safeTypeName' LIMIT 1");
    if ($dupRes && mysql_num_rows($dupRes) > 0) {
        $dupRow = mysql_fetch_assoc($dupRes);
        $dupMsg = $dupRow["item_scope"] === "consumable"
            ? "هذا النوع مسجل بالفعل ضمن أنواع المستهلكات."
            : "هذا الاسم مسجل بالفعل ضمن أنواع الأجهزة؛ برجاء استخدام اسم مختلف للمستهلك.";
        http_response_code(409);
        echo json_encode(array("error" => $dupMsg), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $insRes = mysql_query("INSERT INTO device_type (Type_NM, item_scope, is_active) VALUES ('$safeTypeName', 'consumable', 1)");
    if (!$insRes) {
        http_response_code(500);
        echo json_encode(array("error" => "تعذر حفظ نوع المستهلك الجديد: " . mysql_error()), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $newTypeId = (int) mysql_insert_id();
    writeActivityLog("create", "device_type", $newTypeId, "تمت إضافة نوع مستهلك جديد", null, activityLogReadRecord("device_type", $newTypeId));
    echo json_encode(array("id" => $newTypeId, "name" => $typeName), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "add_consumable_model" && $scope === "consumable") {
    if (!isset($_SESSION["3ohda_userstate"]) || $_SESSION["3ohda_userstate"] !== "admin") {
        http_response_code(403);
        echo json_encode(array("error" => "إضافة موديل مستهلك جديد متاحة للمدير فقط."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $typeId = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"]) ? intval($_POST["Type_ID"]) : 0;
    $brandId = isset($_POST["Brand_ID"]) && $_POST["Brand_ID"] !== "" && is_scalar($_POST["Brand_ID"]) ? intval($_POST["Brand_ID"]) : 0;
    $modelName = isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"]) ? trim($_POST["Model_NM"]) : "";

    if ($typeId <= 0 || !isAllowedConsumedDeviceType($typeId, true)) {
        http_response_code(400);
        echo json_encode(array("error" => "نوع المستهلك المختار غير مفعل أو غير صحيح."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($brandId > 0 && !isAllowedBrand($brandId, "consumable", true)) {
        http_response_code(400);
        echo json_encode(array("error" => "ماركة المستهلك المختارة غير مفعلة أو غير صحيحة."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($modelName === "") {
        http_response_code(400);
        echo json_encode(array("error" => "برجاء إدخال اسم موديل المستهلك الجديد."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $safeModelName = mysql_real_escape_string($modelName);
    $dupRes = mysql_query("SELECT Model_ID FROM device_model WHERE Model_NM = '$safeModelName' AND Type_ID = $typeId AND item_scope = 'consumable' LIMIT 1");
    if ($dupRes && mysql_num_rows($dupRes) > 0) {
        http_response_code(409);
        echo json_encode(array("error" => "هذا الموديل مسجل بالفعل لنفس نوع المستهلك."), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $brandSqlVal = $brandId > 0 ? $brandId : "NULL";
    $insRes = mysql_query("INSERT INTO device_model (Model_NM, Type_ID, item_scope, Brand_ID, is_active) VALUES ('$safeModelName', $typeId, 'consumable', $brandSqlVal, 1)");
    if (!$insRes) {
        http_response_code(500);
        echo json_encode(array("error" => "تعذر حفظ موديل المستهلك الجديد: " . mysql_error()), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $newModelId = (int) mysql_insert_id();
    writeActivityLog("create", "device_model", $newModelId, "تمت إضافة موديل مستهلك جديد", null, activityLogReadRecord("device_model", $newModelId));
    echo json_encode(array("id" => $newModelId, "name" => $modelName, "type_id" => $typeId, "brand_id" => $brandId), JSON_UNESCAPED_UNICODE);
    exit;
}

$activeOnly = !(isset($_GET["include_inactive"]) && $_GET["include_inactive"] === "1");

if ($action === "types_and_brands") {
    $typeWhere = "item_scope = '$scope'" . ($activeOnly ? " AND is_active = 1" : "");
    $typeRes = mysql_query("SELECT Type_ID, Type_NM, is_active FROM device_type WHERE $typeWhere ORDER BY Type_NM ASC");
    if (!$typeRes) {
        http_response_code(500);
        echo json_encode(array("error" => mysql_error()), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $types = array();
    while ($row = mysql_fetch_assoc($typeRes)) {
        $types[] = array(
            "id" => (int) $row["Type_ID"],
            "name" => $row["Type_NM"],
            "is_active" => (int) $row["is_active"]
        );
    }

    $brandWhere = "item_scope = '$scope'" . ($activeOnly ? " AND is_active = 1" : "");
    $brandRes = mysql_query("SELECT Brand_ID, Brand_NM, is_active FROM brands WHERE $brandWhere ORDER BY Brand_NM ASC");
    if (!$brandRes) {
        http_response_code(500);
        echo json_encode(array("error" => mysql_error()), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $brands = array();
    while ($row = mysql_fetch_assoc($brandRes)) {
        $brands[] = array(
            "id" => (int) $row["Brand_ID"],
            "name" => $row["Brand_NM"],
            "is_active" => (int) $row["is_active"]
        );
    }

    echo json_encode(array("types" => $types, "brands" => $brands), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === "models") {
    $typeId = isset($_GET["Type_ID"]) && is_scalar($_GET["Type_ID"]) ? intval($_GET["Type_ID"]) : 0;
    $brandId = isset($_GET["Brand_ID"]) && is_scalar($_GET["Brand_ID"]) ? intval($_GET["Brand_ID"]) : 0;

    $where = array(
        "dm.item_scope = '$scope'",
        "dt.item_scope = '$scope'"
    );
    if ($activeOnly) {
        $where[] = "dm.is_active = 1";
        $where[] = "dt.is_active = 1";
    }
    if ($typeId > 0) {
        $where[] = "dm.Type_ID = $typeId";
    }
    if ($brandId > 0) {
        $where[] = "dm.Brand_ID = $brandId";
    }

    $sql = "SELECT dm.Model_ID, dm.Model_NM, dm.Type_ID, dm.Brand_ID, dm.is_active, b.Brand_NM
            FROM device_model dm
            INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID
            LEFT JOIN brands b ON b.Brand_ID = dm.Brand_ID AND b.item_scope = '$scope'
            WHERE " . implode(" AND ", $where) . "
            ORDER BY dm.Model_NM ASC";
    $res = mysql_query($sql);
    if (!$res) {
        http_response_code(500);
        echo json_encode(array("error" => mysql_error()), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $models = array();
    while ($row = mysql_fetch_assoc($res)) {
        $models[] = array(
            "id" => (int) $row["Model_ID"],
            "name" => $row["Model_NM"],
            "type_id" => (int) $row["Type_ID"],
            "brand_id" => $row["Brand_ID"] !== null ? (int) $row["Brand_ID"] : 0,
            "brand_name" => $row["Brand_NM"] !== null ? $row["Brand_NM"] : "",
            "is_active" => (int) $row["is_active"]
        );
    }

    echo json_encode(array("models" => $models), JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(array("error" => "الإجراء المطلوب غير مدعوم."), JSON_UNESCAPED_UNICODE);
