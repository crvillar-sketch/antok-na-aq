@extends('layout')

@section('title', 'Student Homepage')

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

    <!-- Main Content -->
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

    <!-- Student Meal Navigation -->
    <div class="student-meal-nav d-flex flex-wrap align-items-center gap-3 mb-4">

        <!-- Navigation Links -->
        <a href="#">Student Meal</a>
        <a href="#">Breakfast</a>
        <a href="#">Lunch</a>
        <a href="#">Snacks</a>
        <a href="#">Drinks</a>
        <a href="#">Solo Meal</a>

        <!-- Pre-Order Button (far right) -->
        <button class="btn btn-primary ms-auto">Pre-Order</button>
    </div>

    <!-- Food Section -->
    <div class="food-section row g-4">

        <!-- Example Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <!-- Food Image -->
                <img src="{{ asset('images/adobo.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">

                <!-- Card Body -->
                <div class="card-body d-flex flex-column">

                    <!-- Name and Price Row -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Adobong Manok</h5>
                        <span class="text-muted">₱120</span>
                    </div>

                    <!-- Ratings and Calories Row -->
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 350 kcal</span>
                    </div>

                    <!-- Optional: Order Button -->
                    <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

        <!-- Another Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/caldereta.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Caldereta</h5>
                        <span class="text-muted">₱80</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 180 kcal</span>
                    </div>
                        <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

        <!-- Another Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/rice.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Rice</h5>
                        <span class="text-muted">₱80</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 180 kcal</span>
                    </div>
                        <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

        <!-- Another Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/chicken.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Fried Chicken</h5>
                        <span class="text-muted">₱80</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 180 kcal</span>
                    </div>
                        <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

        <!-- Another Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/pasta.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Spaghetti</h5>
                        <span class="text-muted">₱80</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 180 kcal</span>
                    </div>
                        <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

        <!-- Another Food Item -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/palamig.jpg') }}" class="card-img-top" alt="Food Image" style="height:150px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">Sago't Gulaman</h5>
                        <span class="text-muted">₱10</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Ratings:</strong> ★★★★☆</span>
                        <span><strong>Calories:</strong> 50 kcal</span>
                    </div>
                        <button class="btn btn-available mt-auto">Available</button>
                </div>
            </div>
        </div>

    </div>








</div>



</div>

<!-- Sidebar toggle script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    toggle?.addEventListener('click', () => sidebar.classList.add('active'));
    closeBtn?.addEventListener('click', () => sidebar.classList.remove('active'));
});
</script>
@endsection