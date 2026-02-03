<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * NOYAU (KERNEL) DE L'APPLICATION SYMFONY
 * 
 * C'est le "cerveau" de votre application Symfony.
 * Il gère :
 * - Le chargement de la configuration
 * - L'enregistrement des bundles (modules)
 * - Le routing (correspondance URL → Contrôleur)
 * 
 * Vous n'avez généralement pas besoin de modifier ce fichier.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
