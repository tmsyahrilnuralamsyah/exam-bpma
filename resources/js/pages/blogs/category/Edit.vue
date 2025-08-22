<script setup lang="ts">
import {computed, reactive, onMounted, ref, watch, inject} from 'vue';
import { useStore } from 'vuex';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import CategoryForm from './Form.vue';

const swal = inject('$swal');
const store = useStore();
const page = usePage();
const id = page.props.id;
const formType = page.props.form_type;

const isProcessing = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/isProcessing']);
const uploadProgressData = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/uploadProgressData']);

function fetchEditData() {
    store.dispatch('Blogs/Categories/BlogCategorySingleModule/fetchEditData', id);
}

function updateData() {
    const hasUpdated = store.dispatch('Blogs/Categories/BlogCategorySingleModule/updateData');

    hasUpdated.then((response) => {
        // get data response after data update
        let result = response.data.data

        if(response.status === 200 || response.status === 201) {
            // show toast notification edit success
            swal?.fire({
                title: 'Success',
                text: 'Category updated successfully',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                router.visit('/blogs/category');
            });
        }
        else {
            // show toast notification edit failed
            swal?.fire({
                title: 'Failed',
                text: 'Failed to update category',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch((error) => {
        console.log(error);
    })

}
function resetStateData() {
    store.dispatch('Blogs/Categories/BlogCategorySingleModule/resetStateData');
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit Category',
        href: '/blogs/categories/edit',
    },
];

onMounted(() => {
    resetStateData();
    fetchEditData();
});
</script>
<template>
    <Head title="Edit Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
        
            <div class="flex justify-between items-center mb-4">
                <button @click="router.visit('/blogs/category')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                    &larr; Back
                </button>
            </div>

            <CategoryForm
                :form_type="formType"
                :submitAction="updateData"
            />
        </div>
    </AppLayout>
    
</template>
