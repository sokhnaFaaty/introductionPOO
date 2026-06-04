<?php

// 1. Déclaration de la classe abstraite (Le modèle incomplet)
abstract class ModePaiement {
    public float $montant;

    // Une méthode normale (déjà codée, héritée normalement)
    public function definirMontant(float $somme): void {
        $this->montant = $somme;
    }

    // UNE MÉTHODE ABSTRAITE : Pas de corps { }, juste une signature !
    // Elle force les enfants à créer leur propre logique de traitement.
    abstract public function executerPaiement(): void;
}

// 2. Les classes enfants concrètes (Obligées d'implémenter la méthode)
class PaiementStripe extends ModePaiement {
    public function executerPaiement(): void {
        // Code spécifique à l'API Stripe
        echo "Connexion sécurisée à Stripe... Débit de " . $this->montant . "€ réussi.\n";
    }
}

class PaiementPayPal extends ModePaiement {
    public function executerPaiement(): void {
        // Code spécifique à l'API PayPal
        echo "Redirection vers PayPal... " . $this->montant . "€ transférés.\n";
    }
}

// --- UTILISATION ---

// $achat = new ModePaiement(); // ❌ INTERDIT ! PHP renvoie une erreur fatale.

$achatStripe = new PaiementStripe();
$achatStripe->definirMontant(49.90);
$achatStripe->executerPaiement(); //  Affiche : Connexion sécurisée à Stripe...
