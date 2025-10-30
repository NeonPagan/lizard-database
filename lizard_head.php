<!DOCTYPE html>
<html lang="en">

<?php

include("lizard_config.php");

// Connect to the database
$dbconnect = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

if (mysqli_connect_errno())
{
    echo "Connection failed:". mysqli_connect_error();
    exit;
}

?>

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lizard Database. "> 
    <meta name="keywords" content="lizard">
    <meta name="author" content="Ezra William Saal">

    <title>Lizard Database</title>

    <!-- Style sheets area -->
    <link rel="stylesheet" href="lizard_styles.css" >

        <!-- Icon for tabs / bookmarks -->
     <link rel="icon" type="image/png" href="favicon.ico">

         <!-- Fonts Links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&family=Open+Sans&display=swap" rel="stylesheet">

    <!-- Font Awesome Link (for search icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" >
     
</head>