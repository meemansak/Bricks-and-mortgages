<?php
/**
 * Title: Site header
 * Slug: bricks-mortgages/header
 * Categories: bricks-mortgages
 * Inserter: no
 */
?>
<!-- wp:group {"className":"bm-shell bm-header-inner"} -->
<div class="wp-block-group bm-shell bm-header-inner">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bm-logo"} -->
<figure class="wp-block-image size-full bm-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/current-logo.png' ) ); ?>" alt="Bricks &amp; Mortgages, home"/></a></figure>
<!-- /wp:image -->

<!-- wp:navigation {"overlayMenu":"never","className":"bm-navigation"} -->
<!-- wp:navigation-link {"label":"Mortgage Services","url":"<?php echo esc_url( home_url( '/' ) ); ?>#services","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Tools \u0026 Guides","url":"<?php echo esc_url( home_url( '/' ) ); ?>#tools","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"About","url":"https://bricksandmortgages.co.nz/about/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact","url":"https://bricksandmortgages.co.nz/contact-us/","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons {"className":"bm-actions"} -->
<div class="wp-block-buttons bm-actions">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://calendly.com/bricksandmortgages">Book a consultation</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
