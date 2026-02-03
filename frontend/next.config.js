/** @type {import('next').NextConfig} */
const nextConfig = {
  // Configuration pour NextJS

  // Activer le mode strict de React pour détecter les problèmes potentiels
  reactStrictMode: true,

  // Optimisation des images NextJS
  images: {
    domains: [], // Ajouter ici les domaines d'images externes si nécessaire
  },

  // Variables d'environnement disponibles côté client
  env: {
    NEXT_PUBLIC_API_URL: process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api',
  },
}

module.exports = nextConfig
