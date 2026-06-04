<?php
class Etudiant
{
    public int $id;
    public string $nom;
    public string $prenom;
    public string $email;
    public string $matricule;
    public string $adresse;

    // public function hello(){
    //     echo"hello world ";
    // }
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
$etudiant1 = new Etudiant();
$etudiant1->id = 1;
$etudiant1->nom = "Gueye";
$etudiant1->prenom = "Sokhna Faty";

$etudiant1->email = "mamefat200@gmail.com";
$etudiant1->matricule = "MAT01";
$etudiant1->adresse = "Guediawaye";

//$etudiant2=new etudiant("Diagne","Ndeye 2","MAT02","Zac Mbao");
$etudiant2 = new Etudiant();
$etudiant2->id = 2;
$etudiant2->nom = "Diagne";
$etudiant2->prenom = "Ndeye Galass";
$etudiant2->email = "galass@gmail.com";
$etudiant2->matricule = "MAT02";
$etudiant2->adresse = "Zac Mbao";

$etudiant3 = new Etudiant();
$etudiant3->id = 3;
$etudiant3->nom = "Diouf";
$etudiant3->prenom = "Aminata";
$etudiant3->email = "amina@gmail.com";
$etudiant3->matricule = "MAT03";
$etudiant3->adresse = "Zac Mbao";

// $etudiant1->afficher();
// $etudiant3->afficher();
// $etudiant2->afficher();
$etudiants = [$etudiant1, $etudiant2, $etudiant3];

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
            if($etudiant->email===$email){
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
// $etudiant1=new etudiant("Gueye","Soxna 1","MAT01","Guediawaye");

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
