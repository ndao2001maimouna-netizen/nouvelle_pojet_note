<?php

class AnneeScolaire{
    private int $id;
    private int $annee;
    private ?array $Inscription;


    function __contruct(int $id, int $annee, array $Inscription){
        $this->id = $id; 
        $this->annee = $annee;
        $this->Inscription = $Inscription;        

    }

     public function getId(): int{
        return $this->id;
    }

    public function getAnnee(): int{
        return $this->annee;

    }
    
    
}

