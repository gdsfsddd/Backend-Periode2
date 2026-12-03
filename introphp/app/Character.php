<?php
/**
 
op deze pagina staat de klasse(class) definitie van Character
Deze klasse heeft 3 eigenschappen (properties) namelijk;
naam
levens
munten
*/

#dit is een klasse oftewel een class in het Engels
// class Character {
//    public string $naam;
//    public int $levens;
//    public int $munten;

//    #een fuctie in een klasse heeft een aparte naam, namelijk
//    #een methode of in het Engels een method
//    public function gegevensCharacter()
//    {
//    return "<p>De character $this->naam heeft
//    $this->levens levens en
//     $this->munten munten</p>";
//    }
// }


class Character
{
    private $naam;
    private $levens;
    private $munten;

    public function __construct($naam = "", $levens = 0, $munten = 0)
    {
        $this->naam = $naam;
        $this->levens = $levens;
        $this->munten = $munten;
    }

    public function beschrijf()
    {
        return "De character " . $this->naam .
        " heeft " . $this->levens .
        " levens en " . $this->munten . " munten";
    }
}