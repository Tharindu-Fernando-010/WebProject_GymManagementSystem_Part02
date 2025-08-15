@extends('customer.layouts.app')

@section('title', 'Book a Trainer')
@section('page-title', 'Book a Trainer')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Select a Trainer and Session</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('customer.bookings.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="trainer_id" class="form-label">Select Trainer</label>
                            <select name="trainer_id" id="trainer_id" class="form-select" required>
                                <option value="">Choose a trainer</option>
                                @foreach($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                                @endforeach
                            </select>
                            @error('trainer_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="booking_date" class="form-label">Session Date</label>
                            <input type="date" name="booking_date" id="booking_date" class="form-control" min="{{ now()->addDay()->format('Y-m-d') }}" required>
                            @error('booking_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="session_type" class="form-label">Session Type</label>
                            <select name="session_type" id="session_type" class="form-select" required>
                                <option value="">Choose session type</option>
                                <option value="personal_training">Personal Training ($75.00)</option>
                                <option value="group_session">Group Session ($45.00)</option>
                                <option value="consultation">Consultation ($50.00)</option>
                            </select>
                            @error('session_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Any special requirements or notes for your trainer..."></textarea>
                            @error('notes')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('customer.bookings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Bookings
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calendar-plus me-1"></i>Create Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
