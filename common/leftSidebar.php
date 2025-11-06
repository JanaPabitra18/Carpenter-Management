<style>
.metisMenu.nav > li > a {
  color: #000 !important;
}
	#page-right-content {
  background-color: #d3e9b9 !important;
		min-height: 1145px;
	}
</style>
<aside class="sidebar-navigation" style="background: url('assets/images/wood.png');background-repeat: repeat;">
                    <div class="scrollbar-wrapper">
                        <div>
                            <button type="button" class="button-menu-mobile btn-mobile-view visible-xs visible-sm">
                                <i class="mdi mdi-close"></i>
                            </button>
                            <!-- User Detail box -->
                            <!--<div class="user-details">
                                <div class="pull-left">
                                    <img src="assets/images/users/avatar-1.jpg" alt="" class="thumb-md img-circle">
                                </div>
                                <div class="user-info">
                                    <a href="#">Stanley Jones</a>
                                    <p class="text-muted m-0">Administrator</p>
                                </div>
                            </div>-->
                            <!--- End User Detail box -->

                            <!-- Left Menu Start -->
                            <ul class="metisMenu nav" id="side-menu">
                                <li><a href="dashboard.php"><i class="ti-home"></i> Dashboard </a></li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Supplier <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="supplier_add.php">Add New</a></li>
                                        <li><a href="supplier_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Customer <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="customer_add.php">Add New</a></li>
                                        <li><a href="customer_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Employee <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="employee_add.php">Add New</a></li>
                                        <li><a href="employee_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Unit <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="unit_add.php">Add New</a></li>
                                        <li><a href="unit_list.php">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Item <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="item_add.php">Add New</a></li>
                                        <li><a href="item_list.php">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i>Add Raw Material <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="bill_add.php">Make Bill</a></li>
                                        <li><a href="bill_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List of Bill</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i>Cut Raw Material <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="bill_cut_stock_add.php">Cut From Stock</a></li>
                                        <li><a href="bill_cut_stock_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Stock Cut List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Final Stock <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="stock_add.php">Add To Final Stock</a></li>
                                        <li><a href="stock_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Stock List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage invoice <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="invoice_add.php">Make New</a></li>
                                        <li><a href="invoice_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Supplier Payment(On Bill) <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="payment_bill_supplier_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Payment List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Supplier Payment <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="payment_supplier_add.php">Add Payment</a></li>
                                        <li><a href="payment_supplier_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Payment List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Customer Payment(On Invoice) <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="payment_invoice_customer_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Payment List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Customer Payment <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="payment_customer_add.php">Add Payment</a></li>
                                        <li><a href="payment_customer_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Payment List</a></li>
                                        <li><a href="payment_customer_schedule.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">Due Collection Schedule</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Employee Payment <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="payment_employee_add_month.php">Add Payment</a></li>
                                        <li><a href="payment_employee_list_month.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Vehicle Expense <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="vehicle_add.php">Add New Vehicle</a></li>
                                        <li><a href="vehicle_list.php">Vehicle List</a></li>
                                        <li><a href="vehicle_expence_add.php">Add New Income Or Expence</a></li>
                                        <li><a href="vehicle_expence_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List Of Income Or Expence</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Manage Expense <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="expence_add.php">Add New</a></li>
                                        <li><a href="expence_list.php?session_start_from=<?=$site_details['site_session_start'];?>&session_end=<?=$site_details['site_session_end'];?>">List</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Stock Report <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="report_stock_date.php?date_in=<?=date('m/d/Y');?>">Daily</a></li>
                                        <li><a href="report_stock_month.php?date_in=<?=date('m/__/Y');?>">Monthly</a></li>
                                        <li><a href="report_stock_year.php?date_in=<?=date('__/__/Y');?>">Yearly</a></li>
                                        <li><a href="report_stock_between_date.php?date_in1=<?=date('m/d/Y');?>&date_in2=<?=date('m/d/Y');?>">Between Two Date</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Profit & Loss Report <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="report_income_date.php?date_in=<?=date('m/d/Y');?>">Daily</a></li>
                                        <li><a href="report_income_month.php?date_in=<?=date('m/__/Y');?>">Monthly</a></li>
                                        <li><a href="report_income_year.php?date_in=<?=date('__/__/Y');?>">Yearly</a></li>
                                        <li><a href="report_income_between_date.php?date_in1=<?=date('m/d/Y');?>&date_in2=<?=date('m/d/Y');?>">Between Two Date</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Sales Report <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="report_sales_date.php?date_in=<?=date('m/d/Y');?>">Daily</a></li>
                                        <li><a href="report_sales_month.php?date_in=<?=date('m/__/Y');?>">Monthly</a></li>
                                        <li><a href="report_sales_year.php?date_in=<?=date('__/__/Y');?>">Yearly</a></li>
                                        <li><a href="report_sales_between_date.php?date_in1=<?=date('m/d/Y');?>&date_in2=<?=date('m/d/Y');?>">Between Two Date</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Invoice Report <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="report_invoice_date.php?date_in=<?=date('m/d/Y');?>">Daily</a></li>
                                        <li><a href="report_invoice_month.php?date_in=<?=date('m/__/Y');?>">Monthly</a></li>
                                        <li><a href="report_invoice_year.php?date_in=<?=date('__/__/Y');?>">Yearly</a></li>
                                        <li><a href="report_invoice_between_date.php?date_in1=<?=date('m/d/Y');?>&date_in2=<?=date('m/d/Y');?>">Between Two Date</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" aria-expanded="true"><i class="fa fa-cubes"></i> Purchase Report <span class="fa arrow"></span></a>
                                    <ul class="nav-second-level nav" aria-expanded="true">
                                        <li><a href="report_purchases_date.php?date_in=<?=date('m/d/Y');?>">Daily</a></li>
                                        <li><a href="report_purchases_month.php?date_in=<?=date('m/__/Y');?>">Monthly</a></li>
                                        <li><a href="report_purchases_year.php?date_in=<?=date('__/__/Y');?>">Yearly</a></li>
                                        <li><a href="report_purchases_between_date.php?date_in1=<?=date('m/d/Y');?>&date_in2=<?=date('m/d/Y');?>">Between Two Date</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div><!--Scrollbar wrapper-->
                </aside>