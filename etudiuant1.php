<?php
class Etudiant
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $matricule;
    private string $adresse;

    // public function hello(){
    //     echo"hello world ";
    // }
     // --- CONSTRUCTEUR ---
// public function __construct(int $id = 0, string $nom = "", string $prenom = "", string $email = "", string $matricule = "", string $adresse = "") {
//         $this->id = $id;
//         $this->nom = $nom;
//         $this->prenom = $prenom;
//         $this->email = $email;
//         $this->matricule = $matricule;
//         $this->adresse = $adresse;
//     }

    // --- GETTERS ---
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getEmail(): string { return $this->email; }
    public function getMatricule(): string { return $this->matricule; }
    public function getAdresse(): string { return $this->adresse; }

    // --- SETTERS ---
    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setMatricule(string $matricule): void { $this->matricule = $matricule; }
    public function setAdresse(string $adresse): void { $this->adresse = $adresse; }

    public function afficher()
    {
        echo "=============================\n";
        echo "Id:" . $this->id . "\n";
        echo "Nom :" . $this->nom . "\n";
        echo "Prenom :" . $this->prenom . "\n";
        echo "Email:" . $this->email . "\n";
        echo "Matricule :" . $this->matricule . "\n";
        echo "Adresse :" . $this->adresse . "\n";
        echo "=============================\n";
    }
}
function menu()
{
    echo "=============================\n";
    echo "1: Ajouter un etudiant\n";
    echo "2: Afficher tous les etudiants\n";
    echo "3: Rechercher par mail\n";
    echo "4: Modifier un etudiant\n";
    echo "5: Supprimer un etudiant\n";
    echo "6: Quitter\n";
}
function saisiEtudiant($etudiants)
{
    echo "--- Saisie du nouvel etudiant ---\n";
    $nouvelEtudiant = new Etudiant();
    $nouvelEtudiant->id = count($etudiants) + 1;
    $nouvelEtudiant->nom = readline("Entrez le nom : ");
    $nouvelEtudiant->prenom = readline("Entrez le prenom : ");
    $nouvelEtudiant->email = readline("Entrez l'email : ");
    $nouvelEtudiant->matricule = readline("Entrez le matricule : ");
    $nouvelEtudiant->adresse = readline("Entrez l'adresse : ");

    return $nouvelEtudiant;
}
function ajouterEtudiant(&$etudiants, $nouvelEtudiant)
{
    array_push($etudiants, $nouvelEtudiant);
    echo "Etudiant ajouter avec succes";
}
function afficherAllEtudiants($etudiants)
{
    if (empty($etudiants)) {
        echo "Aucun etudiant enregistre\n";
        return;
    } else {
        foreach ($etudiants as $etudiant) {
            $etudiant->afficher();
        }
    }
}

// function rechercherEtudiantParEmail($etudiants){
//     $email = readline("Entrez l'email à rechercher : ");
//     foreach ($etudiants as $etudiant) {
//         if (strcasecmp($etudiant->email, $email) === 0) {
//             echo " Etudiant trouve\n";
//             $etudiant->afficher();
//             return $etudiant;
//         }
//     }
//     echo "Aucun etudiant trouve avec l'email : $email\n";
//     return null;

// }
function rechercherEtudiantParEmail($etudiants){
    $email = readline("Entrez l'email à rechercher : ");
        foreach ($etudiants as $etudiant) {
            if($etudiant->email==$email){
                echo"Etudiant trouve \n";
                $etudiant->afficher();
                return $etudiant;
            }
        }
        echo "Aucun etudiant trouve avec l'email : $email\n";
}
function supprimerEtudiant($etudiants){
$email = readline("Entrez l'email de l'etudiant à supprimer : ");
    foreach ($etudiants as $cle => $etudiant) {
        if (strcasecmp($etudiant->email, $email) === 0) {
            unset($etudiants[$cle]);
            $etudiants = array_values($etudiants); // Réindexe le tableau
            echo "Etudiant supprime avec succes.\n";
            return;
        }
    }
    echo "Aucun etudiant trouve avec cet email.\n";

}
function modifierEtudiant($etudiants){
        $email = readline("Entrez l'email de l'etudiant à modifier : ");
    foreach ($etudiants as $etudiant) {
        if (strcasecmp($etudiant->email, $email) === 0) {
            echo "--- Modification de l'etudiant ---\n";
            $etudiant->nom = readline("Nouveau nom [" . $etudiant->nom . "] : ") ?: $etudiant->nom;
            $etudiant->prenom = readline("Nouveau prenom [" . $etudiant->prenom . "] : ") ?: $etudiant->prenom;
            $etudiant->matricule = readline("Nouveau matricule [" . $etudiant->matricule . "] : ") ?: $etudiant->matricule;
            $etudiant->adresse = readline("Nouvelle adresse [" . $etudiant->adresse . "] : ") ?: $etudiant->adresse;
            echo "Etudiant modifie avec succes.\n";
            return;
        }
    }
    echo "Aucun etudiant trouve avec cet email.\n";


}
// Initialisation des données avec le constructeur public
$etudiants = [
    new Etudiant(1, "Gueye", "Sokhna Faty", "mamefat200@gmail.com", "MAT01", "Guediawaye"),
    new Etudiant(2, "Diagne", "Ndeye Galass", "galass@gmail.com", "MAT02", "Zac Mbao"),
    new Etudiant(3, "Diouf", "Aminata", "amina@gmail.com", "MAT03", "Zac Mbao")
];

// $etudiant1->afficher();
// $etudiant3->afficher();
// $etudiant2->afficher();
$etudiants = [$etudiant1, $etudiant2, $etudiant3];

do {
    menu();
    $choix = readline("Veuillez entrez votre choix :");
    switch ($choix) {
        case 1:
            $unEtudiant = saisiEtudiant($etudiants);
            ajouterEtudiant($etudiants, $unEtudiant);
            break;
        case 2:
            afficherAllEtudiants($etudiants);
            break;
            case 3:
            rechercherEtudiantParEmail($etudiants);
            break;
            case 4:
            modifierEtudiant($etudiants);
            break;
            case 5:
            supprimerEtudiant($etudiants);
            break;
    }
} while ($choix != 6);


// xplications des changements clés
// Le Concept de Private (Encapsulation) : Rendre un attribut private signifie qu'il est invisible et inaccessible depuis l'extérieur des accolades { } de la classe Etudiant.
// Les Getters (getNom(), getEmail()) : Ce sont des fonctions publiques créées à l'intérieur de la classe pour permettre aux fonctions externes (comme la recherche) de lire la valeur d'un attribut privé.
// Les Setters (setNom(), setEmail()) : Ce sont des fonctions publiques qui permettent de modifier en toute sécurité la valeur d'un attribut privé depuis l'extérieur. Ils permettent aussi de vérifier si la donnée entrée est correcte avant de la sauvegarder.
// Le Constructeur (__construct) : Il permet de créer et de remplir directement un objet Etudiant en une seule ligne (new Etudiant(...)), évitant ainsi de répéter les étapes d'affectation manuelle.

