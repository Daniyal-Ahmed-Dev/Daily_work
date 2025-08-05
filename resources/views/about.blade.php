@extends('template')

@section('title')

About us

@endsection

@section('about')

<div class="container-fluid contact-section">
    <div class="row text-center justify-content-center align-items-center">
        <div class="col-md-5 mb-4 mb-md-0">
            <h4 class="fw-bold">Contact<br>us today</h4>
        </div>
        <div class="col-md-2 d-flex flex-column align-items-center">
            <div class="contact-icon">
                💬
            </div>
            <h5 class="fw-bold">Chat</h5>
            <button class="btn btn-purple-outline rounded mt-2">Start chat</button>
        </div>
        <div class="col-md-1 d-none d-md-flex justify-content-center">
            <div class="vertical-divider"></div>
        </div>
        <div class="col-md-2 d-flex flex-column align-items-center">
            <div class="contact-icon">
                ✉️
            </div>
            <h5 class="fw-bold">Feedback</h5>
            <button class="btn btn-outline-dark btn-rounded-outline mt-2">Leave feedback</button>
        </div>
    </div>
</div>

@endsection