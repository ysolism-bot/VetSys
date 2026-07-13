import axios from 'axios';

class ApiService {
    constructor(resource) {
        this.resource = resource;
        this.api = axios.create({
            baseURL: '/api/',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        // Add token interceptor
        this.api.interceptors.request.use(config => {
            const token = localStorage.getItem('vetsys_token');
            if (token) {
                config.headers.Authorization = `Bearer ${token}`;
            }
            return config;
        });
    }

    async getAll() {
        const response = await this.api.get(this.resource);
        return response.data;
    }

    async get(id) {
        const response = await this.api.get(`${this.resource}/${id}`);
        return response.data;
    }

    async create(data) {
        const response = await this.api.post(this.resource, data);
        return response.data;
    }

    async update(id, data) {
        const response = await this.api.put(`${this.resource}/${id}`, data);
        return response.data;
    }

    async delete(id) {
        const response = await this.api.delete(`${this.resource}/${id}`);
        return response.data;
    }
}

export default ApiService;
