<?php
/**
 * Book and character detail modal dialogs.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$books      = isset( $args['books'] ) ? $args['books'] : evc_home_books();
$characters = isset( $args['characters'] ) ? $args['characters'] : evc_home_characters();
?>
<?php foreach ( $books['items'] as $book ) : ?>
	<dialog class="detail-dialog" id="<?php echo esc_attr( $book['id'] . '-dialog' ); ?>">
		<div class="bg-surface rounded-3xl overflow-hidden shadow-2xl grid grid-cols-1 sm:grid-cols-5">
			<div class="sm:col-span-2 min-h-[220px] bg-primary">
				<img class="w-full h-full object-cover min-h-[220px]" alt="" src="<?php echo esc_url( $book['image'] ); ?>" loading="lazy"/>
			</div>
			<div class="sm:col-span-3 p-6 sm:p-8 space-y-4 flex flex-col">
				<span class="section-kicker"><?php echo esc_html( $book['volume'] ); ?></span>
				<h3 class="display-section text-primary text-[2rem]"><?php echo esc_html( $book['title'] ); ?></h3>
				<?php if ( ! empty( $book['subtitle'] ) ) : ?>
					<p class="book-subtitle"><?php echo esc_html( $book['subtitle'] ); ?></p>
				<?php endif; ?>
				<p class="font-body-md text-body-md text-on-surface-variant flex-grow"><?php echo esc_html( $book['dialog'] ); ?></p>
				<button class="btn btn-forest self-start" type="button" data-close-detail><?php esc_html_e( 'Close', 'eleanor-vance-custom' ); ?></button>
			</div>
		</div>
	</dialog>
<?php endforeach; ?>

<?php foreach ( $characters['items'] as $character ) : ?>
	<dialog class="detail-dialog" id="<?php echo esc_attr( $character['id'] . '-dialog' ); ?>">
		<div class="bg-surface rounded-3xl overflow-hidden shadow-2xl grid grid-cols-1 sm:grid-cols-5">
			<div class="sm:col-span-2 min-h-[220px] bg-primary">
				<img class="w-full h-full object-cover min-h-[280px] sm:min-h-full" alt="" src="<?php echo esc_url( $character['image'] ); ?>" loading="lazy"/>
			</div>
			<div class="sm:col-span-3 p-6 sm:p-8 space-y-4 flex flex-col">
				<span class="role-chip self-start"><?php echo esc_html( $character['role'] ); ?></span>
				<h3 class="display-section text-primary text-[2rem]"><?php echo esc_html( $character['name'] ); ?></h3>
				<p class="font-body-md text-body-md text-on-surface-variant flex-grow"><?php echo esc_html( $character['dialog'] ); ?></p>
				<button class="btn btn-forest self-start" type="button" data-close-detail><?php esc_html_e( 'Close', 'eleanor-vance-custom' ); ?></button>
			</div>
		</div>
	</dialog>
<?php endforeach; ?>
