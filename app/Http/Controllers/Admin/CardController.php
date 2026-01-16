<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Bank;
use Illuminate\Http\Request;

use App\Traits\UploadsImages;

class CardController extends Controller
{
    use UploadsImages;
    public function index()
    {
        // Need to ensure Banks exist first broadly, but for now allow direct creation or simple list
        $cards = Card::with('bank')->paginate(10);
        return view('admin.cards.index', compact('cards'));
    }

    public function create()
    {
        $banks = Bank::all();
        if ($banks->isEmpty()) {
            // Auto seed a bank if none exist just for demo
            Bank::create(['name' => 'Default Bank', 'slug' => 'default-bank']);
            $banks = Bank::all();
        }
        return view('admin.cards.create', compact('banks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'bank_id' => 'required|exists:banks,id',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|max:1024'
        ]);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadImage($request->file('image_file'), 'cards');
        }

        Card::create($data);
        return redirect()->route('admin.cards.index')->with('success', 'Card created successfully');
    }
    public function edit(Card $card)
    {
        $banks = Bank::all();
        return view('admin.cards.edit', compact('card', 'banks'));
    }

    public function update(Request $request, Card $card)
    {
        $data = $request->validate([
            'name' => 'required',
            'bank_id' => 'required|exists:banks,id',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|max:1024'
        ]);

        if ($request->hasFile('image_file')) {
            $this->deleteOldImage($card->image);
            $data['image'] = $this->uploadImage($request->file('image_file'), 'cards');
        }

        $card->update($data);
        return redirect()->route('admin.cards.index')->with('success', 'Card updated successfully');
    }

    public function destroy(Card $card)
    {
        $card->delete();
        return back()->with('success', 'Card deleted.');
    }
}
