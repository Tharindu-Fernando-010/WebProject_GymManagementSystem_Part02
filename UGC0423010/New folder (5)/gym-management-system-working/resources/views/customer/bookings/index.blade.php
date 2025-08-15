@extends('customer.layouts.app')

@section('title', 'My Bookings')
@section('page-title', 'My Bookings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Booking History</h5>
                    <a href="{{ route('customer.bookings.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Book a Trainer
                    </a>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Trainer</th>
                                        <th>Session Type</th>
                                        <th>Date & Time</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->trainer->name }}</td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ ucfirst(str_replace('_', ' ', $booking->session_type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $booking->booking_date->format('M d, Y') }}<br>
                                                <small>{{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</small>
                                            </td>
                                            <td>${{ number_format($booking->price, 2) }}</td>
                                            <td>
                                                @if($booking->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($booking->status === 'confirmed')
                                                    <span class="badge bg-success">Confirmed</span>
                                                @elseif($booking->status === 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                @if($booking->status === 'pending')
                                                    <a href="{{ route('customer.bookings.payment', $booking) }}" class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-credit-card"></i> Pay
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $bookings->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No bookings found</h5>
                            <p class="text-muted">You haven't made any bookings yet.</p>
                            <a href="{{ route('customer.bookings.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Book Your First Session
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
