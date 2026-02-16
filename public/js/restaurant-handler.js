/**
 * Restaurant Controller JSON Response Handler
 * This file contains JavaScript functions to handle JSON responses from RestaurantController
 * and perform redirects after successful operations
 */

class RestaurantHandler {
    constructor() {
        this.baseUrl = window.location.origin;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    /**
     * Handle AJAX request with JSON response and redirect
     */
    async handleRequest(url, options = {}) {
        try {
            // Set default headers
            const defaultHeaders = {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            };

            if (this.csrfToken) {
                defaultHeaders['X-CSRF-TOKEN'] = this.csrfToken;
            }

            const config = {
                headers: { ...defaultHeaders, ...options.headers },
                ...options
            };

            const response = await fetch(url, config);
            const data = await response.json();

            if (data.success) {
                // Show success message if available
                if (data.message) {
                    this.showMessage(data.message, 'success');
                }

                // Redirect if URL is provided
                if (data.redirect_url) {
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1500); // Small delay to show success message
                }

                return data;
            } else {
                // Handle validation errors
                if (data.errors) {
                    this.showValidationErrors(data.errors);
                } else {
                    this.showMessage(data.message || 'An error occurred', 'error');
                }
                return data;
            }
        } catch (error) {
            console.error('Request failed:', error);
            this.showMessage('Network error occurred', 'error');
            throw error;
        }
    }

    /**
     * Create a new restaurant
     */
    async createRestaurant(formData) {
        return await this.handleRequest('/restaurants', {
            method: 'POST',
            body: JSON.stringify(formData)
        });
    }

    /**
     * Update an existing restaurant
     */
    async updateRestaurant(id, formData) {
        return await this.handleRequest(`/restaurants/${id}`, {
            method: 'PUT',
            body: JSON.stringify(formData)
        });
    }

    /**
     * Delete a restaurant
     */
    async deleteRestaurant(id) {
        if (confirm('Are you sure you want to delete this restaurant?')) {
            return await this.handleRequest(`/restaurants/${id}`, {
                method: 'DELETE'
            });
        }
    }

    /**
     * Get restaurant details
     */
    async getRestaurant(id) {
        return await this.handleRequest(`/restaurants/${id}`);
    }

    /**
     * Get restaurant details for modal
     */
    async getRestaurantModal(id) {
        return await this.handleRequest(`/restaurants/${id}/modal`);
    }

    /**
     * Get all restaurants with filters
     */
    async getRestaurants(filters = {}) {
        const params = new URLSearchParams(filters);
        return await this.handleRequest(`/restaurants/get?${params}`);
    }

    /**
     * Show message to user
     */
    showMessage(message, type = 'info') {
        // You can customize this based on your notification system
        // This is a basic implementation
        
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

    /**
     * Handle form submission with AJAX
     */
    handleFormSubmit(formElement, successCallback = null) {
        formElement.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(formElement);
            const jsonData = {};
            
            // Convert FormData to JSON
            for (let [key, value] of formData.entries()) {
                jsonData[key] = value;
            }

            const action = formElement.action;
            const method = formElement.method.toUpperCase();

            try {
                const result = await this.handleRequest(action, {
                    method: method,
                    body: JSON.stringify(jsonData)
                });

                if (successCallback && result.success) {
                    successCallback(result);
                }
            } catch (error) {
                console.error('Form submission failed:', error);
            }
        });
    }
}

// Initialize global instance
window.restaurantHandler = new RestaurantHandler();

// Example usage:
/*
// For creating a restaurant
document.getElementById('createRestaurantForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = {
        name: document.getElementById('name').value,
        phone: document.getElementById('phone').value,
        email: document.getElementById('email').value,
        address: document.getElementById('address').value,
        zip_code: document.getElementById('zip_code').value,
        city: document.getElementById('city').value,
        status: document.getElementById('status').value
    };
    
    await window.restaurantHandler.createRestaurant(formData);
});

// For updating a restaurant
document.getElementById('updateRestaurantForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const restaurantId = document.getElementById('restaurant_id').value;
    const formData = {
        name: document.getElementById('name').value,
        phone: document.getElementById('phone').value,
        email: document.getElementById('email').value,
        address: document.getElementById('address').value,
        zip_code: document.getElementById('zip_code').value,
        city: document.getElementById('city').value,
        status: document.getElementById('status').value
    };
    
    await window.restaurantHandler.updateRestaurant(restaurantId, formData);
});

// For deleting a restaurant
document.querySelectorAll('.delete-restaurant-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
        const restaurantId = e.target.dataset.restaurantId;
        await window.restaurantHandler.deleteRestaurant(restaurantId);
    });
});
*/