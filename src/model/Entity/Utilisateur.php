<?php

class Utilisatteur{
    private int $id;
    private ?string $nom;
    private ?string $pronom;
    private ?string $email;
    private array $Role;


    function __construct(int $id, string $nom, string $prenom, string $email, array $Role){
          $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->email = $email;
         $this->Role = $Role;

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

     public function getEmail():string{
       return $this->email;
    }
}














