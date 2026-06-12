<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Accounts\MoneyReceipt;
use App\Models\Sales\Order;
use App\Models\Customer\Customer;
use Illuminate\Support\Facades\DB;

class MoneyReceiptController extends Controller
{
    /**
     * Display a listing of receipts.
     */
    public function index()
    {
        $receipts = MoneyReceipt::with(['customer', 'order'])
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.accounts.money_receipt.index', compact('receipts'));
    }  

    /**
     * Show the form for creating a new receipt.
     * We pass an optional order_id to auto-fill the form.
     */
    public function create(Request $request)
    {
        $order = null;
        if ($request->has('order_id')) {
            // Load the order with its customer and existing paid amount
            $order = Order::with('customer')->findOrFail($request->order_id);
        }

        $customers = Customer::all();
        $orders = Order::where('order_total', '>', DB::raw('paid_amount'))->get(); // Only show orders with due

        return view('pages.accounts.money_receipt.create', [
            'order' => $order,
            'customers' => $customers,
            'orders' => $orders
        ]);
    }

    /**
     * Store a newly created receipt in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'customer_id' => 'required|exists:customers,id',
            'receipt_total' => 'required|numeric|min:1',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                
                // 2. Create the Money Receipt record
                $receipt = new MoneyReceipt();
                $receipt->customer_id   = $request->customer_id;
                $receipt->order_id      = $request->order_id;
                $receipt->receipt_total = $request->receipt_total;
                $receipt->discount      = $request->discount ?? 0;
                $receipt->vat           = $request->vat ?? 0;
                $receipt->remark        = $request->remark;
                $receipt->save();

                // 3. Update the Sales Order 'paid_amount'
                // This is crucial for your Accounts/Sales balance
                $order = Order::findOrFail($request->order_id);
                
                // Logic: New Paid Amount = Old Paid Amount + This Receipt Total
                $order->paid_amount += $request->receipt_total;
                $order->save();

                return redirect()->route('money-receipts.show', $receipt->id)
                                 ->with('success', 'Money Receipt generated and Order updated!');
            });

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to save receipt: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified receipt.
     */
    // public function show($id)
    // {
    //     // We use 'order.details.product' to "reach through" the order 
    //     // to get the product names even though they aren't in the receipt table.
    //     $receipt = MoneyReceipt::with(['customer', 'order.details.product'])->findOrFail($id);

    //     return view('pages.accounts.money_receipt.show', compact('receipt'));
    // }

    public function show($id)
{
    // $receipt = MoneyReceipt::with(['customer', 'order.details'])->findOrFail($id);
    $receipt = MoneyReceipt::with(['customer', 'order.details.product'])->findOrFail($id);
    
    return view('Pages.accounts.money_receipt.show', [
        'receipt' => $receipt,
        'details' => $receipt->order->details // Pass the product lines to the view
    ]);
}

    /**
     * Remove the receipt and revert the order payment.
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $receipt = MoneyReceipt::findOrFail($id);
                
                // Revert the payment on the Order before deleting the receipt
                $order = Order::find($receipt->order_id);
                if ($order) {
                    $order->paid_amount -= $receipt->receipt_total;
                    $order->save();
                }

                $receipt->delete();
            });

            return redirect()->route('money-receipts.index')->with('success', 'Receipt deleted and balance reverted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}

?>