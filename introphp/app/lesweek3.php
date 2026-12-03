<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Document</title>
</head>
<body>
    <h2>Loops in PHP</h2>

    <?php

    echo "<p>1</p>";
    echo "<p>2</p>";
    echo "<p>3</p>";
    echo "<p>4</p>";
    echo "<p>5</p>";

    echo "<hr>";

    //For-loop
    for ($i=1; $i<=10; $i=$i+1) {
        echo "<p>$i x 7 = " . $i * 7;"</p>";

    }

    echo "<hr>";
    # Deze for-loop zet sterretjes op het scherm 
    for ($i=1; $i<=5; $i++) {
        echo "<p>" . str_repeat("*", $i) . "</p>";
    }

    echo "<hr>";
    echo "<h3>foreach-loop</h3>";

    $dieren = ['paard', 
    'kat',
     'cavia', 
     'hond', 
     'geit', 
     'hamster',
     'wandelende tak',
     'konijn',
     'goudvis',
     'gerbil', ];

     echo "<h4>Top 10 populairste huisdieren</h4>";
     echo "<ol>";
     foreach($dieren as $dier) {
        echo "<li>$dier</li>";
     }
     echo "</ol>";

     // Maak een top 7 chocolade bar snoeplijst met een foreach-loop
     echo "<hr>";
     for ($i=1; $i<=5; $i++) {
        echo "<p>" . str_repeat("*", $i) . "</p>";
    }

    echo "<hr>";
    echo "<h3>foreach-loop</h3>";

    $bar = ['snicker', 
    'mars',
     'milky way', 
     'galaxy', 
     'twix', 
     'hersheys',
     'kitkat',
     'milka',
     'tony chocoloni',
     'bounty',
      ];

     echo "<h4>Top 10 beste chocolade repen</h4>";
     echo "<ol>";
     foreach($dieren as $dier) {
        echo "<li>$dier</li>";
     }
     echo "</ol>";

     $leeftijden = [
        'Siebe' => 32,
        'Nicole' => 23,
        'Bert' => 14,
        'Andre' => 67

     ];

     foreach ($leeftijden as $naam => $leeftijd) {
        echo "<p>Mijn naam is $naam en ik ben $leeftijd jaar oud</p>";
     }

     $voetbalclubs = [
        'Ajax' => 'Amsterdam',
        'Feyenoord' => 'Rotterdam',
        'Sparta' => 'Rotterdam',
        'Fc Utrecht' => 'Utrecht',
        'Cambuur' => 'Leeuwarden',
        'NEC' => 'Nijmegen',
        'NAC' => 'Breda'
     ];
     echo "<h2>Uit welke stad komt welke club?</h2>";
     foreach ($voetbalclubs as $club => $stad) {
        echo "<p>De voetbalclub $club komt uit de stad $stad</p>";
     }

     echo "<hr>";
     echo "<h6>While-loop</h6>";

     $teller = 1;
     while($teller < 10) {
        echo "<p>.$teller</p>";
        $teller++;
     }
    

     $dieren = ['paard', 
    'kat',
     'cavia', 
     'hond', 
     'geit', 
     'hamster',
     'wandelende tak',
     'konijn',
     'goudvis',
     'gerbil', ];
     
     // hr staat voor een horizontal rule en maakt een horizontale lijn op het scherm
echo "<hr>";

      $getal = 0;
      while($getal < 10) {
      echo "<p>$dieren[$getal]</p>";
      $getal++;
      }
      
      
echo "<hr>";
echo "<h3>De Do-While loop wordt minimaal 1 keer uitgevoerd</h3>";
$j = 0;
do {
   echo "<p>ik word altijd een keer afgebeeld op het scherm</p>";
   $j++;
}while ($j <=9);


$snacks = [
    'friet',
   'bamischijf',
   'frikandel',
   'kroket',
   'nasi',
   'berehap',
   'hamburger'
];

 echo "<hr>";
echo "<h3>Mijn favoriete snacks</h3>";
echo "++++++++++++++++";
      $teller =0;
      do {
       echo "<p>" .$teller + 1 . ". $snacks[$teller]</p>";
       if ($teller == 2) {
       // break;
       }
       $teller++;
      } while($teller < count($snacks));




?>
</body>
</html>