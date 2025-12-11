<?php
const HOST = 'localhost';
const PORT = '3306';
const DBNAME = 'projet4';
const USER = 'root';
const PASSWORD = '';
try
{
    $pdo = new PDO(sprintf('mysql:host=%s;dbname=%s;port=%s;charset=utf8',HOST,DBNAME,PORT),USER,PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
catch (Exception $e)
{
    die('Erreur de connexion a la base de données : ' . $e->getMessage());
}
?>