import { Module, VuexModule, Mutation, Action } from 'vuex-module-decorators';
import axios, { AxiosError } from 'axios';
import { serialize } from 'object-to-formdata';

const route = '/api/blogs/news';

// Define the structure of the entry object
interface Entry {
    id: number | null;
    uuid: string | null;
    title: string;
    content: string;
    category_id: number | null;
    status: string;
    published_at: string | null;
    file_upload: File | null;
    file_reupload: File | null;
}

// Define the structure of the uploadProgress object
interface UploadProgress {
    total: number;
    loaded: number;
    percentage: number;
}

// Define the state object
interface State {
    entry: Entry;
    lists: any[];
    uploadProgress: UploadProgress;
    processing: boolean;
    loading: boolean;
}

interface AxiosErrorResponse {
    message: string;
    errors?: Record<string, string[]>;
}

@Module({ namespaced: true })
export default class BlogNewsSingleModule extends VuexModule implements State {
    entry: Entry = {
        id: null,
        uuid: null,
        title: '',
        content: '',
        category_id: null,
        status: 'draft',
        published_at: null,
        file_upload: null,
        file_reupload: null,
    };
    lists: any[] = [];
    uploadProgress: UploadProgress = {
        total: 0,
        loaded: 0,
        percentage: 0,
    };
    processing = false;
    loading = false;

    // Getters
    get entryData(): Entry {
        return this.entry;
    }

    get listsData(): any[] {
        return this.lists;
    }

    get uploadProgressData(): UploadProgress {
        return this.uploadProgress;
    }

    get isProcessing(): boolean {
        return this.processing;
    }

    get isLoading(): boolean {
        return this.loading;
    }

    // Mutations
    @Mutation
    setUploadProgress(uploadProgress: UploadProgress) {
        this.uploadProgress = uploadProgress;
    }

    @Mutation
    setProcessing(processing: boolean) {
        this.processing = processing;
    }

    @Mutation
    setEntry(entry: Entry) {
        this.entry = entry;
    }

    @Mutation
    setLists(lists: any[]) {
        this.lists = lists;
    }

    @Mutation
    setLoading(loading: boolean) {
        this.loading = loading;
    }

    @Mutation
    resetState() {
        this.entry = {
            id: null,
            uuid: null,
            title: '',
            content: '',
            category_id: null,
            status: 'draft',
            published_at: null,
            file_upload: null,
            file_reupload: null,
        };
        this.lists = [];
        this.uploadProgress = {
            total: 0,
            loaded: 0,
            percentage: 0,
        };
        this.processing = false;
        this.loading = false;
    }

    // Actions
    @Action
    handleUploadProgress(event: ProgressEvent) {
        this.context.commit('setUploadProgress', {
            total: event.total,
            loaded: event.loaded,
            percentage: Math.round((event.loaded * 100) / event.total),
        });
    }

    @Action
    async storeData() {
        this.context.commit('setLoading', true);

        if(this.entry.file_upload)
            this.context.commit('setProcessing', true);

        try {
            if(this.entry.file_upload) {
                const params = serialize(this.entry, {
                    indices: true,
                    booleansAsIntegers: true,
                    allowEmptyArrays: true,
                    noFilesWithArrayNotation: true,
                    dotsForObjectNotation: true,
                });
                const response = await axios.post(route, params, {
                    headers: {'Content-Type': 'multipart/form-data'},
                    onUploadProgress: (event: ProgressEvent) => {
                        this.context.commit('setUploadProgress', {
                            total: event.total,
                            loaded: event.loaded,
                            percentage: Math.round((event.loaded * 100) / event.total),
                        });
                    },
                });

                return response;
            }
            else {
                const params = serialize(this.entry, {
                    indices: true,
                    booleansAsIntegers: true
                })
                const response = await axios.post(route, params);

                return response;
            }
        } catch (error) {
            const axiosError = error as AxiosError<AxiosErrorResponse>;
            const message = axiosError.response?.data.message || axiosError.message;
            const errors = axiosError.response?.data.errors || {};
            throw new Error(message);
        } finally {
            this.context.commit('setLoading', false);
            this.context.commit('setProcessing', false);
            this.context.commit('setUploadProgress', {
                total: 0,
                loaded: 0,
                percentage: 0,
            });
        }
    }

    @Action
    async updateData() {
        this.context.commit('setLoading', true);

        if(this.entry.file_reupload)
            this.context.commit('setProcessing', true);

        try {
            if(this.entry.file_reupload) {
                const params = serialize(this.entry, {
                    indices: true,
                    booleansAsIntegers: true,
                    allowEmptyArrays: true,
                    noFilesWithArrayNotation: true,
                    dotsForObjectNotation: true,
                });
                params.set('_method', 'PUT');

                const response = await axios.post(`${route}/${this.entry.id}`, params, {
                    headers: {'Content-Type': 'multipart/form-data'},
                    onUploadProgress: (event: ProgressEvent) => {
                        this.context.commit('setUploadProgress', {
                            total: event.total,
                            loaded: event.loaded,
                            percentage: Math.round((event.loaded * 100) / event.total),
                        });
                    },
                });
                return response;
            }
            else {
                const params = serialize(this.entry, {
                    indices: true,
                    booleansAsIntegers: true
                })
                params.set('_method', 'PUT');

                const response = await axios.post(`${route}/${this.entry.id}`, params);

                return response;
            }
        } catch (error) {
            const axiosError = error as AxiosError<AxiosErrorResponse>;
            const message = axiosError.response?.data.message || axiosError.message;
            const errors = axiosError.response?.data.errors || {};
            throw new Error(message);
        } finally {
            this.context.commit('setLoading', false);
            this.context.commit('setProcessing', false);
            this.context.commit('setUploadProgress', {
                total: 0,
                loaded: 0,
                percentage: 0,
            });
        }
    }

    @Action
    async setEntryData(value: Entry) {
        this.context.commit('setEntry', value);
    }

    @Action
    async fetchCreateData() {
        const response = await axios.get(`${route}/create`);
        this.context.commit('setLists', response.data.lists);
    }

    @Action
    async fetchEditData(id: number) {
        const response = await axios.get(`${route}/${id}/edit`);
        this.context.commit('setEntry', response.data.data);
        this.context.commit('setLists', response.data.lists);
    }

    @Action
    async fetchShowData(id: number) {
        this.context.commit('setLoading', true);
        try {
            const response = await axios.get(`${route}/${id}`);
            this.context.commit('setEntry', response.data.data);
        } catch (error) {
            const axiosError = error as AxiosError;
            throw new Error(axiosError.message);
        } finally {
            this.context.commit('setLoading', false);
        }
    }

    @Action
    resetStateData() {
        this.context.commit('resetState');
    }
}
