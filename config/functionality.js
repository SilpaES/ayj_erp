
// New Customer Add window country chooses loads States List
    function sele_state(val)

    {

      if(val==113)

      {

        document.getElementById("state").disabled=false;

        document.getElementById("state").value=0;

        $("#state option[value='99']").hide();

          document.getElementById("premobileno").value="+91";



      }

      else

      {

        document.getElementById("state").value=99;

        document.getElementById("state").disabled=true;

          $.ajax({

        url: '../config/fetch_mobprefx.php',

        type: 'post',

        data: {val:val},

        success: function(response){
          var obj = JSON.parse(response);
     document.getElementById("premobileno").value=obj[0]['gtxt1'];



      }

      });

      }

    }

  



// $("#taxper").keyup(function(e){

//   match = (/(\d{0,2})[^.]*((?:\.\d{0,4})?)/g).exec(this.value.replace(/[^\d.]/g, ''));

//   this.value = match[1] + match[2];

// });



// F9 pressed in calculator window popup close

    function closecal(){

      var modal = document.getElementById('calModal');

      modal.style.display = "none";

    }



//calculator window tax calculation

    function taxcalculation(){

      var taxamnt = document.getElementById('taxamnt').value;

      var taxper = document.getElementById('taxper').value;

      var taxvalue = (parseFloat(taxamnt) * parseFloat(taxper)) /100 ;

      var intax = parseFloat(taxvalue);

      var exctax = (parseFloat(taxamnt) * 100)/ (100+ parseFloat(taxper));

      if(intax.toFixed(2)==="NaN") intax=0.00;

      if(exctax.toFixed(2)==="NaN") exctax=0.00;

      document.getElementById('intax').innerHTML = intax.toFixed(2);

      document.getElementById('exctax').innerHTML = exctax.toFixed(2);

    }



// calculator window tax percentage calculation

    function percentcalctax(id1,value)

    {



      var num = id1.match(/\d+/g);

      var idx = num[0];





      grossamount = document.getElementById("grossamount"+idx).value;

      taxable = parseFloat(grossamount*value) / 100;



      document.getElementById("taxable"+idx).value= taxable.toFixed(2);





      document.getElementById("ptotal"+idx).value = (parseFloat(taxable)+parseFloat(grossamount)).toFixed(2);

      grandtotalamt();

    }





// In File info Tab - To Upload Full invoice or any Attachment



    function upload_file() {

      var file_data = $('#file_up').prop('files')[0];   

      var form_data = new FormData();                  

      form_data.append('file', file_data);

      filename=document.getElementById("filename").value;  

      form_data.append('filename', filename);

      $.ajax({

            url: 'upload.php', // point to server-side PHP script 

            dataType: 'text',  // what to expect back from the PHP script, if anything

            cache: false,

            contentType: false,

            processData: false,

            data: form_data,                       

            type: 'post',

            success: function(php_script_response){

                var a = document.getElementById('fileview'); //or grab it by tagname etc

                a.href = "uploads/"+php_script_response;

                document.getElementById("filename").value= php_script_response; // display response from the PHP script, if any

              }

            });

    }





//to load index page according to Inv No Chooses

    function getInvId(inv){

        window.location.href = "index.php?id="+inv;

    }



// Reminders popup Function

    function Invpopup(){   

        // When the user clicks the button, open the modal 

        var rmyModal = document.getElementById('rmyModal');



        rmyModal.style.display = "block";



        // When the user clicks on <span> (x), close the modal



      }

        // Get the <span> element that closes the modal

        var rspan = document.getElementsByClassName("rclose")[0];

        rspan.onclick = function() {



          var rmyModal = document.getElementById('rmyModal');

          rmyModal.style.display = "none";

        }



// When the user clicks anywhere outside of the modal, close it

    window.onclick = function(event) {

      var rmyModal = document.getElementById('rmyModal');

      if (event.target == rmyModal) {

        rmyModal.style.display = "none";

      }

    }



// List All saved data Search button presses

      function getsid()

      {

       var ddfrom = document.getElementById('dfrom').value;

       var ddto =  document.getElementById('dto').value;

       var searchby =  document.getElementById('searchby').value;

       var searchby_value= document.getElementById('searchby_value').value;





       $.ajax({

        url: 'invoiceajax.php',

        type: 'post',

        data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},

        success: function(response){ 

      //alert(response);

      $('#result').html(response);



      }

      });



      }



// Item Name Search Button Pressed

       function display(id)

      {
      if(document.getElementById("acid").value=="")
      {
        choose_cust();
        exit();
      }
       var num = id.match(/\d+/g);

       var idx = num[0];



       value = $("#name"+idx).val();



       $.ajax({

        url: '../config/ajaxfile.php',

        type: 'post',

        data: {userid: value , barid: id},

        success: function(response){ 

            // Add response in Modal body

            $('.modal-body').html(response);



            // Display Modal

            $('#myModal').modal('show'); 

            $('#myModal').on('shown.bs.modal', function () {

              $('.live-search2').show();

              $('.product-search').hide();

              $('.live-search1').hide();

              $('#example_filter label').hide();

              $('.live-search2').val(value);

              $('.live-search2').focus();

            })

          }

        });



      }



// function dispcode(id)

// {

// var value = $("#"+id).val();

//   // alert(value);



//    $.ajax({

//     url: 'sendajaxcode.php',

//     type: 'post',

//     data: {userid: value , barid: id},

//     success: function(response){ 

//    //  alert(response);

// var obj = JSON.parse(response);

// //alert("code"+ obj['code'] );

// document.getElementById("inclusive"+obj['barid'] ).value =obj['staxincl'];

// if(typeof(obj['code']) != 'undefined' )

//  {

//  document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

// }

// if(typeof(obj['name']) != 'undefined' )

//  {

//  document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

// }

// if(typeof(obj['srate']) != 'undefined' )

//  {

//  document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

// }

// if(typeof(obj['srate']) != 'undefined' )

//  {

//  document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

// }

// if(typeof(obj['mrp']) != 'undefined' )

//  {

//   document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;

// }

// document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;

// document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;



// grandtotalamt();



// //alert(obj['code']);

// console.log(obj);

// console.log(obj['code']);



//     }



//   });

    

//  }



    function displayrate(e,id)

    {



     var value = $("#"+id).val();



     if(value != '')

     {

      mystring = value.substring(0, 4);



      if(mystring != 9991)

      {

        $.ajax({

          url: '../config/sendajaxfile.php',

          type: 'post',

          data: {userid: value , barid: id},

          success: function(response){ 

                console.log(response);

                var obj = JSON.parse(response);

                if( obj['srate'] < 0 ) 

                {

                  alert("Sales Rate must be specified");



                }

                else

                {

                  if(typeof(obj['code']) != 'undefined' )

                  {

                    document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

                  }

                  else

                  {

                    document.getElementById("code"+obj['barid'] ).value ="" ; 



                  }

                  document.getElementById("disc"+obj['barid'] ).value = 0.00;
                  document.getElementById("discamt"+obj['barid'] ).value = 0.00;




                  if(typeof(obj['name']) != 'undefined' )

                  {

                    document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

                    document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

                  }



                  else

                  {

                    document.getElementById("name"+obj['barid'] ).value ="";  

                    document.getElementById("enqrate"+obj['barid'] ).value ="" ; 



                  }

                  document.getElementById("qty"+obj['barid'] ).value = 1;  





                  document.getElementById("cess1"+obj['barid']).value=0;

                  if(typeof(obj['slastrate']) != 'undefined' )

                  {



                    if( obj['slastrate'] != '0.00'  ) 

                    {

                      if(obj['srate']!=obj['slastrate']){

                        var r=confirm("Old Rate [ " + obj['srate'] + "]  New Rate [" + obj['slastrate'] + " ] \n Sale with oldrate ? Ok");

                        if (r==true)

                        {



                          document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

                          obj['srate']=obj['srate'];

                        }

                        else

                        {

                          document.getElementById("enqrate"+obj['barid'] ).value =obj['slastrate'] ; 

                          obj['srate']=obj['slastrate'];

                        }

                      }

                    }



                  }

                  if(typeof(obj['id']) != 'undefined' )

                  {

                    document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;

                  }



                  if(typeof(obj['mainunit']) != 'undefined' )

                  {

                    document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;

                    document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

                  }

                  else

                  {

                    document.getElementById("unitmode"+obj['barid'] ).value =0 ; 



                  }

                  taxtype =  document.getElementById("taxtype").value

                  if(typeof(obj['barcode']) != 'undefined' )

                  {

                    document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;

                  }

                  else

                  {

                    document.getElementById("barcode"+obj['barid'] ).value ="";

                  }

                  document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;

                  var  srate = obj['srate'];

                  if(obj['staxincl'] == 0)

                  {

                    var devide1 =  parseFloat(obj['taxrate']) + 100;

                //alert(devide1);

                var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;

                var srate1 = parseFloat(srate) - parseFloat(srateamt);

                var srate = srate1 ;

                document.getElementById("enqrate"+obj['barid'] ).value =srate.toFixed(2);



                document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2);

                 document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



              }

              else

              {





                document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

                document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];

                document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 

                document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
                  document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



              }

              if(taxtype == 42)

              {



                document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;

                document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;



                var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);



                var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) ;



                var srate = document.getElementById("amount"+obj['barid'] ).value;

                document.getElementById("grossamount"+obj['barid'] ).value = parseFloat(srate).toFixed(2);

                if(obj['staxincl'] == 0)

                {

                    document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ;

                  var taxamt = parseFloat((document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(igstrate )) / 100 ;

                }

                else{

                 var taxamt=0.00;

               }

               var  taxableamt = parseFloat(taxamt);





               document.getElementById("taxable"+obj['barid'] ).value = parseFloat(taxableamt).toFixed(2);





               var netamt = parseFloat(taxamt) + parseFloat(document.getElementById("grossamount"+obj['barid'] ).value );







               document.getElementById("ptotal"+obj['barid'] ).value =parseFloat(netamt).toFixed(2) ;



             }

             if(taxtype == 43)

             {

              document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;

            }







            findtotal(obj['barid']);











            var ids = parseFloat(obj['barid']) + 1; 



            document.getElementById("barcode"+ids).focus() ;











                  //alert(obj['code']);

                  console.log(obj);

                  console.log(obj['code']);

                }

              }





            });





    }



    else

    {







      var num = id.match(/\d+/g);

      var idx = num[0];



      $.ajax({

        url: '../config/sendajaxfile.php',

        type: 'post',

        data: {userid: value , barid: id},

        success: function(response){









          document.getElementById("barcode"+idx ).value =value ;

          document.getElementById("qty"+idx ).value = 1 ;

          document.getElementById("code"+idx ).value =100 ;

          document.getElementById("name"+idx ).value ="Vegitables & Fruits";  

          document.getElementById("name"+idx ).focus();



          mystring2 = value.substring(4, 10);

                  //  alert(mystring2);

                  var  mystring3 =  mystring2.slice(-2);

                  var  mystring4 =  value.substring(4, 8);

                  // alert(mystring4);

                  if(mystring4.charAt(0) ==  0)

                  {



                    mystring4 = value.substring(5, 8);

                  }

                  var trimmed = mystring4.replace(/\b0+/g, "");

                  mystring1  =trimmed + '.' + mystring3 ;







                  document.getElementById("bcode"+idx ).value =value ;

                  document.getElementById("enqrate"+idx ).value = mystring1;  

                  document.getElementById("unitmode"+idx ).value =16 ;

                  document.getElementById("amount"+idx ).value =mystring1; ; 

                  document.getElementById("grossamount"+idx ).value = mystring1; ;

                  document.getElementById("ptotal"+idx ).value =mystring1; 

                  document.getElementById("taxable"+idx ).value = 0.00 ;



                  document.getElementById("itemid"+idx ).value =100 ;









                  grandtotalamt();





                  var ids = parseFloat(idx) + 1; 



                  document.getElementById("barcode"+ids).focus() ;

                }



              });









    }



    }

    var ids = parseFloat(idx) + 1; 

    document.getElementById("barcode"+ids).focus() ;

    }                         



//Cursor focus to the next row barcode to enter next details of item

    function runScript(id1) {

        //See notes about 'which' and 'key'

        var num = id1.match(/\d+/g);

        var idx = num[0];

        var idx = parseFloat(idx) + 1;

        $("#barcode"+idx).focus();

      }



//Customer name type And key pressess

    $( "#custname" ).on( "keyup", function( event ) {

     var customer = $('#custname').val();

       //When Backspace 

       if(event.which==8)

       {

        document.getElementById("acid").value ="";

        document.getElementById("address").value ="";

        document.getElementById("contactno").value ="";

        document.getElementById("lstat").value ="";

        document.getElementById("gst_no").value ="";

      }

       // When F8 Presses

       if(event.which==119){

        venddisplay();



      }

        //On Enter Pressess

        if(event.which==13){

          if(customer!=''){



           $.ajax({

            url: '../config/venddetails.php',

            type: 'post',

            data: {userid: customer },

            success: function(response){

             var obj = JSON.parse(response); 

             if (obj.length == 0) {

              custmerinsert();

            }

            else

            {

              venddisplay();





            }



          }

        });

         }

       }

     });



//F8 Presses Popup For item list (At barcode And item name)

    function itemkey(searchid){

         //alert();

           // alert(event.which);

           if(event.which==119 || event.which==13)

            {

            display('search'+searchid);

            }

            }

            function new_itemkey(val)

            {

              if(event.which==118)

            {

               $('#crudmodal').modal('show'); 

            }

            }

 //Customer Serach Button press And popup Window           

            function venddisplay()

            {

             var value = $("#custname").val();



             $.ajax({

              url: '../config/vendajaxfile.php',



              type: 'post',



              data: {userid: value },



              success: function(response)

              { 

                              // Add response in Modal body



                              $('.modal-body').html(response);



                              // Display Modal



                              $('#myModal').modal('show'); 



                              $('#myModal').on('shown.bs.modal', function () 

                              {

                                $('#datatablevend_filter label').hide();

                                $('.customer-search').hide();

                                $('.live-search2').hide();

                                $('.live-search1').show();







                                $('.live-search1').val(value);



                                $('.live-search1').focus();

                              })

                            }

                          });

           }



//Works according to search value at popup window search textbox

           function liveSerch(val)

           {

            if(val==1)

            {

             var value = $(".live-search1").val();



             $.ajax({

              url: '../config/vendajaxfile.php',



              type: 'post',



              data: {userid: value },



              success: function(response)

              { 

                $('.modal-body').html(response);

                $('#datatablevend_filter label').hide();

                $('.customer-search').hide();

              }

            });

           }

           else if(val==2)

           {

             var value = $(".live-search2").val();

             // var num = id.match(/\d+/g);

              // var idx = num[0];

              var text_id =$('#barcode').val();

             $.ajax({

              url: '../config/ajaxfile.php',



              type: 'post',



              data: {userid: value, barid : text_id},



              success: function(response)

              { 

                $('.modal-body').html(response);

                $('#example_filter label').hide();

                $('.product-search').hide();

              }

            });

           }

         }



// Customer insert popup window 

         function custmerinsert(){

          var acid = document.getElementById("acid").value;

          if(acid=="")

          {

           var value=document.getElementById("custname").value;

           var r = confirm("Do you want Register new customer?");

           if (r == true) {

            var modal = document.getElementById('osModal');

            modal.style.display = "block";

            if(value)

            {

             document.getElementById("newcustname").value=value;

              document.getElementById("premobileno").value="+91";

           }

           else

           {

            document.getElementById("newcustname").value="";

              document.getElementById("premobileno").value="+91";



          }

          coderep(value);



        }

        if (r == false){

          document.getElementById("custname").value = "CASH SALE";

          document.getElementById("acid").value = 185;

        }

      }

      else

      {

        alert("Customer Already Exist!")

      }



    }





//Add new customer Save button clicks   

    function insertCust(){

      if((document.getElementById("error").innerHTML == '')&&(document.getElementById("error1").innerHTML =='')&&(document.getElementById("error2").innerHTML ==''))

      {

      //  if((document.getElementById("email").value =='')&&(document.getElementById("newmobileno").value ==''))

      // {
      //   alert("Fill Out Name, Email, and MobileNo Compulsory");
      // }
      // else
      // {


    //alert(name);

    $.ajax({

      url: '../config/customer.php',

      type: 'POST',

   // data: {email: name,custname:custname},

   data:$("#testform").serialize(),

    success: function(data){
      console.log(data);
     var modal = document.getElementById('osModal');
     modal.style.display = "none";
     var obj = JSON.parse(data);
     alert("Saved Successfully");
     document.getElementById("custname").value=obj['name'];

     document.getElementById("acid").value=obj['id'];

     document.getElementById("contactno").value=obj['phone'];

    document.getElementById("address").value=obj['address'];
    document.getElementById("gst_no").value=obj['gstno'];
    document.getElementById("lstat").value=obj['state'];
   }

 });
// }
  }

  else{

    alert("Fill values");

  }

}



// When the user clicks on <span> (x), close the modal

    var spans = document.getElementsByClassName("close")[0];

    spans.onclick = function() {

      var modal = document.getElementById('osModal');

      modal.style.display = "none";

      document.getElementById("custname").value = "";

      document.getElementById("acid").value ="";

    }



// When the user clicks anywhere outside of the modal, close it

    window.onclick = function(event) {

      var modal = document.getElementById('osModal');

      if (event.target == modal) {

        modal.style.display = "none";

      }

    }



// When the user clicks close (X) outside of the modal, close it

    function closecust(){

      var modal = document.getElementById('osModal');

      modal.style.display = "none";

      document.getElementById("custname").value = "";

      document.getElementById("acid").value ="";



    }





// On Discount Amount Entered

        function disc_calc(val,idx)

        {

         var ids = idx[idx.length -1];

         var state=document.getElementById("lstat").value;



         amount=document.getElementById("amount"+ids).value;



         var discountpercent = val * 100  /amount ;

         document.getElementById("disc"+ids).value=discountpercent.toFixed(2);





         document.getElementById("amount"+ids).value=amount;



         var tytax=document.getElementById("tytax"+ids).value;

         grsamt = amount - val;

         document.getElementById("grossamount"+ids).value=grsamt.toFixed(2)

         taxable= (grsamt*tytax)/100;

         document.getElementById("taxable"+ids).value=taxable.toFixed(2);

    //alert(taxable);

    if(state!=13 || state=="")

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);

      grandtotalamt();



    }

    else

    {

     $.ajax({



      url: 'cess_val.php',

      type: 'POST',

      data: {val: tytax},



      success: function(data){ 

       document.getElementById("cess"+ids).value=data;



       cess1=(grsamt*data)/100;

       document.getElementById("cess1"+ids).value=cess1.toFixed(2);



       netamt=grsamt+taxable+cess1;



       document.getElementById("ptotal"+ids).value=netamt.toFixed(2);





       grandtotalamt();

     }

    });

    }



    }



//on Qty Entered, rate , or disc% or Type tax Full calculation

    function findtotal(idx) {

      var state=document.getElementById("lstat").value;

      var gst_no=document.getElementById("gst_no").value;

      var amount=0,grsamt=0,taxable=0,netamt=0,cess1=0;
       var num = idx.match(/\d+/g);

       var ids = num[0];
      var qty=document.getElementById("qty"+ids).value;



      var enqrate=document.getElementById("enqrate"+ids).value;





      var disc=document.getElementById("disc"+ids).value;



      amount= qty*enqrate;

      document.getElementById("amount"+ids).value=amount.toFixed(2);

      if(disc!=0)

      {

      //alert(amount); 

      var discountamt = (amount * disc) /100 ;

      

      document.getElementById("discamt"+ids).value=discountamt.toFixed(2);

    }



    var discamt=document.getElementById("discamt"+ids).value;





    var tytax=document.getElementById("tytax"+ids).value;



    grsamt = amount - discamt;

    document.getElementById("grossamount"+ids).value=grsamt.toFixed(2);

// console.log(tytax);

    taxable= (grsamt*tytax)/100;



    document.getElementById("taxable"+ids).value=taxable.toFixed(2);





    if(state!=13 || state=="")

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);





      grandtotalamt();



    }

    else if(state==13 && gst_no!=0)

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);





      grandtotalamt();



    }

    else

    {



     $.ajax({



      url: '../config/cess_val.php',

      type: 'POST',

      data: {val: tytax},



      success: function(data){ 



       //   alert(data);

       document.getElementById("cess"+ids).value=data;





       

       cess1=(grsamt*data)/100;

       document.getElementById("cess1"+ids).value=cess1.toFixed(2);



       netamt=grsamt+taxable+cess1;



       document.getElementById("ptotal"+ids).value=netamt.toFixed(2);





       grandtotalamt();



     }



    });

    }





    }



//Overall Sum-up



    function grandtotalamt()

    {

      var gtot = 0;

      var qtot = 0;

      var atot = 0;

      var grtot = 0 ;

      var discamt = 0;

      var tottax = 0 ;

      var cess=0;



    //alert("testing");

    var names = document.getElementsByName('ptotal[]');

    var grandtotal = document.getElementsByName('ptotal[]');

    for (var i = 0, iLen = names.length; i < iLen; i++) {

       // alert(names[i].value);

       if(names[i].value != '')

       {

        gtot +=  parseFloat(names[i].value) ;

      }



    }



    var names = document.getElementsByName('amount[]');

    for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          atot +=  parseFloat(names[i].value) ;

        }



      }



      var names = document.getElementsByName('grossamount[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          grtot +=  parseFloat(names[i].value) ;

        }    



      }





      var names = document.getElementsByName('discamt[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          discamt +=  parseFloat(names[i].value) ;

        } 

      }





      var names = document.getElementsByName('taxable[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

       if(names[i].value != '')

       {

        tottax +=  parseFloat(names[i].value) ;

      }

    }







    var names1 = document.getElementsByName('qty[]');

    for (var i = 0, iLen = names1.length; i < iLen; i++) {

      if((grandtotal[i].value) != 0 )

      {



        qtot +=  parseFloat(names1[i].value) ;



      }

    }





    var names1 = document.getElementsByName('cess1[]');

    for (var i = 0, iLen = names1.length; i < iLen; i++) {

      if((grandtotal[i].value) != 0 )

      {



        cess +=  parseFloat(names1[i].value) ;



      }

    }



    document.getElementById("cess_1").value = cess.toFixed(2);



    document.getElementById("totaltaxable").value = tottax.toFixed(2);



    document.getElementById("tdamount").value = discamt.toFixed(2);



    document.getElementById("totalamt1").value =atot.toFixed(2);

    var roundnet1 = Math.round(gtot);

    document.getElementById("netamt1").value =gtot.toFixed(2);

    document.getElementById("netamount").value =gtot.toFixed(2);

    $('#label2').text(roundnet1.toFixed(2));

    document.getElementById("grosstotal").value = grtot.toFixed(2);



    document.getElementById("totqty").value =qtot.toFixed(3);

    findtotaldiscountamt();

    addoaamount();

    decreaseamt();

}

    //Add Adtitional Amt 

    function addoaamount()

    {

      var addamt =parseFloat( document.getElementById("oaamount").value) ;

      var totamt = parseFloat(document.getElementById("netamount").value);



      var additionamt = parseFloat(addamt) + parseFloat(totamt) ;



      document.getElementById("netamount").value = additionamt.toFixed(2);



      var roundnet1 = Math.round(additionamt);

      $('#label2').text(roundnet1.toFixed(2));

    }



    //When CAsh Received Enters

    function receivedamt()

    {



      var netamount = parseFloat( document.getElementById("netamount").value) ;



      var recamt = parseFloat( document.getElementById("rcvamt").value) ;



      var balamt = parseFloat(netamount) - parseFloat(recamt) ;



      $('#label1').text(balamt.toFixed(2));

      }







//Decreses Amount

    function decreaseamt()

    {

     var decreaseamt = parseFloat( document.getElementById("odamt").value) ;

     var totamt = parseFloat(document.getElementById("netamount").value);

     var decreaseamt = parseFloat(totamt) - parseFloat(decreaseamt);



     document.getElementById("netamount").value = decreaseamt.toFixed(2);



     var roundnet1 = Math.round(decreaseamt);

     $('#label2').text(roundnet1.toFixed(2));



    }







// Overall Decreased Amt

    function granddecreaseamt(idx)

    { 

     

      var gtot = document.getElementById("grosstotal").value ;

      var damt = document.getElementById("ptotal"+idx).value ;



      if(damt > 0)

      {

        var grossamountval = document.getElementById("grossamount"+idx).value ;

        var gtotalval = document.getElementById("grosstotal").value ;

        var minusgtotalval = parseFloat(gtotalval) - parseFloat(grossamountval);



        document.getElementById("grosstotal").value =minusgtotalval.toFixed(2);



        var amountval = document.getElementById("amount"+idx).value ;

        var totamte =document.getElementById("totalamt1").value ;



        var totamt1 = totamte - amountval;

    //alert(totamt1);

    document.getElementById("totalamt1").value = totamt1.toFixed(2);



    var minusvalue = gtot - damt ;







    var cess = document.getElementById("cess1"+idx).value ;

    var tcess = document.getElementById("cess_1").value ;

    var minuscess = tcess - cess ;



    document.getElementById("cess_1").value=minuscess.toFixed(2);



    var tottax = document.getElementById("totaltaxable").value;

    var curtax = document.getElementById("taxable"+idx).value;

    var ptax = parseFloat(tottax) - parseFloat(curtax);



    document.getElementById("totaltaxable").value = ptax.toFixed(2);

    var neta=document.getElementById("netamount").value - damt; 

    //alert(idx);

    var net1 =document.getElementById("netamt1").value;

    netamt1 = parseFloat(net1) - parseFloat(damt);



    document.getElementById("netamt1").value =  Math.round(netamt1);

    //document.getElementById("netamt1").value = neta.toFixed(2);

    document.getElementById("netamount").value = Math.round(neta);

    //document.getElementById("netamount").value =minusvalue;

    //document.getElementById("totalamt1").value =minusvalue;

    var roundnet1 = Math.round(neta);

    $('#label2').text(roundnet1.toFixed(2));



    /*var roundnet1 = minusvalue.toFixed(2);

    document.getElementById("netamt1").value =  roundnet1.toFixed(2);*/





    var tqty = document.getElementById("totqty").value ;

    var cqty = document.getElementById("qty"+idx).value ;



    var minusqty = tqty - cqty ;

    document.getElementById("totqty").value =minusqty.toFixed(3);



    }



    }



// Total Discout Calculation

//     function findtotaldiscountamt()

//     {
// var discoountamt = parseFloat(document.getElementById("discountper").value);

// if(discoountamt>0)
// {
//   var gross  =parseFloat(document.getElementById("grosstotal").value) ;
//  var tdamount  =parseFloat(document.getElementById("tdamount").value) ;
//  var totaltaxable  =parseFloat(document.getElementById("totaltaxable").value) ;
//   var discoountamt = parseFloat(gross) * parseFloat(discoountamt) / 100 ;
//   document.getElementById("totaldiscountamt").value = discoountamt.toFixed(2);
//   var realamt = parseFloat(gross) - parseFloat(discoountamt);
//   var tax =  (parseFloat(totaltaxable) *  100 ) / parseFloat(gross) ;
//   var realtax = parseFloat(tax) * parseFloat(realamt) / 100 ;
//   document.getElementById("totaltaxable").value = parseFloat(realtax) ;
  
//   var netamt1 = parseFloat(realamt)  + parseFloat(realtax) - parseFloat(tdamount);
  
//   var oaamount = document.getElementById("oaamount").value ;

//       var odamt = document.getElementById("odamt").value ;



//       netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);



//       document.getElementById("netamount").value = netamtfinal.toFixed(2);

//       var roundnet1 = Math.round(netamtfinal);

//       $('#label2').text(roundnet1.toFixed(2));


// }
 
//     }

function findtotaldiscountamt()
{

var netamt  =parseFloat(document.getElementById("netamt1").value) ;
var discoountamt = parseFloat(document.getElementById("discountper").value);

var discoountamt = parseFloat(netamt) * parseFloat(discoountamt) / 100 ;

document.getElementById("totaldiscountamt").value = discoountamt.toFixed(2);
var netamt2 = document.getElementById("netamount").value ;

var netamt1 = parseFloat(netamt) - parseFloat(discoountamt) ;

var oaamount = document.getElementById("oaamount").value ;
var odamt = document.getElementById("odamt").value ;

netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

document.getElementById("netamount").value = Math.round(netamtfinal);
var roundnet1 = Math.round(netamtfinal);
$('#label2').text(roundnet1.toFixed(2));

//addoaamount();
}

// Total Discout % Calculation   

 // function findtotaldiscountpercent()

 //    {

 // var gross  =parseFloat(document.getElementById("grosstotal").value) ;
 // var tdamount  =parseFloat(document.getElementById("tdamount").value) ;
 // var totaltaxable  =parseFloat(document.getElementById("totaltaxable").value) ;

 //      var netamt  = parseFloat(document.getElementById("netamt1").value) ;

 //      var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

 //      var pamount = parseFloat(discountamt) * 100 / gross ;

      



 //      document.getElementById("discountper").value = pamount.toFixed(2);



 //      var netamt2 = document.getElementById("netamount").value ;



 //      var netamt1 = parseFloat(netamt) - parseFloat(discountamt) - parseFloat(tdamount) + parseFloat(totaltaxable) ;;

 //      var oaamount = document.getElementById("oaamount").value ;

 //      var odamt = document.getElementById("odamt").value ;



 //      netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);



 //      document.getElementById("netamount").value = netamtfinal.toFixed(2);

 //      var roundnet1 = Math.round(netamtfinal);

 //      $('#label2').text(roundnet1.toFixed(2));





 //    }

function findtotaldiscountpercent()
{
var netamt  = parseFloat(document.getElementById("netamt1").value) ;
var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;
var pamount = parseFloat(discountamt) * 100 / netamt ;
discountper = document.getElementById("discountper").value;

document.getElementById("discountper").value = pamount.toFixed(2);

var netamt2 = document.getElementById("netamount").value ;

var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;
var oaamount = document.getElementById("oaamount").value ;
var odamt = document.getElementById("odamt").value ;

netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

document.getElementById("netamount").value = Math.round(netamtfinal);
var roundnet1 = Math.round(netamtfinal);
$('#label2').text(roundnet1.toFixed(2));


}

// keycode for F9 function

document.onkeydown = function(e) {

  if (e.keyCode === 120) {

    var modal = document.getElementById('calModal');

    modal.style.display = "block";

  }



// keycode for F5 function

    if (e.keyCode === 116) {

      var r = confirm("Are you want to refresh?");

      if (r == true) {

        return true;

      }

      else{

       return false;

     }

    }



    };





$(document).on('keyup', 'input', function(e) {

  

 if(e.keyCode == 13 && e.target.type !== 'submit') {

   var inputs =   $(e.target).parents("form").eq(0).find(":input:visible"),

   idx = inputs.index(e.target);

       if (idx == inputs.length - 1) {

          inputs[0].select()

       } else {

          inputs[idx + 1].focus();

        //inputs[idx + 1].select();
          if (inputs[idx + 1]) {
          inputs[idx + 1].select?.(); // optional chaining
          }

       }

 }

});



//Item Popup Click Event

    $(document).on('click', '#example', function(){ 

     var barid = document.getElementById("barcode").value;

     //console.log(barid);  

     var num = barid.match(/\d+/g);

     var idx = num[0];

     var qty  = 1 ;



     var tbl = document.getElementById("example");

           

            for (var i = 0; i < tbl.rows.length; i++) {

             tbl.rows[i].onclick = function () { 



               var person = this.innerHTML;

               var rex = /(<([^>]+)>)/ig;

               var rex1 = person.replace(rex , " ");



               str = rex1.replace(/\s{2,}/g,' ');

               string = str .split(" ");

               $.ajax({

                url: '../config/searchcode.php',

                type: 'post',

                data: {userid: string[1] , barid: idx},

                success: function(response){ 
                  var obj = JSON.parse(response);
    document.getElementById("qty"+obj['barid'] ).value =1;
document.getElementById("cess1"+obj['barid']).value = 0.00;
    document.getElementById("disc"+obj['barid']).value = 0.00;
    document.getElementById("discamt"+obj['barid']).value = 0.00;
    if( obj['srate'] < 0 ) 

    {
      //console.log( obj['srate']);

      alert("Sales Rate must be specified");



    }

    else

    {
      //console.log("yes");

      if(typeof(obj['code']) != 'undefined' )

      {

       document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

     }

     if(typeof(obj['name']) != 'undefined' )

     {

       document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

     }

     if(typeof(obj['srate']) != 'undefined' )

     {

       document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

     }

    //alert(obj['mainunit']);

    if(typeof(obj['mainunit']) != 'undefined' )

    {

     document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;

     document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

    }

    document.getElementById("cess1"+obj['barid'] ).value =0.00 ;



    taxtype =  document.getElementById("taxtype").value;

    if(typeof(obj['barcode']) != 'undefined' )

    {

      document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;

    }



    if(typeof(obj['id']) != 'undefined' )

    {

     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;

    }



    document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;

    var  srate = obj['srate'];





    if(obj['staxincl'] == 0)

    {

      var devide1 =  parseFloat(obj['taxrate']) + 100;

      var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;

      var srate1 = parseFloat(srate) - parseFloat(srateamt);

      document.getElementById("enqrate"+obj['barid'] ).value =srate1.toFixed(2);

      document.getElementById("amount"+obj['barid'] ).value = srate1.toFixed(2); 

      document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



    }

    else

    {



      document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

      document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];

      document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 

      document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
       document.getElementById("tytax"+obj['barid'] ).value =0; 
    }
    if(taxtype == 42)

    {



      document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;

      document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

      var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);

      var srate = document.getElementById("amount"+obj['barid'] ).value; 

      document.getElementById("grossamount"+obj['barid'] ).value = parseFloat(srate).toFixed(2); 

      var grossamt = document.getElementById("grossamount"+obj['barid'] ).value;

      if(obj['staxincl'] == 0)

      {

         document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 

        var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;

      }

      else{
       
        var taxamt =0.00;

      }

      document.getElementById("taxable"+obj['barid'] ).value = taxamt.toFixed(2) ;

      var netamt =  parseFloat(document.getElementById("grossamount"+obj['barid'] ).value) + parseFloat(document.getElementById("taxable"+obj['barid'] ).value);

      document.getElementById("ptotal"+obj['barid'] ).value =netamt.toFixed(2) ;

    }

    if(taxtype == 43)

    {

      document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;

    }



    document.getElementById("qty"+obj['barid'] ).focus() ;

    findtotal(obj['barid']);



    $('#myModal').modal('hide'); 



    //alert(obj['code']);

    // console.log(obj);

    // console.log(obj['code']);

    }

    } 

    });

             };



           }



         });

//Customer Popup Click Event

    $(document).on('click', '#datatablevend', function(){ 

      //alert();



     var tbl = document.getElementById("datatablevend");



     for (var i = 0; i < tbl.rows.length; i++) {

       tbl.rows[i].onclick = function () { 



         var person = this.innerHTML;

         var rex = /(<([^>]+)>)/ig;

         var rex1 = person.replace(rex , " ");



         str = rex1.replace(/\s{2,}/g,' ');

         string = str .split(" ");

         $.ajax({

          url: '../config/venddisplayfile.php',

          type: 'post',

          data: {userid: string[1] },

          success: function(response){ 
      var obj = JSON.parse(response);

    //alert("name"+ obj['name'] );

    document.getElementById("acid").value = obj['id'] ;

    if(typeof(obj['name']) != 'undefined' )

    {

     document.getElementById("custname").value = obj['name'] ;

    }



    if(typeof(obj['address']) != 'undefined' )

    {

     document.getElementById("address").value = obj['address'] ;

    }



    if(typeof(obj['mobileno']) != 'undefined' )

    {

     document.getElementById("contactno").value = obj['mobileno'] ;

    }
    if(typeof(obj['lstate']) != 'undefined' )

    {

      //alert(obj['lstate'] );

      document.getElementById("lstat").value = obj['lstate'] ;

    }

    if(typeof(obj['gst_no']) != 'undefined' )

    {

     document.getElementById("gst_no").value = obj['gst_no'] ;

     if(obj['lstate']==13 && obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

       document.getElementById("taxtype"). selectedIndex = "4";

     }

     else if(obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

     }

     else

     {

      document.getElementById("gst_no_label").style.display = "block";

      document.getElementById("gst_no").style.display = "block";

      document.getElementById("taxtype"). selectedIndex = "0";

    }

    }

    }

    });





    $('#myModal').modal('hide'); 





       };



     }



    });





//GEt Date picker today date by default displays

     $(document).ready( function() {
          var now = new Date();

          var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();

       $('#datePicker').val(today);

     })





//F2 save and F3 print Applies

      $(document).on('keyup', function(e) {

        //alert( e.keyCode) ;

        if(e.keyCode==115){

          var id=document.getElementById("invoiceno").value;

          net = document.getElementById("netamt1").value;

          if(net!=0){

            saveinv();

          }

          else{

            alert("Item details must be specified!");

          }

        }

        if(e.keyCode==113){

          var id=document.getElementById("invoiceno").value;

          net = document.getElementById("netamt1").value;

          if(net!=0){

           saveinvs();

         }

         else{

          alert("Item details must be specified!");

        }

      }

    });





 //id Print button pressss     

      $(document).on('click', '#print', function(){ 

    

      net = document.getElementById("netamt1").value;
    acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else
    {
     // if(net!=0){



       saveinv();

       

      //}

      //else{

        //alert("Item details must be specified!");

      //}
    }



      });



// id save buttn pressess
$(document).on('click', '#save', function(){ 



    net = document.getElementById("netamt1").value;
    var acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else

    {
    // if(net!=0){



     saveinvs();

     

   // }

    //else{

     // alert("Item details must be specified!");

   // }
}


    });



 $(function() {

  var currentYear = (new Date).getFullYear();

  var currentMonth = (new Date).getMonth();

  var currentDay = (new Date).getDate();

  

$('#country option[value="113"]').attr("selected",true); 

$('#state option[value="13"]').attr("selected",true); 

document.getElementById("state").disabled=false;

$("#state option[value='99']").hide();



  $("#dfrom").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });

  $("#dto").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });



  $("#currentdate").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });





});


function dispcust(custname)
{
    var custname=document.getElementById("custname").value;//alert(custname);
    if(custname!=''){
   
   $.ajax({
    url: '../config/venddetails.php',
    type: 'post',
    data: {userid: custname },
    success: function(response){
     var obj = JSON.parse(response); 
if (obj.length == 0) {
custmerinsert();
}
else
{
venddisplay();


}

    }
  });
  
}
}


//only numbers types

    function isNumberKey(evt)

    {

      var charCode = (evt.which) ? evt.which : evt.keyCode;

      if ( charCode > 31 

        && (charCode < 48 || charCode > 57))

       return false;



     return true;

    }





//danger close button closes

function removeinv(id,inv){

  var r = confirm("Are you sure want to delete this Inv.No."+inv);

  if (r == true) {

   $.ajax({

    url: 'removeinv.php',

    type: 'post',

    data: {id: id},

    success: function(response){ 

      if(response==1){

        alert("Record Deleted Successfully");

        getsid();

      }





    }

  });

 }

 else{

           // alert("Record Not Deleted!");
         }
       }
       //
       function choose_cust()
       {
        if(document.getElementById("acid").value=="")
        {
          alert("Choose Customer First");
          $("#custname").focus();
        }
       }
       $("#custname").focus();

//name wise code fotr ledger
function coderep(value){

  var str = value;

      var matches = str.match(/\b(\w)/g); // ['J','S','O','N']

      var acronym = matches.join(''); // JSON

      

      if(acronym.length==1)

      {

        acronym=acronym+'000';

      }

      else if(acronym.length==2)

      {

        acronym=acronym+'00';

      }

      else if(acronym.length==3)

      {

        acronym = acronym+'0';

      }

      else if(acronym.length>3)

      {

        acronym=acronym+'';

      }

      $.ajax({

        url: '../ledger/fetchcode.php',

        type: 'GET',

        success: function(response){ 

          codefetch = (acronym+response).replace(/\s/g,'');

          document.getElementById("newcode").value=codefetch;



        }

      });   

      

    }







    function phonenumber(inputtxt,id)

    {

      var val = inputtxt;

      if (/^\d{10}$/.test(val)) {

       if(id=='phoneno'){

        document.getElementById("error2").innerHTML ="";

      }

      if(id=='newmobileno')

      {

        document.getElementById("error").innerHTML ="";

      }

    } else {

      if(id=='newmobileno'){

        document.getElementById("error").innerHTML = "* Invalid Mobile Number!";

      }

      else{

        document.getElementById("error2").innerHTML = "* Invalid Phone Number!";

      }

      document.getElementById("#"+id).focus();

      return false;

    }

  }





  function validateEmail(emailField,id){

    var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;



    if (reg.test(emailField) == false) 

    {

      document.getElementById("error1").innerHTML = "* Invalid Email!";

      document.getElementById("#"+id).focus();

      return false;

    }

    else{

      document.getElementById("error1").innerHTML ="";

    }

    return true;



  }





// validate ledger name

    function validate_name(name)

    {
      $('#display_checkname').hide();
      

       $.ajax({

        url: '../config/validate_name.php',

        type: 'post',

        data: {name:name},

        success: function(response){ 
          //alert(response);

      if(response==0)

      {

         $('#display_checkname').hide();

      

    }

     if(response==1)

      {

      $('#display_checkname').show();

      document.getElementById("newcustname").focus();
      document.getElementById("submit").style.disabled="true";
      

     }

      }

      });

    
}


//Esc Button 

      $(document).keydown(function(e) {

       if (e.keyCode ==27) {

        var ok = confirm("Exit from Current Tab ?");

        if(ok==true)

        {

         window.history.back(-1);

       }

     }

    });

  



  function getOtax(type){

    // alert(type);

  if(type=='oa'){

    var id=document.getElementById("oataxtype").value;

    var value=document.getElementById("oaamount").value;

    if(document.getElementById("preoa").value==0.00){

      document.getElementById("preoa").value = parseFloat(value);

      var prevalue=document.getElementById("preoa").value;

    }

    else{

      var prevalue = parseFloat(document.getElementById("preoa").value);

      document.getElementById("preoa").value = parseFloat(value);

      

    }

  }

  if(type=='od'){

    var id=document.getElementById("odtaxtype").value;

    var value=document.getElementById("odamt").value;

    if(document.getElementById("preod").value == 0.00){

      document.getElementById("preod").value = parseFloat(value);

      var prevalue=document.getElementById("preod").value;

    }

    else{

      var prevalue = parseFloat(document.getElementById("preod").value);

      document.getElementById("preod").value = parseFloat(value);

    }

  }

 // alert(value);

  if(value>0){

    $.ajax({

      url: '../config/getTaxrate.php',

      type: 'POST',

      data: {id: id , value: value, type: type, prevalue : value},

      success: function(response){ 

       console.log(response);

       if(type=='oa'){

          document.getElementById("oaamount").value=parseFloat(response);

          var netamt  = parseFloat(document.getElementById("netamt1").value) ;

          var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

          var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;

          var oaamount =  response;

          var odamt = document.getElementById("odamt").value ;

          netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

          document.getElementById("netamount").value = Math.round(netamtfinal);

          var roundnet1 = Math.round(netamtfinal);

          $('#label2').text(roundnet1.toFixed(2));

        }

        if(type=='od'){

          document.getElementById("odamt").value=response;

          document.getElementById("odamt").value=response;

          var netamt  = parseFloat(document.getElementById("netamt1").value) ;

          var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

          var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;

          var oaamount = document.getElementById("oaamount").value ;

          var odamt = response ;

          netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

          document.getElementById("netamount").value = Math.round(netamtfinal);

          var roundnet1 = Math.round(netamtfinal);

          $('#label2').text(roundnet1.toFixed(2));

        }

        

      }

    });

  }

  else{

    grandtotalamt();

  }

}



function getUnit(value,id1){

  var num = id1.match(/\d+/g);

  var idx = num[0];

  document.getElementById("mainunit"+idx).value=value;

}

function findtax(value,id1){

  var r = confirm("update rate?");

  if(r==true){

    update=1;

  }

  if(r==false){

    update=0;

  }

  var num = id1.match(/\d+/g);

  var idx = num[0];

  var itid=document.getElementById("itemid"+idx).value;

  $.ajax({

    url: '../config/getTaxrate.php',

    type: 'POST',

    data: {id: idx , value: value, itid: itid, update: update },

    success: function(response){ //alert(response);

      document.getElementById("enqrate"+idx).value=response;

     // findtotal(value,id1,'0');

    }

  });

}

// When Quotation chooses Page Reloads

function Quotation(qtnno){

    if(qtnno!=''){

        window.location.href="index.php?id="+qtnno;

    }

    else{

        window.location.href="index.php";

    }

}



//Item Add popup When Category Chooses

 function catgencode(){

    var catid=document.getElementById("catid").value;

    var code=document.getElementById("code").value;

     $.ajax({

    url: '../Item/editItem/catgencode.php',

    type: 'GET',

    data: {catid: catid},

    success: function(response){ 
    response = response.replace(/\s+/g, '');
    document.getElementById("code").value= response;

    document.getElementById("barcode").value= response;

    }

  }); 

  }



  //Change When Tax Type Choooses in popup (new Item)

function change()

  {

var tax=document.getElementById('tax').value;
if(tax==127)
{
document.getElementById("igstper").disabled = false;
     document.getElementById("igstper").value= 0;

     document.getElementById("cgstper").value= 0;

     document.getElementById("sgstper").value= 0;
     document.getElementById("cess").value= 0;
}
else
{
document.getElementById("igstper").disabled = true;

$.ajax({

    url: '../Item/editItem/fetch_data_taxtypes.php',

    type: 'GET',

    data: {id: tax},

    success: function(response){ 
    var obj = JSON.parse(response); 
    console.log(obj);

     document.getElementById("igstper").value= obj[0];
     document.getElementById("cgstper").value= obj[3];
     document.getElementById("sgstper").value= obj[2];
      document.getElementById("cess").value= obj[1];

    }

  });
}

  }

  //Add new Item Save button clicks   

    function insert_New_Item(){

    $.ajax({

      url: '../config/insert_New_Item.php',

      type: 'POST',

 

   data:$("#testform_item").serialize(),

    success: function(data){ 

     var modal = document.getElementById('crudmodal');

     modal.style.display = "none";
     console.log(data);
     alert(data);

   }

 });

}


function hello() {

  $('#crudmodal').modal('show');
  
}

//Add Remarks below item name onclick popup
function addd_descrpt(id1)
{
      var num = id1.match(/\d+/g);
      var idx = num[0];
      $('#descrpt_Modal').modal('show');
      document.getElementById("pos").value = idx;
      document.getElementById("detail").value = document.getElementById("lnotes"+idx).value;
    

}

//Save description

function save_descrpt()
{

  var input_str; //store input
  var text_input; //store input after beging trim()med
  var output_html=""; //store output
  var counter;
 var pos = document.getElementById("pos").value;
 var input_str = document.getElementById("detail").value;
  text_input=input_str.trim(); //trim() input
  if(text_input.length > 0){
    output_html+="<p>"; //begin by creating paragraph
    for(counter=0; counter < text_input.length; counter++){
      switch (text_input[counter]){
        case '\n':
          if (text_input[counter+1]==='\n'){
            output_html+="</p>\n<p>";
            counter++;
          }
          else output_html+="<br>";     
          break;
        
        case ' ':
          if(text_input[counter-1] != ' ' && text_input[counter-1] != '\t')
            output_html+=" ";                           
          break;
          
        case '\t':
          if(text_input[counter-1] != '\t')
            output_html+=" ";
          break;
        
        case '&':
          output_html+="&amp;";
          break;
        
        case '"':
          output_html+="&quot;";
          break;
        
        case '>':
          output_html+="&gt;";
          break;
        
        case '<':
          output_html+="&lt;";
          break;        
        
        default:
          output_html+=text_input[counter];
          
      }
          
    }
    output_html+="</p>"; //finally close paragraph
  }

 document.getElementById("lnotes"+pos).value = output_html;
$('#descrpt_Modal').modal('hide');
}




