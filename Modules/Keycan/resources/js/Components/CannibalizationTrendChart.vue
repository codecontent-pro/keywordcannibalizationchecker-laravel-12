<script setup>
import { ref, watch, computed } from "vue";
import { LineChart } from "vue-chart-3";
import { Chart, registerables } from "chart.js";

Chart.register(...registerables);

const props = defineProps({
    trend: {
        type: Array,
        required: true, // [{ date: '2024-01-01', cannibalizedCount: 5 }]
    }
});

// Extract labels + data
const labels = computed(() => props.trend.map(item => item.date));
const values = computed(() => props.trend.map(item => item.cannibalizedCount));

// Chart.js dataset
const chartData = computed(() => ({
    labels: labels.value,
    datasets: [
        {
            label: "Cannibalized Keywords",
            data: values.value,
            tension: 0.4,
            borderWidth: 2,
            borderColor: "rgb(59,130,246)",     // blue-500
            backgroundColor: "rgba(59,130,246,0.2)", // soft fill
            pointRadius: 3,
            pointHoverRadius: 6,
        }
    ]
}));

// Chart options (dark mode aware)
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { labels: { color: "var(--tw-prose-body)" } },
        tooltip: {
            backgroundColor: "rgb(30,41,59)",
            titleColor: "#fff",
            bodyColor: "#fff",
        }
    },
    scales: {
        x: {
            ticks: { color: "var(--tw-prose-body)" },
            grid: { color: "rgba(100,100,100,0.1)" }
        },
        y: {
            ticks: { color: "var(--tw-prose-body)" },
            grid: { color: "rgba(100,100,100,0.1)" }
        }
    }
};
</script>

<template>
    <div class="w-full h-64 md:h-80 p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 shadow-sm">
        <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">
            Cannibalization Trend
        </h2>

        <LineChart 
            :chart-data="chartData" 
            :options="chartOptions"
            class="h-full"
        />
    </div>
</template>
