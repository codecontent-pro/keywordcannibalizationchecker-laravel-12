<script setup lang="ts">
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import CannibalizationTrendChart from "../../Components/CannibalizationTrendChart.vue";



const props = usePage().props;

const rows = props.analytics || [];
const trend = props.analytics || [];

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Cannibalization Report',
        href: dashboard().url,
    },
];

/* ----------------------------------------------
   GROUP BY QUERY → Detect cannibalization
------------------------------------------------ */
const groupedByQuery = computed(() => {
    const map = {};

    rows.forEach(r => {
        const query = r.keys[0];
        const page = r.keys[1];

        if (!map[query]) map[query] = [];
        map[query].push({
            page,
            clicks: r.clicks,
            impressions: r.impressions
        });
    });

    return map;
});

/* ----------------------------------------------
   METRICS
------------------------------------------------ */

const cannibalizedCount = computed(() =>
    Object.values(groupedByQuery.value).filter(i => i.length > 1).length
);

const affectedUrlCount = computed(() => {
    const urls = new Set();
    Object.values(groupedByQuery.value)
        .filter(i => i.length > 1)
        .forEach(items => items.forEach(x => urls.add(x.page)));

    return urls.size;
});

const mostAffectedQuery = computed(() => {
    let max = null;

    Object.entries(groupedByQuery.value).forEach(([query, items]) => {
        if (items.length < 2) return;

        const totalImp = items.reduce((a, b) => a + b.impressions, 0);

        if (!max || totalImp > max.totalImp) {
            max = { query, totalImp, urls: items.map(i => i.page) };
        }
    });

    return max;
});

const topQueries = computed(() => {
    return Object.entries(groupedByQuery.value)
        .filter(([_, items]) => items.length > 1)
        .map(([query, items]) => ({
            query,
            count: items.length,
            totalImp: items.reduce((a, b) => a + b.impressions, 0),
        }))
        .sort((a, b) => b.totalImp - a.totalImp)
        .slice(0, 10);
});

const affectedUrls = computed(() => {
    const urlMap = {};

    Object.values(groupedByQuery.value)
        .filter(items => items.length > 1)
        .forEach(items => {
            items.forEach(i => {
                urlMap[i.page] = (urlMap[i.page] || 0) + i.impressions;
            });
        });

    return Object.entries(urlMap)
        .map(([page, impressions]) => ({ page, impressions }))
        .sort((a, b) => b.impressions - a.impressions)
        .slice(0, 10);
});

const highPriorityFixes = computed(() => {
    return Object.entries(groupedByQuery.value)
        .filter(([_, items]) => items.length > 1)
        .map(([query, items]) => {
            const imp = items.reduce((a, b) => a + b.impressions, 0);
            const clicks = items.reduce((a, b) => a + b.clicks, 0);

            return { query, imp, clicks, urls: items.map(i => i.page) };
        })
        .sort((a, b) => (b.imp - b.clicks) - (a.imp - a.clicks))
        .slice(0, 10);
});
</script>

<template>
    <Head title="Reports" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <div class="py-4 flex justify-between">
                <div>
                    <h1 class="text-4xl text-bold">Keyword Cannibalization Report</h1>
                    <p>
                        Identify and fix pages competing for the same keywords
                    </p>
                </div>
                <div class="border rounded-2xl bg-black text-white p-2">
                    Filter bu date
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">

                <!-- Cannibalized Keywords -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Cannibalized Keywords</h2>
                    <p class="text-4xl font-bold mt-2 text-gray-800 dark:text-gray-200">
                        {{ cannibalizedCount }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Queries ranking across multiple URLs
                    </p>
                </div>
                

                <!-- Affected URL Count -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Affected URLs</h2>
                    <p class="text-4xl font-bold mt-2 text-gray-800 dark:text-gray-200">
                        {{ affectedUrlCount }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        URLs competing for the same queries
                    </p>
                </div>

                <!-- Most Affected Query -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Most Affected Query</h2>
                    <p class="text-xl font-semibold mt-2 text-gray-800 dark:text-gray-200">
                        {{ mostAffectedQuery?.query ?? '—' }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ mostAffectedQuery ? mostAffectedQuery.urls.length : 0 }} competing URLs
                    </p>
                </div>

            </div>

            <!-- Cannibalization trend -->
            <div class="grid gap-4">
                <CannibalizationTrendChart :trend="trend" />
            </div>

            <!-- TOP CANNIBALIZED QUERIES -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-5 rounded-2xl shadow-sm">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    Top Cannibalized Queries
                </h3>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-600 dark:text-gray-400 border-b dark:border-gray-700">
                            <th class="py-2">Query</th>
                            <th class="py-2">URL Count</th>
                            <th class="py-2">Impressions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in topQueries" :key="item.query" 
                            class="border-b border-gray-200 dark:border-gray-700">
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.query }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.count }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.totalImp }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>


            <!-- MOST AFFECTED URLS -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-5 rounded-2xl shadow-sm">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    Most Affected URLs
                </h3>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-600 dark:text-gray-400 border-b dark:border-gray-700">
                            <th class="py-2">URL</th>
                            <th class="py-2">Impressions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in affectedUrls" :key="item.page" 
                            class="border-b border-gray-200 dark:border-gray-700">
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.page }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.impressions }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>


            <!-- HIGH PRIORITY FIXES -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-5 rounded-2xl shadow-sm">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-gray-100">
                    High Priority Fixes
                </h3>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-600 dark:text-gray-400 border-b dark:border-gray-700">
                            <th class="py-2">Query</th>
                            <th class="py-2">Impressions</th>
                            <th class="py-2">Clicks</th>
                            <th class="py-2">Affected URLs</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in highPriorityFixes" :key="item.query" 
                            class="border-b border-gray-200 dark:border-gray-700">
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.query }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.imp }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">{{ item.clicks }}</td>
                            <td class="py-2 text-gray-800 dark:text-gray-200">
                                {{ item.urls.length }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </AppLayout>
</template>
