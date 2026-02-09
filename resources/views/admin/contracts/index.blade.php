@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.contracts') : env('APP_NAME_EN') . ' - ' . __('admin.contracts'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

<div class="max-w-7xl mx-auto">
	<!-- Header Section -->
	<div class="mb-8">
		<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
			<div>
				<h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.contracts')}}</h1>
				<p class="text-gray-600 mt-2">{{__('admin.manage_contracts_and_their_details')}}</p>
			</div>
			
			
		</div>
	</div>
	<!-- Search and Filter Section -->
	<div class="card bg-white shadow-sm mb-6 mx-2 sm:mx-0">
		<div class="card-body p-4 sm:p-6">
			<form method="GET" class="space-y-4 sm:space-y-0 sm:flex sm:flex-wrap sm:gap-4 sm:items-end">
				<div class="form-control flex-1">
					<label class="label">
						<span class="label-text font-medium flex items-center gap-2">
							{{__('admin.search_contracts')}}
						</span>
					</label>
					<input type="text" name="title" value="{{ $request->title }}"
							placeholder="{{__('admin.search_contracts')}}"
							class="input input-bordered w-full {{ $request->filled('title') ? 'input-primary' : '' }}">
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.governorate') }}</span></label>
					<select name="governorate_id" class="select select-bordered w-full {{ $request->filled('governorate_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_governorates') }}</option>
						@foreach($governorates as $gov)
							<option value="{{ $gov->id }}" {{ (int)$request->governorate_id === $gov->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($gov->name_ar ?? $gov->name) : ($gov->name ?? $gov->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.district') }}</span></label>
					<select name="district_id" class="select select-bordered w-full {{ $request->filled('district_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_districts') }}</option>
						@foreach($districts as $district)
							<option value="{{ $district->id }}" {{ (int)$request->district_id === $district->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($district->name_ar ?? $district->name) : ($district->name ?? $district->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.village') }}</span></label>
					<select name="village_id" class="select select-bordered w-full {{ $request->filled('village_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_villages') }}</option>
						@foreach($villages as $village)
							<option value="{{ $village->id }}" {{ (int)$request->village_id === $village->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($village->name_ar ?? $village->name) : ($village->name ?? $village->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.plot') }}</span></label>
					<select name="plot_id" class="select select-bordered w-full {{ $request->filled('plot_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_plots') }}</option>
						@foreach($plots as $plot)
							<option value="{{ $plot->id }}" {{ (int)$request->plot_id === $plot->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($plot->name_ar ?? $plot->name) : ($plot->name ?? $plot->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.neighborhoods') }}</span></label>
					<select name="neighborhood_id" class="select select-bordered w-full {{ $request->filled('neighborhood_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_neighborhoods') }}</option>
						@foreach($neighborhoods as $n)
							<option value="{{ $n->id }}" {{ (int)$request->neighborhood_id === $n->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($n->name_ar ?? $n->name) : ($n->name ?? $n->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.asset_type') }}</span></label>
					<select name="asset_type_id" class="select select-bordered w-full {{ $request->filled('asset_type_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all_asset_types') }}</option>
						@foreach($assetTypes as $assetType)
							<option value="{{ $assetType->id }}" {{ (int)$request->asset_type_id === $assetType->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($assetType->name_ar ?? $assetType->name) : ($assetType->name ?? $assetType->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.type') }}</span></label>
					<select name="type_id" class="select select-bordered w-full {{ $request->filled('type_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all') }} {{ __('admin.types') }}</option>
						@foreach($types as $type)
							<option value="{{ $type->id }}" {{ (int)$request->type_id === $type->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($type->name_ar ?? $type->name) : ($type->name ?? $type->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.start_date') }}</span></label>
					<input type="date" name="start_date" value="{{ $request->start_date }}" class="input input-bordered w-full {{ $request->filled('start_date') ? 'input-primary' : '' }}">
				</div>

				
				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.duration_years') }}</span></label>
					<select name="duration_years" class="select select-bordered w-full {{ $request->filled('duration_years') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all') }}</option>
						@for($y = 1; $y <= 10; $y++)
							<option value="{{ $y }}" {{ (string)$request->duration_years === (string)$y ? 'selected' : '' }}>{{ $y }} {{ $y == 1 ? __('admin.year') : __('admin.years') }}</option>
						@endfor
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.duration_months') }}</span></label>
					<select name="duration_months" class="select select-bordered w-full {{ $request->filled('duration_months') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all') }}</option>
						@for($m = 1; $m <= 11; $m++)
							<option value="{{ $m }}" {{ (string)$request->duration_months === (string)$m ? 'selected' : '' }}>{{ $m }} {{ $m == 1 ? __('admin.month') : __('admin.months') }}</option>
						@endfor
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.payment_term') }}</span></label>
					<select name="payment_term_id" class="select select-bordered w-full {{ $request->filled('payment_term_id') ? 'select-primary' : '' }}">
						<option value="">{{ __('admin.all') }}</option>
						@foreach($paymentTerms as $paymentTerm)
							<option value="{{ $paymentTerm->id }}" {{ (int)$request->payment_term_id === $paymentTerm->id ? 'selected' : '' }}>
								{{ session('locale') == 'ar' ? ($paymentTerm->name_ar ?? $paymentTerm->name) : ($paymentTerm->name ?? $paymentTerm->name_ar) }}
							</option>
						@endforeach
					</select>
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.payment_amount') }}</span></label>
					<input type="number" step="0.01" name="payment_amount" value="{{ $request->payment_amount }}" min="0" class="input input-bordered w-full {{ $request->filled('payment_amount') ? 'input-primary' : '' }}">
				</div>

				<div class="form-control w-full sm:w-48">
					<label class="label"><span class="label-text font-medium">{{ __('admin.status') }}</span></label>
					<select name="status" class="select select-bordered w-full {{ $request->filled('status') && $request->status !== 'null' ? 'select-primary' : '' }}">
						<option value="null" {{ $request->status === 'null' ? 'selected' : '' }}>{{ __('admin.all') }}</option>
						<option value="pending" {{ $request->status === 'pending' ? 'selected' : '' }}>{{ __('admin.pending') }}</option>
						<option value="not_started" {{ $request->status === 'not_started' ? 'selected' : '' }}>{{ __('admin.not_started') }}</option>
						<option value="under_review" {{ $request->status === 'under_review' ? 'selected' : '' }}>{{ __('admin.under_review') }}</option>
						<option value="active" {{ $request->status === 'active' ? 'selected' : '' }}>{{ __('admin.active') }}</option>
						<option value="declined" {{ $request->status === 'declined' ? 'selected' : '' }}>{{ __('admin.declined') }}</option>
						<option value="terminated" {{ $request->status === 'terminated' ? 'selected' : '' }}>{{ __('admin.terminated') }}</option>
						<option value="completed" {{ $request->status === 'completed' ? 'selected' : '' }}>{{ __('admin.completed') }}</option>
					</select>
				</div>

				<div class="form-control w-full sm:w-32">
					<label class="label">
						<span class="label-text font-medium flex items-center gap-2">
							{{__('admin.sort')}}
						</span>
					</label>
					<select name="sort" class="select select-bordered focus:outline-none w-full sm:w-auto {{ $request->sort && $request->sort !== 'desc' ? 'select-primary' : '' }}">
						<option value="desc" {{ $request->sort === 'desc' ? 'selected' : '' }}>{{__('admin.newest')}}</option>
						<option value="asc" {{ $request->sort === 'asc' ? 'selected' : '' }}>{{__('admin.oldest')}}</option>
					</select>
				</div>

				<div class="form-control w-full sm:w-32">
					<label class="label">
						<span class="label-text font-medium flex items-center gap-2">
							{{__('admin.per_page')}}
							@if($request->paginate && $request->paginate != 10)
								<span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
							@endif
						</span>
					</label>
					<select name="paginate" class="select select-bordered w-full sm:w-auto {{ $request->paginate && $request->paginate != 10 ? 'select-primary' : '' }}">
						<option value="10" {{ $request->paginate == 10 ? 'selected' : '' }}>10</option>
						<option value="25" {{ $request->paginate == 25 ? 'selected' : '' }}>25</option>
						<option value="50" {{ $request->paginate == 50 ? 'selected' : '' }}>50</option>
					</select>
				</div>

				<div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
					<button type="submit" class="button w-full sm:w-auto">{{__('admin.search')}}</button>
					<a href="{{ route('admin.contracts.index') }}" class="button-outline w-full sm:w-auto text-center">{{__('admin.clear')}}</a>
				</div>
			</form>

			<!-- Active Filters Display -->
			@php
				$activeFilters = [];
				if ($request->filled('title')) {
					$activeFilters[] = ['label' => __('admin.search') . ': "' . $request->title . '"', 'param' => 'title'];
				}
				if ($request->filled('governorate_id')) {
					$gov = $governorates->firstWhere('id', (int) $request->governorate_id);
					$govName = $gov ? (session('locale') == 'ar' ? ($gov->name_ar ?? $gov->name) : ($gov->name ?? $gov->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.governorate') . ': ' . $govName, 'param' => 'governorate_id'];
				}
				if ($request->filled('district_id')) {
					$d = $districts->firstWhere('id', (int) $request->district_id);
					$dName = $d ? (session('locale') == 'ar' ? ($d->name_ar ?? $d->name) : ($d->name ?? $d->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.district') . ': ' . $dName, 'param' => 'district_id'];
				}
				if ($request->filled('village_id')) {
					$v = $villages->firstWhere('id', (int) $request->village_id);
					$vName = $v ? (session('locale') == 'ar' ? ($v->name_ar ?? $v->name) : ($v->name ?? $v->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.village') . ': ' . $vName, 'param' => 'village_id'];
				}
				if ($request->filled('plot_id')) {
					$p = $plots->firstWhere('id', (int) $request->plot_id);
					$pName = $p ? (session('locale') == 'ar' ? ($p->name_ar ?? $p->name) : ($p->name ?? $p->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.plot') . ': ' . $pName, 'param' => 'plot_id'];
				}
				if ($request->filled('neighborhood_id')) {
					$n = $neighborhoods->firstWhere('id', (int) $request->neighborhood_id);
					$nName = $n ? (session('locale') == 'ar' ? ($n->name_ar ?? $n->name) : ($n->name ?? $n->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.neighborhoods') . ': ' . $nName, 'param' => 'neighborhood_id'];
				}
				if ($request->filled('asset_type_id')) {
					$a = $assetTypes->firstWhere('id', (int) $request->asset_type_id);
					$aName = $a ? (session('locale') == 'ar' ? ($a->name_ar ?? $a->name) : ($a->name ?? $a->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.asset_type') . ': ' . $aName, 'param' => 'asset_type_id'];
				}
				if ($request->filled('type_id')) {
					$t = $types->firstWhere('id', (int) $request->type_id);
					$tName = $t ? (session('locale') == 'ar' ? ($t->name_ar ?? $t->name) : ($t->name ?? $t->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.type') . ': ' . $tName, 'param' => 'type_id'];
				}
				if ($request->filled('start_date')) {
					$activeFilters[] = ['label' => __('admin.start_date') . ': ' . $request->start_date, 'param' => 'start_date'];
				}
				if ($request->filled('duration_years')) {
					$activeFilters[] = ['label' => __('admin.duration_years') . ': ' . $request->duration_years . ' ' . ((int)$request->duration_years === 1 ? __('admin.year') : __('admin.years')), 'param' => 'duration_years'];
				}
				if ($request->filled('duration_months')) {
					$activeFilters[] = ['label' => __('admin.duration_months') . ': ' . $request->duration_months . ' ' . ((int)$request->duration_months === 1 ? __('admin.month') : __('admin.months')), 'param' => 'duration_months'];
				}
				if ($request->filled('payment_term_id')) {
					$pt = $paymentTerms->firstWhere('id', (int) $request->payment_term_id);
					$ptName = $pt ? (session('locale') == 'ar' ? ($pt->name_ar ?? $pt->name) : ($pt->name ?? $pt->name_ar)) : '-';
					$activeFilters[] = ['label' => __('admin.payment_term') . ': ' . $ptName, 'param' => 'payment_term_id'];
				}
				if ($request->filled('payment_amount')) {
					$activeFilters[] = ['label' => __('admin.payment_amount') . ': ' . $request->payment_amount, 'param' => 'payment_amount'];
				}
				if ($request->status && $request->status !== 'null') {
					$statusMap = [
						'pending' => __('admin.pending'),
						'not_started' => __('admin.not_started'),
						'under_review' => __('admin.under_review'),
						'active' => __('admin.active'),
						'declined' => __('admin.declined'),
						'terminated' => __('admin.terminated'),
						'completed' => __('admin.completed'),
					];
					$activeFilters[] = ['label' => __('admin.status') . ': ' . ($statusMap[$request->status] ?? $request->status), 'param' => 'status'];
				}
				if ($request->sort && $request->sort !== 'desc') {
					$activeFilters[] = ['label' => __('admin.sort') . ': ' . ($request->sort === 'asc' ? __('admin.oldest') : __('admin.newest')), 'param' => 'sort'];
				}
				if ($request->paginate && $request->paginate != 10) {
					$activeFilters[] = ['label' => __('admin.per_page') . ': ' . $request->paginate, 'param' => 'paginate'];
				}
			@endphp

			@if(count($activeFilters) > 0)
				<div class="mt-4 pt-4 border-t border-gray-200">
					<div class="flex flex-wrap items-center gap-2">
						<span class="text-sm font-medium text-gray-600">{{__('admin.active_filters')}}:</span>
						@foreach($activeFilters as $filter)
							<div class="badge badge-primary gap-2">
								{{ $filter['label'] }}
								<a href="{{ request()->fullUrlWithQuery(array_merge(request()->query(), [$filter['param'] => null])) }}"
									class="text-primary-content hover:text-primary-content/80 ms-1">
									<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
									</svg>
								</a>
							</div>
						@endforeach
						@if(count($activeFilters) > 1)
							<a href="{{ route('admin.contracts.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline ms-2">
								{{__('admin.clear_all')}}
							</a>
						@endif
					</div>
				</div>
			@endif
		</div>
	</div>

	<!-- Statistics Cards -->
	<div class="grid grid-cols-2  gap-4 sm:gap-6 mb-8 mx-2 sm:mx-0">
		<div class="stat bg-white rounded-lg shadow-sm p-4">
			<div class="stat-figure text-primary">
				<svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
				</svg>
			</div>
			@php $totalContracts = isset($stats) && $stats instanceof \Illuminate\Support\Collection ? $stats->count() : ($stats['total'] ?? 0); @endphp
			<div class="stat-title text-xs sm:text-sm">{{__('admin.total_contracts')}}</div>
			<div class="stat-value text-primary text-lg sm:text-2xl">{{ $totalContracts }}</div>
		</div>

		<div class="stat bg-white rounded-lg shadow-sm p-4">
			<div class="stat-figure text-info">
				<svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
				</svg>
			</div>
			<div class="stat-title text-xs sm:text-sm">{{__('admin.this_page')}}</div>
			<div class="stat-value text-info text-lg sm:text-2xl">{{ $contracts->count() }}</div>
		</div>
	</div>

	<!-- Main Table - Desktop View -->
	<div class="card bg-white shadow-sm hidden lg:block">
		<div class="card-body p-0">
			@if($contracts->count() > 0)
				<div class="overflow-x-auto">
					<table class="table table-zebra w-full">
						<thead>
							<tr class="bg-gray-50">
								<th class="text-start font-semibold text-gray-700">{{__('admin.id')}}</th>
								<th class="text-start font-semibold text-gray-700">{{__('admin.owner')}}</th>
								<th class="text-start font-semibold text-gray-700">{{__('admin.tenant')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.start_date')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.end_date')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.type')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.status')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.duration')}}</th>
								<th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
							</tr>
						</thead>
						<tbody>
							@foreach($contracts as $contract)
								<tr class="hover:bg-gray-50 transition-colors" id="row-{{ $contract->id }}">
									<td class="font-mono text-sm text-gray-600">#{{ $contract->id }}</td>
									<td>
										<div class="font-medium text-gray-900">{{ optional($contract->owner)->name }}</div>
										<div class="text-sm text-gray-600">{{ $contract->owner_phone_number }}</div>
										@if(optional($contract->owner)->national_id)
											<div class="text-xs text-gray-500">{{ __('admin.national_id') }}: {{ optional($contract->owner)->national_id }}</div>
										@endif
									</td>
									<td>
										<div class="font-medium text-gray-900">{{ optional($contract->tenant)->name }}</div>
										<div class="text-sm text-gray-600">{{ $contract->tenant_phone_number }}</div>
										@if(optional($contract->tenant)->national_id)
											<div class="text-xs text-gray-500">{{ __('admin.national_id') }}: {{ optional($contract->tenant)->national_id }}</div>
										@endif
									</td>
									<td class="text-center text-sm text-gray-900">
										{{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') : '-' }}
									</td>
									<td class="text-center text-sm text-gray-900">
										@php
											$endDate = $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->addMonths($contract->duration)->format('M d, Y') : '-';
										@endphp
										{{ $endDate }}
									</td>
									<td class="text-center text-sm text-gray-900">
										{{ optional($contract->type)->name ? (session('locale') == 'ar' ? (optional($contract->type)->name_ar ?? optional($contract->type)->name) : (optional($contract->type)->name ?? optional($contract->type)->name_ar)) : '-' }}
									</td>
									<td class="text-center">
										@php 
											$statusClass = match($contract->status){
												'active' => 'badge-success',
												'pending' => 'badge-warning',
												'not_started' => 'badge-secondary',
												'under_review' => 'badge-info',
												'declined' => 'badge-error',
												'terminated' => 'badge-neutral',
												'completed' => 'badge-primary',
												default => 'badge-ghost'
											};
											
											// Check if there's a termination request
											$hasTerminationRequest = $contract->terminate && $contract->status === 'active';
										@endphp
										<div class="flex flex-col gap-1 items-center">
											<div class="badge {{ $statusClass }} whitespace-nowrap">{{ __('admin.' . $contract->status) }}</div>
											@if($hasTerminationRequest)
												@php
													$terminatedBy = '';
													if($contract->terminate->owner_terminated && $contract->terminate->tenant_terminated) {
														$terminatedBy = __('admin.both_parties');
													} elseif($contract->terminate->owner_terminated) {
														$terminatedBy = __('admin.owner');
													} elseif($contract->terminate->tenant_terminated) {
														$terminatedBy = __('admin.tenant');
													}
												@endphp
												<div class="badge badge-warning badge-sm whitespace-nowrap text-xs">
													{{ __('admin.termination_requested_by') }} {{ $terminatedBy }}
												</div>
											@endif
										</div>
									</td>
									<td class="text-center text-sm text-gray-900">
										@php
											$years = floor($contract->duration / 12);
											$months = $contract->duration % 12;
											$durationText = '';
											if ($years > 0) {
												$durationText .= $years . ' ' . ($years == 1 ? __('admin.year') : __('admin.years'));
											}
											if ($months > 0) {
												if ($years > 0) $durationText .= ', ';
												$durationText .= $months . ' ' . ($months == 1 ? __('admin.month') : __('admin.months'));
											}
										@endphp
										{{ $durationText ?: $contract->duration . ' ' . __('admin.months') }}
									</td>
									<td class="text-center">
										<div class="flex justify-center gap-2">
											<button class="button-outline button-sm view-contract-btn"
													data-contract-id="{{ $contract->id }}"
													data-contract="{{ $contract->toJson() }}"
													title="{{__('admin.view_details')}}">
												<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268-2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
												</svg>
											</button>
											<button class="button-outline button-sm view-payments-btn"
													data-contract-id="{{ $contract->id }}"
													data-payments="{{ $contract->payments->toJson() }}"
													data-contract-info="{{ json_encode(['id' => $contract->id, 'owner' => optional($contract->owner)->name, 'tenant' => optional($contract->tenant)->name]) }}"
													title="{{__('admin.view_payments')}}">
												<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
												</svg>
											</button>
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
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
					</svg>
					<h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_contracts_found')}}</h3>
					<p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_a_new_contract')}}</p>
				</div>
			@endif
		</div>
	</div>

	<!-- Mobile Cards View -->
	<div class="lg:hidden">
		@if($contracts->count() > 0)
			<div class="space-y-4 px-2">
				@foreach($contracts as $contract)
					@php 
						$statusClass = match($contract->status){
							'active' => 'badge-success',
							'pending' => 'badge-warning',
							'not_started' => 'badge-secondary',
							'under_review' => 'badge-info',
							'declined' => 'badge-error',
							'terminated' => 'badge-neutral',
							'completed' => 'badge-primary',
							default => 'badge-ghost'
						};
					@endphp
					<div class="card bg-white shadow-sm" id="mobile-row-{{ $contract->id }}">
						<div class="card-body p-4 sm:p-6">
							<!-- Header with ID and Status -->
							<div class="flex justify-between items-start mb-4">
								<div class="flex items-center gap-2">
									<span class="font-mono text-sm text-gray-600">#{{ $contract->id }}</span>
									<div class="badge {{ $statusClass }}">{{ __('admin.' . $contract->status) }}</div>
								</div>
								<div class="text-xs text-gray-500">{{ $contract->created_at->format('M d, Y') }}</div>
							</div>

							<!-- Owner Info -->
							<div class="space-y-3 mb-4">
								<div>
									<label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.owner')}}</label>
									<div class="font-medium text-gray-900">{{ optional($contract->owner)->name }}</div>
									<div class="text-sm text-gray-600">{{ $contract->owner_phone_number }}</div>
									@if(optional($contract->owner)->national_id)
										<div class="text-xs text-gray-500">{{ __('admin.national_id') }}: {{ optional($contract->owner)->national_id }}</div>
									@endif
								</div>

								<div>
									<label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.tenant')}}</label>
									<div class="font-medium text-gray-900">{{ optional($contract->tenant)->name }}</div>
									<div class="text-sm text-gray-600">{{ $contract->tenant_phone_number }}</div>
									@if(optional($contract->tenant)->national_id)
										<div class="text-xs text-gray-500">{{ __('admin.national_id') }}: {{ optional($contract->tenant)->national_id }}</div>
									@endif
								</div>
							</div>

							<!-- Dates -->
							<div class="flex items-center justify-between mb-4">
								<div>
									<span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.start_date')}}</span>
									<div class="mt-1 text-sm text-gray-900">
										{{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') : '-' }}
									</div>
								</div>

								<div>
									<span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.end_date')}}</span>
									<div class="mt-1 text-sm text-gray-900">
										@php
											$endDate = $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->addMonths($contract->duration)->format('M d, Y') : '-';
										@endphp
										{{ $endDate }}
									</div>
								</div>
							</div>

							<!-- Status and Duration -->
							<div class="flex items-center justify-between mb-4">
								<div>
									<span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.status')}}</span>
									<div class="mt-1 flex flex-col gap-1">
										@php 
											// Check if there's a termination request
											$hasTerminationRequest = $contract->terminate && $contract->status === 'active';
										@endphp
										<div class="badge {{ $statusClass }} whitespace-nowrap">{{ __('admin.' . $contract->status) }}</div>
										@if($hasTerminationRequest)
											@php
												$terminatedBy = '';
												if($contract->terminate->owner_terminated && $contract->terminate->tenant_terminated) {
													$terminatedBy = __('admin.both_parties');
												} elseif($contract->terminate->owner_terminated) {
													$terminatedBy = __('admin.owner');
												} elseif($contract->terminate->tenant_terminated) {
													$terminatedBy = __('admin.tenant');
												}
											@endphp
											<div class="badge badge-warning badge-sm whitespace-nowrap text-xs">
												{{ __('admin.termination_requested_by') }} {{ $terminatedBy }}
											</div>
										@endif
									</div>
								</div>

								<div>
									<span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.duration')}}</span>
									<div class="mt-1 text-sm text-gray-900">
										@php
											$years = floor($contract->duration / 12);
											$months = $contract->duration % 12;
											$durationText = '';
											if ($years > 0) {
												$durationText .= $years . ' ' . ($years == 1 ? __('admin.year') : __('admin.years'));
											}
											if ($months > 0) {
												if ($years > 0) $durationText .= ', ';
												$durationText .= $months . ' ' . ($months == 1 ? __('admin.month') : __('admin.months'));
											}
										@endphp
										{{ $durationText ?: $contract->duration . ' ' . __('admin.months') }}
									</div>
								</div>
							</div>

							<!-- Actions -->
							<div class="flex justify-end gap-2 mt-4">
								<!-- View Mode Actions -->
								<div class="view-mode flex gap-2 flex-wrap">
									<button class="button-outline button-sm view-contract-btn"
											data-contract-id="{{ $contract->id }}"
											data-contract="{{ $contract->toJson() }}"
											title="{{__('admin.view_details')}}">
										<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268-2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
										</svg>
									</button>
									<button class="button-outline button-sm view-payments-btn"
											data-contract-id="{{ $contract->id }}"
											data-payments="{{ $contract->payments->toJson() }}"
											data-contract-info="{{ json_encode(['id' => $contract->id, 'owner' => optional($contract->owner)->name, 'tenant' => optional($contract->tenant)->name]) }}"
											title="{{__('admin.view_payments')}}">
										<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			</div>
		@else
			<div class="text-center py-12">
				<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
				</svg>
				<h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_contracts_found')}}</h3>
				<p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_a_new_contract')}}</p>
				<div class="mt-6">
					<button class="button mx-auto">
						<svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
						</svg>
						{{__('admin.add_contract')}}
					</button>
				</div>
			</div>
		@endif
	</div>

	<!-- Pagination -->
	@if($contracts->hasPages())
		<div class="mt-8 mx-2 sm:mx-0">
			<div class="card bg-white shadow-sm">
				<div class="card-body p-4 sm:p-6">
					<div class="flex flex-col sm:flex-row justify-between items-center gap-4">
						<!-- Pagination Info -->
						<div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
							{{__('admin.showing')}} {{ $contracts->firstItem() ?? 0 }} {{__('admin.to')}} {{ $contracts->lastItem() ?? 0 }}
							{{__('admin.of')}} {{ $contracts->total() }} {{__('admin.results')}}
						</div>

						<!-- Custom Pagination Links -->
						<div class="flex justify-center">
							{{ $contracts->appends(request()->query())->links('vendor.pagination.custom') }}
						</div>
					</div>
				</div>
			</div>
		</div>
	@endif

</div>
</div>

<!-- Contract Details Modal -->
<div id="contractModal" class="fixed inset-0 bg-black/50 overflow-y-auto items-center justify-center h-full w-full hidden z-50">
    <div class="relative mx-auto p-5  w-11/12 max-w-4xl shadow-lg h-max max-h-[90svh] rounded-md overflow-y-auto bg-white">
        <div class="mt-3 relative">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">{{__('admin.contract_details')}}</h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600" title="{{__('admin.close')}}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="mt-4 space-y-6" id="contractDetailsContent">
                <!-- Contract Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.contract_information')}}</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.contract_id')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-contract-id"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.status')}}:</span>
                                <span class="text-sm" id="modal-contract-status"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.start_date')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-start-date"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.end_date')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-end-date"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.duration')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-duration"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.asset_number')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-asset-number"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.exact_location')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-exact-location"></span>
                            </div>
                            <div class="flex justify-between" id="modal-reason-type-container">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.reason_type')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-reason-type"></span>
                            </div>
                            <div class="flex justify-between" id="modal-reason-container">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.reason')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-reason"></span>
                            </div>
                            <div class="flex justify-between" id="modal-termination-request-container">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.termination_request')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-termination-request"></span>
                            </div>
                            <div class="flex justify-between" id="modal-termination-reason-container">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.termination_reason')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-termination-reason"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.payment_information')}}</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.payment_term')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-payment-term"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-600">{{__('admin.payment_amount')}}:</span>
                                <span class="text-sm text-gray-900" id="modal-payment-amount"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Owner Information -->
                <div class="border-t border-gray-200 pt-4">
                    <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.owner_information')}}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.name')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-owner-name"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.phone_number')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-owner-phone"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.national_id')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-owner-national-id"></span>
                                </div>
                            </div>
                        </div>
                        <div id="modal-owner-signature-container" class="hidden">
                            <span class="text-sm font-medium text-gray-600">{{__('admin.signature')}}:</span>
                            <div class="mt-2">
                                <img id="modal-owner-signature" class="max-w-32 max-h-16 border rounded" alt="{{__('admin.signature')}}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tenant Information -->
                <div class="border-t border-gray-200 pt-4">
                    <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.tenant_information')}}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.name')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-tenant-name"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.phone_number')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-tenant-phone"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-600">{{__('admin.national_id')}}:</span>
                                    <span class="text-sm text-gray-900" id="modal-tenant-national-id"></span>
                                </div>
                            </div>
                        </div>
                        <div id="modal-tenant-signature-container" class="hidden">
                            <span class="text-sm font-medium text-gray-600">{{__('admin.signature')}}:</span>
                            <div class="mt-2">
                                <img id="modal-tenant-signature" class="max-w-32 max-h-16 border rounded" alt="{{__('admin.signature')}}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Information -->
                <div class="border-t border-gray-200 pt-4">
                    <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.location_information')}}</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.governorate')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-governorate"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.district')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-district"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.village')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-village"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.plot')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-plot"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.neighborhoods')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-neighborhood"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.asset_type')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-asset-type"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">{{__('admin.type')}}:</span>
                            <p class="text-sm text-gray-900" id="modal-type"></p>
                        </div>
                    </div>
                </div>

                <!-- Contract Terms -->
                <div class="border-t border-gray-200 pt-4" id="modal-terms-container">
                    <h4 class="text-md font-semibold text-gray-800 mb-3">{{__('admin.contract_terms')}}</h4>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap" id="modal-terms"></p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end pt-4 border-t border-gray-200 mt-6">
                <button id="closeModalFooterBtn" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    {{__('admin.close')}}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Payments Modal -->
<div id="paymentsModal" class="fixed inset-0 bg-black/50 overflow-y-auto items-center justify-center h-full w-full hidden z-50">
    <div class="relative mx-auto p-5 w-11/12 max-w-4xl shadow-lg h-max max-h-[90svh] rounded-md overflow-y-auto bg-white">
        <div class="mt-3 relative">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">{{__('admin.payments')}}</h3>
                    <p class="text-sm text-gray-500 mt-1" id="payments-modal-subtitle"></p>
                </div>
                <button id="closePaymentsModalBtn" class="text-gray-400 hover:text-gray-600" title="{{__('admin.close')}}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="mt-4" id="paymentsContent">
                <!-- Payments will be dynamically loaded here -->
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end pt-4 border-t border-gray-200 mt-6">
                <button id="closePaymentsModalFooterBtn" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    {{__('admin.close')}}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Translation object for modal
const modalTranslations = {
    'year': '{{ __("admin.year") }}',
    'years': '{{ __("admin.years") }}',
    'month': '{{ __("admin.month") }}',
    'months': '{{ __("admin.months") }}',
    'payment_due_date': '{{ __("admin.payment_due_date") }}',
    'amount': '{{ __("admin.amount") }}',
    'status': '{{ __("admin.status") }}',
    'paid': '{{ __("admin.paid") }}',
    'paid_late': '{{ __("admin.paid_late") }}',
    'unpaid': '{{ __("admin.unpaid") }}',
    'active': '{{ __("admin.active") }}',
    'not_started': '{{ __("admin.not_started") }}',
    'pending': '{{ __("admin.pending") }}',
    'under_review': '{{ __("admin.under_review") }}',
    'declined': '{{ __("admin.declined") }}',
    'terminated': '{{ __("admin.terminated") }}',
    'completed': '{{ __("admin.completed") }}',
    'no_payments_found': '{{ __("admin.no_payments_found") }}',
    'payment': '{{ __("admin.payment") }}'
};

// Contract Modal Functionality
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('contractModal');
    const closeModalBtns = [document.getElementById('closeModalBtn'), document.getElementById('closeModalFooterBtn')];

    // Close modal when clicking close buttons
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', function() {

            modal.classList.add('hidden');
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Handle view contract button clicks
    document.querySelectorAll('.view-contract-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const contractData = JSON.parse(this.getAttribute('data-contract'));

            // Populate modal with contract data
            populateContractModal(contractData);
			modal.classList.add('flex');
            modal.classList.remove('hidden');
        });
    });

    function populateContractModal(contract) {
        // Basic contract info
        document.getElementById('modal-contract-id').textContent = contract.id;
        document.getElementById('modal-contract-status').innerHTML = getStatusBadge(contract.status);
        document.getElementById('modal-start-date').textContent = formatDate(contract.start_date);
        document.getElementById('modal-end-date').textContent = formatEndDate(contract.start_date, contract.duration);
        document.getElementById('modal-duration').textContent = formatDuration(contract.duration);
        document.getElementById('modal-asset-number').textContent = contract.asset_number || '-';
        document.getElementById('modal-exact-location').textContent = contract.exact_location || '-';

        // Reason info
        const reasonTypeContainer = document.getElementById('modal-reason-type-container');
        const reasonContainer = document.getElementById('modal-reason-container');
        const terminationRequestContainer = document.getElementById('modal-termination-request-container');
        const terminationReasonContainer = document.getElementById('modal-termination-reason-container');

        if (contract.reason) {
            // Determine reason type based on contract status
            let reasonType = '';
            if (contract.status === 'declined') {
                reasonType = '{{ __("admin.declined_reason") }}';
            } else if (contract.status === 'terminated') {
                reasonType = '{{ __("admin.terminated_reason") }}';
            }

            document.getElementById('modal-reason-type').textContent = reasonType;
            document.getElementById('modal-reason').textContent = contract.reason.reason || '-';

            reasonTypeContainer.classList.remove('hidden');
            reasonContainer.classList.remove('hidden');
        } else {
            reasonTypeContainer.classList.add('hidden');
            reasonContainer.classList.add('hidden');
        }

        // Termination request info
        if (contract.terminate && contract.status === 'active') {
            let terminatedBy = '';
            if (contract.terminate.owner_terminated && contract.terminate.tenant_terminated) {
                terminatedBy = '{{ __("admin.both_parties") }}';
            } else if (contract.terminate.owner_terminated) {
                terminatedBy = '{{ __("admin.owner") }}';
            } else if (contract.terminate.tenant_terminated) {
                terminatedBy = '{{ __("admin.tenant") }}';
            }

            document.getElementById('modal-termination-request').textContent = terminatedBy;
            
            // Show termination reason if available
            if (contract.reason && contract.reason.type === 'terminated') {
                document.getElementById('modal-termination-reason').textContent = contract.reason.reason || '-';
                terminationReasonContainer.classList.remove('hidden');
            } else {
                terminationReasonContainer.classList.add('hidden');
            }

            terminationRequestContainer.classList.remove('hidden');
        } else {
            terminationRequestContainer.classList.add('hidden');
            terminationReasonContainer.classList.add('hidden');
        }

        // Payment info
        document.getElementById('modal-payment-term').textContent = contract.payment_term ?
            (document.documentElement.lang === 'ar' ? contract.payment_term.name_ar : contract.payment_term.name) : '-';
        document.getElementById('modal-payment-amount').textContent = contract.payment_amount ?
            contract.payment_amount + ' JOD' : '-';

        // Owner info
        document.getElementById('modal-owner-name').textContent = contract.owner ? contract.owner.name : '-';
        document.getElementById('modal-owner-phone').textContent = contract.owner_phone_number || '-';
        document.getElementById('modal-owner-national-id').textContent = contract.owner ? (contract.owner.national_id || '-') : '-';

        // Owner signature
        const ownerSigContainer = document.getElementById('modal-owner-signature-container');
        if (contract.owner_signature) {
            document.getElementById('modal-owner-signature').src = contract.owner_signature;
            ownerSigContainer.classList.remove('hidden');
        } else {
            ownerSigContainer.classList.add('hidden');
        }

        // Tenant info
        document.getElementById('modal-tenant-name').textContent = contract.tenant ? contract.tenant.name : '-';
        document.getElementById('modal-tenant-phone').textContent = contract.tenant_phone_number || '-';
        document.getElementById('modal-tenant-national-id').textContent = contract.tenant ? (contract.tenant.national_id || '-') : '-';

        // Tenant signature
        const tenantSigContainer = document.getElementById('modal-tenant-signature-container');
        if (contract.tenant_signature) {
            document.getElementById('modal-tenant-signature').src = contract.tenant_signature;
            tenantSigContainer.classList.remove('hidden');
        } else {
            tenantSigContainer.classList.add('hidden');
        }

        // Location info
        document.getElementById('modal-governorate').textContent = contract.governorate ?
            (document.documentElement.lang === 'ar' ? (contract.governorate.name_ar || contract.governorate.name) : (contract.governorate.name || contract.governorate.name_ar)) : '-';
        document.getElementById('modal-district').textContent = contract.district ?
            (document.documentElement.lang === 'ar' ? (contract.district.name_ar || contract.district.name) : (contract.district.name || contract.district.name_ar)) : '-';
        document.getElementById('modal-village').textContent = contract.village ?
            (document.documentElement.lang === 'ar' ? (contract.village.name_ar || contract.village.name) : (contract.village.name || contract.village.name_ar)) : '-';
        document.getElementById('modal-plot').textContent = contract.plot ?
            (document.documentElement.lang === 'ar' ? (contract.plot.name_ar || contract.plot.name) : (contract.plot.name || contract.plot.name_ar)) : '-';
        document.getElementById('modal-neighborhood').textContent = contract.neighborhood ?
            (document.documentElement.lang === 'ar' ? (contract.neighborhood.name_ar || contract.neighborhood.name) : (contract.neighborhood.name || contract.neighborhood.name_ar)) : '-';
        document.getElementById('modal-asset-type').textContent = contract.asset_type ?
            (document.documentElement.lang === 'ar' ? (contract.asset_type.name_ar || contract.asset_type.name) : (contract.asset_type.name || contract.asset_type.name_ar)) : '-';
        document.getElementById('modal-type').textContent = contract.type ?
            (document.documentElement.lang === 'ar' ? (contract.type.name_ar || contract.type.name) : (contract.type.name || contract.type.name_ar)) : '-';

        // Contract terms
        const termsContainer = document.getElementById('modal-terms-container');
        if (contract.terms && Array.isArray(contract.terms) && contract.terms.length > 0) {
            const termsElement = document.getElementById('modal-terms');
            const termsHtml = contract.terms
                .map((term, i) => `${i + 1}. ${term}`)
                .join('<br>');
            termsElement.innerHTML = termsHtml;
            termsContainer.classList.remove('hidden');
        } else {
            termsContainer.classList.add('hidden');
        }

    }

    function getStatusBadge(status) {
        const statusClasses = {
            'active': 'badge-success',
            'pending': 'badge-warning',
            'not_started': 'badge-secondary',
            'under_review': 'badge-info',
            'declined': 'badge-error',
            'terminated': 'badge-neutral',
            'completed': 'badge-primary'
        };

        const statusClass = statusClasses[status] || 'badge-ghost';
        // Map status to translated label or human readable
        let statusLabel = status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
        if (status === 'not_started') statusLabel = modalTranslations.not_started || statusLabel;
        if (status === 'active') statusLabel = modalTranslations.active || statusLabel;
        if (status === 'pending') statusLabel = modalTranslations.pending || statusLabel;
        if (status === 'under_review') statusLabel = modalTranslations.under_review || statusLabel;
        if (status === 'declined') statusLabel = modalTranslations.declined || statusLabel;
        if (status === 'terminated') statusLabel = modalTranslations.terminated || statusLabel;
        if (status === 'completed') statusLabel = modalTranslations.completed || statusLabel;
        
        return `<span class="badge ${statusClass}">${statusLabel}</span>`;
    }

    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatDuration(months) {
        if (!months) return '-';
        const years = Math.floor(months / 12);
        const remainingMonths = months % 12;

        let duration = '';
        if (years > 0) {
            duration += years + ' ' + (years === 1 ? modalTranslations.year : modalTranslations.years);
        }
        if (remainingMonths > 0) {
            if (years > 0) duration += ', ';
            duration += remainingMonths + ' ' + (remainingMonths === 1 ? modalTranslations.month : modalTranslations.months);
        }
        return duration || months + ' ' + modalTranslations.months;
    }

    function formatEndDate(startDateString, months) {
        if (!startDateString || !months) return '-';
        const startDate = new Date(startDateString);
        const endDate = new Date(startDate);
        endDate.setMonth(endDate.getMonth() + months);
        return endDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    // Payments Modal Functionality
    const paymentsModal = document.getElementById('paymentsModal');
    const closePaymentsModalBtns = [document.getElementById('closePaymentsModalBtn'), document.getElementById('closePaymentsModalFooterBtn')];

    // Close payments modal when clicking close buttons
    closePaymentsModalBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            paymentsModal.classList.add('hidden');
            paymentsModal.classList.remove('flex');
        });
    });

    // Close payments modal when clicking outside
    paymentsModal.addEventListener('click', function(e) {
        if (e.target === paymentsModal) {
            paymentsModal.classList.add('hidden');
            paymentsModal.classList.remove('flex');
        }
    });

    // Handle view payments button clicks
    document.querySelectorAll('.view-payments-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const paymentsData = JSON.parse(this.getAttribute('data-payments'));
            const contractInfo = JSON.parse(this.getAttribute('data-contract-info'));

            // Populate modal with payments data
            populatePaymentsModal(paymentsData, contractInfo);
            paymentsModal.classList.add('flex');
            paymentsModal.classList.remove('hidden');
        });
    });

    function populatePaymentsModal(payments, contractInfo) {
        // Set subtitle
        document.getElementById('payments-modal-subtitle').textContent = 
            `{{ __('admin.contract_id') }}: #${contractInfo.id} - {{ __('admin.owner') }}: ${contractInfo.owner || '-'} - {{ __('admin.tenant') }}: ${contractInfo.tenant || '-'}`;

        const paymentsContent = document.getElementById('paymentsContent');
        
        if (!payments || payments.length === 0) {
            paymentsContent.innerHTML = `
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">${modalTranslations.no_payments_found}</h3>
                </div>
            `;
            return;
        }

        // Create payments table
        let paymentsHtml = `
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="text-start font-semibold text-gray-700">#</th>
                            <th class="text-start font-semibold text-gray-700">${modalTranslations.payment_due_date}</th>
                            <th class="text-start font-semibold text-gray-700">${modalTranslations.amount}</th>
                            <th class="text-center font-semibold text-gray-700">${modalTranslations.status}</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        payments.forEach((payment, index) => {
            let statusBadge = '';
            switch(payment.status) {
                case 'paid':
                    statusBadge = `<span class="badge badge-success">${modalTranslations.paid}</span>`;
                    break;
                case 'paid_late':
                    statusBadge = `<span class="badge badge-warning">${modalTranslations.paid_late}</span>`;
                    break;
                case 'active':
                    statusBadge = `<span class="badge badge-info">${modalTranslations.active}</span>`;
                    break;
                case 'unpaid':
                    statusBadge = `<span class="badge badge-error">${modalTranslations.unpaid}</span>`;
                    break;
                default:
                    statusBadge = `<span class="badge badge-ghost">${payment.status}</span>`;
            }
            
            paymentsHtml += `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="font-mono text-sm text-gray-600">${index + 1}</td>
                    <td class="text-sm text-gray-900">${formatDate(payment.end_date)}</td>
                    <td class="text-sm text-gray-900 font-medium">${payment.amount} JOD</td>
                    <td class="text-center">${statusBadge}</td>
                </tr>
            `;
        });

        paymentsHtml += `
                    </tbody>
                </table>
            </div>
        `;

        // Add summary
        const totalAmount = payments.reduce((sum, p) => sum + parseFloat(p.amount), 0);
        const paidCount = payments.filter(p => p.status === 'paid' || p.status === 'paid_late').length;
        const unpaidCount = payments.length - paidCount;

        paymentsHtml += `
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="stat bg-gray-50 rounded-lg shadow-sm p-4">
                    <div class="stat-title text-xs">{{ __('admin.total_payments') }}</div>
                    <div class="stat-value text-primary text-lg">${payments.length}</div>
                </div>
                <div class="stat bg-gray-50 rounded-lg shadow-sm p-4">
                    <div class="stat-title text-xs">{{ __('admin.total_amount') }}</div>
                    <div class="stat-value text-info text-lg">${totalAmount.toFixed(2)} JOD</div>
                </div>
            </div>
        `;

        paymentsContent.innerHTML = paymentsHtml;
    }
});
</script>

@endsection
