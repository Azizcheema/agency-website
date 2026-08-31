<?php
// Fallback - redirects to front page
if (file_exists(get_template_directory() . '/front-page.php')) {
    include(get_template_directory() . '/front-page.php');
} else {
    echo '<h1>Elevix Digital Theme Active</h1>';
}
