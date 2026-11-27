<?php
/**
 * Title: Four mortgage services
 * Slug: bricks-mortgages/service-cards
 * Categories: bricks-mortgages
 */
$first_home = get_page_by_path( 'first-home-advice' );
$first_home_url = $first_home && 'publish' === $first_home->post_status
	? get_permalink( $first_home )
	: 'https://bricksandmortgages.co.nz/first-home-buyer/';
?>
<!-- wp:group {"tagName":"section","className":"bm-shell bm-section bm-services","anchor":"services"} -->
<section id="services" class="wp-block-group bm-shell bm-section bm-services">
<!-- wp:group {"className":"bm-section-heading"} -->
<div class="wp-block-group bm-section-heading">
<!-- wp:heading -->
<h2 class="wp-block-heading">What would you like help with?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a class="bm-text-link" href="#all-services">See all services</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bm-service-grid"} -->
<div class="wp-block-group bm-service-grid">
<!-- wp:group {"tagName":"article","className":"bm-service-card"} -->
<article class="wp-block-group bm-service-card">
<!-- wp:paragraph {"className":"bm-label"} -->
<p class="bm-label">First-home buyers</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( $first_home_url ); ?>">Buy my first home</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Plan your deposit, understand what you may be able to borrow and prepare for your first purchase.</p>
<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","className":"bm-service-card"} -->
<article class="wp-block-group bm-service-card">
<!-- wp:paragraph {"className":"bm-label"} -->
<p class="bm-label">Fixed term ending</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://bricksandmortgages.co.nz/re-fix-or-refinance/">Refix or refinance</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Compare staying with your lender and moving your loan before your fixed term ends.</p>
<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","className":"bm-service-card"} -->
<article class="wp-block-group bm-service-card">
<!-- wp:paragraph {"className":"bm-label"} -->
<p class="bm-label">Homeowners</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://bricksandmortgages.co.nz/home-owner/">Review my home loan</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Look at how your repayments, loan structure and equity fit your plans today.</p>
<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","className":"bm-service-card"} -->
<article class="wp-block-group bm-service-card">
<!-- wp:paragraph {"className":"bm-label"} -->
<p class="bm-label">Property investors</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://bricksandmortgages.co.nz/property-investor/">Buy an investment property</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Explore finance for a first rental or the next property in your portfolio.</p>
<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bm-other-services","anchor":"all-services"} -->
<div id="all-services" class="wp-block-group bm-other-services">
<!-- wp:details -->
<details class="wp-block-details"><summary>Other ways we can help</summary>
<!-- wp:list {"className":"bm-inline-links"} -->
<ul class="wp-block-list bm-inline-links">
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/financial-life-line/">Financial Lifeline</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/wills/">Wills</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/personal-insurance/">Personal Insurance</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/business-funding/">Business Funding</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/mortgage-mentoring/">Mortgage Mentoring</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://bricksandmortgages.co.nz/kiwisaver/">KiwiSaver</a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
