<?php if ( vg_section_url( 'contact' ) ) : ?>
	<aside class="contact-strip">
		<p><?php echo esc_html( $args['text'] ?? 'Обсудить съёмку' ); ?></p>
		<a class="text-link" href="<?php echo esc_url( vg_section_url( 'contact' ) ); ?>"><?php echo esc_html( $args['label'] ?? 'Контакты' ); ?> <span aria-hidden="true">↗</span></a>
	</aside>
<?php endif; ?>
