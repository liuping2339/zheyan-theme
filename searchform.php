<?php
/**
 * Standard search form.
 *
 * @package ZheYan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="as-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr__( 'Search works...', 'zheyan' ); ?>" aria-label="<?php echo esc_attr__( 'Search works', 'zheyan' ); ?>">
	<button type="submit"><?php echo esc_html__( 'Search', 'zheyan' ); ?></button>
</form>
