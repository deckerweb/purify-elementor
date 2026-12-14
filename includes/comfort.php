<?php
/** Personal editor comfort, temporary cleanup comparison and local support information. */
defined( 'ABSPATH' ) || exit;

/** Keep website configuration separate from personal, site-specific editor preferences. */
final class DDW_PE_Comfort {
    const USER_OPTION = 'ddw_pe_comfort';
    const PAUSE_SECONDS = 900;

    /** @return void Register scoped interfaces; no frontend assets or background work. */
    public static function register() {
        add_action( 'admin_post_ddw_pe_personal', array( __CLASS__, 'personal_action' ) );
        add_action( 'show_user_profile', array( __CLASS__, 'profile_fields' ) );
        add_action( 'admin_footer-profile.php', array( __CLASS__, 'profile_pause_form' ) );
        add_action( 'personal_options_update', array( __CLASS__, 'save_profile' ) );
        add_action( 'elementor/editor/after_enqueue_scripts', array( __CLASS__, 'editor_assets' ), 1000 );
        add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar' ), 100 );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'toolbar_assets' ) );
    }

    /** @return bool Whether this signed-in user can work with website content. */
    public static function allowed() {
        return is_user_logged_in() && ( current_user_can( 'edit_posts' ) || current_user_can( 'edit_pages' ) || current_user_can( 'manage_options' ) );
    }

    /** @return array<string,bool> Strict, site-specific preferences for the current user. */
    public static function preferences() {
        $stored = get_user_option( self::USER_OPTION );
        return array( 'compact' => is_array( $stored ) && in_array( $stored['compact'] ?? null, array( true, 1, '1' ), true ), 'free_templates' => is_array( $stored ) && in_array( $stored['free_templates'] ?? null, array( true, 1, '1' ), true ) );
    }

    /** @return string Site-scoped short-lived cookie name; no database pause records. */
    public static function cookie_name() {
        return 'ddw_pe_pause_' . get_current_blog_id();
    }

    /**
     * Bind a comparison pause to this user, login session, website and expiry.
     * @param int $until Expiration timestamp.
     * @return string HMAC; the login token itself is never exposed or stored here.
     */
    private static function signature( $until ) {
        return hash_hmac( 'sha256', get_current_user_id() . '|' . get_current_blog_id() . '|' . wp_get_session_token() . '|' . $until, wp_salt( 'auth' ) );
    }

    /** @return int Valid future expiration for this login, or zero. */
    public static function paused_until() {
        $name = self::cookie_name();
        $raw = isset( $_COOKIE[ $name ] ) && is_string( $_COOKIE[ $name ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ $name ] ) ) : '';
        if ( ! $raw || ! self::allowed() || ! preg_match( '/^(\d{10})\.([a-f0-9]{64})$/D', $raw, $matches ) ) { return 0; }
        $until = (int) $matches[1];
        return $until > time() && $until <= time() + self::PAUSE_SECONDS && hash_equals( self::signature( $until ), $matches[2] ) ? $until : 0;
    }

    /** @return bool Whether cleanup is temporarily paused for this login only. */
    public static function is_paused() { return self::paused_until() > 0; }

    /** @return bool Whether a scalar, normalized request method is POST. */
    private static function is_post() {
        return isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) && 'POST' === sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) );
    }

    /**
     * Update only this user's view choices or signed comparison cookie.
     * @return void Redirect locally after capability, POST, operation and nonce checks.
     */
    public static function personal_action() {
        if ( ! self::allowed() || ! self::is_post() ) { wp_die( esc_html__( 'Permission denied.', 'purify-elementor' ), '', array( 'response' => 403 ) ); }
        check_admin_referer( 'ddw_pe_personal', 'ddw_pe_personal_nonce' );
        $mode = isset( $_POST['mode'] ) && is_string( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : '';
        if ( ! in_array( $mode, array( 'pause', 'resume', 'preferences' ), true ) ) { wp_die( esc_html__( 'Invalid request.', 'purify-elementor' ), '', array( 'response' => 400 ) ); }
        if ( 'preferences' === $mode ) {
            self::store_preferences();
        } else {
            $until = 'pause' === $mode ? time() + self::PAUSE_SECONDS : 0;
            $value = $until ? $until . '.' . self::signature( $until ) : '';
            setcookie( self::cookie_name(), $value, array( 'expires' => $until ?: time() - HOUR_IN_SECONDS, 'path' => COOKIEPATH ?: '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
        }
        $fallback = current_user_can( 'manage_options' ) ? DDW_Purify_Elementor::settings_url() : admin_url( 'profile.php#ddw-pe-personal' );
        $referer = wp_get_referer();
        $return = wp_validate_redirect( is_string( $referer ) ? $referer : '', $fallback );
        $return = remove_query_arg( array( 'settings-updated', 'ddw-pe-saved' ), $return );
        if ( 'preferences' === $mode ) { $return = add_query_arg( 'ddw-pe-saved', wp_create_nonce( 'ddw_pe_saved' ), $return ); }
        wp_safe_redirect( $return );
        exit;
    }

    /**
     * Store strict personal booleans with the relevant form nonce checked at the input boundary.
     * @param bool $profile Whether the request came from WordPress's own profile form.
     * @return void Persist only the signed-in user's website-specific preferences.
     */
    private static function store_preferences( $profile = false ) {
        if ( $profile ) { check_admin_referer( 'ddw_pe_profile', 'ddw_pe_profile_nonce' ); } else { check_admin_referer( 'ddw_pe_personal', 'ddw_pe_personal_nonce' ); }
        $values = array();
        foreach ( array( 'compact', 'free_templates' ) as $key ) { $values[ $key ] = isset( $_POST[ 'ddw_pe_' . $key ] ) && '1' === $_POST[ 'ddw_pe_' . $key ]; }
        update_user_option( get_current_user_id(), self::USER_OPTION, $values, false );
    }

    /**
     * Show personal options in the signed-in user's existing WordPress profile.
     * @param WP_User $user Profile owner.
     * @return void No fields on another user's profile or for users without editor capabilities.
     */
    public static function profile_fields( $user ) {
        if ( ! self::allowed() || get_current_user_id() !== (int) $user->ID ) { return; }
        echo '<h2 id="ddw-pe-personal">Purify Elementor</h2>';
        wp_nonce_field( 'ddw_pe_profile', 'ddw_pe_profile_nonce', false );
        self::preference_fields();
        echo '<p>' . esc_html__( 'Save these personal choices with Update Profile. Existing editor tabs need a reload.', 'purify-elementor' ) . '</p>';
        echo '<p><button class="button" type="submit" form="ddw-pe-profile-pause">' . esc_html( self::is_paused() ? __( 'Resume cleanup now', 'purify-elementor' ) : __( 'Pause for 15 minutes', 'purify-elementor' ) ) . '</button></p><p class="description">' . esc_html__( 'The pause affects only this login for 15 minutes; website settings and other users stay unchanged.', 'purify-elementor' ) . '</p>';
    }

    /** @return void Output a separate native form outside WordPress's profile form, addressed by the form attribute. */
    public static function profile_pause_form() {
        if ( ! self::allowed() ) { return; }
        echo '<form id="ddw-pe-profile-pause" method="post" action="' . esc_url( add_query_arg( 'action', 'ddw_pe_personal', admin_url( 'admin-post.php' ) ) ) . '"><input type="hidden" name="mode" value="' . ( self::is_paused() ? 'resume' : 'pause' ) . '">';
        self::personal_nonce_field();
        echo '</form>';
    }

    /**
     * Save only the current user's own profile choices, with both WordPress and host nonces.
     * @param int $user_id User whose profile WordPress is updating.
     * @return void Leave unrelated profile data untouched.
     */
    public static function save_profile( $user_id ) {
        if ( ! self::allowed() || get_current_user_id() !== (int) $user_id || ! self::is_post() ) { return; }
        if ( ! isset( $_POST['ddw_pe_profile_nonce'] ) ) { return; }
        self::store_preferences( true );
    }

    /** @return void Output a WordPress-generated nonce without duplicate IDs across the separate personal forms. */
    private static function personal_nonce_field() {
        echo '<input type="hidden" name="ddw_pe_personal_nonce" value="' . esc_attr( wp_create_nonce( 'ddw_pe_personal' ) ) . '">';
    }

    /** @return void Render the two personal checkboxes inside an existing authorized form. */
    private static function preference_fields() {
        $preferences = self::preferences();
        foreach ( array( 'compact' => __( 'Compact widget overview', 'purify-elementor' ), 'free_templates' => __( 'Hide clearly paid remote templates in my library view', 'purify-elementor' ) ) as $key => $label ) {
            echo '<p><label><input type="checkbox" name="ddw_pe_' . esc_attr( $key ) . '" value="1" ' . checked( $preferences[ $key ], true, false ) . '> ' . esc_html( $label ) . '</label></p>';
        }
        echo '<p class="description">' . esc_html__( 'Only for you on this website. Local and cloud templates and entries with unknown access requirements stay visible. A free Elementor account may still be required.', 'purify-elementor' ) . '</p>';
    }

    /** @return void Render separately submitted personal controls and an on-demand local diagnostic. */
    public static function settings_panel() {
        if ( ! self::allowed() ) { return; }
        echo '<section class="ddw-pe-comfort" aria-labelledby="ddw-pe-personal-title"><h2 id="ddw-pe-personal-title">' . esc_html__( 'My editor preferences', 'purify-elementor' ) . '</h2>';
        // Read-only response marker; never authorizes or performs a mutation.
        if ( isset( $_GET['ddw-pe-saved'] ) && is_string( $_GET['ddw-pe-saved'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['ddw-pe-saved'] ) ), 'ddw_pe_saved' ) ) { echo '<p role="status">' . esc_html__( 'Personal preferences saved.', 'purify-elementor' ) . '</p>'; }
        echo '<form method="post" action="' . esc_url( add_query_arg( 'action', 'ddw_pe_personal', admin_url( 'admin-post.php' ) ) ) . '"><input type="hidden" name="mode" value="preferences">';
        self::personal_nonce_field();
        self::preference_fields();
        submit_button( __( 'Save my preferences', 'purify-elementor' ), 'secondary', 'ddw-pe-save-personal', false );
        echo '</form><h3>' . esc_html__( 'Compare without cleanup', 'purify-elementor' ) . '</h3><p>' . esc_html__( 'Pause all Purify adjustments for this login for 15 minutes. Other users and website settings are unaffected. The next page load resumes automatically after expiry; save before reloading an existing editor tab.', 'purify-elementor' ) . '</p>';
        self::pause_form();
        echo '</section>';
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        echo '<section class="ddw-pe-comfort"><h2>' . esc_html__( 'Local support information', 'purify-elementor' ) . '</h2><p>' . esc_html__( 'Local information only. No site address, user details, login tokens or content are included or sent anywhere.', 'purify-elementor' ) . '</p><details id="ddw-pe-diagnostic"><summary>' . esc_html__( 'Show diagnostic information', 'purify-elementor' ) . '</summary><label class="screen-reader-text" for="ddw-pe-diagnostic-text">' . esc_html__( 'Diagnostic information', 'purify-elementor' ) . '</label><textarea id="ddw-pe-diagnostic-text" readonly rows="16" data-report="' . esc_attr( self::diagnostic() ) . '"></textarea><p><button type="button" class="button" id="ddw-pe-copy-diagnostic">' . esc_html__( 'Copy information', 'purify-elementor' ) . '</button> <span id="ddw-pe-copy-status" role="status"></span></p></details></section>';
    }

    /** @return void Output a POST-only pause/resume form with a visible signed-in status. */
    public static function pause_form() {
        $paused = self::is_paused();
        echo '<form method="post" action="' . esc_url( add_query_arg( 'action', 'ddw_pe_personal', admin_url( 'admin-post.php' ) ) ) . '"><input type="hidden" name="mode" value="' . ( $paused ? 'resume' : 'pause' ) . '">';
        self::personal_nonce_field();
        if ( $paused ) { echo '<p role="status">' . esc_html__( 'Cleanup is paused for this login.', 'purify-elementor' ) . '</p>'; }
        submit_button( $paused ? __( 'Resume cleanup now', 'purify-elementor' ) : __( 'Pause for 15 minutes', 'purify-elementor' ), 'secondary', 'ddw-pe-pause', false );
        echo '</form>';
    }

    /**
     * Show a compact temporary pause state, with a nonce-protected POST resume action.
     * @param WP_Admin_Bar $bar WordPress admin toolbar.
     * @return void No node while cleanup is running or after the pause has expired.
     */
    public static function admin_bar( $bar ) {
        if ( ! is_admin() || ! self::allowed() || ! self::is_paused() ) { return; }
        $url = current_user_can( 'manage_options' ) ? DDW_Purify_Elementor::settings_url() . '#ddw-pe-personal-title' : admin_url( 'profile.php#ddw-pe-personal' );
        $bar->add_node( array( 'id' => 'ddw-pe-comfort', 'title' => '<span data-ddw-pe-pause-until="' . esc_attr( self::paused_until() ) . '">' . esc_html__( 'Purify: paused', 'purify-elementor' ) . '</span>', 'href' => $url ) );
        $form = '<form class="ddw-pe-toolbar-resume" method="post" action="' . esc_url( add_query_arg( 'action', 'ddw_pe_personal', admin_url( 'admin-post.php' ) ) ) . '"><input type="hidden" name="mode" value="resume"><input type="hidden" name="ddw_pe_personal_nonce" value="' . esc_attr( wp_create_nonce( 'ddw_pe_personal' ) ) . '"><button type="submit">' . esc_html__( 'Resume cleanup', 'purify-elementor' ) . '</button></form>';
        $bar->add_node( array( 'id' => 'ddw-pe-resume', 'parent' => 'ddw-pe-comfort', 'title' => $form, 'href' => false ) );
    }

    /** @return void Load the tiny toolbar stylesheet only for an active personal pause. */
    public static function toolbar_assets() {
        if ( self::allowed() && self::is_paused() ) {
            wp_enqueue_style( 'ddw-pe-toolbar', plugins_url( 'assets/toolbar.css', DDW_PE_PLUGIN_FILE ), array(), DDW_Purify_Elementor::VERSION );
            wp_enqueue_script( 'ddw-pe-toolbar', plugins_url( 'assets/toolbar.js', DDW_PE_PLUGIN_FILE ), array(), DDW_Purify_Elementor::VERSION, true );
        }
    }

    /** @return string Plain, bounded diagnostic built from local runtime evidence, never external calls. */
    public static function diagnostic() {
        global $wp_version;
        $host = $GLOBALS['ddw_purify_elementor_instance'];
        $lines = array( 'Purify Elementor ' . DDW_Purify_Elementor::VERSION, 'WordPress ' . $wp_version, 'PHP ' . PHP_VERSION, 'Elementor ' . ( defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : __( 'Not active', 'purify-elementor' ) ), 'Pro: ' . ( DDW_Purify_Elementor::has_pro() ? __( 'Detected', 'purify-elementor' ) : __( 'Not active', 'purify-elementor' ) ), __( 'Current login pause:', 'purify-elementor' ) . ' ' . ( self::is_paused() ? __( 'Active', 'purify-elementor' ) : __( 'Off', 'purify-elementor' ) ) );
        $options = $host->options();
        foreach ( $options as $key => $enabled ) { $lines[] = $key . ': ' . ( $enabled ? '1' : '0' ); }
        foreach ( self::preferences() as $key => $enabled ) { $lines[] = 'personal_' . $key . ': ' . ( $enabled ? '1' : '0' ); }
        $state = ! defined( 'ELEMENTOR_VERSION' ) ? __( 'Dependency unavailable', 'purify-elementor' ) : ( self::is_paused() ? __( 'Paused for this login', 'purify-elementor' ) : __( 'Not inspected on this page', 'purify-elementor' ) );
        foreach ( array( 'cleanup', 'hide_locked_widgets', 'hide_ai', 'hide_news', 'hide_dashboard_widget' ) as $key ) { $lines[] = $key . ' — ' . ( $options[ $key ] ? $state : __( 'Off', 'purify-elementor' ) ); }
        $lines[] = __( 'Editor and remote template targets are not present on this settings page. Their absence here is not a compatibility failure.', 'purify-elementor' );
        $lines[] = __( 'No version allowlist is used. Missing individual targets never disable the other cleanup rules.', 'purify-elementor' );
        return implode( "\n", $lines );
    }

    /** @return void Load view-only tools solely in an actual Elementor editor with available handles. */
    public static function editor_assets() {
        if ( ! self::allowed() || ! wp_script_is( 'elementor-editor', 'registered' ) ) { return; }
        $preferences = self::preferences();
        $paused = self::paused_until();
        if ( ! $paused && ! $preferences['compact'] && ! $preferences['free_templates'] ) { return; }
        wp_enqueue_style( 'ddw-pe-editor-comfort', plugins_url( 'assets/editor-comfort.css', DDW_PE_PLUGIN_FILE ), array(), DDW_Purify_Elementor::VERSION . '.' . filemtime( dirname( __DIR__ ) . '/assets/editor-comfort.css' ) );
        wp_enqueue_script( 'ddw-pe-editor-comfort', plugins_url( 'assets/editor-comfort.js', DDW_PE_PLUGIN_FILE ), array( 'elementor-editor' ), DDW_Purify_Elementor::VERSION, true );
        wp_localize_script( 'ddw-pe-editor-comfort', 'ddwPeComfort', array( 'compact' => ! $paused && $preferences['compact'], 'freeTemplates' => ! $paused && $preferences['free_templates'], 'pausedUntil' => $paused, 'action' => add_query_arg( 'action', 'ddw_pe_personal', admin_url( 'admin-post.php' ) ), 'nonce' => wp_create_nonce( 'ddw_pe_personal' ), 'labels' => array( 'free' => __( 'Hide paid templates', 'purify-elementor' ), 'hint' => __( 'Local, cloud and unclassified templates remain visible. A free account may still be required.', 'purify-elementor' ), 'empty' => __( 'No clearly free templates are visible in these results. Turn off the filter to see all results.', 'purify-elementor' ), 'pause' => __( 'Purify is paused for this login.', 'purify-elementor' ), 'ended' => __( 'The pause has ended. Save your changes, then reload to restore cleanup.', 'purify-elementor' ), 'resume' => __( 'Resume cleanup', 'purify-elementor' ) ) ) );
    }
}
