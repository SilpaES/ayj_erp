<!DOCTYPE html>
<html lang="en">
<head>
  <title>Search Invoices</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <style>
  .tabtable
{
	    border: 1px solid white;
    height: 300px;
    background-color: white;
}

  </style>
</head>
<body style="background-color:#87CEFA">
<div class="container-fluid">	
		<fieldset>
		<legend>Search Vouchers	</legend>	
		<div class="row">
		<div class="col-md-10">
			  <div class="table-responsive">          
				<table class="table">
				<tr style="background-color:#87CEFA">
				<th>Voucher Type</th>
				<th colspan="2">
				<select name="invoiceno" class="form-control">
				<option>
				
				NONE
				</option>
				</select>
				</th>
				<th>Voucher No</th>
				<th colspan="2">
				<input type="text" class="form-control">
				</th>
				<th>From Date</th>
				<th colspan="2">
				<input type="date" class="form-control" value="<?php echo date('Y-m-d');?>"	>
 				</th>
				
				</tr>
				
						<tr style="background-color:#87CEFA">
				<th>Ledger</th>
				<th colspan="5">
				<input type="text" class="form-control">
				
				</th>
				
				<th>To Date</th>
				<th colspan="">
				<input type="date" value="<?php echo date('Y-m-d');?>"	class="form-control">
 				</th>
				
				</tr>
				
				</table>
				</div>
				
		</div>
		
		<div class="col-md-2">
		  <div class="table-responsive">          	
				<table class="table">
			<tr>
			<th></th>
				<th colspan="2">
			 <button class="form-control"><span class="glyphicon glyphicon-search"></span>&nbsp;Search</button>
			 <i class="fa fa-edit" style="font-size:48px;color:red"></i>
 				</th>
				</tr>
				<tr>
				<th></th>
				<th colspan="2">
			 <button class="form-control"><span class="glyphicon glyphicon-edit"></span>&nbsp;Edit Bill</button>
 				</th>
				</tr>
			</table>
			</div>	
		</div>
		</div>

	
</fieldset>
<div class="row">
		<!--table section-->
			<div style="overflow-x:auto;" class="tabtable">
				<table class="table table-hover" id = "pricetable" >
				<thead style="font-size:12px;">
				<tr>
					
						<th>Voucher No</th>
						<th>Voucher Date</th>
						<th>Voucher Type</th>
							<th>Ledger</th>
						<th>Amount</th>
						
				</tr>
				</thead>
				</table>
			</div>
			<!--endtable-->
</div>
</div>
</body>
</html>
