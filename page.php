<?php 

get_header();

if( is_shop() || is_product_category() ):

?>

<section class="hero product-type">
	<div class="container">
		<h1>Каталог товарів</h1>

		<?php if( function_exists('bcn_display') ): ?>
			<div class="breadcrumbs"><?php bcn_display(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="products section">
	<div class="container">
		<div class="products-list row">

			<?php 

			$term_id = $wp_query->get_queried_object()->term_id;

			if( $term_id )
			{
				$prods = new WP_Query(array(
					'post_type' => 'product',
					'posts_per_page' => 40,
					'tax_query' => array(
						array(	
							'taxonomy' => 'product_cat',
							'field' => 'term_id',
							'terms' => $term_id
						)
					)
				));
			}  else
			{
				$prods = new WP_Query(array(
					'post_type' => 'product',
					'posts_per_page' => 40
				));
			}

			if( $prods->have_posts() ):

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

				while( $prods->have_posts() ): $prods->the_post();

					$reviews = carbon_get_the_post_meta( 'pro-reviews' );
					$rating_count = 0;
					$rates = [];

					if( !empty( $reviews ) )
					{
						foreach( $reviews as $review ) $rates[] = $review['rate'];
						$rating_count = ceil( array_sum( $rates ) / count( $rates ) );
					} else
					{
						$rating_count = 0;
					}

					$product = wc_get_product( get_the_ID() );

					?>

					<div class="products-list__item col-md-4 col-lg-3 col-sm-6 col-xs-12">
						<div class="top">
							<a href="<?php the_permalink(); ?>" class="img-wrapper">
								<img src="<?php echo wp_get_attachment_image_src($product->get_gallery_image_ids()[0], 'full')[0]; ?>" alt="">
								<span class="on-hover">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M12.6667 9.33313V12.6665C12.6667 13.0201 12.5263 13.3592 12.2762 13.6093C12.0262 13.8593 11.687 13.9998 11.3333 13.9998H3.33333C2.97971 13.9998 2.64067 13.8593 2.39063 13.6093C2.14058 13.3592 2 13.0201 2 12.6665V4.66646C2 4.31284 2.14058 3.97372 2.39063 3.72367C2.64067 3.47363 2.97971 3.33313 3.33333 3.33313H6.66667" stroke="white" stroke-width="1.25" stroke-miterlimit="10"/>
										<path d="M8.00006 7.99996L13.3334 2.66663" stroke="white" stroke-width="1.25" stroke-miterlimit="10"/>
										<path d="M14.0001 7.33333V2H8.66672" stroke="white" stroke-width="1.25" stroke-linejoin="round"/>
									</svg>
									Оглянути товар
								</span>	
							</a>
							<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
						</div>
						<div class="bottom">
							<div class="meta">
								<div class="meta-rating">
									<?php showRating( $rating_count ); ?>
								</div>

								<a href="<?php the_permalink(); ?>#reviews" class="meta-reviews">
									<svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M1 13L0.552786 12.7764C0.465461 12.951 0.487797 13.1605 0.609979 13.3129C0.732162 13.4652 0.931833 13.5324 1.12127 13.4851L1 13ZM13.3 7C13.3 10.0376 10.8376 12.5 7.8 12.5V13.5C11.3899 13.5 14.3 10.5899 14.3 7H13.3ZM2.3 7C2.3 3.96243 4.76244 1.5 7.8 1.5V0.5C4.21015 0.5 1.3 3.41015 1.3 7H2.3ZM7.8 1.5C10.8376 1.5 13.3 3.96243 13.3 7H14.3C14.3 3.41015 11.3899 0.5 7.8 0.5V1.5ZM7.8 12.5C7.35431 12.5 6.83434 12.3333 6.25811 12.1288C5.98481 12.0318 5.69492 11.9255 5.42657 11.8457C5.16101 11.7668 4.87354 11.7 4.6 11.7V12.7C4.72646 12.7 4.90262 12.7332 5.1416 12.8043C5.3778 12.8745 5.63336 12.9682 5.92369 13.0712C6.47473 13.2667 7.15476 13.5 7.8 13.5V12.5ZM4.6 11.7C4.49995 11.7 4.36423 11.721 4.2448 11.7418C4.11069 11.7651 3.9464 11.7977 3.76574 11.8357C3.40376 11.9119 2.96181 12.013 2.53548 12.1133C2.10852 12.2138 1.69445 12.3141 1.38732 12.3894C1.23369 12.427 1.10668 12.4583 1.01802 12.4803C0.973693 12.4913 0.938944 12.4999 0.915241 12.5058C0.90339 12.5088 0.894299 12.511 0.888154 12.5126C0.885081 12.5133 0.882744 12.5139 0.881166 12.5143C0.880377 12.5145 0.879778 12.5147 0.879371 12.5148C0.879168 12.5148 0.879013 12.5149 0.878906 12.5149C0.878853 12.5149 0.878809 12.5149 0.878783 12.5149C0.878751 12.5149 0.878732 12.5149 1 13C1.12127 13.4851 1.12127 13.4851 1.12129 13.4851C1.12131 13.4851 1.12134 13.4851 1.12139 13.485C1.12147 13.485 1.12161 13.485 1.12179 13.4849C1.12216 13.4848 1.12272 13.4847 1.12348 13.4845C1.12498 13.4841 1.12724 13.4836 1.13023 13.4828C1.13622 13.4813 1.14515 13.4791 1.15683 13.4762C1.1802 13.4704 1.21459 13.4618 1.25854 13.4509C1.34644 13.4292 1.47256 13.398 1.62518 13.3606C1.93055 13.2859 2.34148 13.1862 2.76452 13.0867C3.18819 12.987 3.62124 12.8881 3.97176 12.8143C4.14735 12.7773 4.29868 12.7474 4.41614 12.727C4.54827 12.704 4.60005 12.7 4.6 12.7V11.7ZM1 13C1.44721 13.2236 1.44723 13.2236 1.44726 13.2235C1.44727 13.2235 1.4473 13.2234 1.44733 13.2234C1.44738 13.2233 1.44746 13.2231 1.44755 13.2229C1.44773 13.2226 1.44799 13.2221 1.44832 13.2214C1.44898 13.2201 1.44992 13.2182 1.45113 13.2157C1.45357 13.2108 1.4571 13.2037 1.46167 13.1945C1.4708 13.176 1.48406 13.1491 1.50085 13.1147C1.53441 13.046 1.58216 12.9473 1.63937 12.8265C1.75362 12.5853 1.90639 12.2544 2.05957 11.897C2.2122 11.5408 2.36816 11.1517 2.48684 10.7956C2.59941 10.4579 2.7 10.0892 2.7 9.8H1.7C1.7 9.91081 1.65059 10.1421 1.53816 10.4794C1.43184 10.7983 1.2878 11.1592 1.14043 11.503C0.993612 11.8456 0.84638 12.1647 0.735631 12.3985C0.680339 12.5152 0.634335 12.6103 0.602279 12.6759C0.586255 12.7087 0.573728 12.7341 0.565282 12.7512C0.56106 12.7598 0.557858 12.7662 0.555751 12.7704C0.554697 12.7726 0.553917 12.7741 0.55342 12.7751C0.553172 12.7756 0.552994 12.776 0.552888 12.7762C0.552835 12.7763 0.5528 12.7764 0.552783 12.7764C0.552774 12.7764 0.552775 12.7764 0.552771 12.7764C0.552776 12.7764 0.552786 12.7764 1 13ZM2.7 9.8C2.7 9.3414 2.58776 8.76429 2.49074 8.26719C2.38613 7.73123 2.3 7.28999 2.3 7H1.3C1.3 7.41128 1.41387 7.97005 1.50926 8.45876C1.61224 8.98635 1.7 9.4586 1.7 9.8H2.7Z" fill="#555555"/>
									</svg>
									<span><?php echo count( carbon_get_the_post_meta( 'pro-reviews' ) ); ?> відгуків</span>
								</a>
							</div>

							<div class="meta">
								<div class="meta-producer">
									<span>Виробник:</span>
									<a href="<?php the_field('pro-pro-url'); ?>">
										<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M9.88907 7.11143V9.88926C9.88907 10.184 9.77205 10.4666 9.56367 10.675C9.3553 10.8833 9.07262 11.0004 8.77793 11.0004H2.11113C1.81644 11.0004 1.53391 10.8833 1.32553 10.675C1.11715 10.4666 1 10.184 1 9.88926V3.22246C1 2.92777 1.11715 2.64517 1.32553 2.43679C1.53391 2.22841 1.81644 2.11133 2.11113 2.11133H4.88897" stroke="#E30613" stroke-miterlimit="10"/>
											<path d="M6 6.0002L10.4445 1.55566" stroke="#E30613" stroke-miterlimit="10"/>
											<path d="M11.0004 5.44453V1H6.55591" stroke="#E30613" stroke-linejoin="round"/>
										</svg>
										<?php the_field('pro-producer'); ?>
									</a>
								</div>

								<!-- <div class="meta-colors">
									<?php $color_i = 0; foreach( wp_get_post_terms( $product->get_id(), 'pa_color', 'all' ) as $color ): ?>
										<div class="meta-colors__item <?php echo $color_i == 0 ? 'active' : ''; ?>" data-id="<?php echo $product->get_available_variations()[ $color_i ]['variation_id']; ?>" style="background: <?php echo $color->description; ?>;"></div>
									<?php $color_i++; endforeach; ?>
								</div> -->
							</div>	

							<?php $product = wc_get_product( get_the_ID() ); ?>

							<a href="<?php the_permalink(); ?>" class="buy btn bg product_type_variation add_to_cart_button ajax_add_to_cart" rel="nofollow">
								<div class="left">
									<svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M3.71077 6.00001H16.2719C16.7781 5.99876 17.266 6.19016 17.6367 6.53547C18.0075 6.88077 18.2334 7.35425 18.2688 7.86005L18.9777 18.86C18.997 19.1342 18.9595 19.4094 18.8678 19.6685C18.7761 19.9275 18.632 20.1649 18.4446 20.3657C18.2572 20.5665 18.0305 20.7264 17.7786 20.8356C17.5268 20.9447 17.2552 21.0007 16.9808 21H3.00188C2.72744 21.0007 2.45588 20.9447 2.20401 20.8356C1.95214 20.7264 1.72542 20.5665 1.53803 20.3657C1.35064 20.1649 1.20656 19.9275 1.11484 19.6685C1.02312 19.4094 0.985687 19.1342 1.0049 18.86L1.72378 7.86005C1.7591 7.35597 1.98361 6.88394 2.35223 6.53889C2.72084 6.19383 3.20621 6.00129 3.71077 6.00001Z" stroke="white" stroke-width="1.75" stroke-miterlimit="10"/>
										<path d="M13.985 5C13.985 3.93913 13.5642 2.92171 12.8151 2.17157C12.0661 1.42142 11.0503 1 9.99103 1C8.93177 1 7.91595 1.42142 7.16693 2.17157C6.41792 2.92171 5.99707 3.93913 5.99707 5" stroke="white" stroke-width="1.75" stroke-miterlimit="10"/>
										<path d="M5.99707 9.00024C5.99707 10.0611 6.41792 11.0785 7.16693 11.8287C7.91595 12.5788 8.93177 13.0002 9.99103 13.0002C11.0503 13.0002 12.0661 12.5788 12.8151 11.8287C13.5642 11.0785 13.985 10.0611 13.985 9.00024" stroke="white" stroke-width="1.75" stroke-miterlimit="10"/>
									</svg>
									Детальніше
								</div>
								<span class="right">
									<?php echo $product->get_price(); ?> ₴
								</span>
							</a>
						</div>			
					</div>

				<?php endwhile;

			else:

				echo '<div class="container"><h2>Категорія тимчасово пуста!</h2></div>';
			
			endif;	

			wp_reset_query( $prods );

			?>

		</div>			
	</div>		
</section>

<?php else: ?>

<section class="inner-page section">
	<div class="container">
		<?php

			if( have_posts() ):
				while( have_posts() ):

					the_post();
					the_content();

				endwhile;
			endif;

		?>
	</div>
</section>

<?php endif; ?>			

<?php get_template_part( 'template-parts/content', 'cta' ); ?>
<?php get_template_part( 'template-parts/content', 'blog' ); ?>

<?php get_footer(); ?>