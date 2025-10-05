@extends('layout')

@section('title', 'Stalls Information')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StudentHomepage.css') }}">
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
            <a href="" class="hover-home d-flex align-items-center p-3">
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

    <div class="flex-grow-1 p-4">

        <!-- Mobile toggle button -->
        <button id="sidebarToggle" class="btn btn-outline-secondary d-md-none mb-3">☰ Menu</button>

        <!-- Top row: Search + Welcome + Profile -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 flex-wrap">

            <!-- Search Box (left) -->
            <form class="d-flex mb-2 mb-md-0" role="search">
                <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search">
                <button class="btn btn-search" type="submit">Search</button>
            </form>

            <!-- Welcome Text + User Image (right, edge-aligned) -->
            <div class="d-flex align-items-center ms-auto">
                <span class="me-3 fw-medium">Welcome, {{ $userName ?? 'Student' }}!</span>
                <img src="{{ asset('images/user.jpg') }}" alt="User Image" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
            </div>

    </div>

    <div class="container py-5">
        <h1 class="mb-4">Campus Stalls Information</h1>
        <p>Here you can find details about the different stalls available in our canteen.</p>

        <div class="row g-4">
            <!-- Example Stall Card -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Stall 1: Mang Juan’s Eatery</h5>
                        <p class="card-text">Serving Filipino classics like Adobo, Sinigang, and Caldereta.</p>
                        <p><strong>Location:</strong> Canteen, Ground Floor</p>
                        <p><strong>Operating Hours:</strong> 8:00 AM – 6:00 PM</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Stall 2: Healthy Bites</h5>
                        <p class="card-text">Offering salads, sandwiches, and fruit juices for health-conscious students.</p>
                        <p><strong>Location:</strong> Canteen, 2nd Floor</p>
                        <p><strong>Operating Hours:</strong> 9:00 AM – 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection