$(document).ready(function(){
    let email = localStorage.getItem("userEmail");
    if(!email) { window.location.href="login.html"; }

    // Load profile
    $.ajax({
        url: "php/profile.php",
        type: "POST",
        data: { action: "load", email: email },
        success: function(response){
            let res = JSON.parse(response);
            if(res.status==="success"){
                $("input[name='username']").val(res.data.username);
                $("input[name='age']").val(res.data.age);
                $("input[name='dob']").val(res.data.dob);
                $("input[name='contact']").val(res.data.contact);
            }
        }
    });

    // Update profile
    $("#profileForm").submit(function(e){
        e.preventDefault();
        $.ajax({
            url: "php/profile.php",
            type: "POST",
            data: $(this).serialize()+"&email="+email+"&action=update",
            success: function(response){
                let res = JSON.parse(response);
                $("#profileMessage").html('<div class="alert alert-info">'+res.message+'</div>');
            }
        });
    });

    // Logout
    $("#logoutBtn").click(function(){
        localStorage.removeItem("userEmail");
        window.location.href="login.html";
    });
});