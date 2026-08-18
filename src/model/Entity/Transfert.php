<?php
class transfere{
    private int $id;
    private string $ecoleEntrant;
    private string $ecoleSortant ;
    private Inscription $inscription_id;

    function __contruct(int $id, string $ecoleEntrant, string $ecoleSortant,  Inscription $inscription_id){
         $this->id = $id;
         $this->ecoleEntrant = $ecoleEntrant;
         $this->ecoleSortant = $ecoleSortant;
         $this->inscription_id = $inscription_id;

    }

     public function getId(): int{
        return $this->id;
    }

     public function getEcoleEntrant(): string{
        return $this->ecoleEntrant;
    }

     public function getEcoleSortrant(): string{
        return $this->ecoleSortant;
    }

    public function getInscription (): Inscription {
        return $this->inscription_id;
    }

}















