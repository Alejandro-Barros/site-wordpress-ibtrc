<?php
/**
 * Fallback template — o conteúdo principal está em front-page.php
 */
get_header();

if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        the_content();
    endwhile;
else :
    echo '<div class="container" style="padding:120px 24px;"><p>Nenhum conteúdo encontrado.</p></div>';
endif;

get_footer();
