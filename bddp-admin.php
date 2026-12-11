<?php

defined( 'ABSPATH' )or die( 'Stop! You can not do this!' );

function bddp_options_page() {
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline">Bangla Date Display Settings</h1>
		<a href="#how_to_use" class="page-title-action">How to use?</a>
		<hr class="wp-header-end">

		<div class="bddp-layout">
		<div class="bddp-main">

		<form id="bddp-settings-form" method="post" action="options.php">

			<?php

			function rplc_symbol( $symbol ) {
				$symbol = str_replace( '"', '&#34;', $symbol );
				return $symbol;
			}

			settings_fields( 'bddp-settings-group' );

			$bddp_options = get_option( "bddp_options" );
			if ( !is_array( $bddp_options ) ) {
				$bddp_options = array(
					'trans_dt' => '0',
					'trans_cmnt' => '0',
					'trans_num' => '0',
					'trans_cal' => '0',
					'bangla_calendar' => 'BD',
					'hijri_calendar' => 'umalqura',
					'ord_suffix' => '1',
					'separator' => ', ',
					'last_word' => '1',
					'hijri_adjust' => '0',
					'hijri_change_at' => '00:00',
					'hijri_months' => array(),
					'cal_wgt' => '0' );
			}
	
			$last_word  = ( $bddp_options['last_word'] ?? '0' ) === '1';
			$ord_suffix = ( $bddp_options['ord_suffix'] ?? '0' ) === '1';
			$hijri_change_at_value = trim( (string) ( $bddp_options['hijri_change_at'] ?? '00:00' ) );
			if ( preg_match( '/^(\d{1,2}):(\d{2})\s*(AM|PM|am|pm)$/', $hijri_change_at_value, $m ) ) {
				$hour_12 = (int) $m[1];
				$minute = (int) $m[2];
				$meridiem = strtolower( $m[3] );
				if ( $hour_12 >= 1 && $hour_12 <= 12 && $minute >= 0 && $minute <= 59 ) {
					$hour_24 = $hour_12 % 12;
					if ( 'pm' === $meridiem ) {
						$hour_24 += 12;
					}
					$hijri_change_at_value = sprintf( '%02d:%02d', $hour_24, $minute );
				}
			} elseif ( preg_match( '/^(\d{1,2}):(\d{2})$/', $hijri_change_at_value, $m ) ) {
				$hour_24 = (int) $m[1];
				$minute = (int) $m[2];
				if ( $hour_24 >= 0 && $hour_24 <= 23 && $minute >= 0 && $minute <= 59 ) {
					$hijri_change_at_value = sprintf( '%02d:%02d', $hour_24, $minute );
				} else {
					$hijri_change_at_value = '00:00';
				}
			} else {
				$hijri_change_at_value = '00:00';
			}

			?>
			
			<h2>Post/Page & Comment Section</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label>Language settings</label></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><span>Language settings</span></legend>
								<label for="bddp_options[trans_dt]"><input id="bddp_options[trans_dt]" type="checkbox" name="bddp_options[trans_dt]" value="1" <?php checked( $bddp_options['trans_dt'] ?? '0', '1' ); ?>/> Show post/page/comment's date and time in Bangla language</label>
								<br>
								<label for="bddp_options[trans_cmnt]"><input id="bddp_options[trans_cmnt]" type="checkbox" name="bddp_options[trans_cmnt]" value="1" <?php checked( $bddp_options['trans_cmnt'] ?? '0', '1' ); ?>/> Show comment count in Bangla language</label>
							</fieldset>
						</td>
					</tr>
				</tbody>
			</table>
			
			<h2>Date and Time (Shortcode/Widget)</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="bangla_calendar">Bangla Calendar</label></th>
						<td>
							<select id="bangla_calendar" name="bddp_options[bangla_calendar]">
								<?php
									$calendars = array(
										'BD' => 'Bangladesh',
										'IN' => 'India'
									);
									foreach($calendars as $key=>$value) {
										$selected = ($bddp_options['bangla_calendar'] == $key) ? 'selected' : '';
										echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="hijri_calendar">Hijri Calendar</label></th>
						<td>
							<select id="hijri_calendar" name="bddp_options[hijri_calendar]">
								<?php
									$hijri_variants = array(
										'umalqura' => 'Umm al-Qura (Saudi Arabia)',
										'tbla' => 'Tabular (Astronomical)',
										'civil' => 'Civil (Tabular)',
									);
									foreach($hijri_variants as $key=>$value) {
										$selected = ($bddp_options['hijri_calendar'] == $key) ? 'selected' : '';
										echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="hijri_adjust">Adjust Hijri Date</label></th>
						<td>
							<select id="hijri_adjust" name="bddp_options[hijri_adjust]">
								<?php
									$hijri_adjst_options = array(
										'-3 days' => '-3',
										'-2 days' => '-2',
										'-1 day' => '-1',
										'±0 day' => '0',
										'+1 day' => '1',
										'+2 days' => '2',
										'+3 days' => '3',
									);
									foreach($hijri_adjst_options as $key=>$value) {
										echo '<option value="'.$value.'" '.($bddp_options[ 'hijri_adjust'] == $value ? 'selected' : '').'>'.$key.'</option>';
									}
								?>
							</select>
							<p class="description">Hijri month can have 29 or 30 days depending on the visibility of the moon. Adjust it manually.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="hijri_change_at">Hijri Date Change Time</label></th>
						<td>
							<input id="hijri_change_at" name="bddp_options[hijri_change_at]" type="text" value="<?php echo esc_attr( $hijri_change_at_value ); ?>" class="time-picker" autocomplete="off">
							<p class="description">Time when the Hijri date should roll over. Default: 12:00 AM (midnight).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="hijri_month_0">Hijri Month Names</label></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><span>Hijri Month Names</span></legend>
								<div class="bddp-month-grid">
								<?php
									$hijri_month_labels = array( 'Muharram', 'Safar', 'Rabi al-Awwal', 'Rabi al-Thani', 'Jumada al-Awwal', 'Jumada al-Thani', 'Rajab', "Sha'ban", 'Ramadan', 'Shawwal', "Dhu al-Qa'dah", 'Dhu al-Hijjah' );
									$custom_hijri_months = isset( $bddp_options['hijri_months'] ) && is_array( $bddp_options['hijri_months'] ) ? $bddp_options['hijri_months'] : array();
									foreach ( Bangla_Date_Display::DEFAULT_HIJRI_MONTHS as $i => $default_name ) :
										$field_id = 'hijri_month_' . $i;
										$value = $custom_hijri_months[ $i ] ?? '';
								?>
									<label for="<?php echo esc_attr( $field_id ); ?>" class="bddp-month-field">
										<span><?php echo esc_html( ( $i + 1 ) . '. ' . $hijri_month_labels[ $i ] ); ?></span>
										<input id="<?php echo esc_attr( $field_id ); ?>" type="text" name="bddp_options[hijri_months][<?php echo (int) $i; ?>]" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $default_name ); ?>" maxlength="50">
									</label>
								<?php endforeach; ?>
								</div>
							</fieldset>
							<p class="description">Use your preferred spelling for each Hijri month. Leave a field empty to use the default (shown in grey).</p>
						</td>
					</tr>
				</tbody>
			</table>
			
			<h2>Date Formatting (Shortcode/Widget)</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label>Date separator</label></th>
						<td>
							<p><input type="radio" id="sep1" name="bddp_options[separator]" value=", " <?php if($bddp_options[ 'separator']==", " ) { echo " checked"; } ?>> <label for="sep1">Comma</label>
							</p>
							<p><input type="radio" id="sep2" name="bddp_options[separator]" value=" " <?php if($bddp_options[ 'separator']==" " ) { echo " checked"; } ?>> <label for="sep2">Space</label>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label>More options</label></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><span>More options</span></legend>
								<label for="bddp_options[ord_suffix]"><input type="checkbox" id="bddp_options[ord_suffix]" name="bddp_options[ord_suffix]" value="1" <?php checked( $ord_suffix, true ); ?>/> Show ordinal suffix <span style="color:green;">(Eg. ১লা, ২রা)</span></label>
								<br>
								<label for="bddp_options[last_word]"><input type="checkbox" id="bddp_options[last_word]" name="bddp_options[last_word]" value="1" <?php checked( $last_word, true ); ?>/> Show last word <span style="color:green;">(Eg. খ্রিস্টাব্দ/বঙ্গাব্দ/হিজরি)</span></label>
							</fieldset>
						</td>
					</tr>
				</tbody>
			</table>

			<?php submit_button(); ?>
		</form>


		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'bddp_restore_defaults' ); ?>
			<input type="hidden" name="action" value="bddp_restore_defaults">
			<input type="submit" value="Restore Default Settings" class="button button-secondary">
		</form>
		<br/>

		<a name="how_to_use"></a>
		<div class="postbox">
			<h3 class="hndle" style="padding: 10px; margin: 0;"><span>How to use?</span></h3>
			<div class="inside">
				<p><strong>Go to: Appearance > <a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>">Widgets</a> to use following widgets:</strong>
				</p>
				<ul style="list-style-type: square; margin-left: 10px;">
					<li>Bangla Date Display</li>
					<li>Advanced Archive Calendar</li>
				</ul>

				<hr/>

				<p><strong>OR, Use following shortcodes:</strong>
				</p>
				<table style="border-collapse:collapse;" width="100%">
					<tr>
						<th style="border: 1px solid silver; background-color: #CCC;">Item</th>
						<th style="border: 1px solid silver; background-color: #CCC;">Shortcode</th>
						<th style="border: 1px solid silver; background-color: #CCC;">PHP Code</th>
					</tr>
					<?php
						$shortcode_items = array(
							array( 'Bangla date:', '[bangla_date]' ),
							array( 'Gregorian date:', '[gregorian_date]' ),
							array( 'Hijri date:', '[hijri_date]' ),
							array( 'Current time:', '[bangla_time]' ),
							array( 'Day name:', '[bangla_day]' ),
							array( 'Season name:', '[bangla_season]' ),
							array( 'Archive Calendar:', '[ajax_calendar start_year="2026" language="bn"]' ),
						);

						foreach ( $shortcode_items as $shortcode_item ) :
							$item_label = $shortcode_item[0];
							$shortcode_tag = $shortcode_item[1];
							$php_code = sprintf( "<?php echo do_shortcode('%s'); ?>", $shortcode_tag );
						?>
							<tr>
								<td style="border: 1px solid silver; padding-left: 5px;"><?php echo esc_html( $item_label ); ?></td>
								<td style="border: 1px solid silver; padding-left: 5px;"><code><?php echo esc_html( $shortcode_tag ); ?></code></td>
								<td style="border: 1px solid silver; padding-left: 5px;"><code><?php echo esc_html( $php_code ); ?></code></td>
							</tr>
						<?php endforeach; ?>
				</table>
			</div>
		</div>

		</div><!-- .bddp-main -->

		<div class="bddp-sidebar">

			<div class="postbox" id="bddp-preview">
				<h2 class="bddp-box-title">Live preview</h2>
				<div class="inside">
					<dl class="bddp-preview-list">
						<dt>Bangla date</dt>
						<dd data-preview="bangla">&hellip;</dd>
						<dt>Gregorian date</dt>
						<dd data-preview="gregorian">&hellip;</dd>
						<dt>Hijri date</dt>
						<dd data-preview="hijri">&hellip;</dd>
						<dt>Day &amp; time</dt>
						<dd data-preview="time">&hellip;</dd>
						<dt>Season</dt>
						<dd data-preview="season">&hellip;</dd>
					</dl>
					<p class="description">Updates as you change the settings. Click &ldquo;Save Changes&rdquo; to apply them to your site.</p>
				</div>
			</div>

			<a name="more_plugins"></a>
			<div class="postbox">
				<h2 class="bddp-box-title">More plugins by the author</h2>
				<div class="inside">
					<ul style="margin: 0;">
						<?php
							// Static list: nothing is fetched from external sites.
							$bddp_more_plugins = array(
								array(
									'name'        => 'Bangla Web Fonts',
									'slug'        => 'bangla-web-fonts',
									'description' => 'Embeds Bangla web fonts in your site for a beautiful view of Bangla text.',
								),
								array(
									'name'        => 'Interactive Divisional Maps Bangladesh',
									'slug'        => 'interactive-divisional-maps-bangladesh',
									'description' => 'Display an interactive map of Bangladesh with 8 clickable divisional regions.',
								),
								array(
									'name'        => 'Salat Times',
									'slug'        => 'salat-times',
									'description' => 'Displays a Salat (Namaz) timetable for any location worldwide, with a variety of calculation methods.',
								),
							);

							foreach ( $bddp_more_plugins as $bddp_plugin ) :
								$bddp_plugin_url = 'https://wordpress.org/plugins/' . $bddp_plugin['slug'] . '/';
						?>
							<li style="margin-bottom: 10px;">
								<a href="<?php echo esc_url( $bddp_plugin_url ); ?>" target="_blank" rel="noopener noreferrer"><strong><?php echo esc_html( $bddp_plugin['name'] ); ?></strong></a><br>
								<span class="description"><?php echo esc_html( $bddp_plugin['description'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

			<a name="credits"></a>
			<div class="card" style="max-width: 640px; margin-top: 16px; padding: 16px;">
				<h2 style="margin-top: 0;">Author</h2>
				<div style="display: flex; gap: 14px; align-items: center;">
					<img src="https://secure.gravatar.com/avatar/87de18e8ced693947669071d67da6ae8ac3bd309c21ef9f2391e208695dfa074?s=72&amp;d=mm&amp;r=g" alt="Author avatar" width="72" height="72" style="border-radius: 50%;">
					<div>
						<p style="margin: 0 0 10px;">Built by ALI IMRAN.</p>
						<p style="margin: 0; display: flex; align-items: center; gap: 12px;">
							<a href="https://imran.link/" target="_blank" rel="noopener noreferrer" title="Website">
								<span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span>
							</a>
							<a href="https://profiles.wordpress.org/imran2w/" target="_blank" rel="noopener noreferrer" title="WordPress Profile">
								<span class="dashicons dashicons-wordpress" aria-hidden="true"></span>
							</a>
							<a href="https://facebook.com/imran2w" target="_blank" rel="noopener noreferrer" title="Facebook">
								<span class="dashicons dashicons-facebook" aria-hidden="true"></span>
							</a>
							<a href="https://www.linkedin.com/in/imran2w/" target="_blank" rel="noopener noreferrer" title="LinkedIn">
								<span class="dashicons dashicons-linkedin" aria-hidden="true"></span>
							</a>
							<a href="https://github.com/imran2w" target="_blank" rel="noopener noreferrer" title="GitHub">
								<span class="dashicons dashicons-editor-code" aria-hidden="true"></span>
							</a>
							<a href="mailto:imran4dev@gmail.com" title="Email">
								<span class="dashicons dashicons-email-alt" aria-hidden="true"></span>
							</a>
						</p>
					</div>
				</div>
			</div>

		</div><!-- .bddp-sidebar -->
		</div><!-- .bddp-layout -->

	</div>

<?php
	}


	add_action( 'admin_menu', 'bddp_admin_page' );
	function bddp_admin_page() {
		global $bddp_page_hook;
		$bddp_page_hook = add_options_page( 'Bangla Date Display Settings', 'Bangla Date Display', 'manage_options', 'bangla-date-display', 'bddp_options_page' );
	}

	function bddp_admin_enqueue_assets($current_admin_page) {
		global $bddp_page_hook;

		// Dashboard: only the stylesheet for the date widget (its script is enqueued when the widget renders).
		if ( 'index.php' === $current_admin_page ) {
			bddp_enqueue_admin_style();
			return;
		}

		// CRITICAL CHECK: Only run if the current page handle matches our specific page hook
		if ($current_admin_page !== $bddp_page_hook) {
			return; 
		}

		// Flatpickr (MIT) is bundled locally in assets/vendor/flatpickr.
		$flatpickr_url = plugin_dir_url( __FILE__ ) . 'assets/vendor/flatpickr/';
		wp_enqueue_style( 'bddp-flatpickr', $flatpickr_url . 'flatpickr.min.css', array(), '4.6.13' );
		wp_enqueue_script( 'bddp-flatpickr', $flatpickr_url . 'flatpickr.min.js', array(), '4.6.13', false );

		// Inject the inline initialization script to turn our input into a time picker
		$custom_js = "
			document.addEventListener('DOMContentLoaded', function() {
				flatpickr('.time-picker', {
					enableTime: true,       // Enable time picker
					noCalendar: true,       // Turn off the calendar view
					dateFormat: 'h:i K',      // 12-hour format with AM/PM
					time_24hr: false         // Use 24-hour mode
				});
			});
		";
		wp_add_inline_script( 'bddp-flatpickr', $custom_js );

		// Live preview: reuses the front-end date script (registered by the main plugin class), fed with the form's current values.
		wp_enqueue_script( 'bddp-admin-preview', plugin_dir_url( __FILE__ ) . 'assets/js/admin-preview.js', array( 'bddp-date-time' ), BDDP_VERSION, true );

		// Two-column layout, month name fields and preview styles.
		bddp_enqueue_admin_style();
	}
	// Hook into the standard admin asset manager
	add_action('admin_enqueue_scripts', 'bddp_admin_enqueue_assets');

	function bddp_enqueue_admin_style() {
		wp_enqueue_style( 'bddp-admin', plugin_dir_url( __FILE__ ) . 'assets/css/admin.css', array(), BDDP_VERSION );
	}

	// Dashboard widget --------------------------------
	add_action( 'wp_dashboard_setup', 'bddp_add_dashboard_widget' );
	function bddp_add_dashboard_widget() {
		wp_add_dashboard_widget( 'bddp_dashboard_widget', 'Bangla Date Display', 'bddp_render_dashboard_widget' );
	}

	// Today's dates with the saved settings, using the same markup as the shortcodes.
	function bddp_render_dashboard_widget() {
		$plugin = Bangla_Date_Display::instance();
		// Shortcode render methods return markup with all attributes already escaped.
		?>
		<div class="bddp-dash">
			<div class="bddp-dash-now">
				<span class="bddp-dash-day"><?php echo $plugin->render_bangla_day(); ?></span>
				<span class="bddp-dash-time"><?php echo $plugin->render_bangla_clock(); ?></span>
			</div>
			<div class="bddp-dash-season"><?php echo $plugin->render_bangla_season(); ?></div>
			<ul class="bddp-dash-dates">
				<li class="bddp-dash-bangla"><?php echo $plugin->render_bangla_date(); ?></li>
				<li class="bddp-dash-gregorian"><?php echo $plugin->render_gregorian_date(); ?></li>
				<li class="bddp-dash-hijri"><?php echo $plugin->render_hijri_date(); ?></li>
			</ul>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<p class="bddp-dash-footer">
					<a href="<?php echo esc_url( admin_url( 'options-general.php?page=bangla-date-display' ) ); ?>">Date settings</a>
				</p>
			<?php endif; ?>
		</div>
		<?php
		// Keep the clock (and the date at midnight / Hijri roll-over) current while the dashboard is open.
		wp_add_inline_script( 'bddp-date-time', 'setInterval(function () { new BanglaDateTime().init(); }, 30000);' );
	}

	// Register settings --------------------------------
	add_action( 'admin_init', 'register_bddp_settings' );
	function register_bddp_settings() {
		register_setting(
			'bddp-settings-group',
			'bddp_options',
			array(
				'sanitize_callback' => 'bddp_sanitize_options',
			)
		);
	}

	function bddp_sanitize_options( $input ) {
		$input = is_array( $input ) ? $input : array();

		$checkbox_keys = array( 'trans_dt', 'trans_cmnt', 'trans_num', 'trans_cal', 'ord_suffix', 'last_word', 'cal_wgt' );
		$output = array();

		foreach ( $checkbox_keys as $key ) {
			$output[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
		}

		$allowed_bangla_calendars = array( 'BD', 'IN' );
		$output['bangla_calendar'] = in_array( $input['bangla_calendar'] ?? 'BD', $allowed_bangla_calendars, true ) ? $input['bangla_calendar'] : 'BD';

		$allowed_hijri_calendars = array( 'umalqura', 'tbla', 'civil' );
		$output['hijri_calendar'] = in_array( $input['hijri_calendar'] ?? 'umalqura', $allowed_hijri_calendars, true ) ? $input['hijri_calendar'] : 'umalqura';

		$separator = isset( $input['separator'] ) ? (string) $input['separator'] : ', ';
		$output['separator'] = in_array( $separator, array( ', ', ' ' ), true ) ? $separator : ', ';

		$hijri_adjust = isset( $input['hijri_adjust'] ) ? (int) $input['hijri_adjust'] : 0;
		if ( abs( $hijri_adjust ) > 3 && 0 === $hijri_adjust % 24 ) {
			$hijri_adjust = (int) ( $hijri_adjust / 24 );
		}
		$hijri_adjust = max( -3, min( 3, $hijri_adjust ) );
		$output['hijri_adjust'] = (string) $hijri_adjust;

		$hijri_change_at = isset( $input['hijri_change_at'] ) ? trim( (string) $input['hijri_change_at'] ) : '00:00';
		if ( preg_match( '/^(\d{1,2})(?::(\d{2}))?\s*(AM|PM|am|pm)?$/', $hijri_change_at, $parts ) ) {
			$hour = (int) $parts[1];
			$minute = isset( $parts[2] ) ? (int) $parts[2] : 0;
			$meridiem = isset( $parts[3] ) ? strtolower( $parts[3] ) : '';

			$is_valid = $minute >= 0 && $minute <= 59;
			if ( $is_valid && '' !== $meridiem ) {
				$is_valid = $hour >= 1 && $hour <= 12;
			} elseif ( $is_valid ) {
				$is_valid = $hour >= 0 && $hour <= 23;
			}

			if ( ! $is_valid ) {
				$hijri_change_at = '00:00';
			}
		} else {
			$hijri_change_at = '00:00';
		}
		$output['hijri_change_at'] = $hijri_change_at;

		// Custom Hijri month names: 12 plain-text entries; empty means "use default".
		$hijri_months = isset( $input['hijri_months'] ) && is_array( $input['hijri_months'] ) ? $input['hijri_months'] : array();
		$output['hijri_months'] = array();
		for ( $i = 0; $i < 12; $i++ ) {
			$name = isset( $hijri_months[ $i ] ) && is_scalar( $hijri_months[ $i ] ) ? sanitize_text_field( (string) $hijri_months[ $i ] ) : '';
			$output['hijri_months'][ $i ] = mb_substr( $name, 0, 50 );
		}

		return $output;
	}

	add_action( 'admin_post_bddp_restore_defaults', 'bddp_restore_defaults' );

	function bddp_restore_defaults() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do this.', 'bddp' ) );
		}

		check_admin_referer( 'bddp_restore_defaults' );
		delete_option( 'bddp_options' );

		wp_safe_redirect( admin_url( 'options-general.php?page=bangla-date-display' ) );
		exit;
	}
?>