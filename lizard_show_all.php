<?php
    include("lizard_head.php");
    include("lizard_banner_nav.php");

    $find_sql = "SELECT * FROM `Lizard`";
    $find_query = mysqli_query($dbconnect, $find_sql);


?>

    <div class="main common">

        <h2>All Data</h2>

        <?php

        include("lizard_results.php");

        ?>


    </div>  <!-- / main -->

