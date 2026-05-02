<?php
include_once("sql_connect_2.php");
// SQL UPDATE Befehl
$sql = "UPDATE testable 
        SET name = 'Moritz' 
        WHERE name = 'Max Mustermann'";

// Update ausführen
if ($pdo->query($sql) === TRUE) {
    echo "User wurde erfolgreich umbenannt!";
} else {
    echo "Fehler: " . $pdo->error;
}
?>