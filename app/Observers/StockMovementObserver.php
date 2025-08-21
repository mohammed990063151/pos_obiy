<?php

namespace App\Observers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\CashTransaction;

class StockMovementObserver
{
    /**
     * Handle the StockMovement "created" event.
     */
    public function created(StockMovement $movement)
    {
        $product = $movement->product;

        if($movement->type === 'in'){
            // إضافة كمية للمخزون
            $product->stock += $movement->quantity;
            $product->save();

            // تسجيل حركة نقدية (دفع لشراء منتجات)
            if($movement->price){
                CashTransaction::create([
                    'type' => 'out',
                    'amount' => $movement->price * $movement->quantity,
                    'source' => "شراء مخزون: {$product->name}"
                ]);
            }
        }

        elseif($movement->type === 'out'){
            // خصم كمية من المخزون (عادة يحدث من خلال الطلبات)
            $product->stock -= $movement->quantity;
            $product->save();
        }
    }
}
