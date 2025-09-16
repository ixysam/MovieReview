// Validate review form
function validateReviewForm() {
    let title = document.getElementById("title")?.value.trim();
    let review = document.getElementById("review")?.value.trim();
    let rating = document.getElementById("rating")?.value;

    if (title === "" || review === "") {
        alert("Please fill in all fields.");
        return false;
    }
    if (rating < 1 || rating > 5) {
        alert("Rating must be between 1 and 5.");
        return false;
    }
    return true;
}

// Confirm delete
function confirmDelete() {
    return confirm("Are you sure you want to delete this review?");
}

// Character counter
function updateCharCount() {
    let text = document.getElementById("review")?.value || "";
    document.getElementById("charCount").innerText = text.length + " / 500";
}
