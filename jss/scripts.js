

/**
 * Main JavaScript file for blog functionality
 * Handles form validation and SimpleMDE integration
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get the blog form if it exists on the page
    const blogForm = document.getElementById("blog-form");
    
    // Only attach event listener if the form exists
    if (blogForm) {
        blogForm.addEventListener("submit", function(event) {
            // Get form elements
            const titleEl = document.getElementById("title");
            const contentEl = document.getElementById("content");
            const categoryEl = document.getElementById('category');
            
            // Get values and trim whitespace
            const title = titleEl ? titleEl.value.trim() : '';
            const category = categoryEl ? categoryEl.value.trim() : '';
            
            // Handle content from SimpleMDE if available, otherwise use regular textarea
            let content = '';
            if (window.simplemde && typeof window.simplemde.value === 'function') {
                content = window.simplemde.value().trim();
            } else {
                content = contentEl ? contentEl.value.trim() : '';
            }

            // Validate title and content
            if (!title || !content) {
                event.preventDefault();
                alert("Please fill out both title and content.");
                return false;
            }

            // Validate category selection
            if (!category) {
                event.preventDefault();
                alert("Please select a category.");
                return false;
            }

            // If all validations pass, form will submit normally
            return true;
        });
    }
});
