$("._form").submit(function(e){

    e.preventDefault();

    // var _token = $('meta[name="csrf-token"]').attr('content');

    var name = $("._name").val();
    var email = $("._email").val();
    var phone = $("._phone").val();
    var subject = $("._subject").val();
    var message = $("._message").val();

    if(!name){
        $("._name").attr("placeholder" , "enter your name");
    }

    if(!email){
        $("._email").attr("placeholder" , "enter your email");
    }

    if(!phone){
        $("._phone").attr("placeholder" , "enter your phone");
    }

    if(!subject){
        $("._subject").attr("placeholder" , "enter your subject");
    }

    if(!message){
        $("._message").attr("placeholder" , "enter your message");
    }

    if(name && email && phone && subject && message){
        $.ajax({
            url: "contact_save",
            method: "POST",
            data: {
                name : name,
                email : email,
                phone : phone,
                subject : subject,
                message : message,
                _token : _token
            },
            success:function(data){
                $("._call").html(data) ;

                setTimeout(() => {

                    $("._name").val("") ;
                    $("._email").val("") ;
                    $("._phone").val("") ;
                    $("._subject").val("") ;
                    $("._message").val("") ;
                    $("._call").css("display" , "none") ; 

                }, 2000);
            },
            error:function(error){
                console.log(error);
            }
        });
    }
});
