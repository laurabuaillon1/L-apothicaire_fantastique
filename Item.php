<?php

//CLASS PARENT
abstract class Item{

    //PROPRIETE
    private string $nom;
    private int $prix;
    private string $image;
    private string $description;

    //ABSTRACT
    abstract function calculerTotal();


    //--------//
    //METHODES//
    //--------//


    //CONSTRUCTEURS
    public function __construct($nom, $prix, $image, $description)
    {
        $this->nom = $nom;
        $this->prix = $prix;
        $this->image = $image;
        $this->description = $description;
    }

    //METHODES
    public function getNom()
    {
        return $this->nom;
    }

    public function getPrix()
    {
        return $this->prix . "€";
    }

    public function getImage(){
        return $this->image;
    }

    public function getDescription(){
        return $this->description;
    }

}

//CLASS ENFANT

class Potion extends Item{
    public function calculerTotal()
    {
        return $this->getPrix();
    }
}

class Epee extends Item{
    public function calculerTotal()
    {
        return $this->getPrix();
    }
}

class Bouclier extends Item{
    public function calculerTotal()
    {
        return $this->getPrix();
    }
}




?>

