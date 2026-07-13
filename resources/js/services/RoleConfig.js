class RoleConfig {
    static ROLES = {
        admin: {
            label:       'Administrador',
            icon:        'mdi-shield-crown',
            color:       'error',
            bgClass:     'bg-red-lighten-5',
            gradient:    'linear-gradient(135deg, #B71C1C 0%, #E53935 100%)',
            description: 'Acceso completo al sistema. Gestiona usuarios, clientes y clínica.',
            navItems: [
                { title: 'Resumen',          icon: 'mdi-view-dashboard',  name: 'DashboardHome', path: '/dashboard' },
                { title: 'Gestión Usuarios', icon: 'mdi-shield-account',  name: 'AdminUsers',    path: '/dashboard/admin/usuarios' },
                { title: 'Clientes',         icon: 'mdi-account-group',   name: 'Clientes',      path: '/dashboard/clientes' },
                { title: 'Mascotas',         icon: 'mdi-dog',             name: 'Mascotas',      path: '/dashboard/mascotas' },
                { title: 'Historial Clínico',icon: 'mdi-clipboard-pulse', name: 'Historial',     path: '/dashboard/historial' },
                { title: 'Citas',            icon: 'mdi-calendar-clock',  name: 'Citas',         path: '/dashboard/citas' },
            ],
        },
        vet: {
            label:       'Veterinario',
            icon:        'mdi-stethoscope',
            color:       'success',
            bgClass:     'bg-green-lighten-5',
            gradient:    'linear-gradient(135deg, #1B5E20 0%, #43A047 100%)',
            description: 'Consulta el historial clínico de tus pacientes y las consultas del día.',
            navItems: [
                { title: 'Resumen',          icon: 'mdi-view-dashboard',  name: 'DashboardHome', path: '/dashboard' },
                { title: 'Clientes',         icon: 'mdi-account-group',   name: 'Clientes',      path: '/dashboard/clientes' },
                { title: 'Mascotas',         icon: 'mdi-dog',             name: 'Mascotas',      path: '/dashboard/mascotas' },
                { title: 'Historial Clínico',icon: 'mdi-clipboard-pulse', name: 'Historial',     path: '/dashboard/historial' },
                { title: 'Citas',            icon: 'mdi-calendar-clock',  name: 'Citas',         path: '/dashboard/citas' },
            ],
        },
        receptionist: {
            label:       'Recepcionista',
            icon:        'mdi-headset',
            color:       'warning',
            bgClass:     'bg-orange-lighten-5',
            gradient:    'linear-gradient(135deg, #E65100 0%, #FB8C00 100%)',
            description: 'Administra citas, registra clientes y coordina la agenda de la clínica.',
            navItems: [
                { title: 'Resumen',  icon: 'mdi-view-dashboard', name: 'DashboardHome', path: '/dashboard' },
                { title: 'Clientes', icon: 'mdi-account-group',  name: 'Clientes',      path: '/dashboard/clientes' },
                { title: 'Mascotas', icon: 'mdi-dog',            name: 'Mascotas',      path: '/dashboard/mascotas' },
                { title: 'Citas',    icon: 'mdi-calendar-clock', name: 'Citas',         path: '/dashboard/citas' },
            ],
        },
        client: {
            label:       'Cliente',
            icon:        'mdi-account-circle',
            color:       'info',
            bgClass:     'bg-blue-lighten-5',
            gradient:    'linear-gradient(135deg, #01579B 0%, #039BE5 100%)',
            description: 'Consulta la información de tus mascotas y tus próximas citas veterinarias.',
            navItems: [
                { title: 'Resumen',   icon: 'mdi-view-dashboard', name: 'DashboardHome', path: '/dashboard' },
                { title: 'Mi Perfil', icon: 'mdi-account-circle', name: 'MiPerfil',      path: '/dashboard/mi-perfil' },
            ],
        },
    };

    static get(role) {
        return this.ROLES[role] ?? this.ROLES['client'];
    }

    static getLabel(role) {
        return this.get(role).label;
    }

    static getColor(role) {
        return this.get(role).color;
    }

    static getIcon(role) {
        return this.get(role).icon;
    }

    static getNavItems(role) {
        return this.get(role).navItems ?? [];
    }

    static toSelectOptions() {
        return Object.entries(this.ROLES).map(([value, config]) => ({
            value,
            label:       config.label,
            icon:        config.icon,
            color:       config.color,
            description: config.description,
        }));
    }

    static getRegistrableRoles() {
        return this.toSelectOptions().filter(r => r.value !== 'admin');
    }
}

export default RoleConfig;