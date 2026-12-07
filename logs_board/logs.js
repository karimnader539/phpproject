(function () {
    var root = document.querySelector("[data-activity-logs]");
    if (!root) {
        return;
    }
    var chartAvailable = typeof Chart !== "undefined";

    var form = document.getElementById("activityLogFilters");
    var cardsRoot = document.getElementById("activityLogCards");
    var chartsRoot = document.getElementById("activityLogCharts");
    var rowsRoot = document.getElementById("activityLogRows");
    var errorRoot = document.getElementById("activityLogError");
    var resultCount = document.getElementById("activityLogResultCount");
    var pageStatus = document.getElementById("activityLogPageStatus");
    var previousButton = document.getElementById("activityLogPrevious");
    var nextButton = document.getElementById("activityLogNext");
    var chartInstances = {};
    var currentPage = 1;
    var palette = ["#2c56ba", "#f0a202", "#3a9d77", "#db5461", "#7655a6", "#4b9cd3", "#9d6b53", "#7c9a35"];
    var actionLabels = {
        create: "إنشاء",
        update: "تعديل",
        delete: "حذف",
        login: "تسجيل دخول",
        logout: "تسجيل خروج",
        approve: "اعتماد",
        reject: "رفض"
    };

    function showError(message) {
        errorRoot.textContent = message;
        errorRoot.hidden = false;
    }

    function clearError() {
        errorRoot.textContent = "";
        errorRoot.hidden = true;
    }

    function appendCell(row, value) {
        var cell = document.createElement("td");
        cell.textContent = value === null || value === "" ? "—" : String(value);
        row.appendChild(cell);
        return cell;
    }

    function appendValues(parent, values) {
        var list = document.createElement("dl");
        list.className = "activity-log-values";
        values.forEach(function (item) {
            var label = document.createElement("dt");
            var value = document.createElement("dd");
            label.textContent = item.label;
            value.textContent = item.value === null || item.value === "" ? "غير مسجل" : String(item.value);
            list.appendChild(label);
            list.appendChild(value);
        });
        parent.appendChild(list);
    }

    function appendChanges(parent, changes) {
        var table = document.createElement("table");
        var header = document.createElement("thead");
        var headerRow = document.createElement("tr");
        ["البيان", "قبل التعديل", "بعد التعديل"].forEach(function (label) {
            var cell = document.createElement("th");
            cell.textContent = label;
            headerRow.appendChild(cell);
        });
        header.appendChild(headerRow);
        table.appendChild(header);
        var body = document.createElement("tbody");
        changes.forEach(function (change) {
            var row = document.createElement("tr");
            [change.label, change.old, change.new].forEach(function (value) {
                var cell = document.createElement("td");
                cell.textContent = value === null || value === "" ? "غير مسجل" : String(value);
                row.appendChild(cell);
            });
            body.appendChild(row);
        });
        table.appendChild(body);
        table.className = "activity-log-changes";
        parent.appendChild(table);
    }

    function appendActivityDetails(parent, record) {
        var hasDetails = (record.action_type === "create" && record.new_values.length) ||
            record.action_type === "update" ||
            (record.action_type === "delete" && record.old_values.length);
        if (!hasDetails) {
            return;
        }

        var details = document.createElement("details");
        var summary = document.createElement("summary");
        var heading = document.createElement("strong");
        summary.textContent = "عرض التفاصيل";
        details.appendChild(summary);

        if (record.action_type === "create" && record.new_values.length) {
            heading.textContent = "البيانات الجديدة";
            details.appendChild(heading);
            appendValues(details, record.new_values);
        } else if (record.action_type === "update") {
            heading.textContent = "التغييرات";
            details.appendChild(heading);
            if (record.changed_values.length) {
                appendChanges(details, record.changed_values);
            } else {
                var noChanges = document.createElement("p");
                noChanges.textContent = "لا توجد تغييرات ظاهرة بين القيم المسجلة.";
                details.appendChild(noChanges);
            }
        } else if (record.action_type === "delete" && record.old_values.length) {
            heading.textContent = "البيانات التي تم حذفها";
            details.appendChild(heading);
            appendValues(details, record.old_values);
        }

        parent.appendChild(details);
    }

    function renderRows(records) {
        rowsRoot.innerHTML = "";
        if (!records.length) {
            var emptyRow = document.createElement("tr");
            var emptyCell = document.createElement("td");
            emptyCell.colSpan = 6;
            emptyCell.className = "activity-log-empty";
            emptyCell.textContent = "لا توجد نتائج مطابقة للفلاتر.";
            emptyRow.appendChild(emptyCell);
            rowsRoot.appendChild(emptyRow);
            return;
        }

        records.forEach(function (record) {
            var row = document.createElement("tr");
            appendCell(row, record.created_at);
            appendCell(row, record.username_snapshot || "غير محدد");
            appendCell(row, actionLabels[record.action_type] || record.action_type);
            appendCell(row, record.device_serial || "—");

            var detailsCell = document.createElement("td");
            var description = document.createElement("p");
            description.className = "activity-log-description";
            description.textContent = record.description || "—";
            detailsCell.appendChild(description);
            appendActivityDetails(detailsCell, record);
            row.appendChild(detailsCell);
            appendCell(row, record.ip_address);
            rowsRoot.appendChild(row);
        });
    }

    function renderCards(data) {
        var firstResult = data.total === 0 ? 0 : (data.page - 1) * data.page_size + 1;
        var lastResult = Math.min(data.total, data.page * data.page_size);
        cardsRoot.innerHTML = "";
        [
            { label: "إجمالي النتائج المطابقة", value: data.total },
            { label: "نتائج الصفحة الحالية", value: data.records.length },
            { label: "عرض النتائج", value: data.total ? firstResult + " - " + lastResult : "0" }
        ].forEach(function (card) {
            var article = document.createElement("article");
            var label = document.createElement("span");
            var value = document.createElement("strong");
            article.className = "dashboard-card";
            label.textContent = card.label;
            value.textContent = typeof card.value === "number" ? card.value.toLocaleString("ar-EG") : card.value;
            article.appendChild(label);
            article.appendChild(value);
            cardsRoot.appendChild(article);
        });
        resultCount.textContent = "عدد السجلات: " + data.total.toLocaleString("ar-EG");
        pageStatus.textContent = "صفحة " + data.page.toLocaleString("ar-EG") + " من " + data.total_pages.toLocaleString("ar-EG");
        previousButton.disabled = data.page <= 1;
        nextButton.disabled = data.page >= data.total_pages;
        currentPage = data.page;
    }

    function colorFor(index) {
        return palette[index % palette.length];
    }

    function addChart(key, title, type, labels, values, options) {
        options = options || {};
        var panel = document.createElement("article");
        var heading = document.createElement("h2");
        var holder = document.createElement("div");
        var canvas = document.createElement("canvas");
        panel.className = options.wide ? "dashboard-panel dashboard-panel-wide" : "dashboard-panel";
        heading.textContent = title;
        holder.className = "dashboard-chart";
        holder.appendChild(canvas);
        panel.appendChild(heading);
        panel.appendChild(holder);
        chartsRoot.appendChild(panel);
        chartInstances[key] = new Chart(canvas, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    label: "عدد السجلات",
                    data: values.map(Number),
                    backgroundColor: type === "doughnut" ? values.map(function (_, index) { return colorFor(index); }) : colorFor(0),
                    borderColor: colorFor(0),
                    borderWidth: 1,
                    fill: false,
                    tension: 0.25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 120,
                animation: { duration: 260 },
                indexAxis: options.horizontal ? "y" : "x",
                scales: type === "doughnut" ? {} : options.horizontal ? {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: {}
                } : {
                    x: {},
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                },
                plugins: {
                    legend: { display: type === "doughnut", position: "bottom" }
                }
            }
        });
    }

    function renderCharts(charts) {
        if (!chartAvailable) {
            chartsRoot.textContent = "تعذر تحميل مكتبة الرسوم البيانية.";
            showError("تعذر تحميل مكتبة الرسوم البيانية؛ يمكنك متابعة البحث في السجلات.");
            return;
        }
        Object.keys(chartInstances).forEach(function (key) {
            chartInstances[key].destroy();
        });
        chartInstances = {};
        chartsRoot.innerHTML = "";
        addChart("actions", "توزيع العمليات", "doughnut", charts.actions.labels, charts.actions.data);
        addChart("trend", "حركة النشاطات يومياً", "line", charts.trend.labels, charts.trend.data, { wide: true });
    }

    function loadLogs(page) {
        clearError();
        var params = new URLSearchParams(new FormData(form));
        params.set("page", page || 1);
        fetch("logs_data.php?" + params.toString(), { credentials: "same-origin" })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok || body.error) {
                        throw new Error(body.error || "تعذر تحميل سجل النشاطات.");
                    }
                    return body;
                });
            })
            .then(function (body) {
                renderCards(body);
                renderRows(body.records || []);
                renderCharts(body.charts);
            })
            .catch(function (error) {
                showError(error.message);
            });
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        loadLogs(1);
    });
    form.addEventListener("reset", function () {
        window.setTimeout(function () { loadLogs(1); }, 0);
    });
    previousButton.addEventListener("click", function () {
        if (currentPage > 1) {
            loadLogs(currentPage - 1);
        }
    });
    nextButton.addEventListener("click", function () {
        loadLogs(currentPage + 1);
    });

    loadLogs(1);
}());
