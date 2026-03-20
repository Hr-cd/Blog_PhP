<?php
$db = mysqli_connect('localhost', 'root', '', 'DB_NAME_HERE') or die("Database is not connected !");

session_start();

function isUserLoggedIn(): bool
{
    // Check if the 'loggedin' session variable is set and true
    return isset($_SESSION['isUserLoggedIn']) && $_SESSION['isUserLoggedIn'] === true;
}

function isAdmin()
{
    return isset($_SESSION['isUserLoggedIn']) && $_SESSION['isAdmin'] === 1;
}

?>