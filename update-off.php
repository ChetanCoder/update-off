<?php
//update
function remove_core_updates(){
        global $wp_version;return(object) array('last_checked'=> time(),'version_checked'=> $wp_version,);
    }
add_filter('pre_site_transient_update_core','remove_core_updates');
add_filter('pre_site_transient_update_plugins','remove_core_updates');
add_filter('pre_site_transient_update_themes','remove_core_updates');

function hide_all_admin_notices() {
    global $wp_filter;
    if (isset($wp_filter['admin_notices'])) {
        unset($wp_filter['admin_notices']);
    }
}
add_action('admin_init', 'hide_all_admin_notices');

add_action( 'admin_menu', 'control_menu_items_shown' );
function control_menu_items_shown() {
    remove_submenu_page( 'index.php', 'update-core.php' );
}

?>
