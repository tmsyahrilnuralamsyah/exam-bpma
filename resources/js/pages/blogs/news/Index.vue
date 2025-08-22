<script setup lang="ts">
import { ref, onMounted, inject } from 'vue';
import { useStore } from 'vuex';
import { type BreadcrumbItem } from '@/types';
import { FilePenLine, Trash, Plus, Eye } from 'lucide-vue-next';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Table from '@/components/Table.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'News',
        href: '/blogs/news',
    },
];

const columns = [
    { key: 'id', label: 'ID' },
    { key: 'title', label: 'Title' },
    { key: 'category', label: 'Category' },
    { key: 'status', label: 'Status' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: 'Actions' },
];

const swal = inject('$swal');
const store = useStore();
const rows = ref<Array<any>>([]);
const loading = ref(true);

async function fetchNews() {
    loading.value = true;
    await store.dispatch('Blogs/News/BlogNewsModule/fetchListDataNews');
    rows.value = store.getters['Blogs/News/BlogNewsModule/newsData'];
    loading.value = false;
}

onMounted(() => {
    fetchNews();
});

function goToCreate() {
    router.visit('/blogs/news/create');
}

function goToEdit(id: number) {
    router.visit(`/blogs/news/${id}/edit`);
}

function goToShow(id: number) {
    router.visit(`/blogs/news/${id}`);
}

async function deleteNews(id: number) {
    const result = await swal?.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (result.isConfirmed) {
        try {
            await store.dispatch('Blogs/News/BlogNewsModule/deleteNews', id);
            
            swal?.fire(
                'Deleted!',
                'News has been deleted.',
                'success'
            );
            
            // Refresh the list
            await fetchNews();
        } catch (error) {
            swal?.fire(
                'Error!',
                'Failed to delete news.',
                'error'
            );
        }
    }
}

async function updateStatus(id: number, currentStatus: string) {
    const statuses = ['draft', 'published', 'archived', 'pending_review'];
    const currentIndex = statuses.indexOf(currentStatus);
    const nextStatus = statuses[(currentIndex + 1) % statuses.length];
    
    try {
        await store.dispatch('Blogs/News/BlogNewsModule/updateNewsStatus', { id, status: nextStatus });
        
        swal?.fire(
            'Updated!',
            `Status changed to ${nextStatus}`,
            'success'
        );
        
        // Refresh the list
        await fetchNews();
    } catch (error) {
        swal?.fire(
            'Error!',
            'Failed to update status.',
            'error'
        );
    }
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
    <Head title="News" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">News Management</h1>
                <button @click="goToCreate" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition flex items-center gap-2">
                    <Plus class="w-4 h-4" />
                    Add News
                </button>
            </div>

            <Table :columns="columns" :rows="rows" :loading="loading">
                <template #title="{ row }">
                    <span class="font-semibold text-blue-600">{{ row.title }}</span>
                </template>
                
                <template #category="{ row }">
                    <span v-if="row.category" class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">
                        {{ row.category.name }}
                    </span>
                    <span v-else class="text-gray-500">No Category</span>
                </template>
                
                <template #status="{ row }">
                    <button 
                        @click="updateStatus(row.id, row.status)"
                        :class="`px-2 py-1 rounded text-xs font-medium cursor-pointer hover:opacity-80 ${getStatusBadgeClass(row.status)}`"
                        :title="`Click to change status. Current: ${row.status}`"
                    >
                        {{ row.status }}
                    </button>
                </template>
                
                <template #created_at="{ row }">
                    <span class="text-sm text-gray-600">{{ new Date(row.created_at).toLocaleDateString() }}</span>
                </template>
                
                <template #actions="{ row }">
                    <div class="flex items-center gap-2">
                        <button @click="goToShow(row.id)" class="p-1 text-blue-600 hover:text-blue-800" title="View">
                            <Eye class="w-4 h-4" />
                        </button>
                        <button @click="goToEdit(row.id)" class="p-1 text-green-600 hover:text-green-800" title="Edit">
                            <FilePenLine class="w-4 h-4" />
                        </button>
                        <button @click="deleteNews(row.id)" class="p-1 text-red-600 hover:text-red-800" title="Delete">
                            <Trash class="w-4 h-4" />
                        </button>
                    </div>
                </template>
            </Table>
        </div>
    </AppLayout>
</template>
