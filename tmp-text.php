<?php /* Template Name: Текстова сторінка */ get_header(); ?>

<section class="hero" style="background: url(<?php echo get_the_post_thumbnail_url() ? get_the_post_thumbnail_url() : get_template_directory_uri() . '/imgs/bg/belt-banner.jpg'; ?>) no-repeat center / cover;">
	<div class="container">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="text section">
	<div class="container">
		<?php the_content(); ?>
	</div>
</section>				

<?php get_template_part( 'template-parts/content', 'cta' ); ?>
<?php get_template_part( 'template-parts/content', 'blog' ); ?>

<?php get_footer(); ?>