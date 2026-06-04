1. La création du Coffre-Fort (private)phpprivate string $titulaire;
private float $solde; 
Utilisez le code avec précaution.Ce que ça fait : Le mot-clé private enferme $titulaire et $solde à double tour.Conséquence : Si plus bas dans le code vous écrivez $monCompte->solde = 200;, PHP va bloquer le programme et afficher une erreur fatale. 
Personne n'a le droit de toucher directement à cette variable depuis l'extérieur de la classe.
2. Le Guichet de vérification : Le "Setter" (setSolde)Puisque la variable $solde est fermée à clé, on crée une méthode public (accessible par tout le monde) pour la modifier proprement :<?php public function setSolde(float $nouveauSolde): void {
    if ($nouveauSolde >= 0) {
        $this->solde = $nouveauSolde; // Autorisé : on change la valeur
    } else {
        echo "Erreur : Le solde ne peut pas être négatif !\n"; // Refusé !
    }
}?>
Utilisez le code avec précaution.Ce que ça fait : C'est le vigile du coffre-fort.Comment ça marche : Quand vous donnez un montant, la condition if vérifie si le chiffre est positif ou égal à zéro. Si c'est vrai, la variable $this->solde est mise à jour. Si vous donnez un chiffre négatif, le code entre dans le else, affiche un message d'erreur, et ne touche pas à la variable. Le solde reste intact.
3. La Vitrine de lecture : Le "Getter" (getSolde)Comme $solde est privé, on ne peut pas non plus faire echo $monCompte->solde; pour voir ce qu'il y a dedans. On crée donc une méthode pour simplement regarder :phppublic function getSolde(): float {
    return $this->solde;
}
Utilisez le code avec précaution.Ce que ça fait : Cette méthode tend un miroir vers l'intérieur du coffre pour vous montrer la valeur de $solde, sans vous laisser la modifier.
4. L'utilisation concrètephp$monCompte = new CompteBancaire("Alex", 100.0);
Utilisez le code avec précaution.Ici, le compte d'Alex est créé avec 100.0 euros.php$monCompte->setSolde(-500.0);
Utilisez le code avec précaution.Vous tentez de mettre le compte à -500.0.Le code du Setter s'exécute. Il voit que -500 est inférieur à 0.Il affiche l'erreur à l'écran. Le solde à l'intérieur de la machine reste à 100.0.php$monCompte->setSolde(250.0);
Utilisez le code avec précaution.Vous tentez de mettre le compte à 250.0.Le Setter vérifie : 250 est bien supérieur à 0.La variable est modifiée. 
Le solde devient 250.0.phpecho $monCompte->getSolde();
Utilisez le code avec précaution.Le Getter va chercher la valeur actuelle en toute sécurité et l'affiche : 250.