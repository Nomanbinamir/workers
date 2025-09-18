//adds extra table rows
var i=$('table tr').length;
$(".addmore").on('click',function(){
	html = '<tr>';
	html += '<td><input class="icheckbox_md case" type="checkbox" /></td>';
	//html += '<td><input type="text" data-type="productName" name="itemName[]" id="itemName_'+i+'" class="md-input autocomplete_txt" autocomplete="off" required></td>';
	html += '<td><textarea data-type="item_detail" name="item_detail[]" id="item_detail_'+i+'" class="md-input autocomplete_txt" autocomplete="off" required></textarea></td>';
	html += '<td><input type="text" name="quantity[]" id="price_'+i+'" class="md-input changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" required></td>';
	html += '<td><input type="text" name="price[]" id="quantity_'+i+'" class="md-input changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" required></td>';
	html += '<td><input type="text" name="total[]" id="total_'+i+'" class="md-input totalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" readonly></td>';
	html += '<input type="hidden" name="item_id[]" value=""></tr>';
	$('table').append(html);
	i++;
});
//deletes the selected table rows
$(".delete").on('click', function() {
	if($('.case:checkbox:checked').length > 0){
		$('.case:checkbox:checked').parents("tr").remove(); 
		calculateTotal();
	}
	else {
		alert("Please select a row first");
	}
});
//price change
$(document).on('change keyup blur','.changesNo',function(){
	id_arr = $(this).attr('id');
	id = id_arr.split("_");
	quantity = $('#quantity_'+id[1]).val();
	price = $('#price_'+id[1]).val();
	if( quantity!='' && price !='' ) $('#total_'+id[1]).val( (parseInt(price) * parseInt(quantity)) );	
	calculateTotal();
});
//total price calculation 
function calculateTotal(){
	subTotal = 0 ; 
	total = 0; 
	$('.totalLinePrice').each(function(){
		if($(this).val() != '' )subTotal += parseInt( $(this).val() );
	});
	total = subTotal;
	$('#totalAftertax').val( total );
	calculateAmountDue();
}
$(document).on('change keyup blur','#amountPaid',function(){
	calculateAmountDue();
});
//due amount calculation
function calculateAmountDue(){
	amountPaid = $('#amountPaid').val();
	total = $('#totalAftertax').val();
	if(amountPaid != '' && typeof(amountPaid) != "undefined" ){
		amountDue = parseInt(total) - parseInt( amountPaid );
		$('.amountDue').val( amountDue );
	}else{
		total = parseInt(total);
		$('.amountDue').val( total);
	}
}
//It restrict the non-numbers
var specialKeys = new Array();
specialKeys.push(8,46); //Backspace
function IsNumeric(e) {
    var keyCode = e.which ? e.which : e.keyCode;
    console.log( keyCode );
    var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
    return ret;
}