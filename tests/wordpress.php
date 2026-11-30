<?php
// Exercise the public shortcode, responsive widths and nested content.
lgc_shortcodes_register_shortcode();
add_shortcode( 'af_grid_fixture', function () { return 'Nested fixture content'; } );
$html = do_shortcode( '[lgc_column grid="33" tablet_grid="50" mobile_grid="100" last="true" equal_heights="false"][af_grid_fixture][/lgc_column]' );
foreach ( array( 'lgc-grid-33', 'lgc-tablet-grid-50', 'lgc-mobile-grid-100', 'lgc-clear', 'Nested fixture content' ) as $expected ) {
    if ( strpos( $html, $expected ) === false ) throw new RuntimeException( 'Grid shortcode omitted an expected responsive class or content.' );
}
if ( strpos( $html, 'lgc-equal-heights' ) !== false ) throw new RuntimeException( 'Disabled equal heights remained enabled.' );
echo "PASS responsive grid shortcode and nested content\n";

wp_set_current_user( 1 );
update_user_option( 1, 'rich_editing', 'true' );
lgc_add_shortcode_button();
$extensions = apply_filters( 'mce_external_plugins', array() );
$buttons = apply_filters( 'mce_buttons', array() );
if ( ! in_array( 'lgc_shortcodes_button', $buttons, true )
    || ! str_ends_with( $extensions['lgc_shortcodes_button'] ?? '', '/js/button.js' )
    || ! is_readable( WP_PLUGIN_DIR . '/lightweight-grid-columns/js/button.js' ) ) {
    throw new RuntimeException( 'Classic Editor toolbar integration failed.' );
}
lgc_shortcodes_css();
if ( ! wp_style_is( 'lgc-unsemantic-grid-responsive-tablet', 'enqueued' ) ) {
    throw new RuntimeException( 'Responsive grid stylesheet was not enqueued.' );
}
echo "PASS Classic Editor toolbar registration and frontend stylesheet\n";
