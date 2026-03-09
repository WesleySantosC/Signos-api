$(document).ready(() => {

    $("#form").submit(function(e) {
        e.preventDefault();
        let signValue = $("#sign").val();
        let translatedSign = translateSign(signValue);
        window.location.href = "show_zodiac_sign.php?sign=" + translatedSign;
    });

});