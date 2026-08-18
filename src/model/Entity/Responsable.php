<?php

class Responsable{
    private int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $tel;
    private ?array $Eleve;

     
    function __construct(int $id, string $nom, string $prenom, string $tel, array $Eleve){
                $this->id = $id; 
                $this->nom = $nom;
                $this->prenom =$prenom;
                $this->tel = $tel;
                $this->Eleve = $Eleve;
    } 
    
    public function getId(): int{
        return $this->id;
    }

    public function getNom():string{
       return $this->nom;
    }
     public function getPrenom():string{
        return $this->prenom;
    }

    public function getTel():string{
        return $this->tel;
    }

    

}
