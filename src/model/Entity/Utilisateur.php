<?php

class Utilisatteur{
    private int $id;
    private ?string $nom;
    private ?string $pronom;
    private ?string $email;
    private string $password;
    private Role $role;
   

    function __construct(int $id, string $nom, string $prenom, string $email, string $password, Role $role){
          $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->email = $email;
         $this->password = $password;
        $this->role = $role;
        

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
    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): Role
    {
        return $this->role;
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

    public function setpassword(string $password): void
    {
        $this->password = $password;
    }

    public function setRole(ROle $role): void
    {
        $this->role = $role;
    }
}














