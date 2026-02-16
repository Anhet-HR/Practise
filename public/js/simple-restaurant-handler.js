/**
 * Simplified Restaurant Controller Handler
 * Only handles create and delete operations with JSON responses and redirects
 */

class SimpleRestaurantHandler {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    /**
     * Handle create restaurant form submission
     */
    handleCreateForm(formElement) {
        formElement.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(formElement);
            const jsonData = {};
            
            // Convert FormData to JSON
            for (let [key, value] of formData.entries()) {
                jsonData[key] = value;
            }

            try {
                const response = await fetch(formElement.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'    
                    },
                    body: JSON.stringify(jsonData)
                });

                const data = await response.json();

                if (data.success) {
                    this.showMessage(data.message, 'success');
                    
                    // Redirect after success
                    if (data.redirect_url) {
                        setTimeout(() => {
                            window.location.href = data.redirect_url;
                        }, 1500);
                    }
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        this.showValidationErrors(data.errors);
                    } else {
                        this.showMessage(data.message || 'An error occurred', 'error');
                    }
                }
            } catch (error) {
                console.error('Create restaurant failed:', error);
                this.showMessage('Network error occurred', 'error');
            }
        });
    }

    /**
     * Handle delete restaurant
     */
    async deleteRestaurant(restaurantId, buttonElement) {
        if (!confirm('Are you sure you want to delete this restaurant?')) {
            return;
        }

        try {
            const response = await fetch(`/restaurants/${restaurantId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showMessage(data.message, 'success');
                
                // Redirect after success
                if (data.redirect_url) {
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1500);
                }
            } else {
                this.showMessage(data.message || 'Failed to delete restaurant', 'error');
            }
        } catch (error) {
            console.error('Delete restaurant failed:', error);
            this.showMessage('Network error occurred', 'error');
        }
    }

    /**
     * Show message to user
     */
    showMessage(message, type = 'info') {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.alert-message');
        existingMessages.forEach(msg => msg.remove());

        // Create new message
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'error' ? 'danger' : type} alert-message alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at top of content
        const container = document.querySelector('.container-xxl') || document.body;
        container.insertBefore(alertDiv, container.firstChild);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    /**
     * Show validation errors
     */
    showValidationErrors(errors) {
        let errorMessage = 'Please fix the following errors:<ul>';
        
        for (const [field, messages] of Object.entries(errors)) {
            messages.forEach(message => {
                errorMessage += `<li>${message}</li>`;
            });
        }
        
        errorMessage += '</ul>';
        this.showMessage(errorMessage, 'error');
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const handler = new SimpleRestaurantHandler();

    // Handle create form if it exists
    const createForm = document.getElementById('createRestaurantForm');
    if (createForm) {
        handler.handleCreateForm(createForm);
    }

    // Handle delete buttons
    document.querySelectorAll('.delete-restaurant-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const restaurantId = btn.dataset.restaurantId;
            await handler.deleteRestaurant(restaurantId, btn);
        });
    });
});

// Make handler available globally if needed
window.simpleRestaurantHandler = new SimpleRestaurantHandler();