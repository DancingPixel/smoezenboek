<?php
$sQuery = "SELECT * FROM pizza";
$oStmt = $conn->prepare($sQuery);
$oStmt->execute();
$pizzas = $oStmt->fetchAll(PDO::FETCH_ASSOC);

    while ($rij = $oStmt->fetch(PDO::FETCH_ASSOC)) {
                
                $voornaam = $rij['voornaam'];
                $achternaam = $rij['achternaam'];

                $pizzanaam = $rij['naam'];

        $bezorg = $rij['bezorg'];
        $plaats = $rij['plaats'];

        $besteld_op = $rij['besteld'];
        $tijd = $rij['tijd'];

        <td>$pizzanaam</td>
        <td>$voornaam $achternaam</td>
        <td>$bezorg, $plaats</td>
        <td>$besteld_op</td>
        <td>$tijd</td>
        </tr>";
    };
?>