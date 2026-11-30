<?php
get_header();
$offset = filter_var( get_query_var( 'vg_start', 0 ), FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) ) ?: 0;
$projects = vg_projects( $offset, $next_offset );
?>
<main id="content" class="work">
	<h1 class="screen-reader-text">Видеопортфолио</h1>
	<?php if ( $projects ) : ?>
		<?php if ( 0 === $offset ) : ?>
			<?php get_template_part( 'template-parts/project-card', null, array( 'project' => $projects[0], 'featured' => true ) ); ?>
		<?php endif; ?>
		<?php $grid = 0 === $offset ? array_slice( $projects, 1 ) : $projects; ?>
		<?php if ( $grid ) : ?>
			<section class="project-grid" aria-label="Остальные работы">
				<?php foreach ( $grid as $index => $project ) : ?>
					<?php get_template_part( 'template-parts/project-card', null, array( 'project' => $project, 'featured' => false, 'wide' => 0 === $index % 2 && $index === count( $grid ) - 1 ) ); ?>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>
		<?php if ( array_filter( array_column( $projects, 'preview' ) ) ) : ?>
			<button class="motion-control" type="button" aria-pressed="false" hidden>Пауза превью</button>
		<?php endif; ?>
		<?php if ( array_filter( array_column( $projects, 'film' ) ) ) : ?>
			<?php get_template_part( 'template-parts/video-modal' ); ?>
		<?php endif; ?>
	<?php else : ?>
		<div class="empty-state"><p class="eyebrow">Work</p><p><?php echo $offset ? 'Больше работ нет.' : 'Работы появятся здесь после публикации.'; ?></p></div>
	<?php endif; ?>
	<?php if ( $offset || null !== $next_offset ) : ?>
		<nav class="project-pagination" aria-label="Страницы портфолио">
			<?php if ( $offset ) : ?><a class="text-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">К первым работам</a><?php endif; ?>
			<?php if ( null !== $next_offset ) : ?><a class="text-link" rel="next" href="<?php echo esc_url( add_query_arg( 'vg_start', $next_offset, home_url( '/' ) ) ); ?>">Следующие работы →</a><?php endif; ?>
		</nav>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/contact-link', null, array(
		'text'  => 'Открыт к коммерческим, документальным и брендовым съёмкам.',
		'label' => 'Обсудить проект',
	) ); ?>
</main>
<?php get_footer(); ?>
