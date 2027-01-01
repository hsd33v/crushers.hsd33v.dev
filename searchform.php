<?php $crushers_search_id = wp_unique_id( 'search-' ); ?>
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-wrap gap-2">
  <label class="sr-only" for="<?php echo esc_attr( $crushers_search_id ); ?>">Search</label>
  <input type="search" name="s" id="<?php echo esc_attr( $crushers_search_id ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search" required class="form-control w-52 sm:w-80 text-[#FF5C00]">
  <input type="hidden" name="post_type" value="product">
  <button type="submit" class="px-4 min-h-12 rounded-sm bg-[#FF5C00] hover:bg-[#fcff6c] font-medium text-zinc-900">search</button>
</form>
