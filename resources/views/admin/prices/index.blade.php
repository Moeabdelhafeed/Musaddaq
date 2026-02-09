@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . __('admin.prices') : env('APP_NAME_EN') . ' - ' . __('admin.prices'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">
    <!-- Success Message -->
    @if(session('success'))
        <div class="alert z-50 alert-success fixed top-5 end-5 w-max mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="alert z-50 alert-error fixed top-5 end-5 w-max mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ $error }}</span>
            </div>
        @endforeach
    @endif

    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.prices')}}</h1>
                    <p class="text-gray-600 mt-2">{{__('admin.manage_prices_and_values')}}</p>
                </div>
            </div>
        </div>

        <!-- Main Table -->
        <div class="card bg-white shadow-sm">
            <div class="card-body p-0">
                @if($prices->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="text-start font-semibold text-gray-700">{{__('admin.key')}}</th>
                                    <th class="text-start font-semibold text-gray-700">{{__('admin.label')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.value')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prices as $price)
                                    <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $price->id }}">
                                        <!-- Key -->
                                        <td class="font-mono text-sm text-gray-600">{{ $price->key }}</td>

                                        <!-- Label -->
                                        <td>
                                            <div class="font-medium text-gray-900">
                                                {{ __('admin.' . $price->key) }}
                                            </div>
                                        </td>

                                        <!-- Value -->
                                        <td class="text-center">
                                            <div class="view-mode">
                                                <div class="font-mono text-lg text-primary" id="value-{{ $price->id }}">
                                                    ${{ number_format($price->value, 3) }}
                                                </div>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="number"
                                                       id="edit-value-{{ $price->id }}"
                                                       value="{{ $price->value }}"
                                                       step="0.001"
                                                       min="0"
                                                       max="9999999999.999"
                                                       placeholder="{{ __('admin.enter_price_value') }}"
                                                       class="input input-bordered input-sm w-full text-center">
                                            </div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="text-center">
                                            <div class="flex justify-center flex-nowrap whitespace-nowrap gap-2">
                                                <!-- View Mode Actions -->
                                                <div class="view-mode">
                                                    <button class="button-outline button-sm"
                                                            title="{{__('admin.edit')}}"
                                                            onclick="toggleEditMode({{ $price->id }})">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <!-- Edit Mode Actions -->
                                                <div class="edit-mode hidden">
                                                    <div class="flex gap-2">
                                                        <button class="button button-sm"
                                                                title="{{ __('admin.save') }}"
                                                                onclick="saveChanges({{ $price->id }})">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        </button>
                                                        <button class="button-outline button-sm"
                                                                title="{{ __('admin.cancel') }}"
                                                                onclick="cancelEdit({{ $price->id }})">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_prices_found')}}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{__('admin.prices_will_be_available_once_seeded')}}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// Inline editing functionality
let originalData = {};

function toggleEditMode(priceId) {
    const row = document.getElementById(`row-${priceId}`);
    const viewModeElements = row.querySelectorAll('.view-mode');
    const editModeElements = row.querySelectorAll('.edit-mode');

    // Store original data for cancel functionality
    originalData[priceId] = {
        value: document.getElementById(`value-${priceId}`).textContent.trim().replace('$', '').replace(',', '')
    };

    // Switch to edit mode
    viewModeElements.forEach(el => el.classList.add('hidden'));
    editModeElements.forEach(el => el.classList.remove('hidden'));

    // Focus on input
    document.getElementById(`edit-value-${priceId}`).focus();
}

function cancelEdit(priceId) {
    const row = document.getElementById(`row-${priceId}`);
    const viewModeElements = row.querySelectorAll('.view-mode');
    const editModeElements = row.querySelectorAll('.edit-mode');

    // Restore original data
    if (originalData[priceId]) {
        document.getElementById(`edit-value-${priceId}`).value = originalData[priceId].value;
    }

    // Switch back to view mode
    viewModeElements.forEach(el => el.classList.remove('hidden'));
    editModeElements.forEach(el => el.classList.add('hidden'));

    // Clear stored data
    delete originalData[priceId];
}

function saveChanges(priceId) {
    const value = document.getElementById(`edit-value-${priceId}`).value.trim();

    // Basic validation
    if (!value || isNaN(value) || parseFloat(value) < 0) {
        alert('Please enter a valid price value');
        return;
    }

    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/prices/${priceId}`;

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';

    const valueField = document.createElement('input');
    valueField.type = 'hidden';
    valueField.name = 'value';
    valueField.value = value;

    form.appendChild(csrfToken);
    form.appendChild(methodField);
    form.appendChild(valueField);

    // Show loading state
    const saveBtn = document.querySelector(`button[onclick="saveChanges(${priceId})"]`);
    const originalSaveContent = saveBtn.innerHTML;
    saveBtn.innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
    saveBtn.disabled = true;

    // Submit form
    document.body.appendChild(form);
    form.submit();
}
</script>

@endsection