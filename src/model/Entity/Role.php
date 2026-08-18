<?php

class Role{
    private int $id;
    private ?string  $nomRole;
   

    function __construct(int $id, string $nomRole, Utilisatteur $utilisateur){
          $this-> id = $id;
          $this->nomRole = $nomRole;
          $this->utilisateur = $utilisateur;

     }

      public function getId(): int{
        return $this->id;
    }
     
      public function getNomRole(): string{
          return   $this->nomRole;
      }

        public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomRole(string $nomRole): void
    {
        $this->nomRole = $nomRole;
    }
}





