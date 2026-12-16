<?php
/**
 * Eldenmere "Bestiary" section: leaf cards with creature illustrations.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bestiary = $args['bestiary'] ?? evc_eldenmere_content()['bestiary'];
?>
<section id="bestiary">
	<svg class="vine" aria-hidden="true"><use href="#vn"></use></svg>
	<h2><?php echo esc_html( $bestiary['title'] ); ?></h2>
	<p class="lede"><?php echo esc_html( $bestiary['lede'] ); ?></p>
	<div class="bestiary">
		<?php foreach ( $bestiary['items'] as $item ) : ?>
			<article class="leaf fr">
				<img class="pic<?php echo $item['mul'] ? ' mul' : ''; ?>" src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>">
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
				<em><?php echo esc_html( $item['edition'] ); ?></em>
				<p><?php echo esc_html( $item['text'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>
