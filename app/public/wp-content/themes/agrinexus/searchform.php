<?php
/**
 * Search form.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

$agx_search_id = 'agx-search-' . wp_unique_id();
?>
<form role="search" method="get" class="agx-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="agx-visually-hidden" for="<?php echo esc_attr( $agx_search_id ); ?>">
		<?php esc_html_e( 'Search this site', 'agrinexus' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $agx_search_id ); ?>"
		class="agx-search__input"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search articles and resources', 'agrinexus' ); ?>"
	/>
	<button type="submit" class="agx-btn agx-btn--primary agx-btn--sm">
		<?php esc_html_e( 'Search', 'agrinexus' ); ?>
	</button>
</form>
