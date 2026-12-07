<?php

defined('ABSPATH') || exit;

$agency = get_intranet_code();

$side = ($args['side'] ?? 'right') === 'left' ? 'left' : 'right';
// Fields for the LHS are suffixed `_left_side`, fields for the RHS have 
// no suffix, except for `${agency}_enable_banner_right_side`.
$field_suffix  = $side === 'left' ? '_left_side' : '';

$enable_banner                    = get_field("{$agency}_enable_banner_{$side}_side", 'option');
$banner_header                    = get_field("{$agency}_banner_sidebar_header{$field_suffix}", 'option');
$homepage_sidebar_banner_image    = get_field("{$agency}_homepage_sidebar_banner_image{$field_suffix}", 'option');
$homepage_sidebar_banner_link     = get_field("{$agency}_homepage_sidebar_banner_link{$field_suffix}", 'option');
$homepage_sidebar_banner_alt_text = get_field("{$agency}_homepage_sidebar_banner_alt_text{$field_suffix}", 'option');

// Return nothing if:
// - ACF enable switch is off, or
// - the image is not set (in accordance with ACF field description)
if (!$enable_banner || empty($homepage_sidebar_banner_image['sizes']['medium_large'])) {
  return;
}

?>

<!-- c-aside-banner starts here -->
<section class="c-aside-banner">
  <h1 class="o-title o-title--subtitle"><?= wp_kses_post($banner_header) ?></h1>

  <?php if (!empty($homepage_sidebar_banner_link)) : ?>
    <a href="<?= esc_url($homepage_sidebar_banner_link) ?>" class="c-aside-banner--link">
    <?php endif; ?>

    <img
      src="<?= esc_url($homepage_sidebar_banner_image['sizes']['medium_large']) ?>"
      alt="<?= esc_attr($homepage_sidebar_banner_alt_text ?? '') ?>">

    <?php if (!empty($homepage_sidebar_banner_link)) : ?>
    </a>
  <?php endif; ?>

</section>
<!-- c-aside-banner ends here -->
