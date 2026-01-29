<?php
// Auteur: Wigmans
// Functie: eigen gemaakte functies

// Initialisatie

function nl(){
    echo "<br>";
}

function nls($aantal_regels){
    for($i=0;$i<$aantal_regels;$i++){
        echo "<br>";
    }   
}

function printMijnNaam(){
   echo "Mijn naam is: Wigmans";
   nl();
}

function connectDb(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bieren";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connected successfully";
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}


function getData($table){
    // connect database bieren
    $conn=connectDb();

    // SQL-querie opstellen
    $sql = "SELECT * FROM $table";

    // SQL querie naar de DB-server sturen
    $stmt = $conn->prepare($sql);

    // SQL queries uitvoeren
    $stmt->execute();

    // Haal alle rijen op
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $rows;


}



















/*

function nl() {
    echo "<br>";
} 

// Print aantal nieuwe regels
function nls($aantal_regels){
    for($i=0;$i<$aantal_regels;$i++){
        echo "<br>";
    }
}

function printMijnNaam(){
    echo "Mijn naam is: kjkjjhkkj";
    nl();
}
*/

?>