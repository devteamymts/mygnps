var base_url = $('#base').data('base');

$(document).on('change','.data_filter',function(){
    let sort_order = $(this).val();
    let sub_cate = $(this).data('id');
     let country = $('#country').val();
    let continent = $('#continent').val();
    if(sort_order && sub_cate){
        $.ajax({
            url:base_url+'data-filter',
            type:"POST",
            data:{sort_order:sort_order,sub_cate:sub_cate,continent:continent,country:country},
            beforeSend:function(){
                $('#filtter_data_append_'+sub_cate).html('<span style="margin:0 auto"><i class="fa fa-spinner fa-spin" ></i> Processing...</span>');
            },
            success:function(response){
                if(response){
                 $('#filtter_data_append_'+sub_cate).html(response);
                }
            } 
        });

    }
})

$(document).on('click',"#subscribe_btn",function(){
    let email = $("#subscribe_email").val();
    var base = $('#base').data('base');
    if(email)
    {
       
        $.ajax({
        url:    base+'email-subscribe',
        method:   "POST",
        data:   {email:email},
        success:function(res){
            
             var obj = JSON.parse(res);
            $("#subscribe_form")[0].reset();
           if(obj.status == 1)
           {
                toastr.success('Email address register successfully');
               
           }else{
                var set_v = '';
            if(obj.email){
                set_v = obj.email;
            }
            if(obj.msg){
                set_v = obj.msg;
            }
              toastr.error(set_v);
           }
        }
    });
        
    
        
    }else{
        toastr.error('Please enter email address');
    }
})

////////// searching

$(document).on('keyup',"#search",function(){
    let search = $(this).val();
    var base = $('#base').data('base');
    if(search && search.length >= 3)
    {
       
        $.ajax({
        url:    base+'searchData',
        method:   "POST",
        data:   {search:search},
        success:function(res){
           if(res)
           {
                $('#searchingData').removeClass('d-none');
                $('#searchingData').html(res);
               
           }else{
              $('#searchingData').addClass('d-none');
           }
        }
    });
        
    
        
    }else{
        $('#searchingData').addClass('d-none');
    }
})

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
            $('#btn_enq').html('Submitting...<i class="fas fa-sync fa-spin"></i>');
        },
        success:function(data){
  
        var obj = JSON.parse(data);
        if(obj.status==1){
            toastr.success(obj.msg);
            $('form#career_form')[0].reset();
            $('#btn_enq').html('Sent');
            window.location.reload()
            // setInterval(function(){},200);
            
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
            
             if(obj.company){
                set_v = obj.company;
            }
             if(obj.msg){
                set_v = obj.msg;
            }
              if(obj.resume){
                set_v = obj.resume;
            }
            
            toastr.error(set_v);
           }
           
        }
    });
  })
  
  
  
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
        url:base_url+'contact_send_enquiry',
        type:"POST",
        data:form.serialize(),
        beforeSend:function(){
            $('#btn_enq').html('submitting..');
        },
        success:function(data){
            console.log(data);

        var obj = JSON.parse(data);
        if(obj.status==1){
            toastr.success(obj.msg);
            $('form#enquiry_form')[0].reset();
            $('#btn_enq').html('Sent');
        }else{
          $('#btn_enq').html('Submit');
            var set_v = '';
            if(obj.mother_mobile_no){
                set_v = obj.mother_mobile_no;
            }
            if(obj.father_mobile_no){
                set_v = obj.father_mobile_no;
            }
            if(obj.first_name){
                set_v = obj.first_name;
            }
            if(obj.last_name){
                set_v = obj.last_name;
            }
            if(obj.gender){ 
                set_v = obj.gender;
            } 
            if(obj.father_salutation){ 
                set_v = obj.father_salutation;
            } 
            if(obj.mother_salutation){ 
                set_v = obj.mother_salutation;
            } 
            if(obj.msg){
                set_v = obj.msg; 
            }                   
            toastr.error(set_v);
           }
        }  
        
    });
})


      // Enqiry
    $('form#join_our_enquiry').submit(function(e){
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
            url:base_url+'save-join-our-enquiry',
            type:"POST",
            data:form.serialize(),
            beforeSend:function(){
                $('#btn_enq').html('submitting..');
            },
            success:function(data){
    
            var obj = JSON.parse(data);
            if(obj.status==1){
                toastr.success(obj.msg);
                $('form#join_our_enquiry')[0].reset();
                $('#btn_enq').html('Sent');
            }else{
              $('#btn_enq').html('Submit');
                var set_v = '';
                
                if(obj.email){
                    set_v = obj.email;
                }
                if(obj.fname){
                    set_v = obj.fname;
                }
                if(obj.lname){
                    set_v = obj.lname;
                }
                if(obj.number){
                    set_v = obj.number;
                }
                if(obj.message){
                    set_v = obj.message;
                }
                
                toastr.error(set_v);
               }
               
            }
        });
    })


$(document).on('change',"#department",function(){
    let department = $(this).val();
    let location = $('#location').val();
    $.ajax({
        url:base_url+'filter_job_data',
        type:"POST",
        data:{department:department,location:location},
        beforeSend:function(){
            $('#accordionExample').html('<i class="fas fa-sync fa-spin"></i>porcessing...');
        },
        success:function(res)
        {
            $('#accordionExample').html(res);
            
        }
    })
    
})
$(document).on('change',"#location",function(){
    let department = $('#department').val();
    let location = $(this).val();
    $.ajax({
        url:base_url+'filter_job_data',
        type:"POST",
        data:{department:department,location:location},
        beforeSend:function(){
            $('#accordionExample').html('<i class="fas fa-sync fa-spin"></i>porcessing...');
        },
        success:function(res)
        {
            $('#accordionExample').html(res);
            
        }
    })
    
})

$(document).on('change','#continent',function(){
  let continent = $(this).val();
   let sub_cate = $('#country').closest('.row').find('.active .data_filter').data('id');
    if(continent)
    {
      $.ajax({
        url:base_url+"getCountry",
        method:"POST",
        data :{continent:continent},
        success:function(res)
        {
          if(res)
          {
            $('#country').html(res);
          }
          
        }
      })
    }else{
         $('#country').html('');
        
   
        $.ajax({
            url:base_url+'data-filter',
            type:"POST",
            data:{sub_cate:sub_cate},
            beforeSend:function(){
                $('#filtter_data_append_'+sub_cate).html('<span style="margin:0 auto"><i class="fa fa-spinner fa-spin" ></i> Processing...</span>');
            },
            success:function(response){
                if(response){
                 $('#filtter_data_append_'+sub_cate).html(response);
                }
            } 
        });
    }
})

$(document).on('change','#country',function(){
    let country = $(this).val();
    let continent = $('#continent').val();
    let sub_cate = $(this).closest('.row').find('.active .data_filter').data('id');
   
    
        $.ajax({
            url:base_url+'data-filter',
            type:"POST",
            data:{country:country,continent:continent,sub_cate:sub_cate},
            beforeSend:function(){
                $('#filtter_data_append_'+sub_cate).html('<span style="margin:0 auto"><i class="fa fa-spinner fa-spin" ></i> Processing...</span>');
            },
            success:function(response){
                if(response){
                 $('#filtter_data_append_'+sub_cate).html(response);
                }
            } 
        });

    
})
