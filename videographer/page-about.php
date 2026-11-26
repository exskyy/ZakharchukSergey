<?php
get_header();
the_post();
$has_bio  = '' !== trim( get_the_content() );
$has_photo = has_post_thumbnail();
$show_mock = get_theme_mod( 'vg_show_stills', true ) && ! $has_photo && ! $has_bio;
?>
<main id="content">
	<section class="about-layout <?php echo ! $has_photo && ! $show_mock ? 'text-only' : ''; ?>">
		<?php if ( $has_photo ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'portrait' ) ); ?>
		<?php elseif ( $show_mock ) : ?>
			<figure class="portrait-placeholder">
				<img class="portrait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.jpg' ) ); ?>" alt="">
				<figcaption class="eyebrow">Макет портрета</figcaption>
			</figure>
		<?php endif; ?>
		<div class="about-copy">
			<p class="eyebrow"><?php the_title(); ?></p>
			<h1><?php echo esc_html( vg_name() ); ?></h1>
			<div class="editor-copy">
				<?php if ( $has_bio ) : ?>
					<?php the_content(); ?>
				<?php elseif ( $show_mock ) : ?>
					<p>[Краткая биография]</p>
					<p>[Направления работы и опыт съёмок]</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	$details = array_filter( array(
		'Подход к работе' => get_post_meta( get_the_ID(), 'vg_approach', true ),
		'Клиенты и сотрудничество' => get_post_meta( get_the_ID(), 'vg_clients', true ),
	) );
	if ( ! $details && $show_mock ) {
		$details = array( 'Подход к работе' => '[О съёмочном процессе]', 'Клиенты и сотрудничество' => '[Список клиентов]' );
	}
	?>
	<?php if ( $details ) : ?>
		<section class="about-details" aria-label="О работе">
			<?php foreach ( $details as $heading => $copy ) : ?>
				<div><h2 class="eyebrow"><?php echo esc_html( $heading ); ?></h2><p><?php echo esc_html( $copy ); ?></p></div>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>
	<div class="about-banner <?php echo $show_mock ? 'demo-banner' : ''; ?>"><?php get_template_part( 'template-parts/contact-link' ); ?></div>
</main>
<?php get_footer(); ?>
