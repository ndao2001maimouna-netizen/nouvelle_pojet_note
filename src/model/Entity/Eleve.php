<?php

class Eleve{
    private int $id;
    private ?string $nom;
    private ?string $pronom;
    private ?string $matricule;
    private Datetime $dateNaissance;
    private Responsable $responsable_id ;
    private ?array $Inscription;

    function __construct(int $id, string $nom, string $pronom, string $matricule, Datetime $dateNaissance, Responsable $responsable_id,array $Inscription){
         $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->matricule = $matricule;
         $this->dateNaissance = $dateNaissance;
         $this->responsable_id = $responsable_id;
         $this->Inscription = $Inscription;

    }
    
    public function getId():int{
        return $this->id;
    }
    
    public function getNom():string{
       return $this->nom;
    }
     public function getPrenom():string{
       return $this->prenom;
    }
    
     public function getMatricule():string{
      return $this->matricule = $matricule;
    }
    
     public function getDateNaissance(): Datetime{
      return $this->dateNaissance;
    }
   
      public function getResponsable():Responsable{
      return $this->responsable_id ;
    }

}

