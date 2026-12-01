
@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="p-5 bg-light rounded-3 border">
                    <div class="text-center mb-4">
                        <i class="bi-person-circle fs-1"></i>
                        <h4>My Profile</h4>
                    </div>

                    <hr>

                    @auth
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" class="form-control"
                                value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                value="{{ Auth::user()->email }}" readonly>
                        </div>
                    @endauth

                    <hr>

                    <a href="{{ route('home') }}" class="btn btn-dark w-100">
                        <i class="bi-arrow-left me-2"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
