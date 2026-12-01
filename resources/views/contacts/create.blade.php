@extends('layouts.main')

@section('title','Linkora | Add Contact')

@section('content')
    

    <main class="py-5">
      <div class="container">
        <div class="row justify-content-md-center">
          <div class="col-md-8">
            <div class="card">
              <div class="card-header card-title">
                <strong>Add Contact</strong>
              </div>           
              <div class="card-body">
                <form action="{{ route('contacts.store') }}" method="POST">
                  <input type="hidden" name="_token" value="{{ csrf_token() }}">
                  @include('contacts._form')</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
@endsection
