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
    call_user_func($callback);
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
  $products = lls_seed_page('Προϊόντα LLS', 'proionta', 'products.php');
  lls_seed_page('LAUROKYD®', 'laurokyd', 'product.php', $products);
  lls_seed_page('LAUROCRYL®', 'laurocryl', 'product.php', $products);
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
    'text'      => 'Το δίκτυο αποθηκών μας σε στρατηγικά σημεία της Ελλάδας (Αποθήκη Ασπρόπυργος, Οινόφυτα, Θεσσαλονίκη, Εργοστάσια Αυλίδα, Αταλάντη, Γραφεία Αθήνα), σε συνδυασμό με ευέλικτες λύσεις logistics, εξασφαλίζει άμεση και αξιόπιστη διανομή στην Ελλάδα, τα Βαλκάνια και άλλες χώρες.',
    'heading_2' => 'Συνεργασίες',
    'text_2'    => 'Συνεργαζόμαστε με αξιόπιστους παραγωγούς και προμηθευτές, εξασφαλίζοντας υψηλή ποιότητα, συμμόρφωση και σταθερότητα.',
    'image'     => lls_seed_image('company/network.webp'),
  ), $id);
}
