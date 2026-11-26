<footer class="site-footer">
	<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . vg_name() ); ?></span>
	<div class="footer-links">
		<?php foreach ( vg_contacts() as $label => $link ) : ?>
			<a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
		<a href="#top">Наверх ↑</a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
