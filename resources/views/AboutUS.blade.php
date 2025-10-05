@extends('layout')

@section('title', 'About Us')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/AboutUs.css') }}">
@endsection

@section('content')

<div class="d-flex flex-column flex-md-row">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-0">
        <!-- Mobile close button -->
        <div class="d-md-none p-2 border-bottom">
            <button id="sidebarClose" class="btn btn-sm btn-outline-secondary w-100">Close ×</button>
        </div>

        <!-- Sidebar links -->
        <div class="flex-grow-2">
            <a href="{{ route('student.home') }}" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="" class="hover-stalls d-flex align-items-center p-3">
                <i class="fas fa-store me-4"></i> Stalls
            </a>
            <a href="{{ route('about-us') }}" class="hover-about d-flex align-items-center p-3">
                <i class="fas fa-info-circle me-4"></i> About Us
            </a>
        </div>

        <!-- Logout -->
        <form method="POST" action="">
            @csrf
            <button type="submit" class="hover-logout w-100 d-flex align-items-center p-3 border-0 text-start bg-white">
                <i class="fas fa-sign-out-alt me-4"></i> Logout
            </button>
        </form>
    </aside>

    <div class="container py-5">
        <h1 class="about-us-title mb-4">About Us</h1>
        <p class="about-us-content">Welcome to our Student Meal Portal! This platform is designed to make it easier for students to browse meals, check nutritional information, and pre-order their favorites.</p>
        
        <h3 class="about-us-title mt-5">Our Mission</h3>
        <p class="about-us-content">To provide a convenient and user-friendly way for students to access meal options on campus while promoting healthy eating habits.</p>

        <h3 class="about-us-title mt-5">Contact Us</h3>
        <p class="about-us-content">Email: support@studentmeals.com</p>
        <p class="about-us-content">Phone: +63 912 345 6789</p>
    </div>
@endsection