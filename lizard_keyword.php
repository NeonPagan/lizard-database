<?php
    include("lizard_head.php");
    include("lizard_banner_nav.php");

    // check if the button was pressed
    if(isset($_POST['keyword'])) {

        // retrieve search term
        $keyword = $_REQUEST['keyword_search'];

        $find_sql = "SELECT * FROM `Lizard` WHERE `Common_Name` LIKE '%$keyword%' ORDER BY `Common_Name` ASC ";
         $find_query = mysqli_query($dbconnect, $find_sql);
         $count = mysqli_num_rows($find_query);

    }

    // if button was not pressed, go to index page
    else {
        header('Location : index.php');
    }


?>

    <div class="main common">

        <h2>Keyword Results (<?php echo $keyword;?>) </h2>

        <?php

        if($count > 0) {

            include("lizard_results.php");

        } // have results if

        else { 

            ?>

        <div class="error">
            Sorry - there are no results for the keyword <?php echo $keyword; ?>. Please try a different search term

        </div>

            <?php

        } // end no results else 

        ?>



</div> <!-- / main -->

<?php
include("lizard_footer.php");

?>


    </div>  <!-- / main -->

