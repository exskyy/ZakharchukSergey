<?php
get_header();
the_post();
$has_bio  = '' !== trim( get_the_content() );
$has_photo = has_post_thumbnail();
?>
<main id="content">
	<section class="about-layout">
		<?php if ( $has_photo ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'portrait' ) ); ?>
		<?php else : ?>
			<img class="portrait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.webp' ) ); ?>" alt="Сергей Захарчук с камерой">
		<?php endif; ?>
		<div class="about-copy">
			<p class="eyebrow"><?php the_title(); ?></p>
			<h1><?php echo esc_html( vg_name() ); ?></h1>
			<div class="editor-copy">
				<?php if ( $has_bio ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p>Помогаю брендам, экспертам и частным клиентам упаковывать их идеи в качественный видеоконтент.</p>
					<p>Я дипломированный специалист в сфере видеопроизводства. В работе опираюсь на актуальные тренды и академическую базу: законы композиции, света и драматургии.</p>
					<section class="about-services">
						<h2 class="eyebrow">Что я предлагаю</h2>
						<ul>
							<li>Реализация проекта под ключ: сценарий, режиссура, съёмка и постпродакшн.</li>
							<li>Более трёх лет опыта коммерческих съёмок.</li>
							<li>Свой парк современной профессиональной техники без скрытых доплат за базовую аренду.</li>
							<li>Понятный процесс работы, ответственность за результат и сдача материала точно в срок.</li>
						</ul>
					</section>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	$details = array_filter( array(
		'Подход к работе' => get_post_meta( get_the_ID(), 'vg_approach', true ),
		'Клиенты и сотрудничество' => get_post_meta( get_the_ID(), 'vg_clients', true ),
	) );
	?>
	<?php if ( $details ) : ?>
		<section class="about-details" aria-label="О работе">
			<?php foreach ( $details as $heading => $copy ) : ?>
				<div><h2 class="eyebrow"><?php echo esc_html( $heading ); ?></h2><p><?php echo esc_html( $copy ); ?></p></div>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>
	<div class="about-banner"><?php get_template_part( 'template-parts/contact-link' ); ?></div>
</main>
<?php get_footer(); ?>
