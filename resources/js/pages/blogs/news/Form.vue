<script setup lang="ts">
import { ref, computed, reactive, watch, onMounted } from 'vue';
import { useStore } from "vuex";

const props = defineProps({
    form_type: {
        type: String,
        required: true
    },
    submitAction: {
        type: Function,
        required: true
    }
});

const store = useStore();
const entryData = computed(() => store.getters['Blogs/News/BlogNewsSingleModule/entryData']);
const listsData = computed(() => store.getters['Blogs/News/BlogNewsSingleModule/listsData']);

function setEntryData(EntryData: any) {
    store.dispatch('Blogs/News/BlogNewsSingleModule/setEntryData', EntryData);
}

const form = reactive({ ...entryData.value });

function handleSubmit() {
    if (props.form_type === 'create') {
        form.status = form.status || 'draft';
        
        // Auto-fill published_at jika status adalah 'published' dan published_at kosong
        if (form.status === 'published' && !form.published_at) {
            setPublishedAtNow();
        }
    }

    setEntryData(form);
    props.submitAction();
}

watch(() => entryData.value, (newForm: any) => {
    Object.assign(form, newForm);
});

// Watch for status changes to auto-fill published_at
watch(() => form.status, (newStatus: string) => {
    if (newStatus === 'published' && !form.published_at) {
        setPublishedAtNow();
    }
});

// Format date for input
function formatDateForInput(dateString: string | null): string {
    if (!dateString) return '';
    const date = new Date(dateString);
    // Format untuk datetime-local: YYYY-MM-DDTHH:mm
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

// Format date untuk display
function formatDateForDisplay(dateString: string | null): string {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleString();
}

function setPublishedAtNow() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    form.published_at = `${year}-${month}-${day}T${hours}:${minutes}`;
}
</script>

<template>
    <form @submit.prevent="handleSubmit" class="space-y-6 max-w-4xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Title -->
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Title *</label>
                <input
                    id="title"
                    v-model="form.title"
                    type="text"
                    required
                    class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    placeholder="Enter news title"
                />
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
                <select
                    id="category_id"
                    v-model="form.category_id"
                    class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                >
                    <option value="">Select Category</option>
                    <option v-for="category in listsData.categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
                <select
                    id="status"
                    v-model="form.status"
                    class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                >
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="pending_review">Pending Review</option>
                    <option value="archived">Archived</option>
                </select>
            </div>

            <!-- Published At -->
            <div>
                <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Published At</label>
                <div class="flex gap-2">
                    <input
                        id="published_at"
                        v-model="form.published_at"
                        type="datetime-local"
                        class="mt-1 flex-1 px-4 py-2 block rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    />
                    <button
                        type="button"
                        @click="setPublishedAtNow"
                        class="mt-1 px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition text-sm"
                        title="Set to current date and time"
                    >
                        Now
                    </button>
                </div>
                <p v-if="form.published_at" class="mt-1 text-xs text-gray-500">
                    Current: {{ formatDateForDisplay(form.published_at) }}
                </p>
                <p v-else class="mt-1 text-xs text-gray-400">
                    Leave empty for draft, or set when ready to publish
                </p>
            </div>

            <!-- Image Upload -->
            <div>
                <label for="file_upload" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    {{ form_type === 'create' ? 'Featured Image' : 'Change Image' }}
                </label>
                <input
                    :id="form_type === 'create' ? 'file_upload' : 'file_reupload'"
                    :name="form_type === 'create' ? 'file_upload' : 'file_reupload'"
                    type="file"
                    accept="image/*"
                    @change="e => {
                        if (form_type === 'create') {
                            form.file_upload = e.target.files[0];
                        } else {
                            form.file_reupload = e.target.files[0];
                        }
                    }"
                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                />
            </div>
        </div>

        <!-- Content -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Content *</label>
            <textarea
                id="content"
                v-model="form.content"
                rows="12"
                required
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                placeholder="Enter news content..."
            ></textarea>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button 
                type="submit" 
                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition font-medium"
            >
                {{ props.form_type === 'create' ? 'Create News' : 'Update News' }}
            </button>
        </div>
    </form>
</template>
