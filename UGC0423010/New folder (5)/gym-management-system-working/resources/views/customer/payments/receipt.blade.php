@extends('customer.layouts.app')

@section('title', 'Payment Receipt')
@section('page-title', 'Payment Receipt')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Payment Receipt</h5>
                    <a href="{{ route('customer.payments.history') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to History
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user me-2 text-primary"></i>Member Information</h6>
                            <p><strong>Name:</strong> {{ $payment->member->name }}</p>
                            <p><strong>Email:</strong> {{ $payment->member->email }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h6><i class="fas fa-building me-2 text-success"></i>Hermes Fitness</h6>
                            <p><strong>Transaction ID:</strong> {{ $payment->transaction_id }}</p>
                            <p><strong>Date:</strong> {{ $payment->payment_date->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Trainer</th>
                                            <th>Session Type</th>
                                            <th>Date & Time</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $payment->booking->trainer->name }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $payment->booking->session_type)) }}</td>
                                            <td>
                                                {{ $payment->booking->booking_date->format('M d, Y') }}<br>
                                                <small>{{ $payment->booking->start_time->format('h:i A') }} - {{ $payment->booking->end_time->format('h:i A') }}</small>
                                            </td>
                                            <td>${{ number_format($payment->amount, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-success text-center">
                                <h5><i class="fas fa-check-circle me-2"></i>Payment Successful</h5>
                                <p class="mb-0">Your payment has been processed successfully.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button class="btn btn-primary" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Print Receipt
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
