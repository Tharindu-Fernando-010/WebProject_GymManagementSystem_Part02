@extends('customer.layouts.app')

@section('title', 'Payment Gateway')
@section('page-title', 'Payment Gateway')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Complete Your Payment</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Session Details</h6>
                                <p><strong>Trainer:</strong> {{ $booking->trainer->name }}</p>
                                <p><strong>Session Type:</strong> {{ ucfirst(str_replace('_', ' ', $booking->session_type)) }}</p>
                                <p><strong>Date:</strong> {{ $booking->booking_date->format('M d, Y') }}</p>
                                <p><strong>Time:</strong> {{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</p>
                                <p><strong>Amount:</strong> ${{ number_format($booking->price, 2) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('customer.payments.process', $booking) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" name="card_number" id="card_number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="16" required>
                            @error('card_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="card_holder_name" class="form-label">Cardholder Name</label>
                            <input type="text" name="card_holder_name" id="card_holder_name" class="form-control" placeholder="John Doe" required>
                            @error('card_holder_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="expiry_month" class="form-label">Expiry Month</label>
                                <input type="text" name="expiry_month" id="expiry_month" class="form-control" placeholder="MM" maxlength="2" required>
                                @error('expiry_month')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="expiry_year" class="form-label">Expiry Year</label>
                                <input type="text" name="expiry_year" id="expiry_year" class="form-control" placeholder="YYYY" maxlength="4" required>
                                @error('expiry_year')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" name="cvv" id="cvv" class="form-control" placeholder="123" maxlength="3" required>
                                @error('cvv')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="billing_address" class="form-label">Billing Address</label>
                            <input type="text" name="billing_address" id="billing_address" class="form-control" placeholder="123 Main Street" required>
                            @error('billing_address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="billing_city" class="form-label">City</label>
                                <input type="text" name="billing_city" id="billing_city" class="form-control" placeholder="City" required>
                                @error('billing_city')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_zip" class="form-label">ZIP Code</label>
                                <input type="text" name="billing_zip" id="billing_zip" class="form-control" placeholder="ZIP Code" required>
                                @error('billing_zip')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Booking
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-circle me-1"></i>Confirm Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
