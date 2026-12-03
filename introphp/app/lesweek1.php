<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/style.css">
    <title>Document</title>
</head>
<body>
    
   <h1><u>Tekst en commentaar op het scherm zetten met php</u></h1>

    <?php
    
   // Met echo kun je iets op het browserscherm zetten
    /*
     hieronder zie je drie variablen 
    */
     # dit kan je niet zien in de browser
     /**
      * dit is 1 van de manieren hoe je commentaar typed
      */
    
 
echo "<p>Diwan</p>";

$voornaam = "Diwan";
$achternaam = "Airmam";
$leeftijd = "16 en ik heb schoenmaat 41";
$adres = "Wijnestijnlaan 29 in Utrecht";


echo "<p>Mijn naam is: $voornaam $achternaam</p>";
echo "<p>Mijn leeftijd is: $leeftijd</p>";
echo "<p>ik woon in de: $adres</p>";

    ?>
</body>
</html>