
var base_url = $('#base').data('base');

// Enqiry
$('form#enquiry_form').submit(function(e){
    e.preventDefault();
    var form = $(this);
var missing = 0;
 $(this).find('.required').each(function(){
  if ($(this).val().length <1 || $(this).val()=='') {
    $(this).addClass('nofillout');
    missing++;
  
  }
  });

  $('.nofillout').each(function(){
    if ($(this).val().length >1) {
      $(this).removeClass('nofillout');
    }
  });

  if (missing >=1) {
     toastr.error('Please Fill All Required Field');
    return false;
  }

    $.ajax({
        url:base_url+'send_enquiry',
        type:"POST",
        data:form.serialize(),
        beforeSend:function(){
            $('#btn_enq').html('submitting..');
        },
        success:function(data){

        var obj = JSON.parse(data);
        if(obj.status==1){
            toastr.success(obj.msg);
            $('form#enquiry_form')[0].reset();
            $('#btn_enq').html('Sent');
        }else{
          $('#btn_enq').html('Submit');
            var set_v = '';
            if(obj.email){
                set_v = obj.email;
            }
             if(obj.name){
                set_v = obj.name;
            }
            if(obj.phone){
                set_v = obj.phone;
            }
             if(obj.msg){
                set_v = obj.msg;
            }
            
            toastr.error(set_v);
           }
           
        }
    });
})


//////////


// Career form

$('form#career_form').submit(function(e){
    e.preventDefault();
   var formData = new FormData(this);
var missing = 0;
 $(this).find('.required').each(function(){
  if ($(this).val().length <1 || $(this).val()=='') {
    $(this).addClass('nofillout');
    missing++;
  
  }
  });

  $('.nofillout').each(function(){
    if ($(this).val().length >1) {
      $(this).removeClass('nofillout');
    }
  });

  if (missing >=1) {
     toastr.error('Please Fill All Required Field');
    return false;
  }

    $.ajax({
        url:base_url+'save_career_enquiry',
        type:"POST",
         data:formData,
        cache:false,
        contentType: false,
        processData: false,
        beforeSend:function(){
            $('#btn_enq').html('submitting..');
        },
        success:function(data){

        var obj = JSON.parse(data);
        if(obj.status==1){
            toastr.success(obj.msg);
            $('form#career_form')[0].reset();
            $('#btn_enq').html('Sent');
    
            
        }else{
          $('#btn_enq').html('Submit');
            var set_v = '';
            if(obj.email){
                set_v = obj.email;
            }
             if(obj.firstName){
                set_v = obj.firstName;
            }
            if(obj.phone){
                set_v = obj.phone;
            }
              if(obj.resume){
                set_v = obj.resume;
            }
            
             if(obj.designation){
                set_v = obj.designation;
            }
             if(obj.msg){
                set_v = obj.msg;
            }
            
            toastr.error(set_v);
           }
           
        }
    });
})



// Reviews
$('form#review_form').submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    
    var missing = 0;
     $(this).find('.required').each(function(){
      if ($(this).val().length <1 || $(this).val()=='') {
        $(this).addClass('nofillout');
        missing++;
      
      }
      });
    
      $('.nofillout').each(function(){
        if ($(this).val().length >1) {
          $(this).removeClass('nofillout');
        }
      });
    
      if (missing >=1) {
         toastr.error('Please Fill All Required Field');
        return false;
      }
    
    
    $.ajax({
        url:base_url+'send_review',
        type:"POST",
         data:formData,
         cache:false,
         contentType: false,
         processData: false,
  
        beforeSend:function(){
            $('#reviewbtn').html('submitting..');
        },
        success:function(data){
            var obj = JSON.parse(data);
            if (obj.status==1) {
                $('form#review_form')[0].reset();
                 $('#reviewbtn').html('Add A Review');
                toastr.success(obj.msg);
                $('.close').click();
            }else{
                 toastr.error(obj.msg);
                if(obj.redirect){
                    setInterval(function(){window.location.href=obj.redirect;},2000);
                }
               
            }
        }
    });
})


////////////////////
// WISHLIST

function add_to_wishlist(id){
if (id) {
 
   $.ajax({
    url:base_url+'add_wishlist',
    type:"POST",
    data:{p_id:id},
    success:function(data){
        var obj = JSON.parse(data);
        if (obj.status==1) {
            toastr.success(obj.msg);
            $('.wishlist_count').html(obj.wishlist);
        }else{
           
            toastr.error(obj.msg);
             if(obj.redirect){
                window.location.href= obj.redirect;
            }
        }
    }
   }); 
}
}


function remove_wishlist(id){
if (id) {
   $.ajax({
    url:base_url+'remove_wishlist',
    type:"POST",
    data:{p_id:id},
    success:function(data){
        var obj = JSON.parse(data);
        if (obj.status==1) {
            $('#wish'+id).remove();
            toastr.success(obj.msg);
            $('.wishlist_count').html(obj.wishlist);
        }else{
            toastr.error(obj.msg);
        }
    }
   }); 
}
}





// subscribe

$('form#subscribe').submit(function(e){
    var form = $(this);
    e.preventDefault();
    $.ajax({
      url:base_url+'subscribe',
      type:"POST",
      data:form.serialize(),
      success:function(data){
        var obj = JSON.parse(data);
        if (obj.status==1) {
          $('form#subscribe')[0].reset();
          $('#newsletter-form').modal('hide');
          toastr.success(obj.msg);
        }else{
          toastr.error(obj.msg);
        }
      }
    });
  });
  
  
  



//////////////

// Search
// function search(){
// var keyword = $('#search_top').val();

//   if (keyword.length > 1) {
//     $.ajax({
//       url:base_url+'search_result', 
//       type:"POST",
//       data:{keyword:keyword},
//       success:function(data){
//          if(data){
//             $('#search_result').html(data);
//         }else{
//           $('#search_result').html('');  
//         }        
//       }
//     });
//   }else{
//     $('#search_result').html('');    
//   }
  
// }

   $('#keyword').on('keyup',function(){
        let keyword = $(this).val();
        $.ajax({
            url:base_url+'search_result',
            type:"POST",
            data:{keyword:keyword},
            success:function(res){
           
                let obj = JSON.parse(res)
                if(obj.status==1){
                    $('#searchResult').html(obj.data);
                }else{
                    $('#searchResult').html('');
                    
                }
            }
        })
    })




// general validation

$(".isnumber").on("keypress keyup blur",function (event) {    
$(this).val($(this).val().replace(/[^\d].+/, ""));
if ((event.which < 48 || event.which > 57)) {
    event.preventDefault();
    return false;
}
});  


$('.txtOnly').keypress(function (e) {
      var regex = new RegExp("^[a-zA-Z ]+$");
      var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
      if (regex.test(str)) {
        return true;
      }
      else
      {
      e.preventDefault();
      return false;
      }
    });
    
$('.address').keypress(function (e) {
      var regex = new RegExp("^[a-zA-Z0-9-/, ]+$");
      var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
      if (regex.test(str)) {
        return true;
      }
      else
      {
      e.preventDefault();
      return false;
      }
    });    
    
    
 $('.copypeste').on("cut copy paste",function(e) {
      e.preventDefault();
   });
   
//  end validation
