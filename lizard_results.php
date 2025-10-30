<?php

       while($find_rs=mysqli_fetch_assoc($find_query))

        {

            ?>

            <div class="results common">

            <?php

            // Image set up
            $image = $find_rs['Image'];
            $image_location = "images/".$image.".jpg";
            $lizard_name = $find_rs['Common_Name'];
            $lizard_scientific_name = $find_rs['Scientific_Name'];

            // More links set up
            $google_base = "https://www.google.com/search?q=";
            $google_search = str_replace('', '+', $lizard_name);
            $google_url = $google_base.$google_search;

            $wiki_base = "https://en.wikipedia.org/wiki/";
            $wiki_search = str_replace('', '_', $lizard_name);
            $wiki_url = $wiki_base.$wiki_search;

            // habitat and native region formatting
            $lizard_name_from_database = $find_rs['Common_Name'];
            $lizard_scientific_name = $find_rs['Scientific_Name'];


            ?>

                <img class="lizard-illustration" src="<?php echo $image_location?>"
                alt="<?php echo $lizard_name; ?>">

            <!-- Lizard name and Scientific name -->
             
            <!-- Lizard names -->
            <b>
                <?php echo $lizard_name; ?>
                (<?php echo $lizard_scientific_name; ?>)
            </b>

            <p>
                <?php echo $find_rs ['Description' ]; ?>
            </p>

            <p>
                For more information, you could try searching 
                <a href="<?php echo $google_url; ?>">google</a> or
                <a href="<?php echo $wiki_url; ?>">wikipedia</a>.
            </p>

        </div> <!-- / individual result box -->

        <br>

        <?php
            
        }   // end of while

?>