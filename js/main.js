$(function()
{	
	if( $('.pswp-gallery').length )
	{
		const lightbox = new PhotoSwipeLightbox({
			gallery: '.pswp-gallery',
			children: 'a',
			pswpModule: () => import('https://unpkg.com/photoswipe')
		});
		
		lightbox.init();
	}

	$(document).on('click', 'a[href*="#"]', function(evt) 
    {
	    evt.preventDefault();

	    var
	    	anchor_offset = 40,
	    	anchor        = '';

	    if( $(this).attr('href').match(/\//) && $($.attr(this, 'href').replace('/', '')).length )
	    {
	    	anchor = $(this).attr('href').replace('/', '');
	    } else if( $(this).attr('href').match(/\//) && !$($.attr(this, 'href').replace('/', '')).length ) 
	    {
	    	window.location.href = $(this).attr('href');
	    } else if( $(this).attr('href') == '#' || !$($.attr(this, 'href')).length || $(this).parent().parent().hasClass('tab-items') )
	    {
	    	return;
	    }

	    if( !anchor ) anchor = $(this).attr('href');
	    if( anchor == '#about' ) anchor_offset = 0;

	    $('.hamburger-menu, .menu-mobile').removeClass('active');

	    $('html, body').animate({
	        scrollTop: $(anchor).offset().top - $('.header-main').innerHeight() - anchor_offset
	    }, 800);
	});

	// REMOVE REDUNDANT LINKS

    var
        current_page_link = window.location.protocol + "//" + window.location.host + window.location.pathname;
      
    $('a').each(function()
    {
        if( $(this).attr('href') && $(this).attr('href').replace(current_page_link, '') == ''
            || $(this).attr('href') == window.location.pathname )
        {
        	$(this).removeAttr('href');
        }
    });

    // ======

    // SUB MENU AND PARENT STYLE FIX

    $('.sub-menu').on('mouseover', function()
    	{ $(this).parent().addClass('hover'); })
    	.on('mouseleave', function()
    	{ $(this).parent().removeClass('hover'); });

    // ======

    $(document).on('scroll', function()
    {
    	if( $(window).width() > 991 )
    	{
    		if( $(this).scrollTop() > 36 )
	    	{
	    		$('.header-main').addClass('sticky');
	    	} else
	    	{
	    		$('.header-main').removeClass('sticky');
	    	}
    	} else
    	{
    		$('.header-main').addClass('sticky');
    	}
    });

    if( $(window).width() > 991 )
	{
		if( $(this).scrollTop() > 36 )
    	{
    		$('.header-main').addClass('sticky');
    	}
	} else
	{
		$('.header-main').addClass('sticky');
	}

	$('.modal-wrapper .close, .modal-overlay').on('click', function()
	{
		$('.modal-wrapper.active, .modal-overlay.active, body, html').removeClass('active');
		$('.modal-wrapper input').removeClass('error');
	});

	$('[data-modal]').on('click', function(evt)
	{
		evt.preventDefault();

		var
			modal_id = $(this).attr('data-modal');

		if( !$('[id="'+ modal_id +'"]').length || !$('.modal-overlay') ) return;
		$('[id="'+ modal_id +'"], .modal-overlay, body, html').addClass('active');
	});

	$('.form [type="submit"]').on('click', function(evt)
	{
		evt.preventDefault();

		var
			form  = $(this).parent().parent().parent(),
			isErr = false;

		form.find('input:visible, textarea:visible, input.hidden').each(function()
		{
			if( $(this).attr('type') == 'email' )
			{
				if( $(this).val().match( '@' ) && $(this).val().trim().length > 1 )
				{
// 					console.log('here'); - GOOD TO GO
				} else
				{
					isErr = true;
					$(this).addClass('error');
				}
			}
			else if( $(this).attr('aria-required') == 'true' && $(this).val().trim() == '' )
			{
				isErr = true;
				$(this).addClass('error');
			}
		});

		if( !isErr )
		{
			if( $('input[name="prod-rating"]').length )
			{
				var postdata = {
					action: 'productReviewHandling',
					name: $('#leave-review input[name="customer-name"]').val(),
					phone: $('#leave-review input[name="customer-phone"]').val(),
					email: $('#leave-review input[name="customer-email"]').val(),
					comment: $('#leave-review textarea[name="customer-comment"]').val(),
					rate: $('#leave-review input[name="prod-rating"]').val(),
					page_id: $('[data-modal="leave-review"]').attr('data-post')
				};

				$.post( '/wp-admin/admin-ajax.php', postdata, function(data){console.log(data);} );
			}

			$(this).unbind('click').click();
			Notiflix.Notify.success('Форма успішно відправлена!');

			setTimeout( function()
			{
				window.location.reload();
			}, 400)
		} else
		{
			Notiflix.Notify.failure('Потрібно заповнити усі необхідні «*» поля, щоб продовжити');
		}
	});

	$('input, textarea').on('input', function()
	{
		if( $(this).hasClass('error') && $(this).val().trim() ) $(this).removeClass('error');
	});

	$('[type="tel"]').mask('+38 (099) 999-99-99');

	$('.hamburger-menu').on('click', function(evt)
	{
		evt.preventDefault();

		$('.hamburger-menu, .menu-mobile').toggleClass('active');
	});

	$('.menu-mobile .has-children').on('click', function(evt)
	{
		$(this).toggleClass('on-hover');
		$(this).find('.sub-menu').slideToggle();
	});

	var options = {
		dots:   true,
		arrows: false,
	};

	if( $(window).width() <= 575 && $('.products-list.row').length )
	{
		$('.products-list.row').slick( options );
	}

	$(window).on('resize', function()
	{
		if( $(window).width() <= 575 && $('.products-list.row').length )
		{
			$('.products-list.row').slick( options );
		} else
		{
			if( $('.products-list.row').hasClass('slick-initialized') )
			{
				$('.products-list.row').slick('unslick');
			}
		}
	});	

	if( $('.posts-list.row').length )
	{
		$('.posts-list').slick({
			dots:   true,
			arrows: false,
			slidesToShow: 4,
			slidesToScroll: 4,
			responsive: [
			    {
			      breakpoint: 1024,
			      settings: {
			        slidesToShow: 2,
			        slidesToScroll: 3,
			        infinite: true,
			        dots: true
			      }
			    },
			    {
			      breakpoint: 480,
			      settings: {
			        slidesToShow: 1,
			        slidesToScroll: 1
			      }
			    }
			]
		});
	}

	if( $('.prod-gallery__main').length )
	{
		$('.prod-gallery__main').each(function()
		{
			var
				self = $(this);

			$(this).slick({
				asNavFor: '.prod-gallery__nav[data-product-id="'+ self.attr('data-product-id') +'"]',
				arrows: false,
				dots: false,
				slidesToShow: 1,
				slidesToScroll: 1,
				fade: true,
				draggable: true,
				swipe: true,
				touchMove: true
			});
		});

		$('.prod-gallery__nav').each(function()
		{
			var
				self = $(this);

			$(this).slick({
				asNavFor: '.prod-gallery__main[data-product-id="'+ self.attr('data-product-id') +'"]',
				arrows: false,
				dots: false,
				slidesToShow: 4,
				slidesToScroll: 1,
				focusOnSelect: true
			});
		});
	}

	function updateURLParameter(url, param, paramVal){
	    var newAdditionalURL = "";
	    var tempArray = url.split("?");
	    var baseURL = tempArray[0];
	    var additionalURL = tempArray[1];
	    var temp = "";
	    if (additionalURL) {
	        tempArray = additionalURL.split("&");
	        for (var i=0; i<tempArray.length; i++){
	            if(tempArray[i].split('=')[0] != param){
	                newAdditionalURL += temp + tempArray[i];
	                temp = "&";
	            }
	        }
	    }

	    var rows_txt = temp + "" + param + "=" + paramVal;
	    return baseURL + "?" + newAdditionalURL + rows_txt;
	}

	$('.count-input .c-minus').on('click', function(evt)
	{
		evt.preventDefault();

		var
			current = $(this).parent().find('.c-val');

		if( +current.text().trim() == 1 ) return;
		current.text( +current.text().trim() - 1 );
		$('.add_to_cart_button').attr('data-quantity', +current.text().trim());
		$('.btns-wrapper .btn').attr('href', updateURLParameter($('.btns-wrapper .btn').attr('href').trim(), 'quantity', +current.text().trim()));
	});

	$('.count-input .c-plus').on('click', function(evt)
	{
		evt.preventDefault();

		var
			current = $(this).parent().find('.c-val');

		current.text( +current.text().trim() + 1 );
		$('.add_to_cart_button').attr('data-quantity', +current.text().trim());
		$('.btns-wrapper .btn').attr('href', updateURLParameter($('.btns-wrapper .btn').attr('href').trim(), 'quantity', +current.text().trim()));
	});

	$('.item-colors .item-colors__entity').on('click', function(evt)
	{
		evt.preventDefault();

		$('.item-colors .item-colors__entity').removeClass('active');
		$('.btns-wrapper .btn').attr('href', updateURLParameter($('.btns-wrapper .btn').attr('href').trim(), 'add-to-cart', $(this).attr('data-id')));
		$('.add_to_cart_button').attr('data-product_id', $(this).attr('data-id'));

		$('.product-card__heading span.show').removeClass('show');
		$('.sku-item.show').removeClass('show');
		$('.prod-gallery__main.show').removeClass('show');
		$('.prod-gallery__nav.show').removeClass('show');
	
		if( $('.product-card__heading').length
			&& $('.product-card__heading span').eq( $(this).index() ).length )
		{
			$('.product-card__heading span').eq( $(this).index() ).addClass('show');
		} else
		{
			$('.product-card__heading span').eq(0).addClass('show');
		}

		if( $('.sku-item').length > 1
			&& $('.sku-item[data-product-id="'+ $(this).attr('data-id') +'"]').length )
		{
			$('.sku-item[data-product-id="'+ $(this).attr('data-id') +'"]').addClass('show');
		} else
		{
			$('.sku-item').eq(0).addClass('show');
		}

		if( $('.prod-gallery__nav').length > 1 
			&& $('.prod-gallery__main').length > 1
			&& $('.prod-gallery__nav[data-product-id="'+ $(this).attr('data-id') +'"]').length
			&& $('.prod-gallery__main[data-product-id="'+ $(this).attr('data-id') +'"]') )
		{
			$('.prod-gallery__nav[data-product-id="'+ $(this).attr('data-id') +'"]').addClass('show');
			$('.prod-gallery__main[data-product-id="'+ $(this).attr('data-id') +'"]').addClass('show');
		} else 
		{
			$('.prod-gallery__nav').eq(0).addClass('show');
			$('.prod-gallery__main').eq(0).addClass('show');
		}

		$(this).addClass('active');
	});

	$('.item-colors .item-colors__entity').each(function()
	{
		if( $(this).hasClass('active') )
		{
			$('.add_to_cart_button').attr('data-product_id', $(this).attr('data-id'));
			$('.btns-wrapper .btn').attr('href', updateURLParameter($('.btns-wrapper .btn').attr('href').trim(), 'add-to-cart', $(this).attr('data-id')));
		}
	});

	$('.meta-colors .meta-colors__item').on('click', function(evt)
	{
		evt.preventDefault();

		$(this).parent().find('.meta-colors__item').removeClass('active');
		$(this).parent().parent().parent().find('.buy.btn').attr('href', updateURLParameter($(this).parent().parent().parent().find('.buy.btn').attr('href').trim(), 'add-to-cart', $(this).attr('data-id')));
		$(this).parent().parent().parent().find('.buy.btn').attr('data-product_id', $(this).attr('data-id'));
		$(this).addClass('active');
	});

	if( $('.item-colors .item-colors__entity').length )
	{
		$('.item-colors .item-colors__entity').each(function()
		{
			if( $(this).hasClass('active') )
			{
				$(this).parent().parent().parent().parent().find('.bg.btn').attr('data-product_id', $(this).attr('data-id'));
				$(this).parent().parent().parent().parent().find('.bg.btn').attr('href', updateURLParameter($(this).parent().parent().parent().parent().find('.bg.btn').attr('href').trim(), 'add-to-cart', $(this).attr('data-id')));
			}
		});
	}

	if( $('.meta-colors .meta-colors__item').length )
	{
		$('.meta-colors .meta-colors__item').each(function()
		{
			if( $(this).hasClass('active') )
			{
				$(this).parent().parent().parent().find('.buy.btn').attr('href', updateURLParameter($(this).parent().parent().parent().find('.buy.btn').attr('href').trim(), 'add-to-cart', $(this).attr('data-id')));
				$(this).parent().parent().parent().find('.buy.btn').attr('data-product_id', $(this).attr('data-id'));
			}
		});
	}

	$('.tab-items a').on('click', function(evt)
	{
		evt.preventDefault();

		if( $(this).hasClass('active') ) return;

		var
			target = $(this).attr('href').trim().replace(/\#/, '');

		if( !$('.tab-contents__item[id="'+ target +'"]').length ) return;

		$('.tab-contents__item').removeClass('active');
		$('.tab-contents__item[id="'+ target +'"]').addClass('active');

		$(this).parent().parent().find('a').removeClass('active');
		$(this).addClass('active');
	});

	if( $('[name="page-title"]').length && $('[name="page-url"]').length )
	{
		$('[name="page-title"]').val( $('title').text().trim() );
		$('[name="page-url"]').val( window.location.href );
	}

	if( $('#billing_h_delivery_field, #billing_city_field, #billing_address_1_field').length && !$('#billing_np_delivery2').is(':checked') )
	{
		$('#billing_city_field input, #billing_address_1_field input').val('-');
		$('#billing_h_delivery_field, #billing_city_field, #billing_address_1_field').addClass('c-hidden');
	}

	if( $('.wcus-checkout-fields').length )
	{
		var new_post = $('.wcus-checkout-fields');
		new_post.remove();
		$('#billing_np_dp_field').after( new_post );

		$('#billing_np_sam_field').append('<p class="self-pickup__note">Чекайте дзвінка менеджера, щоб підтвердити дату та час, коли можна буде забрати його у нас в офісі за адресою: м. Київ, вул. Бориса Антоненка-Давидовича, 1 (станція метро Червоний хутір)</p>');
	
		$('input.shipping_method').prop('checked', false);
		$('input.shipping_method#shipping_method_0_local_pickup2').prop('checked', true);

		$('#billing_np_dp').prop('checked', false);
		$('#billing_np_sam').prop('checked', true);
	} 

	$('#billing_np_sam').on('change', function()
	{
		if( $(this).is(':checked') )
		{
			$('.wcus-checkout-fields').slideUp();
			$('#billing_np_dp').prop('checked', false);

			$('input.shipping_method').prop('checked', false);
			$('input.shipping_method#shipping_method_0_local_pickup2').prop('checked', true);
		}
	});

	$('#billing_np_dp').on('change', function()
	{
		if( $(this).is(':checked') )
		{
			$('.self-pickup__note').slideUp();
			$('#billing_np_sam').prop('checked', false);
			$('.wcus-checkout-fields').slideDown();

			$('input.shipping_method').prop('checked', false);
			$('input.shipping_method#shipping_method_0_nova_poshta_shipping5').prop('checked', true);
		}
	});

	$('[data-goto]').on('click', function(evt)
	{
		evt.preventDefault();

		$('.tab-items a[href="#reviews"]').click();
		$('html, body').animate({
	        scrollTop: $('#reviews').offset().top - $('.header-main').innerHeight() - 40
	    }, 800);
	});

	if( $('.rating-form__wrapper').length )
	{
		$('input[name="prod-rating"]').prop('required', true);

		var
			rating_grey_star_markup = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
			rating_gold_star_markup = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#F1C40F" stroke="#F1C40F" stroke-linecap="round" stroke-linejoin="round"/></svg>',
			rating_default_markup = '<svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg><svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg><svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg><svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg><svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1L12.1266 6.26687L18 7.11146L13.75 11.2111L14.7533 17L9.5 14.2669L4.24671 17L5.25 11.2111L1 7.11146L6.87336 6.26687L9.5 1Z" fill="#E3E3E3" stroke="#E3E3E3" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		$('.rating-form__wrapper').append( rating_default_markup );

		$('.rating-form__wrapper').on('click', 'svg', function(evt)
		{
			evt.preventDefault();

			var
				selected     = $(this).index(),
				rating       = selected + 1,
				grey_counter = +$(this).index() < 4 ? 4 - (+$(this).index()) : 0;

			$('.rating-form__wrapper svg').remove();

			for( var i = 0; i <= selected; i++ ) $('.rating-form__wrapper').append( rating_gold_star_markup );

			if( grey_counter )
				for( var j = 0; j < grey_counter; j++ ) $('.rating-form__wrapper').append( rating_grey_star_markup );

			$('input[name="prod-rating"]').val( rating );
		});
	}

});