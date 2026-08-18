<?php

class Inscription{
    private int $id; 
    private AnneeScolaire $anneScolaire;
    private Eleve $eleve;
    private Classe $classe;
    private Utilisatteur $utilisateur;
  
    


    function __contruct(int $id, AnneeScolaire $anneScolaire, Eleve $eleve, Classe $classe, Utilisatteur $utilisateur){
         $this->id = $id; 
         $this->anneScolaire = $anneScolaire;
         $this->eleve = $eleve;
         $this->classe = $classe;
         $this->utilisateur= $utilisateur;

        
    }

     public function getId(): int{
        return $this->id;
    }

    public function getAnneeScolaire(): AnneeScolaire{
         return $this->anneScolaire;
    }
     
      public function getEleve(): Eleve{
         return  $this->eleve;
    }

     public function getClasse(): Classe{
         return $this->classe;
    }

      public function getUtilisatteur(): Utilisatteur{
         return $this->utilisatteur;
    }
 
      public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAnnescolaire(Annescolaire $annescolaire): void
    {
        $this->annescolaire = $annescolaire;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    
}

