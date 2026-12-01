<?php
/**
 * Global site footer shell — data-driven via ev_footer_config().
 *
 * @package Eleanor_Vance
 */

$footer = ev_footer_config();
?>
<footer class="site-footer w-full bg-surface-container-low text-on-surface-variant pt-space-xl pb-space-lg mt-auto" data-site-footer>
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-10">
		<?php get_template_part( 'template-parts/footer/brand', null, array( 'footer' => $footer ) ); ?>
		<?php get_template_part( 'template-parts/footer/columns', null, array( 'footer' => $footer ) ); ?>
		<?php get_template_part( 'template-parts/footer/newsletter', null, array( 'footer' => $footer ) ); ?>
	</div>
	<?php get_template_part( 'template-parts/footer/bottom', null, array( 'footer' => $footer ) ); ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
