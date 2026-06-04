<?php

// Le Parent
class ClasseParente {
    public $proprietePartagee;
    
    public function methodePartagee() {
        // Code commun à tous les enfants
    }
}

// L'Enfant
class ClasseEnfant extends ClasseParente {
    // Cette classe possède DEUX méthodes :
    // 1. methodePartagee() (reçue de manière invisible du parent)
    
    // 2. Sa propre méthode unique :
    public function methodeUniqueAlEnfant() {
        // Code spécialisé
    }
}
