import ApiService from './ApiService';

class PetService extends ApiService {
    constructor() {
        super('pets');
    }
}

export default new PetService();
