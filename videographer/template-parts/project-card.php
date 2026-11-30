<?php
$project  = $args['project'];
$featured = $args['featured'];
$position = in_array( $project['position'], array( 'center', 'top', 'bottom', 'left', 'right' ), true ) ? $project['position'] : 'center';
?>
<article class="project-card position-<?php echo esc_attr( $position ); ?> <?php echo $featured ? 'featured' : ''; ?> <?php echo $project['demo'] ? 'study' : ''; ?> <?php echo $project['film'] ? 'has-film' : ''; ?>">
	<?php if ( ! empty( $project['cover_id'] ) ) : ?>
		<?php
		$attributes = array(
			'class' => 'cover', 'alt' => '',
			'sizes' => $featured || ! empty( $args['wide'] ) ? '100vw' : '(max-width: 680px) 100vw, 50vw',
		);
		if ( $featured ) {
			$attributes['fetchpriority'] = 'high';
		} else {
			$attributes['loading'] = 'lazy';
		}
		echo wp_get_attachment_image( $project['cover_id'], 'large', false, $attributes );
		?>
	<?php elseif ( ! empty( $project['cover'] ) ) : ?>
		<img class="cover" src="<?php echo esc_url( $project['cover'] ); ?>" alt="" <?php echo $featured ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
	<?php endif; ?>
	<?php if ( $project['preview'] ) : ?>
		<video class="preview" data-src="<?php echo esc_url( $project['preview'] ); ?>" preload="none" muted loop playsinline aria-hidden="true"></video>
	<?php endif; ?>
	<div class="caption">
		<?php if ( $project['category'] ) : ?><p class="eyebrow"><?php echo esc_html( $project['category'] ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( $project['title'] ); ?></h2>
	</div>
	<?php if ( $project['film'] ) : ?>
		<a class="film-link" href="<?php echo esc_url( $project['film'] ); ?>" data-title="<?php echo esc_attr( $project['title'] ); ?>" aria-label="<?php echo esc_attr( 'Смотреть ' . $project['title'] ); ?>"><span class="play-icon" aria-hidden="true">▶</span></a>
	<?php endif; ?>
</article>
