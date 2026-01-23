@extends('layouts/contentNavbarLayout')

@section('title', 'Create Variant')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/formValidation.min.css') }}">
@endsection

@section('page-style')
    <style>
        .form-modern {
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            max-width: 100%;
            margin: 0;
        }
        .input-modern {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            transition: all 0.2s ease;
            background: #fafbfc;
            height: 56px;
        }
        .input-modern:focus {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            transform: translateY(-1px);
        }
        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .btn-indigo-modern {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        .status-card {
            background: linear-gradient(135deg, #f7f5ff 0%, #f0f2ff 100%);
            border: 1px solid #e0e7ff;
            border-radius: 12px;
            padding: 1.75rem;
            margin: 1rem 0;
        }
        .form-section { 
            padding: 2rem 2.5rem; 
        }
        .form-section:last-child { 
            border-bottom: none; 
        }
        
        /* Custom Select2 styling */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 56px !important;
            border: 2px solid #e5e7eb !important;
            border-radius: 12px !important;
            background: #fafbfc !important;
            transition: all 0.2s ease;
        }
        .select2-container--bootstrap-5 .select2-selection:focus-within {
            border-color: #6366f1 !important;
            background: white !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
            transform: translateY(-1px);
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            background-color: #6366f1 !important;
            border: 1px solid #6366f1 !important;
            border-radius: 8px !important;
            color: white !important;
            font-size: 0.875rem;
            margin: 4px 6px 4px 0;
            padding: 4px 8px;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
            color: white !important;
            margin-right: 6px;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-search__field {
            margin: 8px;
            min-height: 32px;
        }
        .select2-dropdown {
            border: 2px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-3 px-md-4">
        <div class="row g-0">
            <div class="col-12">
                <div class="form-modern mb-4">
                    {{-- Header --}}
                    <div class="p-4 border-bottom" style="background: linear-gradient(135deg, #f7f5ff 0%, #f0f2ff 100%);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 56px; height: 56px; background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bx bx-car text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 fw-semibold">Create Variant</h5>
                                    <small class="text-muted">Add a new variant for a vehicle model</small>
                                </div>
                            </div>
                            <a href="{{ route('variants.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-arrow-back me-1"></i>Back to List
                            </a>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('variants.store') }}" id="variantForm">
                        @csrf

                        {{-- Variant Information --}}
                        <div class="form-section">
                            <div class="section-title">
                                <i class="bx bx-car text-indigo-600"></i>
                                Variant Information
                            </div>
                            <div class="row g-4">
                                <div class="col-12 col-lg-6">
                                    <label class="form-label fw-medium mb-2">Variant Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control input-modern @error('name') is-invalid @enderror"
                                           name="name"
                                           value="{{ old('name') }}"
                                           required
                                           placeholder="Enter variant name (e.g., VXI, ZXI, Alpha)">
                                    @error('name')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label fw-medium mb-2">Vehicle Model <span class="text-danger">*</span></label>
                                    <select class="form-select input-modern @error('vehicle_model_id') is-invalid @enderror" 
                                            name="vehicle_model_id" 
                                            id="vehicle_model_select" 
                                            required>
                                        <option value="">Select Vehicle Model</option>
                                        @foreach($vehicleModels as $model)
                                            <option value="{{ $model->id }}" {{ old('vehicle_model_id') == $model->id ? 'selected' : '' }}>
                                                {{ $model->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_model_id')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Fuel Type Configuration --}}
                        <div class="form-section">
                            <div class="section-title">
                                <i class="bx bx-droplet text-indigo-600"></i>
                                Fuel Type Configuration
                            </div>
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-medium mb-2">Available Fuel Types <span class="text-danger">*</span></label>
                                    
                                    <select class="form-select select2 @error('fuel_type_ids') is-invalid @enderror" 
                                            name="fuel_type_ids[]" 
                                            multiple 
                                            required 
                                            data-placeholder="Select fuel types (depends on chosen vehicle model)"
                                            id="fuel_type_select"
                                            disabled>
                                        <option value="">Select vehicle model first</option>
                                    </select>
                                    
                                    <!-- Test Button for AJAX -->
                                    <button type="button" id="test_ajax_btn" class="btn btn-sm btn-warning mt-2" onclick="testAjaxCall()">
                                        🧪 Test AJAX Call
                                    </button>
                                    <div id="ajax_result" class="mt-2 p-2 bg-light border rounded" style="display:none; font-family: monospace; font-size: 12px;"></div>
                                    
                                    <small class="text-muted mt-2 d-block">
                                        <i class="bx bx-info-circle me-1"></i>
                                        Fuel types will be loaded based on the selected vehicle model.
                                    </small>
                                    @error('fuel_type_ids')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="form-section">
                            <div class="section-title">
                                <i class="bx bx-toggle-right text-indigo-600"></i>
                                Status
                            </div>
                            <div class="status-card mx-4">
                                <div class="row align-items-center g-3">
                                    <div class="col-lg-8">
                                        <div class="form-check form-switch form-switch-lg">
                                            <input class="form-check-input" type="checkbox" id="statusSwitch" checked>
                                            <label class="form-check-label fw-semibold" for="statusSwitch">
                                                Variant is ready for use
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="p-4 border-top bg-gray-50">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ route('variants.index') }}" class="btn btn-outline-secondary px-5 py-2 fs-6">
                                    <i class="bx bx-x me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-indigo-modern px-6 py-2 fs-6">
                                    <i class="bx bx-check me-2"></i>Create Variant
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/formvalidation/formValidation.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/bootstrap5.min.js') }}"></script>
@endsection

@section('page-script')
<script>
// Wait for complete page load
window.addEventListener('load', function() {
    console.log('Page fully loaded');
    initVariantForm();
});

// Also try on DOMContentLoaded as backup
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    setTimeout(initVariantForm, 500);
});

var formInitialized = false;

function initVariantForm() {
    if (formInitialized) return;
    formInitialized = true;
    
    console.log('=== Initializing Variant Form ===');
    
    var vehicleModelSelect = document.getElementById('vehicle_model_select');
    var fuelTypeSelect = document.getElementById('fuel_type_select');
    
    if (!vehicleModelSelect) {
        console.error('Vehicle model select not found!');
        return;
    }
    
    if (!fuelTypeSelect) {
        console.error('Fuel type select not found!');
        return;
    }
    
    console.log('Elements found successfully');
    
    // Initialize fuel type Select2 if available
    if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
        console.log('Select2 is available');
        try {
            $(fuelTypeSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select vehicle model first',
                allowClear: false
            });
            $(fuelTypeSelect).prop('disabled', true);
        } catch(e) {
            console.error('Select2 init error:', e);
        }
    }
    
    // Status toggle sync
    var statusSwitch = document.getElementById('statusSwitch');
    var statusSelect = document.getElementById('status');
    if (statusSwitch && statusSelect) {
        statusSwitch.addEventListener('change', function() {
            statusSelect.value = this.checked ? 'active' : 'inactive';
        });
    }
    
    // Load fuel types function
    function loadFuelTypes(vehicleModelId) {
        console.log('Loading fuel types for model:', vehicleModelId);
        
        if (!vehicleModelId) {
            resetFuelTypeSelect();
            return;
        }
        
        // Destroy Select2 if exists
        if (typeof $ !== 'undefined' && $(fuelTypeSelect).hasClass('select2-hidden-accessible')) {
            $(fuelTypeSelect).select2('destroy');
        }
        
        // Clear and show loading
        fuelTypeSelect.innerHTML = '<option value="">Loading...</option>';
        fuelTypeSelect.disabled = true;
        
        // Build URL
        var baseUrl = '{{ url("variants/ajax/fuel-types") }}';
        var url = baseUrl + '?vehicle_model_id=' + vehicleModelId;
        
        console.log('AJAX URL:', url);
        
        // Make fetch request
        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            credentials: 'same-origin'
        })
        .then(function(response) {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            return response.json();
        })
        .then(function(data) {
            console.log('Response data:', data);
            
            fuelTypeSelect.innerHTML = '';
            
            if (data.fuel_types && data.fuel_types.length > 0) {
                console.log('Found ' + data.fuel_types.length + ' fuel types');
                
                data.fuel_types.forEach(function(fuelType) {
                    var option = document.createElement('option');
                    option.value = fuelType.id;
                    option.textContent = fuelType.name;
                    fuelTypeSelect.appendChild(option);
                    console.log('Added option:', fuelType.name);
                });
                
                fuelTypeSelect.disabled = false;
                
                // Reinitialize Select2
                if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                    $(fuelTypeSelect).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: 'Select fuel types',
                        allowClear: true
                    });
                }
                
                console.log('Fuel types loaded successfully!');
            } else {
                console.log('No fuel types found');
                fuelTypeSelect.innerHTML = '<option value="">No fuel types available</option>';
                fuelTypeSelect.disabled = true;
                
                if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                    $(fuelTypeSelect).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: 'No fuel types available'
                    });
                }
            }
        })
        .catch(function(error) {
            console.error('Fetch error:', error);
            fuelTypeSelect.innerHTML = '<option value="">Error loading fuel types</option>';
            fuelTypeSelect.disabled = true;
            
            if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                $(fuelTypeSelect).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Error loading options'
                });
            }
        });
    }
    
    function resetFuelTypeSelect() {
        if (typeof $ !== 'undefined' && $(fuelTypeSelect).hasClass('select2-hidden-accessible')) {
            $(fuelTypeSelect).select2('destroy');
        }
        fuelTypeSelect.innerHTML = '<option value="">Select vehicle model first</option>';
        fuelTypeSelect.disabled = true;
        
        if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
            $(fuelTypeSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select vehicle model first'
            });
        }
    }
    
    // Add event listener using native JavaScript
    vehicleModelSelect.addEventListener('change', function() {
        console.log('Vehicle model changed to:', this.value);
        loadFuelTypes(this.value);
    });
    
    // Check if already has a value selected
    if (vehicleModelSelect.value) {
        console.log('Initial value found:', vehicleModelSelect.value);
        loadFuelTypes(vehicleModelSelect.value);
    }
    
    // Form validation
    if (typeof FormValidation !== 'undefined') {
        FormValidation.formValidation(document.getElementById('variantForm'), {
            fields: {
                name: { validators: { notEmpty: { message: 'Variant name is required' } } },
                vehicle_model_id: { validators: { notEmpty: { message: 'Please select a vehicle model' } } },
                'fuel_type_ids[]': { validators: { choice: { min: 1, message: 'Select at least one fuel type' } } }
            },
            plugins: {
                bootstrap5: new FormValidation.plugins.Bootstrap5(),
                submitButton: new FormValidation.plugins.SubmitButton()
            }
        });
    }
    
    console.log('=== Variant Form Initialization Complete ===');
}

// Global test function for AJAX debugging
function testAjaxCall() {
    var vehicleModelSelect = document.getElementById('vehicle_model_select');
    var resultDiv = document.getElementById('ajax_result');
    var modelId = vehicleModelSelect ? vehicleModelSelect.value : null;
    
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<strong>Testing AJAX...</strong><br>';
    resultDiv.innerHTML += 'Selected Model ID: ' + (modelId || 'NONE') + '<br>';
    
    if (!modelId) {
        resultDiv.innerHTML += '<span style="color:red;">ERROR: Please select a vehicle model first!</span>';
        return;
    }
    
    var url = '{{ url("variants/ajax/fuel-types") }}?vehicle_model_id=' + modelId;
    resultDiv.innerHTML += 'URL: ' + url + '<br>';
    resultDiv.innerHTML += 'Making request...<br>';
    
    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(function(response) {
        resultDiv.innerHTML += 'Response Status: ' + response.status + '<br>';
        return response.text();
    })
    .then(function(text) {
        resultDiv.innerHTML += '<strong>Response Body:</strong><br>';
        resultDiv.innerHTML += '<pre style="white-space:pre-wrap;word-break:break-all;">' + text + '</pre>';
        console.log('Test AJAX Response:', text);
    })
    .catch(function(error) {
        resultDiv.innerHTML += '<span style="color:red;">FETCH ERROR: ' + error.message + '</span>';
        console.error('Test AJAX Error:', error);
    });
}
</script>
@endsection