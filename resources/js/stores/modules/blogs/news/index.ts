import { Module, VuexModule, Mutation, Action } from 'vuex-module-decorators';
import axios, { AxiosError } from "axios";

const route = '/api/blogs/news';

interface News {
    id: number;
    uuid: string;
    title: string;
    content: string;
    category_id: number;
    status: string;
    published_at: string | null;
    created_by: number;
    updated_by: number;
    created_at: string;
    updated_at: string;
    category?: {
        id: number;
        name: string;
        description: string;
        is_active: number;
    };
    default_image?: {
        url: string;
        name: string;
        thumbnail_url: string;
        mime_type: string;
    };
}

interface State {
    news: News[];
    loading: boolean;
    pagination: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
}

@Module({ namespaced: true })
export default class NewsModule extends VuexModule implements State {
    news: News[] = [];
    loading = false;
    pagination = {
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
    };

    // Getters
    get newsData(): News[] {
        return this.news;
    }

    get isLoading(): boolean {
        return this.loading;
    }

    get paginationData() {
        return this.pagination;
    }

    // Mutations
    @Mutation
    setNews(news: News[]) {
        this.news = news;
    }

    @Mutation
    setLoading(loading: boolean) {
        this.loading = loading;
    }

    @Mutation
    setPagination(pagination: any) {
        this.pagination = pagination;
    }

    // Actions
    @Action
    async fetchListDataNews(params: any = {}) {
        this.context.commit('setLoading', true);

        try {
            const queryParams = new URLSearchParams();
            
            // Add pagination params
            if (params.page) queryParams.append('page', params.page);
            if (params.limitPage) queryParams.append('limitPage', params.limitPage);
            
            // Add filter params
            if (params.filter) {
                if (params.filter.search) queryParams.append('filter[search]', params.filter.search);
                if (params.filter.status) queryParams.append('filter[status]', params.filter.status);
                if (params.filter.category_id) queryParams.append('filter[category_id]', params.filter.category_id);
                if (params.filter.tahun) queryParams.append('filter[tahun]', params.filter.tahun);
            }
            
            // Add order params
            if (params.order_column) queryParams.append('order_column', params.order_column);
            if (params.order_direction) queryParams.append('order_direction', params.order_direction);

            const response = await axios.get(`${route}?${queryParams.toString()}`);
            
            this.context.commit('setNews', response.data.data);
            this.context.commit('setPagination', {
                current_page: response.data.current_page,
                last_page: response.data.last_page,
                per_page: response.data.per_page,
                total: response.data.total,
            });

            return response;
        } catch (error) {
            const axiosError = error as AxiosError;
            throw new Error(axiosError.message);
        } finally {
            this.context.commit('setLoading', false);
        }
    }

    @Action
    async deleteNews(id: number) {
        try {
            const response = await axios.delete(`${route}/${id}`);
            return response;
        } catch (error) {
            const axiosError = error as AxiosError;
            throw new Error(axiosError.message);
        }
    }

    @Action
    async updateNewsStatus(id: number, status: string) {
        try {
            const response = await axios.patch(`${route}/${id}/status`, { status });
            return response;
        } catch (error) {
            const axiosError = error as AxiosError;
            throw new Error(axiosError.message);
        }
    }
}