function courtFormat ( d ) {
	let courtTiming = JSON.parse(d[8]);
	let bulkDuartion = JSON.parse(d[10]);
	let html = '<div class="table" style="width:100%">'+
		'<table class="table table-hover stadium-form">'+
			'<tr>'+
				'<th colspan="2">Court Info</td>'+
			'</tr>'+
			'<tr>'+
				'<th width="150">Stadium Name:</td>'+
				'<td width="800">'+d[4]+'</td>'+
			'</tr>'+
			'<tr>'+
				'<th width="150">Court Type:</td>'+
				'<td width="800">'+d[5]+'</td>'+
			'</tr>'+
			'<tr>'+
				'<th width="150">Description:</td>'+
				'<td width="800">'+d[7]+'</td>'+
			'</tr>';
			
			if(d[6] == 0){
				html+= '<tr>'+
					'<th width="150">Is technical Court:</th>'+
					'<td width="800"><label class="switch"><input type="checkbox" class="court_bulking" name="is_court_bulk" disabled><span class="slider round"></span></label></td>'+
				'</tr>';
			}else{
				html+= '<tr>'+
					'<th width="150">Is technical Court:</th>'+
					'<td width="800"><label class="switch"><input type="checkbox" class="court_bulking" name="is_court_bulk" checked disabled><span class="slider round"></span></label></td>'+
				'</tr>';
			}

			html+= '<tr><th width="150">Court Time:</th><td width="800">';
			courtTiming.forEach(function (courtTime, courtIndex) {
				//var today = new Date().toISOString().slice(0, 10);
				var dateOBJ  = new Date(courtTime.start_time);
				var dateOBJ1  = new Date(courtTime.end_timing);
				html+= '<span class="btn btn-primary px-2 ml-2">'+dateOBJ.getHours() + ":"+ ((dateOBJ.getMinutes() <= 0) ? (dateOBJ.getMinutes()+"0") : dateOBJ.getMinutes() )+' - '+dateOBJ1.getHours() + ":"+ ((dateOBJ1.getMinutes() <= 0) ? (dateOBJ1.getMinutes()+"0") : dateOBJ1.getMinutes() )+' ($'+courtTime.price+') </span>';
			});	
			html+= '</td></tr>';

			if(d[9] == 0){
				html+= '<tr>'+
					'<th width="150">Bulk Information</th>'+
					'<td width="800"><label class="switch"><input type="checkbox" class="court_bulking" name="is_court_bulk" disabled><span class="slider round"></span></label></td>'+
				'</tr>';
			}
			if(d[9] >= 1){
				html+= '<tr>'+
					'<th width="150">Bulk Information</th>'+
					'<td width="800"><label class="switch"><input type="checkbox" class="court_bulking" name="is_court_bulk" checked disabled><span class="slider round"></span></label></td>'+
				'</tr>';

				html+= '<tr><th width="150">Court Bulk Time:</th><td width="800">';
				bulkDuartion.forEach(function (bulkduartionItem, bulkDuartionItemIndex) {
					html+="<table class='card my-2'><tr>";
					html+='<td width="80">'+bulkduartionItem.no_of_days+' '+bulkduartionItem.days_label+': </td>';
					html+='<td width="800">';
					(bulkduartionItem.timing).forEach(function (bulkduartionItemContent, bulkDuartionItemContentIndex) {
						var dateOBJ  = new Date(bulkduartionItemContent.start_time);
						var dateOBJ1  = new Date(bulkduartionItemContent.end_timing);
						html+= '<span class="btn btn-primary px-2 ml-2">'+dateOBJ.getHours() + ":"+ ((dateOBJ.getMinutes() <= 0) ? (dateOBJ.getMinutes()+"0") : dateOBJ.getMinutes() )+' - '+dateOBJ1.getHours() + ":"+ ((dateOBJ1.getMinutes() <= 0) ? (dateOBJ1.getMinutes()+"0") : dateOBJ1.getMinutes() )+' ($'+bulkduartionItemContent.price+') </span>';
					});
					html+='</td>';
					html+="</tr></table>"
					//html+= '<span class="btn btn-primary px-2 ml-2">'++'</span>';
				});	
				html+= '</td></tr>';
			}
		html+= '</table>'+
	'</div>';
	return html;
}
$(document).ready(function () {
	const $button = document.querySelector('#sidebar-toggle');
	const $wrapper = document.querySelector('#wrapper');

	$button.addEventListener('click', (e) => {
		e.preventDefault();
		$wrapper.classList.toggle('toggled');
	});
	var dataTableData = $('#court_table').DataTable({
		fnRowCallback: function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
		   var index = iDisplayIndexFull + 1;
		   $("td:first", nRow).html('<span class="serail-no">'+index+'.</span>');
		   return nRow;
	   },
	   "columnDefs": [
		{
			"targets": [ 4,5,6,7,8,9,10 ],
			"visible": false,
			"searchable": false
		},
	]
	});

	$('#court_table tbody').on('click', 'td.details-control', function () {
		var tr = $(this).closest('tr');
		var row = dataTableData.row( tr );
		if ( row.child.isShown() ) {
			row.child.hide();
			tr.removeClass('shown');
		}
		else {
			row.child( courtFormat(row.data()) ).show();
			tr.addClass('shown');
		}
	});

	var table = $('#example').DataTable({
		fixedHeader: true
	});

	function readURL(input, srcpath) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function (e) {
				$('#' + srcpath).attr('src', e.target.result);
				$('#' + srcpath).attr('height', "180");
			}
			reader.readAsDataURL(input.files[0]);
		}
	}
	$("#avatar").change(function () {
		readURL(this, $(this).attr("data-prev"));
	});

	/* court Timing */
		$(".court-wrapper").on("click", ".court-time-wrapper .court-time-wrapper-item .court-time-clone-icon", function () {
			if ($(this).find("i").hasClass("fas fa-plus-circle")) {
				$(this).parent().parent().parent().clone().appendTo($(this).parent().parent().parent().parent());
				$(this).parent().parent().parent().each(function (i, obj) {
					$(this).find(".court-time-clone-icon i").removeClass("fa-plus-circle");
					$(this).find(".court-time-clone-icon i").addClass("fa-minus-circle");
					if (i == (($(".court-time-wrapper-item").length) - 1)) {
						$(this).find(".court-time-clone-icon i").addClass("fa-plus-circle");
						$(this).find(".court-time-clone-icon i").removeClass("fa-minus-circle");
					}
				});
			} else {
				$(this).parent().parent().parent().remove();
			}
		});
	/* */

	/* Bulk */
	$(".court-wrapper").on("change", ".court_bulking", function () {
		if ($(this).val() == "1" || $(this).val() == 1) {
			$(this).val("0");
			$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").slideUp();
			//$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").find(".form-control").prop("required",true);
		} else {
			$(this).val("1");
			$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").slideDown();
			//$(this).parent().parent().parent().parent().parent().find(".bulk-wrapper-form").find(".form-control").prop("required",false);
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

	$(".court-wrapper").on("click", ".bulk-wrapper-form .bulk-timing-wrapper .court-bulk-date-time-clone-icon", function () {
		if ($(this).find("i").hasClass("fas fa-plus-circle")) {
			$(this).parent().parent().parent().clone().appendTo($(this).parent().parent().parent().parent());
			$(this).parent().parent().parent().each(function (i, obj) {
				$(this).find(".court-bulk-date-time-clone-icon i").removeClass("fa-plus-circle");
				$(this).find(".court-bulk-date-time-clone-icon i").addClass("fa-minus-circle");
				if (i == (($(".bulk-timing-wrapper-item").length) - 1)) {
					$(this).find(".court-bulk-date-time-clone-icon i").addClass("fa-plus-circle");
					$(this).find(".court-bulk-date-time-clone-icon i").removeClass("fa-minus-circle");
				}
			});
		} else {
			$(this).parent().parent().parent().remove();
		}
	});
	$(".court-wrapper").on("change", ".bulk-wrapper-form .bulk-timing-wrapper .court_bulk_start_timing", function () {
		let selectedoptionValue = $(this).val();
		let currentSelectorParent = $(this).parent().parent().siblings().find(".court_bulk_end_timing");
		let endtimingDropDownClassName = currentSelectorParent.attr("class").replace(/ /g,".");
		if (currentSelectorParent.prop("disabled")) {
			currentSelectorParent.prop("disabled",false);
			currentSelectorParent.val('');
		}
		$("."+endtimingDropDownClassName+' option').attr("disabled",false);
		$("."+endtimingDropDownClassName+' option').each(function (i, obj) {
			let currentOptionValue = $(this).val();
			if(parseInt(currentOptionValue) <= parseInt(selectedoptionValue)){
				//$("."+endtimingDropDownClassName+' option[value="'+currentOptionValue+'"]').prop("disabled",true);
			}else{
				//$("."+endtimingDropDownClassName+' option[value="'+currentOptionValue+'"]').prop("disabled",false);
			}
		});
		//$("."+endtimingDropDownClassName+' option[value="'+selectedoptionValue+'"]').attr("disabled",true);
	});

	// Stadium Gallery
	document.getElementById('pro-image').addEventListener('change', readImage, false);
	$(".stadium-form preview-images-zone").sortable();
	$(document).on('click', '.stadium-form .image-cancel', function () {
		let no = $(this).data('no');
		$(".stadium-form .preview-image.preview-show-" + no).remove();
		let totalNoOfImage = $('.stadium-gallery-container .preview-image').length;
		if(totalNoOfImage == 0){
			$(".stadium-gallery-container .preview-images-zone").hide();
			$("#pro-image").val('');
		}else{
			$(".stadium-gallery-container .preview-images-zone").show()
		}
	});
  
	//$(".stadium-form").submit(function(){
	$('.stadium-form').on('submit', function(e){
		//e.preventDefault();
		let checkedCourtBulking = $(".court_bulking").val();
		if(checkedCourtBulking == '1' || checkedCourtBulking == 1){
			let courtBulkBookingData = [];
			$(".bulk-date-wrapper-item").each(function (parentIndex, parentObj) {
				let parentElemObj = {};
				parentElemObj.court_bulk_days = $(this).find(".court_bulk_days :selected").text();
				parentElemObj.court_bulk_days_label = $(this).find(".court_bulk_days_label :selected").text();
				let courtBulkInnerBookingData = [];
				$(this).find(".bulk-timing-wrapper").each(function (innerIndex, innerObj) {
					let obj = {};
					obj.start_timing = $(this).find(".court_bulk_start_timing :selected").attr("data-val");
					obj.end_timing = $(this).find(".court_bulk_end_timing :selected").attr("data-val");
					obj.timing_label = $(this).find(".court_bulk_timing_label :selected").text();
					obj.timing_price = $(this).find(".court_bulk_timing_price").val();
					courtBulkInnerBookingData.push(obj);
				});
				parentElemObj.court_bulk_timing = courtBulkInnerBookingData;
				courtBulkBookingData.push(parentElemObj);
			});
			$("#court_bulk_timing_data").val(JSON.stringify(courtBulkBookingData));
			if(!courtBulkBookingData.length){
				return false;
			}else{
				console.log({
					'tt' : courtBulkBookingData.length,
					'courtBulkBookingData' : courtBulkBookingData
				})
				return true;
			}
		}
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