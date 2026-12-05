
    <form method="post" action="" name="f1">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

	        	<div class="row">

	        		
                  <div class="col-lg-10">
                  	<h4 class="modal-title">Add Customer</h4>   </div>
                  	<div class="col-sm-12" align="right"><input type="checkbox"  ng-model="active"  name="active" />&nbsp;&nbsp;Active</div></div>

	      		</div>

	      		<div class="modal-body" >

	      		
					<div class="form-group">

					<!--<form name="testform" ng-submit="insertData()">-->
               	    		<span id="error" style="color: Red; display: none">
* Special Characters not allowed
</span>
<br>
                  <div class="row">
                  	<div class="col-sm-2">Customer</div>
                                 <div class="col-sm-6"> <input type="text" class="form-control" placeholder="Customer Name" ng-required="true" ng-blur="blur(name)" ng-model="name" name="name" style="text-transform: capitalize;"/></div>
                           

                  	<div class="col-sm-1">Code</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Code" ng-required="true"  ng-model="code" name="code" style="text-transform: uppercase;"  ng-readonly="true"/></div>
                              	</div>
                                 <br>
                            
                               <div class="row">
                               	 <div class="col-sm-2">
                           A/C Group</div>
                              <div class="col-sm-6">
                            <select name="accgroup" ng-model="accgroup" ng-required="true"   
									   class="form-control"   >
								  <option ng-value="21" ng-selected="true">Sundry Creditors</option>
									<option  ng:repeat="facility in testAccounts" 
									value="{{facility.id}}"  
									ng-selected="{{facility.id == groupname.accgroupid }}"    >
									{{facility.groupname}}</option>
									</select> </div>

                  	<div class="col-sm-1">Mobile</div>
                             <div class="col-sm-3"> <input type="number" class="form-control" placeholder=" Mobile Number" ng-required="true"  name="mobile1" ng-model="mobileno" ng-minlength="10" ng-maxlength="12"    ng-max="9999999999"  prevent-typing-greater step="any"/></div>
                              	
                             </div>
                          <br>
                              <div class="row">
                  	<div class="col-sm-2">Address</div>
                            <div class="col-sm-10">  <textarea name="address"  class="form-control" id="" placeholder="Address"  ng-model="address" rows="1"/></textarea></div>

                       </div>
                                 <!-- <th>Area</th>
                                  <td>
								 <a href=""><i class="fa fa-plus" style="float:right; margin-top:-25px; "></i></a></td>
                              </tr>-->
                              <br>
                               <div class="row">
                               	<div class="col-sm-2">Phone</div>
                                 <div class="col-sm-6"> <input type="text" class="form-control" placeholder="Phone Number"  ng-model="phoneno" name="phoneno" onkeypress="return isNumberKey(event)"/></div>
                  	<div class="col-sm-1">Email</div>
                             
                  	<div class="col-sm-3"><input type="email" class="form-control" placeholder="Email Address" ng-model="email" name="email"  onblur="checkEmail(this.value)"  />
                                <span style="color:red"></div>
 
                  	</div>
                                 <br>
                               <div class="row">
                  	<div class="col-sm-2">Credit Days</div>
                             
                  	<div class="col-sm-6"><input type="number" class="form-control" placeholder="Credit Days" ng-model="creditdays" name="creditdays"  step="1"   onkeypress="return isNumberKey(event)"/>
                                </div>
   
                  	<div class="col-sm-2"> 
                                 
                  	<input type="number" class="form-control" placeholder="Interest(%)"  ng-model="interest" name="interest"  ng-max="100"  prevent-typing-greater step="any" /></div>
<div class="col-sm-2">
<input type="number" class="form-control" placeholder="Discount(%)"  ng-model="disc" name="disc"  ng-max="100"  prevent-typing-greater step="any" />

                  		
                                </div></div>

 <br>
                               <div class="row">
                  	<div class="col-sm-2">Bank</div>
                             
                  	<div class="col-sm-10"><select name="bank" ng-model="bank"  
									   class="form-control"   >
									   <option ng-value="0" ng-selected="true">---Choose your Bank--- </option>
									<option   ng:repeat="facility in testbank" 
									value="{{facility.lid}}"  
									ng-selected="{{facility.lid == name.accgroupid }}"    >
									{{facility.name}}</option>
									</select> 
                                </div></div>


                                <br>







                               <div class="row">
                  	<div class="col-sm-2">A/C Number</div>
                             
                  	<div class="col-sm-10"><input type="number" class="form-control" placeholder="Account Number "  ng-model="accnumber" name="branch"  />
                                </div></div>


                                <br>




     <div class="row">
                  	<div class="col-sm-2">Bank Branch </div>
                                 
                  	<div class="col-sm-6"><input type="text" class="form-control" placeholder="Bank Branch "  ng-model="branch" name="branch"  />
                                </div>

                  	<div class="col-sm-1">IFSC Code</div>
                             
                  	<div class="col-sm-3"><input type="text" class="form-control" placeholder="IFSC Code" ng-model="ifsc" name="ifsc"  style="text-transform: uppercase;" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
           onpaste="return false;"  />

                                </div></div>
                                <br>
   <div class="row">
                  	<div class="col-sm-2">GST No</div>
                             
                  	<div class="col-sm-6"><input type="text" class="form-control" placeholder="GST No" ng-model="gstno" name="gstno" style="text-transform: uppercase;"  />
                                </div>
                  	<div class="col-sm-1">PAN No</div>
                                 
                  	<div class="col-sm-3"><input type="text" class="form-control" placeholder="PAN No"  ng-model="panno" name="panno"  style="text-transform: uppercase;" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
           onpaste="return false;"   />
                                </div></div>
                                 <br>
                  <div class="row">             
   
                  	<div class="col-sm-2">Reg. No</div>
                                 
                  	<div class="col-sm-6"><input type="text" class="form-control" placeholder="Registration No"  ng-model="regno" name="regno"  style="text-transform: uppercase;" />
                                </div>
                           
                             
                                	<div class="col-sm-1"> Remarks </div>
                           <div class="col-sm-3"><textarea class="form-control" id="" ng-model="remarks"  name="remarks" placeholder="Remarks" rows="1" /></textarea></div>
                           

                       </div>
                   </div>
                 
	      	<div class="modal-footer">

                           
	      			<input type="hidden" name="hidden_id" value="{{hidden_id}}" />

	      			<input type="submit" name="submit" id="submit" class="btn btn-info" value="Save" />

	        		<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

	        	</div>

	        </form>
	        <script>
function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if ( charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }



<script type="text/javascript">
$(document).keydown(function(e) {
   if (e.keyCode == 27) {
var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
		
			window.close ();
			}
		}
		});
	
</script>
