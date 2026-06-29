document.addEventListener("DOMContentLoaded", function () {
    // Function to update button classes based on appointment date
    function updateButtonClasses() {
        const buttons = document.querySelectorAll(".reminder-button");
        const now = new Date();

        buttons.forEach((button) => {
            const appointmentDate = new Date(button.dataset.appointmentDate);
            const diffDays = Math.ceil(
                (appointmentDate - now) / (1000 * 60 * 60 * 24)
            );

            // Remove all potential classes first
            button.classList.remove("btn-success", "btn-warning", "btn-danger");

            // Update class based on how close the appointment is
            if (diffDays > 1) {
                button.classList.add("btn-success"); // More than 1 day away
            } else if (diffDays <= 1 && diffDays > 0) {
                button.classList.add("btn-warning"); // Within 1 day
            } else {
                button.classList.add("btn-danger"); // Today or past due
            }
        });
    }

    // Update button classes every minute
    setInterval(updateButtonClasses, 60000);

    // Initial update
    updateButtonClasses();
});
