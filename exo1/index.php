<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 1</title>
</head>

<body>

    <table id="table1" border="1">
        <thead>
            <th>Etudiant</th>
            <th>Note</th>
        </thead>

        <tbody>

            <?php
            // declaration d'un tableau associatif (slide 64)
            $notes_etudiants = [
                "JOHN" => 9,
                "BOB" => 15.5,
                "RAYANE" => 7,
                "ROSIE" => 13
            ];
            //declaration d'une fonction (slide 71)
            function estAdmis(float $note)
            {
                return $note > 10;
            }

            // boucle for each (slide 69) et conditions if (slide 67)
            foreach ($notes_etudiants as $nom => $note) {
                echo "<tr class=\"row\"> <td>" . $nom . "</td>";
                if (estAdmis($note) == true) {
                    echo "<td style=background-color:rgb(136,248,136)>" . $note . "</td></tr>";
                } else {
                    echo "<td style=background-color:rgb(251,173,173)>" . $note . "</td></tr>";
                }
            }
            ?>
        </tbody>


    </table>
</body>

</html>