<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import PlaceholderPattern from '../../../../../../resources/js/components/PlaceholderPattern.vue';
import SiteList from '../../components/SiteList.vue';

const props = defineProps<
    {
        sites: any
    }
>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const sites = () => {
    if (props.sites.length > 0) {
        return true;
    }
    return false;
}

</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div v-if="!sites()">
            <SiteList />
        </div>
        <div v-else>
            <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div class="py-4">
                    <h1 class="text-4xl text-bold">List of Sites</h1>
                </div>
                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div
                        v-for="site in props.sites" :key="site.id"
                        class="border rounded-2xl p-4"
                    >
                        <Link :href="`/search-console/${encodeURIComponent(site.siteUrl)}/keywords`">
                            <div>
                                {{ site.siteUrl }}
                            </div>
                            <div>
                                {{ site.permissionLevel }}
                            </div>
                        </Link>
                    </div>
                </div>
                <div
                    class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                        sdfsdfsdfsdf

                    <!-- <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base">
                        <PlaceholderPattern />
                    </div> -->

                </div>
            </div>
        </div>
    </AppLayout>
</template>
