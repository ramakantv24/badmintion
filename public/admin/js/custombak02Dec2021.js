$(document).ready(function () {
	const $button = document.querySelector('#sidebar-toggle');
	const $wrapper = document.querySelector('#wrapper');

	$button.addEventListener('click', (e) => {
		e.preventDefault();
		$wrapper.classList.toggle('toggled');
	});
	var table = $('#example').DataTable({
		fixedHeader: true
	});

	function readURL(input, srcpath) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function (e) {
				$('#' + srcpath).attr('src', e.target.result);
			}
			reader.readAsDataURL(input.files[0]);
		}
	}
	$("#avatar").change(function () {
		readURL(this, 'prev_avatar');
	});

	function cloneCourtForm(cloningTimes) {
		for (let i = 1; i < cloningTimes; i++) {
			$("#court-wrapper-item").clone().appendTo(".court-wrapper");
		}
		$('.court-wrapper-headings').each(function (i, obj) {
			$(this).text("Court Information " + (i + 1))
		});
		// $('.theme-selectpicker').each(function (j, obj2) {
		// 	$(this).attr("id","theme_selectpicker_"+j);
		// });
		$('.court-wrapper-icons').each(function (i, obj) {
			if (i > 0) {
				$(this).removeClass("d-none");
			}
		});
	}

	$("#no_of_court").keyup(function () {
		let noOfCourtsValue = $(this).val();
		if (noOfCourtsValue >= 1 && noOfCourtsValue != '') {
			$(".court-wrapper-item").not(':first').remove();
			cloneCourtForm(noOfCourtsValue);
		} else {
			$(".court-wrapper-item").not(':first').remove();
			cloneCourtForm(1);
		}
	});

	$(".court-wrapper").on("click", ".court-wrapper-icons", function () {
		$(this).parent().parent().parent().remove();
		$('.court-wrapper-headings').each(function (i, obj) {
			$(this).text("Court Information " + (i + 1))
		});
		$("#no_of_court").val($(".court-wrapper-headings").length);
	});


	$(".court-wrapper").on("click", ".timing-wrapper .timing-wrapper-item .choices__inner", function () {
		$(this).parent().find(".choices__list").show();
		$(this).parent().find(".choices__list").focus();
		// let classElemnts = "."+$(this).parent().find(".theme-selectpicker").attr("class");
		// console.log({
		// 	'classElemnts' : classElemnts
		// })
		// var multipleCancelButton = new Choices(classElemnts, {
		// 	removeItemButton: true,
		// });
	});
	// $(".court-wrapper").on("mouseover", ".timing-wrapper .timing-wrapper-item .choices__list .choices__item", function () {
	// 	$(this).parent().find(".choices__item").attr("aria-selected",false);
	// 	$(this).parent().find(".choices__item").removeClass("is-highlighted");
	// 	$(this).attr("aria-selected",true);
	// 	$(this).toggleClass("is-highlighted");
	// 	console.log({
	// 		'test' : "test"
	// 	})
	// });
	
	/* Bulk */
	$(".court-wrapper").on("change", ".court_bulking", function () {
		if ($(this).val() == "1" || $(this).val() == 1) {
			$(this).val("0");
			$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").slideUp();
		} else {
			$(this).val("1");
			$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").slideDown();
		}
	});

	$(".court-wrapper").on("click", ".bulk-wrapper-form .bulk-date-wrapper .court-bulk-date-clone-icon", function () {
		if ($(this).find("i").hasClass("fas fa-plus-circle")) {
			$(this).parent().parent().parent().clone().appendTo($(this).parent().parent().parent().parent());
			$(this).parent().parent().parent().each(function (i, obj) {
				$(this).find(".court-bulk-date-clone-icon i").removeClass("fa-plus-circle");
				$(this).find(".court-bulk-date-clone-icon i").addClass("fa-minus-circle");
				if (i == (($(".bulk-date-wrapper-item").length) - 1)) {
					$(this).find(".court-bulk-date-clone-icon i").addClass("fa-plus-circle");
					$(this).find(".court-bulk-date-clone-icon i").removeClass("fa-minus-circle");
				}
			});
		} else {
			$(this).parent().parent().parent().remove();
		}
	});

	// Stadium Gallery
	document.getElementById('pro-image').addEventListener('change', readImage, false);
	$(".stadium-form preview-images-zone").sortable();
	$(document).on('click', '.stadium-form .image-cancel', function () {
		let no = $(this).data('no');
		$(".stadium-form .preview-image.preview-show-" + no).remove();
	});
});
function readImage() {
	var num = 4;
	if (window.File && window.FileList && window.FileReader) {
		var files = event.target.files; //FileList object
		var output = $(".stadium-form .preview-images-zone");
		for (let i = 0; i < files.length; i++) {
			var file = files[i];
			if (!file.type.match('image')) continue;
			var picReader = new FileReader();
			picReader.addEventListener('load', function (event) {
				var picFile = event.target;
				var html = '<div class="preview-image preview-show-' + num + '">' +
					'<div class="image-cancel" data-no="' + num + '">x</div>' +
					'<div class="image-zone"><img id="pro-img-' + num + '" src="' + picFile.result + '" height="20" width="20"></div>'+
					'</div>';
				output.append(html);
				num = num + 1;
			});
			picReader.readAsDataURL(file);
		}
		$(".stadium-form .preview-images-zone").show();
		//$("#pro-image").val('');
	} else {
		console.log('Browser not support');
	}
}