<?php
// App system load karne ke liye zaruri core files include ho rahi hain
require "./core/App.php";
require "./core/Controller.php";
require "./core/Database.php";

// Yahan new App object bante hi pura routing system chal jata hai
$app = new App();
?>