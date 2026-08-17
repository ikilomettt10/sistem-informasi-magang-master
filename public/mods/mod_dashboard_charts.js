function getSelectedPeriodeKey() {
    const el = document.getElementById('dashboardPeriodeFilter');
    return el ? el.value : '';
}

function withPeriodeQuery(url) {
    const key = getSelectedPeriodeKey();
    if (!key) {
        return url;
    }

    const joiner = url.includes('?') ? '&' : '?';
    return `${url}${joiner}periode=${encodeURIComponent(key)}`;
}

function flattenSeriesValues(series) {
    if (!Array.isArray(series)) {
        return [];
    }

    return series.flatMap((item) => {
        if (Array.isArray(item?.data)) {
            return item.data.map((v) => Number(v) || 0);
        }

        return [Number(item) || 0];
    });
}

function yAxisIntegerOptions(values) {
    const maxValue = Math.max(0, ...values);
    const max = maxValue <= 0 ? 5 : Math.max(5, Math.ceil(maxValue));

    return {
        min: 0,
        max,
        tickAmount: Math.min(max, 5),
        forceNiceScale: false,
        decimalsInFloat: 0,
        labels: {
            formatter(value) {
                return String(Math.round(Number(value) || 0));
            },
        },
        title: {
            text: 'Jumlah Mahasiswa',
        },
    };
}

async function getChartData(key, url) {
    if (window.DASHBOARD_CHART_DATA && window.DASHBOARD_CHART_DATA[key]) {
        return window.DASHBOARD_CHART_DATA[key];
    }
    const res = await fetch(withPeriodeQuery(url));
    if (res.status !== 200) {
        return null;
    }
    return await res.json();
}

let registrationChart = null;
let studentChart = null;

async function initRegistrationGraph() {
    const data = await getChartData('registration', `${BASE_URL}/apps/dashboard/get-registration-data`);

    if (data) {
        const series = Array.isArray(data.series) ? data.series : [];
        const categories = Array.isArray(data.categories) ? data.categories : [];
        const values = flattenSeriesValues(series);
        const hasData = values.some((value) => value > 0);

        const options = {
            chart: {
                height: 350,
                type: 'bar',
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: series.length > 4 ? '70%' : '45%',
                    borderRadius: 4,
                },
            },
            dataLabels: {
                enabled: hasData,
                formatter(value) {
                    return Math.round(Number(value) || 0);
                },
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent'],
            },
            series: hasData ? series : [],
            colors: ['#3b5de7', '#45cb85', '#eeb902', '#ff715b', '#0caadc', '#7c53de', '#20c997'],
            xaxis: {
                categories: hasData ? categories : [],
                labels: {
                    style: {
                        fontSize: '12px',
                    },
                },
            },
            yaxis: yAxisIntegerOptions(values),
            legend: {
                show: hasData,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '12px',
            },
            grid: {
                borderColor: '#f1f1f1',
            },
            fill: {
                opacity: 1,
            },
            tooltip: {
                y: {
                    formatter(value) {
                        return `${Math.round(Number(value) || 0)} Mahasiswa`;
                    },
                },
            },
            noData: {
                text: 'Belum ada mahasiswa yang mendaftar pada periode ini',
                align: 'center',
                verticalAlign: 'middle',
                style: {
                    fontSize: '14px',
                },
            },
        };

        const el = document.querySelector('#registrationGraph');
        if (!el) {
            return;
        }

        if (registrationChart) {
            registrationChart.destroy();
        }
        registrationChart = new ApexCharts(el, options);
        registrationChart.render();
        return;
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Gagal memuat statistik pendaftaran Magang',
        });
    }
}

async function initStudentGraph() {
    const data = await getChartData('student', `${BASE_URL}/apps/dashboard/get-student-data`);

    if (data) {
        const series = Array.isArray(data.series) ? data.series.map((v) => Number(v) || 0) : [];
        const labels = Array.isArray(data.labels) ? data.labels : [];
        const hasData = series.some((value) => value > 0);

        const options = {
            chart: {
                height: 350,
                type: 'donut',
            },
            series: hasData ? series : [],
            labels: hasData ? labels : [],
            colors: ['#45cb85', '#3b5de7', '#ff715b', '#0caadc', '#eeb902'],
            legend: {
                show: hasData,
                position: 'bottom',
                horizontalAlign: 'center',
                verticalAlign: 'middle',
                floating: false,
                fontSize: '14px',
                offsetX: 0,
            },
            responsive: [
                {
                    breakpoint: 600,
                    options: {
                        chart: {
                            height: 240,
                        },
                        legend: {
                            show: false,
                        },
                    },
                },
            ],
            noData: {
                text: 'Belum ada data mahasiswa pada periode ini',
                align: 'center',
                verticalAlign: 'middle',
                style: {
                    fontSize: '14px',
                },
            },
        };

        const el = document.querySelector('#studentGraph');
        if (!el) {
            return;
        }

        if (studentChart) {
            studentChart.destroy();
        }
        studentChart = new ApexCharts(el, options);
        studentChart.render();
        return;
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Gagal memuat statistik mahasiswa',
        });
    }
}

function bindPeriodeFilter() {
    const el = document.getElementById('dashboardPeriodeFilter');
    if (!el) {
        return;
    }

    el.addEventListener('change', function () {
        const url = new URL(window.location.href);
        url.searchParams.set('periode', el.value);
        window.location.href = url.toString();
    });
}

bindPeriodeFilter();
initRegistrationGraph();
initStudentGraph();

// ─── Monitoring Charts ───────────────────────────────────────────

let examProgressChart = null;
let visitasiChart = null;

async function initExamProgressGraph() {
    const el = document.querySelector('#examProgressGraph');
    if (!el) return;

    const data = await getChartData('examProgress', `${BASE_URL}/apps/dashboard/get-exam-progress-data`);
    if (!data) return;
    const series = Array.isArray(data.series) ? data.series : [];
    const categories = Array.isArray(data.categories) ? data.categories : [];
    const hasData = series.some((s) => s.data && s.data.some((v) => v > 0));

    if (examProgressChart) examProgressChart.destroy();
    examProgressChart = new ApexCharts(el, {
        chart: { height: 300, type: 'bar', toolbar: { show: false } },
        plotOptions: { bar: { horizontal: false, columnWidth: '55%', borderRadius: 3 } },
        dataLabels: { enabled: hasData, formatter: (v) => Math.round(v) },
        series: hasData ? series : [],
        colors: series.length > 0 ? series.map((s) => s.color || '#3b5de7') : ['#eeb902', '#3b5de7', '#ff715b', '#45cb85'],
        xaxis: { categories: hasData ? categories : [] },
        yaxis: yAxisIntegerOptions(flattenSeriesValues(series)),
        legend: { show: hasData, position: 'bottom' },
        noData: { text: 'Belum ada data ujian', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    examProgressChart.render();

    const container = document.getElementById('examSummaryBadges');
    if (container) {
        if (data.summary && hasData) {
            container.style.cssText = 'display: flex !important;';
            const s = data.summary;
            container.innerHTML = `
                <span class="badge bg-soft-success text-success">Lulus: ${s.lulus}</span>
                <span class="badge bg-soft-danger text-danger">Tidak Lulus: ${s.tidak_lulus}</span>
                <span class="badge bg-soft-warning text-warning">Revisi Menunggu: ${s.revisi_menunggu}</span>
                <span class="badge bg-soft-primary text-primary">Revisi Selesai: ${s.revisi_selesai}</span>
            `;
        } else {
            container.style.cssText = 'display: none !important;';
        }
    }
}

async function initVisitasiGraph() {
    const el = document.querySelector('#visitasiGraph');
    if (!el) return;

    const data = await getChartData('visitasi', `${BASE_URL}/apps/dashboard/get-visitasi-data`);
    if (!data) return;
    const hasData = Array.isArray(data.series) && data.series.some((v) => v > 0);

    if (visitasiChart) visitasiChart.destroy();
    visitasiChart = new ApexCharts(el, {
        chart: { height: 280, type: 'donut' },
        series: hasData ? data.series : [],
        labels: hasData ? data.labels : [],
        colors: data.colors || ['#45cb85', '#eeb902', '#e9ecef'],
        legend: { show: hasData, position: 'bottom', fontSize: '13px' },
        noData: { text: 'Belum ada data visitasi', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    visitasiChart.render();

    const summary = document.getElementById('visitasiSummary');
    if (summary) {
        if (hasData) {
            summary.style.display = '';
            document.getElementById('visitasiPersen').textContent = `${data.persen}% selesai`;
            const selesai = data.series[0] || 0;
            document.getElementById('visitasiLabel').textContent = `${selesai} dari ${data.total} kelompok`;
        } else {
            summary.style.display = 'none';
        }
    }
}

initExamProgressGraph();
initVisitasiGraph();

// ─── Dosen Pembimbing Charts ─────────────────────────────────────

let dosenLogbookDonut = null;
let dosenBimbinganDonut = null;
let dosenExamChart = null;
let dosenNilaiChart = null;
let dosenVisitasiChart = null;

function buildDonutChart(el, chartData, height) {
    const hasData = Array.isArray(chartData.series) && chartData.series.some((v) => v > 0);
    return new ApexCharts(el, {
        chart: { height: height || 260, type: 'donut' },
        series: hasData ? chartData.series : [],
        labels: hasData ? chartData.labels : [],
        colors: chartData.colors || ['#45cb85', '#eeb902'],
        legend: { show: hasData, position: 'bottom', fontSize: '13px' },
        noData: { text: 'Belum ada data', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
}

async function initDosenLogbookBimbinganGraph() {
    const logEl = document.querySelector('#dosenLogbookDonut');
    const bimEl = document.querySelector('#dosenBimbinganDonut');
    if (!logEl && !bimEl) return;

    const data = await getChartData('logbookBimbingan', `${BASE_URL}/apps/dashboard/get-dosen-logbook-bimbingan-data`);
    if (!data) return;

    if (logEl && data.logbook) {
        if (dosenLogbookDonut) dosenLogbookDonut.destroy();
        dosenLogbookDonut = buildDonutChart(logEl, data.logbook, 260);
        dosenLogbookDonut.render();
    }

    if (bimEl && data.bimbingan) {
        if (dosenBimbinganDonut) dosenBimbinganDonut.destroy();
        dosenBimbinganDonut = buildDonutChart(bimEl, data.bimbingan, 260);
        dosenBimbinganDonut.render();
    }
}

async function initDosenExamGraph() {
    const el = document.querySelector('#dosenExamGraph');
    if (!el) return;

    const data = await getChartData('examProgress', `${BASE_URL}/apps/dashboard/get-dosen-exam-progress-data`);
    if (!data) return;

    const series = Array.isArray(data.series) ? data.series : [];
    const categories = Array.isArray(data.categories) ? data.categories : [];
    const hasData = series.some((s) => s.data && s.data.some((v) => v > 0));

    const values = flattenSeriesValues(series);
    const maxValue = Math.max(0, ...values);
    const max = maxValue <= 0 ? 5 : Math.max(5, Math.ceil(maxValue));

    if (dosenExamChart) dosenExamChart.destroy();
    dosenExamChart = new ApexCharts(el, {
        chart: { height: 280, type: 'bar', toolbar: { show: false } },
        plotOptions: { bar: { horizontal: true, barHeight: '55%', borderRadius: 4 } },
        dataLabels: { enabled: hasData },
        series: hasData ? series : [],
        colors: data.colors && data.colors.length > 0 ? data.colors : ['#eeb902', '#3b5de7', '#ff715b', '#45cb85'],
        xaxis: {
            categories: hasData ? categories : [],
            min: 0,
            max: max,
            tickAmount: Math.min(max, 5),
            forceNiceScale: false,
            decimalsInFloat: 0,
            labels: {
                formatter(value) {
                    return String(Math.round(Number(value) || 0));
                }
            },
            title: {
                text: 'Jumlah Mahasiswa'
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        legend: { show: false },
        noData: { text: 'Belum ada data ujian', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    dosenExamChart.render();
}

async function initDosenNilaiGraph() {
    const el = document.querySelector('#dosenNilaiGraph');
    if (!el) return;

    const data = await getChartData('nilai', `${BASE_URL}/apps/dashboard/get-dosen-nilai-data`);
    if (!data) return;

    const series = Array.isArray(data.series) ? data.series : [];
    const categories = Array.isArray(data.categories) ? data.categories : [];
    const hasData = series.some((s) => s.data && s.data.some((v) => v > 0));
    const colors = Array.isArray(data.colors) ? data.colors : ['#3b5de7'];

    if (dosenNilaiChart) dosenNilaiChart.destroy();
    dosenNilaiChart = new ApexCharts(el, {
        chart: { height: 280, type: 'bar', toolbar: { show: false } },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: categories.length > 6 ? '70%' : '45%',
                borderRadius: 4,
                distributed: true,
            },
        },
        dataLabels: { enabled: hasData },
        series: hasData ? series : [],
        colors: colors.length > 0 ? colors : ['#3b5de7', '#45cb85', '#eeb902', '#ff715b'],
        xaxis: {
            categories: hasData ? categories : [],
            labels: { style: { fontSize: '11px' }, rotate: -45, rotateAlways: categories.length > 4 },
        },
        yaxis: { max: 100, title: { text: 'Nilai' } },
        legend: { show: false },
        noData: { text: 'Belum ada data nilai', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    dosenNilaiChart.render();
}

async function initDosenVisitasiGraph() {
    const el = document.querySelector('#dosenVisitasiGraph');
    if (!el) return;

    const data = await getChartData('visitasi', `${BASE_URL}/apps/dashboard/get-dosen-visitasi-data`);
    if (!data) return;
    const hasData = Array.isArray(data.series) && data.series.some((v) => v > 0);

    if (dosenVisitasiChart) dosenVisitasiChart.destroy();
    dosenVisitasiChart = new ApexCharts(el, {
        chart: { height: 260, type: 'donut' },
        series: hasData ? data.series : [],
        labels: hasData ? data.labels : [],
        colors: data.colors || ['#45cb85', '#eeb902'],
        legend: { show: hasData, position: 'bottom', fontSize: '13px' },
        noData: { text: 'Belum ada data visitasi', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    dosenVisitasiChart.render();

    const summary = document.getElementById('dosenVisitasiSummary');
    if (summary) {
        if (hasData) {
            summary.style.display = '';
            document.getElementById('dosenVisitasiPersen').textContent = `${data.persen}% selesai`;
            const selesai = data.series[0] || 0;
            document.getElementById('dosenVisitasiLabel').textContent = `${selesai} dari ${data.total} kelompok`;
        } else {
            summary.style.display = 'none';
        }
    }
}

initDosenLogbookBimbinganGraph();
initDosenExamGraph();
initDosenNilaiGraph();
initDosenVisitasiGraph();

// ─── Pembimbing Lapang Charts ────────────────────────────────────

let pemblapLogbookDonut = null;
let pemblapNilaiChart = null;

async function initPemblapLogbookGraph() {
    const el = document.querySelector('#pemblapLogbookDonut');
    if (!el) return;

    const data = await getChartData('logbook', `${BASE_URL}/apps/dashboard/get-pemblap-logbook-data`);
    if (!data) return;

    if (pemblapLogbookDonut) pemblapLogbookDonut.destroy();
    pemblapLogbookDonut = buildDonutChart(el, data, 260);
    pemblapLogbookDonut.render();
}

async function initPemblapNilaiGraph() {
    const el = document.querySelector('#pemblapNilaiGraph');
    if (!el) return;

    const data = await getChartData('nilai', `${BASE_URL}/apps/dashboard/get-pemblap-nilai-data`);
    if (!data) return;

    const series = Array.isArray(data.series) ? data.series : [];
    const categories = Array.isArray(data.categories) ? data.categories : [];
    const hasData = series.some((s) => s.data && s.data.some((v) => v > 0));
    const colors = Array.isArray(data.colors) ? data.colors : ['#3b5de7'];

    if (pemblapNilaiChart) pemblapNilaiChart.destroy();
    pemblapNilaiChart = new ApexCharts(el, {
        chart: { height: 260, type: 'bar', toolbar: { show: false } },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: categories.length > 6 ? '70%' : '45%',
                borderRadius: 4,
                distributed: true,
            },
        },
        dataLabels: { enabled: hasData },
        series: hasData ? series : [],
        colors: colors.length > 0 ? colors : ['#3b5de7', '#45cb85', '#eeb902', '#ff715b'],
        xaxis: {
            categories: hasData ? categories : [],
            labels: { style: { fontSize: '11px' }, rotate: -45, rotateAlways: categories.length > 4 },
        },
        yaxis: { max: 100, title: { text: 'Nilai' } },
        legend: { show: false },
        noData: { text: 'Belum ada data penilaian', align: 'center', verticalAlign: 'middle', style: { fontSize: '14px' } },
    });
    pemblapNilaiChart.render();
}

initPemblapLogbookGraph();
initPemblapNilaiGraph();
