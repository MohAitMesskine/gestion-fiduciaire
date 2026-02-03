/**
 * LAYOUT PRINCIPAL DE L'APPLICATION
 * 
 * Ce fichier définit la structure HTML de base qui entoure toutes les pages.
 * C'est ici qu'on définit :
 * - Les métadonnées (titre, description)
 * - Les balises HTML et body
 * - Les styles globaux
 */

import type { Metadata } from 'next'
import './globals.css'

// Métadonnées de l'application (apparaît dans l'onglet du navigateur et pour le SEO)
export const metadata: Metadata = {
  title: 'Gestion Fiduciaire - PFE',
  description: 'Application de gestion de budgétisation et capacity planning',
}

/**
 * RootLayout : Composant qui entoure toute l'application
 * @param children - Le contenu des pages qui sera inséré ici
 */
export default function RootLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <html lang="fr">
      {/* La balise body contient tout le contenu visible de l'application */}
      <body>
        {/* Header - Navigation principale */}
        <header className="header">
          <nav className="nav">
            <div className="logo">📊 Gestion Fiduciaire</div>
            <ul className="nav-links">
              <li><a href="/">Accueil</a></li>
              <li><a href="/clients">Clients</a></li>
              <li><a href="/planning">Planning</a></li>
              <li><a href="/rapports">Rapports</a></li>
            </ul>
          </nav>
        </header>

        {/* Le contenu des pages s'affiche ici */}
        {children}

        {/* Footer - Pied de page */}
        <footer className="footer">
          <p>© 2026 - Projet de Fin d'Études - Gestion Fiduciaire</p>
        </footer>
      </body>
    </html>
  )
}
