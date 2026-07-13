import ApiService from './ApiService';

class DashboardService extends ApiService {
    constructor() {
        super('dashboard');
    }

    async overview() {
        const response = await this.api.get('dashboard/overview');
        return response.data;
    }
}

export default new DashboardService();
