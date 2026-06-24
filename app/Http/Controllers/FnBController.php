<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use App\Models\InventoryItem;
use App\Models\RecipeIngredient;
use App\Models\CheckIn;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class FnBController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'active_orders' => Order::where('status', 'Pending')->count(),
            'menu_items' => MenuItem::count(),
            'low_stock' => InventoryItem::whereRaw('current_stock <= minimum_stock')->count(),
        ];
        return view('fnb.dashboard', compact('stats'));
    }

    public function pos()
    {
        $categories = MenuCategory::all();
        $items = MenuItem::all();
        // Fetch active checkins for room service
        $activeCheckins = CheckIn::with(['room', 'guest'])->whereHas('reservation', function($q) {
            $q->where('status', 'Checked In');
        })->get();

        return view('fnb.pos', compact('categories', 'items', 'activeCheckins'));
    }

    public function placeOrder(Request $request)
    {
        $payload = $request->validate([
            'items' => 'required|array',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'order_type' => 'required|string',
            'room_id' => 'nullable|exists:rooms,id'
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            $order = Order::create([
                'order_type' => $payload['order_type'],
                'room_id' => $payload['room_id'] ?? null,
                'status' => 'Pending',
                'total' => 0
            ]);

            foreach ($payload['items'] as $itemData) {
                $menuItem = MenuItem::find($itemData['menu_item_id']);
                $subtotal = $menuItem->price * $itemData['quantity'];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $menuItem->price,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;

                // Inventory deduction logic
                $recipes = \App\Models\Recipe::where('menu_item_id', $menuItem->id)->get();
                foreach ($recipes as $recipe) {
                    $ingredients = RecipeIngredient::where('recipe_id', $recipe->id)->get();
                    foreach ($ingredients as $ingredient) {
                        $invItem = InventoryItem::find($ingredient->inventory_item_id);
                        if ($invItem) {
                            $deductAmount = ($ingredient->quantity / $recipe->yield_quantity) * $itemData['quantity'];
                            $invItem->current_stock -= $deductAmount;
                            $invItem->save();

                            \App\Models\InventoryTransaction::create([
                                'item_id' => $invItem->id,
                                'transaction_type' => 'Out',
                                'quantity' => $deductAmount,
                                'reference' => 'Order #' . $order->id,
                                'notes' => 'Auto-deduction from POS'
                            ]);
                        }
                    }
                }
            }

            $order->total = $total;
            $order->save();

            // Post to Guest Folio if Room Service
            if ($order->order_type === 'Room Service' && $order->room_id) {
                $checkin = CheckIn::where('room_id', $order->room_id)->latest('check_in_time')->first();
                if ($checkin) {
                    $invoice = Invoice::where('reservation_id', $checkin->reservation_id)->where('status', 'Pending')->first();
                    if ($invoice) {
                        $invoice->items()->create([
                            'description' => 'Room Service F&B Order #' . $order->id,
                            'quantity' => 1,
                            'unit_price' => $total,
                            'total' => $total
                        ]);
                        $invoice->subtotal += $total;
                        $invoice->tax = $invoice->subtotal * 0.10;
                        $invoice->recalculate();
                    }
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
