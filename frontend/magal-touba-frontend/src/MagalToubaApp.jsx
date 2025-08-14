import { useState, useEffect, createContext, useContext } from 'react';
import { User, Calendar, MapPin, Bell, Menu, X, Home, UserPlus, Clock, Map, LogIn, LogOut, Users, AlertCircle } from 'lucide-react';

// Configuration API
const API_BASE_URL = import.meta.env.VITE_API_URL; // Utilise la variable d'environnement

// Service API
class ApiService {
  constructor() {
    this.baseURL = API_BASE_URL;
  }

  getHeaders() {
    const token = this.getToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      ...(token && { 'Authorization': `Bearer ${token}` }),
    };
  }

  getToken() {
    return JSON.parse(sessionStorage.getItem('auth_token') || 'null');
  }

  setToken(token) {
    sessionStorage.setItem('auth_token', JSON.stringify(token));
  }

  removeToken() {
    sessionStorage.removeItem('auth_token');
  }

  async request(endpoint, options = {}) {
    try {
      const response = await fetch(`${this.baseURL}${endpoint}`, {
        headers: this.getHeaders(),
        ...options,
      });

      if (!response.ok) {
        const errorData = await response.json().catch(() => null);
        throw new Error(errorData?.message || `HTTP error! status: ${response.status}`);
      }

      return await response.json();
    } catch (error) {
      console.error('API Request error:', error);
      throw error;
    }
  }

  async login(email, password) {
    const data = await this.request('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });
    if (data.token) {
      this.setToken(data.token);
    }
    return data;
  }

  async register(userData) {
    const data = await this.request('/auth/register', {
      method: 'POST',
      body: JSON.stringify(userData),
    });
    if (data.token) {
      this.setToken(data.token);
    }
    return data;
  }

  async logout() {
    try {
      await this.request('/auth/logout', { method: 'POST' });
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      this.removeToken();
    }
  }

  async getProfile() {
    return await this.request('/auth/user');
  }

  async createPelerin(pelerinData) {
    return await this.request('/pelerins', {
      method: 'POST',
      body: JSON.stringify(pelerinData),
    });
  }

  async getPelerins() {
    return await this.request('/pelerins');
  }

  async getHoraires() {
    return await this.request('/horaires');
  }

  async getPointsInteret() {
    return await this.request('/points-interet');
  }

  async getNotifications() {
    return await this.request('/notifications');
  }

  async markNotificationAsRead(notificationId) {
    return await this.request(`/notifications/${notificationId}/read`, {
      method: 'PATCH',
    });
  }
}

const api = new ApiService();

const AuthContext = createContext();

const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
};

const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const initAuth = async () => {
      const token = api.getToken();
      if (token) {
        try {
          const userData = await api.getProfile();
          setUser(userData.user || userData);
        } catch (error) {
          console.error('Auth initialization error:', error);
          api.removeToken();
        }
      }
      setLoading(false);
    };

    initAuth();
  }, []);

  const login = async (email, password) => {
    try {
      const data = await api.login(email, password);
      setUser(data.user);
      return { success: true, user: data.user };
    } catch (error) {
      return { success: false, message: error.message || 'Erreur de connexion' };
    }
  };

  const register = async (userData) => {
    try {
      const data = await api.register(userData);
      setUser(data.user);
      return { success: true, user: data.user };
    } catch (error) {
      return { success: false, message: error.message || 'Erreur lors de l\'inscription' };
    }
  };

  const logout = async () => {
    try {
      await api.logout();
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      setUser(null);
    }
  };

  return (
    <AuthContext.Provider value={{ user, login, register, logout, loading }}>
      {children}
    </AuthContext.Provider>
  );
};

const ErrorMessage = ({ error, onRetry }) => (
  <div className="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
    <div className="flex items-center">
      <AlertCircle className="h-5 w-5 text-red-600 mr-2" />
      <div className="flex-1">
        <p className="text-red-700">{error}</p>
        {onRetry && (
          <button 
            onClick={onRetry}
            className="mt-2 text-sm text-red-600 hover:text-red-800 underline"
          >
            Réessayer
          </button>
        )}
      </div>
    </div>
  </div>
);

const LoadingSpinner = ({ message = "Chargement..." }) => (
  <div className="flex items-center justify-center py-12">
    <div className="text-center">
      <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
      <p className="text-gray-600">{message}</p>
    </div>
  </div>
);

const Header = ({ onMenuToggle }) => {
  const { user, logout } = useAuth();

  return (
    <header className="bg-green-600 text-white shadow-lg sticky top-0 z-50">
      <div className="container mx-auto px-4 py-3">
        <div className="flex items-center justify-between">
          <div className="flex items-center space-x-3">
            <button 
              onClick={onMenuToggle}
              className="lg:hidden p-2 rounded-md hover:bg-green-700"
            >
              <Menu className="h-6 w-6" />
            </button>
            <div className="flex items-center space-x-2">
              <div className="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                <span className="text-green-600 font-bold text-sm">M</span>
              </div>
              <h1 className="text-xl font-bold">{import.meta.env.VITE_APP_NAME}</h1>
            </div>
          </div>
          <div className="flex items-center space-x-4">
            <Bell className="h-6 w-6 cursor-pointer hover:text-green-200" />
            {user ? (
              <div className="flex items-center space-x-3">
                <span className="hidden md:inline">Salaam {user.name || user.nom}</span>
                <button 
                  onClick={logout}
                  className="flex items-center space-x-1 px-3 py-2 rounded-md hover:bg-green-700"
                >
                  <LogOut className="h-4 w-4" />
                  <span className="hidden md:inline">Déconnexion</span>
                </button>
              </div>
            ) : (
              <User className="h-6 w-6 cursor-pointer hover:text-green-200" />
            )}
          </div>
        </div>
      </div>
    </header>
  );
};

const Navigation = ({ isOpen, onClose }) => {
  const { user } = useAuth();
  const menuItems = [
    { icon: Home, label: 'Accueil', href: '#home' },
    { icon: Calendar, label: 'Horaires', href: '#horaires' },
    { icon: MapPin, label: 'Points d\'intérêt', href: '#points' },
    ...(user ? [
      { icon: UserPlus, label: 'Inscription Pèlerin', href: '#register-pelerin' },
      { icon: Bell, label: 'Notifications', href: '#notifications' }
    ] : []),
    ...(!user ? [
      { icon: LogIn, label: 'Connexion', href: '#login' },
      { icon: UserPlus, label: 'S\'inscrire', href: '#register' }
    ] : [])
  ];

  return (
    <>
      {isOpen && (
        <div 
          className="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
          onClick={onClose}
        />
      )}
      <nav className={`
        fixed left-0 top-0 h-full w-64 bg-white shadow-xl z-50 transform transition-transform duration-300
        ${isOpen ? 'translate-x-0' : '-translate-x-full'}
        lg:relative lg:translate-x-0 lg:shadow-none lg:bg-gray-50
      `}>
        <div className="p-4 border-b lg:hidden">
          <div className="flex items-center justify-between">
            <h2 className="text-lg font-semibold">Menu</h2>
            <button onClick={onClose} className="p-2 rounded-md hover:bg-gray-100">
              <X className="h-5 w-5" />
            </button>
          </div>
        </div>
        <ul className="p-4 space-y-2">
          {menuItems.map((item, index) => (
            <li key={index}>
              <a
                href={item.href}
                className="flex items-center space-x-3 p-3 rounded-lg hover:bg-green-50 hover:text-green-600 transition-colors"
                onClick={onClose}
              >
                <item.icon className="h-5 w-5" />
                <span>{item.label}</span>
              </a>
            </li>
          ))}
        </ul>
      </nav>
    </>
  );
};

const HomePage = () => {
  const { user } = useAuth();
  const [stats, setStats] = useState({ pelerins: 0, evenements: 0, points: 0 });
  const [prochainEvenements, setProchainEvenements] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const loadHomeData = async () => {
    try {
      setLoading(true);
      setError(null);
      const [horaireData, pointsData] = await Promise.all([
        api.getHoraires().catch(() => ({ data: [] })),
        api.getPointsInteret().catch(() => ({ data: [] }))
      ]);
      setStats({
        pelerins: 2450,
        evenements: horaireData.data?.length || 15,
        points: pointsData.data?.length || 8
      });
      const events = horaireData.data?.slice(0, 3) || [
        { id: 1, heure: '14:00', titre: 'Prière du Dhuhr', lieu: 'Grande Mosquée' },
        { id: 2, heure: '15:30', titre: 'Conférence spirituelle', lieu: 'Salle des conférences' },
        { id: 3, heure: '18:00', titre: 'Prière du Maghrib', lieu: 'Grande Mosquée' }
      ];
      setProchainEvenements(events);
    } catch (err) {
      setError('Erreur lors du chargement des données');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadHomeData();
  }, []);

  if (loading) return <LoadingSpinner message="Chargement de la page d'accueil..." />;

  return (
    <div className="space-y-8">
      {error && <ErrorMessage error={error} onRetry={loadHomeData} />}
      <div className="bg-gradient-to-r from-green-600 to-green-800 text-white rounded-lg p-8 text-center">
        <h2 className="text-3xl md:text-4xl font-bold mb-4">
          Bienvenue au Magal de Touba 2024
        </h2>
        <p className="text-lg mb-6 opacity-90">
          Organisez votre pèlerinage en toute sérénité
        </p>
        {!user && (
          <button 
            onClick={() => window.location.hash = '#register'}
            className="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors"
          >
            Commencer votre inscription
          </button>
        )}
      </div>
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="bg-white p-6 rounded-lg shadow-md text-center">
          <Users className="h-12 w-12 text-green-600 mx-auto mb-3" />
          <h3 className="text-2xl font-bold text-gray-800">{stats.pelerins.toLocaleString()}</h3>
          <p className="text-gray-600">Pèlerins inscrits</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-md text-center">
          <Calendar className="h-12 w-12 text-blue-600 mx-auto mb-3" />
          <h3 className="text-2xl font-bold text-gray-800">{stats.evenements}</h3>
          <p className="text-gray-600">Événements programmés</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-md text-center">
          <MapPin className="h-12 w-12 text-red-600 mx-auto mb-3" />
          <h3 className="text-2xl font-bold text-gray-800">{stats.points}</h3>
          <p className="text-gray-600">Points d'intérêt</p>
        </div>
      </div>
      <div className="bg-white rounded-lg shadow-md p-6">
        <h3 className="text-xl font-semibold mb-4 flex items-center">
          <Clock className="h-5 w-5 mr-2 text-green-600" />
          Prochains événements
        </h3>
        <div className="space-y-4">
          {prochainEvenements.map((event) => (
            <div key={event.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <div className="font-medium">{event.titre}</div>
                <div className="text-sm text-gray-600">{event.lieu}</div>
              </div>
              <div className="text-green-600 font-semibold">{event.heure}</div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

const PelerinForm = () => {
  const { user } = useAuth();
  const [formData, setFormData] = useState({
    nom: '',
    prenom: '',
    email: user?.email || '',
    telephone: '',
    adresse: '',
    ville: '',
    date_naissance: '',
    numero_identite: '',
    groupe_accompagnement: false
  });
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState('');
  const [messageType, setMessageType] = useState('');

  const handleChange = (e) => {
    const { name, value, type, checked } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: type === 'checkbox' ? checked : value
    }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setMessage('');

    try {
      await api.createPelerin(formData);
      setMessage('Inscription réussie ! Vous recevrez une confirmation par email.');
      setMessageType('success');
      setFormData({
        nom: '', prenom: '', email: user?.email || '', telephone: '', adresse: '',
        ville: '', date_naissance: '', numero_identite: '', groupe_accompagnement: false
      });
    } catch (error) {
      setMessage(error.message || 'Erreur lors de l\'inscription. Veuillez réessayer.');
      setMessageType('error');
    } finally {
      setLoading(false);
    }
  };

  if (!user) {
    return (
      <div className="bg-white rounded-lg shadow-md p-6 text-center">
        <h2 className="text-2xl font-bold text-gray-800 mb-4">Authentification requise</h2>
        <p className="text-gray-600 mb-6">Vous devez vous connecter pour vous inscrire en tant que pèlerin.</p>
        <button 
          onClick={() => window.location.hash = '#login'}
          className="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700"
        >
          Se connecter
        </button>
      </div>
    );
  }

  return (
    <div className="bg-white rounded-lg shadow-md p-6">
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Inscription Pèlerin</h2>
      {message && (
        <div className={`p-4 rounded-lg mb-6 ${
          messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
        }`}>
          {message}
        </div>
      )}
      <form onSubmit={handleSubmit} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
            <input
              type="text"
              name="nom"
              value={formData.nom}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
            <input
              type="text"
              name="prenom"
              value={formData.prenom}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Email *</label>
            <input
              type="email"
              name="email"
              value={formData.email}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
            <input
              type="tel"
              name="telephone"
              value={formData.telephone}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
        </div>
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
          <textarea
            name="adresse"
            value={formData.adresse}
            onChange={handleChange}
            required
            rows={3}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
          />
        </div>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
            <input
              type="text"
              name="ville"
              value={formData.ville}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Date de naissance *</label>
            <input
              type="date"
              name="date_naissance"
              value={formData.date_naissance}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">N° Pièce d'identité *</label>
            <input
              type="text"
              name="numero_identite"
              value={formData.numero_identite}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
        </div>
        <div className="flex items-center">
          <input
            type="checkbox"
            name="groupe_accompagnement"
            checked={formData.groupe_accompagnement}
            onChange={handleChange}
            className="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
          />
          <label className="ml-2 text-sm text-gray-700">
            Je viens avec un groupe d'accompagnement
          </label>
        </div>
        <button
          type="submit"
          disabled={loading}
          className="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed font-semibold"
        >
          {loading ? 'Inscription en cours...' : 'Confirmer l\'inscription'}
        </button>
      </form>
    </div>
  );
};

const HorairesPage = () => {
  const [horaires, setHoraires] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const loadHoraires = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await api.getHoraires();
      setHoraires(response.data || response);
    } catch (err) {
      setError('Erreur lors du chargement des horaires');
      setHoraires([
        { id: 1, type: 'Prière', titre: 'Fajr', heure: '05:30', lieu: 'Grande Mosquée', description: 'Prière de l\'aube' },
        { id: 2, type: 'Conférence', titre: 'Histoire du Magal', heure: '09:00', lieu: 'Salle des conférences', description: 'Conférence sur l\'histoire de Cheikh Ahmadou Bamba' },
        { id: 3, type: 'Prière', titre: 'Dhuhr', heure: '13:15', lieu: 'Grande Mosquée', description: 'Prière de midi' },
        { id: 4, type: 'Événement', titre: 'Distribution de repas', heure: '14:30', lieu: 'Esplanade principale', description: 'Distribution gratuite de repas aux pèlerins' },
        { id: 5, type: 'Prière', titre: 'Asr', heure: '16:45', lieu: 'Grande Mosquée', description: 'Prière de l\'après-midi' },
        { id: 6, type: 'Prière', titre: 'Maghrib', heure: '18:30', lieu: 'Grande Mosquée', description: 'Prière du coucher du soleil' },
        { id: 7, type: 'Conférence', titre: 'Enseignements spirituels', heure: '20:00', lieu: 'Salle des conférences', description: 'Enseignements sur les œuvres de Serigne Touba' },
        { id: 8, type: 'Prière', titre: 'Isha', heure: '20:30', lieu: 'Grande Mosquée', description: 'Prière de la nuit' }
      ]);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadHoraires();
  }, []);

  const getTypeColor = (type) => {
    switch (type) {
      case 'Prière': return 'bg-green-100 text-green-800';
      case 'Conférence': return 'bg-blue-100 text-blue-800';
      case 'Événement': return 'bg-purple-100 text-purple-800';
      default: return 'bg-gray-100 text-gray-800';
    }
  };

  if (loading) return <LoadingSpinner message="Chargement des horaires..." />;

  return (
    <div className="space-y-6">
      {error && <ErrorMessage error={error} onRetry={loadHoraires} />}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center">
          <Calendar className="h-6 w-6 mr-2 text-green-600" />
          Programme du Magal
        </h2>
        <div className="space-y-4">
          {horaires.map((horaire) => (
            <div key={horaire.id} className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
              <div className="flex items-start justify-between">
                <div className="flex-1">
                  <div className="flex items-center space-x-3 mb-2">
                    <span className={`px-3 py-1 rounded-full text-xs font-medium ${getTypeColor(horaire.type)}`}>
                      {horaire.type}
                    </span>
                    <h3 className="text-lg font-semibold text-gray-800">{horaire.titre}</h3>
                  </div>
                  <p className="text-gray-600 mb-2">{horaire.description}</p>
                  <div className="flex items-center text-sm text-gray-500">
                    <MapPin className="h-4 w-4 mr-1" />
                    {horaire.lieu}
                  </div>
                </div>
                <div className="text-right">
                  <div className="text-2xl font-bold text-green-600">{horaire.heure}</div>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

const PointsInteretPage = () => {
  const [points, setPoints] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const loadPoints = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await api.getPointsInteret();
      setPoints(response.data || response);
    } catch (err) {
      setError('Erreur lors du chargement des points d\'intérêt');
      setPoints([
        { 
          id: 1, 
          nom: 'Grande Mosquée', 
          type: 'Lieu de culte', 
          description: 'La mosquée principale où se déroulent les prières collectives et les grandes cérémonies.',
          services: ['Prières', 'Ablutions', 'Climatisation'],
          horaires: 'Ouvert 24h/24'
        },
        { 
          id: 2, 
          nom: 'Mausolée de Cheikh Ahmadou Bamba', 
          type: 'Site historique', 
          description: 'Lieu de recueillement et de pèlerinage, tombeau du fondateur du mouridisme.',
          services: ['Visite guidée', 'Recueillement', 'Prières'],
          horaires: '05:00 - 22:00'
        },
        { 
          id: 3, 
          nom: 'Salle des conférences', 
          type: 'Éducation', 
          description: 'Espace dédié aux conférences spirituelles et aux enseignements religieux.',
          services: ['Conférences', 'Climatisation', 'Sonorisation'],
          horaires: '08:00 - 21:00'
        },
        { 
          id: 4, 
          nom: 'Esplanade principale', 
          type: 'Espace public', 
          description: 'Grand espace ouvert pour les rassemblements et la distribution de repas.',
          services: ['Restauration', 'Repos', 'Sanitaires'],
          horaires: '24h/24'
        },
        { 
          id: 5, 
          nom: 'Centre médical', 
          type: 'Santé', 
          description: 'Poste de secours et soins médicaux d\'urgence pour les pèlerins.',
          services: ['Premiers secours', 'Consultation', 'Pharmacie'],
          horaires: '24h/24'
        },
        { 
          id: 6, 
          nom: 'Bibliothèque Serigne Touba', 
          type: 'Culture', 
          description: 'Collection d\'ouvrages religieux et historiques sur le mouridisme.',
          services: ['Lecture', 'Recherche', 'Archives'],
          horaires: '08:00 - 18:00'
        }
      ]);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadPoints();
  }, []);

  const getTypeIcon = (type) => {
    switch (type) {
      case 'Lieu de culte': return '🕌';
      case 'Site historique': return '🏛️';
      case 'Éducation': return '📚';
      case 'Espace public': return '🌳';
      case 'Santé': return '🏥';
      case 'Culture': return '📖';
      default: return '📍';
    }
  };

  if (loading) return <LoadingSpinner message="Chargement des points d'intérêt..." />;

  return (
    <div className="space-y-6">
      {error && <ErrorMessage error={error} onRetry={loadPoints} />}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center">
          <Map className="h-6 w-6 mr-2 text-green-600" />
          Points d'intérêt
        </h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          {points.map((point) => (
            <div key={point.id} className="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
              <div className="flex items-start space-x-4">
                <div className="text-3xl">{getTypeIcon(point.type)}</div>
                <div className="flex-1">
                  <div className="flex items-center justify-between mb-2">
                    <h3 className="text-lg font-semibold text-gray-800">{point.nom}</h3>
                    <span className="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">
                      {point.type}
                    </span>
                  </div>
                  <p className="text-gray-600 mb-3 text-sm">{point.description}</p>
                  {point.services && (
                    <div className="mb-3">
                      <h4 className="font-medium text-gray-800 mb-1">Services disponibles :</h4>
                      <div className="flex flex-wrap gap-1">
                        {point.services.map((service, index) => (
                          <span key={index} className="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                            {service}
                          </span>
                        ))}
                      </div>
                    </div>
                  )}
                  <div className="flex items-center text-sm text-gray-500">
                    <Clock className="h-4 w-4 mr-1" />
                    {point.horaires}
                  </div>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

const NotificationsPage = () => {
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const loadNotifications = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await api.getNotifications();
      setNotifications(response.data || response);
    } catch (err) {
      setError('Erreur lors du chargement des notifications');
      setNotifications([
        {
          id: 1,
          type: 'info',
          titre: 'Nouveau programme disponible',
          message: 'Le programme détaillé du Magal 2024 est maintenant disponible.',
          created_at: '2024-03-15T10:30:00',
          read_at: null
        },
        {
          id: 2,
          type: 'warning',
          titre: 'Changement d\'horaire',
          message: 'La conférence de 15h est reportée à 16h en raison des conditions météorologiques.',
          created_at: '2024-03-15T09:15:00',
          read_at: null
        },
        {
          id: 3,
          type: 'success',
          titre: 'Inscription confirmée',
          message: 'Votre inscription au Magal de Touba a été confirmée avec succès.',
          created_at: '2024-03-14T16:45:00',
          read_at: '2024-03-14T17:00:00'
        },
        {
          id: 4,
          type: 'info',
          titre: 'Rappel important',
          message: 'N\'oubliez pas d\'apporter vos documents d\'identité pour l\'accès aux sites.',
          created_at: '2024-03-14T08:00:00',
          read_at: '2024-03-14T08:30:00'
        }
      ]);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadNotifications();
  }, []);

  const marquerCommeLu = async (id) => {
    try {
      await api.markNotificationAsRead(id);
      setNotifications(prev => 
        prev.map(notif => 
          notif.id === id ? { ...notif, read_at: new Date().toISOString() } : notif
        )
      );
    } catch (error) {
      console.error('Erreur lors du marquage de la notification:', error);
    }
  };

  const getNotificationIcon = (type) => {
    switch (type) {
      case 'success': return '✅';
      case 'warning': return '⚠️';
      case 'error': return '❌';
      default: return 'ℹ️';
    }
  };

  const getNotificationColor = (type) => {
    switch (type) {
      case 'success': return 'border-l-green-500 bg-green-50';
      case 'warning': return 'border-l-yellow-500 bg-yellow-50';
      case 'error': return 'border-l-red-500 bg-red-50';
      default: return 'border-l-blue-500 bg-blue-50';
    }
  };

  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
      day: 'numeric',
      month: 'long',
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  if (loading) return <LoadingSpinner message="Chargement des notifications..." />;

  return (
    <div className="space-y-6">
      {error && <ErrorMessage error={error} onRetry={loadNotifications} />}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center">
          <Bell className="h-6 w-6 mr-2 text-green-600" />
          Notifications
        </h2>
        <div className="space-y-4">
          {notifications.length === 0 ? (
            <div className="text-center py-8 text-gray-500">
              Aucune notification disponible
            </div>
          ) : (
            notifications.map((notification) => (
              <div 
                key={notification.id} 
                className={`border-l-4 p-4 rounded-r-lg cursor-pointer transition-all ${getNotificationColor(notification.type)} ${
                  !notification.read_at ? 'shadow-md' : 'opacity-75'
                }`}
                onClick={() => marquerCommeLu(notification.id)}
              >
                <div className="flex items-start justify-between">
                  <div className="flex items-start space-x-3">
                    <div className="text-xl">{getNotificationIcon(notification.type)}</div>
                    <div className="flex-1">
                      <h3 className={`font-semibold ${!notification.read_at ? 'text-gray-900' : 'text-gray-700'}`}>
                        {notification.titre}
                      </h3>
                      <p className="text-gray-600 mt-1">{notification.message}</p>
                      <p className="text-xs text-gray-500 mt-2">{formatDate(notification.created_at)}</p>
                    </div>
                  </div>
                  {!notification.read_at && (
                    <div className="w-3 h-3 bg-green-600 rounded-full"></div>
                  )}
                </div>
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  );
};

const AuthForm = ({ type }) => {
  const { login, register } = useAuth();
  const [formData, setFormData] = useState({
    email: '',
    password: '',
    name: '',
    password_confirmation: ''
  });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const handleChange = (e) => {
    setFormData(prev => ({
      ...prev,
      [e.target.name]: e.target.value
    }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    if (type === 'register' && formData.password !== formData.password_confirmation) {
      setError('Les mots de passe ne correspondent pas');
      setLoading(false);
      return;
    }

    const result = type === 'login' 
      ? await login(formData.email, formData.password)
      : await register(formData);

    if (!result.success) {
      setError(result.message);
    } else {
      window.location.hash = '#home';
    }
    setLoading(false);
  };

  return (
    <div className="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
      <h2 className="text-2xl font-bold text-center text-gray-800 mb-6">
        {type === 'login' ? 'Connexion' : 'Inscription'}
      </h2>
      {error && (
        <div className="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
          {error}
        </div>
      )}
      <form onSubmit={handleSubmit} className="space-y-4">
        {type === 'register' && (
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
            <input
              type="text"
              name="name"
              value={formData.name}
              onChange={handleChange}
              required
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
        )}
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Email *</label>
          <input
            type="email"
            name="email"
            value={formData.email}
            onChange={handleChange}
            required
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
          />
        </div>
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Mot de passe *</label>
          <input
            type="password"
            name="password"
            value={formData.password}
            onChange={handleChange}
            required
            minLength={8}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
          />
        </div>
        {type === 'register' && (
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe *</label>
            <input
              type="password"
              name="password_confirmation"
              value={formData.password_confirmation}
              onChange={handleChange}
              required
              minLength={8}
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            />
          </div>
        )}
        <button
          type="submit"
          disabled={loading}
          className="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {loading ? 'Chargement...' : (type === 'login' ? 'Se connecter' : 'S\'inscrire')}
        </button>
      </form>
      <div className="mt-4 text-center">
        {type === 'login' ? (
          <p className="text-sm text-gray-600">
            Pas encore de compte ?{' '}
            <a href="#register" className="text-green-600 hover:text-green-700 underline">
              S'inscrire
            </a>
          </p>
        ) : (
          <p className="text-sm text-gray-600">
            Déjà un compte ?{' '}
            <a href="#login" className="text-green-600 hover:text-green-700 underline">
              Se connecter
            </a>
          </p>
        )}
      </div>
    </div>
  );
};

const Footer = () => {
  return (
    <footer className="bg-gray-800 text-white py-8 mt-12">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 className="text-lg font-semibold mb-4">{import.meta.env.VITE_APP_NAME} 2024</h3>
            <p className="text-gray-300 text-sm">
              Application officielle pour faciliter votre pèlerinage et votre participation au Magal de Touba.
            </p>
          </div>
          <div>
            <h3 className="text-lg font-semibold mb-4">Liens utiles</h3>
            <ul className="space-y-2 text-sm text-gray-300">
              <li><a href="#horaires" className="hover:text-white">Horaires</a></li>
              <li><a href="#points" className="hover:text-white">Points d'intérêt</a></li>
              <li><a href="#register-pelerin" className="hover:text-white">Inscription</a></li>
              <li><a href="#contact" className="hover:text-white">Contact</a></li>
            </ul>
          </div>
          <div>
            <h3 className="text-lg font-semibold mb-4">Contact</h3>
            <div className="text-sm text-gray-300 space-y-2">
              <p>Email: info@magaltouba.sn</p>
              <p>Téléphone: +221 XX XXX XX XX</p>
              <p>Adresse: Touba, Sénégal</p>
            </div>
          </div>
        </div>
        <div className="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
          <p>&copy; 2024 {import.meta.env.VITE_APP_NAME}. Tous droits réservés.</p>
        </div>
      </div>
    </footer>
  );
};

const App = () => {
  const [currentPage, setCurrentPage] = useState('home');
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const { user, loading } = useAuth();

  useEffect(() => {
    const handleHashChange = () => {
      const hash = window.location.hash.slice(1) || 'home';
      setCurrentPage(hash);
      setSidebarOpen(false);
    };

    window.addEventListener('hashchange', handleHashChange);
    handleHashChange();

    return () => window.removeEventListener('hashchange', handleHashChange);
  }, []);

  const renderPage = () => {
    switch (currentPage) {
      case 'horaires':
        return <HorairesPage />;
      case 'points':
        return <PointsInteretPage />;
      case 'register-pelerin':
        return <PelerinForm />;
      case 'notifications':
        return user ? <NotificationsPage /> : <AuthForm type="login" />;
      case 'login':
        return !user ? <AuthForm type="login" /> : <HomePage />;
      case 'register':
        return !user ? <AuthForm type="register" /> : <HomePage />;
      default:
        return <HomePage />;
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50">
        <div className="text-center">
          <div className="animate-spin rounded-full h-16 w-16 border-b-2 border-green-600 mx-auto mb-4"></div>
          <p className="text-gray-600">Initialisation de l'application...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50 flex flex-col">
      <Header onMenuToggle={() => setSidebarOpen(!sidebarOpen)} />
      <div className="flex flex-1">
        <Navigation 
          isOpen={sidebarOpen} 
          onClose={() => setSidebarOpen(false)} 
        />
        <main className="flex-1 p-4 lg:p-6">
          <div className="max-w-6xl mx-auto">
            {renderPage()}
          </div>
        </main>
      </div>
      <Footer />
    </div>
  );
};

export default function MagalToubaApp() {
  return (
    <AuthProvider>
      <App />
    </AuthProvider>
  );
}