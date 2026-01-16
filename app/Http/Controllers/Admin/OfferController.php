<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $query = Offer::with(['company', 'category']);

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
            'category_id' => 'required|exists:categories,id',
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

        $offer = Offer::create($data);

        if ($request->has('cards')) {
            $offer->cards()->sync($request->cards);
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
        return view('admin.offers.edit', compact('offer', 'companies', 'categories', 'cards', 'locations', 'offerCards'));
    }

    public function update(Request $request, Offer $offer)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:categories,id',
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

        $offer->update($data);

        if ($request->has('cards')) {
            $offer->cards()->sync($request->cards);
        } else {
            $offer->cards()->detach();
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
