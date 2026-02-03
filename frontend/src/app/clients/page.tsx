/**
 * PAGE CLIENTS
 * 
 * Cette page permet de :
 * - Voir la liste de tous les clients
 * - Ajouter un nouveau client via un formulaire
 * - Les données sont envoyées au backend Laravel via l'API
 */

'use client'; // Indique que c'est un composant client (nécessaire pour les formulaires et état)

import { useState, useEffect } from 'react';
import './clients.css';

// URL de l'API backend
const API_URL = 'http://127.0.0.1:8000/api';

export default function ClientsPage() {
  // États pour gérer les données
  const [clients, setClients] = useState([]); // Liste des clients
  const [loading, setLoading] = useState(false); // Indicateur de chargement
  const [message, setMessage] = useState(''); // Messages de succès/erreur
  
  // État pour le formulaire
  const [formData, setFormData] = useState({
    nom: '',
    email: '',
    telephone: '',
    adresse: '',
    code_postal: '',
    ville: '',
    budget_annuel: '',
  });

  /**
   * FONCTION : Récupérer la liste des clients depuis l'API
   * Appelée au chargement de la page
   */
  const fetchClients = async () => {
    try {
      setLoading(true);
      const response = await fetch(`${API_URL}/clients`);
      const data = await response.json();
      
      if (data.success) {
        setClients(data.data);
      }
    } catch (error) {
      console.error('Erreur lors de la récupération des clients:', error);
      setMessage('❌ Erreur lors du chargement des clients');
    } finally {
      setLoading(false);
    }
  };

  /**
   * FONCTION : Gérer les changements dans le formulaire
   * Met à jour l'état formData à chaque frappe
   */
  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData({
      ...formData,
      [name]: value
    });
  };

  /**
   * FONCTION : Soumettre le formulaire pour créer un nouveau client
   * Envoie les données au backend via POST /api/clients
   */
  const handleSubmit = async (e) => {
    e.preventDefault(); // Empêche le rechargement de la page
    setLoading(true);
    setMessage('');

    try {
      // Envoyer la requête POST à l'API Laravel
      const response = await fetch(`${API_URL}/clients`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
      });

      const data = await response.json();

      if (data.success) {
        // Succès : afficher le message et réinitialiser le formulaire
        setMessage('✅ Client créé avec succès !');
        setFormData({
          nom: '',
          email: '',
          telephone: '',
          adresse: '',
          code_postal: '',
          ville: '',
          budget_annuel: '',
        });
        
        // Recharger la liste des clients
        fetchClients();
      } else {
        setMessage('❌ Erreur : ' + (data.message || 'Impossible de créer le client'));
      }
    } catch (error) {
      console.error('Erreur lors de la création du client:', error);
      setMessage('❌ Erreur de connexion au serveur');
    } finally {
      setLoading(false);
    }
  };

  /**
   * HOOK useEffect : Charger les clients au montage du composant
   * Équivalent de "componentDidMount" en React
   */
  useEffect(() => {
    fetchClients();
  }, []); // Le tableau vide [] signifie "exécuter une seule fois au montage"

  return (
    <div className="clients-container">
      <h1 className="page-title">📁 Gestion des Clients</h1>

      {/* MESSAGE DE FEEDBACK */}
      {message && (
        <div className={`message ${message.includes('✅') ? 'success' : 'error'}`}>
          {message}
        </div>
      )}

      {/* SECTION : FORMULAIRE D'AJOUT */}
      <div className="form-section">
        <h2>➕ Ajouter un nouveau client</h2>
        
        <form onSubmit={handleSubmit} className="client-form">
          {/* Ligne 1 : Nom et Email */}
          <div className="form-row">
            <div className="form-group">
              <label htmlFor="nom">Nom du client *</label>
              <input
                type="text"
                id="nom"
                name="nom"
                value={formData.nom}
                onChange={handleInputChange}
                required
                placeholder="Ex: Entreprise ABC"
              />
            </div>

            <div className="form-group">
              <label htmlFor="email">Email *</label>
              <input
                type="email"
                id="email"
                name="email"
                value={formData.email}
                onChange={handleInputChange}
                required
                placeholder="contact@entreprise.com"
              />
            </div>
          </div>

          {/* Ligne 2 : Téléphone et Budget */}
          <div className="form-row">
            <div className="form-group">
              <label htmlFor="telephone">Téléphone</label>
              <input
                type="tel"
                id="telephone"
                name="telephone"
                value={formData.telephone}
                onChange={handleInputChange}
                placeholder="0123456789"
              />
            </div>

            <div className="form-group">
              <label htmlFor="budget_annuel">Budget annuel (€) *</label>
              <input
                type="number"
                id="budget_annuel"
                name="budget_annuel"
                value={formData.budget_annuel}
                onChange={handleInputChange}
                required
                min="0"
                step="0.01"
                placeholder="50000"
              />
            </div>
          </div>

          {/* Ligne 3 : Adresse */}
          <div className="form-group">
            <label htmlFor="adresse">Adresse</label>
            <input
              type="text"
              id="adresse"
              name="adresse"
              value={formData.adresse}
              onChange={handleInputChange}
              placeholder="123 Rue Example"
            />
          </div>

          {/* Ligne 4 : Code postal et Ville */}
          <div className="form-row">
            <div className="form-group">
              <label htmlFor="code_postal">Code postal</label>
              <input
                type="text"
                id="code_postal"
                name="code_postal"
                value={formData.code_postal}
                onChange={handleInputChange}
                placeholder="75001"
              />
            </div>

            <div className="form-group">
              <label htmlFor="ville">Ville</label>
              <input
                type="text"
                id="ville"
                name="ville"
                value={formData.ville}
                onChange={handleInputChange}
                placeholder="Paris"
              />
            </div>
          </div>

          {/* Bouton de soumission */}
          <button type="submit" className="btn-submit" disabled={loading}>
            {loading ? '⏳ Création en cours...' : '✅ Créer le client'}
          </button>
        </form>
      </div>

      {/* SECTION : LISTE DES CLIENTS */}
      <div className="list-section">
        <h2>📋 Liste des clients ({clients.length})</h2>

        {loading && <p className="loading">⏳ Chargement...</p>}

        {!loading && clients.length === 0 && (
          <p className="no-data">Aucun client trouvé. Ajoutez-en un ci-dessus !</p>
        )}

        {!loading && clients.length > 0 && (
          <div className="clients-table">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nom</th>
                  <th>Email</th>
                  <th>Téléphone</th>
                  <th>Ville</th>
                  <th>Budget annuel</th>
                  <th>Budget utilisé</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody>
                {clients.map((client) => (
                  <tr key={client.id}>
                    <td>{client.id}</td>
                    <td><strong>{client.nom}</strong></td>
                    <td>{client.email}</td>
                    <td>{client.telephone || '-'}</td>
                    <td>{client.ville || '-'}</td>
                    <td>{parseFloat(client.budget_annuel).toLocaleString('fr-FR')} €</td>
                    <td>{parseFloat(client.budget_utilise).toLocaleString('fr-FR')} €</td>
                    <td>
                      <span className={`status status-${client.statut}`}>
                        {client.statut}
                      </span>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}
