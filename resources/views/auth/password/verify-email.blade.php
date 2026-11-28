@extends('layouts.main')

@section('title','Linkora | Confirm your Email')

@section('content')

    <main class="py-5">
        <div class="container">
            <h1 class="h5 mb-3">
                Hello,
                <small class="text-muted">{{ auth()->user()->name }}</small>
            </h1>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            @if (session('status')=='verification-link-sent')
                                <div class="alert alert-success">
                                    We’ve sent a new verification link to your email address.
                                </div>
                            @endif
                            
                            <p class="mb-0"><strong>Your account is almost ready.</strong> Please confirm your email
                                by following the link we sent you.</p>
                            <p class="mb-0">If the message hasn’t arrived, you can request another verification link.</p>
                            <form action="{{ route('verification.send') }}" method="POST">
                                @csrf
                                <button class="btn btn-secondary mt-3">Send another verification link</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
@endsection