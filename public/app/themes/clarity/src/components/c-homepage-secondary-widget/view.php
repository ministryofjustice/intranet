<?php
use MOJ\Intranet\Agency;
use MOJ\Intranet\EventsHelper;

defined('ABSPATH') || exit;

$oAgency = new Agency();

$activeAgency = $oAgency->getCurrentAgency();
$agency       = $activeAgency['shortcode'];
$agency_id = $activeAgency['wp_tag_id'];

$mostPopularTitle         = get_field($agency . '_most_popular_text_1', 'option');
$EventsHelper  = new EventsHelper();
$events = $EventsHelper->get_events($agency_id);
$enable_banner_left_side = get_field($agency . '_enable_banner_left_side', 'option');
$enable_banner_right_side = get_field($agency . '_enable_banner_right_side', 'option');


if ($mostPopularTitle || $events || $enable_banner_left_side || $enable_banner_right_side) :
    ?>
<!-- c-homepage-secondary-widget starts here -->
<section class="c-homepage-secondary-widget">

  <div class="l-secondary">
    <?php if($enable_banner_left_side) : ?>
        <?php get_template_part('src/components/c-aside-banner/view', null, ['side' => 'left']); ?>
    <?php else: ?>
      <h2 class="o-title o-title--section">More on the intranet</h2>
    <?php endif; ?>
  </div>

  <div class="l-secondary">
    <?php

    get_template_part('src/components/c-most-popular/view');
    include locate_template('src/components/c-event-listing/view.php');

    ?>
  </div>

  <div class="l-secondary">
    <?php get_template_part('src/components/c-aside-banner/view', null, ['side' => 'right']); ?>
  </div>

</section>
<!-- c-homepage-secondary-widget ends here -->
    <?php
else :
    // There is no content in any of the columns to display so hide section.
    return;
endif;
