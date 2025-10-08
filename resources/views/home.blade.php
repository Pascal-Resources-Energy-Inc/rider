@extends('layouts.header')

@section('content')
<div class="content-area">
    <!-- Top Header Section -->
    <div class="page-header-nya">
        <div class="greeting-section">
            <h2>Hello Rider_John!</h2>
            <p><small>Rides na?</small></p>
        </div>
        <div class="header-icons">
            <div class="notification-icon">
                <i class="bi bi-chat-dots-fill"></i>
                <span class="notification-badge">2</span>
            </div>
        </div>
    </div>

    <!-- Welcome Banner -->
    <div class="card border-0 rounded-4 mb-4 welcome-banner">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-7">
                    <h2 class="h4 fw-bold text-white mb-3 lh-sm">Welcome<br>Back Rider!</h2>
                    <button class="btn btn-light btn-sm fw-semibold rounded-3 px-3">
                        Start Driving Today
                    </button>
                </div>
                <div class="col-5 text-end">
                    <div class="location-pin rounded-circle d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-geo-alt-fill text-white" style="font-size: 32px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Section -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold mb-0 text-dark">Orders</h3>
            <a href="{{url('orders')}}" class="text-primary text-decoration-none fw-medium small">See more</a>
        </div>

        <div class="d-flex flex-column gap-3">
            <!-- Order Item 1 -->
            <div class="card border-0 rounded-4 shadow-sm order-card">
                <div class="card-body p-4">
                    <!-- Order Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="h5 fw-bold mb-0 text-dark">#429305</h4>
                        <button class="btn btn-primary rounded-circle p-0 call-btn d-flex align-items-center justify-content-center">
                            <i class="bi bi-telephone-fill text-white"></i>
                        </button>
                    </div>
                    
                    <!-- Customer Name -->
                    <p class="text-secondary mb-3" style="font-size: 14px;">Ella Nagal (MD)</p>
                    
                    <!-- Locations -->
                    <div class="mb-3">
                        <div class="mb-2">
                            <p class="mb-0 text-dark lh-sm" style="font-size: 14px;">
                                Gaz Lite Mega Hub,<br>
                                Bustos Bulacan
                            </p>
                        </div>
                        <div>
                            <p class="mb-0 text-dark lh-sm" style="font-size: 14px;">
                                123 Isa y Street, Baliuag<br>
                                Bulacan
                            </p>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-3">
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge rounded-pill bg-primary text-white px-3 py-2" style="font-size: 12px;">Unpaid</span>
                            <span class="badge rounded-pill bg-light text-dark px-3 py-2" style="font-size: 12px; font-weight: 500;">Cash</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold align-self-end align-self-sm-center" 
                                style="font-size: 12px;"
                                onclick="window.location='{{ url('/view_detail') }}'">
                            View Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Order Item 2 -->
            <div class="card border-0 rounded-4 shadow-sm order-card">
                <div class="card-body p-4">
                    <!-- Order Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="h5 fw-bold mb-0 text-dark">#429305</h4>
                        <button class="btn btn-primary rounded-circle p-0 call-btn d-flex align-items-center justify-content-center">
                            <i class="bi bi-telephone-fill text-white"></i>
                        </button>
                    </div>
                    
                    <!-- Customer Name -->
                    <p class="text-secondary mb-3" style="font-size: 14px;">Billy Lariosa (MD)</p>
                    
                    <!-- Locations -->
                    <div class="mb-3">
                        <div class="mb-2">
                            <p class="mb-0 text-dark lh-sm" style="font-size: 14px;">
                                Gaz Lite Mega Hub,<br>
                                Bustos Bulacan
                            </p>
                        </div>
                        <div>
                            <p class="mb-0 text-dark lh-sm" style="font-size: 14px;">
                                456 Isa y Street, Baliuag<br>
                                Bulacan
                            </p>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-3">
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge rounded-pill bg-primary text-white px-3 py-2" style="font-size: 12px;">Unpaid</span>
                            <span class="badge rounded-pill bg-light text-dark px-3 py-2" style="font-size: 12px; font-weight: 500;">Gcash</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold align-self-end align-self-sm-center" 
                                style="font-size: 12px;">
                            View Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style> 
    .page-header-nya {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

   :root {
        --primary-color: #01B8EA;
        --primary-hover: #0ea5d8;
    }

    /* Override Bootstrap primary color */
    .btn-primary {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: var(--primary-hover) !important;
        border-color: var(--primary-hover) !important;
    }

    .btn-outline-primary {
        color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .btn-outline-primary:hover {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        color: white !important;
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .bg-primary {
        background-color: var(--primary-color) !important;
    }

    .badge.bg-primary {
        background-color: var(--primary-color) !important;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: #01B8EA;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner .btn-light {
        transition: all 0.3s ease;
    }

    .welcome-banner .btn-light:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .location-pin {
        background: rgba(255, 255, 255, 0.2);
        width: 70px;
        height: 70px;
    }

    .notification-badge {
        background: #ca1f1f !important;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
        animation: pulse 2s infinite;
    }

    /* Call Button */
    .call-btn {
        width: 44px;
        height: 44px;
        box-shadow: 0 2px 8px rgba(1, 184, 234, 0.3);
        transition: all 0.3s ease;
    }

    .call-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(1, 184, 234, 0.4);
    }

    .call-btn i {
        font-size: 16px;
    }

    /* Order Card */
    .order-card {
        transition: all 0.3s ease;
        background: #ffffff;
    }

    .order-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
    }

    /* Badge Styling */
    .badge {
        font-weight: 600;
    }

    .badge.bg-light {
        border: 1px solid #e0e0e0;
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .call-btn {
            width: 40px;
            height: 40px;
        }
        
        .call-btn i {
            font-size: 14px;
        }
        
        .location-pin {
            width: 60px;
            height: 60px;
        }

        .location-pin i {
            font-size: 28px !important;
        }

        .welcome-banner .card-body {
            padding: 1.5rem !important;
        }

        .order-card .card-body {
            padding: 1.25rem !important;
        }
    }

    @media (max-width: 480px) {
        .content-area {
            padding: 15px;
        }

        .page-header-nya {
            align-items: center;
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            padding: 15px 15px;
        }
    }
</style>
@endsection