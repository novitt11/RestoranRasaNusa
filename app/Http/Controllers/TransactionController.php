<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'promo_id' => 'nullable|exists:promos,id',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $promo = null;

        if ($request->promo_id) {
            $promo = $menu->promos()->where('id', $request->promo_id)->where('status', 'active')->first();
            if (!$promo) {
                return back()->withErrors(['promo_id' => 'Promo tidak valid untuk menu ini.']);
            }
        }

        DB::transaction(function () use ($request, $menu, $promo) {
            $quantity = 1; // Default quantity for menu detail orders
            $totalPrice = $menu->price * $quantity;
            $promoDiscount = 0;

            if ($promo) {
                if ($promo->discount_type === 'percentage') {
                    $promoDiscount = ($totalPrice * $promo->discount_value) / 100;
                } else {
                    $promoDiscount = $promo->discount_value;
                }
            }

            $finalTotal = $totalPrice - $promoDiscount;

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total_price' => $totalPrice,
                'promo_discount' => $promoDiscount,
                'final_total' => $finalTotal,
                'promo_id' => $promo ? $promo->id : null,
                'status' => 'completed',
            ]);

            // Create transaction detail
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'menu_id' => $menu->id,
                'quantity' => $quantity,
                'price' => $menu->price,
                'subtotal' => $quantity * $menu->price,
            ]);
        });

        return redirect()->route('user.transaction.show', Transaction::latest()->first()->id);
    }

    public function show(Transaction $transaction)
    {
        // Ensure user can only view their own transactions
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        $transaction->load(['transactionDetails.menu', 'promo']);

        return view('user.transaction-receipt', compact('transaction'));
    }
}
