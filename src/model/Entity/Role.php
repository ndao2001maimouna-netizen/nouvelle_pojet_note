<?php

class Role{
    private int $id;
    private ?string  $nomRole;
    private Utilisatteur $utilisateur_id;

    function __construct(int $id, string $nomRole, Utilisatteur $utilisateur_id){
          $this-> id = $id;
          $this->nomRole = $nomRole;
          $this->utilisateur_id = $utilisateur_id;

     }

      public function getId(): int{
        return $this->id;
    }
     
      public function getNomRole(): string{
          return   $this->nomRole;
      }

      public function getUtilisatteur():  Utilisatteur {
          return $this->utilisateur_id ;
      }
}





