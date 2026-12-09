<?php
/**
 * Comments template.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section class="hee-comments" id="comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="hee-comments__title">
			<?php
			$count = get_comments_number();
			/* translators: %s: number of comments. */
			echo esc_html( sprintf( _n( '%s Comment', '%s Comments', $count, 'hollywood-elite' ), number_format_i18n( $count ) ) );
			?>
		</h2>

		<ol class="hee-comments__list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 56,
			) );
			?>
		</ol>

		<?php
		the_comments_pagination( array(
			'prev_text' => esc_html__( '← Older', 'hollywood-elite' ),
			'next_text' => esc_html__( 'Newer →', 'hollywood-elite' ),
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="hee-comments__closed"><?php esc_html_e( 'Comments are closed.', 'hollywood-elite' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'         => __( 'Leave a Comment', 'hollywood-elite' ),
		'title_reply_before'  => '<h2 class="hee-comments__title">',
		'title_reply_after'   => '</h2>',
		'class_submit'        => 'hee-btn hee-btn--gold',
		'comment_field'       => '<p class="hee-comments__field"><label for="comment">' . esc_html__( 'Comment', 'hollywood-elite' ) . '</label><textarea id="comment" name="comment" rows="6" required></textarea></p>',
		'comment_notes_before' => '<p class="hee-comments__notes">' . esc_html__( 'Your email address is never published. Required fields are marked *.', 'hollywood-elite' ) . '</p>',
	) );
	?>

</section>
