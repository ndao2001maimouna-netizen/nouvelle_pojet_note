<?php

class Inscription{
    private int $id; 
    private AnneeScolaire $anneScolaire_id;
    private Eleve $eleve_id;
    private Classe $classe_id ;
    private ?array $transfere;


    function __contruct(int $id, AnneeScolaire $anneScolaire_id, Eleve $eleve_id, Classe $classe_id, array $transfere){
         $this->id = $id; 
         $this->anneScolaire_id = $anneScolaire_id;
         $this->eleve_id = $eleve_id;
         $this->classe_id = $classe_id;
         $this->transfere = $transfere;

        
    }

     public function getId(): int{
        return $this->id;
    }

    public function getAnneeScolaire(): AnneeScolaire{
         return $this->anneScolaire_id;
    }
     
      public function getEleve_id(): Eleve{
         return  $this->eleve_id ;
    }

     public function getClasse_id(): Classe{
         return $this->classe_id;
    }

     
     
     
}

