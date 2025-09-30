$(document).ready(function(){
    $("#registerForm").submit(function(e){
        e.preventDefault();
        $.ajax({
            url: "php/register.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                $("#registerMessage").html(response);
            }
        });
    });
});