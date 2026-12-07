<?php
if (!function_exists("showSaveSuccessNotice")) {
    function showSaveSuccessNotice($redirectPath, $seconds = 5, $message = "تم الحفظ بنجاح", $autoRedirect = true) {
        if (!headers_sent()) {
            header("Content-Type: text/html; charset=utf-8");
        }

        $target = trim((string) $redirectPath);
        if ($target === "") {
            $target = "./";
        }

        $delay = (int) $seconds;
        if ($delay < 1) {
            $delay = 1;
        }

        $encodedRedirectPath = json_encode(
            $target,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        if ($encodedRedirectPath === false) {
            $encodedRedirectPath = '"' . addslashes($target) . '"';
        }

        static $noticeCounter = 0;
        $noticeCounter++;
        $noticeId = "saveSuccessNotice_" . $noticeCounter;
        $countdownId = "saveSuccessCountdown_" . $noticeCounter;

        $safeMessage = htmlspecialchars((string) $message, ENT_QUOTES, "UTF-8");
        $safeHref = htmlspecialchars($target, ENT_QUOTES, "UTF-8");
        $safeEncodedAttr = htmlspecialchars($encodedRedirectPath, ENT_QUOTES, "UTF-8");

        echo '<div id="' . $noticeId . '" dir="rtl" role="status" aria-live="polite" style="position:fixed;top:18px;left:50%;transform:translateX(-50%);z-index:99999;background:#157347;color:#fff;padding:16px 24px;border-radius:10px;box-shadow:0 10px 28px rgba(0,0,0,.22);font:600 15px/1.6 \'Cairo\',\'Tajawal\',Arial,sans-serif;text-align:center;min-width:290px;max-width:92vw;">'
            . '<strong style="font-size:17px;display:block;margin-bottom:4px;">' . $safeMessage . '</strong>';

        if ($autoRedirect) {
            echo '<span>سيتم الرجوع إلى صفحة العملية خلال <span id="' . $countdownId . '">' . $delay . '</span> ثوانٍ.</span><br>'
                . '<a href="' . $safeHref . '" onclick="window.location.replace(' . $safeEncodedAttr . ');return false;" style="display:inline-block;margin-top:10px;background:#fff;color:#146c43;text-decoration:none;border-radius:6px;padding:6px 14px;font-size:13px;font-weight:700;">الرجوع الآن</a>';
        } else {
            echo '<span style="font-weight:400;display:block;">يمكنك متابعة إضافة صنف آخر من النموذج بالأسفل أو الرجوع لصفحة العملية.</span>'
                . '<div style="margin-top:10px;display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">'
                . '<a href="' . $safeHref . '" onclick="window.location.replace(' . $safeEncodedAttr . ');return false;" style="display:inline-block;background:#fff;color:#146c43;text-decoration:none;border-radius:6px;padding:6px 14px;font-size:13px;font-weight:700;">الرجوع لصفحة العملية</a>'
                . '<button type="button" onclick="var el=document.getElementById(\'' . $noticeId . '\');if(el){el.style.display=\'none\';}" style="background:rgba(255,255,255,.18);color:#fff;border:1px solid rgba(255,255,255,.5);border-radius:6px;padding:6px 14px;font:700 13px \'Cairo\',\'Tajawal\',Arial,sans-serif;cursor:pointer;">إغلاق</button>'
                . '</div>';
        }

        echo '</div>';

        if ($autoRedirect) {
            echo '<script>(function(){'
                . 'var target=' . $encodedRedirectPath . ';'
                . 'var remaining=' . $delay . ';'
                . 'var countdown=document.getElementById("' . $countdownId . '");'
                . 'var timer=window.setInterval(function(){'
                . 'remaining-=1;'
                . 'if(remaining<=0){window.clearInterval(timer);window.location.replace(target);return;}'
                . 'if(countdown){countdown.textContent=String(remaining);}'
                . '},1000);'
                . '}());</script>';
        }
    }
}

if (!function_exists("showSaveErrorNotice")) {
    function showSaveErrorNotice($message, $backUrl = "") {
        if (!headers_sent()) {
            header("Content-Type: text/html; charset=utf-8");
        }

        $cleanMessage = trim(strip_tags(str_ireplace(array("<br>", "<br/>", "<br />"), " ", (string) $message)));
        if ($cleanMessage === "") {
            $cleanMessage = "حدث خطأ غير متوقع أثناء حفظ البيانات.";
        }

        $safeMessage = htmlspecialchars($cleanMessage, ENT_QUOTES, "UTF-8");
        $backTarget = trim((string) $backUrl);
        if ($backTarget !== "") {
            $encodedBack = json_encode(
                $backTarget,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            );
            if ($encodedBack === false) {
                $encodedBack = '"' . addslashes($backTarget) . '"';
            }
            $onClick = 'window.location.href=' . $encodedBack . ';';
        } else {
            $onClick = 'if(window.history.length>1){window.history.back();}else if(document.referrer){window.location.replace(document.referrer);}';
        }

        echo '<div dir="rtl" role="alert" aria-live="assertive" style="position:fixed;top:18px;left:50%;transform:translateX(-50%);z-index:99999;background:#dc3545;color:#fff;padding:16px 24px;border-radius:10px;box-shadow:0 10px 28px rgba(0,0,0,.22);font:600 15px/1.6 \'Cairo\',\'Tajawal\',Arial,sans-serif;text-align:center;min-width:290px;max-width:92vw;">'
            . '<strong style="font-size:17px;display:block;margin-bottom:4px;">تعذر تنفيذ العملية</strong>'
            . '<span style="font-weight:400;display:block;">' . $safeMessage . '</span>'
            . '<button type="button" onclick="' . htmlspecialchars($onClick, ENT_QUOTES, "UTF-8") . '" style="margin-top:12px;background:#fff;color:#b02a37;border:0;border-radius:6px;padding:8px 16px;font:700 13px \'Cairo\',\'Tajawal\',Arial,sans-serif;cursor:pointer;">العودة للنموذج</button>'
            . '</div>';
    }
}

if (!function_exists("ensureAttachmentUploadDirs")) {
    function ensureAttachmentUploadDirs() {
        $baseDir = __DIR__ . "/attachments/";
        $subDirs = array("input_pdf", "output_pdf", "output2_pdf", "discount_pdf", "rubish_pdf");
        foreach ($subDirs as $sub) {
            $path = $baseDir . $sub;
            if (!is_dir($path)) {
                @mkdir($path, 0775, true);
            }
        }
    }
    ensureAttachmentUploadDirs();
}

if (!function_exists("failSaveOperation")) {
    function failSaveOperation($message, $backUrl = "") {
        showSaveErrorNotice($message, $backUrl);
        echo '</body></html>';
        exit;
    }
}

if (!function_exists("ensureDeviceMaintenanceNullable")) {
    function ensureDeviceMaintenanceNullable() {
        $colRes = @mysql_query("SHOW COLUMNS FROM `device` LIKE 'Maintainance_CO_ID'");
        if ($colRes && ($col = mysql_fetch_assoc($colRes))) {
            if (isset($col["Null"]) && strtoupper($col["Null"]) === "NO") {
                @mysql_query("ALTER TABLE `device` MODIFY COLUMN `Maintainance_CO_ID` INT(11) NULL DEFAULT NULL");
            }
        }
    }
}

if (!function_exists("rejectDuplicateMovement")) {
    function rejectDuplicateMovement($duplicateCheckSql, $inTransaction = false, $backUrl = "") {
        $result = mysql_query($duplicateCheckSql);
        if (!$result) {
            $err = mysql_error();
            if ($inTransaction) {
                mysql_query("ROLLBACK");
            }
            failSaveOperation("Database access failed: " . $err, $backUrl);
        }
        if (mysql_num_rows($result) > 0) {
            if ($inTransaction) {
                mysql_query("ROLLBACK");
            }
            failSaveOperation("تم تسجيل هذه الحركة مسبقاً بنفس البيانات ورقم السند والتاريخ، لا يمكن تكرارها.", $backUrl);
        }
    }
}
