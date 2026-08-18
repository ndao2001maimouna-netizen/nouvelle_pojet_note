<?php

class Eleve{
    private int $id;
    private ?string $nom;
    private ?string $pronom;
    private ?string $matricule;
    private \Datetime $dateNaissance;
    private Responsable $responsable;
 
    function __construct(int $id, string $nom, string $pronom, string $matricule, Datetime $dateNaissance, Responsable $responsable){
         $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->matricule = $matricule;
         $this->dateNaissance = $dateNaissance;
         $this->responsable= $responsable;
       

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
        return $this->responsable;
        }



        public function setId(int $id): void
        {
            $this->id = $id;
        }

        public function setNom(string $nom): void
        {
            $this->nomcomplet = $nom;
        }

        public function setPrenom(string $prenom): void
        {
            $this->nomcomplet = $prenom;
        }

        public function setMatricule(string $matricule): void
        {
            $this->matricule = $matricule;
        }

        public function setDateNaissance(\DateTime $dateNaissance): void
        {
            $this->dateNaissance = $dateNaissance;
        }

        public function setResponsable(Responsable $responsable): void
        {
            $this->responsable = $responsable;
        }
}

