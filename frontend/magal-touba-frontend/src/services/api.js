import axios from 'axios';

// Configuration de base
const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

// Instance Axios avec configuration
const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true, // Important pour Laravel Sanctum
});

// Intercepteur pour ajouter le token aux requêtes
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Intercepteur pour gérer les erreurs de réponse
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token expiré ou invalide
      localStorage.removeItem('auth_token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// Service API
class ApiService {
  // Méthodes d'authentification
  async login(credentials) {
    try {
      // Première requête pour obtenir le cookie CSRF (Laravel Sanctum)
      await axios.get(`${API_BASE_URL.replace('/api', '')}/sanctum/csrf-cookie`, {
        withCredentials: true
      });
      
      const response = await api.post('/auth/login', credentials);
      
      if (response.data.token) {
        localStorage.setItem('auth_token', response.data.token);
      }
      
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async register(userData) {
    try {
      await axios.get(`${API_BASE_URL.replace('/api', '')}/sanctum/csrf-cookie`, {
        withCredentials: true
      });
      
      const response = await api.post('/auth/register', userData);
      
      if (response.data.token) {
        localStorage.setItem('auth_token', response.data.token);
      }
      
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async logout() {
    try {
      await api.post('/auth/logout');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      localStorage.removeItem('auth_token');
    }
  }

  async getCurrentUser() {
    try {
      const response = await api.get('/auth/user');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Méthodes pour les pèlerins
  async createPelerin(pelerinData) {
    try {
      const response = await api.post('/pelerins', pelerinData);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getPelerins(params = {}) {
    try {
      const response = await api.get('/pelerins', { params });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getPelerin(id) {
    try {
      const response = await api.get(`/pelerins/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async updatePelerin(id, pelerinData) {
    try {
      const response = await api.put(`/pelerins/${id}`, pelerinData);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async deletePelerin(id) {
    try {
      const response = await api.delete(`/pelerins/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Méthodes pour les horaires
  async getHoraires() {
    try {
      const response = await api.get('/horaires');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getHoraire(id) {
    try {
      const response = await api.get(`/horaires/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Méthodes pour les points d'intérêt
  async getPointsInteret() {
    try {
      const response = await api.get('/points-interet');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getPointInteret(id) {
    try {
      const response = await api.get(`/points-interet/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Méthodes pour les notifications
  async getNotifications() {
    try {
      const response = await api.get('/notifications');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async markNotificationAsRead(id) {
    try {
      const response = await api.patch(`/notifications/${id}/read`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async deleteNotification(id) {
    try {
      const response = await api.delete(`/notifications/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Gestion des erreurs
  handleError(error) {
    if (error.response) {
      // Erreur de réponse du serveur
      const message = error.response.data.message || 
                     error.response.data.error || 
                     `Erreur ${error.response.status}`;
      
      return new Error(message);
    } else if (error.request) {
      // Pas de réponse du serveur
      return new Error('Impossible de contacter le serveur');
    } else {
      // Erreur de configuration
      return new Error('Erreur de configuration de la requête');
    }
  }

  // Méthode utilitaire pour vérifier si l'utilisateur est connecté
  isAuthenticated() {
    return !!localStorage.getItem('auth_token');
  }

  // Méthode pour obtenir le token
  getToken() {
    return localStorage.getItem('auth_token');
  }
}

export default new ApiService();