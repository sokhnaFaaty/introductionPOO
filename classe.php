<?php
class CompteBancaire {
    // 1. ATTRIBUTS (Variables de la classe)
    public string $titulaire;
    public float $solde;

    // 2. CONSTRUCTEUR (Méthode magique d'initialisation)
    public function __construct(string $nom, float $montantInitial) {
        $this->titulaire = $nom;
        $this->solde = $montantInitial;
    }

    // 3. MÉTHODES (Fonctions/Comportements de la classe)
    public function crediter(float $montant): void {
        $this->solde += $montant;
    }
}
