
        $(".login-submit").on("click",function(e){
            e.preventDefault();
            console.log("Button clicked");
            var email = $(".login-name").val().trim();
            var password = $(".login-pass").val().trim();
            if (email === "") {
                console.log("4");
                return false;
            }
            if (password === "") {
                console.log("2");
                return false;
            }
            if (email === "" && password === "") {
                console.log("3");
                return false;
            }

            $.ajax({
            url: "../config/config.php",
            type:"POST",
            dataType: "json",
            data: {
                email: $(".login-name").val(),
                password: $(".login-pass").val(),
                checkPage:"login"
            },
            success: function(response) {
                //console.log(response);
                if (response === "Successfully") {
                     window.location.href = "../view/dashboard.php";
                }
            }

            })
            
        });
