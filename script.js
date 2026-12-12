
$(document).ready(function() {

    $("#regForm").submit(function(event) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();

        if (name === "" || email === "" || phone === "") {
            alert("Please fill all required fields!");
            event.preventDefault();
        }

        else if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number!");
            event.preventDefault();
        }

    });


