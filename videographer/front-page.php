<?php
get_header();
$projects = vg_projects();
?>
<main id="content" class="work">
	<h1 class="screen-reader-text">Видеопортфолио</h1>
	<?php if ( $projects ) : ?>
		<?php get_template_part( 'template-parts/project-card', null, array( 'project' => $projects[0], 'featured' => true ) ); ?>
		<?php if ( count( $projects ) > 1 ) : ?>
			<section class="project-grid" aria-label="Остальные работы">
				<?php foreach ( array_slice( $projects, 1 ) as $project ) : ?>
					<?php get_template_part( 'template-parts/project-card', null, array( 'project' => $project, 'featured' => false ) ); ?>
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
		<div class="empty-state"><p class="eyebrow">Work</p><p>Работы появятся здесь после публикации.</p></div>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/contact-link', null, array(
		'text'  => 'Открыт к коммерческим, документальным и брендовым съёмкам.',
		'label' => 'Обсудить проект',
	) ); ?>
</main>
<?php get_footer(); ?>
