<?php

namespace ReadingTimeProgress;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReadingTime {

	public function __construct() {
		add_filter( 'the_content', [ $this, 'add_reading_time_badge' ] );
		add_action( 'wp_footer', [ $this, 'add_progress_bar_markup' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Enqueue frontend scripts and styles
	 */
	public function enqueue_assets() {
		if ( ! is_singular( $this->get_enabled_post_types() ) ) {
			return;
		}

		wp_enqueue_style( 'rtpb-styles', RTPB_URL . 'assets/css/reading-time.css', [], RTPB_VERSION );
		wp_enqueue_script( 'rtpb-scripts', RTPB_URL . 'assets/js/reading-time.js', [], RTPB_VERSION, true );
	}

	/**
	 * Calculate reading time based on word count
	 */
	public function calculate_reading_time( $content ) {
		$word_count = str_word_count( strip_tags( $content ) );
		$wpm        = 200; // Average words per minute
		$reading_time = ceil( $word_count / $wpm );

		return $reading_time;
	}

	/**
	 * Prepend the reading time badge to the content
	 */
	public function add_reading_time_badge( $content ) {
		if ( ! is_singular( $this->get_enabled_post_types() ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$reading_time = $this->calculate_reading_time( $content );
		$label = sprintf( _n( '%d min read', '%d min read', $reading_time, 'reading-time-progress' ), $reading_time );

		$badge = sprintf(
			'<div class="rtpb-badge">
				<svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
				<span>%s</span>
			</div>',
			esc_html( $label )
		);

		return $badge . $content;
	}

	/**
	 * Add progress bar container to footer
	 */
	public function add_progress_bar_markup() {
		if ( ! is_singular( $this->get_enabled_post_types() ) ) {
			return;
		}

		echo '<div id="rtpb-progress-container"><div id="rtpb-progress-bar"></div></div>';
	}

	/**
	 * Get enabled post types from settings
	 */
	private function get_enabled_post_types() {
		$options = get_option( 'rtpb_settings' );
		return ! empty( $options['post_types'] ) ? (array) $options['post_types'] : [ 'post' ];
	}
}
