<?php /* Template Name: Products */ ?>
<?php get_header(); ?>

<main class="page-main products-main">

  <?php
  $hero = get_field('hero__products');
  $hero_class = 'hero-products';
  include(locate_template('components/page-hero.php'));
  ?>

  <section class="basic-section last-section list-products panel panel--light">
    <?php
    $products = get_field('list__products');
    $heading = $products['heading'];

    // Products come from the "Προϊόντα" entries in the dashboard, in their "Order"
    $list = array();
    $product_posts = get_posts(array(
      'post_type'        => 'lls_product',
      'post_status'      => 'publish',
      'posts_per_page'   => -1,
      'orderby'          => 'menu_order title',
      'order'            => 'ASC',
      'suppress_filters' => false,
    ));
    foreach ($product_posts as $product_post) {
      $anchor = get_field('anchor', $product_post->ID);
      if (!$anchor) {
        $anchor = urldecode($product_post->post_name);
      }
      $list[] = array(
        'id'     => $product_post->ID,
        'title'  => get_the_title($product_post),
        'anchor' => $anchor,
        'groups' => get_field('groups', $product_post->ID),
      );
    }
    ?>
    <div class="boxed centered list-products__container">
      <h2 class="text-l black list-products__heading"><?php echo $heading; ?></h2>

      <div class="list-products__list">
        <?php if ($list) : foreach ($list as $category) : ?>
            <?php
            $groups = $category['groups'];
            $anchor = sanitize_title($category['anchor']);
            ?>
            <?php if ($groups) : ?>
              <div class="list-products__item js-accordion" id="<?php echo $anchor; ?>">
                <button class="list-products__toggle js-accordion-toggle" type="button" aria-expanded="false">
                  <span class="text-ml list-products__title"><?php echo $category['title']; ?></span>
                  <img class="list-products__icon" src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/circle-arrow-down.svg" alt="">
                </button>

                <div class="list-products__panel js-accordion-panel">
                  <?php foreach ($groups as $group_index => $group) : ?>
                    <div class="product-group">
                      <div class="product-group__subtitle"><?php echo $group['subtitle']; ?></div>
                      <h3 class="heading-ml light black product-group__name"><?php echo $group['name']; ?></h3>

                      <?php
                      $columns = $group['columns'];
                      $rows = $group['rows'];

                      // TDS / SDS per row; a column shows only if at least one row has a file
                      $files = array();
                      $file_columns = array('tds' => false, 'sds' => false);
                      if ($rows) {
                        foreach ($rows as $row_index => $row) {
                          foreach (array('tds', 'sds') as $type) {
                            $files[$row_index][$type] = lls_product_row_file($category['id'], $group_index, $row_index, $type);
                            if ($files[$row_index][$type]) {
                              $file_columns[$type] = true;
                            }
                          }
                        }
                      }
                      ?>
                      <?php if ($columns && $rows) : ?>
                        <div class="product-group__scroll">
                          <table class="product-table product-table--specs">
                            <thead>
                              <tr>
                                <?php foreach ($columns as $column) : ?>
                                  <th><?php echo $column['label']; ?></th>
                                <?php endforeach; ?>
                                <?php foreach ($file_columns as $type => $show) : ?>
                                  <?php if ($show) : ?>
                                    <th class="product-file"><?php echo strtoupper($type); ?></th>
                                  <?php endif; ?>
                                <?php endforeach; ?>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($rows as $row_index => $row) : ?>
                                <tr style="--step: <?php echo $row_index; ?>; --steps: <?php echo max(count($rows) - 1, 1); ?>;">
                                  <?php foreach ($columns as $column_index => $column) : ?>
                                    <td><?php echo $row['value_' . ($column_index + 1)]; ?></td>
                                  <?php endforeach; ?>
                                  <?php foreach ($file_columns as $type => $show) : ?>
                                    <?php if ($show) : ?>
                                      <td class="product-file">
                                        <?php if ($files[$row_index][$type]) : ?>
                                          <a class="product-file__link" href="<?php echo esc_url($files[$row_index][$type]); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr(strtoupper($type) . ' ' . wp_strip_all_tags($row['value_1'])); ?>"><?php echo lls_download_icon(); ?></a>
                                        <?php endif; ?>
                                      </td>
                                    <?php endif; ?>
                                  <?php endforeach; ?>
                                </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                        </div>
                      <?php endif; ?>

                      <?php
                      $applications_columns = $group['applications_columns'];
                      $applications = $group['applications'];
                      ?>
                      <?php if ($applications_columns && $applications) : ?>
                        <div class="product-group__scroll">
                          <table class="product-table product-table--applications">
                            <thead>
                              <tr>
                                <?php foreach ($applications_columns as $column_index => $column) : ?>
                                  <th style="--step: <?php echo max($column_index - 1, 0); ?>; --steps: <?php echo max(count($applications_columns) - 2, 1); ?>;"><?php echo $column['label']; ?></th>
                                <?php endforeach; ?>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($applications as $application) : ?>
                                <tr>
                                  <td><?php echo $application['label']; ?></td>
                                  <?php foreach ($applications_columns as $column_index => $column) : ?>
                                    <?php if ($column_index > 0) : ?>
                                      <td><?php echo $application['value_' . ($column_index + 1)]; ?></td>
                                    <?php endif; ?>
                                  <?php endforeach; ?>
                                </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                        </div>
                      <?php endif; ?>

                      <?php if ($group['note']) : ?>
                        <div class="product-group__note"><?php echo $group['note']; ?></div>
                      <?php endif; ?>

                      <?php if ($group['tds'] || $group['sds']) : ?>
                        <div class="product-group__buttons">
                          <?php if ($group['tds']) : ?>
                            <a class="button product-group__button" href="<?php echo $group['tds']; ?>" target="_blank" rel="noopener">TDS</a>
                          <?php endif; ?>
                          <?php if ($group['sds']) : ?>
                            <a class="button product-group__button" href="<?php echo $group['sds']; ?>" target="_blank" rel="noopener">SDS</a>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php else : ?>
              <div class="list-products__item list-products__item--empty" id="<?php echo $anchor; ?>">
                <div class="list-products__toggle">
                  <span class="text-ml list-products__title"><?php echo $category['title']; ?></span>
                </div>
              </div>
            <?php endif; ?>
        <?php endforeach;
        endif; ?>
      </div>

      <?php $cta = get_field('cta__products'); ?>
      <?php if ($cta) : ?>
        <div class="text-l black text-container list-products__cta"><?php echo $cta; ?></div>
      <?php endif; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
