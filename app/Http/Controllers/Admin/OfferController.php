<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $query = Offer::with(['company', 'categories']);

        // RBAC: Company Admins only see offers from companies they are assigned to
        if ($admin->role->slug === 'company-admin') {
            $companyIds = $admin->companies->pluck('id')->toArray();
            $query->whereIn('company_id', $companyIds);
        }

        $offers = $query->latest()->paginate(10);
        return view('admin.offers.index', compact('offers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();

        // RBAC: Restricted dropdowns for Company Admins
        if ($admin->role->slug === 'company-admin') {
            $companies = $admin->companies;
        } else {
            $companies = Company::all();
        }

        $categories = Category::all();
        $cards = \App\Models\Card::with('bank')->get();
        $locations = \App\Models\Location::where('is_active', true)->get();
        return view('admin.offers.create', compact('companies', 'categories', 'cards', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id', // Support multiple
            'location_id' => 'required|exists:locations,id',
            'discount_type' => 'required|in:percentage,flat,bogo',
            'discount_value' => 'required|numeric',
            'cards' => 'nullable|array'
        ]);

        // Security check
        if ($admin->role->slug === 'company-admin') {
            $companyIds = $admin->companies->pluck('id')->toArray();
            if (!in_array($data['company_id'], $companyIds)) {
                abort(403, 'Unauthorized company selection');
            }
        }

        $offer = Offer::create(Arr::except($data, ['categories']));
        $offer->categories()->sync($data['categories']);

        // Sync Cards with specific discounts
        if ($request->has('cards')) {
            $cardSyncData = [];
            foreach ($request->cards as $cardId) {
                $cardSyncData[$cardId] = [
                    'discount_type' => $request->input("card_discount_type_{$cardId}"),
                    'discount_value' => $request->input("card_discount_value_{$cardId}")
                ];
            }
            $offer->cards()->sync($cardSyncData);
        }

        // Sync Branches
        if ($request->has('branches')) {
            $branchSyncData = [];
            foreach ($request->branches as $branchId) {
                // If branch selected, check for overrides
                $branchSyncData[$branchId] = [
                    'discount_type' => $request->input("branch_discount_type_{$branchId}"),
                    'discount_value' => $request->input("branch_discount_value_{$branchId}")
                ];
            }
            $offer->branches()->sync($branchSyncData);
        }

        return redirect()->route('admin.offers.index')->with('success', 'Offer created successfully.');
    }
    public function edit(Offer $offer)
    {
        $admin = Auth::guard('admin')->user();

        // RBAC: Check if admin has access to this offer's company
        if (!$admin->isSuperAdmin() && $admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($offer->company_id)) {
                abort(403, 'Unauthorized access to offer');
            }
            $companies = $admin->companies;
        } else {
            $companies = Company::all();
        }

        $categories = Category::all();
        $cards = \App\Models\Card::with('bank')->get();
        $locations = \App\Models\Location::where('is_active', true)->get();
        $offerCards = $offer->cards->pluck('id')->toArray();
        $cardPivots = $offer->cards->keyBy('id')->map(function ($c) {
            return ['type' => $c->pivot->discount_type, 'value' => $c->pivot->discount_value];
        });

        $companyBranches = \App\Models\Branch::where('company_id', $offer->company_id)->with('location')->get();
        $offerBranches = $offer->branches->pluck('id')->toArray();
        $branchPivots = $offer->branches->keyBy('id')->map(function ($b) {
            return ['type' => $b->pivot->discount_type, 'value' => $b->pivot->discount_value];
        });

        return view('admin.offers.edit', compact('offer', 'companies', 'categories', 'cards', 'locations', 'offerCards', 'cardPivots', 'companyBranches', 'offerBranches', 'branchPivots'));
    }

    public function update(Request $request, Offer $offer)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'discount_type' => 'required|in:percentage,flat,bogo',
            'discount_value' => 'required|numeric',
            'cards' => 'nullable|array'
        ]);

        // RBAC Check
        if (!$admin->isSuperAdmin() && $admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($offer->company_id) || !$admin->companies->contains($data['company_id'])) {
                abort(403, 'Unauthorized company selection');
            }
        }

        $offer->update(Arr::except($data, ['categories']));
        $offer->categories()->sync($data['categories']);

        // Sync Cards
        if ($request->has('cards')) {
            $cardSyncData = [];
            foreach ($request->cards as $cardId) {
                $cardSyncData[$cardId] = [
                    'discount_type' => $request->input("card_discount_type_{$cardId}"),
                    'discount_value' => $request->input("card_discount_value_{$cardId}")
                ];
            }
            $offer->cards()->sync($cardSyncData);
        } else {
            $offer->cards()->detach();
        }

        // Sync Branches
        if ($request->has('branches')) {
            $branchSyncData = [];
            foreach ($request->branches as $branchId) {
                $branchSyncData[$branchId] = [
                    'discount_type' => $request->input("branch_discount_type_{$branchId}"),
                    'discount_value' => $request->input("branch_discount_value_{$branchId}")
                ];
            }
            $offer->branches()->sync($branchSyncData);
        } else {
            $offer->branches()->detach();
        }

        return redirect()->route('admin.offers.index')->with('success', 'Offer updated successfully.');
    }

    public function destroy(Offer $offer)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin->isSuperAdmin() && $admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($offer->company_id)) {
                abort(403, 'Unauthorized');
            }
        }

        $offer->delete();
        return back()->with('success', 'Offer deleted.');
    }
}
