/**
 * COMPOSANT CARTE (CARD)
 * 
 * Ce composant est RÉUTILISABLE - on peut l'utiliser plusieurs fois avec des données différentes.
 * C'est le principe de base de React : créer des composants qu'on peut réutiliser partout.
 * 
 * Exemple d'utilisation :
 * <Card 
 *   title="Mon Titre" 
 *   description="Ma description" 
 *   icon="🎯"
 *   onButtonClick={() => console.log('Cliqué!')}
 * />
 */

import React from 'react'
import './Card.css'

// ========================================
// DÉFINITION DES PROPRIÉTÉS (PROPS)
// ========================================
// Les "props" sont les paramètres qu'on peut passer au composant
interface CardProps {
  title: string           // Titre de la carte (obligatoire)
  description: string     // Description du contenu (obligatoire)
  icon?: string          // Icône emoji (optionnel - le ? signifie optionnel)
  buttonText?: string    // Texte du bouton (optionnel, par défaut "Accéder")
  onButtonClick?: () => void  // Fonction appelée au clic du bouton (optionnel)
}

/**
 * Composant Card
 * @param props - Les propriétés passées au composant
 */
const Card: React.FC<CardProps> = ({ 
  title, 
  description, 
  icon = '📄',              // Valeur par défaut si aucune icône n'est fournie
  buttonText = 'Accéder',   // Valeur par défaut du bouton
  onButtonClick 
}) => {
  
  /**
   * Fonction qui gère le clic sur le bouton
   * Si une fonction onButtonClick a été fournie, on l'exécute
   */
  const handleClick = () => {
    if (onButtonClick) {
      onButtonClick()
    } else {
      // Comportement par défaut : afficher une alerte
      alert(`Vous avez cliqué sur : ${title}`)
    }
  }

  // ========================================
  // RENDU DU COMPOSANT (JSX)
  // ========================================
  return (
    <div className="card-component">
      {/* En-tête de la carte avec l'icône et le titre */}
      <div className="card-header">
        <span className="card-icon">{icon}</span>
        <h2 className="card-title">{title}</h2>
      </div>

      {/* Corps de la carte avec la description */}
      <p className="card-description">{description}</p>

      {/* Pied de la carte avec le bouton d'action */}
      <div className="card-footer">
        <button 
          className="card-button"
          onClick={handleClick}
        >
          {buttonText}
        </button>
      </div>
    </div>
  )
}

// Exporter le composant pour pouvoir l'utiliser ailleurs
export default Card
