<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>PHP basics</title>
    
</head>
<body>
    <h2>Datatypen in PHP</h2>
    
    <?php
    // Hieronder staat een string variabele
    $sport = 'wandelen';
    echo "<p>Mijn favoriete sport die ik altijd beoefen is: $sport <p/>";

    # Hieronder staat het integer-variabele
    $saldo = 1667;
    echo "het saldo van uw rekening is: $saldo"; 

    /* Hieronder staat een float-variabele */
    $gewicht = 30.5;
    echo "<p>De gouden ring weegt $gewicht gram</p>";
    
    /** Hieronder staat een boolean-variabele */
    $miljonair = false;
    if ($miljonair) {
    echo "<p>ik ben miljonair <p/>";
    } else {
        echo "<p>Ik ben nog geen miljonair<p/>";

    }
    
    // Hieronder staat een samengesteld datatype het
    // indexed-array
    $snoep =  [
    'Mars',      
    'Snicker',
    'Milky way',
    'Bounty',
    'Lion',
    'Kitkat',
    'Twix',
    'Galaxy'

    ];
echo "<p>===========================</p>";
    echo "<p>Op de eerste plaats in mijn snoeplijst staat $snoep[0]</p>";
    echo "<p>Op de laatste plaats in mijn snoeplijst staat $snoep[7]</p>";

    // Hier beginnen met je game array
    $games = [
        'Red Dead Redemption 2',
        'Sekiro Shadows Die Twice',
        'Rainbow Six Siege',
        'Elden Ring',
        'Batman Arkham Knight'
    ];

    echo "<h3>Mijn favoriete games</h3>";
    echo "<p>===========================</p>";
    echo "<p>1. $games[0]</p>";
    echo "<p>2. $games[1]</p>";
    echo "<p>3. $games[2]</p>";
    echo "<p>4. $games[3]</p>";
    echo "<p>5. $games[4]</p>";

   echo "<p>===========================</p>";
    // Dit is een associatief array
    $persoonsgegevens = [ 
        'voornaam' => 'Diwan',
        'achternaam' => 'Airmam',
        'straatnaam' => 'Wijnestijnlaan',
        'huisnummer' => 29,
        'woonplaats' => 'Utrecht',
        'postcode' => '3525AL'
    ];
    echo "<p>Mijn naam is: {$persoonsgegevens['voornaam']} {$persoonsgegevens['achternaam']}</p>";
    echo "<p>ik woon in: {$persoonsgegevens['straatnaam']} {$persoonsgegevens['huisnummer']}</p>";
    echo "<p>mijn woonplaats is: {$persoonsgegevens['woonplaats']}</p>";
    echo "<p>mijn postcode is: {$persoonsgegevens['postcode']}</p>";
    // Dit is ook een associatief array
    $autos =[
        'Bugatti veyron' => 456,
        'koenigseggAgera' => 447,
        'FiatDiablo' => 334,
        'SSCTuatara' => 474,
        'YangWangU9'=> 496,
    ];

    echo "<p>===========================</p>";
    echo "<p>Top 5 snelste sportauto's ter wereld,</p>";
    echo "<p>===========================</p>";
    echo "<p>1. Yangwang U9 => {$autos['YangWangU9']} km/u</p>";
    echo "<p>2. SSCTuatara => {$autos['SSCTuatara']}  km/u</p>";
    echo "<p>3. FiatDiablo => {$autos['FiatDiablo']}  km/u</p>";
    echo "<p>4. koenigseggAgera => {$autos['koenigseggAgera']} km/u</p>";
    echo "<p>5. Bugatti veyron => {$autos['Bugatti veyron']} km/u</p>";

      echo "<p>===========================</p>";
      echo "<p>Mijn favoriete sneakers</p>";
      echo "<p>===========================</p>";

    $sneakers = [
        'Nike' => 325,
        'Puma' => 413,
        'Asics' => 28,
        'Altara' => 128,
        'Adidas' => 245,
        'newbalance' => 445,
        'NorthFace' => 245,
        'Uncloud' => 345,
    ];

   echo "<p> Schoen 1: Adidas - {$sneakers['Adidas']} $</p>";
echo "<p> Schoen 2: Nike - {$sneakers['Nike']} $</p>";
echo "<p> Schoen 3: Puma - {$sneakers['Puma']} $</p>";
echo "<p> Schoen 4: Asics - {$sneakers['Asics']} $</p>";
echo "<p> Schoen 5: Altara - {$sneakers['Altara']} $</p>";
echo "<p> Schoen 6: Newbalance - {$sneakers['newbalance']} $</p>";
echo "<p> Schoen 7: NorthFace - {$sneakers['NorthFace']} $</p>";
echo "<p> Schoen 8: Uncloud - {$sneakers['Uncloud']} $</p>";


    
    

    



    


    ?>


</body>
</html>