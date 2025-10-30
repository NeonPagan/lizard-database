<body>

<div class="wrapper">

    <div class="banner common">

    <div class = "logo">
        <a href="index.php">
            <img src="images/lizard_database_logo.jpg" alt="Lizard logo">
        </a>
    </div>    <!-- / logo -->

        <h1>Lizard Database</h1>
    </div>     <!-- / banner -->

    <div class="nav common">

<!-- Show All Button -->
<a class="search-button" href="lizard_show_all.php">
<div class="button-link full button">
    <span class="button-text">Show All</span>
    <span class="button-emoji"><i class="fas fa-search fa-lg"></i></span>
</div>
</a>

<!-- Random Button -->
<a class="search-button" href="lizard_random.php">
<div class="button-link full-buttons">
    <span class="button-text">Random</span>
    <span class="button-emoji"><i class="fas fa-random fa-lg"></i></span>
</div>
</a>

<hr>

<!-- Keyword Area -->
<form method="post" action="lizard_keyword.php" enctype="multipart/form-data">
    <div class="search-container">
        
        <input class="search" type="text" name="keyword_search" required value="" placeholder="Keyword" >

        <button class="button-link" type="submit" name="keyword">
            <span class="small-mag"><i class="fas fa-search fa-lg"></i></span>
        </button>

    </div>  <!-- / search container -->

</form>

<!-- Topic Search --> 
<form class="search-form" method="post" action="lizard_topic.php" enctype="multipart/form-data">

    <div class="search-container">

    <?php

    $dropdown_sql = "SELECT DISTINCT `Native_Region` FROM `Lizard` ORDER BY `Lizard`.`Native_Region` ASC";
    $dropdown_query = mysqli_query($dbconnect, $dropdown_sql);

    ?>

    <!-- Topic Drop down goes here... -->
    <select name="topic" class="search" required>
        <option value="" disabled>Choose Region...</option>

        <?php

        while($dropdown_rs=mysqli_fetch_assoc($dropdown_query)) {
            ?>

            <option value="<?php echo $dropdown_rs['Native_Region'];?>">
                <?php echo $dropdown_rs['Native_Region'];?>
            </option>

            <?php
        }  // end of drop down while

        ?>
 
   </select>

    <button class="button-link" type="submit" name="topic_button">
        <span class="small-mag"><i class="fas fa-search fa-lg"></i></span>
    </button>
    
    </div>   <!-- / search div for topic box -->

</form>

<hr >


</div> <!-- / nav -->
