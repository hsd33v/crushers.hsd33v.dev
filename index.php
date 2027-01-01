<?php get_header(); ?>
<div class="content-area">
  <main class="px-2 lg:px-9 pt-8 lg:pt-14 pb-8">
    <h1>
      <?php
      if ( is_search() ) {
        printf( esc_html__( 'Search results: %s', 'crushers' ), esc_html( get_search_query() ) );
      } elseif ( is_archive() ) {
        the_archive_title();
      } else {
        esc_html_e( 'Latest', 'crushers' );
      }
      ?>
    </h1>
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article>
          <h2 class="text-2xl"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
        </article>
      <?php endwhile; ?>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p class="py-4"><?php esc_html_e( 'Nothing found.', 'crushers' ); ?></p>
      <?php get_search_form(); ?>
    <?php endif; ?>
  </main>
</div>
<?php get_footer(); ?>
