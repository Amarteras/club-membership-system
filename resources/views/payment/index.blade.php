<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Membership Payment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }
        .payment-method {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-method:hover {
            border-color: #0d6efd;
        }
        .payment-method.selected {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Complete Your Membership Payment</h3>
                    </div>
                    <div class="card-body">
                        <!-- Payment Summary -->
                        <div class="payment-summary mb-4">
                            <h4>Order Summary</h4>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Membership Type:</span>
                                <span class="fw-bold">{{ ucfirst($membership->type) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Duration:</span>
                                <span>1 Month</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="h5">Total Amount:</span>
                                <span class="h5">${{ number_format($membership->price, 2) }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('payment.process') }}">
                            @csrf
                            <input type="hidden" name="membership_id" value="{{ $membership->id }}">

                            <!-- Payment Method Selection -->
                            <div class="mb-4">
                                <label class="form-label">Select Payment Method</label>
                                
                                <!-- Credit Card -->
                                <div class="payment-method" onclick="selectPaymentMethod('credit_card')">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                            id="credit_card" value="credit_card" required>
                                        <label class="form-check-label" for="credit_card">
                                            Credit Card
                                        </label>
                                    </div>
                                    <div class="mt-3" id="credit_card_details">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Card Number</label>
                                                <input type="text" class="form-control" name="card_number" 
                                                    placeholder="1234 5678 9012 3456">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Expiry</label>
                                                <input type="text" class="form-control" name="card_expiry" 
                                                    placeholder="MM/YY">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">CVV</label>
                                                <input type="text" class="form-control" name="card_cvv" 
                                                    placeholder="123">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PayPal -->
                                <div class="payment-method" onclick="selectPaymentMethod('paypal')">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                            id="paypal" value="paypal">
                                        <label class="form-check-label" for="paypal">
                                            PayPal
                                        </label>
                                    </div>
                                </div>

                                <!-- Bank Transfer -->
                                <div class="payment-method" onclick="selectPaymentMethod('bank_transfer')">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                            id="bank_transfer" value="bank_transfer">
                                        <label class="form-check-label" for="bank_transfer">
                                            Bank Transfer
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Pay ${{ number_format($membership->price, 2) }}
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-link">
                                    Cancel and Return to Dashboard
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function selectPaymentMethod(method) {
            // Remove selected class from all payment methods
            document.querySelectorAll('.payment-method').forEach(payment => {
                payment.classList.remove('selected');
            });
            
            // Add selected class to clicked payment method
            event.currentTarget.classList.add('selected');
            
            // Set the radio button value
            document.getElementById(method).checked = true;
        }
    </script>
</body>
</html> 