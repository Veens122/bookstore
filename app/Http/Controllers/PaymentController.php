<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use App\Models\BookTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Facades\Paystack;

class PaymentController extends Controller
{
    //
    // public function redirectToGateway(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'book_id' => 'required|exists:books,id',
    //             'quantity' => 'required|integer|min:1',
    //         ]);

    //         $user = Auth::user();
    //         if (!$user) {
    //             session(['url.intended' => url()->previous()]);
    //             return redirect()->route('login')->with('error', 'Please login to proceed');
    //         }

    //         $book = Book::findOrFail($request->book_id);
    //         $quantity = max((int)$request->quantity, 1);
    //         $totalAmount = $book->price * $quantity;

    //         // dd($totalAmount, $book->price, $quantity);
    //         $data = [
    //             'reference' => uniqid("Ref_"),
    //             'email' => $user->email,
    //             'name' => $user->name,
    //             'amount' => $totalAmount * 100,
    //             'currency' => 'NGN',
    //             'metadata' => json_encode([
    //                 'user_id' => $user->id,
    //                 'book_id' => $book->id,
    //                 'quantity' => $quantity,
    //             ]),
    //         ];
    //         // dd($data);

    //         $transaction = BookTransaction::create([
    //             'user_id' => $user->id,
    //             'book_id' => $book->id,
    //             'amount' => $totalAmount,
    //             'quantity' => $quantity,
    //             'transaction_ref' => $data['reference'],
    //             'status' => 'pending',
    //         ]);

    //         session(['transaction_id' => $transaction->id]);

    //         return Paystack::getAuthorizationUrl($data)->redirectNow();
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', $e->getMessage());
    //         // return redirect('https://paystack.com/pay/your_test_link');

    //     }
    // }


    // public function redirectToGateway(Request $request)
    // {

    //     try {
    //         $request->validate([
    //             'book_id' => 'required|exists:books,id',
    //             'quantity' => 'required|integer|min:1',
    //         ]);

    //         // dd($request->quantity);

    //         $user = Auth::user();

    //         if (!$user) {
    //             session(['url.intended' => url()->previous()]);
    //             return redirect()->route('login')->with('error', 'Please login to proceed');
    //         }

    //         $book = Book::findOrFail($request->book_id);
    //         $price = $book->price;
    //         $totalAmount = $price * $request->quantity;


    //         // dd([
    //         //     'submitted_quantity' => $request->quantity,
    //         //     'book_price' => $book->price,
    //         //     'total_calculated' => $book->price * $request->quantity
    //         // ]);

    //         // dd($totalAmount);
    //         //    $inKobo = $totalAmount * 100;
    //         $data = [
    //             'email' => $user->email,
    //             'amount' => $totalAmount * 100,
    //             'reference' => Paystack::genTranxRef(),
    //             'currency' => 'NGN',
    //             'metadata' => json_encode([
    //                 'user_id' => $user->id,
    //                 'book_id' => $book->id,
    //                 'quantity' => $request->quantity,
    //             ]),
    //         ];

    //         // dd($data);


    //         $transcation = Booktransaction::create([
    //             'user_id' => $user->id,
    //             'book_id' => $book->id,
    //             'amount' =>  $totalAmount,
    //             'quantity' => $request->quantity,
    //             'transaction_ref' => $data['reference'],
    //             'status' => 'pending',
    //         ]);

    //         session(['transaction_id' => $transcation->id]);

    //         // request()->merge($data); // this tells Paystack what to use          
    //         return Paystack::getAuthorizationUrl($data)->redirectNow(); // now it works
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', $e->getMessage());
    //     }
    // }


    public function redirectToGateway(Request $request)
    {
        try {
            $request->validate([
                'book_id' => 'required|exists:books,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $user = Auth::user();
            if (!$user) {
                session(['url.intended' => url()->previous()]);
                return redirect()->route('login')->with('error', 'Please login to proceed');
            }

            $book = Book::findOrFail($request->book_id);
            $price = $book->price;
            $totalAmount = $price * $request->quantity;

            $data = [
                'email' => $user->email,
                'amount' => $totalAmount * 100, // Convert to kobo
                'reference' => Paystack::genTranxRef(),
                'currency' => 'ZAR',
                'metadata' => json_encode([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'quantity' => $request->quantity,
                ]),
            ];

            $transaction = Booktransaction::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'amount' => $totalAmount,
                'quantity' => $request->quantity,
                'transaction_ref' => $data['reference'],
                'status' => 'pending',
            ]);

            session(['transaction_id' => $transaction->id]);

            try {
                // Attempt to redirect to Paystack
                return Paystack::getAuthorizationUrl($data)->redirectNow();
            } catch (\Exception $e) {
                // Log or return the exact Paystack error
                dd('Paystack Redirect Error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Paystack Error: ' . $e->getMessage());
            }
        } catch (\Exception $e) {
            dd('General Payment Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }



    public function handleGatewayCallback()
    {
        $paymentDetails = Paystack::getPaymentData();

        // dd($paymentDetails);

        if (!session()->has('transaction_id')) {
            return redirect()->back()->with('error', 'Transaction session not found');
        }

        $transactionId = session('transaction_id');
        $transaction = BookTransaction::find($transactionId);
        // dd($transaction);

        if (!$transaction) {
            return redirect()->back()->with('error', 'Transation not found');
        }

        if ($paymentDetails['status'] !== true || $paymentDetails['data']['status'] !== "success") {
            $transaction->update([
                'status' => 'failed',
                'payment_details' => json_encode($paymentDetails),
            ]);

            session()->forget('transaction_id');
            return redirect()->back()->with('error', 'Payment failed. Please try again');
        }

        // payment was successful
        $transaction->update([
            'status' => 'success',
            'transaction_id' => $paymentDetails['data']['id'],
            'payment_details' => json_encode($paymentDetails),
            'time_of_payment' => now(),
        ]);

        // dd('payment successful');
        $metadata = $paymentDetails['data']['metadata'] ?? [];

        if (isset($metadata['book_id'], $metadata['user_id'])) {
            $user = Auth::user();
            $book = Book::findOrFail($metadata['book_id']);

            BookOrder::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'quantity' => $metadata['quantity'],
                'amount' => $book->price * $metadata['quantity'],
                'status' => 'paid',
            ]);

            session()->forget(['transaction_id', 'book_id']);

            return redirect('/')->with('success', 'Payment successful. Your book order has been place');
        }
    }
}
