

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
	var purchase_paper_cost = $(this).closest('.rate_cal').find('#purchase_paper_cost').val();
	var purchase_vehicle_cost = $(this).closest('.rate_cal').find('#purchase_vehicle_cost').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

    //change in price/unit field
    $("body").on("keyup","#purchase_price_unit",function(){ 
	var purchase_price_unit=$(this).val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_paper_cost = $(this).closest('.rate_cal').find('#purchase_paper_cost').val();
	var purchase_vehicle_cost = $(this).closest('.rate_cal').find('#purchase_vehicle_cost').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

    //change in discount field
    $("body").on("keyup","#purchase_discount",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_paper_cost = $(this).closest('.rate_cal').find('#purchase_paper_cost').val();
	var purchase_vehicle_cost = $(this).closest('.rate_cal').find('#purchase_vehicle_cost').val();
	var purchase_discount = $(this).val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

    //change in Paper Cost field
    $("body").on("keyup","#purchase_paper_cost",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_paper_cost = $(this).val();
	var purchase_vehicle_cost = $(this).closest('.rate_cal').find('#purchase_vehicle_cost').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

    //change in Vehicle Cost field
    $("body").on("keyup","#purchase_vehicle_cost",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	var purchase_paper_cost = $(this).closest('.rate_cal').find('#purchase_paper_cost').val();
	var purchase_vehicle_cost = $(this).val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

    //change in Purchase Return field
    $("body").on("keyup","#purchase_return_quantity",function(){ 
	var purchase_price_unit=$(this).closest('.rate_cal').find('#purchase_price_unit').val();
	var purchase_return = $(this).closest('.rate_cal').find('#purchase_return').val();
	var purchase_paper_cost = $(this).closest('.rate_cal').find('#purchase_paper_cost').val();
	var purchase_vehicle_cost = $(this).closest('.rate_cal').find('#purchase_vehicle_cost').val();
	var purchase_discount = $(this).closest('.rate_cal').find('#purchase_discount').val();
	var purchase_return_quantity = $(this).val();
	$(this).closest('.rate_cal').find('#purchase_quantity').val(purchase_return-purchase_return_quantity);
	var purchase_quantity = $(this).closest('.rate_cal').find('#purchase_quantity').val();
	$(this).closest('.rate_cal').find('#purchase_price').val(purchase_price_unit*purchase_quantity);
	$(this).closest('.rate_cal').find('#purchase_total').val((purchase_price_unit*purchase_quantity)-purchase_discount+parseInt(purchase_paper_cost)+parseInt(purchase_vehicle_cost));
    });

});

//For Invoice====================================
$(document).ready(function(){

    //change in quantity field
    $("body").on("keyup","#sale_quantity",function(){ 
	var sale_price_unit = $(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity=$(this).val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
    });

    //change in price/unit field
    $("body").on("keyup","#sale_price_unit",function(){ 
	var sale_price_unit=$(this).val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
	$(this).closest('.rate_cal').find('#sale_price_thousand').val(sale_price_unit*1000);
    });

    //change in price/1000 field
    $("body").on("keyup","#sale_price_thousand",function(){ 
	var sale_price_thousand=$(this).val();
	$(this).closest('.rate_cal').find('#sale_price_unit').val(sale_price_thousand/1000);
	var sale_price_unit = $(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
    });

    //change in Sale Price field
    $("body").on("keyup","#sale_price",function(){ 
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	var sale_price = $(this).val();
	var all1=((sale_quantity*sale_item_gst)/100);
	var all=sale_price/((all1)+parseInt(sale_quantity));
	$(this).closest('.rate_cal').find('#sale_price_unit').val(all);
	$(this).closest('.rate_cal').find('#sale_total').val(sale_price-sale_discount);
	var sale_price_unit = $(this).closest('.rate_cal').find('#sale_price_unit').val();
	$(this).closest('.rate_cal').find('#sale_price_thousand').val(sale_price_unit*1000);
    });
	
	

    //change in discount field
    $("body").on("keyup","#sale_discount",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
    });

    //change in gst field
    $("body").on("keyup","#sale_item_gst",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).val();
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
    });

    //change in return field
    $("body").on("keyup","#sale_return",function(){ 
	var sale_price_unit=$(this).closest('.rate_cal').find('#sale_price_unit').val();
	var sale_return_quantity = $(this).closest('.rate_cal').find('#sale_return_quantity').val();
	var sale_discount = $(this).closest('.rate_cal').find('#sale_discount').val();
	var sale_item_gst = $(this).closest('.rate_cal').find('#sale_item_gst').val();
	var sale_return = $(this).val();
	$(this).closest('.rate_cal').find('#sale_quantity').val(sale_return_quantity-sale_return);
	var sale_quantity = $(this).closest('.rate_cal').find('#sale_quantity').val();
		
	$(this).closest('.rate_cal').find('#sale_price').val((sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100));
	var total=(sale_price_unit*sale_quantity)+((sale_price_unit*sale_quantity)*(sale_item_gst)/100);
	$(this).closest('.rate_cal').find('#sale_total').val(total-sale_discount);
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

function changeJCB()
{
	document.getElementById("vehicle_expence_ammount").value=parseInt(document.getElementById("vehicle_expence_hour").value)*parseInt(document.getElementById("vehicle_expence_hour_price").value);
}