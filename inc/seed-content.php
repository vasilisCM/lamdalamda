<?php
/*
 * One-off content entry from the Figma design.
 *
 * Runs in the WordPress admin for an administrator, a few steps per page load,
 * until every step is done. It only fills EMPTY fields and never overwrites
 * content that was already entered. Completed steps are remembered in the
 * "lls_seed_done" option, so each step runs once.
 * Safe to delete this file (and its include in functions.php) once the site is live.
 */

add_action('admin_init', 'lls_seed_run');

function lls_seed_steps()
{
  return array(
    'images_dir' => 'lls_seed_check',
    'global'     => 'lls_seed_global',
    'pages'      => 'lls_seed_pages',
    'menus'      => 'lls_seed_menus',
    'home'       => 'lls_seed_home',
    'news_page'  => 'lls_seed_news_page',
    'posts'      => 'lls_seed_posts',
    'company'    => 'lls_seed_company',
    'products'   => 'lls_seed_products',
    'product_posts' => 'lls_seed_product_posts',
    'sectors'    => 'lls_seed_sectors',
    'responsibility' => 'lls_seed_responsibility',
    'contact'    => 'lls_seed_contact',
    'ninja_form' => 'lls_seed_ninja_form',
    'hero_images_2x' => 'lls_seed_hero_images_2x',
    'legal'      => 'lls_seed_legal',
    'csr_hero_smaller' => 'lls_seed_csr_hero_smaller',
    'csr_hero_green_top' => 'lls_seed_csr_hero_smaller', // light green now reaches the top
    'csr_hero_new_name' => 'lls_seed_csr_hero_new_name',
    'csr_hero_v2' => 'lls_seed_csr_hero_v2',
    'csr_hero_v3' => 'lls_seed_csr_hero_v3',
    'legal_template' => 'lls_seed_legal',
    'csr_photos_v2' => 'lls_seed_csr_photos_v2',
    'fixes_nov_2026' => 'lls_seed_fixes_nov_2026',
    'news_nov_2026' => 'lls_seed_news_nov_2026',
    'news_nov_2026_en' => 'lls_seed_news_nov_2026_en',
    'acrylic_note' => 'lls_seed_acrylic_note',
    'social_heading' => 'lls_seed_social_heading',
    'typography_spaces' => 'lls_seed_typography_spaces',
    'resins_f487_b505' => 'lls_seed_resins_f487_b505',
    'product_ydryalos' => 'lls_seed_product_ydryalos',
    'home_hero_intro' => 'lls_seed_home_hero_intro',
    'home_hero_intro_nobreaks' => 'lls_seed_home_hero_intro_nobreaks',
    'product_files' => 'lls_seed_product_files',
    'company_map' => 'lls_seed_company_map',
    'products_cta' => 'lls_seed_products_cta',
    'network_text_pipes' => 'lls_seed_network_text_pipes',
    'text_export_v1' => 'lls_seed_text_export',
    'text_export_v2' => 'lls_seed_text_export',
    'text_export_v3' => 'lls_seed_text_export',
  );
}

function lls_seed_run()
{
  if (wp_doing_ajax() || !current_user_can('manage_options') || !function_exists('update_field')) {
    return;
  }

  $done = get_option('lls_seed_done', array());
  if (!is_array($done)) {
    $done = array();
  }

  $start = microtime(true);
  foreach (lls_seed_steps() as $key => $callback) {
    if (in_array($key, $done, true)) {
      continue;
    }
    if (microtime(true) - $start > 15) {
      break; // Continue on the next admin page load
    }
    if (call_user_func($callback) === false) {
      continue; // Not possible yet (e.g. a plugin is missing): try again on a later page load
    }
    $done[] = $key;
    update_option('lls_seed_done', $done, false);
  }
}

/* ---------- Helpers ---------- */

function lls_seed_check()
{
  // Nothing to do: placeholder first step so a failed run is visible in the option.
}

// Upload an image from assets/img/content/ once and return its attachment ID.
function lls_seed_image($relative_path)
{
  $existing = get_posts(array(
    'post_type'      => 'attachment',
    'post_status'    => 'any',
    'posts_per_page' => 1,
    'fields'         => 'ids',
    'meta_key'       => '_lls_seed_source',
    'meta_value'     => $relative_path,
  ));
  if ($existing) {
    return $existing[0];
  }

  $source = get_template_directory() . '/assets/img/content/' . $relative_path;
  if (!file_exists($source)) {
    return 0;
  }

  require_once ABSPATH . 'wp-admin/includes/file.php';
  require_once ABSPATH . 'wp-admin/includes/media.php';
  require_once ABSPATH . 'wp-admin/includes/image.php';

  $tmp = wp_tempnam(basename($source));
  copy($source, $tmp);
  $id = media_handle_sideload(array('name' => basename($source), 'tmp_name' => $tmp), 0);
  if (is_wp_error($id)) {
    @unlink($tmp);
    return 0;
  }
  update_post_meta($id, '_lls_seed_source', $relative_path);
  return $id;
}

function lls_seed_has_value($value)
{
  if (is_array($value)) {
    foreach ($value as $item) {
      if (lls_seed_has_value($item)) {
        return true;
      }
    }
    return false;
  }
  return $value !== null && $value !== '' && $value !== false && $value !== 0;
}

// Save a field only when it is still empty.
function lls_seed_fill($name, $value, $post_id)
{
  if (lls_seed_has_value(get_field($name, $post_id, false))) {
    return;
  }
  update_field($name, $value, $post_id);
}

// Find or create a page. Assign the template when the file exists and none is set.
function lls_seed_page($title, $slug, $template = '', $parent = 0)
{
  $path = $slug;
  if ($parent) {
    $path = get_page_uri($parent) . '/' . $slug;
  }
  $page = get_page_by_path($path);

  if ($page) {
    $id = $page->ID;
  } else {
    $id = wp_insert_post(array(
      'post_title'  => $title,
      'post_name'   => $slug,
      'post_status' => 'publish',
      'post_type'   => 'page',
      'post_parent' => $parent,
    ));
  }

  if ($template && file_exists(get_template_directory() . '/' . $template)) {
    $current = get_post_meta($id, '_wp_page_template', true);
    if (!$current || $current === 'default') {
      update_post_meta($id, '_wp_page_template', $template);
    }
  }

  return $id;
}

function lls_seed_page_id($slug)
{
  $page = get_page_by_path($slug);
  if ($page) {
    return $page->ID;
  }
  return 0;
}

/* ---------- Steps ---------- */

function lls_seed_global()
{
  lls_seed_fill('button_text', 'Περισσότερα', 'option');
  lls_seed_fill('contact_info', array(
    'location' => array(
      'label' => 'Πεντέλης 34, Παλαιό Φάληρο 175 64',
      'link'  => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Πεντέλης 34, Παλαιό Φάληρο 175 64'),
    ),
    'tel' => array(
      'label' => '211 212 3704',
      'link'  => 'tel:+302112123704',
    ),
    'email' => 'info@lamdalamdasolutions.com',
  ), 'option');
  lls_seed_fill('social', array(
    array('label' => 'LinkedIn', 'link' => 'https://www.linkedin.com/'),
  ), 'option');
  lls_seed_social_heading();
}

// Footer: text above the social icons, editable in Global
function lls_seed_social_heading()
{
  lls_seed_fill('social_heading', "Follow\nOur Activity", 'option');
}

function lls_seed_pages()
{
  // Front page
  $home = 0;
  if (get_option('show_on_front') === 'page' && get_option('page_on_front')) {
    $home = (int) get_option('page_on_front');
  } else {
    $home = lls_seed_page('Αρχική', 'arxiki');
    update_option('show_on_front', 'page');
    update_option('page_on_front', $home);
  }

  lls_seed_page('Η Εταιρεία', 'etaireia', 'company.php');
  lls_seed_page('Προϊόντα LLS', 'proionta', 'products.php');
  lls_seed_page('Τομείς', 'tomeis', 'sectors.php');
  lls_seed_page('Εταιρική Υπευθυνότητα', 'etairiki-ypeythynotita', 'responsibility.php');
  $news = lls_seed_page('Νέα', 'nea');
  lls_seed_page('Επικοινωνία', 'epikoinonia', 'contact.php');

  if (!get_option('page_for_posts')) {
    update_option('page_for_posts', $news);
  }
}

function lls_seed_menu($name, $location, $items)
{
  $menu = wp_get_nav_menu_object($name);
  if ($menu) {
    $menu_id = $menu->term_id;
  } else {
    $menu_id = wp_create_nav_menu($name);
  }
  if (is_wp_error($menu_id)) {
    return;
  }

  if (!wp_get_nav_menu_items($menu_id)) {
    foreach ($items as $title => $slug) {
      $page_id = lls_seed_page_id($slug);
      if (!$page_id) {
        continue;
      }
      wp_update_nav_menu_item($menu_id, 0, array(
        'menu-item-title'     => $title,
        'menu-item-object-id' => $page_id,
        'menu-item-object'    => 'page',
        'menu-item-type'      => 'post_type',
        'menu-item-status'    => 'publish',
      ));
    }
  }

  $locations = get_theme_mod('nav_menu_locations', array());
  if (empty($locations[$location])) {
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
  }
}

function lls_seed_menus()
{
  $items = array(
    'Εταιρεία'               => 'etaireia',
    'Προϊόντα LLS'           => 'proionta',
    'Τομείς'                 => 'tomeis',
    'Εταιρική Υπευθυνότητα' => 'etairiki-ypeythynotita',
    'Νέα'                    => 'nea',
    'Επικοινωνία'            => 'epikoinonia',
  );
  lls_seed_menu('Main', 'main', $items);
  lls_seed_menu('Footer', 'footer', $items);
}

function lls_seed_home()
{
  $id = (int) get_option('page_on_front');
  if (!$id) {
    return;
  }

  lls_seed_fill('hero__home', array(
    'heading' => 'Perfection',
    'text'    => 'Delivered',
    'image'   => lls_seed_image('home/hero.webp'),
  ), $id);

  lls_seed_fill('about__home', array(
    'heading' => 'Η LAMDA LAMDA SOLUTIONS',
    'list'    => array(
      array('item' => 'Ανάπτυξη, παραγωγή και προώθηση ιδιόκτητων προϊόντων.'),
      array('item' => 'Διανομή επιλεγμένων χημικών και πλαστικών πρώτων υλών.'),
    ),
    'image'   => lls_seed_image('home/about-factory.webp'),
    'image_2' => lls_seed_image('home/about-lab.webp'),
    'text'    => "Δραστηριοποιούμαστε στην Ελλάδα και στις χώρες της Νοτιοανατολικής Ευρώπης, εξυπηρετώντας ένα ευρύ φάσμα βιομηχανιών.\n\nΗ τεχνογνωσία και οι εξειδικευμένες μέθοδοι παραγωγής μας εξασφαλίζουν προϊόντα υψηλής απόδοσης, αναγνωρισμένα από την αγορά.",
    'link'    => get_permalink(lls_seed_page_id('etaireia')),
  ), $id);

  lls_seed_fill('sectors__home', array(
    'heading' => 'Τομείς που Εξυπηρετούμε',
    'text'    => 'Η LAMDA LAMDA SOLUTIONS',
    'text_2'  => 'Δραστηριοποιείται σε βασικούς βιομηχανικούς κλάδους, παρέχοντας εξειδικευμένες πρώτες ύλες και ολοκληρωμένες λύσεις υψηλής ποιότητας.',
    'image'   => lls_seed_image('home/sectors-main.webp'),
    'list'    => array(
      array('item' => 'Χρώματα, Επιχρίσματα & Συγκολλητικά', 'image' => lls_seed_image('home/sector-1.webp')),
      array('item' => 'Απορρυπαντικά & Καλλυντικά', 'image' => lls_seed_image('home/sector-2.webp')),
      array('item' => 'Πρώτες Ύλες Πολυμερών', 'image' => lls_seed_image('home/sector-3.webp')),
      array('item' => 'Πρόσθετα Τροφίμων', 'image' => lls_seed_image('home/sector-4.webp')),
    ),
    'link'    => get_permalink(lls_seed_page_id('tomeis')),
  ), $id);

  lls_seed_fill('news__home', array(
    'heading' => 'ΝΕΑ',
    'text'    => 'Ενημερωθείτε για τις δραστηριότητες, τις συνεργασίες και τις εξελίξεις της LAMDA LAMDA SOLUTIONS.',
    'image'   => lls_seed_image('home/news.webp'),
    'link'    => get_permalink(lls_seed_page_id('nea')),
  ), $id);
}

function lls_seed_news_page()
{
  $id = (int) get_option('page_for_posts');
  if (!$id) {
    return;
  }
  lls_seed_fill('hero__news', array(
    'heading' => 'ΝΕΑ',
    'text'    => 'Ενημερωθείτε για τις δραστηριότητες, τις συνεργασίες και τις εξελίξεις της LAMDA LAMDA SOLUTIONS.',
    'image'   => lls_seed_image('news/hero.webp'),
  ), $id);
}

function lls_seed_posts()
{
  $excerpt = 'Το όραμά μας είναι να αποτελούμε έναν αξιόπιστο και μακροχρόνιο συνεργάτη για τους πελάτες και τους προμηθευτές μας, προσφέροντας ποιοτικά προϊόντα και εξατομικευμένες λύσεις που ανταποκρίνονται στις ανάγκες τους.';
  $content = "<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet.</p>\n\n<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem</p>";

  $europe = 'Δραστηριοποιούμαστε στην Ελλάδα και στις χώρες της Νοτιοανατολικής Ευρώπης';
  $quality = 'Η τεχνογνωσία και οι εξειδικευμένες μέθοδοι παραγωγής μας εξασφαλίζουν προϊόντα υψηλής ποιότητας';

  // Oldest first, so the newest appears first, as in the design
  $posts = array(
    'news-1' => array($quality, 'news/post-quality.webp', '2026-03-27 09:00:00'),
    'news-2' => array($europe, 'news/post-europe.webp', '2026-03-27 09:10:00'),
    'news-3' => array($quality, 'news/post-quality.webp', '2026-03-27 09:20:00'),
    'news-4' => array($europe, 'news/post-europe.webp', '2026-03-27 09:30:00'),
  );

  foreach ($posts as $key => $post) {
    $existing = get_posts(array(
      'post_type'      => 'post',
      'post_status'    => 'any',
      'posts_per_page' => 1,
      'fields'         => 'ids',
      'meta_key'       => '_lls_seed_key',
      'meta_value'     => $key,
    ));
    if ($existing) {
      continue;
    }
    $id = wp_insert_post(array(
      'post_title'   => $post[0],
      'post_excerpt' => $excerpt,
      'post_content' => $content,
      'post_status'  => 'publish',
      'post_type'    => 'post',
      'post_date'    => $post[2],
    ));
    if ($id && !is_wp_error($id)) {
      update_post_meta($id, '_lls_seed_key', $key);
      $image = lls_seed_image($post[1]);
      if ($image) {
        set_post_thumbnail($id, $image);
      }
    }
  }

  // Remove WordPress' sample post
  $hello = get_page_by_path('hello-world', OBJECT, 'post');
  if ($hello) {
    wp_trash_post($hello->ID);
  }
}

function lls_seed_company()
{
  $id = lls_seed_page('Η Εταιρεία', 'etaireia', 'company.php');
  if (!$id) {
    return;
  }

  lls_seed_fill('hero__company', array(
    'heading' => 'Η Εταιρεία',
    'text'    => '',
    'image'   => lls_seed_image('company/hero.webp'),
  ), $id);

  lls_seed_fill('who__company', array(
    'heading' => 'Ποιοι Είμαστε',
    'lead'    => 'Η LAMDA LAMDA SOLUTIONS είναι μια ελληνική εταιρεία με διπλή δραστηριότητα:',
    'list'    => array(
      array('item' => 'Ανάπτυξη, παραγωγή και προώθηση ιδιόκτητων προϊόντων.'),
      array('item' => 'Διανομή επιλεγμένων χημικών και πλαστικών πρώτων υλών.'),
    ),
    'text'    => "Δραστηριοποιούμαστε στην Ελλάδα και στις χώρες της Νοτιοανατολικής Ευρώπης, εξυπηρετώντας ένα ευρύ φάσμα βιομηχανιών.\n\nΜε βασική αρχή τη δημιουργία μακροχρόνιων συνεργασιών, λειτουργούμε ως αξιόπιστος συνεργάτης για προμηθευτές, πελάτες και συνεργάτες logistics, προσφέροντας ποιοτικά προϊόντα με συνέπεια και ταχύτητα, προσαρμοσμένα στις απαιτήσεις κάθε κλάδου.\n\nΗ τεχνογνωσία και οι εξειδικευμένες μέθοδοι παραγωγής μας εξασφαλίζουν προϊόντα υψηλής απόδοσης και ποιοτικά χαρακτηριστικά που αναγνωρίζονται από την αγορά και επιβεβαιώνονται στην πράξη μέσα από τις συνεργασίες μας.",
    'image'   => lls_seed_image('company/who-lab.webp'),
    'image_2' => lls_seed_image('company/who-truck.webp'),
  ), $id);

  lls_seed_fill('vision__company', array(
    'heading'   => 'Όραμα',
    'text'      => "Το όραμά μας είναι να αποτελούμε έναν αξιόπιστο και μακροχρόνιο συνεργάτη για τους πελάτες και τους προμηθευτές μας, προσφέροντας ποιοτικά προϊόντα και εξατομικευμένες λύσεις που ανταποκρίνονται στις ανάγκες τους.\n\nΠαρακολουθούμε συνεχώς τις εξελίξεις στους κλάδους όπου δραστηριοποιούμαστε και προσαρμοζόμαστε στις σύγχρονες απαιτήσεις, με στόχο να ανταποκρινόμαστε αποτελεσματικά στις προκλήσεις της αγοράς και στις ανάγκες των πελατών/συνεργατών μας.",
    'image'     => lls_seed_image('company/vision-partnership.webp'),
    'image_2'   => lls_seed_image('company/vision-molecules.webp'),
    'heading_2' => 'Αποστολή',
    'text_2'    => 'Στη LAMDA LAMDA SOLUTIONS αποστολή μας είναι να προσφέρουμε ολοκληρωμένες λύσεις παραγωγής και διανομής, μετατρέποντας την τεχνογνωσία σε πρακτική αξία για κάθε συνεργάτη.',
  ), $id);

  lls_seed_fill('values__company', array(
    'heading' => 'Αξίες',
    'list'    => array(
      array('icon' => lls_seed_image('company/value-reliability.webp'), 'title' => 'Αξιοπιστία', 'text' => 'Χτίζουμε σχέσεις εμπιστοσύνης μέσα από συνέπεια και υπευθυνότητα σε κάθε συνεργασία.'),
      array('icon' => lls_seed_image('company/value-quality.webp'), 'title' => 'Ποιότητα', 'text' => 'Δεσμευόμαστε στη διασφάλιση υψηλής ποιότητας σε κάθε στάδιο παραγωγής και διανομής.'),
      array('icon' => lls_seed_image('company/value-cooperation.webp'), 'title' => 'Συνεργασία', 'text' => 'Πιστεύουμε στη δύναμη των μακροχρόνιων συνεργασιών και της ομαδικότητας.'),
      array('icon' => lls_seed_image('company/value-expertise.webp'), 'title' => 'Εξειδίκευση', 'text' => 'Αξιοποιούμε τη γνώση και την τεχνογνωσία μας με στόχο να προσφέρουμε ουσιαστικές λύσεις.'),
      array('icon' => lls_seed_image('company/value-flexibility.webp'), 'title' => 'Ευελιξία', 'text' => 'Προσαρμοζόμαστε στις ανάγκες κάθε πελάτη με ταχύτητα και αποτελεσματικότητα.'),
    ),
  ), $id);

  lls_seed_fill('strategy__company', array(
    'heading' => 'Στρατηγική',
    'text'    => 'Παρακολουθούμε συνεχώς τις εξελίξεις της αγοράς και προσαρμοζόμαστε δυναμικά στις νέες προκλήσεις.',
    'lead'    => 'Η στρατηγική μας βασίζεται σε τρεις βασικούς άξονες:',
    'list'    => array(
      array('text' => 'Την ενίσχυση της παρουσίας μας στην ελληνική αγορά', 'image' => lls_seed_image('company/strategy-greece.webp')),
      array('text' => 'Την ανάπτυξη της εξαγωγικής μας δραστηριότητας', 'image' => lls_seed_image('company/strategy-globe.webp')),
      array('text' => 'Τη δημιουργία μακροχρόνιων και αξιόπιστων συνεργασιών', 'image' => lls_seed_image('company/strategy-handshake.webp')),
    ),
  ), $id);

  lls_seed_fill('network__company', array(
    'heading'   => 'Δίκτυο αποθηκών',
    'text'      => 'Το δίκτυο αποθηκών μας σε στρατηγικά σημεία της Ελλάδας (Αποθήκες: Ασπρόπυργος, Οινόφυτα, Θεσσαλονίκη | Εργοστάσια: Αυλίδα, Αταλάντη | Γραφεία: Αθήνα), σε συνδυασμό με ευέλικτες λύσεις logistics, εξασφαλίζει άμεση και αξιόπιστη διανομή στην Ελλάδα, τα Βαλκάνια και άλλες χώρες.',
    'heading_2' => 'Συνεργασίες',
    'text_2'    => 'Συνεργαζόμαστε με αξιόπιστους παραγωγούς και προμηθευτές, εξασφαλίζοντας υψηλή ποιότητα, συμμόρφωση και σταθερότητα.',
    'image'     => lls_seed_image('company/network.webp'),
  ), $id);
}

// Table helpers for the Products page
function lls_seed_labels($labels)
{
  $rows = array();
  foreach ($labels as $label) {
    $rows[] = array('label' => $label);
  }
  return $rows;
}

function lls_seed_values($values, $first)
{
  $row = array();
  foreach ($values as $index => $value) {
    $row['value_' . ($index + $first)] = $value;
  }
  return $row;
}

function lls_seed_products_list()
{
  return array(
    array('title' => 'Αλκυδικές ρητίνες', 'anchor' => 'laurokyd', 'groups' => array(
      array('subtitle' => 'ΑΛΚΥΔΙΚΕΣ ΡΗΤΙΝΕΣ ΜΕΓΑΛΟΥ ΜΗΚΟΥΣ ΛΑΔΙΟΥ', 'name' => 'LAUROKYD®',
        'columns' => lls_seed_labels(array('Προϊόν', 'Μήκος λαδιού', 'Τύπος λαδιού', 'Μη πτητικά', 'Διαλύτης', 'Ιξώδες (25°C)', 'Οξύτητα', 'Χρ. Gardner')),
        'rows' => array(
          lls_seed_values(array('A-688D', '68%', 'SP', '80%', 'D40', '25–50 dPa.s', 'max 12', 'max 4'), 1),
          lls_seed_values(array('A-777', '70%', 'F.A.', '100%', '–', '40–65 dPa.s', '2–10', 'max 6'), 1),
          lls_seed_values(array('F-1700', '70%', 'F.A.', '100%', '–', '50–80 dPa.s', 'max 12', 'max 6'), 1),
          lls_seed_values(array('S-620', '62%', 'S', '60%', 'W.S.', '75–120 dPa.s', 'max 9', 'max 4'), 1),
          lls_seed_values(array('S-652', '65%', 'S', '70%', 'W.S.', '250–330 dPa.s', 'max 12', 'max 4'), 1),
          lls_seed_values(array('S-653', '65%', 'S', '70%', 'W.S.', '40–70 dPa.s', 'max 12', 'max 4'), 1),
          lls_seed_values(array('S-654', '65%', 'S', '70%', 'D40', '220–280 dPa.s', 'max 12', 'max 4'), 1),
        ),
        'applications_columns' => lls_seed_labels(array('Εφαρμογές', 'A-688D', 'A-777', 'F-1700', 'S-620', 'S-652', 'S-653', 'S-654')),
        'applications' => array(
          array('label' => 'Αστάρια ξύλου') + lls_seed_values(array('○', '-', '○', '●', '●', '●', '●'), 2),
          array('label' => 'Αστάρια μετάλλου') + lls_seed_values(array('-', '-', '-', '●', '●', '●', '●'), 2),
          array('label' => 'Οικοδομικά χρώματα στιλπνά') + lls_seed_values(array('●', '-', '●', '●', '●', '●', '●'), 2),
          array('label' => 'Χρώματα χαμηλών ΠΟΕ (VOC)') + lls_seed_values(array('●', '-', '●', '-', '-', '○', '-'), 2),
          array('label' => 'Χρώματα αντοχής στο κιτρίνισμα') + lls_seed_values(array('●', '-', '○', '-', '○', '○', '○'), 2),
          array('label' => 'Ναυτιλιακά χρώματα') + lls_seed_values(array('-', '-', '-', '●', '●', '○', '●'), 2),
          array('label' => 'Διαφανή βερνίκια') + lls_seed_values(array('●', '-', '●', '●', '●', '○', '●'), 2),
          array('label' => 'Μελάνια') + lls_seed_values(array('-', '●', '-', '-', '-', '-', '-'), 2),
        ),
        'note' => 'F.A.: Λιπαρά Οξέα (Fatty Acids). S: Σογιέλαιο (Soybean Oil). SP: Ειδικά Έλαια / Λιπαρά Οξέα (Special Oils / Fatty Acids). W.S.: White Spirit. D40: Shellsol D40 (Shell). T: Τολουόλη (Toluene). X: Ξυλόλη (Xylene).
*Περιεκτικότης αρωματικών στο W.S. = 16–18%', 'tds' => '', 'sds' => ''),
      array('subtitle' => 'ΑΛΚΥΔΙΚΕΣ ΡΗΤΙΝΕΣ ΜΕΣΟΥ ΜΗΚΟΥΣ ΛΑΔΙΟΥ', 'name' => 'LAUROKYD®',
        'columns' => lls_seed_labels(array('Προϊόν', 'Μήκος λαδιού', 'Τύπος λαδιού', 'Μη πτητικά', 'Διαλύτης', 'Ιξώδες (25°C)', 'Οξύτητα', 'Χρ. Gardner')),
        'rows' => array(
          lls_seed_values(array('F-474', '48%', 'F.A.', '55%', 'D40/X', '50–90 dPa.s', 'max 12', 'max 6'), 1),
          lls_seed_values(array('F-482', '48%', 'F.A.', '55%', 'W.S./X', '50–90 dPa.s', 'max 11', 'max 6'), 1),
          lls_seed_values(array('F-484', '48%', 'F.A.', '55%', 'D40/X', '50–90 dPa.s', 'max 11', 'max 6'), 1),
          lls_seed_values(array('F-487', '48%', 'F.A.', '70%', 'X', '30–60 dPa.s', 'max 12', 'max 6'), 1),
          lls_seed_values(array('F-1487', '48%', 'F.A.', '75%', 'X/MP', '30–50 dPa.s', 'max 12', 'max 6'), 1),
          lls_seed_values(array('F-507', '50%', 'F.A.', '70%', 'T', '15–25 dPa.s', 'max 18', 'max 6'), 1),
          lls_seed_values(array('S-504', '50%', 'S', '60%', 'W.S.', '70–100 dPa.s', 'max 12', 'max 5'), 1),
        ),
        'applications_columns' => lls_seed_labels(array('Εφαρμογές', 'F-474', 'F-482', 'F-484', 'F-487', 'F-1487', 'F-507', 'S-504')),
        'applications' => array(
          array('label' => 'Χρώματα επισκευής αυτοκινήτων') + lls_seed_values(array('●', '●', '●', '●', '●', '-', '-'), 2),
          array('label' => 'Χρώματα μηχανών') + lls_seed_values(array('●', '●', '●', '●', '●', '-', '○'), 2),
          array('label' => 'Αστάρια μετάλλου') + lls_seed_values(array('○', '○', '○', '○', '○', '-', '●'), 2),
          array('label' => 'Βιομηχανικά χρώματα') + lls_seed_values(array('●', '●', '●', '●', '●', '●', '●'), 2),
          array('label' => 'Βερνίκια θαλάσσης') + lls_seed_values(array('-', '-', '-', '-', '-', '-', '○'), 2),
          array('label' => 'Χρώματα καλοριφέρ') + lls_seed_values(array('●', '●', '●', '●', '●', '-', '-'), 2),
          array('label' => 'Στόκοι') + lls_seed_values(array('-', '-', '-', '-', '-', '-', '○'), 2),
          array('label' => 'Χρώματα διαγραμμίσεως') + lls_seed_values(array('-', '-', '-', '-', '-', '●', '-'), 2),
        ),
        'note' => 'F.A.: Λιπαρά Οξέα (Fatty Acids). S: Σογιέλαιο (Soybean Oil). SP: Ειδικά Έλαια / Λιπαρά Οξέα (Special Oils / Fatty Acids). W.S.: White Spirit. D40: Shellsol D40 (Shell). T: Τολουόλη (Toluene). X: Ξυλόλη (Xylene). MP: Methoxy Propanol.
*Περιεκτικότης αρωματικών στο W.S. = 16–18%', 'tds' => '', 'sds' => ''),
      array('subtitle' => 'ΑΛΚΥΔΙΚΕΣ ΡΗΤΙΝΕΣ ΜΙΚΡΟΥ ΜΗΚΟΥΣ ΛΑΔΙΟΥ', 'name' => 'LAUROKYD®',
        'columns' => lls_seed_labels(array('Προϊόν', 'Μήκος λαδιού', 'Τύπος λαδιού', 'Μη πτητικά', 'Διαλύτης', 'Ιξώδες (25°C)', 'Οξύτητα', 'Χρ. Gardner')),
        'rows' => array(
          lls_seed_values(array('A-306', '30%', 'SP', '60%', 'X', '40–60” D4/40%', 'max 15', 'max 6'), 1),
          lls_seed_values(array('A-386', '38%', 'F.A./CASTOR', '60%', 'X', '25–50” D4/40%', '15–22', 'max 6'), 1),
          lls_seed_values(array('A-408', '40%', 'DCO', '60%', 'X', '20–35 dPa.s', '16–22', 'max 6'), 1),
          lls_seed_values(array('A-450', '45%', 'CASTOR OIL', '60%', 'X', '5–15 dPa.s', '15–25', 'max 4'), 1),
          lls_seed_values(array('F-320', '32%', 'F.A.', '60%', 'X', '45–70 dPa.s', 'max 12', 'max 6'), 1),
          lls_seed_values(array('F-396', '40%', 'SP', '60%', 'X', '50–80 dPa.s', 'max 12', 'max 6'), 1),
        ),
        'applications_columns' => lls_seed_labels(array('Εφαρμογές', 'A-306', 'A-386', 'A-408', 'A-450', 'F-320', 'F-396')),
        'applications' => array(
          array('label' => 'Ταχυστέγνωτα βιομηχανικά χρώματα αέρος') + lls_seed_values(array('-', '-', '○', '-', '●', '●'), 2),
          array('label' => 'Χρώματα φούρνου') + lls_seed_values(array('-', '-', '●', '●', '○', '-'), 2),
          array('label' => 'Αντισκωριακά χρώματα και αστάρια') + lls_seed_values(array('-', '-', '-', '-', '●', '●'), 2),
          array('label' => 'Λάκκες και στόκοι νίτρου') + lls_seed_values(array('-', '-', '●', '●', '○', '-'), 2),
          array('label' => 'Σήλερ – Σουρφασέρ 2 συστατικών πολυουρεθάνης') + lls_seed_values(array('●', '●', '○', '-', '-', '-'), 2),
          array('label' => 'Τελικά 2 συστ. πολυουρεθάνης') + lls_seed_values(array('●', '●', '●', '○', '-', '-'), 2),
          array('label' => 'Αστάρια αυτοκινήτου φούρνου') + lls_seed_values(array('-', '-', '●', '●', '-', '-'), 2),
          array('label' => 'Χρώματα επισκ. αυτοκινήτων') + lls_seed_values(array('-', '-', '●', '-', '●', '●'), 2),
          array('label' => 'Ξηραινόμενα με οξέα') + lls_seed_values(array('-', '-', '●', '●', '-', '-'), 2),
        ),
        'note' => 'F.A.: Λιπαρά Οξέα (Fatty Acids). S: Σογιέλαιο (Soybean Oil). SP: Ειδικά Έλαια / Λιπαρά Οξέα (Special Oils / Fatty Acids). W.S.: White Spirit. D40: Shellsol D40 (Shell). T: Τολουόλη (Toluene). X: Ξυλόλη (Xylene). MP: Methoxy Propanol.', 'tds' => '', 'sds' => ''),
    )),
    array('title' => 'Ακρυλικές ρητίνες', 'anchor' => 'laurocryl', 'groups' => array(
      array('subtitle' => 'ΑΚΡΥΛΙΚΕΣ ΡΗΤΙΝΕΣ ΔΙΑΛΥΤΟΥ | ΘΕΡΜΟΠΛΑΣΤΙΚΕΣ', 'name' => 'LAUROCRYL®',
        'columns' => lls_seed_labels(array('Προϊόν', 'Μη πτητικά', 'Διαλύτης', 'Ιξώδες (25°C)', 'Οξύτητα')),
        'rows' => array(
          lls_seed_values(array('B-516', '60%', 'Ξυλόλη', '30–90 dPa.s', 'max 7'), 1),
          lls_seed_values(array('B-700', '60%', 'Τολουόλη', '20–50 dPa.s', 'max 18'), 1),
          lls_seed_values(array('B-711', '60%', 'Ξυλόλη', '30–90 dPa.s', 'max 18'), 1),
          lls_seed_values(array('B-731', '60%', 'Οξικός βουτυλεστέρας', '40–90 dPa.s', 'max 18'), 1),
          lls_seed_values(array('B-800', '60%', 'White Spirit*', '80–120 dPa.s', 'max 5'), 1),
          lls_seed_values(array('B-900', '60%', 'Shellsol D40', '45–85 dPa.s', 'max 5'), 1),
        ),
        'applications_columns' => lls_seed_labels(array('Εφαρμογές', 'B-516', 'B-700', 'B-711', 'B-731', 'B-800', 'B-900')),
        'applications' => array(
          array('label' => 'Αστάρια τοίχου') + lls_seed_values(array('●', '-', '-', '-', '●', '●'), 2),
          array('label' => 'Βερνίκι πέτρας') + lls_seed_values(array('●', '-', '-', '-', '-', '-'), 2),
          array('label' => 'Χρώματα σπρέι') + lls_seed_values(array('●', '-', '●', '●', '-', '-'), 2),
          array('label' => 'Χρώματα διαγραμμίσεως οδών') + lls_seed_values(array('-', '●', '●', '●', '-', '-'), 2),
          array('label' => 'Χρώματα τοίχου') + lls_seed_values(array('-', '-', '-', '-', '●', '●'), 2),
        ),
        'note' => '*Περιεκτικότης αρωματικών στο W.S. = 16–18%', 'tds' => '', 'sds' => ''),
    )),
    array('title' => 'Γαλακτώματα', 'anchor' => 'galaktomata', 'groups' => array(
    )),
    array('title' => 'Διασπορές', 'anchor' => 'diaspores', 'groups' => array(
    )),
    array('title' => 'LABSA', 'anchor' => 'labsa', 'groups' => array(
    )),
    array('title' => 'SLES (70% & 27%)', 'anchor' => 'sles', 'groups' => array(
    )),
    array('title' => 'Θειικό οξύ 98%', 'anchor' => 'theiiko-oxy', 'groups' => array(
    )),
    array('title' => 'Υγρή αμμωνία 25%', 'anchor' => 'ygri-ammonia', 'groups' => array(
    )),
    array('title' => 'Νιτρικό οξύ 60%', 'anchor' => 'nitriko-oxy', 'groups' => array(
    )),
    array('title' => 'Υδρύαλος', 'anchor' => 'ydryalos', 'groups' => array(
    )),
  );

}

function lls_seed_products()
{
  $id = lls_seed_page('Προϊόντα LLS', 'proionta', 'products.php');
  if (!$id) {
    return;
  }

  // LAUROKYD® / LAUROCRYL® now open inside the Products page (#laurokyd, #laurocryl),
  // so the empty pages created by an earlier run are moved to the trash.
  foreach (array('laurokyd', 'laurocryl') as $slug) {
    $page = get_page_by_path('proionta/' . $slug);
    if ($page && trim($page->post_content) === '') {
      wp_trash_post($page->ID);
    }
  }

  lls_seed_fill('hero__products', array(
    'heading' => 'ΠΡΟΪΟΝΤΑ<br>LAMDA LAMDA SOLUTIONS',
    'text'    => 'Τα ιδιόκτητα προϊόντα της LAMDA LAMDA SOLUTIONS αποτελούν τον πυρήνα της παραγωγικής μας δραστηριότητας.',
    'image'   => lls_seed_image('products/hero.webp'),
  ), $id);

  lls_seed_fill('list__products', array(
    'heading' => 'Προϊόντα:',
    'list'    => lls_seed_products_list(),
  ), $id);
}

// Move the product list of the Products page into "Προϊόντα" entries (one per category), once.
function lls_seed_product_posts()
{
  if (!post_type_exists('lls_product')) {
    return false;
  }

  $existing = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => 1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));
  if ($existing) {
    return;
  }

  // Take what is on the Products page now (it may have been edited), else the Figma content
  $list = array();
  $page_id = lls_seed_page_id('proionta');
  if ($page_id) {
    $products = get_field('list__products', $page_id);
    if (is_array($products) && !empty($products['list'])) {
      $list = $products['list'];
    }
  }
  if (!$list) {
    $list = lls_seed_products_list();
  }

  foreach ($list as $index => $category) {
    $post_id = wp_insert_post(array(
      'post_type'   => 'lls_product',
      'post_status' => 'publish',
      'post_title'  => $category['title'],
      'post_name'   => sanitize_title($category['anchor']),
      'menu_order'  => $index,
    ));
    if (!$post_id || is_wp_error($post_id)) {
      continue;
    }

    update_field('field_ccb908bf463f', $category['anchor'], $post_id);

    $groups = array();
    if (!empty($category['groups'])) {
      $groups = $category['groups'];
    }
    foreach ($groups as $group_index => $group) {
      foreach (array('tds', 'sds') as $file) {
        if (empty($group[$file])) {
          continue;
        }
        if (is_array($group[$file])) {
          $groups[$group_index][$file] = $group[$file]['ID'];
        } elseif (!is_numeric($group[$file])) {
          $groups[$group_index][$file] = attachment_url_to_postid($group[$file]);
        }
      }
    }
    update_field('field_ee2319dce7f3', $groups, $post_id);
  }
}

function lls_seed_sectors()
{
  $id = lls_seed_page('Τομείς', 'tomeis', 'sectors.php');
  if (!$id) {
    return;
  }

  lls_seed_fill('hero__sectors', array(
    'heading' => 'ΤΟΜΕΙΣ<br>ΔΡΑΣΤΗΡΙΟΤΗΤΑΣ',
    'text'    => '',
    'image'   => lls_seed_image('sectors/hero.webp'),
  ), $id);

  lls_seed_fill('intro__sectors', array(
    'heading' => 'Η LAMDA LAMDA SOLUTIONS',
    'list'    => array(
      array('text' => 'Λειτουργεί σύγχρονες μονάδες παραγωγής ρητινών, διασπορών και πρώτων υλών απορρυπαντικών (SLES 70%, SLES 27%, LABSA) στην Ελλάδα, καλύπτοντας την εγχώρια και διεθνή αγορά.'),
      array('text' => 'Με έμφαση στη φροντίδα της ποιότητας, ελέγχουμε κάθε στάδιο, από την παραγωγή έως τη διανομή, διασφαλίζοντας σταθερότητα, απόδοση και βιωσιμότητα.'),
      array('text' => 'Αξιοποιώντας το εξειδικευμένο προσωπικό μας και τα πλήρως εξοπλισμένα εργαστήριά μας, οι τεχνικές και εμπορικές ομάδες μας συνεργάζονται στενά για την ανάπτυξη ολοκληρωμένων και προσαρμοσμένων λύσεων.'),
    ),
    'images'  => array(
      array('image' => lls_seed_image('sectors/intro-factory.webp')),
      array('image' => lls_seed_image('sectors/intro-lab.webp')),
      array('image' => lls_seed_image('sectors/intro-team.webp')),
    ),
  ), $id);

  lls_seed_fill('sectors__sectors', array(
    'products_label' => 'Προϊόντα:',
    'list'           => array(
      array(
        'title'    => 'Χρώματα, Επιχρίσματα & Συγκολλητικά',
        'banner'   => lls_seed_image('sectors/banner-paints.webp'),
        'text'     => '',
        'image'    => '',
        'products' => array(array('item' => 'Αλκυδικές ρητίνες'), array('item' => 'Γαλακτώματα'), array('item' => 'Διοξείδιο Τιτανίου'), array('item' => 'Ακρυλικές ρητίνες'), array('item' => 'Διασπορές'), array('item' => 'Οξείδια Σιδήρου'), array('item' => 'Οργανικά Πιγμέντα'), array('item' => 'Διαλύτες'), array('item' => 'Διάφορα Μονομερή')),
      ),
      array(
        'title'    => 'Απορρυπαντικά & καλλυντικά',
        'banner'   => lls_seed_image('sectors/banner-detergents.webp'),
        'text'     => "Με βασικούς πυλώνες την παραγωγή LABSA και SLES (70% & 27%) η LAMDA LAMDA SOLUTIONS υποστηρίζει τη βιομηχανία απορρυπαντικών και προϊόντων προσωπικής φροντίδας, προσφέροντας προϊόντα υψηλής ποιότητας με σταθερή απόδοση.\n\nΕστιάζουμε στη συνεχή εξέλιξη σε τεχνικό, περιβαλλοντικό και λειτουργικό επίπεδο, ανταποκρινόμενοι στις σύγχρονες απαιτήσεις της αγοράς.\n\nΜε δέσμευση στη βιώσιμη ανάπτυξη και την υπεύθυνη λειτουργία, επενδύουμε διαρκώς στη βελτίωση των διαδικασιών και των προϊόντων μας.",
        'image'    => lls_seed_image('sectors/detergents.webp'),
        'products' => array(array('item' => 'LABSA'), array('item' => 'SLES 70%'), array('item' => 'SLES 27%'), array('item' => 'Κοκαμίδια'), array('item' => 'Αντιαφριστικά'), array('item' => 'Αρώματα'), array('item' => 'Καυστική σόδα υγρή 50%'), array('item' => 'EDTA'), array('item' => 'Γλυκερίνη'), array('item' => 'Ισοπροπυλική αλκοόλη'), array('item' => 'Τριαιθανολαμίνη'), array('item' => 'Κιτρικό οξύ'), array('item' => 'Υπερκαρβονικό νάτριο'), array('item' => 'Butyl glycol'), array('item' => 'Butyl diglycol'), array('item' => 'Φωσφορικό οξύ'), array('item' => 'Μπεταΐνες')),
      ),
      array(
        'title'    => 'Πρώτες ύλες Πολυμερών',
        'banner'   => lls_seed_image('sectors/banner-polymers.webp'),
        'text'     => "Με ισχυρή και πολυετή πείρα στον χώρο των πλαστικών πρώτων υλών, η LAMDA LAMDA SOLUTIONS προσφέρει πολυμερή από αξιόπιστους και πιστοποιημένους παραγωγούς, καλύπτοντας ένα ευρύ φάσμα βιομηχανικών εφαρμογών.\n\nΣτόχος μας είναι να παρέχουμε λύσεις που συνδυάζουν ποιότητα, σταθερή απόδοση και ανταγωνιστικό κόστος, ανταποκρινόμενοι στις ανάγκες της σύγχρονης παραγωγής.\n\nΠαρακολουθούμε συνεχώς τις εξελίξεις της αγοράς και επενδύουμε σε νέες τάσεις και υλικά που συμβάλλουν σε ένα πιο βιώσιμο και αποδοτικό μέλλον.",
        'image'    => lls_seed_image('sectors/polymers.webp'),
        'products' => array(array('item' => 'LDPE'), array('item' => 'LLDPE'), array('item' => 'HDPE'), array('item' => 'mLLDPE'), array('item' => 'PP (homo, copo, random)'), array('item' => 'PET'), array('item' => 'PVC')),
      ),
      array(
        'title'    => 'Πρόσθετα τροφίμων',
        'banner'   => lls_seed_image('sectors/banner-food.webp'),
        'text'     => 'Προσφέρουμε εξειδικευμένες πρώτες ύλες και πρόσθετα που υποστηρίζουν τη σύγχρονη παραγωγή τροφίμων, με έμφαση στην ποιότητα, την ασφάλεια και τη σταθερότητα.',
        'image'    => lls_seed_image('sectors/food.webp'),
        'products' => array(array('item' => 'Ανθρακικά άλατα'), array('item' => 'Αντιαφριστικά'), array('item' => 'Αντιοξειδωτικά'), array('item' => 'Διαυγαστικοί παράγοντες και βοηθήματα φιλτραρίσματος'), array('item' => 'Αρώματα και ενισχυτικά γεύσης'), array('item' => 'Γαλακτικό οξύ'), array('item' => 'Γαλακτωματοποιητές, σταθεροποιητές, πυκνωτικά μέσα'), array('item' => 'Κιτρικά άλατα'), array('item' => 'Παράγοντες οξύνισης')),
      ),
    ),
  ), $id);
}

function lls_seed_responsibility()
{
  $id = lls_seed_page('Εταιρική Υπευθυνότητα', 'etairiki-ypeythynotita', 'responsibility.php');
  if (!$id) {
    return;
  }

  lls_seed_fill('hero__responsibility', array(
    'heading' => 'ΕΤΑΙΡΙΚΗ<br>ΥΠΕΥΘΥΝΟΤΗΤΑ',
    'text'    => '',
    'image'   => lls_seed_image('csr/hero-v3.webp'),
  ), $id);

  lls_seed_fill('intro__responsibility', array(
    'heading' => 'Η βιωσιμότητα αποτελεί βασικό άξονα της στρατηγικής της LAMDA LAMDA SOLUTIONS.',
    'text'    => 'Λειτουργούμε με υπευθυνότητα, ενσωματώνοντας πρακτικές που διασφαλίζουν την προστασία του περιβάλλοντος, την ασφάλεια των εργαζομένων μας και τη συνεχή βελτίωση των διαδικασιών μας.',
    'image'   => lls_seed_image('csr/intro-lab.webp'),
  ), $id);

  lls_seed_fill('blocks__responsibility', array(
    'list' => array(
      array(
        'heading' => 'Υγεία & Ασφάλεια<br>στην Εργασία',
        'text'    => "<strong>Προτεραιότητά μας</strong> η διατήρηση ενός ασφαλούς και σύγχρονου εργασιακού περιβάλλοντος.",
        'image'   => lls_seed_image('csr/health-v2.webp'),
        'items'   => array(
          array('icon' => lls_seed_image('csr/icon-health-1.webp'), 'text' => 'Η πρόληψη ατυχημάτων και επαγγελματικών κινδύνων'),
          array('icon' => lls_seed_image('csr/icon-health-2.webp'), 'text' => 'Η διασφάλιση της υγείας και ευημερίας των εργαζομένων'),
          array('icon' => lls_seed_image('csr/icon-health-3.webp'), 'text' => 'Η συνεχής βελτίωση των συνθηκών εργασίας'),
        ),
        'closing' => '',
      ),
      array(
        'heading' => 'Περιβαλλοντική Υπευθυνότητα',
        'text'    => "Λειτουργούμε με σεβασμό προς το περιβάλλον, υιοθετώντας πρακτικές που στοχεύουν:",
        'image'   => lls_seed_image('csr/environment-v2.webp'),
        'items'   => array(
          array('icon' => lls_seed_image('csr/icon-environment-1.webp'), 'text' => 'Στη μείωση του περιβαλλοντικού αποτυπώματος'),
          array('icon' => lls_seed_image('csr/icon-environment-2.webp'), 'text' => 'Στην πρόληψη της ρύπανσης'),
          array('icon' => lls_seed_image('csr/icon-environment-3.webp'), 'text' => 'Στη συνεχή βελτίωση των παραγωγικών διαδικασιών'),
        ),
        'closing' => '',
      ),
      array(
        'heading' => 'Διαχείριση Ενέργειας',
        'text'    => "Εστιάζουμε στη βελτιστοποίηση της ενεργειακής απόδοσης, εφαρμόζοντας λύσεις που συμβάλλουν:",
        'image'   => lls_seed_image('csr/energy-v2.webp'),
        'items'   => array(
          array('icon' => lls_seed_image('csr/icon-energy-1.webp'), 'text' => 'Στην εξοικονόμηση ενέργειας'),
          array('icon' => lls_seed_image('csr/icon-energy-2.webp'), 'text' => 'Στη χρήση πιο αποδοτικών μεθόδων παραγωγής'),
          array('icon' => lls_seed_image('csr/icon-energy-3.webp'), 'text' => 'Στη μείωση της κατανάλωσης πόρων'),
        ),
        'closing' => '',
      ),
      array(
        'heading' => 'Ποιότητα & Συμμόρφωση',
        'text'    => "Η ποιότητα αποτελεί αναπόσπαστο μέρος της λειτουργίας της LAMDA LAMDA SOLUTIONS.\n\nΔιασφαλίζουμε ότι οι διαδικασίες και τα προϊόντα μας ανταποκρίνονται στα ισχύοντα πρότυπα και κανονισμούς, με στόχο:",
        'image'   => lls_seed_image('csr/quality-v2.webp'),
        'items'   => array(
          array('icon' => lls_seed_image('csr/icon-quality-1.webp'), 'text' => 'Τη σταθερή ποιότητα'),
          array('icon' => lls_seed_image('csr/icon-quality-2.webp'), 'text' => 'Τη διαφάνεια και ιχνηλασιμότητα'),
          array('icon' => lls_seed_image('csr/icon-quality-3.webp'), 'text' => 'Τη συνεχή βελτίωση'),
        ),
        'closing' => 'Στόχος μας είναι η ανάπτυξη με σεβασμό προς το περιβάλλον, την κοινωνία και τους ανθρώπους.',
      ),
      array(
        'heading' => 'Πιστεύουμε στην Αειφορία',
        'text'    => "<strong>Δέσμευσή μας</strong> είναι να παρακολουθούμε στενά τις εξελίξεις στη βιωσιμότητα, να προσαρμοζόμαστε στις δυναμικές αλλαγές και τις προκλήσεις της εποχής μας και να συνδέουμε σταθερά την επωνυμία μας με την πρόοδο της Ευρωπαϊκής αγοράς στον κλάδο.",
        'image'   => lls_seed_image('csr/sustainability-v2.webp'),
        'items'   => array(),
        'closing' => '',
      ),
    ),
  ), $id);
}

function lls_seed_contact()
{
  $id = lls_seed_page('Επικοινωνία', 'epikoinonia', 'contact.php');
  if (!$id) {
    return;
  }

  lls_seed_fill('hero__contact', array(
    'heading' => 'Επικοινωνία',
    'text'    => 'Είμαστε στη διάθεσή σας για οποιαδήποτε πληροφορία ή συνεργασία. Επικοινωνήστε μαζί μας για να βρούμε μαζί τη λύση που σας ταιριάζει.',
    'image'   => lls_seed_image('contact/background.webp'),
  ), $id);

  lls_seed_fill('map__contact', array(
    'image' => lls_seed_image('contact/map.webp'),
    'link'  => '',
  ), $id);
}

// Ninja Forms: create the contact form of the design and put its shortcode on the Contact page.
// Returns false while Ninja Forms is not active, so the step runs again once it is.
function lls_seed_ninja_form()
{
  if (!function_exists('Ninja_Forms')) {
    return false;
  }
  $page_id = lls_seed_page('Επικοινωνία', 'epikoinonia', 'contact.php');
  if (!$page_id) {
    return false;
  }

  $existing = get_field('form__contact', $page_id);
  if ($existing && !empty($existing['shortcode'])) {
    return true;
  }

  $form = Ninja_Forms()->form()->get();
  $form->update_settings(array(
    'title'          => 'Επικοινωνία',
    'show_title'     => 0,
    'clear_complete' => 1,
    'hide_complete'  => 1,
    'default_label_pos' => 'hidden',
  ));
  $form->save();
  $form_id = $form->get_id();

  $fields = array(
    array('type' => 'textbox', 'key' => 'name', 'label' => 'Ονοματεπώνυμο', 'placeholder' => 'ΟΝΟΜΑΤΕΠΩΝΥΜΟ*', 'required' => 1, 'label_pos' => 'hidden'),
    array('type' => 'email', 'key' => 'email', 'label' => 'Email', 'placeholder' => 'EMAIL*', 'required' => 1, 'label_pos' => 'hidden'),
    array('type' => 'phone', 'key' => 'phone', 'label' => 'Τηλέφωνο', 'placeholder' => 'ΤΗΛΕΦΩΝΟ', 'required' => 0, 'label_pos' => 'hidden'),
    array('type' => 'textbox', 'key' => 'subject', 'label' => 'Θέμα', 'placeholder' => 'ΘΕΜΑ*', 'required' => 1, 'label_pos' => 'hidden'),
    array('type' => 'textarea', 'key' => 'message', 'label' => 'ΜΗΝΥΜΑ', 'required' => 1, 'label_pos' => 'above'),
    array('type' => 'checkbox', 'key' => 'privacy', 'label' => 'Έχω ενημερωθεί για την Πολιτική Απορρήτου της εταιρείας', 'required' => 1, 'label_pos' => 'right', 'checked_value' => 'Ναι', 'unchecked_value' => 'Όχι'),
    array('type' => 'html', 'key' => 'required_note', 'label' => 'Σημείωση', 'default' => '*ΥΠΟΧΡΕΩΤΙΚΑ ΠΕΔΙΑ', 'label_pos' => 'hidden'),
    array('type' => 'submit', 'key' => 'submit', 'label' => 'ΑΠΟΣΤΟΛΗ', 'processing_label' => 'ΑΠΟΣΤΟΛΗ…'),
  );
  foreach ($fields as $order => $settings) {
    $settings['order'] = $order + 1;
    $field = Ninja_Forms()->form($form_id)->field()->get();
    $field->update_settings($settings);
    $field->save();
  }

  $actions = array(
    array('type' => 'save', 'label' => 'Αποθήκευση υποβολής', 'active' => 1),
    array(
      'type'          => 'email',
      'label'         => 'Email προς την εταιρεία',
      'active'        => 1,
      'to'            => '{wp:admin_email}',
      'reply_to'      => '{field:email}',
      'email_subject' => 'Νέο μήνυμα από τη φόρμα επικοινωνίας: {field:subject}',
      'email_message' => '{all_fields_table}',
      'email_format'  => 'html',
    ),
    array('type' => 'successmessage', 'label' => 'Μήνυμα επιτυχίας', 'active' => 1, 'success_msg' => '<p>Ευχαριστούμε! Το μήνυμά σας στάλθηκε.</p>'),
  );
  foreach ($actions as $settings) {
    $action = Ninja_Forms()->form($form_id)->action()->get();
    $action->update_settings($settings);
    $action->save();
  }

  if (class_exists('WPN_Helper') && method_exists('WPN_Helper', 'build_nf_cache')) {
    WPN_Helper::build_nf_cache($form_id);
  }

  update_field('form__contact', array('shortcode' => '[ninja_form id=' . $form_id . ']'), $page_id);
  return true;
}

// Replace the files of images that were already uploaded with the new versions from the theme
// (same attachment, same URL), e.g. the hero images re-exported at double resolution.
function lls_seed_refresh_image($relative_path)
{
  $existing = get_posts(array(
    'post_type'      => 'attachment',
    'post_status'    => 'any',
    'posts_per_page' => 1,
    'fields'         => 'ids',
    'meta_key'       => '_lls_seed_source',
    'meta_value'     => $relative_path,
  ));
  if (!$existing) {
    return; // Not uploaded yet: the normal steps upload the new file
  }

  $source = get_template_directory() . '/assets/img/content/' . $relative_path;
  $target = get_attached_file($existing[0]);
  if (!file_exists($source) || !$target) {
    return;
  }

  require_once ABSPATH . 'wp-admin/includes/image.php';
  copy($source, $target);
  wp_update_attachment_metadata($existing[0], wp_generate_attachment_metadata($existing[0], $target));
}

function lls_seed_hero_images_2x()
{
  $paths = array(
    'company/hero.webp',
    'products/hero.webp',
    'news/hero.webp',
    'sectors/hero.webp',
    'csr/hero.webp',
    'contact/background.webp',
  );
  foreach ($paths as $path) {
    lls_seed_refresh_image($path);
  }
}

// Privacy Policy + Terms of Use pages and the Legal menu (footer, bottom right)
function lls_seed_legal()
{
  $placeholder = '<p>Το κείμενο θα προστεθεί σύντομα.</p>';

  $privacy = lls_seed_page('Πολιτική Απορρήτου', 'politiki-aporritou', 'plain-text.php');
  $terms = lls_seed_page('Όροι Χρήσης', 'oroi-xrisis', 'plain-text.php');

  foreach (array($privacy, $terms) as $id) {
    if ($id && trim(get_post_field('post_content', $id)) === '') {
      wp_update_post(array('ID' => $id, 'post_content' => $placeholder));
    }
  }

  // WordPress' own Privacy Policy setting (used by plugins, cookie banners)
  $current = (int) get_option('wp_page_for_privacy_policy');
  if ($privacy && (!$current || get_post_status($current) !== 'publish')) {
    update_option('wp_page_for_privacy_policy', $privacy);
  }

  lls_seed_menu('Legal', 'legal', array(
    'Πολιτική Απορρήτου' => 'politiki-aporritou',
    'Όροι Χρήσης'        => 'oroi-xrisis',
  ));
}

// CSR hero: the graphic was made smaller so it does not reach the menu
function lls_seed_csr_hero_smaller()
{
  lls_seed_refresh_image('csr/hero.webp');
}

// Like lls_seed_refresh_image, but under a new file name: browsers and the server
// cache keep showing the old picture when the URL stays the same.
function lls_seed_refresh_image_renamed($relative_path)
{
  $existing = get_posts(array(
    'post_type'      => 'attachment',
    'post_status'    => 'any',
    'posts_per_page' => 1,
    'fields'         => 'ids',
    'meta_key'       => '_lls_seed_source',
    'meta_value'     => $relative_path,
  ));
  if (!$existing) {
    return;
  }

  $source = get_template_directory() . '/assets/img/content/' . $relative_path;
  $current = get_attached_file($existing[0]);
  if (!file_exists($source) || !$current) {
    return;
  }

  $info = pathinfo($current);
  $base = preg_replace('/-v\d+$/', '', $info['filename']);
  $target = $info['dirname'] . '/' . $base . '-v' . time() . '.' . $info['extension'];

  require_once ABSPATH . 'wp-admin/includes/image.php';
  if (!copy($source, $target)) {
    return;
  }
  update_attached_file($existing[0], $target);
  wp_update_attachment_metadata($existing[0], wp_generate_attachment_metadata($existing[0], $target));
}

function lls_seed_csr_hero_new_name()
{
  lls_seed_refresh_image_renamed('csr/hero.webp');
}

// CSR hero: upload the new picture as a new file and point the page at it,
// unless someone already picked another picture in the dashboard.
function lls_seed_swap_csr_hero($from_paths, $to_path)
{
  $page_id = lls_seed_page_id('etairiki-ypeythynotita');
  if (!$page_id) {
    return false;
  }

  $current = (int) get_post_meta($page_id, 'hero__responsibility_image', true);
  if ($current) {
    $source = get_post_meta($current, '_lls_seed_source', true);
    if (!in_array($source, $from_paths, true)) {
      return; // A different picture was chosen by hand: keep it
    }
  }

  $new = lls_seed_image($to_path);
  if (!$new) {
    return false;
  }
  update_post_meta($page_id, 'hero__responsibility_image', $new);
  update_post_meta($page_id, '_hero__responsibility_image', 'field_6039192676a73');
}

function lls_seed_csr_hero_v2()
{
  return lls_seed_swap_csr_hero(array('csr/hero.webp'), 'csr/hero-v2.webp');
}

// Graphic a bit larger and higher than v2, still clear of the menu
function lls_seed_csr_hero_v3()
{
  return lls_seed_swap_csr_hero(array('csr/hero.webp', 'csr/hero-v2.webp'), 'csr/hero-v3.webp');
}

// CSR block photos: cleaner edges (no pieces of the neighbouring photos) and
// the quality photo without the "Quality POOR -> TOP" graphic.
// Swaps a block photo only if it is still the one the seeder put there.
function lls_seed_csr_photos_v2()
{
  $page_id = lls_seed_page_id('etairiki-ypeythynotita');
  if (!$page_id) {
    return false;
  }

  $rows = (int) get_post_meta($page_id, 'blocks__responsibility_list', true);
  for ($i = 0; $i < $rows; $i++) {
    $key = 'blocks__responsibility_list_' . $i . '_image';
    $current = (int) get_post_meta($page_id, $key, true);
    if (!$current) {
      continue;
    }
    $source = get_post_meta($current, '_lls_seed_source', true);
    if (!preg_match('#^csr/(health|environment|energy|quality|sustainability)\.webp$#', $source, $match)) {
      continue; // Chosen by hand: keep it
    }
    $new = lls_seed_image('csr/' . $match[1] . '-v2.webp');
    if ($new) {
      update_post_meta($page_id, $key, $new);
      update_post_meta($page_id, '_' . $key, 'field_3a15f316c1bd5');
    }
  }
}

/* ---------- Client corrections, November 2026 ---------- */

// Text fixes on content that is already in the database (the seeder only fills empty fields).
// Each change is a targeted replacement of the old wording, so anything edited by hand is left alone.
function lls_seed_fixes_nov_2026()
{
  $pages = array();
  foreach (array('etairiki-ypeythynotita', 'tomeis', 'epikoinonia') as $slug) {
    $id = lls_seed_page_id($slug);
    if ($id) {
      $pages[] = $id;
    }
  }
  if (!$pages) {
    return false;
  }

  // Substrings: replaced wherever they appear in the pages' fields
  $replace = array(
    'διασφαλίζοντας, απόδοση σταθερότητα και βιωσιμότητα' => 'διασφαλίζοντας σταθερότητα, απόδοση και βιωσιμότητα',
    '<strong>Προτεραιότητά μας η διατήρηση ενός ασφαλούς και σύγχρονου</strong>' => '<strong>Προτεραιότητά μας</strong> η διατήρηση ενός ασφαλούς και σύγχρονου',
    '<strong>Δέσμευσή μας είναι να παρακολουθούμε στενά τις εξελίξεις στη</strong>' => '<strong>Δέσμευσή μας</strong> είναι να παρακολουθούμε στενά τις εξελίξεις στη',
    'Επικοινωνήστε μαζί μας για να συζητήσουμε πώς μπορούμε να υποστηρίξουμε το επόμενο σας project.' => 'Είμαστε στη διάθεσή σας για οποιαδήποτε πληροφορία ή συνεργασία. Επικοινωνήστε μαζί μας για να βρούμε μαζί τη λύση που σας ταιριάζει.',
  );
  // Whole values: replaced only when the field holds exactly this text
  $exact = array(
    'Διαυγαστικοί παράγοντες βοηθήματα φιλτραρίσματος' => 'Διαυγαστικοί παράγοντες και βοηθήματα φιλτραρίσματος',
    'Ταχυστεγνωτά βιομηχανικά χρώματα αέρος' => 'Ταχυστέγνωτα βιομηχανικά χρώματα αέρος',
    'Χρώματα χαμηλών VOC' => 'Χρώματα χαμηλών ΠΟΕ (VOC)',
  );

  $products = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));

  foreach (array_merge($pages, $products) as $post_id) {
    foreach (get_post_meta($post_id) as $key => $values) {
      if (strpos($key, '_') === 0 || count($values) !== 1 || !is_string($values[0])) {
        continue;
      }
      $value = $values[0];
      if (isset($exact[$value])) {
        $new = $exact[$value];
      } else {
        $new = str_replace(array_keys($replace), array_values($replace), $value);
      }
      if ($new !== $value) {
        update_post_meta($post_id, $key, $new);
      }
    }
  }

  foreach ($products as $post_id) {
    lls_seed_fix_alkyd_tables($post_id);
  }

  // CSR intro photo: the version where all four wear safety glasses (same photo as on the Sectors page)
  $csr = lls_seed_page_id('etairiki-ypeythynotita');
  if ($csr) {
    $current = (int) get_post_meta($csr, 'intro__responsibility_image', true);
    if ($current && get_post_meta($current, '_lls_seed_source', true) === 'csr/intro-lab.webp') {
      $new = lls_seed_image('sectors/intro-lab.webp');
      if ($new) {
        update_post_meta($csr, 'intro__responsibility_image', $new);
      }
    }
  }

  // Menu: "Προϊόντα LLS" as in the footer
  $items = get_posts(array(
    'post_type'        => 'nav_menu_item',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'title'            => 'Προϊόντα',
    'suppress_filters' => true,
  ));
  foreach ($items as $item) {
    if ($item->post_title === 'Προϊόντα') {
      wp_update_post(array('ID' => $item->ID, 'post_title' => 'Προϊόντα LLS'));
    }
  }

  // Site title, and keep the demo out of search engines (switch back on when the site moves to lamdalamdasolutions.com)
  update_option('blogname', 'LAMDA LAMDA SOLUTIONS');
  update_option('blog_public', '0');
}

// Alkyd tables: Latin X / T in the solvent column, A-450 "○" for 2K polyurethane finishes, one legend style
function lls_seed_fix_alkyd_tables($post_id)
{
  $base = 'F.A.: Λιπαρά Οξέα (Fatty Acids). S: Σογιέλαιο (Soybean Oil). SP: Ειδικά Έλαια / Λιπαρά Οξέα (Special Oils / Fatty Acids). W.S.: White Spirit. D40: Shellsol D40 (Shell). T: Τολουόλη (Toluene). X: Ξυλόλη (Xylene).';
  $star = '*Περιεκτικότης αρωματικών στο W.S. = 16–18%';

  foreach (get_post_meta($post_id) as $key => $values) {
    if (count($values) !== 1 || !is_string($values[0])) {
      continue;
    }
    $value = $values[0];

    // Solvent cells written with Greek capitals (Χ = chi, Τ = tau)
    if (preg_match('/^groups_\d+_rows_\d+_value_\d+$/', $key)) {
      $latin = strtr($value, array('Χ' => 'X', 'Τ' => 'T'));
      if (in_array($value, array('Χ', 'Τ'), true) || preg_match('/^D40\/[ΧΤ]$/u', $value)) {
        update_post_meta($post_id, $key, $latin);
      }
    }

    // Legends under the tables
    if (preg_match('/^groups_\d+_note$/', $key) && strpos($value, 'F.A.: Λιπαρά Οξέα') !== false) {
      $new = $base;
      if (strpos($value, 'MP: Methoxy') !== false) {
        $new .= ' MP: Methoxy Propanol.';
      }
      if (strpos($value, 'Περιεκτικότης') !== false) {
        $new .= "\n" . $star;
      }
      if ($new !== $value) {
        update_post_meta($post_id, $key, $new);
      }
    }

    // Short oil applications: "Τελικά 2 συστ. πολυουρεθάνης", column A-450 (value_5) is ○
    if (preg_match('/^(groups_\d+_applications_\d+)_label$/', $key, $match) && trim(wp_strip_all_tags($value)) === 'Τελικά 2 συστ. πολυουρεθάνης') {
      $cell = $match[1] . '_value_5';
      $group_rows = preg_replace('/_applications_\d+$/', '_rows', $match[1]);
      // Only in the short oil table: its first product is A-306
      if (get_post_meta($post_id, $group_rows . '_0_value_1', true) === 'A-306' && get_post_meta($post_id, $cell, true) === '●') {
        update_post_meta($post_id, $cell, '○');
      }
    }
  }
}

// The two news items sent by the client (Greek)
function lls_seed_news_nov_2026_items()
{
  return array(
    array(
      'slug'    => 'coating-forum-2027',
      'title'   => 'Η LAMDA LAMDA SOLUTIONS συμμετέχει στο COATING FORUM 27 ως Lead Partner',
      'content' => '<p>Το <strong>Coating Forum</strong>, το κορυφαίο συνέδριο για τη βιομηχανία χρωμάτων, δομικών υλικών και βιώσιμης κατασκευής στην Ελλάδα, επιστρέφει δυναμικά στις <strong>19 Φεβρουαρίου 2027</strong> στο <strong>Μέγαρο Μουσικής Αθηνών</strong>, υπό τη διοργάνωση του <strong>Institute of Coating Technologies</strong>. Μετά από τρεις διαδοχικές επιτυχημένες διοργανώσεις με υψηλή συμμετοχή και ισχυρή απήχηση στην αγορά, το Coating Forum συνεχίζει να αποτελεί σημείο αναφοράς για τον κλάδο, συγκεντρώνοντας κορυφαία στελέχη επιχειρήσεων, επιστήμονες, μηχανικούς, παραγωγούς, και εκπροσώπους της αγοράς.</p>

<p>Στο <strong>Coating Forum 2027</strong> θα δοθούν απαντήσεις στα κρίσιμα ερωτήματα που διαμορφώνουν το μέλλον του κλάδου, ενώ κορυφαίοι εκπρόσωποι της αγοράς, της επιστημονικής κοινότητας και της βιομηχανίας θα αναλύσουν τις σύγχρονες προκλήσεις, τις τεχνολογικές εξελίξεις και τις νέες στρατηγικές που επηρεάζουν τη βιομηχανία χρωμάτων και τις βιώσιμες κατασκευές.</p>',
      'en' => array(
        'slug'    => 'coating-forum-2027-en',
        'title'   => 'LAMDA LAMDA SOLUTIONS participates in COATING FORUM 2027 as a Lead Partner',
        'content' => '<p>The <strong>Coating Forum</strong> is the premier conference for paints &amp; coatings, construction materials, and sustainable construction industry in Greece.</p>

<p>Following three consecutive events marked by strong engagement and high-level participation across the coatings, construction materials, and sustainable construction industry, <strong>Coating Forum 2027</strong> returns on <strong>February 19, 2027</strong>, at the <strong>Megaron Athens Concert Hall</strong>, organized by the <strong>Institute of Coating Technologies (IoCT)</strong>.</p>

<p>Under the central theme Navigating Uncertainty and the message Smarter by AI · Greener by Design · Building for Life, the Forum will explore the major challenges and opportunities shaping the future of the coatings, construction materials, and sustainable building industries.</p>',
      ),
    ),
    array(
      'slug'    => 'european-coatings-show-2027',
      'title'   => 'Η LAMDA LAMDA SOLUTIONS θα είναι με περίπτερο στην έκθεση EUROPEAN COATINGS SHOW 2027',
      'content' => '<p>Το <strong>European Coatings Show</strong> είναι η κορυφαία εμπορική έκθεση στον κόσμο για τη διεθνή βιομηχανία χρωμάτων και επιχρισμάτων. Το 2025, περίπου 25.700 εμπορικοί επισκέπτες από 120 χώρες επισκέφθηκαν την έκθεση στη Νυρεμβέργη. Συμμετείχαν 1.215 εκθέτες από 46 χώρες, που παρουσίασαν τις καινοτομίες τους σε έναν εκθεσιακό χώρο άνω των 40.000 m².</p>

<p>Το <strong>EUROPEAN COATINGS SHOW 2027</strong> θα λάβει χώρα στο Εκθεσιακό Κέντρο της Νυρεμβέργης, 27–29 Απριλίου 2027.</p>

<p>Θα βρείτε την <strong>LAMDA LAMDA SOLUTIONS</strong> στο Χωλ 5, <strong>στο περίπτερο 5-424</strong>.</p>',
      'en' => array(
        'slug'    => 'european-coatings-show-2027-en',
        'title'   => 'LAMDA LAMDA SOLUTIONS will be present at the EUROPEAN COATINGS SHOW 2027',
        'content' => '<p>The <strong>European Coatings Show</strong> is the world’s leading trade fair for the international paints and coatings industry. In 2025, approximately 25,700 trade visitors from 120 countries attended the exhibition in Nuremberg. 1,215 exhibitors from 46 countries showcased their innovations across an exhibition area exceeding 40,000 m².</p>

<p>The <strong>EUROPEAN COATINGS SHOW 2027</strong> will take place at the Nuremberg Exhibition Centre from 27 – 29 April 2027.</p>

<p>You can find <strong>LAMDA LAMDA SOLUTIONS</strong> in Hall 5, at <strong>Stand 5-424</strong>.</p>',
      ),
    ),
  );
}

// Greek news posts. News 1 gets the later time, so it is listed first.
function lls_seed_news_nov_2026()
{
  $now = current_time('timestamp');
  foreach (lls_seed_news_nov_2026_items() as $index => $item) {
    if (get_page_by_path($item['slug'], OBJECT, 'post')) {
      continue;
    }
    $id = wp_insert_post(array(
      'post_type'    => 'post',
      'post_status'  => 'publish',
      'post_title'   => $item['title'],
      'post_name'    => $item['slug'],
      'post_content' => $item['content'],
      'post_date'    => date('Y-m-d H:i:s', $now - $index * 60),
    ));
    if ($id && !is_wp_error($id) && has_action('wpml_set_element_language_details')) {
      $default = apply_filters('wpml_default_language', null);
      if (!$default) {
        $default = 'el';
      }
      do_action('wpml_set_element_language_details', array(
        'element_id'    => $id,
        'element_type'  => 'post_post',
        'trid'          => false,
        'language_code' => $default,
      ));
    }
  }
}

// English versions, linked to the Greek posts as their WPML translations (waits until WPML is active)
function lls_seed_news_nov_2026_en()
{
  if (!has_action('wpml_set_element_language_details')) {
    return false;
  }
  $now = current_time('timestamp');
  $source_language = apply_filters('wpml_default_language', null);
  if (!$source_language) {
    $source_language = 'el';
  }
  foreach (lls_seed_news_nov_2026_items() as $index => $item) {
    $greek = get_page_by_path($item['slug'], OBJECT, 'post');
    if (!$greek) {
      return false; // The Greek step has not run yet
    }
    $trid = apply_filters('wpml_element_trid', null, $greek->ID, 'post_post');
    if (!$trid) {
      continue;
    }
    $translations = apply_filters('wpml_get_element_translations', null, $trid, 'post_post');
    if (is_array($translations) && isset($translations['en'])) {
      continue;
    }
    $id = wp_insert_post(array(
      'post_type'    => 'post',
      'post_status'  => 'publish',
      'post_title'   => $item['en']['title'],
      'post_name'    => $item['en']['slug'],
      'post_content' => $item['en']['content'],
      'post_date'    => date('Y-m-d H:i:s', $now - $index * 60),
    ));
    if ($id && !is_wp_error($id)) {
      do_action('wpml_set_element_language_details', array(
        'element_id'           => $id,
        'element_type'         => 'post_post',
        'trid'                 => $trid,
        'language_code'        => 'en',
        'source_language_code' => $source_language,
      ));
    }
  }
}

// Acrylic tables: the aromatics footnote written the same way as under the alkyd tables
function lls_seed_acrylic_note()
{
  $products = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));
  if (!$products) {
    return false;
  }
  foreach ($products as $post_id) {
    foreach (get_post_meta($post_id) as $key => $values) {
      if (!preg_match('/^groups_\d+_note$/', $key) || !is_string($values[0])) {
        continue;
      }
      $text = trim(wp_strip_all_tags($values[0]));
      if ($text === '* Περιεκτικότητα αρωματικών στο W.S. = 16–18%.') {
        update_post_meta($post_id, $key, '*Περιεκτικότης αρωματικών στο W.S. = 16–18%');
      }
    }
  }
}

// Typography: no space between a number and "%" ("70 %" -> "70%") and none before ":" ("Κείμενο :" -> "Κείμενο:").
// Runs over pages, posts, products (all languages) and the Global options.
function lls_seed_typography_fix($value)
{
  $value = preg_replace('/(\d)[ \x{00A0}\x{202F}]+%/u', '$1%', $value);
  // A colon followed by a space or the end: leaves URLs (https://) and times (10:30) alone
  $value = preg_replace('/([^\s<>])[ \x{00A0}\x{202F}]+:(?=\s|<|$)/u', '$1:', $value);
  return $value;
}

function lls_seed_typography_spaces()
{
  $ids = get_posts(array(
    'post_type'        => array('page', 'post', 'lls_product'),
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));

  foreach ($ids as $post_id) {
    $post = get_post($post_id);
    $title = lls_seed_typography_fix($post->post_title);
    $content = lls_seed_typography_fix($post->post_content);
    if ($title !== $post->post_title || $content !== $post->post_content) {
      wp_update_post(array('ID' => $post_id, 'post_title' => $title, 'post_content' => $content));
    }

    foreach (get_post_meta($post_id) as $key => $values) {
      if (strpos($key, '_') === 0 || count($values) !== 1 || !is_string($values[0]) || is_serialized($values[0])) {
        continue;
      }
      $new = lls_seed_typography_fix($values[0]);
      if ($new !== $values[0]) {
        update_post_meta($post_id, $key, $new);
      }
    }
  }

  // Global options (ACF stores them as options_<field name>, per language with WPML)
  global $wpdb;
  $options = $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\_%' AND option_name NOT LIKE '\\_%'");
  foreach ($options as $option) {
    if (is_serialized($option->option_value)) {
      continue;
    }
    $new = lls_seed_typography_fix($option->option_value);
    if ($new !== $option->option_value) {
      update_option($option->option_name, $new);
    }
  }
}

/* ---------- Resin tables: new F-487 (medium oil alkyds), B-505 removed (acrylics) ---------- */

// Application cells of one row as a list (value_2 … value_8), in column order
function lls_seed_application_cells($row, $count)
{
  $cells = array();
  for ($i = 0; $i < $count; $i++) {
    $key = 'value_' . ($i + 2);
    $cells[] = isset($row[$key]) ? $row[$key] : '';
  }
  return $cells;
}

function lls_seed_set_application_cells($row, $cells)
{
  for ($i = 0; $i < 7; $i++) {
    $row['value_' . ($i + 2)] = isset($cells[$i]) ? $cells[$i] : '';
  }
  return $row;
}

function lls_seed_row_index($rows, $product)
{
  foreach ((array) $rows as $index => $row) {
    if (isset($row['value_1']) && trim($row['value_1']) === $product) {
      return $index;
    }
  }
  return -1;
}

function lls_seed_column_index($columns, $product)
{
  foreach ((array) $columns as $index => $column) {
    if (isset($column['label']) && trim($column['label']) === $product) {
      return $index;
    }
  }
  return -1;
}

// Pure transform on the "groups" repeater of a product; returns null when nothing changes
function lls_seed_resin_tables_transform($groups)
{
  $changed = false;
  $f487 = array(
    'Χρώματα επισκευής αυτοκινήτων' => '●',
    'Χρώματα μηχανών'               => '●',
    'Αστάρια μετάλλου'              => '○',
    'Βιομηχανικά χρώματα'           => '●',
    'Βερνίκια θαλάσσης'             => '-',
    'Χρώματα καλοριφέρ'             => '●',
    'Στόκοι'                        => '-',
    'Χρώματα διαγραμμίσεως'         => '-',
  );

  foreach ($groups as $g => $group) {
    $rows = isset($group['rows']) && is_array($group['rows']) ? $group['rows'] : array();
    $columns = isset($group['applications_columns']) && is_array($group['applications_columns']) ? $group['applications_columns'] : array();
    $applications = isset($group['applications']) && is_array($group['applications']) ? $group['applications'] : array();

    // F-487 after F-484 (medium oil table: has F-484 and F-1487, no F-487 yet)
    $after = lls_seed_row_index($rows, 'F-484');
    if ($after >= 0 && lls_seed_row_index($rows, 'F-1487') >= 0 && lls_seed_row_index($rows, 'F-487') < 0) {
      $new_row = array('value_1' => 'F-487', 'value_2' => '48%', 'value_3' => 'F.A.', 'value_4' => '70%', 'value_5' => 'X', 'value_6' => '30–60 dPa.s', 'value_7' => 'max 12', 'value_8' => 'max 6');
      array_splice($rows, $after + 1, 0, array($new_row));
      $groups[$g]['rows'] = $rows;

      $col = lls_seed_column_index($columns, 'F-484');
      if ($col > 0 && lls_seed_column_index($columns, 'F-487') < 0 && count($columns) < 8) {
        $product_count = count($columns) - 1;
        $f474 = lls_seed_column_index($columns, 'F-474');
        array_splice($columns, $col + 1, 0, array(array('label' => 'F-487')));
        foreach ($applications as $a => $row) {
          $cells = lls_seed_application_cells($row, $product_count);
          $label = isset($row['label']) ? trim(wp_strip_all_tags($row['label'])) : '';
          if (isset($f487[$label])) {
            $symbol = $f487[$label];
          } elseif ($f474 > 0) {
            $symbol = $cells[$f474 - 1];
          } else {
            $symbol = '-';
          }
          array_splice($cells, $col, 0, array($symbol)); // cell list starts at the first product column
          $applications[$a] = lls_seed_set_application_cells($row, $cells);
        }
        $groups[$g]['applications_columns'] = $columns;
        $groups[$g]['applications'] = $applications;
      }
      $changed = true;
    }

    // B-505 out of the acrylic tables
    $b505 = lls_seed_row_index($rows, 'B-505');
    if ($b505 >= 0) {
      array_splice($rows, $b505, 1);
      $groups[$g]['rows'] = $rows;
      $col = lls_seed_column_index($columns, 'B-505');
      if ($col > 0) {
        $product_count = count($columns) - 1;
        array_splice($columns, $col, 1);
        foreach ($applications as $a => $row) {
          $cells = lls_seed_application_cells($row, $product_count);
          array_splice($cells, $col - 1, 1);
          $applications[$a] = lls_seed_set_application_cells($row, $cells);
        }
        $groups[$g]['applications_columns'] = $columns;
        $groups[$g]['applications'] = $applications;
      }
      $changed = true;
    }
  }

  if ($changed) {
    return $groups;
  }
  return null;
}

function lls_seed_resins_f487_b505()
{
  if (!function_exists('get_field')) {
    return false;
  }
  $products = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));
  if (!$products) {
    return false;
  }

  foreach ($products as $post_id) {
    $groups = get_field('groups', $post_id);
    if (!is_array($groups)) {
      continue;
    }
    // Save back raw values: notes without the <p> formatting, files as attachment IDs
    foreach ($groups as $g => $group) {
      $groups[$g]['note'] = get_post_meta($post_id, 'groups_' . $g . '_note', true);
      foreach (array('tds', 'sds') as $file) {
        $groups[$g][$file] = get_post_meta($post_id, 'groups_' . $g . '_' . $file, true);
      }
    }
    $new = lls_seed_resin_tables_transform($groups);
    if ($new !== null) {
      update_field('field_ee2319dce7f3', $new, $post_id);
    }
  }
}

// New product after "Νιτρικό οξύ 60%": Υδρύαλος (EN: Sodium silicate (Water glass))
function lls_seed_product_ydryalos()
{
  $products = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'orderby'          => 'menu_order',
    'order'            => 'ASC',
    'suppress_filters' => true,
  ));
  if (!$products) {
    return false; // The products have not been created yet
  }

  $order = 0;
  foreach ($products as $product) {
    if ($product->post_title === 'Υδρύαλος') {
      return; // Already there
    }
    $order = max($order, (int) $product->menu_order);
  }
  // Right after Νιτρικό οξύ 60% (the last product now)
  foreach ($products as $product) {
    if ($product->post_title === 'Νιτρικό οξύ 60%') {
      $order = max($order, (int) $product->menu_order);
    }
  }

  $greek = wp_insert_post(array(
    'post_type'   => 'lls_product',
    'post_status' => 'publish',
    'post_title'  => 'Υδρύαλος',
    'post_name'   => 'ydryalos',
    'menu_order'  => $order + 1,
  ));
  if (!$greek || is_wp_error($greek)) {
    return false;
  }
  update_field('field_ccb908bf463f', 'ydryalos', $greek);

  if (!has_action('wpml_set_element_language_details')) {
    return;
  }
  $default = apply_filters('wpml_default_language', null);
  if (!$default) {
    $default = 'el';
  }
  do_action('wpml_set_element_language_details', array(
    'element_id'    => $greek,
    'element_type'  => 'post_lls_product',
    'trid'          => false,
    'language_code' => $default,
  ));
  $trid = apply_filters('wpml_element_trid', null, $greek, 'post_lls_product');

  $english = wp_insert_post(array(
    'post_type'   => 'lls_product',
    'post_status' => 'publish',
    'post_title'  => 'Sodium silicate (Water glass)',
    'post_name'   => 'sodium-silicate',
    'menu_order'  => $order + 1,
  ));
  if ($english && !is_wp_error($english) && $trid) {
    update_field('field_ccb908bf463f', 'sodium-silicate', $english);
    do_action('wpml_set_element_language_details', array(
      'element_id'           => $english,
      'element_type'         => 'post_lls_product',
      'trid'                 => $trid,
      'language_code'        => 'en',
      'source_language_code' => $default,
    ));
  }
}

// Home hero: text on the left
function lls_seed_home_hero_intro()
{
  $home = (int) get_option('page_on_front');
  if (!$home) {
    return false;
  }
  lls_seed_fill('hero_intro__home', 'Παραγωγή Ρητινών & Πρώτων Υλών Απορρυπαντικών. Βιομηχανικά Χημικά & Λύσεις Πολυμερών', $home);
}

// Home hero: the left text wraps by width now (max-width on desktop), so drop the line breaks of the first version
function lls_seed_home_hero_intro_nobreaks()
{
  $home = (int) get_option('page_on_front');
  if (!$home) {
    return false;
  }
  $value = get_post_meta($home, 'hero_intro__home', true);
  $old = "Παραγωγή Ρητινών\n& Πρώτων Υλών\nΑπορρυπαντικών.\nΒιομηχανικά Χημικά\n& Λύσεις Πολυμερών";
  if (is_string($value) && str_replace("\r", '', $value) === $old) {
    update_post_meta($home, 'hero_intro__home', 'Παραγωγή Ρητινών & Πρώτων Υλών Απορρυπαντικών. Βιομηχανικά Χημικά & Λύσεις Πολυμερών');
  }
}

/* ---------- Products: TDS / SDS PDFs per row, matched from the media library by file name ---------- */

// "TDS_Laurocryl-B-900_v2-gr.pdf" -> array('type' => 'tds', 'lang' => 'el'); "A-688D_01-gr-LLS-sds.pdf" -> sds
function lls_seed_pdf_info($filename)
{
  $name = strtolower(pathinfo($filename, PATHINFO_FILENAME));
  $type = '';
  if (strpos($name, 'tds_') === 0 || strpos($name, 'tds-') === 0) {
    $type = 'tds';
  } elseif (preg_match('/[-_]sds$|[-_]sds[-_]/', $name)) {
    $type = 'sds';
  }
  $lang = '';
  if (preg_match('/(^|[-_.])gr($|[-_.])/', $name)) {
    $lang = 'el';
  } elseif (preg_match('/(^|[-_.])en($|[-_.])/', $name)) {
    $lang = 'en';
  }
  return array('type' => $type, 'lang' => $lang, 'name' => $name);
}

// Does the file name contain this product code as a whole word? ("F-487" must not match "F-1487")
function lls_seed_pdf_matches($name, $code)
{
  $code = strtolower(trim(wp_strip_all_tags($code)));
  if ($code === '') {
    return false;
  }
  return (bool) preg_match('/(^|[^a-z0-9])' . preg_quote($code, '/') . '($|[^a-z0-9])/', $name);
}

function lls_seed_product_files()
{
  $pdfs = get_posts(array(
    'post_type'        => 'attachment',
    'post_status'      => 'inherit',
    'post_mime_type'   => 'application/pdf',
    'posts_per_page'   => -1,
    'orderby'          => 'date',
    'order'            => 'DESC', // newest first: the latest version wins
    'suppress_filters' => true,
  ));
  if (!$pdfs) {
    return false; // Nothing uploaded yet: try again on a later admin load
  }

  $files = array();
  foreach ($pdfs as $pdf) {
    $file = get_attached_file($pdf->ID);
    $info = lls_seed_pdf_info($file ? basename($file) : $pdf->post_title);
    if ($info['type'] && $info['lang']) {
      $info['id'] = $pdf->ID;
      $files[] = $info;
    }
  }

  $products = get_posts(array(
    'post_type'        => 'lls_product',
    'post_status'      => 'any',
    'posts_per_page'   => -1,
    'fields'           => 'ids',
    'suppress_filters' => true,
  ));

  foreach ($products as $post_id) {
    $lang = apply_filters('wpml_element_language_code', null, array('element_id' => $post_id, 'element_type' => 'lls_product'));
    if (!$lang) {
      $lang = 'el';
    }
    $groups = (int) get_post_meta($post_id, 'groups', true);
    for ($g = 0; $g < $groups; $g++) {
      $rows = (int) get_post_meta($post_id, 'groups_' . $g . '_rows', true);
      for ($r = 0; $r < $rows; $r++) {
        $code = get_post_meta($post_id, 'groups_' . $g . '_rows_' . $r . '_value_1', true);
        foreach (array('tds' => 'field_f3d265c239f7', 'sds' => 'field_e4338f1c5bc4') as $type => $field_key) {
          $key = 'groups_' . $g . '_rows_' . $r . '_' . $type;
          if (get_post_meta($post_id, $key, true)) {
            continue; // Already set (by hand or earlier): keep it
          }
          foreach ($files as $file) {
            if ($file['type'] === $type && $file['lang'] === $lang && lls_seed_pdf_matches($file['name'], $code)) {
              update_post_meta($post_id, $key, $file['id']);
              update_post_meta($post_id, '_' . $key, $field_key);
              break;
            }
          }
        }
      }
    }
  }
}

// Company map: names of the six points (shown on hover)
function lls_seed_company_map()
{
  $id = lls_seed_page_id('etaireia');
  if (!$id) {
    return false;
  }
  $names = array(
    'thessaloniki' => "Αποθήκη\nΘεσσαλονίκη",
    'atalanti'     => "Εργοστάσιο\nΑταλάντη",
    'avlida'       => "Εργοστάσιο\nΑυλίδα",
    'oinofyta'     => "Αποθήκη\nΟινόφυτα",
    'aspropyrgos'  => "Αποθήκη\nΑσπρόπυργος",
    'athina'       => "Γραφείο\nΑθήνα",
  );
  foreach ($names as $key => $name) {
    lls_seed_fill('map_' . $key . '__company', $name, $id);
  }
}

// Products: closing text after the list, linking to Contact
function lls_seed_products_cta()
{
  $id = lls_seed_page_id('proionta');
  $contact = lls_seed_page_id('epikoinonia');
  if (!$id || !$contact) {
    return false;
  }
  lls_seed_fill('cta__products', '<p>Για τεχνικά δελτία (TDS/SDS) και προσφορές για τα υπόλοιπα προϊόντα μας, <a href="' . esc_url(get_permalink($contact)) . '">επικοινωνήστε μαζί μας</a>.</p>', $id);
}

// Company > Δίκτυο αποθηκών: "|" between the categories in the brackets
function lls_seed_network_text_pipes()
{
  $id = lls_seed_page_id('etaireia');
  if (!$id) {
    return false;
  }
  $new = '(Αποθήκες: Ασπρόπυργος, Οινόφυτα, Θεσσαλονίκη | Εργοστάσια: Αυλίδα, Αταλάντη | Γραφεία: Αθήνα)';
  $old = array(
    '(Αποθήκες: Ασπρόπυργος, Οινόφυτα, Θεσσαλονίκη, Εργοστάσια: Αυλίδα, Αταλάντη, Γραφεία: Αθήνα)',
    '(Αποθήκη Ασπρόπυργος, Οινόφυτα, Θεσσαλονίκη, Εργοστάσια Αυλίδα, Αταλάντη, Γραφεία Αθήνα)',
  );
  foreach (get_post_meta($id) as $key => $values) {
    if (strpos($key, '_') === 0 || count($values) !== 1 || !is_string($values[0])) {
      continue;
    }
    $value = str_replace($old, $new, $values[0]);
    if ($value !== $values[0]) {
      update_post_meta($id, $key, $value);
    }
  }
}

/* ---------- Text export for the English translation ---------- */
// Writes every Greek text of the site (pages, posts, products without their tables, Global, menus, form)
// with a stable key to uploads/lls-texts-<token>.json, so it can be turned into a translation sheet.
// Each key says exactly where the text lives, so the English can be written back in the same place.

function lls_export_has_greek($value)
{
  return is_string($value) && preg_match('/[\x{0370}-\x{03FF}\x{1F00}-\x{1FFF}]/u', $value);
}

function lls_export_is_greek_post($post_id, $type)
{
  $lang = apply_filters('wpml_element_language_code', null, array('element_id' => $post_id, 'element_type' => $type));
  return !$lang || $lang === 'el';
}

// Number of rows of a repeater, from keys like "<name>_3_<sub field>"
function lls_export_count_rows($keys, $name)
{
  $max = -1;
  $pattern = '/^' . preg_quote($name, '/') . '_(\d+)_/';
  foreach ($keys as $key) {
    if (preg_match($pattern, $key, $match)) {
      $max = max($max, (int) $match[1]);
    }
  }
  return $max + 1;
}

// Walk ACF fields; $get returns the stored value for a meta/option key
function lls_export_walk_fields($fields, $prefix, $labels, $get, $key_base, &$out, $skip = array())
{
  foreach ($fields as $field) {
    if (empty($field['name']) || in_array($field['name'], $skip, true)) {
      continue;
    }
    $name = $prefix . $field['name'];
    $label_path = array_merge($labels, array($field['label']));
    switch ($field['type']) {
      case 'text':
      case 'textarea':
      case 'wysiwyg':
        $value = $get($name);
        if (lls_export_has_greek($value)) {
          $out[] = array('key' => $key_base . ':meta:' . $name, 'labels' => $label_path, 'type' => $field['type'], 'el' => $value);
        }
        break;
      case 'link':
        $value = $get($name);
        if (is_array($value) && lls_export_has_greek(isset($value['title']) ? $value['title'] : '')) {
          $out[] = array('key' => $key_base . ':link:' . $name, 'labels' => $label_path, 'type' => 'link', 'el' => $value['title']);
        }
        break;
      case 'group':
        lls_export_walk_fields($field['sub_fields'], $name . '_', $label_path, $get, $key_base, $out, $skip);
        break;
      case 'repeater':
        $count = (int) $get($name);
        if (!$count) {
          $count = (int) $get('__rows__' . $name); // Fallback: count the rows from the stored keys
        }
        for ($i = 0; $i < $count; $i++) {
          lls_export_walk_fields($field['sub_fields'], $name . '_' . $i . '_', array_merge($label_path, array('#' . ($i + 1))), $get, $key_base, $out, $skip);
        }
        break;
    }
  }
}

// Label for a stored key: the ACF field label (from the "_<key>" reference) plus the row numbers, e.g. "Item #2"
function lls_export_label($key, $field_key)
{
  $labels = array();
  $section = preg_replace('/__.*$/', '', $key);
  $labels[] = ucfirst(str_replace('_', ' ', $section));
  if ($field_key && function_exists('acf_get_field')) {
    $field = acf_get_field($field_key);
    if ($field && !empty($field['label'])) {
      $label = $field['label'];
      if (preg_match_all('/_(\d+)_/', $key, $rows)) {
        foreach ($rows[1] as $row) {
          $label .= ' #' . ((int) $row + 1);
        }
      }
      $labels[] = $label;
    }
  }
  return $labels;
}

// Every Greek text stored in the post's fields, in stored order (works whatever the field group setup)
function lls_export_post_fields($post_id, &$out, $skip_prefixes = array())
{
  foreach (get_post_meta($post_id) as $key => $values) {
    if (strpos($key, '_') === 0 || count($values) !== 1) {
      continue;
    }
    foreach ($skip_prefixes as $prefix) {
      if (strpos($key, $prefix) === 0) {
        continue 2;
      }
    }
    $value = $values[0];
    if (!is_string($value) || is_serialized($value) || !lls_export_has_greek($value)) {
      continue;
    }
    $field_key = get_post_meta($post_id, '_' . $key, true);
    $type = 'text';
    if (preg_match('/<(p|br|strong|a)\b/i', $value) || strpos($value, "\n") !== false) {
      $type = 'textarea';
    }
    $out[] = array('key' => 'post:' . $post_id . ':meta:' . $key, 'labels' => lls_export_label($key, $field_key), 'type' => $type, 'el' => $value);
  }
}

function lls_seed_text_export()
{
  if (!function_exists('acf_get_field_groups')) {
    return false;
  }
  $items = array();

  // Pages, in menu order
  $pages = get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'suppress_filters' => true));
  foreach ($pages as $page) {
    if (!lls_export_is_greek_post($page->ID, 'page')) {
      continue;
    }
    $entries = array();
    if (lls_export_has_greek($page->post_title)) {
      $entries[] = array('key' => 'post:' . $page->ID . ':title', 'labels' => array('Τίτλος σελίδας'), 'type' => 'text', 'el' => $page->post_title);
    }
    if (lls_export_has_greek($page->post_content)) {
      $entries[] = array('key' => 'post:' . $page->ID . ':content', 'labels' => array('Κείμενο σελίδας'), 'type' => 'wysiwyg', 'el' => $page->post_content);
    }
    lls_export_post_fields($page->ID, $entries, array('list__products_list')); // old product list (hidden)
    if ($entries) {
      $items[] = array('group' => 'Σελίδα: ' . $page->post_title, 'object' => 'page', 'id' => $page->ID, 'slug' => $page->post_name, 'entries' => $entries);
    }
  }

  // Products: names and table titles only (the tables themselves are not translated here)
  $products = get_posts(array('post_type' => 'lls_product', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'suppress_filters' => true));
  $product_entries = array();
  foreach ($products as $product) {
    if (!lls_export_is_greek_post($product->ID, 'lls_product')) {
      continue;
    }
    if (lls_export_has_greek($product->post_title)) {
      $product_entries[] = array('key' => 'post:' . $product->ID . ':title', 'labels' => array('Προϊόν', $product->post_title), 'type' => 'text', 'el' => $product->post_title);
    }
    $groups = (int) get_post_meta($product->ID, 'groups', true);
    for ($g = 0; $g < $groups; $g++) {
      $subtitle = get_post_meta($product->ID, 'groups_' . $g . '_subtitle', true);
      if (lls_export_has_greek($subtitle)) {
        $product_entries[] = array('key' => 'post:' . $product->ID . ':meta:groups_' . $g . '_subtitle', 'labels' => array('Προϊόν', $product->post_title, 'Τίτλος πίνακα #' . ($g + 1)), 'type' => 'text', 'el' => $subtitle);
      }
    }
  }
  if ($product_entries) {
    $items[] = array('group' => 'Προϊόντα (ονόματα και τίτλοι πινάκων)', 'object' => 'lls_product', 'entries' => $product_entries);
  }

  // News
  $posts = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true));
  foreach ($posts as $post) {
    if (!lls_export_is_greek_post($post->ID, 'post')) {
      continue;
    }
    $trid = apply_filters('wpml_element_trid', null, $post->ID, 'post_post');
    $translations = $trid ? apply_filters('wpml_get_element_translations', null, $trid, 'post_post') : array();
    $has_en = is_array($translations) && isset($translations['en']);
    $entries = array();
    if (lls_export_has_greek($post->post_title)) {
      $entries[] = array('key' => 'post:' . $post->ID . ':title', 'labels' => array('Τίτλος'), 'type' => 'text', 'el' => $post->post_title);
    }
    if (lls_export_has_greek($post->post_content)) {
      $entries[] = array('key' => 'post:' . $post->ID . ':content', 'labels' => array('Κείμενο'), 'type' => 'wysiwyg', 'el' => $post->post_content);
    }
    if ($post->post_excerpt && lls_export_has_greek($post->post_excerpt)) {
      $entries[] = array('key' => 'post:' . $post->ID . ':excerpt', 'labels' => array('Περίληψη'), 'type' => 'textarea', 'el' => $post->post_excerpt);
    }
    if ($entries) {
      $items[] = array('group' => 'Νέο: ' . $post->post_title, 'object' => 'post', 'id' => $post->ID, 'slug' => $post->post_name, 'has_en' => $has_en, 'date' => $post->post_date, 'entries' => $entries);
    }
  }

  // Global (options page): every Greek option value stored by ACF
  global $wpdb;
  $option_entries = array();
  $rows = $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\_%' ORDER BY option_id");
  foreach ($rows as $row) {
    $value = $row->option_value;
    if (is_serialized($value) || !lls_export_has_greek($value)) {
      continue;
    }
    $key = substr($row->option_name, 8);
    $field_key = get_option('_options_' . $key);
    $option_entries[] = array('key' => 'option:' . $row->option_name, 'labels' => lls_export_label($key, $field_key), 'type' => 'text', 'el' => $value);
  }
  if ($option_entries) {
    $items[] = array('group' => 'Global (header / footer)', 'object' => 'options', 'entries' => $option_entries);
  }

  // Menus (Greek ones)
  $menu_entries = array();
  foreach (wp_get_nav_menus() as $menu) {
    $lang = apply_filters('wpml_element_language_code', null, array('element_id' => $menu->term_id, 'element_type' => 'nav_menu'));
    if ($lang && $lang !== 'el') {
      continue;
    }
    foreach ((array) wp_get_nav_menu_items($menu->term_id) as $item) {
      if (lls_export_has_greek($item->title)) {
        $menu_entries[] = array('key' => 'menu:' . $menu->term_id . ':item:' . $item->ID, 'labels' => array('Μενού: ' . $menu->name), 'type' => 'text', 'el' => $item->title);
      }
    }
  }
  if ($menu_entries) {
    $items[] = array('group' => 'Μενού', 'object' => 'menu', 'entries' => $menu_entries);
  }

  // Contact form (Ninja Forms)
  if (function_exists('Ninja_Forms')) {
    try {
    $form_entries = array();
    foreach (Ninja_Forms()->form()->get_forms() as $form) {
      $form_id = $form->get_id();
      foreach (Ninja_Forms()->form($form_id)->get_fields() as $field) {
        foreach (array('label', 'placeholder', 'help_text', 'desc_text', 'default') as $setting) {
          $value = $field->get_setting($setting);
          if (lls_export_has_greek($value)) {
            $form_entries[] = array('key' => 'nf:' . $form_id . ':field:' . $field->get_id() . ':' . $setting, 'labels' => array('Φόρμα: ' . $form->get_setting('title'), $setting), 'type' => 'text', 'el' => $value);
          }
        }
      }
      foreach (Ninja_Forms()->form($form_id)->get_actions() as $action) {
        foreach (array('success_msg', 'email_subject', 'email_message') as $setting) {
          $value = $action->get_setting($setting);
          if (lls_export_has_greek($value)) {
            $form_entries[] = array('key' => 'nf:' . $form_id . ':action:' . $action->get_id() . ':' . $setting, 'labels' => array('Φόρμα: ' . $form->get_setting('title'), $setting), 'type' => 'text', 'el' => $value);
          }
        }
      }
    }
    if ($form_entries) {
      $items[] = array('group' => 'Φόρμα επικοινωνίας', 'object' => 'ninja_forms', 'entries' => $form_entries);
    }
    } catch (Throwable $error) {
      // Form texts are optional in the export
    }
  }

  $upload = wp_upload_dir();
  $data = array('generated' => current_time('mysql'), 'site' => home_url('/'), 'items' => $items);
  file_put_contents($upload['basedir'] . '/lls-texts-a7f3c9e2b41d.json', wp_json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
