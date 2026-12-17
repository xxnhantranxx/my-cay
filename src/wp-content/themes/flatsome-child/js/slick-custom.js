jQuery(document).ready(function($){
	$(document).ready(function(){
		var $status = $('.pagingSlick');
		var $slickElement = $('.slideSolution');

		$slickElement.on('init reInit afterChange', function (event, slick, currentSlide, nextSlide) {
		  	//currentSlide is undefined on init -- set it to 0 in this case (currentSlide is 0 based)
		  	var i = (currentSlide ? currentSlide : 0) + 1;
		  	$status.text(i + '/' + slick.slideCount);
		});
		$('.my_slider').slick({
			lazyLoad: 'ondemand',
			slidesToShow: 6,
			slidesToScroll: 1,
			dots: true,
			autoplay: false,
			autoplaySpeed: 8000,
			arrows: false,
			nextArrow: '<i class="arrow right">',
			prevArrow: '<i class="arrow left">',
			infinite: true,
			responsive: [
				{
					breakpoint: 1500,
					settings: {
						slidesToShow: 5,
						slidesToScroll: 1,
						infinite: true,
						}
				},
				{
					breakpoint: 1024,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 1,
						infinite: true,
						}
				},
				{
					breakpoint: 600,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 480,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 1
					}
				}
			]
		});
		$(".prev-btn").click(function () {
			$(".my_slider").slick("slickPrev");
		});
		$(".next-btn").click(function () {
			$(".my_slider").slick("slickNext");
		});
		$(".prev-btn").addClass("slick-disabled");
		$(".my_slider").on("afterChange", function () {
			if ($(".slick-prev").hasClass("slick-disabled")) {
				$(".prev-btn").addClass("slick-disabled");
			} else {
				$(".prev-btn").removeClass("slick-disabled");
			}
			if ($(".slick-next").hasClass("slick-disabled")) {
				$(".next-btn").addClass("slick-disabled");
			} else {
				$(".next-btn").removeClass("slick-disabled");
			}
		});
		
		$('.slideServices').slick({
			lazyLoad: 'ondemand',
			slidesToShow: 3,
			slidesToScroll: 1,
			dots: false,
			autoplay: false,
			autoplaySpeed: 8000,
			arrows: false,
			nextArrow: '<i class="arrow right">',
			prevArrow: '<i class="arrow left">',
			infinite: true,
			responsive: [
				// {
				// 	breakpoint: 1500,
				// 	settings: {
				// 		slidesToShow: 3,
				// 		slidesToScroll: 1,
				// 		infinite: true,
				// 		}
				// },
				{
					breakpoint: 1024,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1,
						infinite: true,
						}
				},
				{
					breakpoint: 600,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 480,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 1
					}
				}
			]
		});
		$(".prev-btn-service").click(function () {
			$(".slideServices").slick("slickPrev");
		});

		$(".next-btn-service").click(function () {
			$(".slideServices").slick("slickNext");
		});
		$(".prev-btn-service").addClass("slick-disabled");
		$(".slideServices").on("afterChange", function () {
			if ($(".slick-prev").hasClass("slick-disabled")) {
				$(".prev-btn-service").addClass("slick-disabled");
			} else {
				$(".prev-btn-service").removeClass("slick-disabled");
			}
			if ($(".slick-next").hasClass("slick-disabled")) {
				$(".next-btn-service").addClass("slick-disabled");
			} else {
				$(".next-btn-service").removeClass("slick-disabled");
			}
		});

		$('.slideCustomer').slick({
			rows: 2,
			dots: true,
			arrows: false,
			infinite: true,
			speed: 300,
			slidesToShow: 5,
			slidesToScroll: 1,
			responsive: [
				{
					breakpoint: 1024,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 1,
						infinite: true,
						}
				},
				{
					breakpoint: 600,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1
					}
				},
				// {
				// 	breakpoint: 480,
				// 	settings: {
				// 		slidesToShow: 2,
				// 		slidesToScroll: 1
				// 	}
				// }
			]
		});

	});
});