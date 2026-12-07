<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>إدارة الماركة والموديل والمستهلكات</title>
        <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
        <style>
            .form-note {
                max-width: 680px;
                margin: 10px auto 16px;
                padding: 10px 14px;
                border-radius: 6px;
                background: #eef4ff;
                border: 1px solid #bfd3f7;
                color: #1c3a7a;
                text-align: center;
                font-size: 14px;
            }
            .scope-radio-group {
                display: flex;
                gap: 20px;
                align-items: center;
            }
            .scope-radio-group label {
                cursor: pointer;
                font-weight: bold;
            }
            input[type="text"],
            input[type="number"],
            select {
                box-sizing: border-box;
            }
            input[type="number"] {
                width: 100%;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: var(--border-radius);
                margin: 5px 0;
                font-size: 1rem;
            }
        </style>
    </head>
    <body dir="rtl">
        <header id="mainHeader">
            <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px">ادارة تكنولوجيا المعلومات</p>
            <?php
            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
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

            $update = isset($_POST["update"]) ? trim($_POST["update"]) : "";
            $scope = isset($_POST["scope"]) && in_array($_POST["scope"], array("device", "consumable"), true)
                ? $_POST["scope"]
                : (isset($_POST["tab"]) && $_POST["tab"] === "consumable" ? "consumable" : "device");
            $scopeLabel = $scope === "consumable" ? "المستهلكات" : "الأجهزة";

            // =========================================================================
            // أولًا: إضافة ماركة (مع اختيار المنظومة: ماركة أجهزة / ماركة مستهلكات)
            // =========================================================================
            if ($update === "إضافة ماركة") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>إضافة ماركة جديدة</B></FONT></p>
                <div class="form-note">تُربط الماركة بالمنظومة المختارة فقط، ولا تتداخل ماركات الأجهزة مع ماركات المستهلكات.</div>
                <form action="model.php" method="post" DIR="rtl">
                    <table>
                        <tr>
                            <td><label>المنظومة التابع لها الماركة</label></td>
                            <td>
                                <div class="scope-radio-group">
                                    <label><input type="radio" name="item_scope" value="device" <?php echo $scope === "device" ? "checked" : ""; ?>> ماركة أجهزة</label>
                                    <label><input type="radio" name="item_scope" value="consumable" <?php echo $scope === "consumable" ? "checked" : ""; ?>> ماركة مستهلكات</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="Brand_NM">اسم الماركة</label></td>
                            <td><input type="text" name="Brand_NM" id="Brand_NM" required></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align:center;">
                                <input type="hidden" name="brand_action" value="add_brand">
                                <input type="submit" value="حفظ الماركة" onclick="return confirm('تأكيد إضافة الماركة');">
                            </td>
                        </tr>
                    </table>
                </form>
                <?php
            }
            // =========================================================================
            // ثانيًا: إضافة موديل (مع اختيار المنظومة وقوائم مفلترة ديناميكيًا)
            // =========================================================================
            elseif ($update === "إضافة موديل" || $update === "اضافة موديل") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>إضافة موديل جديد</B></FONT></p>
                <div class="form-note">اختر المنظومة أولًا ليتم تحميل الأنواع والماركات التابعة لها فقط. إضافة موديل مستهلك تسجّل الموديل فقط ولا تُنشئ مستهلكًا بالمخزن تلقائيًا.</div>
                <form action="model.php" method="post" DIR="rtl">
                    <table>
                        <tr>
                            <td><label>المنظومة التابع لها الموديل</label></td>
                            <td>
                                <div class="scope-radio-group">
                                    <label><input type="radio" name="item_scope" value="device" <?php echo $scope === "device" ? "checked" : ""; ?> onchange="loadScopeCatalog('device')"> موديل جهاز</label>
                                    <label><input type="radio" name="item_scope" value="consumable" <?php echo $scope === "consumable" ? "checked" : ""; ?> onchange="loadScopeCatalog('consumable')"> موديل مستهلك</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="add_model_type">النوع التابع له الموديل</label></td>
                            <td>
                                <select name="Type_ID" id="add_model_type" required>
                                    <option value="">جاري التحميل...</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="add_model_brand">الماركة (اختياري)</label></td>
                            <td>
                                <select name="Brand_ID" id="add_model_brand">
                                    <option value="">-- بدون ماركة محددة --</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="Model_NM">اسم الموديل</label></td>
                            <td><input type="text" name="Model_NM" id="Model_NM" required></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align:center;">
                                <input type="submit" name="editmodel" value="اضافة" onclick="return confirm('تأكيد إضافة الموديل');">
                            </td>
                        </tr>
                    </table>
                </form>
                <script>
                    function loadScopeCatalog(scope) {
                        var typeSelect = document.getElementById("add_model_type");
                        var brandSelect = document.getElementById("add_model_brand");
                        typeSelect.innerHTML = '<option value="">جاري التحميل...</option>';
                        brandSelect.innerHTML = '<option value="">-- بدون ماركة محددة --</option>';

                        var req = new XMLHttpRequest();
                        req.onreadystatechange = function () {
                            if (this.readyState === 4 && this.status === 200) {
                                var data = JSON.parse(this.responseText);
                                var typeLabel = scope === "consumable" ? "-- اختر نوع المستهلك --" : "-- اختر نوع الجهاز --";
                                typeSelect.innerHTML = '<option value="">' + typeLabel + '</option>';
                                for (var i = 0; i < data.types.length; i++) {
                                    var opt = document.createElement("option");
                                    opt.value = data.types[i].id;
                                    opt.textContent = data.types[i].name;
                                    typeSelect.appendChild(opt);
                                }
                                var brandLabel = scope === "consumable" ? "-- بدون ماركة محددة (ماركات المستهلكات) --" : "-- بدون ماركة محددة (ماركات الأجهزة) --";
                                brandSelect.innerHTML = '<option value="">' + brandLabel + '</option>';
                                for (var j = 0; j < data.brands.length; j++) {
                                    var bOpt = document.createElement("option");
                                    bOpt.value = data.brands[j].id;
                                    bOpt.textContent = data.brands[j].name;
                                    brandSelect.appendChild(bOpt);
                                }
                            }
                        };
                        req.open("GET", "ajax_catalog.php?action=types_and_brands&scope=" + encodeURIComponent(scope), true);
                        req.send();
                    }
                    loadScopeCatalog("<?php echo $scope; ?>");
                </script>
                <?php
            }
            // =========================================================================
            // ثالثًا: إضافة مستهلك جديد (شاشة مستقلة تمامًا لمنظومة المستهلكات فقط)
            // =========================================================================
            elseif ($update === "إضافة مستهلك") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>إضافة مستهلك جديد</B></FONT></p>
                <div class="form-note">عملية مستقلة تمامًا لتسجيل صنف مستهلك جديد داخل منظومة المستهلكات (<code>consumed_store</code>) فقط، ولا يتم إدراجه في جدول الأجهزة نهائيًا.</div>
                <form action="model.php" method="post" DIR="rtl" onsubmit="return validateAddConsumableForm();">
                    <table>
                        <tr>
                            <td><label for="cons_type_id">نوع المستهلك</label></td>
                            <td>
                                <select name="Type_ID" id="cons_type_id" required onchange="onConsumableTypeChange()">
                                    <option value="">-- اختر نوع المستهلك --</option>
                                    <?php
                                    $cTypesRes = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = 'consumable' AND is_active = 1 ORDER BY Type_NM ASC");
                                    if ($cTypesRes) {
                                        while ($row = mysql_fetch_assoc($cTypesRes)) {
                                            echo '<option value="' . (int) $row["Type_ID"] . '">' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                                        }
                                    }
                                    ?>
                                    <option value="__new_type__">+ إضافة نوع مستهلك جديد...</option>
                                </select>
                            </td>
                        </tr>
                        <tr id="new_cons_type_row" style="display:none; background:#fff8eb;">
                            <td><label for="new_cons_type_name">اسم نوع المستهلك الجديد</label></td>
                            <td>
                                <input type="text" id="new_cons_type_name" placeholder="أدخل اسم نوع المستهلك الجديد" style="min-width:220px;">
                                <button type="button" onclick="saveNewConsumableType()" style="padding:6px 14px; background:#c96f0c; color:#fff; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">إضافة للقائمة</button>
                                <button type="button" onclick="cancelNewConsumableType()" style="padding:6px 10px; background:#ddd; color:#222; border:none; border-radius:5px; cursor:pointer;">إلغاء</button>
                                <div id="new_cons_type_msg" style="margin-top:6px; font-size:13px; font-weight:bold;"></div>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="cons_brand_id">ماركة المستهلك (اختياري)</label></td>
                            <td>
                                <select name="Brand_ID" id="cons_brand_id">
                                    <option value="">-- بدون ماركة محددة --</option>
                                    <?php
                                    $cBrandsRes = mysql_query("SELECT Brand_ID, Brand_NM FROM brands WHERE item_scope = 'consumable' AND is_active = 1 ORDER BY Brand_NM ASC");
                                    if ($cBrandsRes) {
                                        while ($row = mysql_fetch_assoc($cBrandsRes)) {
                                            echo '<option value="' . (int) $row["Brand_ID"] . '">' . htmlspecialchars($row["Brand_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="cons_name">اسم المستهلك الجديد</label></td>
                            <td>
                                <input type="text" name="Consumable_NM" id="cons_name" maxlength="255" placeholder="أدخل اسم المستهلك الجديد" required>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="cons_unit">الوحدة</label></td>
                            <td>
                                <select name="Unit" id="cons_unit" required>
                                    <option value="بالعدد">بالعدد</option>
                                    <option value="بالمتر">بالمتر</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="cons_qty">الرصيد الافتتاحي</label></td>
                            <td><input type="number" name="Quantity" id="cons_qty" value="0" min="0" step="1" required></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align:center;">
                                <input type="hidden" name="consumable_action" value="add_consumable">
                                <input type="hidden" name="tab" value="consumables_store">
                                <input type="submit" value="حفظ المستهلك">
                            </td>
                        </tr>
                    </table>
                </form>
                <script>
                    function onConsumableTypeChange() {
                        var typeSelect = document.getElementById("cons_type_id");
                        var newTypeRow = document.getElementById("new_cons_type_row");
                        var newTypeMsg = document.getElementById("new_cons_type_msg");

                        if (typeSelect.value === "__new_type__") {
                            newTypeRow.style.display = "";
                            newTypeMsg.textContent = "";
                            document.getElementById("new_cons_type_name").focus();
                            return;
                        }
                        newTypeRow.style.display = "none";
                    }

                    function cancelNewConsumableType() {
                        document.getElementById("cons_type_id").value = "";
                        document.getElementById("new_cons_type_name").value = "";
                        document.getElementById("new_cons_type_msg").textContent = "";
                        document.getElementById("new_cons_type_row").style.display = "none";
                    }

                    function saveNewConsumableType() {
                        var input = document.getElementById("new_cons_type_name");
                        var msg = document.getElementById("new_cons_type_msg");
                        var name = input.value.trim();
                        if (!name) {
                            msg.style.color = "#8f1d1d";
                            msg.textContent = "برجاء إدخال اسم نوع المستهلك الجديد.";
                            input.focus();
                            return;
                        }
                        msg.style.color = "#1c3a7a";
                        msg.textContent = "جاري الحفظ...";

                        var req = new XMLHttpRequest();
                        req.onreadystatechange = function () {
                            if (this.readyState === 4) {
                                var data = {};
                                try { data = JSON.parse(this.responseText); } catch (e) {}
                                if (this.status === 200 && data.id) {
                                    var typeSelect = document.getElementById("cons_type_id");
                                    var newOpt = document.createElement("option");
                                    newOpt.value = data.id;
                                    newOpt.textContent = data.name;
                                    var addOption = typeSelect.querySelector('option[value="__new_type__"]');
                                    typeSelect.insertBefore(newOpt, addOption);
                                    typeSelect.value = String(data.id);

                                    input.value = "";
                                    msg.style.color = "#17612b";
                                    msg.textContent = "تمت إضافة نوع المستهلك \"" + data.name + "\" للقائمة بنجاح.";
                                    setTimeout(function () {
                                        document.getElementById("new_cons_type_row").style.display = "none";
                                    }, 1200);
                                } else {
                                    msg.style.color = "#8f1d1d";
                                    msg.textContent = data.error || "تعذر إضافة نوع المستهلك الجديد.";
                                }
                            }
                        };
                        req.open("POST", "ajax_catalog.php", true);
                        req.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                        req.send("action=add_consumable_type&scope=consumable&Type_NM=" + encodeURIComponent(name));
                    }

                    function validateAddConsumableForm() {
                        var typeVal = document.getElementById("cons_type_id").value;
                        var nameInput = document.getElementById("cons_name");
                        var consumableName = nameInput ? nameInput.value.trim() : "";
                        var unitVal = document.getElementById("cons_unit").value;
                        var qtyVal = document.getElementById("cons_qty").value;

                        if (!typeVal || typeVal === "__new_type__") {
                            alert("برجاء حفظ نوع المستهلك الجديد أولًا أو اختيار نوع من القائمة.");
                            return false;
                        }
                        if (!consumableName) {
                            alert("برجاء إدخال اسم المستهلك الجديد.");
                            nameInput.focus();
                            return false;
                        }
                        if (unitVal !== "بالعدد" && unitVal !== "بالمتر") {
                            alert("برجاء اختيار وحدة صحيحة (بالعدد أو بالمتر).");
                            return false;
                        }
                        if (qtyVal === "" || isNaN(qtyVal) || parseInt(qtyVal, 10) < 0 || String(parseInt(qtyVal, 10)) !== String(qtyVal).trim()) {
                            alert("برجاء إدخال رصيد افتتاحي صحيح (0 فأكثر).");
                            return false;
                        }
                        return confirm("تأكيد تسجيل المستهلك الجديد في منظومة المستهلكات");
                    }
                </script>
                <?php
            }
            // =========================================================================
            // عمليات إدارة الماركات (تعديل / تفعيل / تعطيل / حذف ضمن المنظومة فقط)
            // =========================================================================
            elseif ($update === "تعديل ماركة") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تعديل ماركة (<?php echo $scopeLabel; ?>)</B></FONT></p>
                <form action="model.php" method="post" DIR="rtl">
                    <input type="hidden" name="item_scope" value="<?php echo $scope; ?>">
                    <input type="hidden" name="brand_action" value="edit_brand">
                    <table>
                        <tr>
                            <td><label>اختر الماركة</label></td>
                            <td>
                                <select name="Brand_ID" required>
                                    <option value="">-- اختر ماركة من منظومة <?php echo $scopeLabel; ?> --</option>
                                    <?php
                                    $bRes = mysql_query("SELECT Brand_ID, Brand_NM FROM brands WHERE item_scope = '$scope' ORDER BY Brand_NM ASC");
                                    if ($bRes) {
                                        while ($row = mysql_fetch_assoc($bRes)) {
                                            echo '<option value="' . (int) $row["Brand_ID"] . '">' . htmlspecialchars($row["Brand_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label>الاسم الجديد للماركة</label></td>
                            <td><input type="text" name="Brand_NM" required></td>
                        </tr>
                        <tr><td colspan="2" style="text-align:center;"><input type="submit" value="تعديل الماركة" onclick="return confirm('تأكيد التعديل');"></td></tr>
                    </table>
                </form>
                <?php
            } elseif ($update === "تفعيل / إلغاء تفعيل ماركة") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تفعيل أو إلغاء تفعيل ماركة (<?php echo $scopeLabel; ?>)</B></FONT></p>
                <form action="model.php" method="post" DIR="rtl">
                    <input type="hidden" name="item_scope" value="<?php echo $scope; ?>">
                    <table>
                        <tr>
                            <td><label>اختر الماركة</label></td>
                            <td>
                                <select name="Brand_ID" required>
                                    <option value="">-- اختر ماركة من منظومة <?php echo $scopeLabel; ?> --</option>
                                    <?php
                                    $bRes = mysql_query("SELECT Brand_ID, Brand_NM, is_active FROM brands WHERE item_scope = '$scope' ORDER BY Brand_NM ASC");
                                    if ($bRes) {
                                        while ($row = mysql_fetch_assoc($bRes)) {
                                            $st = (int) $row["is_active"] === 1 ? "مفعل" : "غير مفعل";
                                            echo '<option value="' . (int) $row["Brand_ID"] . '">' . htmlspecialchars($row["Brand_NM"], ENT_QUOTES, "UTF-8") . ' (' . $st . ')</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align:center;">
                                <input type="submit" name="brand_action" value="تفعيل" onclick="return confirm('تأكيد التفعيل');">
                                <input type="submit" name="brand_action" value="إلغاء التفعيل" onclick="return confirm('تأكيد إلغاء التفعيل');">
                            </td>
                        </tr>
                    </table>
                </form>
                <?php
            } elseif ($update === "حذف ماركة") {
                ?>
                <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>حذف ماركة (<?php echo $scopeLabel; ?>)</B></FONT></p>
                <form action="model.php" method="post" DIR="rtl">
                    <input type="hidden" name="item_scope" value="<?php echo $scope; ?>">
                    <input type="hidden" name="brand_action" value="delete_brand">
                    <table>
                        <tr>
                            <td><label>اختر الماركة المراد حذفها</label></td>
                            <td>
                                <select name="Brand_ID" required>
                                    <option value="">-- اختر ماركة من منظومة <?php echo $scopeLabel; ?> --</option>
                                    <?php
                                    $bRes = mysql_query("SELECT Brand_ID, Brand_NM FROM brands WHERE item_scope = '$scope' ORDER BY Brand_NM ASC");
                                    if ($bRes) {
                                        while ($row = mysql_fetch_assoc($bRes)) {
                                            echo '<option value="' . (int) $row["Brand_ID"] . '">' . htmlspecialchars($row["Brand_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr><td colspan="2" style="text-align:center;"><input type="submit" value="حذف الماركة" onclick="return confirm('تأكيد حذف الماركة؟');"></td></tr>
                    </table>
                </form>
                <?php
            }
            // =========================================================================
            // عمليات إدارة الموديلات (تفعيل/تعطيل - تعديل - حذف ضمن المنظومة فقط)
            // =========================================================================
            elseif ($update === "تفعيل / إلغاء تفعيل موديل") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تفعيل أو إلغاء تفعيل موديل (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="model.php" method="post" DIR="rtl">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label for="activation_type_filter">اختر الفئة (' . $scopeLabel . ')</label></td><td><select name="Type_ID" id="activation_type_filter" required><option value="">-- اختر الفئة --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="activation_model_id">اختر الموديل</label></td><td><select name="Model_ID" id="activation_model_id" required disabled><option value="">-- اختر الفئة أولًا --</option>';
                $result = mysql_query("SELECT Model_ID, Model_NM, Type_ID, is_active FROM device_model WHERE item_scope = '$scope' ORDER BY Model_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    $status = (int) $row["is_active"] === 1 ? "مفعل" : "غير مفعل";
                    echo '<option value="' . (int) $row["Model_ID"] . '" data-type-id="' . (int) $row["Type_ID"] . '">' .
                        htmlspecialchars($row["Model_NM"], ENT_QUOTES, "UTF-8") . ' (' . $status . ')</option>';
                }
                echo '</select></td></tr>
                <tr><td colspan="2" style="text-align:center;"><input type="submit" name="editmodel" value="تفعيل" onclick="return confirm(\'تأكيد التفعيل\');">
                <input type="submit" name="editmodel" value="إلغاء التفعيل" onclick="return confirm(\'تأكيد إلغاء التفعيل\');"></td></tr></table></form>';
                echo '<script>
                    (function () {
                        var typeSelect = document.getElementById("activation_type_filter");
                        var modelSelect = document.getElementById("activation_model_id");
                        var modelOptions = modelSelect.getElementsByTagName("option");

                        typeSelect.addEventListener("change", function () {
                            var selectedType = this.value;
                            modelSelect.value = "";
                            modelSelect.disabled = selectedType === "";
                            modelOptions[0].text = selectedType ? "-- اختر موديل --" : "-- اختر الفئة أولًا --";

                            for (var i = 1; i < modelOptions.length; i++) {
                                modelOptions[i].hidden = modelOptions[i].getAttribute("data-type-id") !== selectedType;
                            }
                        });
                    }());
                </script>';
            } elseif ($update === "تعديل موديل") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تعديل موديل (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="model.php" method="post" DIR="rtl">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label for="model_type_filter">اختر الفئة الحالية</label></td><td><select id="model_type_filter" required><option value="">-- اختر الفئة (' . $scopeLabel . ') --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $scopeTypes = array();
                while ($row = mysql_fetch_assoc($result)) {
                    $scopeTypes[] = $row;
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="Model_ID">اختر الموديل المراد تعديله</label></td><td><select name="Model_ID" id="Model_ID" required disabled><option value="">-- اختر الفئة أولًا --</option>';
                $result = mysql_query("SELECT Model_ID, Model_NM, Type_ID, Brand_ID FROM device_model WHERE item_scope = '$scope' ORDER BY Model_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    $bId = $row["Brand_ID"] !== null ? (int) $row["Brand_ID"] : 0;
                    echo '<option value="' . (int) $row["Model_ID"] . '" data-type-id="' . (int) $row["Type_ID"] . '" data-brand-id="' . $bId . '" data-model-name="' . htmlspecialchars($row["Model_NM"], ENT_QUOTES, "UTF-8") . '">' . (int) $row["Model_ID"] . ' - ' . htmlspecialchars($row["Model_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="edit_model_name">اسم الموديل الجديد</label></td><td><input type="text" name="Model_NM" id="edit_model_name" required></td></tr>
                <tr><td><label for="edit_model_new_type">النوع التابع له الموديل (' . $scopeLabel . ' فقط)</label></td><td><select name="Type_ID" id="edit_model_new_type" required><option value="">-- اختر النوع --</option>';
                foreach ($scopeTypes as $tRow) {
                    echo '<option value="' . (int) $tRow["Type_ID"] . '">' . htmlspecialchars($tRow["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="edit_model_brand">الماركة (' . $scopeLabel . ' فقط - اختياري)</label></td><td><select name="Brand_ID" id="edit_model_brand"><option value="">-- بدون ماركة محددة --</option>';
                $bRes = mysql_query("SELECT Brand_ID, Brand_NM FROM brands WHERE item_scope = '$scope' ORDER BY Brand_NM");
                if ($bRes) {
                    while ($bRow = mysql_fetch_assoc($bRes)) {
                        echo '<option value="' . (int) $bRow["Brand_ID"] . '">' . htmlspecialchars($bRow["Brand_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                    }
                }
                echo '</select></td></tr>
                <tr><td colspan="2" style="text-align:center;"><input type="submit" name="editmodel" value="تعديل" onclick="return confirm(\'تأكيد التعديل\');"></td></tr></table></form>';
                echo '<script>
                    (function () {
                        var typeFilter = document.getElementById("model_type_filter");
                        var modelSelect = document.getElementById("Model_ID");
                        var modelOptions = modelSelect.getElementsByTagName("option");
                        var newNameInput = document.getElementById("edit_model_name");
                        var newTypeSelect = document.getElementById("edit_model_new_type");
                        var newBrandSelect = document.getElementById("edit_model_brand");

                        typeFilter.addEventListener("change", function () {
                            var selectedType = this.value;
                            modelSelect.value = "";
                            modelSelect.disabled = selectedType === "";
                            modelOptions[0].text = selectedType ? "-- اختر موديل --" : "-- اختر الفئة أولًا --";
                            newTypeSelect.value = selectedType;

                            for (var i = 1; i < modelOptions.length; i++) {
                                modelOptions[i].hidden = modelOptions[i].getAttribute("data-type-id") !== selectedType;
                            }
                        });

                        modelSelect.addEventListener("change", function () {
                            var opt = this.options[this.selectedIndex];
                            if (opt && opt.value) {
                                newNameInput.value = opt.getAttribute("data-model-name") || "";
                                newTypeSelect.value = opt.getAttribute("data-type-id") || "";
                                var bId = opt.getAttribute("data-brand-id") || "";
                                newBrandSelect.value = bId === "0" ? "" : bId;
                            }
                        });
                    }());
                </script>';
            } elseif ($update === "حذف موديل") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>حذف موديل (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="model.php" method="post" DIR="rtl">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label for="del_type_filter">اختر الفئة (' . $scopeLabel . ')</label></td><td><select id="del_type_filter" required><option value="">-- اختر الفئة --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_NM");
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="del_model_id">اختر الموديل المراد حذفه</label></td><td><select name="Model_ID" id="del_model_id" required disabled><option value="">-- اختر الفئة أولًا --</option>';
                $result = mysql_query("SELECT Model_ID, Model_NM, Type_ID FROM device_model WHERE item_scope = '$scope' ORDER BY Model_NM");
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Model_ID"] . '" data-type-id="' . (int) $row["Type_ID"] . '">' . (int) $row["Model_ID"] . ' - ' . htmlspecialchars($row["Model_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td colspan="2" style="text-align:center;"><input type="submit" name="editmodel" value="حذف" onclick="return confirm(\'تأكيد حذف الموديل؟\');"></td></tr></table></form>';
                echo '<script>
                    (function () {
                        var typeFilter = document.getElementById("del_type_filter");
                        var modelSelect = document.getElementById("del_model_id");
                        var modelOptions = modelSelect.getElementsByTagName("option");
                        typeFilter.addEventListener("change", function () {
                            var selectedType = this.value;
                            modelSelect.value = "";
                            modelSelect.disabled = selectedType === "";
                            modelOptions[0].text = selectedType ? "-- اختر موديل --" : "-- اختر الفئة أولًا --";
                            for (var i = 1; i < modelOptions.length; i++) {
                                modelOptions[i].hidden = modelOptions[i].getAttribute("data-type-id") !== selectedType;
                            }
                        });
                    }());
                </script>';
            }
            // =========================================================================
            // عمليات إدارة المستهلكات المسجلة (تعديل / تفعيل / تعطيل / حذف)
            // =========================================================================
            elseif ($update === "تعديل مستهلك" || $update === "تفعيل / إلغاء تفعيل مستهلك" || $update === "حذف مستهلك") {
                $storeItemsSql = "SELECT cs.Consumed_Device_ID, dt.Type_NM, dm.Model_NM, cs.Unit, cs.Quantity, cs.Brand_ID, cs.is_active
                                  FROM consumed_store cs
                                  INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID AND dt.item_scope = 'consumable'
                                  INNER JOIN device_model dm ON dm.Model_ID = cs.Model_ID AND dm.item_scope = 'consumable'
                                  ORDER BY dt.Type_NM ASC, dm.Model_NM ASC";
                $storeItemsRes = mysql_query($storeItemsSql);
                if (!$storeItemsRes) {
                    die("Database access failed: " . mysql_error());
                }
                $storeItems = array();
                while ($row = mysql_fetch_assoc($storeItemsRes)) {
                    $storeItems[] = $row;
                }

                if ($update === "تعديل مستهلك") {
                    ?>
                    <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تعديل بيانات مستهلك</B></FONT></p>
                    <form action="model.php" method="post" DIR="rtl">
                        <input type="hidden" name="consumable_action" value="edit_consumable">
                        <input type="hidden" name="tab" value="consumables_store">
                        <table>
                            <tr>
                                <td><label for="edit_cons_id">اختر المستهلك</label></td>
                                <td>
                                    <select name="Consumed_Device_ID" id="edit_cons_id" required>
                                        <option value="">-- اختر مستهلك --</option>
                                        <?php foreach ($storeItems as $item) { ?>
                                            <option value="<?php echo (int) $item["Consumed_Device_ID"]; ?>"
                                                    data-unit="<?php echo htmlspecialchars($item["Unit"], ENT_QUOTES, "UTF-8"); ?>"
                                                    data-brand-id="<?php echo $item["Brand_ID"] !== null ? (int) $item["Brand_ID"] : 0; ?>">
                                                <?php echo htmlspecialchars($item["Type_NM"] . " - " . $item["Model_NM"] . " (" . $item["Unit"] . ")", ENT_QUOTES, "UTF-8"); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="edit_cons_brand">ماركة المستهلك</label></td>
                                <td>
                                    <select name="Brand_ID" id="edit_cons_brand">
                                        <option value="">-- بدون ماركة محددة --</option>
                                        <?php
                                        $bRes = mysql_query("SELECT Brand_ID, Brand_NM FROM brands WHERE item_scope = 'consumable' ORDER BY Brand_NM");
                                        if ($bRes) {
                                            while ($bRow = mysql_fetch_assoc($bRes)) {
                                                echo '<option value="' . (int) $bRow["Brand_ID"] . '">' . htmlspecialchars($bRow["Brand_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="edit_cons_unit">الوحدة</label></td>
                                <td>
                                    <select name="Unit" id="edit_cons_unit" required>
                                        <option value="بالعدد">بالعدد</option>
                                        <option value="بالمتر">بالمتر</option>
                                    </select>
                                </td>
                            </tr>
                            <tr><td colspan="2" style="text-align:center;"><input type="submit" value="حفظ التعديل" onclick="return confirm('تأكيد تعديل المستهلك');"></td></tr>
                        </table>
                    </form>
                    <script>
                        document.getElementById("edit_cons_id").addEventListener("change", function () {
                            var opt = this.options[this.selectedIndex];
                            if (opt && opt.value) {
                                document.getElementById("edit_cons_unit").value = opt.getAttribute("data-unit") || "بالعدد";
                                var bId = opt.getAttribute("data-brand-id") || "";
                                document.getElementById("edit_cons_brand").value = bId === "0" ? "" : bId;
                            }
                        });
                    </script>
                    <?php
                } elseif ($update === "تفعيل / إلغاء تفعيل مستهلك") {
                    ?>
                    <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>تفعيل أو إلغاء تفعيل مستهلك</B></FONT></p>
                    <form action="model.php" method="post" DIR="rtl">
                        <input type="hidden" name="tab" value="consumables_store">
                        <table>
                            <tr>
                                <td><label>اختر المستهلك</label></td>
                                <td>
                                    <select name="Consumed_Device_ID" required>
                                        <option value="">-- اختر مستهلك --</option>
                                        <?php foreach ($storeItems as $item) {
                                            $st = (int) $item["is_active"] === 1 ? "مفعل" : "غير مفعل";
                                            echo '<option value="' . (int) $item["Consumed_Device_ID"] . '">' . htmlspecialchars($item["Type_NM"] . " - " . $item["Model_NM"] . " (" . $item["Unit"] . ") - " . $st, ENT_QUOTES, "UTF-8") . '</option>';
                                        } ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:center;">
                                    <input type="submit" name="consumable_action" value="تفعيل" onclick="return confirm('تأكيد تفعيل المستهلك');">
                                    <input type="submit" name="consumable_action" value="إلغاء التفعيل" onclick="return confirm('تأكيد إلغاء تفعيل المستهلك');">
                                </td>
                            </tr>
                        </table>
                    </form>
                    <?php
                } elseif ($update === "حذف مستهلك") {
                    ?>
                    <p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>حذف مستهلك</B></FONT></p>
                    <form action="model.php" method="post" DIR="rtl">
                        <input type="hidden" name="consumable_action" value="delete_consumable">
                        <input type="hidden" name="tab" value="consumables_store">
                        <table>
                            <tr>
                                <td><label>اختر المستهلك المراد حذفه</label></td>
                                <td>
                                    <select name="Consumed_Device_ID" required>
                                        <option value="">-- اختر مستهلك --</option>
                                        <?php foreach ($storeItems as $item) {
                                            echo '<option value="' . (int) $item["Consumed_Device_ID"] . '">' . htmlspecialchars($item["Type_NM"] . " - " . $item["Model_NM"] . " (" . $item["Unit"] . ") [الرصيد: " . (int) $item["Quantity"] . "]", ENT_QUOTES, "UTF-8") . '</option>';
                                        } ?>
                                    </select>
                                </td>
                            </tr>
                            <tr><td colspan="2" style="text-align:center;"><input type="submit" value="حذف المستهلك" onclick="return confirm('تأكيد حذف المستهلك؟');"></td></tr>
                        </table>
                    </form>
                    <?php
                }
            }
        }
        ?>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
            <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
        </footer>
        <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
