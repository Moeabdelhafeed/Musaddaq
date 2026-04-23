<div>
    <aside
		class="group flex flex-col items-center bg-white z-50 text-gray-700 shadow-md h-screen w-16 hover:w-64 fixed start-0 transition-all duration-300 ease-in-out">
		<!-- Side Nav Bar-->

		<div class="h-16 flex items-center w-full">
			<!-- Logo Section -->
			<a class="h-6 w-6 mx-auto" href="{{ route('admin.dashboard') }}">
				<img
					class="h-6 w-6 mx-auto"
					src="{{ asset('images/brand/logo.png') }}"
					alt="svelte logo" />
			</a>
		</div>

		<ul class="flex-1 w-full">
			<!-- Dashboard Section -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.dashboard') }}"
					class="{{ request()->routeIs('admin.dashboard') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<polyline
							points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
						<path
							d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0
							2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0
							0-1.79 1.11z"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.dashboard') }}</span>
				</a>
			</li>

			<!-- Locations Dropdown -->
			<li class="relative">
				<button
					type="button"
					class="dropdown-toggle h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary hover:bg-gray-100 transition-all duration-300 {{ request()->routeIs(['admin.governorates.*', 'admin.districts.*', 'admin.villages.*', 'admin.plots.*', 'admin.neighborhoods.*']) ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }}"
					onclick="toggleDropdown('locations')">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
						<circle cx="12" cy="10" r="3"></circle>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.locations') }}</span>
					<svg
						class="h-4 w-4 ms-auto hidden group-hover:block transition-all duration-300 dropdown-arrow"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<polyline points="6 9 12 15 18 9"></polyline>
					</svg>
				</button>
				<ul id="locations-dropdown" class="accordion-menu hidden ps-6 space-y-1">
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.governorates.index') }}"
							class="{{ request()->routeIs('admin.governorates.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9,22 9,12 15,12 15,22"></polyline>
							</svg>
							<span class="text-sm">{{ __('admin.governorates') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.districts.index') }}"
							class="{{ request()->routeIs('admin.districts.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
								<line x1="9" y1="9" x2="15" y2="15"></line>
								<line x1="15" y1="9" x2="9" y2="15"></line>
							</svg>
							<span class="text-sm">{{ __('admin.districts') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.villages.index') }}"
							class="{{ request()->routeIs('admin.villages.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
								<circle cx="12" cy="10" r="3"></circle>
							</svg>
							<span class="text-sm">{{ __('admin.villages') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.plots.index') }}"
							class="{{ request()->routeIs('admin.plots.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="3" y="3" width="7" height="7"></rect>
								<rect x="14" y="3" width="7" height="7"></rect>
								<rect x="14" y="14" width="7" height="7"></rect>
								<rect x="3" y="14" width="7" height="7"></rect>
							</svg>
							<span class="text-sm">{{ __('admin.plots') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.neighborhoods.index') }}"
							class="{{ request()->routeIs('admin.neighborhoods.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 21h18"></path>
								<path d="M5 21V7l8-4v18"></path>
								<path d="M19 21V11l-6-4"></path>
							</svg>
							<span class="text-sm">{{ __('admin.neighborhoods') }}</span>
						</a>
					</li>
				</ul>
			</li>

			<!-- Contracts Dropdown -->
			<li class="relative">
				<button
					type="button"
					class="dropdown-toggle h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary hover:bg-gray-100 transition-all duration-300 {{ request()->routeIs(['admin.contracts.*', 'admin.contractterms.*', 'admin.paymentterms.*', 'admin.assettypes.*', 'admin.types.*']) ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }}"
					onclick="toggleDropdown('contracts')">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M20 13V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7m16 0v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-5m16 0h-5.586a1 1 0 0 0-.707.293l-2.414 2.414a1 1 0 0 1-.707.293h-3.172a1 1 0 0 1-.707-.293l-2.414-2.414A1 1 0 0 0 6.586 13H4"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.contracts') }}</span>
					<svg
						class="h-4 w-4 ms-auto hidden group-hover:block transition-all duration-300 dropdown-arrow"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<polyline points="6 9 12 15 18 9"></polyline>
					</svg>
				</button>
				<ul id="contracts-dropdown" class="accordion-menu hidden ps-6 space-y-1">
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.contracts.index') }}"
							class="{{ request()->routeIs('admin.contracts.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M20 13V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7m16 0v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-5m16 0h-5.586a1 1 0 0 0-.707.293l-2.414 2.414a1 1 0 0 1-.707.293h-3.172a1 1 0 0 1-.707-.293l-2.414-2.414A1 1 0 0 0 6.586 13H4"></path>
							</svg>
							<span class="text-sm">{{ __('admin.contracts') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.contractterms.index') }}"
							class="{{ request()->routeIs('admin.contractterms.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
								<polyline points="14 2 14 8 20 8"></polyline>
								<line x1="16" y1="13" x2="8" y2="13"></line>
								<line x1="16" y1="17" x2="8" y2="17"></line>
							</svg>
							<span class="text-sm">{{ __('admin.contract_terms') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.paymentterms.index') }}"
							class="{{ request()->routeIs('admin.paymentterms.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
								<line x1="8" y1="21" x2="16" y2="21"></line>
								<line x1="12" y1="17" x2="12" y2="21"></line>
							</svg>
							<span class="text-sm">{{ __('admin.payment_terms') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.assettypes.index') }}"
							class="{{ request()->routeIs('admin.assettypes.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
								<polyline points="2 17 12 22 22 17"></polyline>
								<polyline points="2 12 12 17 22 12"></polyline>
							</svg>
							<span class="text-sm">{{ __('admin.asset_types') }}</span>
						</a>
					</li>
					<li class="hover:bg-gray-100 rounded-md">
						<a
							href="{{ route('admin.types.index') }}"
							class="{{ request()->routeIs('admin.types.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-10 px-4 flex items-center w-full focus:text-web-primary transition-all duration-300">
							<svg class="h-4 w-4 me-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
								<polyline points="22,6 12,13 2,6"></polyline>
							</svg>
							<span class="text-sm">{{ __('admin.types') }}</span>
						</a>
					</li>
				</ul>
			</li>

			<!-- Users -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.users.index') }}"
					class="{{ request()->routeIs('admin.users.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
						<circle cx="12" cy="7" r="4"></circle>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.users') }}</span>
				</a>
			</li>

			<!-- Certificate Requests -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.requests.index') }}"
					class="{{ request()->routeIs('admin.requests.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
						<polyline points="14 2 14 8 20 8"></polyline>
						<line x1="16" y1="13" x2="8" y2="13"></line>
						<line x1="16" y1="17" x2="8" y2="17"></line>
						<polyline points="10 9 9 9 8 9"></polyline>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.requests') }}</span>
				</a>
			</li>

			<!-- Delegations -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.delegations.index') }}"
					class="{{ request()->routeIs('admin.delegations.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
						<circle cx="9" cy="7" r="4"></circle>
						<path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
						<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.delegations') }}</span>
				</a>
			</li>

			<!-- FAQ Chat -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.faqs.index') }}"
					class="{{ request()->routeIs('admin.faqs.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						fill="none"
						stroke="currentColor"
						viewBox="0 0 24 24"
						xmlns="http://www.w3.org/2000/svg">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.faq_chat') }}</span>
				</a>
			</li>

			<!-- Translations -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.translations.index') }}"
					class="{{ request()->routeIs('admin.translations.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="m5 8 6 6"></path>
						<path d="m4 14 6-6 2-3"></path>
						<path d="M2 5h12"></path>
						<path d="M7 2h1"></path>
						<path d="m22 22-5-10-5 10"></path>
						<path d="M14 18h6"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.translations') }}</span>
				</a>
			</li>

			<!-- Prices -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.prices.index') }}"
					class="{{ request()->routeIs('admin.prices.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<line x1="12" y1="1" x2="12" y2="23"></line>
						<path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.prices') }}</span>
				</a>
			</li>

			<!-- Pages -->
			<li class="hover:bg-gray-100">
				<a
					href="{{ route('admin.pages.index') }}"
					class="{{ request()->routeIs('admin.pages.*') ? 'text-web-primary bg-web-primary/5 rounded-md' : '' }} h-16 px-3 group-hover:px-6 flex justify-center group-hover:justify-start items-center w-full focus:text-web-primary transition-all duration-300">
					<svg
						class="h-5 w-5 flex-shrink-0"
						xmlns="http://www.w3.org/2000/svg"
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round">
						<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
						<polyline points="14 2 14 8 20 8"></polyline>
						<line x1="16" y1="13" x2="8" y2="13"></line>
						<line x1="16" y1="17" x2="8" y2="17"></line>
						<polyline points="10 9 9 9 8 9"></polyline>
					</svg>
					<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ __('admin.pages') }}</span>
				</a>
			</li>
		</ul>

		<!-- Bottom Actions Section -->
		<div class="mt-auto w-full">
			<!-- Language Change Button -->
			<div class="h-16 flex items-center w-full">
				<form class="w-full cursor-pointer" action="{{ route('admin.settings.locale') }}" method="POST">
					@csrf
					<input type="hidden" name="locale" value="{{ session('locale') == 'en' ? 'ar' : 'en' }}">
					<button
						type="submit"
						class="h-16 mx-auto px-3 group-hover:px-6 flex justify-center items-center
						w-full focus:text-web-primary hover:bg-gray-100 focus:outline-none group-hover:justify-start">
						<svg
							class="h-5 w-5 text-gray-700 flex-shrink-0"
							xmlns="http://www.w3.org/2000/svg"
							width="24"
							height="24"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round">
							<circle cx="12" cy="12" r="10"></circle>
							<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
							<path d="M2 12h20"></path>
						</svg>
						<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap">{{ session('locale') == 'en' ? 'العربية' : 'English' }}</span>
					</button>
				</form>
			</div>

			<!-- Logout Button -->
			<div class="h-16 flex items-center w-full">
				<form class="w-full cursor-pointer" action="{{ route('logout') }}" method="POST">
					@csrf
					<button
						type="submit"
						class="h-16 mx-auto px-3 group-hover:px-6 flex justify-center items-center
						w-full focus:text-web-primary hover:bg-red-200 focus:outline-none group-hover:justify-start">
						<svg
							class="h-5 w-5 text-red-700 flex-shrink-0"
							xmlns="http://www.w3.org/2000/svg"
							width="24"
							height="24"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round">
							<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
							<polyline points="16 17 21 12 16 7"></polyline>
							<line x1="21" y1="12" x2="9" y2="12"></line>
						</svg>
						<span class="ms-3 hidden group-hover:block transition-all duration-300 whitespace-nowrap text-red-700">{{ __('admin.logout') }}</span>
					</button>
				</form>
			</div>
		</div>

	</aside>

	<!-- Dropdown JavaScript -->
	<script>
		function toggleDropdown(dropdownId) {
			const dropdown = document.getElementById(dropdownId + '-dropdown');
			const arrow = document.querySelector(`#${dropdownId}-dropdown`).parentElement.querySelector('.dropdown-arrow');

			// Close all other dropdowns
			document.querySelectorAll('.dropdown-menu').forEach(menu => {
				if (menu.id !== dropdownId + '-dropdown') {
					menu.classList.add('hidden');
					const otherArrow = menu.parentElement.querySelector('.dropdown-arrow');
					if (otherArrow) {
						otherArrow.style.transform = 'rotate(0deg)';
					}
				}
			});

			// Toggle current dropdown
			if (dropdown.classList.contains('hidden')) {
				dropdown.classList.remove('hidden');
				if (arrow) {
					arrow.style.transform = 'rotate(180deg)';
				}
			} else {
				dropdown.classList.add('hidden');
				if (arrow) {
					arrow.style.transform = 'rotate(0deg)';
				}
			}
		}

		// Close all accordion menus
		function closeAllDropdowns() {
			document.querySelectorAll('.accordion-menu').forEach(dropdown => {
				dropdown.classList.add('hidden');
				const arrow = dropdown.parentElement.querySelector('.dropdown-arrow');
				if (arrow) {
					arrow.style.transform = 'rotate(0deg)';
				}
			});
		}

		// Close accordion menus when clicking outside
		document.addEventListener('click', function(event) {
			const dropdowns = document.querySelectorAll('.accordion-menu');
			const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

			let clickedInsideDropdown = false;

			dropdownToggles.forEach(toggle => {
				if (toggle.contains(event.target)) {
					clickedInsideDropdown = true;
				}
			});

			dropdowns.forEach(dropdown => {
				if (dropdown.contains(event.target)) {
					clickedInsideDropdown = true;
				}
			});

			if (!clickedInsideDropdown) {
				closeAllDropdowns();
			}
		});

		// Close accordion menus when navbar collapses (on mouse leave)
		document.addEventListener('DOMContentLoaded', function() {
			const sidebar = document.querySelector('aside.group');
			if (sidebar) {
				sidebar.addEventListener('mouseleave', function() {
					// Immediate close when leaving sidebar to ensure clean state
					closeAllDropdowns();
				});
			}

			// Start with all accordions closed on page load
			closeAllDropdowns();
		});
	</script>

	<style>
		.dropdown-arrow {
			transition: transform 0.3s ease-in-out;
		}

		.accordion-menu {
			transition: all 0.3s ease-in-out;
		}

		.accordion-menu li {
			transition: all 0.2s ease-in-out;
		}
	</style>
</div>
