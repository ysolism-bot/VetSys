import ApiService from './ApiService';

class ClientService extends ApiService {
    constructor() {
        super('clients');
    }
}

export default new ClientService();
