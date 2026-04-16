<?php

namespace ReadingTimeProgress;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Settings {

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	public function add_settings_page() {
		add_options_page(
			__( 'Reading Time Settings', 'reading-time-progress' ),
			__( 'Reading Time', 'reading-time-progress' ),
			'manage_options',
			'reading-time-settings',
			[ $this, 'render_settings_page' ]
		);
	}

	public function register_settings() {
		register_setting( 'rtpb_settings_group', 'rtpb_settings' );

		add_settings_section(
			'rtpb_main_section',
			__( 'General Settings', 'reading-time-progress' ),
			null,
			'reading-time-settings'
		);

		add_settings_field(
			'rtpb_post_types',
			__( 'Enable for Post Types', 'reading-time-progress' ),
			[ $this, 'render_post_type_field' ],
			'reading-time-settings',
			'rtpb_main_section'
		);
	}

	public function render_post_type_field() {
		$options = get_option( 'rtpb_settings' );
		$selected_types = ! empty( $options['post_types'] ) ? (array) $options['post_types'] : [ 'post' ];
		
		$post_types = get_post_types( [ 'public' => true ], 'objects' );

		foreach ( $post_types as $post_type ) {
			if ( $post_type->name === 'attachment' ) continue;
			
			printf(
				'<label style="display:block; margin-bottom:5px;">
					<input type="checkbox" name="rtpb_settings[post_types][]" value="%s" %s> %s
				</label>',
				esc_attr( $post_type->name ),
				checked( in_array( $post_type->name, $selected_types ), true, false ),
				esc_html( $post_type->label )
			);
		}
	}

	public function render_settings_page() {
		?>
		<div class="wrap">
			<h1><?php _e( 'Reading Time & Progress Bar Settings', 'reading-time-progress' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'rtpb_settings_group' );
				do_settings_sections( 'reading-time-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
