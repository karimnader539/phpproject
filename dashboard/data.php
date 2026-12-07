<?php
header("Content-Type: application/json; charset=utf-8");
if (session_id() === "") {
    session_start();
}
if (!isset($_SESSION["3ohda_userstate"])) {
    http_response_code(401);
    echo json_encode(array("error" => "يلزم تسجيل الدخول."));
    exit;
}
if ($_SESSION["3ohda_userstate"] !== "admin") {
    http_response_code(403);
    echo json_encode(array("error" => "هذه البيانات متاحة للمدير فقط."));
    exit;
}

require_once __DIR__ . "/_common.php";
$connection = dashboardConnect();

function dashboardApiError($status, $message) {
    http_response_code($status);
    echo json_encode(array("error" => $message), JSON_UNESCAPED_UNICODE);
    exit;
}

function dashboardApiDate($key) {
    if (!isset($_GET[$key]) || $_GET[$key] === "") {
        return null;
    }
    $value = $_GET[$key];
    if (!is_string($value) || !preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $value, $parts) ||
        !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]) || (int) $parts[1] < 1000) {
        dashboardApiError(400, "صيغة التاريخ غير صحيحة.");
    }
    return $value;
}

function dashboardApiId($key, $table, $column, $connection) {
    if (!isset($_GET[$key]) || $_GET[$key] === "") {
        return null;
    }
    if (!is_string($_GET[$key]) || !preg_match('/^[1-9][0-9]{0,9}$/', $_GET[$key])) {
        dashboardApiError(400, "قيمة أحد الفلاتر غير صحيحة.");
    }
    $id = (int) $_GET[$key];
    $result = mysqli_query($connection, "SELECT `$column` FROM `$table` WHERE `$column`=$id LIMIT 1");
    if (!$result) {
        dashboardApiError(500, "تعذر التحقق من قيمة الفلتر.");
    }
    $exists = mysqli_num_rows($result) === 1;
    mysqli_free_result($result);
    if (!$exists) {
        dashboardApiError(400, "قيمة الفلتر غير موجودة.");
    }
    return $id;
}

function dashboardApiDateConditions($column, $start, $end) {
    $parts = array("$column >= '1000-01-01'");
    if ($start !== null) {
        $parts[] = "$column >= '$start'";
    }
    if ($end !== null) {
        $parts[] = "$column <= '$end'";
    }
    return $parts;
}

function dashboardApiWhere($parts) {
    return count($parts) ? " WHERE " . implode(" AND ", $parts) : "";
}

function dashboardApiRows($connection, $sql) {
    $result = mysqli_query($connection, $sql);
    if (!$result) {
        dashboardApiError(500, "تعذر تحميل بيانات الإحصائيات: " . mysqli_error($connection));
    }
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
    return $rows;
}

function dashboardApiScalar($connection, $sql, $key) {
    $rows = dashboardApiRows($connection, $sql);
    return count($rows) ? (int) $rows[0][$key] : 0;
}

function dashboardApiChart($type, $title, $rows, $wide, $horizontal) {
    $labels = array();
    $values = array();
    foreach ($rows as $row) {
        $labels[] = (string) $row["label"];
        $values[] = (int) $row["total"];
    }
    return array(
        "type" => $type,
        "title" => $title,
        "labels" => $labels,
        "datasets" => array(array("label" => $title, "data" => $values)),
        "wide" => (bool) $wide,
        "tall" => count($labels) > 10,
        "horizontal" => (bool) $horizontal
    );
}

function dashboardApiMultiChart($type, $title, $labels, $datasets, $wide) {
    return array(
        "type" => $type,
        "title" => $title,
        "labels" => $labels,
        "datasets" => $datasets,
        "wide" => (bool) $wide,
        "tall" => count($labels) > 10,
        "horizontal" => false
    );
}

function dashboardApiMonthly($rows, $seriesKeys, $seriesLabels) {
    $periods = array();
    foreach ($rows as $row) {
        if (!isset($periods[$row["period"]])) {
            $periods[$row["period"]] = array_fill_keys($seriesKeys, 0);
        }
        if (isset($periods[$row["period"]][$row["series"]])) {
            $periods[$row["period"]][$row["series"]] = (int) $row["total"];
        }
    }
    ksort($periods);
    $labels = array_keys($periods);
    $datasets = array();
    foreach ($seriesKeys as $index => $key) {
        $values = array();
        foreach ($labels as $label) {
            $values[] = $periods[$label][$key];
        }
        $datasets[] = array("label" => $seriesLabels[$index], "data" => $values);
    }
    return array($labels, $datasets);
}

$page = isset($_GET["page"]) && is_string($_GET["page"]) ? $_GET["page"] : "";
$validPages = array("summary", "devices", "movement", "maintenance", "consumables");
if (!in_array($page, $validPages, true)) {
    dashboardApiError(400, "صفحة الإحصائيات غير معروفة.");
}
$startDate = dashboardApiDate("date_from");
$endDate = dashboardApiDate("date_to");
if ($startDate !== null && $endDate !== null && $startDate > $endDate) {
    dashboardApiError(400, "تاريخ البداية يجب أن يسبق تاريخ النهاية.");
}
$typeId = dashboardApiId("type_id", "device_type", "Type_ID", $connection);
$dir1Id = dashboardApiId("dir1_id", "dir1_output", "Dir1_ID", $connection);
$expectedTypeScope = $page === "consumables" ? "consumable" : "device";
if ($typeId !== null) {
    $scopeCheck = mysqli_query($connection, "SELECT Type_ID FROM device_type WHERE Type_ID=$typeId AND item_scope='$expectedTypeScope' LIMIT 1");
    if (!$scopeCheck || mysqli_num_rows($scopeCheck) !== 1) {
        dashboardApiError(400, $expectedTypeScope === "consumable" ? "النوع المختار لا يتبع منظومة المستهلكات." : "النوع المختار لا يتبع منظومة الأجهزة.");
    }
    mysqli_free_result($scopeCheck);
}

$deviceScopeFilter = "EXISTS (SELECT 1 FROM device_type AS dt_scope WHERE dt_scope.Type_ID=device.Type_ID AND dt_scope.item_scope='device')";
$deviceParts = array($deviceScopeFilter);
if ($typeId !== null) {
    $deviceParts[] = "device.Type_ID=$typeId";
}
if ($dir1Id !== null) {
    $deviceParts[] = "device.Dir1_ID=$dir1Id";
}
$deviceWhere = dashboardApiWhere($deviceParts);
$deviceDateParts = dashboardApiDateConditions("device.Input_Date", $startDate, $endDate);
$filteredDeviceParts = array_merge($deviceParts, $deviceDateParts);

$response = array("cards" => array(), "charts" => array());

if ($page === "summary" || $page === "devices") {
    $stateRows = dashboardApiRows(
        $connection,
        "SELECT state_summary.label, state_summary.total FROM (
            SELECT ds.Device_State_NM AS label, COUNT(d.Device_ID) AS total
            FROM device_state AS ds
            LEFT JOIN device AS d ON d.state=ds.Device_State_ID
                AND EXISTS (SELECT 1 FROM device_type AS dt_s WHERE dt_s.Type_ID=d.Type_ID AND dt_s.item_scope='device')
                AND d.Input_Date >= '1000-01-01'"
            . ($startDate !== null ? " AND d.Input_Date >= '$startDate'" : "")
            . ($endDate !== null ? " AND d.Input_Date <= '$endDate'" : "")
            . ($typeId !== null ? " AND d.Type_ID=$typeId" : "")
            . ($dir1Id !== null ? " AND d.Dir1_ID=$dir1Id" : "") . "
            GROUP BY ds.Device_State_ID, ds.Device_State_NM
            UNION ALL
            SELECT CONCAT('حالة غير معرفة (', d.state, ')') AS label, COUNT(*) AS total
            FROM device AS d
            LEFT JOIN device_state AS ds ON ds.Device_State_ID=d.state
            WHERE ds.Device_State_ID IS NULL AND EXISTS (SELECT 1 FROM device_type AS dt_s WHERE dt_s.Type_ID=d.Type_ID AND dt_s.item_scope='device') AND d.Input_Date >= '1000-01-01'"
            . ($startDate !== null ? " AND d.Input_Date >= '$startDate'" : "")
            . ($endDate !== null ? " AND d.Input_Date <= '$endDate'" : "")
            . ($typeId !== null ? " AND d.Type_ID=$typeId" : "")
            . ($dir1Id !== null ? " AND d.Dir1_ID=$dir1Id" : "") . "
            GROUP BY d.state
        ) AS state_summary ORDER BY state_summary.label"
    );
    $typeRows = dashboardApiRows(
        $connection,
        "SELECT type_summary.label, type_summary.total FROM (
            SELECT dt.Type_NM AS label, COUNT(d.Device_ID) AS total
            FROM device_type AS dt
            LEFT JOIN device AS d ON d.Type_ID=dt.Type_ID
                AND d.Input_Date >= '1000-01-01'"
            . ($startDate !== null ? " AND d.Input_Date >= '$startDate'" : "")
            . ($endDate !== null ? " AND d.Input_Date <= '$endDate'" : "")
            . ($typeId !== null ? " AND d.Type_ID=$typeId" : "")
            . ($dir1Id !== null ? " AND d.Dir1_ID=$dir1Id" : "") . "
            WHERE dt.item_scope='device'" . ($typeId !== null ? " AND dt.Type_ID=$typeId" : "") . "
            GROUP BY dt.Type_ID, dt.Type_NM
        ) AS type_summary ORDER BY type_summary.total DESC, type_summary.label"
    );
    $deptRows = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(d1.Dir1_NM, 'إدارة غير معروفة'), ' - ',
                       COALESCE(d2.Dir2_NM, 'جهة غير محددة')) AS label,
                COUNT(device.Device_ID) AS total
         FROM device
         LEFT JOIN dir1_output AS d1 ON d1.Dir1_ID=device.Dir1_ID
         LEFT JOIN dir2_output AS d2 ON d2.Dir2_ID=device.Dir2_ID AND d2.Dir1_ID=device.Dir1_ID"
            . dashboardApiWhere(array_merge($filteredDeviceParts, array("device.state=1"))) . "
         GROUP BY device.Dir1_ID, device.Dir2_ID, d1.Dir1_NM, d2.Dir2_NM
         ORDER BY total DESC, label LIMIT 15"
    );
    $yearRows = dashboardApiRows(
        $connection,
        "SELECT CAST(YEAR(device.Input_Date) AS CHAR) AS label, COUNT(*) AS total
         FROM device" . dashboardApiWhere($filteredDeviceParts) . "
         GROUP BY YEAR(device.Input_Date) ORDER BY YEAR(device.Input_Date)"
    );
    $modelDeviceParts = array("EXISTS (SELECT 1 FROM device_type AS dt_s WHERE dt_s.Type_ID=d.Type_ID AND dt_s.item_scope='device')");
    if ($typeId !== null) {
        $modelDeviceParts[] = "d.Type_ID=$typeId";
    }
    if ($dir1Id !== null) {
        $modelDeviceParts[] = "d.Dir1_ID=$dir1Id";
    }
    $modelRows = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',d.Model_ID,')')) AS label, COUNT(d.Device_ID) AS total
         FROM device AS d
         LEFT JOIN device_model AS dm ON dm.Model_ID=d.Model_ID"
            . dashboardApiWhere(array_merge($modelDeviceParts, dashboardApiDateConditions("d.Input_Date", $startDate, $endDate))) . "
         GROUP BY d.Model_ID, dm.Model_NM ORDER BY total DESC, label LIMIT 10"
    );
    $incomingMonthly = dashboardApiRows(
        $connection,
        "SELECT DATE_FORMAT(device.Input_Date,'%Y-%m') AS period,'incoming' AS series,COUNT(*) AS total
         FROM device" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("device.Input_Date", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(device.Input_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(o.Output_Date,'%Y-%m'),'outgoing',COUNT(*)
         FROM output AS o
         INNER JOIN device ON device.Device_ID=o.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o.Output_Date", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(o.Output_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(b.Back_DT,'%Y-%m'),'returned',COUNT(*)
         FROM back_process AS b
         INNER JOIN device ON device.Device_ID=b.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("b.Back_DT", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(b.Back_DT,'%Y-%m')"
    );
    list($monthlyLabels, $monthlyDatasets) = dashboardApiMonthly(
        $incomingMonthly,
        array("incoming", "outgoing", "returned"),
        array("الوارد", "المنصرف", "المرتجعات")
    );

    $countTotal = dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device" . dashboardApiWhere($filteredDeviceParts), "total");
    $onHand = dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device" . dashboardApiWhere(array_merge($filteredDeviceParts, array("device.state=0"))), "total");
    $custody = dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device" . dashboardApiWhere(array_merge($filteredDeviceParts, array("device.state=1"))), "total");
    $scrap = dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device" . dashboardApiWhere(array_merge($filteredDeviceParts, array("device.state=2"))), "total");
    $maintenance = dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device" . dashboardApiWhere(array_merge($filteredDeviceParts, array("device.state=4"))), "total");
    if ($page === "summary") {
        $consumableStock = dashboardApiScalar($connection, "SELECT COALESCE(SUM(cs.Quantity),0) AS total FROM consumed_store AS cs"
            . ($typeId !== null ? " WHERE cs.Type_ID=$typeId" : ""), "total");
        $response["cards"] = array(
            array("label" => "إجمالي الأجهزة", "value" => $countTotal),
            array("label" => "عهدة المخزن", "value" => $onHand),
            array("label" => "عهدة الجهات", "value" => $custody),
            array("label" => "تحت الصيانة", "value" => $maintenance),
            array("label" => "أجهزة في التخريد", "value" => $scrap),
            array("label" => "رصيد المستهلكات الحالي", "value" => $consumableStock)
        );
        $response["charts"]["types"] = dashboardApiChart("doughnut", "توزيع الأجهزة حسب النوع", $typeRows, false, false);
        $response["charts"]["states"] = dashboardApiChart("pie", "توزيع الأجهزة حسب الحالة", $stateRows, false, false);
        $response["charts"]["departments"] = dashboardApiChart("bar", "الأجهزة حسب الجهة", $deptRows, true, true);
        $response["charts"]["years"] = dashboardApiChart("line", "الأجهزة حسب سنة الإضافة", $yearRows, true, false);
        $response["charts"]["models"] = dashboardApiChart("bar", "أكثر 10 موديلات انتشارًا", $modelRows, true, true);
        $response["charts"]["monthly"] = dashboardApiMultiChart("line", "الوارد والمنصرف والمرتجعات شهريًا", $monthlyLabels, $monthlyDatasets, true);
    } else {
        $typeModelCounts = dashboardApiRows(
            $connection,
            "SELECT dt.Type_NM AS label, COUNT(dm.Model_ID) AS total
             FROM device_type AS dt
             LEFT JOIN device_model AS dm ON dm.Type_ID=dt.Type_ID AND dm.item_scope='device'
             WHERE dt.item_scope='device'
             GROUP BY dt.Type_ID,dt.Type_NM ORDER BY total DESC,label"
        );
        $response["cards"] = array(
            array("label" => "إجمالي الأجهزة", "value" => $countTotal),
            array("label" => "عهدة الجهات", "value" => $custody),
            array("label" => "أجهزة في التخريد", "value" => $scrap)
        );
        $response["charts"]["types"] = dashboardApiChart("doughnut", "توزيع الأجهزة حسب النوع", $typeRows, false, false);
        $response["charts"]["states"] = dashboardApiChart("doughnut", "توزيع الأجهزة حسب الحالة", $stateRows, false, false);
        $response["charts"]["dept"] = dashboardApiChart("bar", "الأجهزة حسب الجهة", $deptRows, true, true);
        $response["charts"]["years"] = dashboardApiChart("line", "الأجهزة حسب سنة الإضافة", $yearRows, true, false);
        $response["charts"]["models"] = dashboardApiChart("bar", "أكثر 10 موديلات انتشارًا", $modelRows, true, true);
        $response["charts"]["modelsPerType"] = dashboardApiChart("bar", "عدد الموديلات التابعة لكل نوع", $typeModelCounts, true, true);
        $response["charts"]["monthly"] = dashboardApiMultiChart("line", "الوارد والمنصرف والمرتجعات شهريًا", $monthlyLabels, $monthlyDatasets, true);
    }
}

if ($page === "movement") {
    $movementRows = dashboardApiRows(
        $connection,
        "SELECT DATE_FORMAT(device.Input_Date,'%Y-%m') AS period,'incoming' AS series,COUNT(*) AS total
         FROM device"
            . dashboardApiWhere($filteredDeviceParts) . "
         GROUP BY DATE_FORMAT(device.Input_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(o.Output_Date,'%Y-%m'),'outgoing',COUNT(*)
         FROM output AS o INNER JOIN device ON device.Device_ID=o.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o.Output_Date", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(o.Output_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(o2.OUT_2_DT,'%Y-%m'),'output2',COUNT(*)
         FROM output_2 AS o2 INNER JOIN device ON device.Device_ID=o2.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o2.OUT_2_DT", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(o2.OUT_2_DT,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(b.Back_DT,'%Y-%m'),'returned',COUNT(*)
         FROM back_process AS b INNER JOIN device ON device.Device_ID=b.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("b.Back_DT", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(b.Back_DT,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(discount.Discount_Date,'%Y-%m'),'discount',COUNT(*)
         FROM discount INNER JOIN device ON device.Device_ID=discount.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("discount.Discount_Date", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(discount.Discount_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(r.Rubish_Date,'%Y-%m'),'scrap',COUNT(*)
         FROM rubish AS r INNER JOIN device ON device.Device_ID=r.Device_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("r.Rubish_Date", $startDate, $endDate))) . "
         GROUP BY DATE_FORMAT(r.Rubish_Date,'%Y-%m')"
    );
    list($labels, $sets) = dashboardApiMonthly(
        $movementRows,
        array("incoming", "outgoing", "output2", "returned", "discount", "scrap"),
        array("الوارد", "الصرف من المخزن", "التسليم للجهات", "المرتجعات", "الخصم", "التخريد")
    );
    $outputByDepartment = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(d1.Dir1_NM,'إدارة غير معروفة'),' - ',COALESCE(d2.Dir2_NM,'جهة غير محددة')) AS label,COUNT(*) AS total
         FROM output AS o
         INNER JOIN device ON device.Device_ID=o.Device_ID
         LEFT JOIN dir1_output AS d1 ON d1.Dir1_ID=o.Dir1_ID
         LEFT JOIN dir2_output AS d2 ON d2.Dir2_ID=o.Dir2_ID AND d2.Dir1_ID=o.Dir1_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o.Output_Date", $startDate, $endDate))) . "
         GROUP BY o.Dir1_ID,o.Dir2_ID,d1.Dir1_NM,d2.Dir2_NM ORDER BY total DESC,label LIMIT 15"
    );
    $output2Receiver = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(receiver.Rank_NM,''),' ',receiver.out2_receiver_NM) AS label,COUNT(*) AS total
         FROM output_2 AS o2
         INNER JOIN device ON device.Device_ID=o2.Device_ID
         LEFT JOIN out2_receiver AS receiver ON receiver.out2_receiver_ID=o2.out2_receiver_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o2.OUT_2_DT", $startDate, $endDate))) . "
         GROUP BY o2.out2_receiver_ID,label ORDER BY total DESC,label LIMIT 15"
    );
    $returnByDept = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(d1.Dir1_NM,'إدارة غير معروفة'),' - ',COALESCE(d2.Dir2_NM,'جهة غير محددة')) AS label,COUNT(*) AS total
         FROM back_process AS b INNER JOIN device ON device.Device_ID=b.Device_ID
         LEFT JOIN dir1_output AS d1 ON d1.Dir1_ID=b.Back_Dir1_ID
         LEFT JOIN dir2_output AS d2 ON d2.Dir2_ID=b.Back_Dir2_ID AND d2.Dir1_ID=b.Back_Dir1_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("b.Back_DT", $startDate, $endDate))) . "
         GROUP BY b.Back_Dir1_ID,b.Back_Dir2_ID,d1.Dir1_NM,d2.Dir2_NM ORDER BY total DESC,label LIMIT 15"
    );
    $returnByType = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',device.Type_ID,')')) AS label,COUNT(*) AS total
         FROM back_process AS b INNER JOIN device ON device.Device_ID=b.Device_ID
         LEFT JOIN device_type AS dt ON dt.Type_ID=device.Type_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("b.Back_DT", $startDate, $endDate))) . "
         GROUP BY device.Type_ID,dt.Type_NM ORDER BY total DESC,label"
    );
    $outputByModel = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',device.Model_ID,')')) AS label,COUNT(*) AS total
         FROM output AS o INNER JOIN device ON device.Device_ID=o.Device_ID
         LEFT JOIN device_model AS dm ON dm.Model_ID=device.Model_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o.Output_Date", $startDate, $endDate))) . "
         GROUP BY device.Model_ID,dm.Model_NM ORDER BY total DESC,label LIMIT 15"
    );
    $scrapByType = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',device.Type_ID,')')) AS label,COUNT(*) AS total
         FROM rubish AS r INNER JOIN device ON device.Device_ID=r.Device_ID
         LEFT JOIN device_type AS dt ON dt.Type_ID=device.Type_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("r.Rubish_Date", $startDate, $endDate))) . "
         GROUP BY device.Type_ID,dt.Type_NM ORDER BY total DESC,label"
    );
    $scrapByDept = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(d1.Dir1_NM,'إدارة غير معروفة'),' - ',COALESCE(d2.Dir2_NM,'جهة غير محددة')) AS label,COUNT(*) AS total
         FROM rubish AS r INNER JOIN device ON device.Device_ID=r.Device_ID
         LEFT JOIN dir1_output AS d1 ON d1.Dir1_ID=device.Dir1_ID
         LEFT JOIN dir2_output AS d2 ON d2.Dir2_ID=device.Dir2_ID AND d2.Dir1_ID=device.Dir1_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("r.Rubish_Date", $startDate, $endDate))) . "
         GROUP BY device.Dir1_ID,device.Dir2_ID,d1.Dir1_NM,d2.Dir2_NM ORDER BY total DESC,label LIMIT 15"
    );
    $discountByType = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',device.Type_ID,')')) AS label,COUNT(*) AS total
         FROM discount INNER JOIN device ON device.Device_ID=discount.Device_ID
         LEFT JOIN device_type AS dt ON dt.Type_ID=device.Type_ID"
            . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("discount.Discount_Date", $startDate, $endDate))) . "
         GROUP BY device.Type_ID,dt.Type_NM ORDER BY total DESC,label"
    );
    $response["cards"] = array(
        array("label" => "عمليات الصرف", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM output AS o INNER JOIN device ON device.Device_ID=o.Device_ID" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o.Output_Date", $startDate, $endDate))), "total")),
        array("label" => "التسليم للجهات", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM output_2 AS o2 INNER JOIN device ON device.Device_ID=o2.Device_ID" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("o2.OUT_2_DT", $startDate, $endDate))), "total")),
        array("label" => "المرتجعات", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM back_process AS b INNER JOIN device ON device.Device_ID=b.Device_ID" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("b.Back_DT", $startDate, $endDate))), "total")),
        array("label" => "الخصومات", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM discount INNER JOIN device ON device.Device_ID=discount.Device_ID" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("discount.Discount_Date", $startDate, $endDate))), "total")),
        array("label" => "أجهزة التخريد", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM rubish AS r INNER JOIN device ON device.Device_ID=r.Device_ID" . dashboardApiWhere(array_merge($deviceParts, dashboardApiDateConditions("r.Rubish_Date", $startDate, $endDate))), "total"))
    );
    $response["charts"]["movement"] = dashboardApiMultiChart("line", "الحركة الشهرية حسب نوع العملية", $labels, $sets, true);
    $response["charts"]["outputDept"] = dashboardApiChart("bar", "الصرف حسب الجهة", $outputByDepartment, true, true);
    $response["charts"]["outputModel"] = dashboardApiChart("bar", "أكثر الموديلات صرفًا", $outputByModel, true, true);
    $response["charts"]["output2Receiver"] = dashboardApiChart("bar", "التسليم حسب المستلم", $output2Receiver, true, true);
    $response["charts"]["returnDept"] = dashboardApiChart("bar", "المرتجعات حسب الجهة", $returnByDept, true, true);
    $response["charts"]["returnType"] = dashboardApiChart("doughnut", "المرتجعات حسب النوع", $returnByType, false, false);
    $response["charts"]["scrapType"] = dashboardApiChart("doughnut", "التخريد حسب النوع", $scrapByType, false, false);
    $response["charts"]["scrapDept"] = dashboardApiChart("bar", "التخريد حسب جهة الجهاز", $scrapByDept, true, true);
    $response["charts"]["discountType"] = dashboardApiChart("doughnut", "الخصومات حسب النوع", $discountByType, false, false);
}

if ($page === "maintenance") {
    $maintenanceParts = dashboardApiDateConditions("m.In_DT", $startDate, $endDate);
    if ($typeId !== null) {
        $maintenanceParts[] = "d.Type_ID=$typeId";
    }
    if ($dir1Id !== null) {
        $maintenanceParts[] = "d.Dir1_ID=$dir1Id";
    }
    $maintenanceWhere = dashboardApiWhere($maintenanceParts);
    $companyRows = dashboardApiRows(
        $connection,
        "SELECT COALESCE(co.Maintainance_CO_NM,'شركة غير معروفة') AS label,COUNT(*) AS total
         FROM maintainance AS m
         LEFT JOIN maintainance_co AS co ON co.Maintainance_CO_ID=m.Maintainance_CO_ID
         LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . $maintenanceWhere . "
         GROUP BY m.Maintainance_CO_ID,co.Maintainance_CO_NM ORDER BY total DESC,label"
    );
    $problemRows = dashboardApiRows(
        $connection,
        "SELECT CASE WHEN TRIM(m.Problem_Desc)='' THEN 'غير محدد' ELSE LEFT(TRIM(m.Problem_Desc),120) END AS label,
                COUNT(*) AS total
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . $maintenanceWhere . "
         GROUP BY CASE WHEN TRIM(m.Problem_Desc)='' THEN 'غير محدد' ELSE LEFT(TRIM(m.Problem_Desc),120) END
         ORDER BY total DESC,label LIMIT 12"
    );
    $statusRows = dashboardApiRows(
        $connection,
        "SELECT COALESCE(state.State_NM,CONCAT('حالة غير معروفة (',m.Maintain_Dev_State_ID,')')) AS label,COUNT(*) AS total
         FROM maintainance AS m
         LEFT JOIN maintain_dev_state AS state ON state.State_ID=m.Maintain_Dev_State_ID
         LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . $maintenanceWhere . "
         GROUP BY m.Maintain_Dev_State_ID,state.State_NM ORDER BY total DESC,label"
    );
    $maintenanceEntityParts = array();
    if ($typeId !== null) {
        $maintenanceEntityParts[] = "d.Type_ID=$typeId";
    }
    if ($dir1Id !== null) {
        $maintenanceEntityParts[] = "d.Dir1_ID=$dir1Id";
    }
    $maintenanceMonthly = dashboardApiRows(
        $connection,
        "SELECT DATE_FORMAT(m.In_DT,'%Y-%m') AS period,'entered' AS series,COUNT(*) AS total
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . dashboardApiWhere(array_merge(
                $maintenanceEntityParts,
                dashboardApiDateConditions("m.In_DT", $startDate, $endDate)
            )) . "
         GROUP BY DATE_FORMAT(m.In_DT,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(m.Out_DT,'%Y-%m'),'exited',COUNT(*)
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . dashboardApiWhere(array_merge(
                $maintenanceEntityParts,
                dashboardApiDateConditions("m.Out_DT", $startDate, $endDate),
                array("m.Out_DT<=CURDATE()", "m.Out_DT>=m.In_DT")
            )) . "
         GROUP BY DATE_FORMAT(m.Out_DT,'%Y-%m')"
    );
    list($labels, $sets) = dashboardApiMonthly($maintenanceMonthly, array("entered", "exited"), array("دخول الصيانة", "خروج الصيانة"));
    $validDurationWhere = dashboardApiWhere(array_merge($maintenanceParts, array(
        "m.In_DT>='1000-01-01'",
        "m.Out_DT>='1000-01-01'",
        "m.Out_DT>=m.In_DT",
        "m.Out_DT<=CURDATE()"
    )));
    $averageRows = dashboardApiRows(
        $connection,
        "SELECT COALESCE(ROUND(AVG(DATEDIFF(m.Out_DT,m.In_DT)),1),0) AS average_days,
                COUNT(*) AS valid_count
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID" . $validDurationWhere
    );
    $invalidParts = $maintenanceEntityParts;
    $invalidRows = dashboardApiRows(
        $connection,
        "SELECT COUNT(*) AS total
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . dashboardApiWhere(array_merge($invalidParts, array(
                "(m.In_DT<'1000-01-01' OR (m.Out_DT>='1000-01-01' AND (m.Out_DT<m.In_DT OR m.Out_DT>CURDATE())))"
            )))
    );
    $openRows = dashboardApiRows(
        $connection,
        "SELECT COUNT(*) AS total
         FROM maintainance AS m LEFT JOIN device AS d ON d.Device_ID=m.Device_ID"
            . dashboardApiWhere(array_merge($invalidParts, array(
                "m.In_DT>='1000-01-01'",
                "m.Out_DT<'1000-01-01'"
            )))
    );
    $currentMaintenanceParts = array("d.state=4");
    if ($typeId !== null) {
        $currentMaintenanceParts[] = "d.Type_ID=$typeId";
    }
    if ($dir1Id !== null) {
        $currentMaintenanceParts[] = "d.Dir1_ID=$dir1Id";
    }
    $response["cards"] = array(
        array("label" => "أجهزة حالتها صيانة حاليًا", "value" => dashboardApiScalar($connection, "SELECT COUNT(*) AS total FROM device AS d" . dashboardApiWhere($currentMaintenanceParts), "total")),
        array("label" => "متوسط أيام الصيانة (تواريخ صالحة)", "value" => $averageRows[0]["average_days"]),
        array("label" => "سجلات بتواريخ غير صالحة", "value" => (int) $invalidRows[0]["total"]),
        array("label" => "سجلات صيانة مفتوحة", "value" => (int) $openRows[0]["total"]),
        array("label" => "سجلات المدة الصالحة", "value" => (int) $averageRows[0]["valid_count"])
    );
    $response["charts"]["company"] = dashboardApiChart("bar", "سجلات الصيانة حسب الشركة", $companyRows, true, true);
    $response["charts"]["problems"] = dashboardApiChart("bar", "أكثر الأعطال/الأوصاف تكرارًا", $problemRows, true, true);
    $response["charts"]["status"] = dashboardApiChart("doughnut", "سجلات الصيانة حسب الحالة", $statusRows, false, false);
    $response["charts"]["monthly"] = dashboardApiMultiChart("line", "الدخول والخروج من الصيانة شهريًا", $labels, $sets, true);
}

if ($page === "consumables") {
    $incomingParts = dashboardApiDateConditions("cd.Input_Date", $startDate, $endDate);
    $stockParts = array();
    $issuedParts = dashboardApiDateConditions("co.Output_Date", $startDate, $endDate);
    $output2Parts = dashboardApiDateConditions("co2.OUT_2_DT", $startDate, $endDate);
    $custodyParts = array();
    if ($typeId !== null) {
        $incomingParts[] = "cd.Type_ID=$typeId";
    }
    if ($typeId !== null) {
        $stockParts[] = "cs.Type_ID=$typeId";
        $issuedParts[] = "co.Type_ID=$typeId";
        $output2Parts[] = "co2.Type_ID=$typeId";
        $custodyParts[] = "custody.Type_ID=$typeId";
    }
    if ($dir1Id !== null) {
        $issuedParts[] = "co.Dir1_ID=$dir1Id";
        $output2Parts[] = "receiver.Dir1_ID=$dir1Id";
        $custodyParts[] = "custody.Dir1_ID=$dir1Id";
    }
    $incomingWhere = dashboardApiWhere($incomingParts);
    $stockWhere = dashboardApiWhere($stockParts);
    $issuedWhere = dashboardApiWhere($issuedParts);
    $output2Where = dashboardApiWhere($output2Parts);
    $custodyWhere = dashboardApiWhere($custodyParts);

    $incomingByType = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',cd.Type_ID,')')) AS label,SUM(cd.Quantity) AS total
         FROM consumed_device AS cd LEFT JOIN device_type AS dt ON dt.Type_ID=cd.Type_ID"
            . $incomingWhere . "
         GROUP BY cd.Type_ID,dt.Type_NM ORDER BY total DESC,label"
    );
    $stockByModel = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',cs.Type_ID,')')),' - ',
                       COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',cs.Model_ID,')')),
                       ' (',cs.Unit,')') AS label,SUM(cs.Quantity) AS total
         FROM consumed_store AS cs
         LEFT JOIN device_type AS dt ON dt.Type_ID=cs.Type_ID
         LEFT JOIN device_model AS dm ON dm.Model_ID=cs.Model_ID"
            . $stockWhere . "
         GROUP BY cs.Model_ID,dm.Model_NM ORDER BY total DESC,label LIMIT 15"
    );
    $stockByType = dashboardApiRows(
        $connection,
        "SELECT COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',cs.Type_ID,')')) AS label,SUM(cs.Quantity) AS total
         FROM consumed_store AS cs LEFT JOIN device_type AS dt ON dt.Type_ID=cs.Type_ID"
            . $stockWhere . "
         GROUP BY cs.Type_ID,dt.Type_NM ORDER BY total DESC,label"
    );
    $incomingMonthly = dashboardApiRows(
        $connection,
        "SELECT DATE_FORMAT(cd.Input_Date,'%Y-%m') AS period,'incoming' AS series,SUM(cd.Quantity) AS total
         FROM consumed_device AS cd"
            . $incomingWhere . "
         GROUP BY DATE_FORMAT(cd.Input_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(co.Output_Date,'%Y-%m'),'issued',SUM(co.Quantity_Output)
         FROM consumed_output AS co"
            . dashboardApiWhere($issuedParts) . "
         GROUP BY DATE_FORMAT(co.Output_Date,'%Y-%m')
         UNION ALL
         SELECT DATE_FORMAT(co2.OUT_2_DT,'%Y-%m'),'issued2',SUM(co2.Quantity)
         FROM consumed_output2 AS co2
         LEFT JOIN out2_receiver AS receiver ON receiver.out2_receiver_ID=co2.out2_receiver_ID"
            . dashboardApiWhere($output2Parts) . "
         GROUP BY DATE_FORMAT(co2.OUT_2_DT,'%Y-%m')"
    );
    list($periodLabels, $periodDatasets) = dashboardApiMonthly(
        $incomingMonthly,
        array("incoming", "issued", "issued2"),
        array("الوارد بالكمية", "الصرف الأول بالكمية", "الصرف الثاني بالكمية")
    );
    $issuedByModel = dashboardApiRows(
        $connection,
        "SELECT combined.label,SUM(combined.total) AS total FROM (
           SELECT CONCAT(COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',co.Type_ID,')')),' - ',
                         COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',co.Model_ID,')'))) AS label,
                  SUM(co.Quantity_Output) AS total
           FROM consumed_output AS co
           LEFT JOIN device_model AS dm ON dm.Model_ID=co.Model_ID"
               . " LEFT JOIN device_type AS dt ON dt.Type_ID=co.Type_ID"
               . dashboardApiWhere($issuedParts) . "
           GROUP BY co.Type_ID,co.Model_ID,dt.Type_NM,dm.Model_NM
           UNION ALL
           SELECT CONCAT(COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',co2.Type_ID,')')),' - ',
                         COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',co2.Model_ID,')'))),
                  SUM(co2.Quantity)
           FROM consumed_output2 AS co2
           LEFT JOIN device_model AS dm ON dm.Model_ID=co2.Model_ID
           LEFT JOIN device_type AS dt ON dt.Type_ID=co2.Type_ID
           LEFT JOIN out2_receiver AS receiver ON receiver.out2_receiver_ID=co2.out2_receiver_ID"
               . dashboardApiWhere($output2Parts) . "
           GROUP BY co2.Type_ID,co2.Model_ID,dt.Type_NM,dm.Model_NM
        ) AS combined GROUP BY combined.label ORDER BY total DESC,label LIMIT 15"
    );
    $receiverRows = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(receiver.Rank_NM,''),' ',receiver.out2_receiver_NM) AS label,SUM(co2.Quantity) AS total
         FROM consumed_output2 AS co2
         LEFT JOIN out2_receiver AS receiver ON receiver.out2_receiver_ID=co2.out2_receiver_ID"
            . $output2Where . "
         GROUP BY co2.out2_receiver_ID,label ORDER BY total DESC,label LIMIT 15"
    );
    $custodyByDept = dashboardApiRows(
        $connection,
        "SELECT CONCAT(COALESCE(d1.Dir1_NM,'إدارة غير معروفة'),' - ',COALESCE(d2.Dir2_NM,'جهة غير محددة')) AS label,SUM(custody.Quantity) AS total
         FROM consumed_dir_3ohda AS custody
         LEFT JOIN dir1_output AS d1 ON d1.Dir1_ID=custody.Dir1_ID
         LEFT JOIN dir2_output AS d2 ON d2.Dir2_ID=custody.Dir2_ID AND d2.Dir1_ID=custody.Dir1_ID"
            . $custodyWhere . "
         GROUP BY custody.Dir1_ID,custody.Dir2_ID,d1.Dir1_NM,d2.Dir2_NM ORDER BY total DESC,label LIMIT 15"
    );
    $comparisonRows = dashboardApiRows(
        $connection,
        "SELECT combined.label,SUM(combined.issued) AS issued,SUM(combined.available) AS available
         FROM (
            SELECT CONCAT(COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',cs.Type_ID,')')),' - ',
                          COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',cs.Model_ID,')'))) AS label,
                   0 AS issued,SUM(cs.Quantity) AS available
            FROM consumed_store AS cs
            LEFT JOIN device_model AS dm ON dm.Model_ID=cs.Model_ID
            LEFT JOIN device_type AS dt ON dt.Type_ID=cs.Type_ID"
                . $stockWhere . "
            GROUP BY cs.Type_ID,cs.Model_ID,dt.Type_NM,dm.Model_NM
            UNION ALL
            SELECT CONCAT(COALESCE(dt.Type_NM,CONCAT('نوع غير معروف (',co.Type_ID,')')),' - ',
                          COALESCE(dm.Model_NM,CONCAT('موديل غير معروف (',co.Model_ID,')'))),
                   SUM(co.Quantity_Output),0
            FROM consumed_output AS co
            LEFT JOIN device_model AS dm ON dm.Model_ID=co.Model_ID
            LEFT JOIN device_type AS dt ON dt.Type_ID=co.Type_ID"
                . dashboardApiWhere($issuedParts) . "
            GROUP BY co.Type_ID,co.Model_ID,dt.Type_NM,dm.Model_NM
         ) AS combined GROUP BY combined.label ORDER BY issued DESC,available DESC,label LIMIT 15"
    );
    $compareLabels = array();
    $compareIssued = array();
    $compareAvailable = array();
    foreach ($comparisonRows as $row) {
        $compareLabels[] = $row["label"];
        $compareIssued[] = (int) $row["issued"];
        $compareAvailable[] = (int) $row["available"];
    }
    $stockTotal = dashboardApiScalar($connection, "SELECT COALESCE(SUM(cs.Quantity),0) AS total FROM consumed_store AS cs" . $stockWhere, "total");
    $incomingTotal = dashboardApiScalar($connection, "SELECT COALESCE(SUM(cd.Quantity),0) AS total FROM consumed_device AS cd" . $incomingWhere, "total");
    $issuedTotal = dashboardApiScalar($connection, "SELECT COALESCE(SUM(co.Quantity_Output),0) AS total FROM consumed_output AS co" . dashboardApiWhere($issuedParts), "total");
    $issued2Total = dashboardApiScalar($connection, "SELECT COALESCE(SUM(co2.Quantity),0) AS total FROM consumed_output2 AS co2 LEFT JOIN out2_receiver AS receiver ON receiver.out2_receiver_ID=co2.out2_receiver_ID" . $output2Where, "total");
    $response["cards"] = array(
        array("label" => "إجمالي الكميات المتاحة (الوحدات كما سُجلت)", "value" => $stockTotal),
        array("label" => "الكميات الواردة خلال الفترة", "value" => $incomingTotal),
        array("label" => "الكميات المصروفة أولًا", "value" => $issuedTotal),
        array("label" => "الكميات المسلمة ثانيًا", "value" => $issued2Total)
    );
    $response["charts"]["incomingType"] = dashboardApiChart("doughnut", "الوارد حسب النوع (كمية)", $incomingByType, false, false);
    $response["charts"]["stockModel"] = dashboardApiChart("bar", "الرصيد الحالي حسب الصنف/الموديل", $stockByModel, true, true);
    $response["charts"]["stockType"] = dashboardApiChart("doughnut", "الرصيد الحالي حسب النوع", $stockByType, false, false);
    $response["charts"]["monthly"] = dashboardApiMultiChart("line", "حركة المستهلكات الشهرية بالكميات", $periodLabels, $periodDatasets, true);
    $response["charts"]["issuedModel"] = dashboardApiChart("bar", "أكثر الأصناف صرفًا (الصرف الأول والثاني)", $issuedByModel, true, true);
    $response["charts"]["receivers"] = dashboardApiChart("bar", "الصرف الثاني حسب المستلم (كمية)", $receiverRows, true, true);
    $response["charts"]["custody"] = dashboardApiChart("bar", "الكميات الموجودة بعهدة الجهات", $custodyByDept, true, true);
    $response["charts"]["comparison"] = dashboardApiMultiChart("bar", "مقارنة الكميات المصروفة والمتاحة", $compareLabels, array(
        array("label" => "مصروف أولًا", "data" => $compareIssued),
        array("label" => "متاح حاليًا بالمخزن", "data" => $compareAvailable)
    ), true);
}

mysqli_close($connection);
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
