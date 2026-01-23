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
                                    <small class="text-muted mt-2">
                                        <i class="bx bx-info-circle me-1"></i>
                                        Fuel types will be loaded based on the selected vehicle model. If no options appear, the vehicle model has no associated fuel types.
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
$(function() {
    // Initialize Select2 for fuel types
    $('#fuel_type_select').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder');
        },
        allowClear: true,
        tags: false,
        tokenSeparators: [',']
    });

    // Status toggle sync
    $('#statusSwitch').on('change', function() {
        $('#status').val(this.checked ? 'active' : 'inactive');
    });

    // Handle vehicle model change to load fuel types
    $('#vehicle_model_select').on('change', function() {
        var vehicleModelId = $(this).val();
        var fuelTypeSelect = $('#fuel_type_select');
        
        console.log('Vehicle Model ID changed to:', vehicleModelId);
        
        // Clear and disable fuel type select
        fuelTypeSelect.empty().append('<option value="">Loading...</option>');
        fuelTypeSelect.prop('disabled', true);
        
        if (vehicleModelId) {
            $.ajax({
                url: '{{ route("variants.get-fuel-types") }}',
                type: 'GET',
                data: { vehicle_model_id: vehicleModelId },
                beforeSend: function() {
                    console.log('Making AJAX request to load fuel types');
                },
                success: function(response) {
                    console.log('AJAX Response received:', response);
                    
                    fuelTypeSelect.empty();
                    
                    if (response.fuel_types && response.fuel_types.length > 0) {
                        // Add placeholder option
                        fuelTypeSelect.append('<option value="">Select fuel types</option>');
                        
                        // Add fuel type options
                        $.each(response.fuel_types, function(index, fuelType) {
                            fuelTypeSelect.append('<option value="' + fuelType.id + '">' + fuelType.name + '</option>');
                        });
                        
                        fuelTypeSelect.prop('disabled', false);
                        console.log('Added', response.fuel_types.length, 'fuel type options');
                    } else {
                        fuelTypeSelect.append('<option value="">No fuel types available for this model</option>');
                        console.log('No fuel types available for this vehicle model');
                    }
                    
                    // Refresh Select2
                    fuelTypeSelect.trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    fuelTypeSelect.empty().append('<option value="">Error loading fuel types</option>');
                }
            });
        } else {
            fuelTypeSelect.empty().append('<option value="">Select vehicle model first</option>');
            console.log('No vehicle model selected');
        }
    });

    // Form validation
    FormValidation.formValidation('#variantForm', {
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

    // Trigger initial load if there's an old value
    @if(old('vehicle_model_id'))
        $('#vehicle_model_select').trigger('change');
        setTimeout(function() {
            @if(old('fuel_type_ids'))
                var oldFuelTypes = {!! json_encode(old('fuel_type_ids')) !!};
                $('#fuel_type_select').val(oldFuelTypes).trigger('change');
            @endif
        }, 500);
    @endif
});
</script>
@endsection