@extends('layouts/contentNavbarLayout')

@section('title', 'Create Vehicle Model')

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
        .form-section { padding: 2rem 2.5rem; }
        .form-section:last-child { border-bottom: none; }
        
        /* Modern Multi-Select Styling */
        .multi-select-container {
            position: relative;
            min-height: 56px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            background: #fafbfc;
            transition: all 0.2s ease;
            padding: 8px;
            cursor: pointer;
        }
        .multi-select-container:focus-within,
        .multi-select-container.active {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            transform: translateY(-1px);
        }
        .selected-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
            min-height: 32px;
            align-items: center;
        }
        .tag-item {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: tagAppear 0.2s ease;
        }
        .tag-remove {
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        .tag-remove:hover {
            background: rgba(255,255,255,0.3);
        }
        .multi-select-placeholder {
            color: #9ca3af;
            font-size: 0.875rem;
            padding: 8px;
        }
        .multi-select-dropdown {
            position: absolute;
            top: 100%;
            left: -2px;
            right: -2px;
            background: white;
            border: 2px solid #6366f1;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            z-index: 1050;
            max-height: 250px;
            overflow-y: auto;
            display: none;
            margin-top: 4px;
        }
        .multi-select-dropdown.show {
            display: block !important;
        }
        .multi-select-option {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .multi-select-option:hover {
            background: #f3f4f6;
        }
        .multi-select-option.selected {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 500;
        }
        .option-checkbox {
            width: 16px;
            height: 16px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .option-checkbox.checked {
            background: #6366f1;
            border-color: #6366f1;
            color: white;
        }
        @keyframes tagAppear {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
@endsection

@section('content')
    {{-- Full Width Form --}}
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
                                    <h5 class="mb-1 fw-semibold">Create Vehicle Model</h5>
                                    <small class="text-muted">Complete all required fields marked with *</small>
                                </div>
                            </div>
                            <a href="{{ route('vehicle-models.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-arrow-back me-1"></i>Back to List
                            </a>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('vehicle-models.store') }}" id="modelForm">
                        @csrf

                        {{-- Model Name --}}
                        <div class="form-section">
                            <div class="section-title">
                                <i class="bx bx-car text-indigo-600"></i>
                                Model Information
                            </div>
                            <div class="row g-4">
                                <div class="col-12 col-lg-6">
                                    <label class="form-label fw-medium mb-2">Model Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control input-modern @error('name') is-invalid @enderror"
                                           name="name"
                                           value="{{ old('name') }}"
                                           required
                                           placeholder="XUV500, XUV700, Scorpio">
                                    @error('name')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label fw-medium mb-2">Base Vehicle Model</label>
                                    <select class="form-select input-modern" id="base_vehicle_model" name="base_vehicle_model">
                                        <option value="">Select existing model (optional)</option>
                                        @if(isset($existingModels))
                                            @foreach($existingModels as $model)
                                                <option value="{{ $model->id }}" {{ old('base_vehicle_model') == $model->id ? 'selected' : '' }}>
                                                    {{ $model->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <small class="text-muted">Select a model to copy its fuel type configuration</small>
                                    {{-- Debug button --}}
                                    <button type="button" id="test-ajax" class="btn btn-sm btn-outline-info mt-2" style="display: none;">Test AJAX Connection</button>
                                </div>
                            </div>
                        </div>

                        {{-- Configuration Grid --}}
                        <div class="form-section">
                            <div class="section-title">
                                <i class="bx bx-grid-alt text-indigo-600"></i>
                                Configuration
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label fw-medium mb-2">Segment <span class="text-danger">*</span></label>
                                    <select class="form-select input-modern @error('segment_id') is-invalid @enderror" name="segment_id" required>
                                        <option value="">Select Segment</option>
                                        @foreach($segments as $segment)
                                            <option value="{{ $segment->id }}" {{ old('segment_id') == $segment->id ? 'selected' : '' }}>
                                                {{ $segment->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label fw-medium mb-2">Fuel Type <span class="text-danger">*</span></label>
                                    <div id="fuel-type-status" class="mb-2">
                                        <small class="text-muted">Select a base model to load fuel types or choose manually</small>
                                    </div>
                                    
                                    <div class="multi-select-container" data-target="fuel_type_ids">
                                        <div class="selected-tags" id="fuel-tags"></div>
                                        <div class="multi-select-placeholder" id="fuel-placeholder">Select fuel types</div>
                                        <div class="multi-select-dropdown" id="fuel-dropdown">
                                            @foreach($fuelTypes as $fuelType)
                                                <div class="multi-select-option" data-value="{{ $fuelType->id }}">
                                                    <div class="option-checkbox"></div>
                                                    <span>{{ $fuelType->name }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div id="fuel-loading" class="text-center py-3" style="display: none;">
                                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <small class="text-muted d-block mt-1">Loading fuel types...</small>
                                        </div>
                                    </div>
                                    <select name="fuel_type_ids[]" multiple style="display: none;" id="fuel_type_ids" required>
                                        @foreach($fuelTypes as $fuelType)
                                            <option value="{{ $fuelType->id }}" {{ in_array($fuelType->id, old('fuel_type_ids', [])) ? 'selected' : '' }}>
                                                {{ $fuelType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('fuel_type_ids')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label fw-medium mb-2">Transmission <span class="text-danger">*</span></label>
                                    <div class="multi-select-container" data-target="transmission_ids">
                                        <div class="selected-tags" id="transmission-tags"></div>
                                        <div class="multi-select-placeholder" id="transmission-placeholder">Select transmissions</div>
                                        <div class="multi-select-dropdown" id="transmission-dropdown">
                                            @foreach($transmissions as $transmission)
                                                <div class="multi-select-option" data-value="{{ $transmission->id }}">
                                                    <div class="option-checkbox"></div>
                                                    <span>{{ $transmission->name }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <select name="transmission_ids[]" multiple style="display: none;" id="transmission_ids" required>
                                        @foreach($transmissions as $transmission)
                                            <option value="{{ $transmission->id }}" {{ in_array($transmission->id, old('transmission_ids', [])) ? 'selected' : '' }}>
                                                {{ $transmission->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('transmission_ids')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label fw-medium mb-2">Company <span class="text-danger">*</span></label>
                                    <div class="multi-select-container" data-target="company_ids">
                                        <div class="selected-tags" id="company-tags"></div>
                                        <div class="multi-select-placeholder" id="company-placeholder">Select companies</div>
                                        <div class="multi-select-dropdown" id="company-dropdown">
                                            @foreach($companies as $company)
                                                <div class="multi-select-option" data-value="{{ $company->id }}">
                                                    <div class="option-checkbox"></div>
                                                    <span>{{ $company->name }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <select name="company_ids[]" multiple style="display: none;" id="company_ids" required>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" {{ in_array($company->id, old('company_ids', [])) ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('company_ids')
                                        <div class="invalid-feedback mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md-6 col-lg-4">
                                    <label class="form-label fw-medium mb-2">Dealer Location <span class="text-danger">*</span></label>
                                    <div class="multi-select-container" data-target="dealer_location_ids">
                                        <div class="selected-tags" id="dealer-tags"></div>
                                        <div class="multi-select-placeholder" id="dealer-placeholder">Select dealer locations</div>
                                        <div class="multi-select-dropdown" id="dealer-dropdown">
                                            @foreach($dealerLocations as $location)
                                                <div class="multi-select-option" data-value="{{ $location->id }}">
                                                    <div class="option-checkbox"></div>
                                                    <span>{{ $location->name }} ({{ $location->city }})</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <select name="dealer_location_ids[]" multiple style="display: none;" id="dealer_location_ids" required>
                                        @foreach($dealerLocations as $location)
                                            <option value="{{ $location->id }}" {{ in_array($location->id, old('dealer_location_ids', [])) ? 'selected' : '' }}>
                                                {{ $location->name }} ({{ $location->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dealer_location_ids')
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
                                                Model is ready for use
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
                                <a href="{{ route('vehicle-models.index') }}" class="btn btn-outline-secondary px-5 py-2 fs-6">
                                    <i class="bx bx-x me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-indigo-modern px-6 py-2 fs-6">
                                    <i class="bx bx-check me-2"></i>Create Model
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
$(function() {
    // Multi-select functionality
    function initMultiSelect() {
        $('.multi-select-container').each(function() {
            const container = $(this);
            const tagsContainer = container.find('.selected-tags');
            const placeholder = container.find('.multi-select-placeholder');
            const dropdown = container.find('.multi-select-dropdown');
            const hiddenSelect = $('#' + container.data('target'));
            
            console.log('Initializing multi-select for:', container.data('target'));
            console.log('Found options:', dropdown.find('.multi-select-option').length);
            
            // Toggle dropdown
            container.on('click', function(e) {
                e.stopPropagation();
                
                // Close other dropdowns
                $('.multi-select-dropdown').not(dropdown).removeClass('show').hide();
                $('.multi-select-container').not(container).removeClass('active');
                
                // Toggle current dropdown
                if (dropdown.hasClass('show')) {
                    dropdown.removeClass('show').hide();
                    container.removeClass('active');
                } else {
                    dropdown.addClass('show').show();
                    container.addClass('active');
                }
            });
            
            // Option selection
            dropdown.find('.multi-select-option').on('click', function(e) {
                e.stopPropagation();
                const option = $(this);
                const value = option.data('value');
                const text = option.find('span').text();
                const checkbox = option.find('.option-checkbox');
                
                console.log('Option clicked:', value, text);
                
                if (option.hasClass('selected')) {
                    // Deselect
                    option.removeClass('selected');
                    checkbox.removeClass('checked').html('');
                    removeTag(value, tagsContainer, hiddenSelect);
                } else {
                    // Select
                    option.addClass('selected');
                    checkbox.addClass('checked').html('<i class="bx bx-check" style="font-size: 12px; color: white;"></i>');
                    addTag(value, text, tagsContainer, hiddenSelect);
                }
                
                updatePlaceholder(tagsContainer, placeholder);
            });
            
            // Initialize with old values
            const selectedValues = [];
            hiddenSelect.find('option:selected').each(function() {
                const value = $(this).val();
                const text = $(this).text();
                selectedValues.push(value);
                addTag(value, text, tagsContainer, hiddenSelect);
                
                const optionElement = dropdown.find(`.multi-select-option[data-value="${value}"]`);
                optionElement.addClass('selected');
                optionElement.find('.option-checkbox')
                    .addClass('checked')
                    .html('<i class="bx bx-check" style="font-size: 12px; color: white;"></i>');
            });
            
            console.log('Initialized with values:', selectedValues);
            updatePlaceholder(tagsContainer, placeholder);
        });
        
        // Close dropdowns on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.multi-select-container').length) {
                $('.multi-select-dropdown').removeClass('show').hide();
                $('.multi-select-container').removeClass('active');
            }
        });
    }
    
    function addTag(value, text, tagsContainer, hiddenSelect) {
        // Check if tag already exists
        if (tagsContainer.find(`[data-value="${value}"]`).length > 0) {
            return;
        }
        
        const tag = $(`
            <div class="tag-item" data-value="${value}">
                <span>${text}</span>
                <div class="tag-remove">
                    <i class="bx bx-x" style="font-size: 12px;"></i>
                </div>
            </div>
        `);
        
        tag.find('.tag-remove').on('click', function(e) {
            e.stopPropagation();
            removeTag(value, tagsContainer, hiddenSelect);
            const container = tagsContainer.closest('.multi-select-container');
            const option = container.find(`.multi-select-option[data-value="${value}"]`);
            option.removeClass('selected');
            option.find('.option-checkbox').removeClass('checked').html('');
            updatePlaceholder(tagsContainer, tagsContainer.siblings('.multi-select-placeholder'));
        });
        
        tagsContainer.append(tag);
        hiddenSelect.find(`option[value="${value}"]`).prop('selected', true);
        console.log('Added tag:', value, text);
    }
    
    function removeTag(value, tagsContainer, hiddenSelect) {
        tagsContainer.find(`[data-value="${value}"]`).remove();
        hiddenSelect.find(`option[value="${value}"]`).prop('selected', false);
        console.log('Removed tag:', value);
    }
    
    function updatePlaceholder(tagsContainer, placeholder) {
        if (tagsContainer.children().length > 0) {
            placeholder.hide();
        } else {
            placeholder.show();
        }
    }
    
    // Initialize multi-select
    console.log('Document ready, initializing multi-select...');
    console.log('Fuel types available:', $('#fuel-dropdown .multi-select-option').length);
    initMultiSelect();
    
    // Show debug button in development
    @if(config('app.debug'))
        $('#test-ajax').show();
        $('#test-ajax').on('click', function() {
            const modelId = $('#base_vehicle_model').val();
            if (modelId) {
                console.log('Testing AJAX with model ID:', modelId);
                loadModelFuelTypes(modelId);
            } else {
                alert('Please select a vehicle model first');
            }
        });
    @endif
    
    // Handle base vehicle model selection
    $('#base_vehicle_model').on('change', function() {
        const selectedModelId = $(this).val();
        console.log('Base vehicle model selected:', selectedModelId);
        
        if (selectedModelId) {
            loadModelFuelTypes(selectedModelId);
        } else {
            resetFuelTypes();
        }
    });
    
    // Function to load fuel types for selected model
    function loadModelFuelTypes(modelId) {
        console.log('Loading fuel types for model ID:', modelId);
        
        // Show loading state
        $('#fuel-loading').show();
        $('#fuel-type-status').html('<small class="text-primary"><i class="bx bx-loader-alt bx-spin"></i> Loading fuel types for selected model...</small>');
        
        // Construct the URL using Laravel route helper
        const url = "{{ route('vehicle-models.fuel-types', ':modelId') }}".replace(':modelId', modelId);
        console.log('AJAX URL:', url);
        
        // Make AJAX request to get model fuel types
        $.ajax({
            url: url,
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            timeout: 10000,
            success: function(response) {
                console.log('AJAX Success Response:', response);
                
                if (response.success && response.fuelTypes && response.fuelTypes.length > 0) {
                    updateFuelTypesDropdown(response.fuelTypes);
                    $('#fuel-type-status').html(`<small class="text-success"><i class="bx bx-check"></i> ${response.fuelTypes.length} fuel types loaded from selected model</small>`);
                } else {
                    $('#fuel-type-status').html('<small class="text-warning"><i class="bx bx-info-circle"></i> No fuel types found for this model</small>');
                    resetFuelTypes();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                let errorMsg = 'Error loading fuel types. Please select manually.';
                if (xhr.status === 404) {
                    errorMsg = 'Vehicle model not found.';
                } else if (xhr.status === 403) {
                    errorMsg = 'Permission denied.';
                } else if (xhr.status === 0) {
                    errorMsg = 'Network error. Please check your connection.';
                }
                
                $('#fuel-type-status').html(`<small class="text-danger"><i class="bx bx-error"></i> ${errorMsg}</small>`);
                resetFuelTypes();
            },
            complete: function() {
                $('#fuel-loading').hide();
            }
        });
    }
    
    // Function to update fuel types dropdown
    function updateFuelTypesDropdown(fuelTypes) {
        console.log('Updating dropdown with fuel types:', fuelTypes);
        
        // Clear existing selections
        clearFuelTypeSelections();
        
        // Auto-select the fuel types from the model
        fuelTypes.forEach(function(fuelType) {
            console.log('Processing fuel type:', fuelType);
            const option = $('#fuel-dropdown .multi-select-option[data-value="' + fuelType.id + '"]');
            console.log('Found option element:', option.length);
            
            if (option.length > 0) {
                option.addClass('selected');
                option.find('.option-checkbox').addClass('checked').html('<i class="bx bx-check" style="font-size: 12px; color: white;"></i>');
                
                // Add tag
                addTag(fuelType.id, fuelType.name, $('#fuel-tags'), $('#fuel_type_ids'));
                console.log('Added fuel type tag:', fuelType.name);
            }
        });
        
        updatePlaceholder($('#fuel-tags'), $('#fuel-placeholder'));
        console.log('Fuel types dropdown updated successfully');
    }
    
    // Function to clear fuel type selections
    function clearFuelTypeSelections() {
        $('#fuel-tags').empty();
        $('#fuel-dropdown .multi-select-option').removeClass('selected');
        $('#fuel-dropdown .option-checkbox').removeClass('checked').html('');
        $('#fuel_type_ids option').prop('selected', false);
    }
    
    // Function to reset fuel types to manual selection
    function resetFuelTypes() {
        $('#fuel-type-status').html('<small class="text-muted">{{ $fuelTypes->count() }} fuel types available - select manually</small>');
        clearFuelTypeSelections();
        updatePlaceholder($('#fuel-tags'), $('#fuel-placeholder'));
    }

    // Status toggle sync
    $('#statusSwitch').on('change', function() {
        $('#status').val(this.checked ? 'active' : 'inactive');
    });

    // Form validation
    FormValidation.formValidation('#modelForm', {
        fields: {
            name: { validators: { notEmpty: { message: 'Model name required' } } },
            segment_id: { validators: { notEmpty: { message: 'Select segment' } } },
            'transmission_ids[]': { validators: { choice: { min: 1, message: 'Select at least one transmission' } } },
            'fuel_type_ids[]': { validators: { choice: { min: 1, message: 'Select at least one fuel type' } } },
            'dealer_location_ids[]': { validators: { choice: { min: 1, message: 'Select at least one dealer location' } } },
            'company_ids[]': { validators: { choice: { min: 1, message: 'Select at least one company' } } }
        },
        plugins: {
            bootstrap5: new FormValidation.plugins.Bootstrap5(),
            submitButton: new FormValidation.plugins.SubmitButton()
        }
    });
});
</script>
@endsection
