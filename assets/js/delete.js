	/*Delete row using ajax*/
	function delete_now(del_id,table,id_field)
	{
            var tr = $('#'+del_id).closest('tr');
			var confirmation = confirm("Are you sure you want to remove the item?");
    
    		if (confirmation) {
				$.ajax({
					url: "delete_listing.php?del_id="+ del_id +"&table="+ table +"&id_field="+ id_field ,
					cache: false,
					success:function(result){ 
						tr.fadeOut(1000, function(){
							$('#'+del_id).remove();
						});
					}
				});
			}
	}
	
	/*Delete row using ajax*/
	function delete_now_2(del_id,table,id_field)
	{
			var confirmation = confirm("Are you sure you want to remove the item?");
    
    		if (confirmation) {
				$.ajax({
					url: "delete_listing.php?del_id="+ del_id +"&table="+ table +"&id_field="+ id_field ,
					cache: false,
					success:function(result){ 
						$('#'+del_id).closest('.rate_cal').fadeOut(1000, function(){
							$('#'+del_id).remove();
						});
					}
				});
			}
	}
