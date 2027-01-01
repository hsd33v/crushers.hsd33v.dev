<?php

defined( 'ABSPATH' ) || exit;
?>
<section id="bike-scroll-section" class="h-[100dvh] overflow-hidden" aria-labelledby="bike-scroll-title">
  <div class="relative h-full"><?php // relative aquí y no en la sección: impediría fijarla ?>
  <h2 id="bike-scroll-title" class="sr-only">the bike, part by part</h2>
  <model-viewer
    id="bike"
    class="block w-full h-full"
    src="<?php echo esc_url( get_theme_file_uri( 'assets/models/bike-hsxpro.glb' ) ); ?>"
    data-poster="<?php echo esc_url( get_theme_file_uri( 'assets/models/bike-poster.webp' ) ); ?>"
    data-poster-portrait="<?php echo esc_url( get_theme_file_uri( 'assets/models/bike-poster-portrait.webp' ) ); ?>"
    alt="<?php esc_attr_e( 'Orange and gold downhill bike with the crushers name on the frame and number plate 83', 'crushers' ); ?>"
    camera-orbit="140deg 78deg 3.66m"
    camera-target="-0.105m -0.037m -0.111m"
    min-camera-orbit="auto auto 0m"
    max-camera-orbit="auto auto 20m"
    disable-zoom
    disable-pan
    interaction-prompt="none"
    loading="eager"
    shadow-intensity="0.6"
  ></model-viewer>

  <ul id="bike-desc-list" class="absolute left-3 lg:left-9 top-5 lg:top-20 right-3 lg:right-auto lg:w-[28rem] min-h-[5rem] pointer-events-none">
    <li class="bike-desc p-3 glass">
      <h3 class="text-lg lg:text-2xl font-semibold text-[#FF5C00]">fork</h3>
      <p class="text-[#FF5C00]">Öhlins RXF 38 M2 Fork 170mm Air spring system</p>
    </li>
    <li class="bike-desc p-3 glass">
      <h3 class="text-lg lg:text-2xl font-semibold text-[#FF5C00]">frame</h3>
      <p class="text-[#FF5C00]">Lightweight carbon fiber frame</p>
    </li>
    <li class="bike-desc p-3 glass">
      <h3 class="text-lg lg:text-2xl font-semibold text-[#FF5C00]">suspension</h3>
      <p class="text-[#FF5C00]">Advanced suspension system</p>
    </li>
    <li class="bike-desc p-3 glass">
      <h3 class="text-lg lg:text-2xl font-semibold text-[#FF5C00]">drivetrain</h3>
      <p class="text-[#FF5C00]">12-speed drivetrain</p>
    </li>
    <li class="bike-desc p-3 glass">
      <h3 class="text-lg lg:text-2xl font-semibold text-[#FF5C00]">wheels</h3>
      <p class="text-[#FF5C00]">Hydraulic disc brakes and tubeless-ready tires</p>
    </li>
  </ul>

  </div>
</section>
