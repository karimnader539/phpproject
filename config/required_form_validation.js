(function () {
    if (window.__elOhdaRequiredFormValidationLoaded) {
        return;
    }
    window.__elOhdaRequiredFormValidationLoaded = true;

    var DYNAMIC_CASCADE_IDS = ["dir2", "reciever_NM", "type", "model", "Serial_NO"];
    var READONLY_DISPLAY_LABELS = ["الكمية المتوفرة", "الكمية القابلة للصرف"];

    function cleanLabelText(text) {
        return String(text || "")
            .replace(/\s+/g, " ")
            .replace(/[\*\:：]+$/g, "")
            .replace(/\*/g, "")
            .trim();
    }

    function getCellPreviousLabel(element) {
        var cell = element;
        while (cell && cell.tagName !== "TD") {
            cell = cell.parentElement;
        }
        if (cell && cell.previousElementSibling) {
            var label = cleanLabelText(cell.previousElementSibling.textContent);
            if (label) {
                return label;
            }
        }
        return "";
    }

    function getFieldLabel(field, form) {
        var dataLabel = field.getAttribute("data-label");
        if (dataLabel) {
            return cleanLabelText(dataLabel);
        }

        var ariaLabel = field.getAttribute("aria-label");
        if (ariaLabel) {
            return cleanLabelText(ariaLabel);
        }

        if (field.id && form) {
            var labels = form.getElementsByTagName("label");
            for (var i = 0; i < labels.length; i++) {
                if (labels[i].htmlFor === field.id) {
                    var forLabel = cleanLabelText(labels[i].textContent);
                    if (forLabel) {
                        return forLabel;
                    }
                }
            }
        }

        var parent = field.parentElement;
        if (parent) {
            if (parent.tagName === "LABEL") {
                var wrappedLabel = cleanLabelText(parent.textContent);
                if (wrappedLabel) {
                    return wrappedLabel;
                }
            }
            var siblingLabel = parent.querySelector("label");
            if (siblingLabel) {
                var groupLabel = cleanLabelText(siblingLabel.textContent);
                if (groupLabel) {
                    return groupLabel;
                }
            }
        }

        var cellLabel = getCellPreviousLabel(field);
        if (cellLabel) {
            return cellLabel;
        }

        if (field.placeholder) {
            return cleanLabelText(field.placeholder);
        }

        return field.name || "هذا الحقل";
    }

    function isVisibleElement(el) {
        if (!el || typeof el.getClientRects !== "function") {
            return false;
        }
        if (el.getClientRects().length === 0) {
            return false;
        }
        if (window.getComputedStyle) {
            var style = window.getComputedStyle(el);
            if (style && (style.display === "none" || style.visibility === "hidden")) {
                return false;
            }
        }
        return true;
    }

    function isRadioGroupChecked(form, name) {
        var radios = form.querySelectorAll('input[type="radio"]');
        for (var i = 0; i < radios.length; i++) {
            if (radios[i].name === name && radios[i].checked) {
                return true;
            }
        }
        return false;
    }

    function isEmpty(field, form) {
        var type = (field.type || "").toLowerCase();
        if (type === "file") {
            return !field.files || field.files.length === 0;
        }
        if (type === "checkbox") {
            return field.required ? !field.checked : false;
        }
        if (type === "radio") {
            if (!field.name) {
                return false;
            }
            return !isRadioGroupChecked(form, field.name);
        }
        return String(field.value || "").trim() === "";
    }

    function shouldValidateForm(form) {
        if (!form || form.tagName !== "FORM") {
            return false;
        }
        if (form.getAttribute("data-no-required-validation") === "true") {
            return false;
        }
        var method = String(form.getAttribute("method") || "get").toLowerCase();
        if (method === "get" && form.getAttribute("data-validate-required") !== "true") {
            return false;
        }
        return true;
    }

    function isReadonlyDisplayLabel(label) {
        for (var i = 0; i < READONLY_DISPLAY_LABELS.length; i++) {
            if (label.indexOf(READONLY_DISPLAY_LABELS[i]) !== -1) {
                return true;
            }
        }
        return false;
    }

    function findEmptyDynamicPlaceholder(form) {
        for (var i = 0; i < DYNAMIC_CASCADE_IDS.length; i++) {
            var id = DYNAMIC_CASCADE_IDS[i];
            var cell = form.querySelector("td#" + id);
            if (!cell || !isVisibleElement(cell)) {
                continue;
            }
            if (cell.querySelector("input, select, textarea")) {
                continue;
            }
            var label = getCellPreviousLabel(cell);
            if (!label || isReadonlyDisplayLabel(label)) {
                continue;
            }
            return { cell: cell, label: label };
        }
        return null;
    }

    function notifyMissingField(field, form, event) {
        if (event) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
        try {
            field.focus();
        } catch (e) { }

        if (field.id === "Stock_Dir2_ID" && field.required && typeof field.reportValidity === "function") {
            var reportedValid = field.reportValidity();
            if (reportedValid === false) {
                return false;
            }
        }

        window.alert("من فضلك املأ حقل \"" + getFieldLabel(field, form) + "\" لإتمام العملية.");
        return false;
    }

    function validateForm(form, event) {
        if (!shouldValidateForm(form)) {
            return true;
        }

        form.noValidate = true;

        var fields = form.querySelectorAll("input, select, textarea");
        for (var i = 0; i < fields.length; i++) {
            var field = fields[i];
            var type = (field.type || "").toLowerCase();

            if (field.disabled || type === "hidden" || type === "submit" || type === "button" || type === "reset" || type === "image") {
                continue;
            }
            if (field.getAttribute("data-optional") === "true") {
                continue;
            }
            if (field.tagName === "TEXTAREA" && !field.required) {
                continue;
            }
            if (type === "checkbox" && !field.required) {
                continue;
            }
            if (!isVisibleElement(field)) {
                continue;
            }
            if (type === "radio" && field.name && isRadioGroupChecked(form, field.name)) {
                continue;
            }
            if (isEmpty(field, form)) {
                return notifyMissingField(field, form, event);
            }
        }

        var emptyPlaceholder = findEmptyDynamicPlaceholder(form);
        if (emptyPlaceholder) {
            if (event) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
            window.alert("من فضلك اختر حقل \"" + emptyPlaceholder.label + "\" لإتمام العملية.");
            return false;
        }

        return true;
    }

    function disableNativeValidation() {
        var forms = document.getElementsByTagName("form");
        for (var i = 0; i < forms.length; i++) {
            if (shouldValidateForm(forms[i])) {
                forms[i].noValidate = true;
            }
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", disableNativeValidation);
    } else {
        disableNativeValidation();
    }

    // Validate before inline submit-button onclick="return confirm(...)" runs
    document.addEventListener("click", function (event) {
        var target = event.target;
        if (!target || target.nodeType !== 1) {
            return;
        }
        var submitBtn = null;
        if (target.matches && target.matches('input[type="submit"], button[type="submit"], button:not([type])')) {
            submitBtn = target;
        } else if (target.closest) {
            submitBtn = target.closest('input[type="submit"], button[type="submit"], button:not([type])');
        }
        if (!submitBtn || submitBtn.disabled) {
            return;
        }
        var form = submitBtn.form || (submitBtn.closest ? submitBtn.closest("form") : null);
        if (!shouldValidateForm(form)) {
            return;
        }
        validateForm(form, event);
    }, true);

    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!shouldValidateForm(form)) {
            return;
        }
        validateForm(form, event);
    }, true);
}());
