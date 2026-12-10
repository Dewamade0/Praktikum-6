<?php
$statement = $pdo->prepare("SELECT * FROM jenis WHERE tipe = :tipe");
$statement->execute(["tipe" => $_GET["tipe"] ?? ""]);
$hasil = $statement->fetchAll();