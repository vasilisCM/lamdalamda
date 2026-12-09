<?php

/**
 * Custom Search
 * -------------
 * Hijacks the default WordPress search so it only returns the post
 * type(s) you care about, and (optionally) injects matching taxonomy
 * terms as fake results linking straight to their archive — core
 * search never queries the terms table, so without this a search for
 * a category name returns nothing.
 *
 * This file ships with NO hardcoded post types/taxonomies so it can be
 * dropped as-is into any project's boilerplate. Nothing happens until
 * a project configures it via the `custom_search_config` filter.
 *
 * USAGE (add to functions.php, anywhere before 'init'):
 *
 *   add_filter('custom_search_config', function ($config) {
 *       $config['post_types'] = array('product');
 *       $config['taxonomies'] = array('product_categories');
 *       return $config;
 *   });
 *
 *   - post_types: the only post type(s) core search is allowed to
 *     return. Leave empty/omit to leave WordPress' default behavior
 *     (all public post types) untouched.
 *   - taxonomies: taxonomies whose matching terms get injected as
 *     fake search results. Leave empty/omit to skip this entirely.
 *
 * LIMITATION: injected term results are appended after the real query
 * runs, so they aren't reflected in $wp_query->found_posts / pagination.
 * Fine for a handful of extra results at the top/bottom of page 1;
 * not meant for a fully paginated merged result set.
 */

function custom_search_get_config()
{
  static $config = null;

  if ($config === null) {
    $config = apply_filters('custom_search_config', array(
      'post_types' => array(),
      'taxonomies' => array(),
    ));
  }

  return $config;
}

// Restrict the main search query to the configured post type(s).
function custom_search_restrict_post_types($query)
{
  if (is_admin() || !$query->is_search() || !$query->is_main_query()) {
    return;
  }

  $config = custom_search_get_config();

  if (!empty($config['post_types'])) {
    $query->set('post_type', $config['post_types']);
  }
}
add_action('pre_get_posts', 'custom_search_restrict_post_types');

// Inject matching taxonomy terms as fake search results, since core
// search never queries the terms table.
function custom_search_inject_taxonomy_terms($posts, $query)
{
  if (is_admin() || !$query->is_search() || !$query->is_main_query()) {
    return $posts;
  }

  $search_term = $query->get('s');
  if (!$search_term) {
    return $posts;
  }

  $config = custom_search_get_config();
  if (empty($config['taxonomies'])) {
    return $posts;
  }

  $taxonomies = array_values((array) $config['taxonomies']);

  foreach ($taxonomies as $taxonomy) {
    $terms = get_terms(array(
      'taxonomy'   => $taxonomy,
      'name__like' => $search_term,
      'hide_empty' => false,
    ));

    if (empty($terms) || is_wp_error($terms)) {
      continue;
    }

    foreach ($terms as $term) {
      $term_link = get_term_link($term);
      if (is_wp_error($term_link)) {
        continue;
      }

      // Fake WP_Post so search.php's have_posts()/the_post() loop just
      // works. The real destination is stashed in `guid` (see
      // custom_search_term_permalink below).
      $posts[] = new WP_Post((object) array(
        'ID'                    => custom_search_fake_post_id($taxonomies, $taxonomy, $term->term_id),
        'post_author'           => 0,
        'post_date'             => current_time('mysql'),
        'post_date_gmt'         => current_time('mysql', 1),
        'post_content'          => '',
        'post_title'            => $term->name,
        'post_excerpt'          => $term->description,
        'post_status'           => 'publish',
        'comment_status'        => 'closed',
        'ping_status'           => 'closed',
        'post_password'         => '',
        'post_name'             => $term->slug,
        'to_ping'               => '',
        'pinged'                => '',
        'post_modified'         => current_time('mysql'),
        'post_modified_gmt'     => current_time('mysql', 1),
        'post_content_filtered' => '',
        'post_parent'           => 0,
        'guid'                  => $term_link,
        'menu_order'            => 0,
        'post_type'             => custom_search_term_post_type($taxonomy),
        'post_mime_type'        => '',
        'comment_count'         => 0,
        'filter'                => 'raw',
      ));
    }
  }

  return $posts;
}
add_filter('posts_results', 'custom_search_inject_taxonomy_terms', 10, 2);

// Deterministic, collision-free fake post ID per taxonomy/term pair.
// Salted by the taxonomy's position in the configured list, so two
// different configured taxonomies never produce the same fake ID.
function custom_search_fake_post_id($taxonomies, $taxonomy, $term_id)
{
  $index = array_search($taxonomy, $taxonomies, true);
  $salt  = ($index === false ? 0 : $index) + 1;

  return 900000000 + ($salt * 1000000) + (int) $term_id;
}

// Fake post_type name used for the injected term results, namespaced
// per taxonomy (e.g. "product_categories_term").
function custom_search_term_post_type($taxonomy)
{
  return $taxonomy . '_term';
}

// Point the fake term "posts" at their real term archive link instead
// of letting WordPress try (and fail) to build a permalink for them.
function custom_search_term_permalink($permalink, $post)
{
  if (isset($post->post_type) && substr($post->post_type, -5) === '_term' && !empty($post->guid)) {
    return $post->guid;
  }

  return $permalink;
}
add_filter('post_link', 'custom_search_term_permalink', 10, 2);
add_filter('post_type_link', 'custom_search_term_permalink', 10, 2);
