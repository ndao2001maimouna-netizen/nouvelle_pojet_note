<?php
class Classe{
     private int $id;
     private ?string $nomClasse; 
     private ?array $Inscription;

     function __construct(int $id, string $nomClasse,array $Inscription ){
          $this-> id = $id;
          $this->nomClasse = $nomClasse;
          $this->Inscription = $Inscription;

     }

      public function getId(): int{
        return $this->id;
    }
     
      public function getNomClasse(): string{
          return  $this->nomClasse ;
      }

      public function getInscription(): array {
         return $this->Inscription ;
      }
}





