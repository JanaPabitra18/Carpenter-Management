

//Instant Insertion===============================================================
function addCustomer()
{
	var customer_name=document.getElementById("customer_name").value;
	var customer_contact_add=document.getElementById("customer_contact_add").value;
	var customer_gst=document.getElementById("customer_gst").value;
	var customer_pan=document.getElementById("customer_pan").value;
	var customer_email=document.getElementById("customer_email").value;
	var customer_address=document.getElementById("customer_address").value;
	var customer_details=document.getElementById("customer_details").value;
     	
    $.ajax({
        url:"invoice_customer_add.php",
        type:"post",
        data: {customer_name: customer_name,customer_contact_add: customer_contact_add,customer_gst: customer_gst,customer_pan: customer_pan,customer_email: customer_email,customer_address: customer_address,customer_details: customer_details},
        dataType: 'json',
        success: function(response) {
            //  Code to be executed if the request succeeds eg:
            var len = response.length;
                                if(len > 0){
                                    getCustomerDetails(response[0]['customer_id']);
                                }
			$('#invoice_customer').append('<option value="'+response[0]['customer_id']+'" selected>'+customer_name+'</option>');
			document.getElementById("myCheck").click();
            },
        error: function() {
            return false;
            }
    });
}





function getSupplierDetails(val) {
    var idVar = val;
     // The jQuery version of this.children[this.selectedIndex].value
    $.ajax({
        url:"bill_supplier_details.php",
        type:"post",
        data: {id: idVar},
        dataType: 'json',
        success: function(response) {
            //  Code to be executed if the request succeeds eg:
            var len = response.length;
                                if(len > 0){
                                    var supplier_contact = response[0]['supplier_contact'];
                                    var due_advance = response[0]['supplier_due_advance'];
                                    document.getElementById('supplier_contact').value = supplier_contact;
                                    document.getElementById('due_advance').value = due_advance;
                                }
            },
        error: function() {
            return false;
            }
    });
}


function getCustomerDetails(val) {
    var idVar = val;
     // The jQuery version of this.children[this.selectedIndex].value
    $.ajax({
        url:"invoice_customer_details.php",
        type:"post",
        data: {id: idVar},
        dataType: 'json',
        success: function(response) {
            //  Code to be executed if the request succeeds eg:
            var len = response.length;
                                if(len > 0){
                                    var customer_contact = response[0]['customer_contact'];
                                    var due_advance = response[0]['customer_due_advance'];
                                    document.getElementById('customer_contact').value = customer_contact;
                                    document.getElementById('due_advance').value = due_advance;
                                }
            },
        error: function() {
            return false;
            }
    });
}


//For Bill====================================
$(document).ready(function(){

    //change in quantity field
    $("body").on("keyup","#purchase_quantity",function(){ 
	var purchase_quantity=$(this).val();
	var purchase_price_unit = $(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	
	var purchase_item_gst = document.getElementById("bill_gst").value;	
	var total=(purchase_price_unit*purchase_quantity)-purchase_discount;
	$(this).closest('.rate_cal').find('#purchase_total').val(total);
	
	var purchase_total_actual=total+(total*(purchase_item_gst)/100);
	$(this).closest('.rate_cal').find('#purchase_total_actual').val(purchase_total_actual);
	
	var total_with_gst=Math.ceil(total+(total*(purchase_item_gst)/100));
	$(this).closest('.rate_cal').find('#purchase_total_with_gst').val(total_with_gst);
    });

    //change in price/unit field
    $("body").on("keyup","#purchase_price_unit",function(){ 
	var purchase_price_unit=$(this).val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	
	var purchase_item_gst = document.getElementById("bill_gst").value;	
	var total=(purchase_price_unit*purchase_quantity)-purchase_discount;
	$(this).closest('.rate_cal').find('#purchase_total').val(total);
	
	var purchase_total_actual=total+(total*(purchase_item_gst)/100);
	$(this).closest('.rate_cal').find('#purchase_total_actual').val(purchase_total_actual);
	
	var total_with_gst=Math.ceil(total+(total*(purchase_item_gst)/100));
	$(this).closest('.rate_cal').find('#purchase_total_with_gst').val(total_with_gst);
    });

    //change in discount field
    $("body").on("keyup","#purchase_discount",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_discount = $(this).val();
	
	var purchase_item_gst = document.getElementById("bill_gst").value;	
	var total=(purchase_price_unit*purchase_quantity)-purchase_discount;
	$(this).closest('.rate_cal').find('#purchase_total').val(total);
	
	var purchase_total_actual=total+(total*(purchase_item_gst)/100);
	$(this).closest('.rate_cal').find('#purchase_total_actual').val(purchase_total_actual);
	
	var total_with_gst=Math.ceil(total+(total*(purchase_item_gst)/100));
	$(this).closest('.rate_cal').find('#purchase_total_with_gst').val(total_with_gst);
    });



    //change in Purchase Return field
    $("body").on("keyup","#purchase_return_quantity",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_return = $(this).closest('.rate_cal').find('#purchase_return').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	var purchase_return_quantity = $(this).val();
	$(this).closest('.rate_cal').find('#purchase_quantity').val(purchase_return-purchase_return_quantity);
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	
	var purchase_item_gst = document.getElementById("bill_gst").value;	
	var total=(purchase_price_unit*purchase_quantity)-purchase_discount;
	$(this).closest('.rate_cal').find('#purchase_total').val(total);
	var total_with_gst=total+(total*(purchase_item_gst)/100);
	$(this).closest('.rate_cal').find('#purchase_total_with_gst').val(total_with_gst);
    });

});

//For Invoice====================================
$(document).ready(function(){

    //change in quantity field
    $("body").on("keyup","#sale_quantity",function(){ 
	var sale_price_unit = $(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity=$(this).val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = document.getElementById("invoice_gst").value;
	var total=(sale_price_unit*sale_quantity)-sale_discount;
	$(this).closest('.rate_cal').find('#sale_total').val(total);
	var total_with_gst=total+(total*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total_with_gst').val(total_with_gst);
    });

    //change in price/unit field
    $("body").on("keyup","#sale_price_unit",function(){ 
	var sale_price_unit=$(this).val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = document.getElementById("invoice_gst").value;
	var total=(sale_price_unit*sale_quantity)-sale_discount;
	$(this).closest('.rate_cal').find('#sale_total').val(total);
	var total_with_gst=total+(total*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total_with_gst').val(total_with_gst);
    });
	

    //change in discount field
    $("body").on("keyup","#sale_discount",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).val();
	var sale_item_gst = document.getElementById("invoice_gst").value;
	var total=(sale_price_unit*sale_quantity)-sale_discount;
	$(this).closest('.rate_cal').find('#sale_total').val(total);
	var total_with_gst=total+(total*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total_with_gst').val(total_with_gst);
    });
	

    //change in Total With GST field
    $("body").on("keyup","#sale_total_with_gst",function(){ 
	var sale_total_with_gst = $(this).val();
	var sale_item_gst = document.getElementById("invoice_gst").value;
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var total_price=(sale_total_with_gst/(100+parseInt(sale_item_gst)))*100;
	var price_unit=total_price/sale_quantity;
	
	$(this).closest('.rate_cal').find('#sale_price_unit').val(price_unit);
	
	$(this).closest('.rate_cal').find('#sale_total').val(total_price);
    });

    

    //change in return field
    $("body").on("keyup","#sale_return",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_return_quantity = $(this).closest('.rate_cal').find('#sale_return_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_return_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	var sale_return = $(this).val();
	$(this).closest('.rate_cal').find('#sale_quantity').val(sale_return_quantity-sale_return);
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
			
	var total=(sale_price_unit*sale_quantity)-sale_discount;
	$(this).closest('.rate_cal').find('#sale_total').val(total);
	
	var total_with_gst=total+(total*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total_with_gst').val(total_with_gst);
    });
	
	//change in return discount field
    $("body").on("keyup","#sale_return_discount",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_return_quantity = $(this).closest('.rate_cal').find('#sale_return_quantity').val();
	var sale_discount = $(this).val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	var sale_return = $(this).closest('.rate_cal').find('#sale_return').val();
	$(this).closest('.rate_cal').find('#sale_quantity').val(sale_return_quantity-sale_return);
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
			
	var total=(sale_price_unit*sale_quantity)-sale_discount;
	$(this).closest('.rate_cal').find('#sale_total').val(total);
	
	var total_with_gst=total+(total*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total_with_gst').val(total_with_gst);
    });

});

//For Employee====================================
$(document).ready(function(){

    //change in quantity field
    $("body").on("keyup","#employee_work_amount",function(){ 
	var employee_work_amount=$(this).val();
	var employee_work_unit_price = $(this).closest('.rate_cal').find('#employee_work_unit_price').val();
	$(this).closest('.rate_cal').find('#employee_payment_total').val(employee_work_unit_price*employee_work_amount);
    });

    //change in price/unit field
    $("body").on("keyup","#employee_work_unit_price",function(){ 
	var employee_work_unit_price=$(this).val();
	var employee_work_amount = $(this).closest('.rate_cal').find('#employee_work_amount').val();
	$(this).closest('.rate_cal').find('#employee_payment_total').val(employee_work_unit_price*employee_work_amount);
    });

});





//For Cut Raw Stock====================================
$(document).ready(function(){

//change in Item field
    $("body").on("change","#cut_raw_item",function(){ 
	
   var idVar = $(this).val();
   var element=this;
     // The jQuery version of this.children[this.selectedIndex].value
    $.ajax({
        url:"bill_cut_raw_item_details.php",
        type:"post",
        data: {id: idVar},
        dataType: 'json',
        success: function(response) {
            //  Code to be executed if the request succeeds eg:
            var len = response.length;
                                if(len > 0){
                                    var cut_raw_available = response[0]['cut_raw_available'];
                                    $(element).closest('.rate_cal').find('#cut_raw_available').val(cut_raw_available);
								   
									var cut_raw_wastage = $(element).closest('.rate_cal').find('#cut_raw_wastage').val();
									var cut_raw_quantity_actual = $(element).closest('.rate_cal').find('#cut_raw_quantity_actual').val();
									
                                   $(element).closest('.rate_cal').find('#cut_raw_available_after_cut').val(cut_raw_available-cut_raw_wastage-cut_raw_quantity_actual);
                                   $(element).closest('.rate_cal').find('#cut_raw_quantity').val(parseInt(cut_raw_quantity_actual)+parseInt(cut_raw_wastage));
                                }
            },
        error: function() {
            return false;
            }
    });
    });


    //change in wastage field
    $("body").on("keyup","#cut_raw_wastage",function(){ 
	var cut_raw_available = $(this).closest('.rate_cal').find('#cut_raw_available').val();
	var cut_raw_quantity_actual = $(this).closest('.rate_cal').find('#cut_raw_quantity_actual').val();
	var cut_raw_wastage=$(this).val();
    $(this).closest('.rate_cal').find('#cut_raw_available_after_cut').val(cut_raw_available-cut_raw_wastage-cut_raw_quantity_actual);
    $(this).closest('.rate_cal').find('#cut_raw_quantity').val(parseInt(cut_raw_quantity_actual)+parseInt(cut_raw_wastage));
    });


    //change in Actual Cut field
    $("body").on("keyup","#cut_raw_quantity_actual",function(){ 
	var cut_raw_available = $(this).closest('.rate_cal').find('#cut_raw_available').val();
	var cut_raw_quantity_actual = $(this).val();
	var cut_raw_wastage = $(this).closest('.rate_cal').find('#cut_raw_wastage').val();
    $(this).closest('.rate_cal').find('#cut_raw_available_after_cut').val(cut_raw_available-cut_raw_wastage-cut_raw_quantity_actual);
    $(this).closest('.rate_cal').find('#cut_raw_quantity').val(parseInt(cut_raw_quantity_actual)+parseInt(cut_raw_wastage));
    });
});

function changeJCB()
{
	document.getElementById("vehicle_expence_ammount").value=parseInt(document.getElementById("vehicle_expence_hour").value)*parseInt(document.getElementById("vehicle_expence_hour_price").value);
}