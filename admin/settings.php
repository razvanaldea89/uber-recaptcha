<?php


/**
 * The dashboard-specific functionality of the plugin.
 *
 *
 * @package    Uber_Recaptcha
 * @subpackage Uber_Recaptcha/admin/settings
 * @author     Cristian Raiber <hi@cristian.raiber.me>
 */
class NCR_options_panel extends NCR_render_engine {

	/**
	 * Initialize the class and set its properties.
	 *
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'ncr_register_menu_page' ) );

		// load styles
		add_action( 'admin_enqueue_scripts', array( $this, 'back_end_styles' ) );

	}


	/**
	 * Function that handles the creation of a new menu page for the plugin
	 *
	 * @since   1.0.0
	 */
	public function ncr_register_menu_page() {
		add_menu_page( __( 'Uber reCaptcha', 'uber-nocaptcha-recaptcha' ),       // page title
			__( 'Uber reCaptcha', 'uber-nocaptcha-recaptcha' ),       // menu title
			'manage_options',                               // capability
			'uber-ncr-settings',                            // menu-slug
			array( $this, 'ncr_render_settings' ),          // callback function to render the options
			'dashicons-shield-alt'  // icon
		);

	}

	public function back_end_styles() {

		// load styles
		wp_register_style( 'uncr-back-end-style', UNCR__PLUGIN_URL . '/assets/css/back-end-styles.css', false, '1.0' );
		wp_enqueue_style( 'uncr-back-end-style' );

	}

	/**
	 * Function that holds the required back-end field mark-up.
	 *
	 * @since   1.0.0
	 *
	 * @return  array   $settings   Holds all the mark-up required for the field rendering engine to render the fields
	 */
	public function ncr_settings_fields() {

		$settings = array(

			'public-key'       => array(
				'title' => __( 'reCaptcha site key', 'uber-nocaptcha-recaptcha' ),
				'type'  => 'text',
				'id'    => 'public_key_text' // id is generated using name + '_' + type
			),
			'private-key'      => array(
				'title' => __( 'reCaptcha secret key', 'uber-nocaptcha-recaptcha' ),
				'type'  => 'text',
				'id'    => 'private_key_text' // id is generated using name + '_' + type
			),
			'captcha-key-type' => array(
				'title'   => __( 'Captcha key type<br />( reCaptcha V2 )', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'radio',
				'id'      => 'captcha_key_type',
				'options' => array( //keys in the array should always be prefixed
	                    'invisible' => __( 'Invisible', 'uber-nocaptcha-recaptcha' ),
	                    'normal' => __( 'I\'m not a robot.', 'uber-nocaptcha-recaptcha' ),
				),
			),
			'captcha-theme'    => array(
				'title'   => __( 'Select reCaptcha skin', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'radio',
				'id'      => 'captcha_theme_radio',
				'options' => array(
					'dark'  => __( 'Dark Theme', 'uber-nocaptcha-recaptcha' ),
					'light' => __( 'Light Theme', 'uber-nocaptcha-recaptcha' ),
				),
			),
			'captcha-type'     => array(
				'title'   => __( 'Captcha type', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'radio',
				'id'      => 'captcha_type_radio',
				'options' => array( //keys in the array should always be prefixed
				                    'audio' => __( 'Audio Captcha', 'uber-nocaptcha-recaptcha' ),
				                    'image' => __( 'Image Captcha', 'uber-nocaptcha-recaptcha' ),
				),
			),
			'disable-submit-button'     => array(
				'title'   => __( 'Disable submit button ?', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'radio',
				'id'      => 'disable_submit_button',
				'options' => array( //keys in the array should always be prefixed
	                    'yes' => __( 'Yes', 'uber-nocaptcha-recaptcha' ),
	                    'no' => __( 'No', 'uber-nocaptcha-recaptcha' ),
				),
			),
			'captcha-language' => array(
				'title'   => __( 'reCaptcha language', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'select',
				'id'      => 'captcha_language_select',
				'options' => array(
					__( 'Auto Detect', 'uber-nocaptcha-recaptcha' )         		=> '',
					__( 'Arabic', 'uber-nocaptcha-recaptcha' )         			=> 'ar',
					__( 'Afrikaans', 'uber-nocaptcha-recaptcha' )         		=> 'af',
					__( 'Amharic', 'uber-nocaptcha-recaptcha' )         			=> 'am',
					__( 'Armenian', 'uber-nocaptcha-recaptcha' )         			=> 'hy',
					__( 'Azerbaijani', 'uber-nocaptcha-recaptcha' )         		=> 'az',
					__( 'Basque', 'uber-nocaptcha-recaptcha' )         			=> 'eu',
					__( 'Bengali', 'uber-nocaptcha-recaptcha' )         			=> 'bn',
					__( 'Bulgarian', 'uber-nocaptcha-recaptcha' )         		=> 'bg',
					__( 'Catalan', 'uber-nocaptcha-recaptcha' )         			=> 'ca',
					__( 'Chinese (Hong Kong)', 'uber-nocaptcha-recaptcha' )      	=> 'zh-HK',
					__( 'Chinese (Simplified)', 'uber-nocaptcha-recaptcha' )     	=> 'zh-CN',
					__( 'Chinese (Traditional)', 'uber-nocaptcha-recaptcha' )   	=> 'zh-TW',
					__( 'Croatian', 'uber-nocaptcha-recaptcha' )         			=> 'hr',
					__( 'Czech', 'uber-nocaptcha-recaptcha' )         			=> 'cs',
					__( 'Danish', 'uber-nocaptcha-recaptcha' )         			=> 'da',
					__( 'Dutch', 'uber-nocaptcha-recaptcha' )         			=> 'nl',
					__( 'English (UK)', 'uber-nocaptcha-recaptcha' )         		=> 'en-GB',
					__( 'English (US)', 'uber-nocaptcha-recaptcha' )         		=> 'en',
					__( 'Estonian', 'uber-nocaptcha-recaptcha' )         			=> 'et',
					__( 'Filipino', 'uber-nocaptcha-recaptcha' )         			=> 'fil',
					__( 'Finnish', 'uber-nocaptcha-recaptcha' )         			=> 'fi',
					__( 'French', 'uber-nocaptcha-recaptcha' )         			=> 'fr',
					__( 'French (Canadian)', 'uber-nocaptcha-recaptcha' )         => 'fr-CA',
					__( 'Galician', 'uber-nocaptcha-recaptcha' )         			=> 'gl',
					__( 'Georgian', 'uber-nocaptcha-recaptcha' )         			=> 'ka',
					__( 'German', 'uber-nocaptcha-recaptcha' )         			=> 'de',
					__( 'German (Austria)', 'uber-nocaptcha-recaptcha' )         	=> 'de-AT',
					__( 'German (Switzerland)', 'uber-nocaptcha-recaptcha' )    	=> 'de-CH',
					__( 'Greek', 'uber-nocaptcha-recaptcha' )         			=> 'el',
					__( 'Gujarati', 'uber-nocaptcha-recaptcha' )         			=> 'gu',
					__( 'Hebrew', 'uber-nocaptcha-recaptcha' )         			=> 'iw',
					__( 'Hindi', 'uber-nocaptcha-recaptcha' )         			=> 'hi',
					__( 'Hungarain', 'uber-nocaptcha-recaptcha' )         		=> 'hu',
					__( 'Icelandic', 'uber-nocaptcha-recaptcha' )         		=> 'is',
					__( 'Indonesian', 'uber-nocaptcha-recaptcha' )         		=> 'id',
					__( 'Italian', 'uber-nocaptcha-recaptcha' )         			=> 'it',
					__( 'Japanese', 'uber-nocaptcha-recaptcha' )         			=> 'ja',
					__( 'Kannada', 'uber-nocaptcha-recaptcha' )         			=> 'kn',
					__( 'Korean', 'uber-nocaptcha-recaptcha' )         			=> 'ko',
					__( 'Laothian', 'uber-nocaptcha-recaptcha' )         			=> 'lo',
					__( 'Latvian', 'uber-nocaptcha-recaptcha' )         			=> 'lv',
					__( 'Lithuanian', 'uber-nocaptcha-recaptcha' )         		=> 'lt',
					__( 'Malay', 'uber-nocaptcha-recaptcha' )         			=> 'ms',
					__( 'Malayalam', 'uber-nocaptcha-recaptcha' )         		=> 'ml',
					__( 'Marathi', 'uber-nocaptcha-recaptcha' )         			=> 'mr',
					__( 'Mongolian', 'uber-nocaptcha-recaptcha' )         		=> 'mn',
					__( 'Norwegian', 'uber-nocaptcha-recaptcha' )         		=> 'no',
					__( 'Persian', 'uber-nocaptcha-recaptcha' )         			=> 'fa',
					__( 'Polish', 'uber-nocaptcha-recaptcha' )         			=> 'pl',
					__( 'Portuguese', 'uber-nocaptcha-recaptcha' )         		=> 'pt',
					__( 'Portuguese (Brazil)', 'uber-nocaptcha-recaptcha' )     	=> 'pt-BR',
					__( 'Portuguese (Portugal)', 'uber-nocaptcha-recaptcha' )		=> 'pt-PT',
					__( 'Romanian', 'uber-nocaptcha-recaptcha' )					=> 'ro',
					__( 'Russian', 'uber-nocaptcha-recaptcha' )         			=> 'ru',
					__( 'Serbian', 'uber-nocaptcha-recaptcha' )         			=> 'sr',
					__( 'Sinhalese', 'uber-nocaptcha-recaptcha' )         		=> 'si',
					__( 'Slovak', 'uber-nocaptcha-recaptcha' )         			=> 'sk',
					__( 'Slovenian', 'uber-nocaptcha-recaptcha' )         		=> 'sl',
					__( 'Spanish', 'uber-nocaptcha-recaptcha' )         			=> 'es',
					__( 'Spanish (Latin America)', 'uber-nocaptcha-recaptcha' )	=> 'es-419',
					__( 'Swahili', 'uber-nocaptcha-recaptcha' )         			=> 'sw',
					__( 'Swedish', 'uber-nocaptcha-recaptcha' )         			=> 'sv',
					__( 'Tamil', 'uber-nocaptcha-recaptcha' )         			=> 'ta',
					__( 'Telugu', 'uber-nocaptcha-recaptcha' )         			=> 'te',
					__( 'Thai', 'uber-nocaptcha-recaptcha' )         				=> 'th',
					__( 'Turkish', 'uber-nocaptcha-recaptcha' )        			=> 'tr',
					__( 'Ukrainian', 'uber-nocaptcha-recaptcha' )         		=> 'uk',
					__( 'Urdu', 'uber-nocaptcha-recaptcha' )         				=> 'ur',
					__( 'Vietnamese', 'uber-nocaptcha-recaptcha' )         		=> 'vi',
					__( 'Zulu', 'uber-nocaptcha-recaptcha' )         				=> 'zu',

				),
			),
			
			'captcha-presence' => array(
				'title'   => __( 'Enable reCaptcha on:', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'checkbox',
				'id'      => 'captcha_presence_checkbox',
				'options' => array( //keys in the array should always be prefixed
	                    'uncr_login_form'    => __( 'Login Screen', 'uber-nocaptcha-recaptcha' ),
	                    'uncr_register_form' => __( 'Register Screen', 'uber-nocaptcha-recaptcha' ),
	                    'uncr_comment_form'  => __( 'Comment Form', 'uber-nocaptcha-recaptcha' ),
	                    'uncr_lost_pwd'      => __( 'Recover Password Form', 'uber-nocaptcha-recaptcha' ),
				),
			),

			'show-logged-users' => array(
				'title'   => __( 'Enable reCaptcha for logged in users:', 'uber-nocaptcha-recaptcha' ),
				'type'    => 'multicheckbox',
				'id'      => 'show_logged_users',
				'options' => $this->uncr_get_wp_roles(),
			),

		);

		return $settings;

	}

	/**
	 * Function that registers the settings sections
	 */
	public function ncr_render_settings() {

		// Check that the user is allowed to update options
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'uber-nocaptcha-recaptcha' ) );
		}

		// save options
		$this->ncr_save_settings();

		register_setting( 'uncr_settings_group', 'uncr_settings', array( $this, 'uncr_validate_fields' ) );
		add_settings_section( 'uncr_settings_section', null, null, 'uncr_settings_section_call' );

		foreach ( $this->ncr_settings_fields() as $settings_id => $settings_arguments ) {

			add_settings_field( $settings_id,                        // unique ID for the field
				$settings_arguments['title'],        // title of the field
				array( $this, 'ncr_render_field' ),   // function callback
				'uncr_settings_section_call',        // page name, should be the same as the last argument used in add_settings_section
				'uncr_settings_section',             // same as first argument passed to add_settings_section
				$settings_arguments                  // $args, passed as array; defined in ncr_settings_field()
			);
		} ?>

		<!-- Create a header in the default WordPress 'wrap' container -->
		<div class='wrap uncr-wrap'>

			<h1><?php esc_html_e( 'Uber Google reCaptcha plugin', 'uber-nocaptcha-recaptcha' ); ?></h1>
			<p class="uncr-about-text"><?php echo esc_html__( 'Thank you for choosing Uber Google reCaptcha plugin. An easy to use security plugin that adds Googles\' reCaptcha to comment, register & lost password forms.', 'uber-nocaptcha-recaptcha' ); ?>

			<div class='uncr-badge'>
				<span><?php echo esc_html__( 'Version: ', 'uber-nocaptcha-recaptcha' ) . UNCR__PLUGIN_VERSION; ?></span></div>

			<?php settings_errors(); ?>

			<form method="post" action="">

				<?php

				$options = get_option( 'uncr_settings' );

				if ( empty( $options['public_key_text'] ) || empty( $options['private_key_text'] ) ) { ?>
					<p class="get-recaptcha-key"><?php echo esc_html__( 'Get your reCaptcha site & secret keys by clicking the following link:  ', 'uber-nocaptcha-recaptcha' ) . '<a href="https://www.google.com/recaptcha/intro/index.html" target="_blank" title="Google reCaptcha">' . esc_html__( 'Opens in a new tab', 'uber-nocaptcha-recaptcha' ) . '</a>'; ?></p>
				<?php } ?>

				<?php settings_fields( 'uncr_settings_group' );               //settings group, defined as first argument in register_setting ?>
				<?php do_settings_sections( 'uncr_settings_section_call' );   //same as last argument used in add_settings_section ?>
				<?php submit_button(); ?>

				<?php wp_nonce_field( 'uncr_settings_nonce' ); ?>
				<div class="clear"></div>
			</form>

			<div class="clear"></div>

		</div>

	<?php }

	/**
	 * Function that calls the rendering engine
	 *
	 * @param   array $args Each array entry defiend in the ncr_settings_fields() is passed as a parameter to this
	 *                      function
	 *
	 * @since   1.0.0
	 */

	public function ncr_render_field( $args ) {

		switch ( $args['type'] ) {

			case 'text':
				echo $this->render_text_field( $args );
				break;
			case 'radio':
				echo $this->render_radio_field( $args );
				break;
			case 'multicheckbox':
				echo $this->render_multicheckbox_field( $args );
				break;
			case 'checkbox':
				echo $this->render_checkbox_field( $args );
				break;
			case 'select':
				echo $this->render_select_field( $args );
				break;

		}

	}


	/**
	 * Function that saves the plugin options to the database
	 *
	 * @since   1.0.0
	 */
	public function ncr_save_settings() {

		if ( isset( $_POST['uncr_settings'] ) && check_admin_referer( 'uncr_settings_nonce', '_wpnonce' ) ) {

			foreach ( $_POST['uncr_settings'] as $field_id => $field ) {
				if ( is_array( $field ) ) {
					$_POST['uncr_settings'][ $field_id ]  = array_map( 'sanitize_text_field', $_POST['uncr_settings'][$field_id] );
				} else {
					$_POST['uncr_settings'][ $field_id ]  = sanitize_text_field( $_POST['uncr_settings'][$field_id] );
				}
			}

			update_option( 'uncr_settings', $_POST['uncr_settings'] );

		}
	}

	public function uncr_validate_fields( $input ) {

		// Create our array for storing the validated options
		$output = array();

		// Loop through each of the incoming options
		foreach ( $input as $key => $value ) {

			// Check to see if the current option has a value. If so, process it.
			if ( isset( $input[ $key ] ) && !is_array( $value )  ) {

				// Strip all HTML and PHP tags and properly handle quoted strings
				$output[ $key ] = strip_tags( stripslashes( $input[ $key ] ) );

			}else{

				$output[ $key ] = $value;

			} // end if

		} // end foreach

		// Return the array processing any additional functions filtered by this action
		return apply_filters( 'uncr_plugin_validate_settings', $output, $input );
	}

	public function uncr_get_wp_roles() {
		$editable_roles = array_reverse( get_editable_roles() );
		
		$formatted_roles = array();

        foreach ( $editable_roles as $role => $details ) {
                $name = translate_user_role($details['name'] );
                $formatted_roles[$role] = $name;
        }

        return $formatted_roles;

	}

}

// instantiate the class
new ncr_options_panel();