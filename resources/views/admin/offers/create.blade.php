@extends('layouts.admin')

@section('title', 'Create Offer')

@section('content')
    <div class="max-w-4xl bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6">Offer Details</h2>

        <form action="{{ route('admin.offers.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Offer Title</label>
                <input type="text" name="title" class="w-full border rounded px-3 py-2"
                    placeholder="e.g. 20% Off on Full Menu" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                    <select name="company_id" id="company-select" class="w-full border rounded px-3 py-2 bg-white" required>
                        <option value="">Select Company</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Categories (Multiple)</label>
                    <div class="max-h-32 overflow-y-auto border rounded px-3 py-2 bg-white">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($categories as $c)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="categories[]" value="{{ $c->id }}"
                                        class="form-checkbox text-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700">{{ $c->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Main Location (City)</label>
                <select name="location_id" class="w-full border rounded px-3 py-2 bg-white" required>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Default Discount Type</label>
                    <select name="discount_type" class="w-full border rounded px-3 py-2 bg-white">
                        <option value="percentage">Percentage (%)</option>
                        <option value="flat">Flat Amount (PKR)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Default Value</label>
                    <input type="number" name="discount_value" class="w-full border rounded px-3 py-2" placeholder="20"
                        required>
                </div>
            </div>

            <!-- Branches Section -->
            <div class="mb-6 hidden" id="branches-section">
                <label class="block text-gray-700 text-sm font-bold mb-2">Applicable Branches (Optional)</label>
                <div id="branches-list" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded border">
                    <!-- Branches will be loaded here via JS -->
                </div>
            </div>

            <!-- Cards Section -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-3">Applicable Cards</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto border rounded p-4 bg-gray-50">
                    @foreach($cards as $card)
                        <div class="bg-white p-3 rounded border shadow-sm">
                            <label class="flex items-center space-x-2 text-sm font-medium mb-2">
                                <input type="checkbox" int name="cards[]" value="{{ $card->id }}"
                                    class="rounded text-indigo-600 card-checkbox" data-target="card-opts-{{ $card->id }}">
                                <span>{{ $card->bank->name ?? '' }} - {{ $card->name }}</span>
                            </label>

                            <!-- Hidden Override Options -->
                            <div id="card-opts-{{ $card->id }}" class="hidden pl-6 border-l-2 border-indigo-100 ml-1">
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="text-gray-500">Override Type</label>
                                        <select name="card_discount_type_{{ $card->id }}"
                                            class="w-full border rounded px-1 py-1">
                                            <option value="">Default</option>
                                            <option value="percentage">%</option>
                                            <option value="flat">Flat</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-gray-500">Value</label>
                                        <input type="number" name="card_discount_value_{{ $card->id }}"
                                            class="w-full border rounded px-2 py-1" placeholder="Override">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-2 italic">If no specific discounts set, the default discount applies.</p>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save
                Offer</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Card Toggle Logic
            const cardCheckboxes = document.querySelectorAll('.card-checkbox');
            cardCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const targetId = this.getAttribute('data-target');
                    const targetEl = document.getElementById(targetId);
                    if (this.checked) {
                        targetEl.classList.remove('hidden');
                    } else {
                        targetEl.classList.add('hidden');
                    }
                });
            });

            // Branch Loading Logic
            const companySelect = document.getElementById('company-select');
            const branchesSection = document.getElementById('branches-section');
            const branchesList = document.getElementById('branches-list');

            companySelect.addEventListener('change', function () {
                const companyId = this.value;
                if (!companyId) {
                    branchesSection.classList.add('hidden');
                    branchesList.innerHTML = '';
                    return;
                }

                // Fetch Branches
                fetch(`/admin/companies/${companyId}/branches-list`)
                    .then(response => response.json())
                    .then(branches => {
                        branchesList.innerHTML = '';
                        if (branches.length === 0) {
                            branchesSection.classList.add('hidden');
                            return;
                        }

                        branchesSection.classList.remove('hidden');
                        branches.forEach(branch => {
                            const branchHtml = `
                                        <div class="bg-white p-3 rounded border shadow-sm">
                                            <label class="flex items-center space-x-2 text-sm font-medium mb-2">
                                                <input type="checkbox" name="branches[]" value="${branch.id}" class="rounded text-indigo-600 branch-checkbox" data-target="branch-opts-${branch.id}">
                                                <span>${branch.name} (${branch.location ? branch.location.name : 'N/A'})</span>
                                            </label>
                                            <div id="branch-opts-${branch.id}" class="hidden pl-6 border-l-2 border-green-100 ml-1">
                                                <div class="grid grid-cols-2 gap-2 text-xs">
                                                     <div>
                                                        <label class="text-gray-500">Override Type</label>
                                                        <select name="branch_discount_type_${branch.id}" class="w-full border rounded px-1 py-1">
                                                             <option value="">Default</option>
                                                             <option value="percentage">%</option>
                                                             <option value="flat">Flat</option>
                                                        </select>
                                                     </div>
                                                     <div>
                                                        <label class="text-gray-500">Value</label>
                                                        <input type="number" name="branch_discount_value_${branch.id}" class="w-full border rounded px-2 py-1" placeholder="Override">
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                            branchesList.insertAdjacentHTML('beforeend', branchHtml);
                        });

                        // Re-attach event listeners for dynamic branch checkboxes
                        document.querySelectorAll('.branch-checkbox').forEach(cb => {
                            cb.addEventListener('change', function () {
                                const tId = this.getAttribute('data-target');
                                const tEl = document.getElementById(tId);
                                if (this.checked) {
                                    tEl.classList.remove('hidden');
                                } else {
                                    tEl.classList.add('hidden');
                                }
                            });
                        });
                    });
            });
        });
    </script>
@endsection