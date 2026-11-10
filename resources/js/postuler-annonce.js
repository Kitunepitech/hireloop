// Get the application form
const applicationForm = document.getElementById("applicationForm");

// Get the application modal
const postulerModal = document.getElementById("postulerModal");

// Reset the application forme when the modal opens
if (postulerModal && applicationForm) {

    postulerModal.addEventListener("show.bs.modal", function() {
        
        // Clear the previous application message
        applicationForm.reset();

        // Hide the previous feedback message
        const applicationFeedback = document.getElementById("applicationFeedback");

        applicationFeedback.textContent = "";
        applicationFeedback.className = "d-none";

    });
}

// Check if the form exists on the current page
if (applicationForm) {

    // Get the application submit button
    const submitButton = document.getElementById("submitApplicationButton");

    // Listen for the form submission
    applicationForm.addEventListener("submit", async function (event) {

        // Prevent the page from reloading
        event.preventDefault();

        // Get the application message
        const applicationMessage = document.getElementById("applicationMessage").value;

        // Get the selected ad ID
        const adId = applicationForm.dataset.adId;

        // Get the CSRF token from the HTML document
        const csrfToken = document.querySelector("meta[name=\"csrf-token\"]").content;

        // Disable the submit button while sending the application
        submitButton.disabled = true;

        // Send the application to the Laravel API
        try {

            const response = await fetch(`/api/ads/${adId}/apply`, {

                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    message: applicationMessage
                })
            });

            // Read the API response
            const data = await response.json();
           
            // Get the application feedback element
            const applicationFeedback = document.getElementById("applicationFeedback");

            // Display the API response message
            applicationFeedback.textContent = data.message || "Une erreur est survenue.";

            // Show a success or error alert depending on the HTTP response
            if (response.ok) {

                applicationFeedback.className = "alert alert-success";

            } else {

                applicationFeedback.className ="alert alert-danger";
            }

        } catch (error) {

            // Display request errors
            console.error("Erreur lors de la candidature :", error);
            
        } finally {

            // Enable the submit button after the request
            submitButton.disabled = false;

        }

    });

}