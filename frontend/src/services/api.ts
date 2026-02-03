/**
 * SERVICE API - GESTION DES APPELS AU BACKEND
 * 
 * Ce fichier centralise toutes les fonctions pour communiquer avec l'API Laravel.
 * Il gère l'authentification, les headers et les erreurs.
 */

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

/**
 * Récupérer le token d'authentification depuis le localStorage
 */
const getAuthToken = (): string | null => {
    if (typeof window !== 'undefined') {
        return localStorage.getItem('auth_token');
    }
    return null;
};

/**
 * Sauvegarder le token d'authentification
 */
const setAuthToken = (token: string): void => {
    if (typeof window !== 'undefined') {
        localStorage.setItem('auth_token', token);
    }
};

/**
 * Supprimer le token d'authentification
 */
const removeAuthToken = (): void => {
    if (typeof window !== 'undefined') {
        localStorage.removeItem('auth_token');
    }
};

/**
 * Fonction générique pour faire des requêtes HTTP
 */
const apiRequest = async (
    endpoint: string,
    method: string = 'GET',
    data?: any,
    requiresAuth: boolean = false
) => {
    const headers: HeadersInit = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    };

    // Ajouter le token d'authentification si nécessaire
    if (requiresAuth) {
        const token = getAuthToken();
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
    }

    const config: RequestInit = {
        method,
        headers,
    };

    if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
        config.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`${API_URL}${endpoint}`, config);
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Une erreur est survenue');
        }

        return result;
    } catch (error: any) {
        console.error('Erreur API:', error);
        throw error;
    }
};

// ========================================
// AUTHENTIFICATION
// ========================================

export const authService = {
    /**
     * Inscription d'un nouvel utilisateur
     */
    register: async (name: string, email: string, password: string, passwordConfirmation: string) => {
        const result = await apiRequest('/register', 'POST', {
            name,
            email,
            password,
            password_confirmation: passwordConfirmation,
        });

        if (result.success && result.data.access_token) {
            setAuthToken(result.data.access_token);
        }

        return result;
    },

    /**
     * Connexion d'un utilisateur
     */
    login: async (email: string, password: string) => {
        const result = await apiRequest('/login', 'POST', { email, password });

        if (result.success && result.data.access_token) {
            setAuthToken(result.data.access_token);
        }

        return result;
    },

    /**
     * Déconnexion
     */
    logout: async () => {
        try {
            await apiRequest('/logout', 'POST', null, true);
        } finally {
            removeAuthToken();
        }
    },

    /**
     * Récupérer l'utilisateur connecté
     */
    getUser: async () => {
        return await apiRequest('/user', 'GET', null, true);
    },

    /**
     * Vérifier si l'utilisateur est connecté
     */
    isAuthenticated: (): boolean => {
        return getAuthToken() !== null;
    },
};

// ========================================
// CLIENTS
// ========================================

export const clientService = {
    getAll: async () => {
        return await apiRequest('/clients', 'GET');
    },

    getById: async (id: number) => {
        return await apiRequest(`/clients/${id}`, 'GET');
    },

    create: async (data: any) => {
        return await apiRequest('/clients', 'POST', data);
    },

    update: async (id: number, data: any) => {
        return await apiRequest(`/clients/${id}`, 'PUT', data);
    },

    delete: async (id: number) => {
        return await apiRequest(`/clients/${id}`, 'DELETE');
    },

    getStatistiques: async (id: number) => {
        return await apiRequest(`/clients/${id}/statistiques`, 'GET');
    },
};

// ========================================
// DOSSIERS
// ========================================

export const dossierService = {
    getAll: async () => {
        return await apiRequest('/dossiers', 'GET');
    },

    getById: async (id: number) => {
        return await apiRequest(`/dossiers/${id}`, 'GET');
    },

    create: async (data: any) => {
        return await apiRequest('/dossiers', 'POST', data);
    },

    update: async (id: number, data: any) => {
        return await apiRequest(`/dossiers/${id}`, 'PUT', data);
    },

    delete: async (id: number) => {
        return await apiRequest(`/dossiers/${id}`, 'DELETE');
    },

    getByClient: async (clientId: number) => {
        return await apiRequest(`/dossiers/client/${clientId}`, 'GET');
    },
};

// ========================================
// COLLABORATEURS
// ========================================

export const collaborateurService = {
    getAll: async () => {
        return await apiRequest('/collaborateurs', 'GET');
    },

    getById: async (id: number) => {
        return await apiRequest(`/collaborateurs/${id}`, 'GET');
    },

    create: async (data: any) => {
        return await apiRequest('/collaborateurs', 'POST', data);
    },

    update: async (id: number, data: any) => {
        return await apiRequest(`/collaborateurs/${id}`, 'PUT', data);
    },

    delete: async (id: number) => {
        return await apiRequest(`/collaborateurs/${id}`, 'DELETE');
    },

    getDisponibles: async (heures?: number) => {
        const query = heures ? `?heures=${heures}` : '';
        return await apiRequest(`/collaborateurs/disponibles${query}`, 'GET');
    },

    getPlanning: async (id: number) => {
        return await apiRequest(`/collaborateurs/${id}/planning`, 'GET');
    },
};

// ========================================
// TÂCHES
// ========================================

export const tacheService = {
    getAll: async () => {
        return await apiRequest('/taches', 'GET');
    },

    getById: async (id: number) => {
        return await apiRequest(`/taches/${id}`, 'GET');
    },

    create: async (data: any) => {
        return await apiRequest('/taches', 'POST', data);
    },

    update: async (id: number, data: any) => {
        return await apiRequest(`/taches/${id}`, 'PUT', data);
    },

    delete: async (id: number) => {
        return await apiRequest(`/taches/${id}`, 'DELETE');
    },
};

// ========================================
// DASHBOARD
// ========================================

export const dashboardService = {
    getStats: async () => {
        return await apiRequest('/dashboard/stats', 'GET');
    },
};

// ========================================
// TEST
// ========================================

export const testApi = async () => {
    return await apiRequest('/test', 'GET');
};
