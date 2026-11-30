<?php
get_header();
the_post();
?>
<main id="content" class="about-page">
	<header class="about-hero">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'full', array( 'class' => 'about-portrait' ) ); ?>
		<?php else : ?>
			<img class="about-portrait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/about-hero.jpg' ) ); ?>" width="1280" height="533" alt="Сергей Захарчук с камерой">
		<?php endif; ?>
		<div class="about-identity">
			<p class="eyebrow"><?php echo esc_html( 'About' === get_the_title() ? 'Обо мне' : get_the_title() ); ?></p>
			<h1><?php echo esc_html( vg_name() ); ?></h1>
			<p class="about-role"><?php echo esc_html( vg_portfolio_setting( 'vg_role' ) ); ?></p>
		</div>
	</header>
	<?php if ( '' !== trim( get_the_content() ) ) : ?>
		<div class="about-intro"><div class="editor-copy"><?php the_content(); ?></div></div>
	<?php else : ?>
		<div class="about-intro">
			<div class="about-bio editor-copy">
				<p>Помогаю брендам, экспертам и частным клиентам упаковывать их идеи в качественный видеоконтент.</p>
				<p>Я дипломированный специалист в сфере видеопроизводства. В работе опираюсь на актуальные тренды и академическую базу: законы композиции, света и драматургии.</p>
			</div>
			<section class="about-services">
				<h2 class="eyebrow">Что я предлагаю</h2>
				<ol>
					<li>Реализация проекта под ключ: сценарий, режиссура, съёмка и постпродакшн.</li>
					<li>Более трёх лет опыта коммерческих съёмок.</li>
					<li>Свой парк современной профессиональной техники без скрытых доплат за базовую аренду.</li>
					<li>Понятный процесс работы, ответственность за результат и сдача материала точно в срок.</li>
				</ol>
			</section>
		</div>
	<?php endif; ?>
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
