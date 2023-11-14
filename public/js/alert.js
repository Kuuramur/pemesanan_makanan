function showAlert() {
    $(".alert").addClass("show");
    setTimeout(function () {
        $(".alert").removeClass("show").fadeOut("slow");
    }, 2000);
}
