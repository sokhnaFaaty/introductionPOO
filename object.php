<?php
// On reprend notre classe CompteBancaire du point précédent
class CompteBancaire {
    public string $titulaire;
    public float $solde;

    public function __construct(string $nom, float $montant) {
        $this->titulaire = $nom;
        $this->solde = $montant;
    }

    public function crediter(float $montant): void {
        $this->solde += $montant;
    }
}

// 1. INSTANCIATION : Création de deux objets distincts
$compteAlice = new CompteBancaire("Alice", 1000.0);
$compteBob = new CompteBancaire("Bob", 150.0);

// 2. UTILISATION DES MÉTHODES
$compteAlice->crediter(500.0); // Modifie uniquement le solde d'Alice

// 3. ACCÈS AUX ATTRIBUTS
echo $compteAlice->titulaire . " a " . $compteAlice->solde . "€.\n"; 
// Affiche : Alice a 1500€.

echo $compteBob->titulaire . " a " . $compteBob->solde . "€.\n"; 
// Affiche : Bob a 150€.


// Ce qu'il faut retenir 
// L'indépendance : Chaque objet a sa propre existence.
//  Modifier $compteAlice n'impacte jamais $compteBob.
//  Le mot-clé new : C'est le déclencheur qui appelle le constructeur en mémoire.
//  L'opérateur -> : C'est le moyen de pointer vers l'intérieur de l'objet depuis l'extérieur.