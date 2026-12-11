$(document).ready(function() {

    $("#admissionForm").submit(function(event) {

        let name = $("#name").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid student name");
            event.preventDefault();
            return;
        }

        alert("Application submitted successfully!");

    });

});