<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    rows: Array, 
    siteUrl: String, 
    keywords:Array,
    filters: Object,
    total: Number,
})

// Local state (bound to inputs)
const search = ref(props.filters.search || '')
const perPage = ref(props.filters.perPage || 20)
const page = ref(props.filters.page || 1)

function applyFilters() {
  router.get(`/search-console/${encodeURIComponent(props.siteUrl)}/keywords`, {
    search: search.value,
    perPage: perPage.value,
    page: page.value,
  }, { preserveState: true, replace: true })
}

function nextPage() {
  if (page.value * perPage.value < props.total) {
    page.value++
    applyFilters()
  }
}

function prevPage() {
  if (page.value > 1) {
    page.value--
    applyFilters()
  }
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ siteUrl }}</h2>
        </template>

        <div class="max-w-6xl mx-auto py-8">
            <h2 class="text-2xl font-bold mb-6">Keywords for {{ siteUrl }}</h2>

            <table class="w-full border-collapse bg-white rounded shadow">
            <thead>
                <tr class="bg-gray-100 text-left">
                <th class="p-2 border">Keyword</th>
                <th class="p-2 border">Page</th>
                <th class="p-2 border">Clicks</th>
                <th class="p-2 border">Impressions</th>
                <th class="p-2 border">CTR</th>
                <th class="p-2 border">Position</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="row in rows" :key="row.keys.join('-')" class="hover:bg-gray-50">
                <td class="p-2 border">{{ row.keys[0] }}</td>
                <td class="p-2 border">{{ row.keys[1] }}</td>
                <td class="p-2 border">{{ row.clicks }}</td>
                <td class="p-2 border">{{ row.impressions }}</td>
                <td class="p-2 border">{{ (row.ctr * 100).toFixed(2) }}%</td>
                <td class="p-2 border">{{ row.position.toFixed(1) }}</td>
                </tr>
            </tbody>
            </table>
        </div>



        <!--  -->
        <div class="max-w-6xl mx-auto py-8">
            <!-- <h1 class="text-2xl font-bold mb-4">Keywords for {{ siteUrl }}</h1>

            <table class="min-w-full border border-gray-200 text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                <th class="px-4 py-2">Keyword</th>
                <th class="px-4 py-2">Pages</th>
                <th class="px-4 py-2">Clicks</th>
                <th class="px-4 py-2">Cannibalized?</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="keyword in keywords" :key="keyword.keyword" class="border-t">
                <td class="px-4 py-2">{{ keyword.keyword }}</td>
                <td class="px-4 py-2">
                    <ul class="list-disc list-inside">
                    <li v-for="page in keyword.pages" :key="page">
                        <a :href="page" target="_blank" class="text-blue-600 hover:underline">
                        {{ page }}
                        </a>
                    </li>
                    </ul>
                </td>
                <td class="px-4 py-2">{{ keyword.total_clicks }}</td>
                <td class="px-4 py-2">
                    <span
                    v-if="keyword.is_cannibalized"
                    class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 font-semibold"
                    >
                    Yes
                    </span>
                    <span
                    v-else
                    class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 font-semibold"
                    >
                    No
                    </span>
                </td>
                </tr>
            </tbody>
            </table> -->

            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Keywords for {{ siteUrl }}</h1>

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 items-center mb-6">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search keyword..."
                    class="px-3 py-2 border rounded w-64"
                    @keyup.enter="applyFilters"
                />

                <select v-model="perPage" @change="applyFilters" class="px-3 py-2 border rounded">
                    <option value="10">10 per page</option>
                    <option value="20">20 per page</option>
                    <option value="50">50 per page</option>
                    <option value="100">100 per page</option>
                </select>

                <button @click="applyFilters" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Apply
                </button>
                </div>

                <!-- Table -->
                <table class="min-w-full border border-gray-200 text-left text-sm">
                <thead>
                    <tr class="bg-gray-100">
                    <th class="px-4 py-2">Keyword</th>
                    <th class="px-4 py-2">Pages</th>
                    <th class="px-4 py-2">Clicks</th>
                    <th class="px-4 py-2">Cannibalized?</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="keyword in keywords" :key="keyword.keyword" class="border-t">
                    <td class="px-4 py-2">{{ keyword.keyword }}</td>
                    <td class="px-4 py-2">
                        <ul class="list-disc list-inside">
                        <li v-for="page in keyword.pages" :key="page">
                            <a :href="page" target="_blank" class="text-blue-600 hover:underline">
                            {{ page }}
                            </a>
                        </li>
                        </ul>
                    </td>
                    <td class="px-4 py-2">{{ keyword.total_clicks }}</td>
                    <td class="px-4 py-2">
                        <span v-if="keyword.is_cannibalized"
                        class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 font-semibold">Yes</span>
                        <span v-else
                        class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 font-semibold">No</span>
                    </td>
                    </tr>
                </tbody>
                </table>

                <!-- Pagination -->
                <div class="flex justify-between items-center mt-6">
                <button
                    @click="prevPage"
                    :disabled="page === 1"
                    class="px-4 py-2 bg-gray-200 rounded disabled:opacity-50"
                >
                    Previous
                </button>
                <span>Page {{ page }} of {{ Math.ceil(total / perPage) }}</span>
                <button
                    @click="nextPage"
                    :disabled="page * perPage >= total"
                    class="px-4 py-2 bg-gray-200 rounded disabled:opacity-50"
                >
                    Next
                </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>