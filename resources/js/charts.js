// Dashboard charts (ApexCharts, styled after the TailAdmin template). Exposed on window for Alpine x-init.
// Only the chart types and features used here, to keep the admin bundle small.
import ApexCharts from 'apexcharts/core';
import 'apexcharts/bar';
import 'apexcharts/area';
import 'apexcharts/donut';
import 'apexcharts/radialBar';
import 'apexcharts/features/legend';

const rtl = () => document.documentElement.dir === 'rtl';
const number = (v) => new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(v);
const font = 'Cairo, sans-serif';
const axisLabel = { style: { colors: '#667085', fontSize: '12px', fontFamily: font } };
const base = (type, height) => ({ type, height, fontFamily: font, toolbar: { show: false }, zoom: { enabled: false }, parentHeightOffset: 0 });
const grid = { borderColor: '#f2f4f7', yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } };

function render(el, options) {
    const chart = new ApexCharts(el, options);
    chart.render();
    return chart;
}

window.MidadCharts = {
    /** Monthly sales bars. data: { labels, values, currency } */
    salesBar(el, data) {
        return render(el, {
            chart: base('bar', 220),
            series: [{ name: data.name, data: data.values }],
            colors: ['#465fff'],
            plotOptions: { bar: { columnWidth: '42%', borderRadius: 6, borderRadiusApplication: 'end' } },
            dataLabels: { enabled: false },
            xaxis: { categories: data.labels.map((l) => l.split(' ')), axisBorder: { show: false }, axisTicks: { show: false }, labels: { ...axisLabel, rotate: 0 } }, // two-word Syrian month names on two lines
            yaxis: { opposite: rtl(), labels: { ...axisLabel, formatter: (v) => number(v / 1000) + 'k' } },
            grid,
            tooltip: { y: { formatter: (v) => number(v) + ' ' + data.currency } },
        });
    },

    /** Daily revenue (area) with order counts on a second axis. data: { labels, revenue, orders, names, currency } */
    statsArea(el, data) {
        return render(el, {
            chart: base('area', 300),
            series: [
                { name: data.names[0], data: data.revenue },
                { name: data.names[1], data: data.orders },
            ],
            colors: ['#465fff', '#9cb9ff'],
            stroke: { curve: 'smooth', width: [2, 2] },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0 } },
            dataLabels: { enabled: false },
            markers: { size: 0, hover: { size: 5 } },
            legend: { position: 'top', horizontalAlign: rtl() ? 'right' : 'left', fontFamily: font, markers: { size: 5 } },
            xaxis: { categories: data.labels, tickAmount: 10, axisBorder: { show: false }, axisTicks: { show: false }, labels: { ...axisLabel, rotate: 0, hideOverlappingLabels: true }, tooltip: { enabled: false } },
            yaxis: [
                { opposite: rtl(), labels: { ...axisLabel, formatter: (v) => number(v / 1000) + 'k' } },
                { opposite: !rtl(), labels: { ...axisLabel, formatter: (v) => number(v) } },
            ],
            grid,
            tooltip: { shared: true, y: { formatter: (v, { seriesIndex }) => seriesIndex === 0 ? number(v) + ' ' + data.currency : number(v) } },
        });
    },

    /** Half-circle progress toward the sales target. data: { percent } */
    targetRadial(el, data) {
        return render(el, {
            chart: { ...base('radialBar', 300), sparkline: { enabled: true } },
            series: [Math.min(100, data.percent)],
            colors: ['#465fff'],
            plotOptions: {
                radialBar: {
                    startAngle: -90, endAngle: 90,
                    hollow: { size: '78%' },
                    track: { background: '#e4e7ec', strokeWidth: '100%', margin: 5 },
                    dataLabels: { name: { show: false }, value: { fontSize: '34px', fontWeight: 700, offsetY: -36, color: '#1d2939', fontFamily: font, formatter: () => data.percent + '%' } },
                },
            },
            fill: { type: 'gradient', gradient: { shade: 'light', type: 'horizontal', gradientToColors: ['#9cb9ff'], stops: [0, 100] } },
            stroke: { lineCap: 'round' },
        });
    },

    /** Orders by status (donut). data: { labels, values, colors, total } */
    statusDonut(el, data) {
        return render(el, {
            chart: base('donut', 260),
            series: data.values,
            labels: data.labels,
            colors: data.colors,
            dataLabels: { enabled: false },
            stroke: { width: 3, colors: ['#fff'] },
            legend: { position: 'bottom', fontFamily: font, fontSize: '13px', markers: { size: 6 }, itemMargin: { horizontal: 8, vertical: 4 } },
            plotOptions: { pie: { donut: { size: '72%', labels: { show: true, name: { fontFamily: font }, value: { fontFamily: font, fontWeight: 700, fontSize: '24px' }, total: { show: true, label: data.totalLabel, fontFamily: font, color: '#667085', formatter: () => number(data.total) } } } } },
            tooltip: { y: { formatter: (v) => number(v) } },
        });
    },
};
