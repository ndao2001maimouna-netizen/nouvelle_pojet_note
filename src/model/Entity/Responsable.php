<?php

class Responsable{
    private int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $tel;
  

     
    function __construct(int $id, string $nom, string $prenom, string $tel,){
                $this->id = $id; 
                $this->nom = $nom;
                $this->prenom =$prenom;
                $this->tel = $tel;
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

     public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

     public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setTelephone(string $tel): void
    {
        $this->tel = $tel;
    }

    

}
