<?php
// Company page: interactive map (warehouses, factories, office).
// Pin names come from the "Εταιρεία – Χάρτης (σημεία)" fields; positions are fixed (from the Figma design).
// Positions are the pin centres, in % of the map box (map + badges).

$pin_glyphs = array(
  'warehouse' => '<path transform="translate(4.805 4.55)" d="M16.3959 16.6821H1.50686C1.4657 16.6851 1.42437 16.6794 1.38563 16.6651C1.3469 16.6509 1.31166 16.6285 1.28229 16.5995C1.25292 16.5706 1.2301 16.5356 1.21536 16.4971C1.20062 16.4585 1.19432 16.4173 1.19686 16.3761V4.91507L0.425858 5.33307C0.389299 5.34953 0.349812 5.35849 0.30973 5.35943C0.269648 5.36037 0.229784 5.35326 0.192495 5.33853C0.155206 5.3238 0.121247 5.30175 0.092626 5.27367C0.0640048 5.24559 0.0413016 5.21207 0.025858 5.17507C-0.046142 4.99907 0.037858 4.86907 0.207858 4.77507L8.79086 0.0390677C8.83868 0.0134211 8.8921 0 8.94636 0C9.00062 0 9.05404 0.0134211 9.10186 0.0390677L17.6779 4.77607C17.8449 4.86807 17.9299 5.00107 17.8589 5.17607C17.8428 5.21502 17.8187 5.25015 17.7882 5.27917C17.7576 5.30819 17.7213 5.33045 17.6816 5.34451C17.6419 5.35857 17.5997 5.3641 17.5577 5.36075C17.5157 5.3574 17.4748 5.34524 17.4379 5.32507L16.6919 4.91807V16.3761C16.6919 16.5541 16.5919 16.6571 16.3919 16.6821M10.4359 3.57307H7.45686V4.46707H10.4359V3.57307ZM14.6069 9.53207V16.0831H15.2069V6.26407C15.208 6.22332 15.2007 6.18278 15.1857 6.14491C15.1706 6.10704 15.1479 6.07265 15.1191 6.04383C15.0903 6.015 15.0559 5.99236 15.018 5.97727C14.9801 5.96218 14.9396 5.95497 14.8989 5.95607H2.99886C2.95839 5.95354 2.91783 5.95949 2.8798 5.97355C2.84177 5.98761 2.80709 6.00947 2.778 6.03771C2.7489 6.06596 2.72603 6.09998 2.71085 6.13758C2.69568 6.17518 2.68852 6.21554 2.68986 6.25607V16.0781H3.28986V9.53207H14.6069ZM7.75486 11.9151H5.96686V13.7001H7.75486V11.9151ZM13.1179 11.9151H11.3299V13.7001H13.1169L13.1179 11.9151ZM6.56286 14.3001H4.77486V16.0881H6.56286V14.3001ZM8.94686 14.3001H7.15886V16.0881H8.94586L8.94686 14.3001ZM13.1179 14.3001H11.3299V16.0881H13.1169L13.1179 14.3001ZM14.6059 6.55207H3.28486V7.44607H14.6059V6.55207ZM14.6059 8.04207H3.28486V8.93607H14.6059V8.04207Z"/>',
  'factory'   => '<path d="M6.95601 15.952H9.82001V18.41H6.95601V15.952ZM11.863 15.952H14.726V18.41H11.863V15.952ZM16.768 15.952H19.633V18.41H16.768V15.952ZM19.017 4.70996V11.35L16.158 12.884V10.025L10.436 12.885L10.425 10.023L4.70801 12.883V21.883H21.877L21.879 4.70996H19.017Z"/>',
  'office'    => '<path transform="translate(8.19 6.63)" d="M6.70102 10.147L4.01902 10.079C3.95825 10.0691 3.89607 10.0724 3.83666 10.0886C3.77726 10.1047 3.722 10.1335 3.67463 10.1728C3.62725 10.2121 3.58885 10.2611 3.56201 10.3165C3.53517 10.3719 3.52051 10.4324 3.51902 10.494L3.40002 15.111L2.16961e-05 15.022L0.393022 0L10.784 0.268L10.396 15.291L6.98802 15.2L7.10802 10.563C7.10814 10.455 7.06665 10.3511 6.99216 10.2729C6.91767 10.1947 6.81591 10.1481 6.70802 10.143M8.53102 2.29L2.44202 2.133L2.38702 4.277L8.47602 4.434L8.53102 2.29ZM8.43102 6.223L2.34002 6.067L2.28502 8.21L8.37302 8.367L8.43102 6.223ZM4.3512 10.9074L4.24202 15.133L6.15538 15.1824L6.26456 10.9568L4.3512 10.9074Z"/><rect x="5.29" y="10.0" width="2.212" height="11.594" transform="rotate(1.48 6.4 15.8)"/><rect x="19.55" y="10.37" width="2.212" height="11.594" transform="rotate(1.48 20.66 16.17)"/>',
);

$map_pins = array(
  array('key' => 'thessaloniki', 'glyph' => 'warehouse', 'x' => 34.197, 'y' => 13.145, 'dir' => 'up-right'),
  array('key' => 'atalanti',     'glyph' => 'factory',   'x' => 34.508, 'y' => 44.010, 'dir' => 'up-right'),
  array('key' => 'avlida',       'glyph' => 'factory',   'x' => 37.617, 'y' => 45.972, 'dir' => 'up-right', 'hint' => true),
  array('key' => 'oinofyta',     'glyph' => 'warehouse', 'x' => 41.373, 'y' => 49.507, 'dir' => 'up-right'),
  array('key' => 'aspropyrgos',  'glyph' => 'warehouse', 'x' => 37.098, 'y' => 51.338, 'dir' => 'down-left'),
  array('key' => 'athina',       'glyph' => 'office',    'x' => 42.487, 'y' => 53.170, 'dir' => 'down-right'),
);
?>
<div class="network-map js-network-map">
  <img class="network-map__map" src="<?php echo get_template_directory_uri(); ?>/assets/img/company/network-map.svg" alt="">
  <img class="network-map__badges" src="<?php echo get_template_directory_uri(); ?>/assets/img/company/network-badges.webp" alt="">

  <?php foreach ($map_pins as $pin) : ?>
    <?php
    $name = get_field('map_' . $pin['key'] . '__company');
    $classes = 'network-pin network-pin--' . $pin['dir'];
    if (!empty($pin['hint'])) {
      $classes .= ' js-network-hint';
    }
    ?>
    <button class="<?php echo $classes; ?>" type="button" style="--x: <?php echo $pin['x']; ?>%; --y: <?php echo $pin['y']; ?>%;" aria-label="<?php echo esc_attr(trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(str_replace(array('<br />', '<br>'), ' ', (string) $name))))); ?>">
      <span class="network-pin__halo" aria-hidden="true"></span>
      <svg class="network-pin__icon" viewBox="0 0 28 28" aria-hidden="true">
        <circle class="network-pin__fill" cx="14" cy="14" r="13.8"/>
        <path fill="#fff" d="M14 0.4C10.3673 0.4 6.95205 1.81465 4.38335 4.38335C1.81465 6.95205 0.4 10.3673 0.4 14C0.4 17.6327 1.81465 21.048 4.38335 23.6166C6.95205 26.1854 10.3673 27.6 14 27.6C17.6327 27.6 21.048 26.1854 23.6166 23.6166C26.1854 21.048 27.6 17.6327 27.6 14C27.6 10.3673 26.1854 6.95205 23.6166 4.38335C21.048 1.81465 17.6327 0.4 14 0.4ZM14 0C21.732 0 28 6.26801 28 14C28 21.732 21.732 28 14 28C6.26801 28 0 21.732 0 14C0 6.26801 6.26801 0 14 0Z"/>
        <g fill="#fff"><?php echo $pin_glyphs[$pin['glyph']]; ?></g>
      </svg>
      <?php if ($name) : ?>
        <span class="network-pin__line" aria-hidden="true">
          <span class="network-pin__line-v"></span>
          <span class="network-pin__line-h"></span>
        </span>
        <span class="network-pin__label" aria-hidden="true"><span class="network-pin__label-text"><?php echo $name; ?></span></span>
      <?php endif; ?>
    </button>
  <?php endforeach; ?>
</div>
