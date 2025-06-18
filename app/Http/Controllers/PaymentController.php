<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Membership $membership)
    {
        return view('payment.index', compact('membership'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'membership_id' => 'required|exists:memberships,id',
            'payment_method' => 'required|in:credit_card,paypal,bank_transfer',
            'card_number' => 'required_if:payment_method,credit_card',
            'card_expiry' => 'required_if:payment_method,credit_card',
            'card_cvv' => 'required_if:payment_method,credit_card',
        ]);

        // Get the membership
        $membership = Membership::findOrFail($request->membership_id);

        // Create payment record
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'membership_id' => $membership->id,
            'amount' => $membership->price,
            'status' => 'completed', // In real app, this would be 'pending' until payment confirmation
        ]);

        // Update user's membership
        $user = Auth::user();
        $user->membership_id = $membership->id;
        $user->save();

        // Redirect to success page
        return redirect()->route('payment.success')->with('success', 'Payment successful! Your membership has been activated.');
    }

    public function success()
    {
        return view('payment.success');
    }
} 