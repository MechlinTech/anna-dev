<?php
/**
 * Global site footer template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer = evc_footer_config();
?>
<?php if ( is_front_page() ) : ?>
	<?php get_template_part( 'template-parts/footer/eldenmere' ); ?>
<?php else : ?>
<footer class="site-footer w-full mt-auto" data-site-footer>
	<div class="max-w-7xl mx-auto px-margin pt-14 pb-8 sm:pt-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
		<?php get_template_part( 'template-parts/footer/brand', null, array( 'footer' => $footer ) ); ?>
		<?php get_template_part( 'template-parts/footer/columns', null, array( 'footer' => $footer ) ); ?>
	</div>
	<?php get_template_part( 'template-parts/footer/bottom', null, array( 'footer' => $footer ) ); ?>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
