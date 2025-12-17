$(document).ready(function () {
    $("#regForm").submit(function (e) {
        let isValid = true;
        $("#error-msg").text("").removeClass("shake");

        // Simple validation check
        $("input, select, textarea").each(function() {
            if ($(this).val().trim() === "") {
                isValid = false;
            }
        });

        if (!isValid) {
            $("#error-msg").text("All fields are required!").addClass("shake");
            e.preventDefault();
            return;
        }

        // Advanced Button Animation
        const btn = $("#submitBtn");
        const btnText = $(".btn-text");
        const loader = $(".loader");

        btn.css("pointer-events", "none");
        btnText.fadeOut(200, function() {
            loader.fadeIn();
            btn.animate({ width: "60px", borderRadius: "50%" }, 300);
        });
    });
});