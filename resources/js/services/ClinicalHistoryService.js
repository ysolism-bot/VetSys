import ApiService from './ApiService';

class ClinicalHistoryService extends ApiService {
    constructor() {
        super('histories');
    }
}

export default new ClinicalHistoryService();
