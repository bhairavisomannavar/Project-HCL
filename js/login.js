$(document).ready(function(){
    $("#loginForm").submit(function(e){
        e.preventDefault();
        $.ajax({
            url: "php/login.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                let res = JSON.parse(response);
                if(res.status==="success"){
                    localStorage.setItem("userEmail", res.email);
                    window.location.href="profile.html";
                } else {
                    $("#loginMessage").html('<div class="alert alert-danger">'+res.message+'</div>');
                }
            }
        });
    });
});