import ApiService from './ApiService';

class AppointmentService extends ApiService {
    constructor() {
        super('appointments');
    }
}

export default new AppointmentService();