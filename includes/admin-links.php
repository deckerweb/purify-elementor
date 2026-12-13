<?php
/** Local plugin information and localized DECKERWEB links; no registration or background requests. */
defined( 'ABSPATH' ) || exit;
/** Keep plugin metadata and the reduced Purify footer consistent. */
final class DDW_PE_Admin_Links {
    /** @return void Register only this installed plugin's admin metadata and details response. */
    public static function register() {
        add_filter( 'plugin_row_meta', array( __CLASS__, 'metadata' ), 30, 2 );
        add_filter( 'plugins_api', array( __CLASS__, 'details' ), 99, 3 );
    }
    /** @return string Supported language code derived from the active admin locale. */
    public static function language() {
        return 0 === strpos( DDW_Purify_Elementor::locale(), 'de' ) ? 'de' : 'en';
    }
    /** @return string Verified localized product URL, distinct from author and repository URLs. */
    public static function website() {
        return 'https://deckerwebplugins.com/' . self::language() . '/plugins/purify-elementor/';
    }
    /** @return string Localized newsletter URL matching the existing admin references. */
    public static function newsletter() {
        return add_query_arg( array( 'source' => 'purify-elementor', 'platform' => 'website', 'lang' => self::language() ), 'https://deckerwebplugins.com/' . self::language() . '/newsletter/' );
    }
    /**
     * Add usable details and newsletter links without touching other plugin rows.
     * @param array $links Existing plugin metadata links.
     * @param string $file Installed plugin basename.
     * @return array Metadata with at most one details and newsletter link from this host.
     */
    public static function metadata( $links, $file ) {
        if ( plugin_basename( DDW_PE_PLUGIN_FILE ) !== $file ) { return $links; }
        if ( current_user_can( 'install_plugins' ) ) {
            add_thickbox();
            $url = add_query_arg( array( 'tab' => 'plugin-information', 'plugin' => 'purify-elementor', 'TB_iframe' => 'true', 'width' => 600, 'height' => 550 ), network_admin_url( 'plugin-install.php' ) );
            $details = '<a class="thickbox open-plugin-details-modal" data-title="Purify Elementor" href="' . esc_url( $url ) . '">' . esc_html__( 'View details', 'purify-elementor' ) . '</a>';
            $added = false;
            foreach ( $links as $key => $link ) {
                if ( str_contains( $link, 'open-plugin-details-modal' ) || str_contains( $link, 'deckerwebplugins.com/en/plugins/purify-elementor/' ) ) {
                    if ( $added ) { unset( $links[ $key ] ); } else { $links[ $key ] = $details; $added = true; }
                }
            }
            if ( ! $added ) { $links[] = $details; }
        }
        foreach ( $links as $link ) { if ( str_contains( $link, 'data-ddw-pe-newsletter' ) ) { return $links; } }
        $links[] = '<a data-ddw-pe-newsletter href="' . esc_url( self::newsletter() ) . '">' . esc_html__( 'Newsletter', 'purify-elementor' ) . '</a>';
        return $links;
    }
    /**
     * Describe the installed host, also when the remote release service is unavailable.
     * @param mixed $response Existing API response for this or another plugin.
     * @param string $action Plugin API action.
     * @param mixed $args API arguments, with the exact installed slug required.
     * @return mixed Local, escaped plugin details or the untouched unrelated response.
     */
    public static function details( $response, $action, $args ) {
        if ( 'plugin_information' !== $action || ! is_object( $args ) || 'purify-elementor' !== ( $args->slug ?? '' ) ) { return $response; }
        if ( is_object( $response ) && ! is_wp_error( $response ) && isset( $response->version ) && is_string( $response->version ) && version_compare( $response->version, DDW_Purify_Elementor::VERSION, '>=' ) ) { return $response; }
        return (object) array(
            'name' => 'Purify Elementor', 'slug' => 'purify-elementor', 'version' => DDW_Purify_Elementor::VERSION,
            'author' => 'David Decker – DECKERWEB', 'author_profile' => 'https://deckerwebplugins.com/',
            'homepage' => self::website(), 'requires' => '6.7', 'requires_php' => '8.1', 'external' => true,
            'banners' => array( 'low' => plugins_url( 'assets/artwork/banner-' . self::language() . '-772x250.png', DDW_PE_PLUGIN_FILE ), 'high' => plugins_url( 'assets/artwork/banner-' . self::language() . '.png', DDW_PE_PLUGIN_FILE ) ),
            'sections' => array(
                'description' => '<p>' . esc_html( DDW_Purify_Elementor::text( 'A calmer Elementor workspace. Existing content and stored Elementor preferences remain intact.', 'Eine ruhigere Elementor-Oberfläche. Vorhandene Inhalte und gespeicherte Elementor-Einstellungen bleiben erhalten.' ) ) . '</p>',
                'changelog' => wp_kses_post( ddw_pe_changelog_html() ),
            ),
        );
    }
    /** @return void Output the escaped right-hand footer block, preserving its established order. */
    public static function footer() {
        echo '<span>© 2026 <a href="' . esc_url( 'https://deckerwebplugins.com/' . self::language() . '/' ) . '" target="_blank" rel="noopener noreferrer">David Decker – DECKERWEB</a></span>';
        echo '<span class="ddw-pe-footer-links"><a href="' . esc_url( self::website() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Plugin website', 'purify-elementor' ) . '</a>';
        echo '<a href="https://github.com/deckerweb/purify-elementor" target="_blank" rel="noopener noreferrer">' . esc_html__( 'GitHub repository', 'purify-elementor' ) . '</a>';
        echo '<a href="' . esc_url( self::newsletter() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Newsletter', 'purify-elementor' ) . '</a></span>';
    }
}
