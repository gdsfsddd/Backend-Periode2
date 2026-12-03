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
    <h2>Controlestructuren</h2>
    
    <?php
    $getal = 12;

    if ($getal <12) {
        echo "<p>Het getal $getal is kleiner dan 12";
    } elseif ($getal > 12) {
        echo "<p> Het getal getal $getal is groter dan 12</p>";
    } else {
        echo "<p>Het getal is gelijk aan 12</p>";
    }

    $dagdeel = "ochtend"; // middag, avond, nacht, ochtend

    // Ik wens je een hele goede morgen, middag of nacht
 if ($dagdeel == 'ochtend') {
        echo "<p>Ik wens je een hele goede morgen.</p>";
    }elseif ($dagdeel == 'middag') {
        echo "<p>Ik wens je een hele goede middag</p>";
    }elseif ($dagdeel == 'avond') {
        echo "<p>Ik wens je een heel goede avond.</p>";
    }elseif ($dagdeel == 'nacht') {
        echo "<p>Ik wens je een goede nachtrust.</p>";
    }else {
        echo "<p>U heeft een verkeert dagdeel opgegeven. Probeer het opnieuw.</p>";
    }

    $userrole = 'moderator'; // klant

    switch ($userrole) {
        case 'admin':
            echo "<p>Welkom terug op de admin homepage!</p>";
            break;
            case 'klant':
                echo "<p>Welkom terug op de klant homepage</p>";
            default:
            echo "<p>Deze gebruikersrol is niet bekent in het systeem!</p>";
            break;
            case 'moderator':
                echo "Welkom op de moderator homepage!</p>";
                break;
                case 'hacker':
                echo "<p>Welkom op de hacker homepage!</p>";
                break;
                case 'superuser':
                echo "<p>Welkom terug op de superuser homepage</p>";
                break;

    }

    $diplomachecker = 'VMBO TL'; // VWO, HAVO, VMBO gemengd, VMBO Basis
    // Ik heb mijn VMBO TL diploma gehaald 

    $diplomachecker = 'VMBO TL';
    switch($diplomachecker){
        case 'VMBO TL':
        echo "<p>Je hebt je VMBO TL diploma gehaald</p>";
        break;
        case 'VWO':
        echo "<p>Je hebt je VWO diploma gehaald</p>";
        break;
        case 'HAVO':
            echo "<p>Je hebt je HAVO diploma gehaald</p>";
            break;
            case 'VMBO gemengd':
            echo "<p>Je hebt je VMBO gemengd diploma gehaald</p>";
            break;
            case 'VMBO Basis':
            echo "<p>Je hebt je VMBO Basis diploma gehaald</p>";
            break;
            default:
        
    }

                $boodschap = match($dag){
    'maandag' => '<p>de week is begonnen, het is maandag</P>',
    'dinsdag' => '<p>het is disndag</p>',
    'woensdag' => '<p>het is woendsfag</p>',
    'donderdag' => '<p>het is donderdag</p>',
    'vrijdag' => '<p> het is vrijdag</p>',
    'zaterdag' => '<p>het is zaterdag</p>',
    'zondag' => '<p>de week is afgelopen, het is zondag</p>',
    default => '<p>onbekende dag controleer je invoer</p>;',

 
};

echo $boodschap



    ?>
    
</body>
</html>