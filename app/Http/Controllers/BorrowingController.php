<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ($user->isAdmin() ? Borrowing::query() : $user->borrowings())
            ->with(['user', 'item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Request $request)
    {
        $items = Item::where('stock', '>', 0)
            ->where('condition', '!=', 'damaged')
            ->get();

        $selectedItemId = $request->query('item_id');

        return view('borrowings.create', compact('items', 'selectedItemId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['quantity'] > $item->stock) {
            return back()->withErrors([
                'quantity' => __('messages.insufficient_stock', ['stock' => $item->stock]),
            ])->withInput();
        }

        Borrowing::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'quantity' => $validated['quantity'],
            'borrow_date' => $validated['borrow_date'],
            'return_date' => $validated['return_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('borrowings.index')->with('success', __('messages.borrow_submitted'));
    }

    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', __('messages.invalid_status_transition'));
        }

        try {
            DB::transaction(function () use ($borrowing) {
                $item = Item::lockForUpdate()->findOrFail($borrowing->item_id);

                if ($item->stock < $borrowing->quantity) {
                    throw new \RuntimeException(__('messages.insufficient_stock', ['stock' => $item->stock]));
                }

                $item->decrement('stock', $borrowing->quantity);
                $borrowing->update(['status' => 'approved']);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.borrow_approved'));
    }

    public function reject(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', __('messages.invalid_status_transition'));
        }

        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $borrowing->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', __('messages.borrow_rejected'));
    }

    public function markReturned(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', __('messages.invalid_status_transition'));
        }

        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($borrowing, $request) {
            $item = Item::lockForUpdate()->findOrFail($borrowing->item_id);
            $item->increment('stock', $borrowing->quantity);

            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now(),
                'admin_notes' => $request->admin_notes ?? $borrowing->admin_notes,
            ]);
        });

        return back()->with('success', __('messages.borrow_returned'));
    }
}