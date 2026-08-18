<?php
class Classe{
     private int $id;
     private ?string $nomClasse; 
      private Etablissement $etablissement;


     function __construct(int $id, string $nomClasse,  Etablissement $etablissement){
          $this-> id = $id;
          $this->nomClasse = $nomClasse;
      

     }

      public function getId(): int{
        return $this->id;
    }
     
      public function getNomClasse(): string{
          return  $this->nomClasse ;
      }

      public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }


    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomClasse(string $nom): void
    {
        $this->nomClasse = $nomClasse;
    }

    public function setEtablissement(Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }

      
}





