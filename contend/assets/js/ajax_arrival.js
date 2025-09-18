//adds extra table rows
var i=$('table tr').length;
$(".addmore").on('click',function(){
	html = '<tr>';
	html += '<td><input name="chk" class="icheckbox_md case" type="checkbox"  /></td>';
	html += '<td><input type="text"  name="flight_name[]" id="flight_name_'+i+'" class="md-input" required></td>';
	html += '<td><input type="text" name="flight_number[]" id="flight_number_'+i+'" class="md-input" required></td>';
	html += '<td><input type="text" name="flight_time[]" id="flight_time_'+i+'" class="md-input agency_time" required></td>';
	html += '<td><input type="text" name="flight_arrival_airport[]" id="flight_arrival_airport_'+i+'" class="md-input" required></td>';
	html += '<td><input type="text" name="flight_candidate_no[]" id="flight_candidate_no_'+i+'" class="md-input" required></td>';
	html += '<input type="hidden" name="flight_id[]" value=""></tr>';
	$('table').append(html);
	i++;
});
//deletes the selected table rows
$(".delete").on('click', function() {
	if($('.case:checkbox:checked').length > 0){
		$('.case:checkbox:checked').parents("tr").remove(); 
	}
	else {
		alert("Please select a row first");
	}
});



