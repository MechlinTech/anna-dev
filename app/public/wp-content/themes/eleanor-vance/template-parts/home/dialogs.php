<?php
/**
 * Book and character detail dialogs.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$books      = isset( $args['books'] ) ? $args['books'] : ev_home_books();
$characters = isset( $args['characters'] ) ? $args['characters'] : ev_home_characters();
?>
<?php foreach ( $books['items'] as $book ) : ?>
	<dialog class="detail-dialog" id="<?php echo esc_attr( $book['id'] . '-dialog' ); ?>">
		<div class="bg-surface rounded-xl overflow-hidden shadow-2xl">
			<img class="w-full aspect-[16/10] object-cover" alt="" src="<?php echo esc_url( $book['image'] ); ?>" loading="lazy"/>
			<div class="p-space-lg space-y-space-sm">
				<span class="font-label-sm text-label-sm uppercase text-secondary"><?php echo esc_html( $book['volume'] ); ?></span>
				<h3 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $book['title'] ); ?></h3>
				<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $book['dialog'] ); ?></p>
				<button class="inline-flex items-center gap-space-sm px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg" type="button" data-close-detail>Close</button>
			</div>
		</div>
	</dialog>
<?php endforeach; ?>

<?php foreach ( $characters['items'] as $character ) : ?>
	<dialog class="detail-dialog" id="<?php echo esc_attr( $character['id'] . '-dialog' ); ?>">
		<div class="bg-surface rounded-xl overflow-hidden shadow-2xl">
			<img class="w-full aspect-square object-cover" alt="" src="<?php echo esc_url( $character['image'] ); ?>" loading="lazy"/>
			<div class="p-space-lg space-y-space-sm">
				<span class="font-label-sm text-label-sm uppercase text-secondary"><?php echo esc_html( $character['role'] ); ?></span>
				<h3 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $character['name'] ); ?></h3>
				<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $character['dialog'] ); ?></p>
				<button class="inline-flex items-center gap-space-sm px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg" type="button" data-close-detail>Close</button>
			</div>
		</div>
	</dialog>
<?php endforeach; ?>
