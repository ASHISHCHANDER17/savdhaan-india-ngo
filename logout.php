<?php
session_start(); // Pehle current session ko pakdo

// Session ke andar jo bhi data hai (jaise user ka naam) use delete karo
session_unset(); 

// Phir pure session ko hamesha ke liye destroy kar do
session_destroy(); 

// User ko wapas login page par bhej do
header("Location: login.html");
exit();
?>