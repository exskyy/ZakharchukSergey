<?php
get_header();
the_post();
$links = vg_contacts();
?>
<main id="content" class="contact-page">
	<p class="eyebrow"><?php the_title(); ?></p>
	<h1>Давайте обсудим ваш проект</h1>
	<div class="editor-copy">
		<p>Расскажите о вашей идее, а я помогу воплотить её в кадре</p>
		<?php if ( trim( get_the_content() ) ) : ?>
			<?php the_content(); ?>
		<?php endif; ?>
	</div>
	<?php if ( $links ) : ?>
		<dl class="contact-list">
			<?php foreach ( $links as $label => $link ) : ?>
				<div><dt class="eyebrow"><?php echo esc_html( $label ); ?></dt><dd><a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?> ↗</a></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php else : ?>
		<p class="contact-empty">Контактные данные появятся здесь.</p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
