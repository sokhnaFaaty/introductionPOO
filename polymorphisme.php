<?php

// 1. La classe parente (générique)
class Animal {
    public function faireDuBruit(): void {
        echo "L'animal émet un son.\n";
    }
}

// 2. Les classes enfants qui réécrivent la méthode (Redéfinition)
class Chien extends Animal {
    public function faireDuBruit(): void {
        echo "Wouf ! 🐕\n"; // Comportement propre au Chien
    }
}

class Chat extends Animal {
    public function faireDuBruit(): void {
        echo "Miaou ! 🐈\n"; // Comportement propre au Chat
    }
}

// --- UTILISATION DU POLYMORPHISME ---

// On crée une liste (un tableau) d'animaux différents
$animaux = [
    new Chien(),
    new Chat(),
    new Chien()
];

// On boucle sur la liste et on donne le MÊME ordre à tout le monde
foreach ($animaux as $animal) {
    $animal->faireDuBruit(); 
    // PHP est intelligent : il appelle la bonne méthode selon l'objet réel !
}

// Résultat affiché :
// Wouf ! 🐕
// Miaou ! 🐈
// Wouf ! 🐕



// Pourquoi est-ce utile ?Sans le polymorphisme, vous auriez dû écrire un code lourd avec plein de conditions, comme ceci :Si c'est un chien, fais aboyer().
// Si c'est un chat, fais miauler().Avec le polymorphisme, vous écrivez simplement faireDuBruit(). 
// Si demain vous ajoutez une classe Vache, vous n'avez pas besoin de modifier votre boucle principale, le code s'adapte tout seul !