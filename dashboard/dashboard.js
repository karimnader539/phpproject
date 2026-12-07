(function () {
    var root = document.querySelector("[data-dashboard-page]");
    if (!root || typeof Chart === "undefined") {
        return;
    }

    var page = root.getAttribute("data-dashboard-page");
    var form = document.getElementById("dashboardFilters");
    var cardsRoot = document.getElementById("dashboardCards");
    var chartsRoot = document.getElementById("dashboardCharts");
    var errorRoot = document.getElementById("dashboardError");
    var chartInstances = {};
    var palette = ["#1e47a8", "#2563eb", "#0ea5e9", "#059669", "#d97706", "#e11d48", "#6366f1", "#475569"];
    var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function animateStatValue(el, target) {
        if (reducedMotion || isNaN(target) || target === 0) {
            el.textContent = Number(target).toLocaleString("ar-EG");
            return;
        }
        var duration = 560;
        var start = null;
        var isInt = Math.floor(target) === target;
        function tick(ts) {
            if (!start) start = ts;
            var p = Math.min(1, (ts - start) / duration);
            var eased = 1 - Math.pow(1 - p, 3);
            var cur = target * eased;
            el.textContent = (isInt ? Math.round(cur) : Number(cur.toFixed(1))).toLocaleString("ar-EG");
            if (p < 1) {
                window.requestAnimationFrame(tick);
            } else {
                el.textContent = Number(target).toLocaleString("ar-EG");
            }
        }
        window.requestAnimationFrame(tick);
    }

    function showError(message) {
        errorRoot.textContent = message;
        errorRoot.hidden = false;
    }

    function clearError() {
        errorRoot.textContent = "";
        errorRoot.hidden = true;
    }

    function renderCards(cards) {
        cardsRoot.innerHTML = "";
        cards.forEach(function (card) {
            var article = document.createElement("article");
            var label = document.createElement("span");
            var value = document.createElement("strong");
            var isScrap = card.label && card.label.indexOf("تخريد") !== -1;
            article.className = isScrap ? "dashboard-card dashboard-card-scrap" : "dashboard-card";
            label.textContent = card.label;
            value.textContent = "0";
            article.appendChild(label);
            article.appendChild(value);
            cardsRoot.appendChild(article);
            animateStatValue(value, Number(card.value));
        });
    }

    function colorFor(index) {
        return palette[index % palette.length];
    }

    function renderDoughnutLegend(panel, chart, definition) {
        var legend = document.createElement("div");
        var reset = document.createElement("button");
        var items = document.createElement("div");

        legend.className = "dashboard-legend";
        reset.type = "button";
        reset.className = "dashboard-legend-reset";
        reset.textContent = "إظهار كل الفئات";
        items.className = "dashboard-legend-items";
        legend.appendChild(reset);
        legend.appendChild(items);
        panel.appendChild(legend);

        definition.labels.forEach(function (label, index) {
            var item = document.createElement("button");
            var swatch = document.createElement("span");
            var text = document.createElement("span");
            item.type = "button";
            item.className = "dashboard-legend-item";
            item.setAttribute("aria-pressed", "true");
            swatch.className = "dashboard-legend-swatch";
            swatch.style.backgroundColor = colorFor(index);
            text.className = "dashboard-legend-label";
            text.textContent = label;
            item.appendChild(swatch);
            item.appendChild(text);
            item.addEventListener("click", function () {
                chart.toggleDataVisibility(index);
                chart.update();
                var visible = chart.getDataVisibility(index);
                item.className = visible
                    ? "dashboard-legend-item"
                    : "dashboard-legend-item is-hidden";
                item.setAttribute("aria-pressed", visible ? "true" : "false");
            });
            items.appendChild(item);
        });

        reset.addEventListener("click", function () {
            definition.labels.forEach(function (_, index) {
                if (!chart.getDataVisibility(index)) {
                    chart.toggleDataVisibility(index);
                }
            });
            chart.update();
            items.querySelectorAll(".dashboard-legend-item").forEach(function (item) {
                item.className = "dashboard-legend-item";
                item.setAttribute("aria-pressed", "true");
            });
        });
    }

    function renderChart(key, definition) {
        var panel = document.createElement("article");
        var heading = document.createElement("h2");
        var holder = document.createElement("div");
        var canvas = document.createElement("canvas");
        var doughnutLayout = null;
        var isDoughnut = definition.type === "doughnut" || definition.type === "pie";
        var id = "chart-" + key;
        panel.className = definition.wide ? "dashboard-panel dashboard-panel-wide" : "dashboard-panel";
        heading.textContent = definition.title;
        holder.className = definition.tall ? "dashboard-chart dashboard-chart-tall" : "dashboard-chart";
        canvas.id = id;
        holder.appendChild(canvas);
        panel.appendChild(heading);
        if (isDoughnut) {
            doughnutLayout = document.createElement("div");
            doughnutLayout.className = "dashboard-doughnut-layout";
            doughnutLayout.appendChild(holder);
            panel.appendChild(doughnutLayout);
        } else {
            panel.appendChild(holder);
        }
        chartsRoot.appendChild(panel);

        var datasets = definition.datasets.map(function (dataset, index) {
            return {
                label: dataset.label,
                data: dataset.data.map(Number),
                backgroundColor: definition.type === "doughnut" || definition.type === "pie"
                    ? dataset.data.map(function (_, colorIndex) { return colorFor(colorIndex); })
                    : colorFor(index),
                borderColor: colorFor(index),
                borderWidth: 1,
                fill: definition.type === "line" ? false : undefined,
                tension: definition.type === "line" ? 0.25 : undefined
            };
        });

        chartInstances[key] = new Chart(canvas, {
            type: definition.type,
            data: { labels: definition.labels, datasets: datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 120,
                animation: { duration: 260 },
                indexAxis: definition.horizontal ? "y" : "x",
                scales: definition.type === "doughnut" || definition.type === "pie" ? {} : {
                    x: { stacked: !!definition.stacked },
                    y: { beginAtZero: true, stacked: !!definition.stacked, ticks: { precision: 0 } }
                },
                plugins: { legend: { display: datasets.length > 1 && definition.type !== "doughnut" && definition.type !== "pie", position: "bottom" } }
            }
        });
        if (isDoughnut) {
            renderDoughnutLegend(doughnutLayout, chartInstances[key], definition);
        }
    }

    function loadDashboard() {
        clearError();
        var params = new URLSearchParams(new FormData(form));
        params.set("page", page);
        fetch("data.php?" + params.toString(), { credentials: "same-origin" })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok || body.error) {
                        throw new Error(body.error || "تعذر تحميل بيانات الإحصائيات.");
                    }
                    return body;
                });
            })
            .then(function (body) {
                Object.keys(chartInstances).forEach(function (key) {
                    chartInstances[key].destroy();
                });
                chartInstances = {};
                chartsRoot.innerHTML = "";
                renderCards(body.cards || []);
                Object.keys(body.charts || {}).forEach(function (key) {
                    renderChart(key, body.charts[key]);
                });
            })
            .catch(function (error) {
                showError(error.message);
            });
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        loadDashboard();
    });
    form.addEventListener("reset", function () {
        window.setTimeout(loadDashboard, 0);
    });
    loadDashboard();
}());
