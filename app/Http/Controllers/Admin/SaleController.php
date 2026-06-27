<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Member;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['member', 'article', 'recordedBy']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('member', function ($q) use ($s) {
                $like = "%{$s}%";
                $q->where('lastname', 'like', $like)
                    ->orWhere('firstname', 'like', $like)
                    ->orWhere('registration_number', 'like', $like)
                    ->orWhereRaw('CONCAT(firstname, \" \", lastname) LIKE ?', [$like])
                    ->orWhereRaw('CONCAT(lastname, \" \", firstname) LIKE ?', [$like]);
            });
        }

        if ($request->filled('article_id')) {
            $query->where('article_id', $request->article_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }

        $sales = $query->latest('date')->paginate(15)->withQueryString();
        $articles = Article::orderBy('name')->get();

        return view('admin.sales.index', compact('sales', 'articles'));
    }

    public function create()
    {
        $members = Member::orderBy('lastname')->orderBy('firstname')->get();
        $articles = Article::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales.create', compact('members', 'articles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $article = Article::findOrFail($validated['article_id']);
        $unitPrice = $validated['unit_price'] ?? $article->unit_price;
        $quantity = $validated['quantity'];

        $sale = new Sale();
        $sale->member_id = $validated['member_id'];
        $sale->article_id = $article->id;
        $sale->quantity = $quantity;
        $sale->unit_price = $unitPrice;
        $sale->amount = $quantity * $unitPrice;
        $sale->date = $validated['date'];
        $sale->description = $validated['description'] ?? null;
        $sale->recorded_by = auth()->id();
        $sale->save();

        return redirect()->route('admin.sales.index')->with('success', 'Vente enregistrée.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['member', 'article', 'recordedBy']);

        return view('admin.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $members = Member::orderBy('lastname')->orderBy('firstname')->get();
        $articles = Article::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales.edit', compact('sale', 'members', 'articles'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $article = Article::findOrFail($validated['article_id']);
        $unitPrice = $validated['unit_price'] ?? $article->unit_price;
        $quantity = $validated['quantity'];

        $sale->member_id = $validated['member_id'];
        $sale->article_id = $article->id;
        $sale->quantity = $quantity;
        $sale->unit_price = $unitPrice;
        $sale->amount = $quantity * $unitPrice;
        $sale->date = $validated['date'];
        $sale->description = $validated['description'] ?? null;
        $sale->save();

        return redirect()->route('admin.sales.index')->with('success', 'Vente mise à jour.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();

        return redirect()->route('admin.sales.index')->with('success', 'Vente supprimée.');
    }
}

