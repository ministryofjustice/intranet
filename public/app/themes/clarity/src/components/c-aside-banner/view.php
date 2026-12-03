<?php

defined('ABSPATH') || exit;

$agency = get_intranet_code();

$side = $args['side'] ?? 'right';
$enable_banner = false;

if($side === 'left') {
  // Fields for the LHS are suffixed `_left_side`
  $enable_banner                    = get_field($agency . '_enable_banner_left_side', 'option');
  $banner_header                    = get_field($agency . '_banner_sidebar_header_left_side', 'option');
  $homepage_sidebar_banner_image    = get_field($agency . '_homepage_sidebar_banner_image_left_side', 'option');
  $homepage_sidebar_banner_link     = get_field($agency . '_homepage_sidebar_banner_link_left_side', 'option');
  $homepage_sidebar_banner_alt_text = get_field($agency . '_homepage_sidebar_banner_alt_text_left_side', 'option');
} elseif($side === 'right') {
  // Fields for the RHS have no suffix, except `${agency}_enable_banner_right_side`, because it came first.
  $enable_banner                    = get_field($agency . '_enable_banner_right_side', 'option');
  $banner_header                    = get_field($agency . '_banner_sidebar_header', 'option');
  $homepage_sidebar_banner_image    = get_field($agency . '_homepage_sidebar_banner_image', 'option');
  $homepage_sidebar_banner_link     = get_field($agency . '_homepage_sidebar_banner_link', 'option');
  $homepage_sidebar_banner_alt_text = get_field($agency . '_homepage_sidebar_banner_alt_text', 'option');
}

if (!$enable_banner) { return; } 

?>

<!-- c-aside-banner starts here -->
<section class="c-aside-banner">
  <h1 class="o-title o-title--subtitle"><?= wp_kses_post($banner_header) ?></h1>
  
  <?php if(isset($homepage_sidebar_banner_image['sizes']['medium_large'])) : ?>

    <?php if(!empty($homepage_sidebar_banner_link)) : ?>
      <a href="<?= esc_url($homepage_sidebar_banner_link) ?>" class="c-aside-banner--link">
    <?php endif; ?>

    <img 
      src="<?= esc_url($homepage_sidebar_banner_image['sizes']['medium_large']) ?>" 
      alt="<?= esc_attr($homepage_sidebar_banner_alt_text ?? '') ?>"
    >

    <?php if(!empty($homepage_sidebar_banner_link)) : ?>
      </a>
    <?php endif; ?>

  <?php endif; ?>

</section>
<!-- c-aside-banner ends here -->
