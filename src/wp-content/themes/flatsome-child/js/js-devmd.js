jQuery(document).ready(function($){
	$(document).ready(function(){
		$('.col12Solutions .col-inner').append('<div class="dots_paging_slick"></div>');
		let numPageSlick = $(".slideSolution .slick-dots li").length;
		if(numPageSlick > 9){
			$(".slideSolution .slick-dots").addClass('dotsMultiSlick');
		}
		setTimeout(function(){
			$(".slideSolution .slick-dots").appendTo(".dots_paging_slick");
			$(".ViewAndArrowSlick").appendTo(".dots_paging_slick");
		}, 500);
		$(window).scroll(function(){
		  	if ($(window).scrollTop() >= 10) {
		    	$('.header-wrapper').addClass('stuck');
		   	}
		   	else {
		    	$('.header-wrapper').removeClass('stuck');
		   	}
		});

		$('.slideCustom').lazyFlickity({ // Bản cũ dùng flickity
            cellAlign:'left',
            contain:true,
            autoPlay: 8000,
            wrapAround: true,
            groupCells:1,
            prevNextButtons:true,
            pageDots: false,
        });

        if ($(window).width() < 767){
        	$('.slideMobile').lazyFlickity({ // Bản cũ dùng flickity
	            cellAlign:'left',
	            contain:true,
	            autoPlay: 8000,
	            wrapAround: true,
	            groupCells:1,
	            prevNextButtons:true,
	            pageDots: false,
	        });
        }

		// let screenwi = $( window ).width();
		// let rowwidth = $( '.header-main > .header-inner' ).width();
		// let widthAlign = (screenwi - rowwidth) / 2;
		
	})
});