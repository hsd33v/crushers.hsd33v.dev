<footer id="colophon" class="site-footer" role="contentinfo">
  <section>
    <div class="grid content-between w-full min-h-dvh bg-zinc-900 pb-14 lg:pb-0">

      <!-- Lista de correo -->
      <div class="grid grid-rows-1 pb-9">
        <div class="grid grid-cols-1">
          <div class="ps-4 md:ps-9 pt-6 pb-3">
            <p>Join the mailing list <br> for the latest <br> DOWNHILL HSX updates</p>
          </div>
        </div>
      </div>

      <!-- Formulario -->
      <div class="grid grid-rows-1">
        <div class="grid grid-cols-1 xl:grid-cols-2">
          <div class="m-2">
            <div class="ps-3 md:ps-9">
              <?php crushers_form_notice( 'newsletter' ); ?>
              <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                <input type="hidden" name="action" value="crushers_newsletter">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="lg:flex">
                  <label class="sr-only" for="mail">Email</label>
                  <input type="email" name="email" required class="form-control w-52 sm:w-11/12 md:w-96" id="mail" placeholder="Email">
                  <button class="md:ms-11 mt-2 md:mt-0 py-3 w-28 rounded-sm bg-[#FF5C00] hover:bg-[#fcff6c] font-medium text-zinc-900" type="submit">send</button>
                </div>
                <span class="block pt-2 font-monospace">By subscribing you accept our <a class="underline" href="<?php echo esc_url( get_privacy_policy_url() ); ?>">privacy policy</a>.</span>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Lema -->
      <div class="grid grid-rows-1">
        <div class="grid grid-cols-1 content-center 2xl:min-h-[44dvh] ps-4 md:ps-9 pt-5 2xl:pt-11 pb-5 2xl:pb-[4.5dvh]">
          <h5>Good looking<br>Thrill-seeking</h5>
        </div>
      </div>

      <!-- Marca -->
      <div class="grid grid-rows-1">
        <div class="grid grid-cols-1">
          <div class="flex justify-center">
            <h6>DOWNHILL HSX MOUNTAIN BIKE</h6>
          </div>
        </div>
      </div>

      <!-- Créditos -->
      <div class="grid grid-rows-1">
        <div class="grid grid-cols-1 lg:grid-cols-4">

          <div class="site-info">
            <?php do_action( 'crushers_credits' ); ?>
            <a class="col-span-1 py-2 lg:py-0 flex justify-center" href="<?php echo esc_url( __( 'https://hsd33v.dev/', 'hS3' ) ); ?>">
              <?php printf( __( '<span class="hover:text-[#fcff6c]"> crushers concept web x hS3 </span>', 'hS3' ) ); ?>
            </a>
          </div>

          <div class="col-span-1 lg:col-span-2 py-2 lg:py-0 flex items-center justify-center">
            <span></span>
            
          </div>

          <div class="col-span-1 flex px-3 py-2 lg:py-0 items-center justify-center">
            <span>mail@hsd33v.dev</span>
          </div>

        </div>
      </div>

    </div>
  </section>
</footer>
</div><!-- #page -->

<?php
  wp_footer();
?>
</body>
</html>