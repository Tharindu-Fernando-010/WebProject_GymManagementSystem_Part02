@extends('customer.layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Session with {{ $booking->trainer->name }}</h5>
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Bookings
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user-tie me-2 text-success"></i>Trainer Information</h6>
                            <p><strong>Name:</strong> {{ $booking->trainer->name }}</p>
                            <p><strong>Email:</strong> {{ $booking->trainer->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-calendar me-2 text-primary"></i>Session Details</h6>
                            <p><strong>Session Type:</strong> {{ ucfirst(str_replace('_', ' ', $booking->session_type)) }}</p>
                            <p><strong>Date:</strong> {{ $booking->booking_date->format('M d, Y') }}</p>
                            <p><strong>Time:</strong> {{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</p>
                            <p><strong>Status:</strong> 
                                @if($booking->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </p>
                            <p><strong>Price:</strong> ${{ number_format($booking->price, 2) }}</p>
                        </div>
                    </div>
                    
                    @if($booking->notes)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h6><i class="fas fa-sticky-note me-2 text-info"></i>Notes</h6>
                                <p>{{ $booking->notes }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if($booking->status === 'pending')
                        <div class="row mt-4">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('customer.bookings.payment', $booking) }}" class="btn btn-success btn-lg">
                                    <i class="fas fa-credit-card me-2"></i>Make Payment
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
