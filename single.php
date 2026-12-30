<?php get_header();

$cert    = carbon_get_the_post_meta( 'pro-cert' );
$reviews = carbon_get_the_post_meta( 'pro-reviews' );
$rating_count = 0;
$rates = [];

foreach( $reviews as $review )
{
	$rates[] = $review['rate'];
}

$rating_count = !empty( $rates ) ? ceil( array_sum( $rates ) / count( $rates ) ) : 0;

function showRating( $rate )
{
	$res = '';

	switch( $rate )
	{
		case '1':
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
			break;

		case '2':
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
			break;

		case '3':
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
			break;

		case '4':
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
			break;

		case '5':
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
			break;

		default:
			$res = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>';
	}

	echo $res;
}

?>

<?php if( is_product() ): $product = wc_get_product( get_the_ID() ); ?>

<section class="hero product-type">
	<div class="container">
		<h1 class="product-card__heading"><?php the_title(); ?> <?php if( !empty($product->get_attributes()) ): ?> - 
			<?php $color_title_i = 0; foreach( wp_get_post_terms( $product->get_id(), 'pa_color', 'all' ) as $color ): ?>
				<?php echo !$color_title_i ? '<span class="show">' . $color->name . '</span>' : '<span>' . $color->name . '</span>'; ?>
			<?php $color_title_i++; endforeach; ?> <?php endif; ?>
		</h1>

		<?php if( function_exists('bcn_display') ): ?>
			<div class="breadcrumbs"><?php bcn_display(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="prod-card section" id="prod-card">
	<div class="container">
		
		<div class="row">
			
			<div class="col-lg-5 col-md-12 prod-gallery">

				<?php if( !empty($product->get_attributes()) ): ?>

					<?php $main_gallery_counter = 1; foreach( $product->get_available_variations() as $var ): ?>
						<div class="prod-gallery__main pswp-gallery <?php echo $main_gallery_counter == 1 ? 'show' : ''; ?>" data-product-id="<?php echo $var['variation_id']; ?>">
							<?php $i = 0; foreach( $var['variation_gallery_images'] as $pic ): if( $i != 0 ): ?>
								<a href="<?php echo $pic['url']; ?>" data-pswp-src="<?php echo $pic['url']; ?>" data-pswp-width="<?php echo $pic['full_src_w']; ?>" data-pswp-height="<?php echo $pic['full_src_h']; ?>" class="slick-item gallery-item">
									<img src="<?php echo $pic['url']; ?>" alt="">
								</a>
							<?php endif; $i++; endforeach; ?>
						</div>
					<?php $main_gallery_counter++; endforeach; ?>

					<?php $nav_gallery_counter = 1; foreach( $product->get_available_variations() as $var ): ?>
						<div class="prod-gallery__nav <?php echo $nav_gallery_counter == 1 ? 'show' : ''; ?>" data-product-id="<?php echo $var['variation_id']; ?>">
							<?php $i = 0; foreach( $var['variation_gallery_images'] as $pic ): if( $i != 0 ): ?>
								<img src="<?php echo $pic['url']; ?>" class="gallery-item" alt="">
							<?php endif; $i++; endforeach; ?>
						</div>
					<?php $nav_gallery_counter++; endforeach; ?>

				<?php else: ?>

						<img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">

						<!-- <div class="prod-gallery__main pswp-gallery <?php echo $main_gallery_counter == 1 ? 'show' : ''; ?>" data-product-id="<?php echo $product->get_id(); ?>">
							<?php $i = 0; foreach( $var['variation_gallery_images'] as $pic ): if( $i != 0 ): ?>
								<a href="<?php echo $pic['url']; ?>" data-pswp-src="<?php echo $pic['url']; ?>" data-pswp-width="<?php echo $pic['full_src_w']; ?>" data-pswp-height="<?php echo $pic['full_src_h']; ?>" class="slick-item gallery-item">
									<img src="<?php echo $pic['url']; ?>" alt="">
								</a>
							<?php endif; $i++; endforeach; ?>
						</div>

						<div class="prod-gallery__nav <?php echo $nav_gallery_counter == 1 ? 'show' : ''; ?>" data-product-id="<?php echo $product->get_id(); ?>">
							<?php $i = 0; foreach( $var['variation_gallery_images'] as $pic ): if( $i != 0 ): ?>
								<img src="<?php echo $pic['url']; ?>" class="gallery-item" alt="">
							<?php endif; $i++; endforeach; ?>
						</div> -->

				<?php endif; ?>

				<div class="share-icons">
					<?php echo do_shortcode('[ss_social_share]'); ?>
				</div>

			</div>

			<div class="col-lg-4 col-md-6 col-sm-12 prod-content">
				
				<div class="items-group">
					<div class="item inline">
						<span>Артикул:</span>
						<?php if( !empty($product->get_attributes()) ): ?>
							<?php $art_counter = 1; foreach( $product->get_available_variations() as $var ): ?>
								<div class="item-value sku-item <?php echo $art_counter == 1 ? 'show' : ''; ?>" data-product-id="<?php echo $var['variation_id']; ?>"><?php echo $var['sku']; ?></div>
							<?php $art_counter++; endforeach; ?>	
						<?php else: ?>
							<div class="item-value sku-item show" data-product-id="<?php echo $product->get_id(); ?>"><?php echo $product->get_sku(); ?></div>
						<?php endif; ?>
					</div>
				</div>
				
				<?php if( !empty($product->get_attributes()) ): ?>
					<div class="items-group">
						<div class="item">
							<span>Виберіть колір:</span>
							<div class="item-colors">
								<?php $color_i = 0; foreach( wp_get_post_terms( $product->get_id(), 'pa_color', 'all' ) as $color ): ?>
									<div class="item-colors__entity <?php echo $color_i == 0 ? 'active' : ''; ?>" data-id="<?php echo $product->get_available_variations()[ $color_i ]['variation_id']; ?>" style="background: <?php echo $color->description; ?>;"></div>
								<?php $color_i++; endforeach; ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="items-group">
					<div class="item inline">
						<span>Виробник:</span>
						<?php if( get_field( 'pro-pro-url' ) ): ?>
							<a href="<?php the_field( 'pro-pro-url' ) ?>" target="_blank" rel="noopener">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9.88907 7.11094V9.88877C9.88907 10.1835 9.77205 10.4661 9.56367 10.6745C9.3553 10.8828 9.07262 10.9999 8.77793 10.9999H2.11113C1.81644 10.9999 1.53391 10.8828 1.32553 10.6745C1.11715 10.4661 1 10.1835 1 9.88877V3.22197C1 2.92728 1.11715 2.64468 1.32553 2.4363C1.53391 2.22792 1.81644 2.11084 2.11113 2.11084H4.88897" stroke="#E30613" stroke-miterlimit="10"/>
									<path d="M6 6.0002L10.4445 1.55566" stroke="#E30613" stroke-miterlimit="10"/>
									<path d="M11.0003 5.44453V1H6.55579" stroke="#E30613" stroke-linejoin="round"/>
								</svg>
								FRAG
							</a>
						<?php else: ?>
							FRAG
						<?php endif; ?>
					</div>
					
					<div data-goto="reviews" class="item rating">
						<?php showRating( $rating_count ); ?>
					</div>			
				</div>
				
				<?php if( get_field('pro-desk') ): ?>
					<?php $items = explode(PHP_EOL, get_field('pro-desk')); ?>
					<div class="items-group">
						<?php foreach( $items as $item ): ?>
							<?php if( preg_match('#\|#', explode(':', $item)[1]) ): ?>
								<div class="item">
									<p>
										<?php echo explode(':', $item)[0]; ?>: <a href="https://<?php echo explode('|', explode(':', $item)[1])[1]; ?>/" target="_blank" rel="noopener"><?php echo explode('|', explode(':', $item)[1])[0]; ?></a>
									</p>
								</div>
							<?php else: ?>
								<div class="item">
									<p>
										<?php echo explode(':', $item)[0]; ?>: <strong><?php echo explode(':', $item)[1]; ?></strong>
									</p>
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>		
				<?php endif; ?>

				<div class="price-wrapper">
					<span class="price">
						<?php echo $product->get_price(); ?> ₴
					</span>

					<div class="btns-wrapper">
						<div class="count-input">
							<div class="c-minus">-</div>
							<div class="c-val">1</div>
							<div class="c-plus">+</div>
						</div>
						<a href="<?php the_permalink(); ?>?add-to-cart=<?php echo get_the_ID(); ?>&quantity=1" class="btn bg product_type_variation add_to_cart_button ajax_add_to_cart" data-quantity="1" data-product_id="<?php echo get_the_ID(); ?>" data-product_sku="<?php echo $product->get_sku(); ?>" rel="nofollow">Придбати</a>
					</div>
				</div>	

				<div class="info-block">
					<h4>Залишились запитання?</h4>
					<div class="divider"></div>
					<p>
						Наші менеджери дадуть відповідь на всі Ваші питання, і допомогуть підібрати відповідно Вашим побажанням. 
					</p>
					<div class="info-block__phones">
						<svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M5.45338 7.49163C5.87738 7.93282 6.33353 8.34193 6.81809 8.7156C7.03192 8.87966 7.2911 8.9741 7.56036 8.98614C7.82961 8.99818 8.09607 8.92723 8.32369 8.78291L8.64791 8.58098C8.88206 8.42089 9.16088 8.33883 9.44442 8.34652C9.72795 8.35421 10.0018 8.45124 10.2269 8.62379L11.7446 9.84775C11.8179 9.90532 11.8783 9.97779 11.9216 10.0603C11.965 10.1429 11.9904 10.2336 11.9962 10.3267C12.002 10.4197 11.9879 10.513 11.9551 10.6003C11.9223 10.6875 11.8715 10.7669 11.8058 10.8331V10.8331C11.2213 11.4192 10.4681 11.8079 9.6518 11.9451C8.83546 12.0823 7.99673 11.9609 7.25272 11.5981C5.9905 10.9766 4.84054 10.1493 3.85006 9.15012C2.85065 8.16215 2.02328 7.01416 1.40212 5.75358C1.03981 5.00885 0.918168 4.16985 1.05414 3.3529C1.19012 2.53594 1.57697 1.78156 2.16097 1.19433V1.19433C2.22676 1.12833 2.30568 1.07696 2.39271 1.04365C2.47974 1.01034 2.57294 0.99583 2.66598 1.00103C2.75902 1.00623 2.8499 1.03103 2.93268 1.07383C3.01545 1.11664 3.08816 1.17647 3.14618 1.24939L4.37015 2.77322C4.5394 2.98758 4.63855 3.24893 4.65388 3.52162C4.66921 3.79431 4.60006 4.06511 4.45591 4.29709L4.21716 4.67039C4.07364 4.89799 4.00273 5.1638 4.01366 5.43265C4.02459 5.70149 4.1169 5.96065 4.27841 6.17585C4.64424 6.65967 5.04294 7.11774 5.47175 7.54673L5.45338 7.49163Z" stroke="#E30613" stroke-linejoin="round"/>
						</svg>
						<a href="tel:<?php the_field('gen-phone1', 81); ?>"><?php the_field('gen-phone1', 81); ?>, </a> <a href="tel:<?php the_field('gen-phone2', 81); ?>"><?php the_field('gen-phone2', 81); ?></a>
					</div>
				</div>

			</div>

			<div class="col-lg-3 col-md-6 col-sm-12 prod-widgets">
				<div class="info-block">
					<h4>Доставка "Нова Пошта"</h4>
					<div class="divider"></div>
					<p>
						В регіонах
					</p>
					<ul>
						<li>
							Самовивіз з точки видачі
						</li>
						<li>
							Кур`єром за адресою
						</li>
						<li>
							Оплата доставки згідно тарифів "Нової Пошти"
						</li>
					</ul>
					<a href="https://novaposhta.ua/privatnim_klientam/ceny_i_tarify" target="_blank" rel="noopener nofollow" class="link">Детальніше</a>
				</div>
				<div class="info-block">
					<h4>Оплата</h4>
					<div class="divider"></div>
					<img src="<?php echo get_template_directory_uri(); ?>/imgs/icons/widget.png" alt="">
					<ul>
						<li>
							Накладений платіж
						</li>
						<li>
							Готівкою
						</li>
						<li>
							Visa/Mastercard
						</li>
						<li>
							Безготівкою
						</li>
					</ul>
				</div>
				<div class="info-block">
					<h4>Гарантія</h4>
					<div class="divider"></div>
					<ul>
						<li>
							Обмін/повернення товару впродовж 14 днів
						</li>
					</ul>
				</div>
			</div>

		</div>

	</div>
</section>

<section class="prod tabs-wrapper">
	<div class="container">

		<div class="row tabs-row">
			<div class="col-lg-9 col-md-12">
				
				<ul class="tab-items">
					<li>
						<a href="#description" class="active">
							Опис товара
						</a>
					</li>
					<li>
						<a href="#video">
							Відео
						</a>
					</li>
					<li>
						<a href="#reviews">
							Відгуки (<?php echo $reviews ? count( $reviews ) : 0; ?>)
						</a>
					</li>
					<li>
						<a href="#certificates">
							Сертифікати
						</a>
					</li>
				</ul>

			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				
				<div class="tab-contents">
					
					<div class="tab-contents__item active" id="description">
						<div class="row">
							<div class="text col-lg-9 col-md-12">
								<?php echo wpautop($product->get_description()); ?>
							</div>
						</div>
					</div>

					<div class="tab-contents__item" id="video">
						
						<section class="info-about">

							<div class="row">

								<div class="col-lg-9 col-md-12 col-sm-12 media video">
									<div class="img-wrapper video-link" data-video>
										<img src="<?php the_field( 'vid-preview' ); ?>" alt="">
										<a href="<?php the_field( 'vid-url' ); ?>" class="play" data-featherlight="iframe" data-featherlight-iframe-frameborder="0" data-featherlight-iframe-allow="autoplay; encrypted-media" data-featherlight-iframe-allowfullscreen="true" data-featherlight-iframe-style="display:block;border:none;height:85vh;width:85vw;">
											<svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
												<circle cx="32" cy="32" r="32" fill="white"/>
												<path d="M26.9412 21.5686L43.1912 30.2353C44.6029 30.9882 44.6029 33.0118 43.1912 33.7647L26.9412 42.4314C25.609 43.1419 24 42.1765 24 40.6667V23.3333C24 21.8235 25.609 20.8581 26.9412 21.5686Z" fill="#E30613" stroke="#E30613" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</a>
									</div>
								</div>

							</div>

						</section>

					</div>

					<div class="tab-contents__item" id="reviews">
						<div class="reviews-list">
							
							<div class="row">
								<?php foreach( $reviews as $review ): ?>
									<div class="reviews-list__item col-lg-9 col-md-12">
										<div class="head">
											<h4><?php echo $review['author']; ?></h4>
											<span><?php echo $review['date']; ?></span>
										</div>
										<div class="rating"><?php showRating( $review['rate'] ); ?></div>	
										<p><?php echo $review['desc']; ?></p>
									</div>
								<?php endforeach; ?>
							</div>

							<?php if( !count( $reviews ) ): ?> <h3>Ще немає відгуків про цей товар</h3> <?php endif; ?>

							<a href="#" data-modal="leave-review" class="btn bg leave-review" data-post="<?php echo get_the_ID(); ?>">Залишити відгук</a>

						</div>
					</div>

					<div class="tab-contents__item" id="certificates">
						<div class="certificates-list row">

							<?php if( $cert ): ?>
								<?php foreach( $cert as $img ):  ?>
									<div class="col-md-4 col-sm-6 col-xs-12">
										<div class="img-wrapper" data-featherlight="<?php echo $img['img']; ?>">
											<div class="zoom-icon">
												<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M13.7059 13.7059L19 19M15.8235 8.41177C15.8235 12.5052 12.5052 15.8235 8.41177 15.8235C4.31836 15.8235 1 12.5052 1 8.41177C1 4.31836 4.31836 1 8.41177 1C12.5052 1 15.8235 4.31836 15.8235 8.41177Z" stroke="#E30613" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</div>

											<img src="<?php echo $img['img']; ?>" alt="">
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<h2>Тут поки пусто :(</h2>
							<?php endif; ?>
							
						</div>
					</div>

				</div>

			</div>
		</div>

	</div>
</section>		

<div class="tab-contents">
	<div class="tab-contents__item active" id="description">
		
		<section class="advs prod section">
			<div class="container">
				<div class="section-heading light">
					<h2>Тактичні ремені FRAG виконують такі завдання:</h2>
				</div>

				<div class="advs-list row">
					
					<div class="advs-list__item col-md-4 col-sm-12">
						<div class="icon">
							<svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="35" cy="35" r="34" stroke="url(#paint0_linear_1_117)" stroke-width="2"/>
								<path d="M44.6667 37.6667L35.3333 23V32.3333H26L35.3333 47V37.6667H44.6667Z" stroke="url(#paint1_linear_1_117)" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								<defs>
								<linearGradient id="paint0_linear_1_117" x1="70" y1="70" x2="0" y2="0" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								<linearGradient id="paint1_linear_1_117" x1="44.6667" y1="47" x2="21.4051" y2="28.9077" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								</defs>
							</svg>
						</div>	
						<p>Дозволяють підготуватися до стрільби в лічені секунди та легко управляти зброєю</p>
					</div>

					<div class="advs-list__item col-md-4 col-sm-12">
						<div class="icon">
							<svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="35" cy="35" r="34" stroke="url(#paint0_linear_1_112)" stroke-width="2"/>
								<path d="M18 26L30 38L38 30L52 44M52 44V34M52 44L42 44" stroke="url(#paint1_linear_1_112)" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								<defs>
								<linearGradient id="paint0_linear_1_112" x1="70" y1="70" x2="0" y2="0" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								<linearGradient id="paint1_linear_1_112" x1="52" y1="26" x2="37.1135" y2="54.1189" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								</defs>
							</svg>
						</div>
						<p>Знижують вірогідність втрати зброї під час активного руху в перебіжках під вогнем</p>
					</div>

					<div class="advs-list__item col-md-4 col-sm-12">
						<div class="icon">
							<svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="35" cy="35" r="34" stroke="url(#paint0_linear_1_122)" stroke-width="2"/>
								<path d="M37.1008 24.483L37.7196 25.1017L37.1008 24.483ZM27.0762 34.5076L26.4575 33.8889L27.0762 34.5076ZM44.2613 31.6435L44.88 32.2622L44.88 32.2622L44.2613 31.6435ZM34.9526 40.9521L34.3339 40.3334L34.3339 40.3334L34.9526 40.9521ZM31.3724 37.3718L30.7537 36.7531L30.7537 36.7531L31.3724 37.3718ZM40.5837 29.398C40.9255 29.0563 40.9255 28.5023 40.5837 28.1606C40.242 27.8188 39.688 27.8188 39.3463 28.1605L40.5837 29.398ZM45.596 38.7066C45.9377 38.3649 45.9377 37.8109 45.596 37.4692C45.2543 37.1275 44.7003 37.1275 44.3586 37.4692L45.596 38.7066ZM36.4821 23.8643L26.4575 33.8889L27.6949 35.1264L37.7196 25.1017L36.4821 23.8643ZM43.6426 31.0247L34.3339 40.3334L35.5714 41.5708L44.88 32.2622L43.6426 31.0247ZM31.9911 37.9906L40.5837 29.398L39.3463 28.1605L30.7537 36.7531L31.9911 37.9906ZM38.4355 45.8671L45.596 38.7066L44.3586 37.4692L37.1981 44.6296L38.4355 45.8671ZM31.9911 40.3334C31.3442 39.6864 31.3442 38.6375 31.9911 37.9906L30.7537 36.7531C29.4233 38.0835 29.4233 40.2404 30.7537 41.5708L31.9911 40.3334ZM34.3339 40.3334C33.687 40.9803 32.6381 40.9803 31.9911 40.3334L30.7537 41.5708C32.084 42.9012 34.241 42.9012 35.5714 41.5708L34.3339 40.3334ZM26.4575 45.151C28.0001 46.6936 30.1914 47.6419 32.3691 47.8372C34.5478 48.0326 36.8229 47.4797 38.4355 45.8671L37.1981 44.6296C36.0446 45.7832 34.3335 46.2564 32.5254 46.0942C30.7165 45.932 28.9205 45.1392 27.6949 43.9136L26.4575 45.151ZM26.4575 33.8889C23.3475 36.9989 23.3475 42.0411 26.4575 45.151L27.6949 43.9136C25.2684 41.4871 25.2684 37.5529 27.6949 35.1264L26.4575 33.8889ZM43.6426 25.1017C45.2782 26.7373 45.2782 29.3891 43.6426 31.0247L44.88 32.2622C47.199 29.9432 47.199 26.1833 44.88 23.8643L43.6426 25.1017ZM44.88 23.8643C42.561 21.5452 38.8011 21.5452 36.4821 23.8643L37.7196 25.1017C39.3552 23.4661 42.007 23.4661 43.6426 25.1017L44.88 23.8643Z" fill="url(#paint1_linear_1_122)"/>
								<defs>
								<linearGradient id="paint0_linear_1_122" x1="70" y1="70" x2="0" y2="0" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								<linearGradient id="paint1_linear_1_122" x1="45.7443" y1="47" x2="21.9971" y2="26.4742" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								</defs>
							</svg>
						</div>
						<p>Дозволяють тримати зброю завжди при собі</p>
					</div>

				</div>

				<div class="advs-list row">
					<div class="advs-list__item col-md-4 col-sm-12">
						<div class="icon">
							<svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="35" cy="35" r="34" stroke="url(#paint0_linear_1_107)" stroke-width="2"/>
								<path d="M35 23V47M23 35H47" stroke="url(#paint1_linear_1_107)" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								<defs>
								<linearGradient id="paint0_linear_1_107" x1="70" y1="70" x2="0" y2="0" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								<linearGradient id="paint1_linear_1_107" x1="47" y1="47" x2="23" y2="23" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								</defs>
							</svg>
						</div>
						<p>Забезпечують додатковий комфорт бійця</p>
					</div>

					<div class="advs-list__item col-md-4 col-sm-12">
						<div class="icon">
							<svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="35" cy="35" r="34" stroke="url(#paint0_linear_43_450)" stroke-width="2"/>
								<path d="M35 23L39 27M35 23L31 27M35 23V47M35 47L31 43M35 47L39 43M23 35L27 39M23 35L27 31M23 35H47M47 35L43 31M47 35L43 39" stroke="url(#paint1_linear_43_450)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								<defs>
								<linearGradient id="paint0_linear_43_450" x1="70" y1="70" x2="0" y2="0" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								<linearGradient id="paint1_linear_43_450" x1="47" y1="47" x2="23" y2="23" gradientUnits="userSpaceOnUse">
								<stop stop-color="#9F8C84"/>
								<stop offset="1" stop-color="#D8BCB1"/>
								</linearGradient>
								</defs>	
							</svg>
						</div>
						<p>Полегшують транспортування зброї</p>
					</div>
				</div>
			</div>
		</section>

	</div>
</div>

<?php endif; ?>
<?php get_template_part( 'template-parts/content', 'cta' ); ?>
<?php
get_footer();