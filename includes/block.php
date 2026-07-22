<?php
/**
 * Registers the Testimonial Grid Gutenberg block.
 * Server-side rendered (dynamic block) so it always shows fresh testimonials.
 *
 * @package Diksha_Testimonial_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the block using block.json (modern block registration).
 */
function dtp_register_block() {
	$block_path = DTP_PATH . 'build/testimonial-block';

	// Only register the editor block if it's been built with npm.
	// The render function itself (used directly by themes) works either way.
	if ( file_exists( $block_path . '/block.json' ) ) {
		register_block_type(
			$block_path,
			array(
				'render_callback' => 'dtp_render_testimonial_block',
			)
		);
	}
}
add_action( 'init', 'dtp_register_block' );

/**
 * Enqueue the carousel's frontend CSS directly, independent of the npm build step.
 * This guarantees styling works even before the block editor JS has been compiled.
 */
function dtp_enqueue_frontend_style() {
	wp_enqueue_style(
		'dtp-testimonial-frontend',
		DTP_URL . 'assets/css/frontend.css',
		array(),
		DTP_VERSION
	);
	wp_enqueue_script(
		'dtp-testimonial-carousel',
		DTP_URL . 'assets/js/carousel.js',
		array(),
		DTP_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'dtp_enqueue_frontend_style' );

/**
 * Server-side render callback for the block.
 *
 * @param array $attributes Block attributes (e.g. number of testimonials to show).
 * @return string HTML output.
 */
function dtp_render_testimonial_block( $attributes ) {
	$count = isset( $attributes['count'] ) ? absint( $attributes['count'] ) : 3;

	$query = new WP_Query( array(
		'post_type'      => 'dtp_testimonial',
		'posts_per_page' => $count,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	if ( ! $query->have_posts() ) {
		return '<p class="dtp-empty">' . esc_html__( 'No testimonials yet.', 'diksha-testimonials' ) . '</p>';
	}

	ob_start();
	?>
	<div class="dtp-carousel">
		<div class="dtp-carousel-track">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$name   = get_post_meta( get_the_ID(), 'dtp_client_name', true );
				$name   = $name ? $name : get_the_title(); // Fall back to the post title.
				$role   = get_post_meta( get_the_ID(), 'dtp_client_role', true );
				$rating = (int) get_post_meta( get_the_ID(), 'dtp_rating', true );
				$rating = $rating ? $rating : 5;
				?>
				<div class="dtp-testimonial-card">
					<div class="dtp-testimonial-stars" aria-label="<?php echo esc_attr( sprintf(
						/* translators: %d: number of stars */
						__( '%d out of 5 stars', 'diksha-testimonials' ),
						$rating
					) ); ?>">
						<?php echo str_repeat( '★', max( 0, min( 5, $rating ) ) ); ?><?php echo str_repeat( '☆', 5 - max( 0, min( 5, $rating ) ) ); ?>
					</div>

					<blockquote class="dtp-testimonial-quote">
						<?php the_content(); ?>
					</blockquote>

					<footer class="dtp-testimonial-footer">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="dtp-testimonial-avatar"><?php the_post_thumbnail( 'thumbnail' ); ?></div>
						<?php endif; ?>
						<div>
							<?php if ( $name ) : ?>
								<cite class="dtp-testimonial-name"><?php echo esc_html( $name ); ?></cite>
							<?php endif; ?>
							<?php if ( $role ) : ?>
								<span class="dtp-testimonial-role"><?php echo esc_html( $role ); ?></span>
							<?php endif; ?>
						</div>
					</footer>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>

		<button type="button" class="dtp-carousel-nav dtp-carousel-prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'diksha-testimonials' ); ?>">&#8249;</button>
		<button type="button" class="dtp-carousel-nav dtp-carousel-next" aria-label="<?php esc_attr_e( 'Next testimonial', 'diksha-testimonials' ); ?>">&#8250;</button>
	</div>
	<?php
	return ob_get_clean();
}
