<?php get_header();?>
<div class="content-area">
<main class="pt-8 lg:pt-14">
<?php
    if ( have_posts() ):
    while ( have_posts() ) : the_post();
?>
<div class="container-lg">
    <article>
    <h2><?php the_title();?></h2>
    <div><?php the_content();?></div>
    </article>
</div>
<?php
    endwhile;
    else:
?>
<p>Sorry, no posts matched your criteria.</p>
<?php endif; ?>
</main>
</div>
<?php get_footer();?>