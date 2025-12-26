<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recent: Object,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">Welcome back</h2>
                <div class="flex gap-2">
                    <a href="/presentations/create" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold hover:bg-indigo-700">New Presentation</a>
                    <a href="/presentations" class="inline-flex items-center px-3 py-2 bg-gray-900 text-white rounded-md text-xs font-semibold hover:bg-black">My Presentations</a>
                </div>
            </div>
        </template>

        <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-indigo-900">
            <div class="py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Stat Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Presentations</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ stats?.presentationsTotal ?? '—' }}</p>
                            <p class="mt-1 text-xs text-gray-500">Total available</p>
                        </div>
                        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Attempts</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ stats?.attemptsLast30 ?? '—' }}</p>
                            <p class="mt-1 text-xs text-gray-500">Last 30 days</p>
                        </div>
                        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Avg. Score</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ stats?.recentAvgScore ? Math.round(stats.recentAvgScore) : '—' }}</p>
                            <p class="mt-1 text-xs text-gray-500">Recent evaluations</p>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Get Started</h3>
                            <div class="flex flex-wrap gap-3">
                                <a href="/presentations/create" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">Upload Presentation</a>
                                <a href="/presentations" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">View Presentations</a>
                            </div>
                        </div>

                        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Activity</h3>
                            <ul class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                <li v-if="!recent?.attempts?.length && !recent?.evaluations?.length" class="flex items-center justify-between">
                                    <span>No recent items yet</span>
                                    <span class="text-xs text-gray-400">—</span>
                                </li>
                                <li v-for="item in (recent?.attempts || [])" :key="`a-${item.id}`" class="flex items-center justify-between">
                                    <span>Attempt #{{ item.id }} on presentation {{ item.presentation_id }}</span>
                                    <span class="text-xs text-gray-400">{{ new Date(item.created_at).toLocaleString() }}</span>
                                </li>
                                <li v-for="item in (recent?.evaluations || [])" :key="`e-${item.id}`" class="flex items-center justify-between">
                                    <span>Evaluation #{{ item.id }} — score {{ item.score ?? 'N/A' }}</span>
                                    <span class="text-xs text-gray-400">{{ new Date(item.created_at).toLocaleString() }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
