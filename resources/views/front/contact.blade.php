@extends('front.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <h1>Contact Page</h1>
                <form method="POST" action="{{ url('send-message') }}" class="form border rounded p-3">
                    @csrf
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger p-1">
                                {{ $error }}
                            </div>
                        @endforeach
                    @endif

                    @if (session('success') != null)
                        <div class="alert alert-success p-1">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="Email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="Email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" name="message" id="message" rows="4"></textarea>
                    </div>
                    <button type="submit" class="form-control btn btn-primary">Send Message</button>
                </form>
            </div>

        </div>
    </div>
    </div>
@endsection
