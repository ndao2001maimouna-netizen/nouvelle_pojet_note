<?php 
class Etablissement{
    private int $id;
    private ?string $nomEtablissement; 

     function __contruct(int $id, string $nomEtablissement){
        $this->id = $id; 
        $this->nomEtablissement = $nomEtablissement;
              

    }

     public function getId(): int{
        return $this->id;
    }

    public function getNomEtablissement(): string {
        return $this->$nomEtablissement;

    }
}

