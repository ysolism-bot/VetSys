import axios from 'axios';
import RoleConfig from './RoleConfig';

/**
 * AuthService — Clase de servicio de autenticación para el frontend.
 * 
 * Principios OOP aplicados:
 * - Encapsulamiento: el estado (token, user) solo se expone mediante métodos.
 * - Single Responsibility: solo maneja autenticación y sesión.
 * - Composición: usa RoleConfig para toda la lógica de roles.
 */
class AuthService {
    /** @private */
    #api;

    constructor() {
        this.#api = axios.create({
            baseURL: '/api/',
            headers: {
                'Accept':       'application/json',
                'Content-Type': 'application/json',
            },
        });

        // Interceptor: agrega el token Bearer en cada petición automáticamente
        this.#api.interceptors.request.use((config) => {
            const token = this.getToken();
            if (token) {
                config.headers.Authorization = `Bearer ${token}`;
            }
            return config;
        });

        // Interceptor de respuesta: si el servidor responde 401, limpia sesión
        this.#api.interceptors.response.use(
            (response) => response,
            (error) => {
                if (error.response?.status === 401) {
                    this.#clearSession();
                }
                return Promise.reject(error);
            }
        );
    }

    // ─── Getter público de la instancia axios para uso en paneles ──────────────
    get api() {
        return this.#api;
    }

    // ─── Autenticación ─────────────────────────────────────────────────────────

    /**
     * Inicia sesión y persiste la sesión en localStorage.
     * @param {{ email: string, password: string }} credentials
     * @returns {Promise<object>} Datos del usuario + token + permisos
     */
    async login(credentials) {
        const response = await this.#api.post('login', credentials);
        this.#persistSession(response.data);
        return response.data;
    }

    /**
     * Registra un nuevo usuario con el rol seleccionado.
     * @param {{ name: string, email: string, password: string, role: string }} userData
     * @returns {Promise<object>}
     */
    async register(userData) {
        const response = await this.#api.post('register', userData);
        this.#persistSession(response.data);
        return response.data;
    }

    /**
     * Cierra la sesión en el servidor y limpia localStorage.
     */
    async logout() {
        if (this.getToken()) {
            try {
                await this.#api.post('logout');
            } catch {
                // Si falla el servidor igual limpiamos localmente
            }
        }
        this.#clearSession();
    }

    // ─── Datos de sesión ───────────────────────────────────────────────────────

    /** @returns {object|null} Usuario actual */
    getUser() {
        const raw = localStorage.getItem('vetsys_user');
        return raw ? JSON.parse(raw) : null;
    }

    /** @returns {string|null} Token de autenticación */
    getToken() {
        return localStorage.getItem('vetsys_token');
    }

    /** @returns {boolean} */
    isAuthenticated() {
        return !!this.getToken();
    }

    // ─── Métodos de Rol ────────────────────────────────────────────────────────

    /**
     * Retorna el rol del usuario autenticado.
     * @returns {string} 'admin' | 'vet' | 'receptionist' | 'client'
     */
    getUserRole() {
        return this.getUser()?.role ?? 'client';
    }

    /**
     * Verifica si el usuario tiene alguno de los roles indicados.
     * @param {...string} roles
     * @returns {boolean}
     */
    hasRole(...roles) {
        return roles.includes(this.getUserRole());
    }

    /** @returns {boolean} */
    isAdmin() { return this.getUserRole() === 'admin'; }

    /** @returns {boolean} */
    isVet() { return this.getUserRole() === 'vet'; }

    /** @returns {boolean} */
    isReceptionist() { return this.getUserRole() === 'receptionist'; }

    /** @returns {boolean} */
    isClient() { return this.getUserRole() === 'client'; }

    /**
     * Obtiene los permisos del usuario actual (guardados en sesión).
     * @returns {string[]}
     */
    getPermissions() {
        return this.getUser()?.permissions ?? [];
    }

    /**
     * Verifica si el usuario tiene un permiso específico.
     * @param {string} permission
     * @returns {boolean}
     */
    can(permission) {
        return this.getPermissions().includes(permission);
    }

    /**
     * Retorna la configuración de rol actual desde RoleConfig.
     * @returns {object}
     */
    getRoleConfig() {
        return RoleConfig.get(this.getUserRole());
    }

    /**
     * Retorna los ítems de navegación del rol actual.
     * @returns {Array}
     */
    getNavItems() {
        return RoleConfig.getNavItems(this.getUserRole());
    }

    // ─── Privados ──────────────────────────────────────────────────────────────

    /**
     * Persiste la sesión en localStorage.
     * @param {{ token: string, user: object, permissions: string[] }} data
     */
    #persistSession(data) {
        if (data.token) {
            localStorage.setItem('vetsys_token', data.token);
            localStorage.setItem('vetsys_user', JSON.stringify({
                ...data.user,
                permissions: data.permissions ?? [],
            }));
        }
    }

    /** Elimina todos los datos de sesión de localStorage. */
    #clearSession() {
        localStorage.removeItem('vetsys_token');
        localStorage.removeItem('vetsys_user');
    }
}

// Exportamos como singleton (instancia única)
export default new AuthService();
