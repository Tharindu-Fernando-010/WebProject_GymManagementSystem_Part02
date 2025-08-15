@extends('customer.layouts.app')

@section('title', 'Payment Successful')
@section('page-title', 'Payment Successful')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                    </div>
                    <h3 class="text-success">Payment Successful!</h3>
                    <p class="lead">Your payment has been processed successfully.</p>
                    
                    <div class="alert alert-info">
                        <h5>Transaction Details</h5>
                        <p><strong>Transaction ID:</strong> {{ $payment->transaction_id }}</p>
                        <p><strong>Amount:</strong> ${{ number_format($payment->amount, 2) }}</p>
                        <p><strong>Date:</strong> {{ $payment->payment_date->format('M d, Y h:i A') }}</p>
                        <p><strong>Trainer:</strong> {{ $payment->booking->trainer->name }}</p>
                        <p><strong>Session:</strong> {{ ucfirst(str_replace('_', ' ', $payment->booking->session_type)) }}</p>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                        <a href="{{ route('customer.bookings.show', $payment->booking) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-calendar-check me-1"></i>Booking Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
