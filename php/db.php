<?php

    $host = 'localhost';
    $dbname = 'bddgrp03colorslide';
    $username = 'root';
    $password = 'root';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=bddgrp03colorslide;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Connection error: " . $e->getMessage());
    }

    // Version pour l'herbergement
    
    // $host = '127.0.0.1';
    // $dbname = 'bddgrp03colorslide';
    // $username = 'webuser';
    // $password = 'oursdesmontagnes';

    // try {
    //     $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password); 
    //     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // } catch (PDOException $e) {
    //     die("Connection error: " . $e->getMessage());
    // }
?>


