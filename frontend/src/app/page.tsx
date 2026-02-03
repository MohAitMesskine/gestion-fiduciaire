'use client';

/**
 * PAGE D'ACCUEIL DE L'APPLICATION (DASHBOARD)
 * 
 * Modifiée pour charger des données réelles depuis le backend Laravel.
 */

import React, { useEffect, useState } from 'react';
import './globals.css';
import Link from "next/link";
import { dashboardService, authService } from '../services/api';

// Interface pour les statistiques
interface DashboardStats {
  clients_count: number;
  dossiers_count: number;
  dossiers_en_cours: number;
  collaborateurs_count: number;
  taches_a_faire: number;
  prochains_livrables: { id: number; titre: string; date_fin: string }[];
}

export default function HomePage() {
  const [stats, setStats] = useState<DashboardStats | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [user, setUser] = useState<any>(null);

  useEffect(() => {
    // Charger les statistiques au montage du composant
    const fetchData = async () => {
      try {
        // 1. Charger les stats
        const statsResult = await dashboardService.getStats();
        if (statsResult.success) {
          setStats(statsResult.data);
        } else {
          setError("Impossible de charger les données");
        }

        // 2. Vérifier l'authentification
        if (authService.isAuthenticated()) {
          const userResult = await authService.getUser();
          if (userResult.success) {
            setUser(userResult.data);
          }
        }
      } catch (err) {
        console.error(err);
        setError("Erreur de connexion au serveur (Le backend est-il lancé ?)");
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);

  const handleLogout = async () => {
    try {
      await authService.logout();
      setUser(null);
      // Optionnel : rediriger ou rafraîchir
    } catch (error) {
      console.error("Erreur déconnexion", error);
    }
  };

  return (
    <main className="container" style={{ position: 'relative' }}>

      {/* Barre de connexion */}
      <div style={{ position: 'absolute', top: '10px', right: '10px', zIndex: 100 }}>
        {user ? (
          <div style={{ display: 'flex', alignItems: 'center', gap: '10px', background: 'white', padding: '10px', borderRadius: '8px', boxShadow: '0 2px 5px rgba(0,0,0,0.1)' }}>
            <span>👤 {user.name}</span>
            <button
              onClick={handleLogout}
              style={{ padding: '5px 10px', background: '#ff4444', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' }}
            >
              Déconnexion
            </button>
          </div>
        ) : (
          <Link href="/login">
            <button className="btn-primary" style={{ padding: '8px 16px' }}>
              🔐 Se connecter
            </button>
          </Link>
        )}
      </div>

      {/* Titre principal de l'application */}
      <h1 className="title">
        🏢 Plateforme de Gestion Fiduciaire
      </h1>

      {/* Sous-titre avec description */}
      <p className="subtitle">
        {loading
          ? "Chargement des données en cours..."
          : error
            ? "⚠️ " + error
            : "Tableau de bord de gestion des dossiers clients"}
      </p>

      {/* Cartes de fonctionnalités principales */}
      <div className="cards-grid">

        {/* CARTE 1 : Gestion des dossiers clients */}
        <div className="card">
          <h2>📁 Dossiers & Clients</h2>
          {stats ? (
            <div className="stats-preview">
              <p><strong>{stats.clients_count}</strong> Clients enregistrés</p>
              <p><strong>{stats.dossiers_count}</strong> Dossiers total ({stats.dossiers_en_cours} en cours)</p>
            </div>
          ) : (
            <p>Gérez les budgets et informations de vos clients.</p>
          )}
          <Link href="/clients">
            <button className="btn-primary">
              Gérer les Clients
            </button>
          </Link>
        </div>

        {/* CARTE 2 : Capacity Planning */}
        <div className="card">
          <h2>📊 Collaborateurs</h2>
          {stats ? (
            <div className="stats-preview">
              <p><strong>{stats.collaborateurs_count}</strong> Collaborateurs</p>
              <p><strong>{stats.taches_a_faire}</strong> Tâches à faire</p>
            </div>
          ) : (
            <p>Suivez et planifiez les capacités en temps réel.</p>
          )}
          <button className="btn-primary">
            Planning Équipe
          </button>
        </div>

        {/* CARTE 3 : Prochains Livrables */}
        <div className="card">
          <h2>📅 Prochains Livrables</h2>
          {stats && stats.prochains_livrables.length > 0 ? (
            <ul className="livrables-list">
              {stats.prochains_livrables.map((dossier) => (
                <li key={dossier.id} style={{ marginBottom: '5px', fontSize: '0.9em' }}>
                  • {dossier.titre} <br />
                  <span style={{ color: '#666', fontSize: '0.8em' }}>
                    Pour le {new Date(dossier.date_fin).toLocaleDateString()}
                  </span>
                </li>
              ))}
            </ul>
          ) : (
            <p>Aucun livrable urgent détecté.</p>
          )}
          <button className="btn-primary" style={{ marginTop: '10px' }}>
            Voir le calendrier
          </button>
        </div>

        {/* CARTE 4 : Configuration */}
        <div className="card">
          <h2>⚙️ Système</h2>
          <p>
            État du système :
            <span style={{
              color: error ? 'red' : 'green',
              fontWeight: 'bold',
              marginLeft: '5px'
            }}>
              {error ? 'Déconnecté 🔴' : 'Connecté 🟢'}
            </span>
          </p>
          <button className="btn-primary">
            Paramètres
          </button>
        </div>

      </div>

      {/* Section d'information sur le projet */}
      <div className="info-section">
        <h3>📝 À propos du projet</h3>
        <p>
          Ce projet utilise les technologies modernes : <strong>NextJS</strong>, <strong>React</strong>, et <strong>Laravel 12</strong>.
        </p>
      </div>
    </main>
  );
}
