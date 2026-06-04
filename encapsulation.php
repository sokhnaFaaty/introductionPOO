<?php
class CompteBancaire {
    // PHP 8+ : Propriétés directement typées et privées
    private string $titulaire;
    private float $solde;

    public function __construct(string $nom, float $montantInitial) {
        $this->titulaire = $nom;
        $this->setSolde($montantInitial);
    }

    // Uniquement un Getter pour le titulaire (Lecture seule !)
    public function getTitulaire(): string {
        return $this->titulaire;
    }

    public function getSolde(): float {
        return $this->solde;
    }

    public function setSolde(float $nouveauSolde): void {
        if ($nouveauSolde < 0) {
            // Meilleure pratique : Lever une exception plutôt qu'un echo
            throw new InvalidArgumentException("Erreur : Le solde ne peut pas être négatif !");
        }
        $this->solde = $nouveauSolde;
    }
}

// --- UTILISATION ---
try {
    $monCompte = new CompteBancaire("Alex", 100.0);
    $monCompte->setSolde(-500.0); // Va déclencher l'exception
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(); // Affiche proprement l'erreur
}
