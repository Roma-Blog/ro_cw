<?php

function get_page_hero($ph_h1, $ph_type){
    ?>
    <section class="page-hero page-hero__type-<?php echo $ph_type; ?>">
        <div class="page-hero__sec-bg">
            <div class="page-hero__cont container">

                <?php 
                    echo '<h1>' . esc_html($ph_h1) . '</h1>';
                    breadcrumbs();
                ?>

            </div>
        </div>
    </section>
    <?php
}
