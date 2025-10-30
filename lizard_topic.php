<?php
    include("lizard_head.php");
    include("lizard_banner_nav.php");

    // check if the button was pressed
    if(isset($_POST['topic_button'])) {

        // retrieve search term
        $topic = $_REQUEST['topic'];

        $find_sql = "SELECT * FROM `Lizard` WHERE `Native_Region` LIKE '$topic' ORDER BY `Common_Name` ASC ";
         $find_query = mysqli_query($dbconnect, $find_sql);
         $count = mysqli_num_rows($find_query);

    }

    // if button was not pressed, go to index page
    else {
        header('Location : index.php');
    }


?>

    <div class="main common">

        <h2>Region Results (<?php echo $topic;?>) </h2>

        <?php

        if($count > 0) {

            include("lizard_results.php");

        } // have results if

        else { 

            ?>

        <div class="error">
            Sorry - there are no results for the region <?php echo $topic; ?>. Please try a different region

        </div>

            <?php

        } // end no results else 

        ?>



</div> <!-- / main -->

<?php
include("lizard_footer.php");

?>


    </div>  <!-- / main -->

