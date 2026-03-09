<?php
namespace App\Http\Controllers\Api;


use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\Withdrawal;
use App\Models\Transaction;


class DriverPaymentController extends Controller
{
    public function listMethods() {
        $methods = PaymentMethod::where('status', true)->get();
        return response()->json(['success' => true, 'methods' => $methods]);
    }

    
    
    public function addMethod(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:payment_methods,name',
            'type' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false, 
                'errors' => $validator->errors()
            ], 422);
        }

        $method = PaymentMethod::create([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return response()->json(['success' => true, 'method' => $method]);
    }

    
    
    public function requestWithdrawal(Request $request) {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:users,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false, 
                'errors' => $validator->errors()
            ], 422);
        }

        $withdrawal = Withdrawal::create([
            'driver_id' => $request->driver_id,
            'payment_method_id' => $request->payment_method_id,
            'amount' => $request->amount,
            'transaction_reference' => 'WD-' . strtoupper(Str::random(10)),
        ]);

        Transaction::create([
            'driver_id' => $request->driver_id,
            'payment_method_id' => $request->payment_method_id,
            'amount' => $request->amount,
            'type' => 'Withdrawal',
            'status' => 'Pending',
            'transaction_reference' => $withdrawal->transaction_reference,
        ]);

        return response()->json(['success' => true, 'withdrawal' => $withdrawal]);
    }

    
    
    public function transactionHistory(Request $request) {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $transactions = Transaction::where('driver_id', $request->driver_id)
                                    ->orderBy('created_at', 'desc')
                                    ->get();

        return response()->json(['success' => true, 'transactions' => $transactions]);
    }
}
