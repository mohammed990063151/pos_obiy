<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\StockMovement;
use App\Models\Revenue;
use App\Models\CashTransaction;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order)
    {
        // فقط إذا كانت حالة الطلب مكتملة يمكن تطبيق الإيراد وحركة النقود
        if($order->status === 'completed'){
            $this->processOrder($order);
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order)
    {
        // إذا تم تغيير الحالة إلى مكتمل
        if($order->wasChanged('status') && $order->status === 'completed'){
            $this->processOrder($order);
        }
    }

    /**
     * معالجة الطلب: خصم المخزون وتسجيل الإيراد وحركة النقود
     */
    protected function processOrder(Order $order)
    {
        // 1. خصم المخزون لكل عنصر
        foreach($order->items as $item){
            StockMovement::create([
                'product_id' => $item->product_id,
                'type' => 'out',
                'quantity' => $item->quantity,
                'price' => $item->price,
                'note' => "بيع طلب رقم {$order->id}"
            ]);

            // تحديث المخزون في جدول المنتجات مباشرة (اختياري)
            $product = $item->product;
            $product->stock -= $item->quantity;
            $product->save();
        }

        // 2. تسجيل الإيراد
        Revenue::create([
            'source' => "بيع طلب رقم {$order->id}",
            'amount' => $order->total,
            'note' => "إيراد من بيع طلب"
        ]);

        // 3. تسجيل حركة النقدية
        CashTransaction::create([
            'type' => 'in',
            'amount' => $order->total,
            'source' => "طلب رقم {$order->id}"
        ]);
    }
}
