<?php
    include("lizard_head.php");
    include("lizard_banner_nav.php");

    $find_sql = "SELECT * 
    FROM (
        SELECT * FROM `Lizard` 
        ORDER BY RAND() 
        LIMIT 5
    ) AS random_lizards
    ORDER BY  `Common_Name`  ASC;
    ";

    $find_query = mysqli_query($dbconnect, $find_sql);

?>

    <div class="main common">

        <h2>Five Random Lizards</h2>

        <?php

        include("lizard_results.php");
     
        ?>

</div> <!-- / main -->

<?php
include("lizard_footer.php");

?>