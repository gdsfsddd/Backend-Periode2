<?php
// Sluit de klassedefinitie in met require_once
 require_once 'Character.php';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="../img/favicon.ico">
    <title>Klassen en Objecten</title>
</head>
<body>

<h2>Klassen en Objecten</h2>

<?php



// Objecten aanmaken
$mario = new Character("Mario", 3, 10);
$peach = new Character("Peach", 8, 5);
$mario2 = new Character("Mario", 3, 5);
$zelda = new Character("Zelda", 8, 2);
$luigi = new Character("Luigi", 5, 2);
$yoshi = new Character("Yoshi", 9, 15);
$wario = new Character("Wario", 12, 5);

// Eerste output
echo "<p>" . $mario->beschrijf() . "</p>";
echo "<p>" . $peach->beschrijf() . "</p>";
echo "<p>" . $mario2->beschrijf() . "</p>";
echo "<p>" . $zelda->beschrijf() . "</p>";
echo "<p>" . $luigi->beschrijf() . "</p>";
echo "<p>" . $yoshi->beschrijf() . "</p>";
echo "<p>" . $wario->beschrijf() . "</p>";

echo "<hr>";

// Objecten in een array
$characters = [
    $mario2,
    $zelda,
    $luigi,
    $yoshi,
    $wario
];

// Foreach loop
foreach ($characters as $character) {
    echo "<p>" . $character->beschrijf() . "</p>";
}

?>

</body>
</html>
