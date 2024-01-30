$(function () {

    "use strict";



    $("#refreshCaptcha")
        .click(function (e) {
            e.preventDefault();
            $("#captchaImg").attr("src", baseUrl + "/captcha?v=" + Math.random());
        });


    $("#formLogin").submit(function (e) {

        e.preventDefault();


        let form = $(this);

        // if (form.valid() == false) {
        //     return;
        // }

        let datos = form.serializeArray();

        datos.push({ name: "_token", value: crfToken });


        window.location.href = baseUrl + "/admin/personas";


        // console.log(datos);

        $.post(baseUrl + "/login", datos, function (data) {

            // console.log(data);

            // if (data.status == "success") {

            //     window.location.href = baseUrl + "/dashboard";
            // } else {

            //     alert(data.message);
            // }
        });


    });

})
