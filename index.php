<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Seznam hostů</h1>

    <?php
    $pripojeni = new mysqli(
        "localhost",
        "root",
        "",
        "mojedatabaze"
    );

    $vysledek = $pripojeni->query("SELECT * FROM osoba");

$vysledek = $pripojeni->query("
SELECT * FROM osoba
");

while($radek = $vysledek->fetch_assoc()) {
    echo $radek["jmeno"];
    echo " ";
    echo $radek["prijmeni"];
    echo " ";
    echo $radek["vek"];
    echo "let";
    echo "<br>";

}

        echo "</table>";


    ?>
</div>

</body>
</html>