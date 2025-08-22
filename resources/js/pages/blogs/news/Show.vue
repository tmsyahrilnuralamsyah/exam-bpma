<script setup lang="ts">
import { computed, onMounted, inject } from 'vue';
import { useStore } from 'vuex';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { FilePenLine, ArrowLeft } from 'lucide-vue-next';

const swal = inject('$swal');
const store = useStore();
const page = usePage();
const id = page.props.id;

const entryData = computed(() => store.getters['Blogs/News/BlogNewsSingleModule/entryData']);
const isLoading = computed(() => store.getters['Blogs/News/BlogNewsSingleModule/isLoading']);

function fetchShowData() {
    store.dispatch('Blogs/News/BlogNewsSingleModule/fetchShowData', id);
}

function goToEdit() {
    router.visit(`/blogs/news/${id}/edit`);
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'News Detail',
        href: `/blogs/news/${id}`,
    },
];

onMounted(() => {
    fetchShowData();
});

function formatDate(dateString: string) {
    if (!dateString) return 'Not set';
    return new Date(dateString).toLocaleString();
}

function getStatusBadgeClass(status: string) {
    const classes = {
        'draft': 'bg-gray-100 text-gray-800',
        'published': 'bg-green-100 text-green-800',
        'archived': 'bg-red-100 text-red-800',
        'pending_review': 'bg-yellow-100 text-yellow-800'
    };
    return classes[status as keyof typeof classes] || 'bg-gray-100 text-gray-800';
}
</script>

<template>
    <Head :title="entryData.title || 'News Detail'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex justify-between items-center mb-6">
                <button @click="router.visit('/blogs/news')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition flex items-center gap-2">
                    <ArrowLeft class="w-4 h-4" />
                    Back to News
                </button>
                <button @click="goToEdit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition flex items-center gap-2">
                    <FilePenLine class="w-4 h-4" />
                    Edit News
                </button>
            </div>

            <div v-if="isLoading" class="flex justify-center items-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>

            <div v-else-if="entryData.id" class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ entryData.title }}</h1>
                    
                    <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
                        <span class="flex items-center gap-2">
                            <span class="font-medium">Status:</span>
                            <span :class="`px-2 py-1 rounded text-xs font-medium ${getStatusBadgeClass(entryData.status)}`">
                                {{ entryData.status }}
                            </span>
                        </span>
                        
                        <span v-if="entryData.category" class="flex items-center gap-2">
                            <span class="font-medium">Category:</span>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                {{ entryData.category.name }}
                            </span>
                        </span>
                        
                        <span class="flex items-center gap-2">
                            <span class="font-medium">Created:</span>
                            <span>{{ formatDate(entryData.created_at) }}</span>
                        </span>
                        
                        <span v-if="entryData.published_at" class="flex items-center gap-2">
                            <span class="font-medium">Published:</span>
                            <span>{{ formatDate(entryData.published_at) }}</span>
                        </span>
                    </div>
                </div>

                <!-- Featured Image -->
                <div v-if="entryData.default_image" class="mb-8">
                    <img 
                        :src="entryData.default_image.url" 
                        :alt="entryData.default_image.name"
                        class="w-full h-64 object-cover rounded-lg shadow-lg"
                    />
                </div>

                <!-- Content -->
                <div class="prose prose-lg max-w-none dark:prose-invert">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                        <div class="whitespace-pre-wrap text-gray-700 dark:text-gray-300 leading-relaxed">
                            {{ entryData.content }}
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">News Information</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">ID:</span>
                                <span class="font-medium">{{ entryData.id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">UUID:</span>
                                <span class="font-mono text-xs">{{ entryData.uuid }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Last Updated:</span>
                                <span>{{ formatDate(entryData.updated_at) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Category Details</h3>
                        <div v-if="entryData.category" class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Name:</span>
                                <span class="font-medium">{{ entryData.category.name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                <span :class="`px-2 py-1 rounded text-xs ${entryData.category.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`">
                                    {{ entryData.category.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div v-if="entryData.category.description" class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Description:</span>
                                <span class="text-right max-w-xs">{{ entryData.category.description }}</span>
                            </div>
                        </div>
                        <div v-else class="text-gray-500 dark:text-gray-400 text-sm">
                            No category assigned
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-12">
                <p class="text-gray-500 dark:text-gray-400">News not found</p>
            </div>
        </div>
    </AppLayout>
</template>
