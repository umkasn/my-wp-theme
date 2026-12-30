<footer class="footer">
	<div class="container">
		<div class="row">
			
			<div class="col-md-2">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/icons/miu.svg" alt="" class="img-mark">
			</div>

			<div class="col-md-3">
				<h3 class="footer-menu__heading">Покупцям</h3>
				<?php 

					wp_nav_menu( [
						'theme_location'  => 'footer-1',
						'menu'            => 'footer-1',
						'container'       => '',
						'container_class' => '',
						'container_id'    => '',
						'items_wrap'      => '<ul class="footer-menu">%3$s</ul>',
					] );

				?>
			</div>

			<div class="col-md-3">
				<h3 class="footer-menu__heading">Інформація</h3>
				<?php 

					wp_nav_menu( [
						'theme_location'  => 'footer-2',
						'menu'            => 'footer-2',
						'container'       => '',
						'container_class' => '',
						'container_id'    => '',
						'items_wrap'      => '<ul class="footer-menu">%3$s</ul>',
					] );

				?>
			</div>

			<div class="col-md-3">
				<h3 class="footer-menu__heading">Магазин</h3>
				<?php 

					wp_nav_menu( [
						'theme_location'  => 'footer-3',
						'menu'            => 'footer-3',
						'container'       => '',
						'container_class' => '',
						'container_id'    => '',
						'items_wrap'      => '<ul class="footer-menu">%3$s</ul>',
					] );

				?>
			</div>

			<div class="col-md-1">
				<a href="#nav" class="to-start">
					<svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M1 8L8 1L15 8" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>	
			</div>

		</div>
		<div class="row footer-info">
			<div class="footer-info__item col-lg-2 col-md-4 col-sm-12">
				<?php the_field( 'gen-hours', get_option('page_on_front') ); ?>
			</div>
			<a href="tel:<?php the_field( 'gen-phone1', get_option('page_on_front') ); ?>" class="footer-info__item col-lg-3 col-md-4 col-sm-12">
				<?php the_field( 'gen-phone1', get_option('page_on_front') ); ?>
			</a>
			<a href="tel:<?php the_field( 'gen-phone2', get_option('page_on_front') ); ?>" class="footer-info__item col-lg-3 col-md-4 col-sm-12">
				<?php the_field( 'gen-phone2', get_option('page_on_front') ); ?>
			</a>
			<a href="mailto:<?php the_field( 'gen-email', get_option('page_on_front') ); ?>" class="footer-info__item col-lg-3 col-md-4 col-sm-12">
				<?php the_field( 'gen-email', get_option('page_on_front') ); ?>
			</a>
		</div>
	</div>

	<div class="container">
		<div class="divider"></div>
	</div>

	<div class="container copyright">
		<div class="copyright-text">
			<span><?php the_field('gen-copy', 81); ?></span>
		</div>
		<div class="payment-methods">
			<img src="<?php echo get_template_directory_uri(); ?>/imgs/icons/vm.png" alt="">
		</div>
		<a href="#nav" class="to-start">
			<svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M1 8L8 1L15 8" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</a>
	</div>
</footer>				

</main>

<?php wp_footer(); ?>

</body>
</html>