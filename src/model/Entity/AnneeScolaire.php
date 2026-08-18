<?php

class AnneeScolaire{
    private int $id;
    private int $annee;
    private int $estactif;


    function __contruct(int $id, int $annee, int $estactif){
        $this->id = $id; 
        $this->annee = $annee;
        $this->estactif = $estactif;        

    }

     public function getId(): int{
        return $this->id;
    }

    public function getAnnee(): int{
        return $this->annee;

    }

    public function getEstactif(): int{
        return $this->estactif;

    }
    
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAnnee(string $annee): void
    {
        $this->annee = $annee;
    }

    public function setEstActif(int $estActif): void
    {
        $this->estActif = $estActif;
    }
    
}

