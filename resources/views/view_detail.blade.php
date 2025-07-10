@extends('layouts.header')

@section('content')
<div class="content-area-fix">
    <div class="page-header-nya">
      <button class="back-btn" onclick="history.back()">
        <i class="bi bi-arrow-left"></i>
      </button>
      <h1 class="page-title">Product Details</h1>
    </div>

    <!-- Customer Info Section -->
    <div class="bg-white mb-3">
        <div class="container-fluid px-4 py-4">
            <h2 class="h4 fw-bold text-dark mb-4">Ella Nagal</h2>
            
            <!-- Location Details -->
            <div class="mb-4">
                <div class="mb-3">
                    <p class="mb-0 text-dark lh-sm">
                        Gaz Lite Mega Hub,<br>
                        Bustos Bulacan
                    </p>
                </div>
                <div>
                    <p class="mb-0 text-dark lh-sm">
                        123 Isa y Street, Baliuag<br>
                        Bulacan
                    </p>
                </div>
            </div>
            
            <!-- Payment Status -->
            <div class="d-flex gap-2 flex-wrap">
                <span class="badge rounded-pill bg-primary px-3 py-2" style="font-size: 12px;">Unpaid</span>
                <span class="badge rounded-pill bg-light text-dark px-3 py-2" style="font-size: 12px; font-weight: 500;">Cash</span>
            </div>
        </div>
    </div>

    <!-- Delivery Instructions -->
    <div class="bg-white mb-3">
        <div class="container-fluid px-4 py-4">
            <h3 class="h6 fw-bold text-dark mb-2">Delivery instructions</h3>
            <p class="text-secondary mb-0 small">Hapag sa laag, ipadeliver!</p>
        </div>
    </div>

    <!-- Order Details -->
    <div class="bg-white mb-3">
        <div class="container-fluid px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="h6 fw-bold text-dark mb-0">Order details</h3>
                <span class="fw-bold text-primary">Php. 920</span>
            </div>
            
            <!-- Order Items -->
            <div class="mb-4">
                <div class="mb-3">
                    <div class="fw-semibold text-dark mb-1">GAZ LITE LPG 330g</div>
                    <div class="text-secondary small">Php 650 • 10 pcs</div>
                </div>
                <div class="mb-3">
                    <div class="fw-semibold text-dark mb-1">GAZ LITE LPG 230g</div>
                    <div class="text-secondary small">Php 270 • 6 pcs</div>
                </div>
            </div>
            
            <!-- Payment Type -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <span class="text-secondary small">Payment Type</span>
                <span class="badge rounded-pill bg-primary px-3 py-2" style="font-size: 12px;">Cash</span>
            </div>
        </div>
    </div>

    <!-- Quick Message -->
    <div class="bg-white mb-5 pb-5">
        <div class="container-fluid px-4 py-4">
            <h3 class="h6 fw-bold text-dark mb-4">Quick Message</h3>
            
            <div class="d-flex flex-column gap-3">
                <label class="d-flex align-items-center gap-3 cursor-pointer">
                    <input type="radio" name="message" value="1" class="form-check-input mt-0 custom-radio">
                    <span class="text-dark">Message 1</span>
                </label>
                
                <label class="d-flex align-items-center gap-3 cursor-pointer">
                    <input type="radio" name="message" value="2" checked class="form-check-input mt-0 custom-radio">
                    <span class="text-dark">I'm On My Way</span>
                </label>
                
                <label class="d-flex align-items-center gap-3 cursor-pointer">
                    <input type="radio" name="message" value="3" class="form-check-input mt-0 custom-radio">
                    <span class="text-dark">Message 3</span>
                </label>
                
                <label class="d-flex align-items-center gap-3 cursor-pointer">
                    <input type="radio" name="message" value="4" class="form-check-input mt-0 custom-radio">
                    <span class="text-dark">Arrived at pickup location</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Bottom Action Button -->
    <div class="bg-white border-top">
        <div class="container-fluid px-4 py-3">
            <button class="btn btn-primary w-100 py-3 fw-bold text-uppercase rounded-3">
                Mark as Delivered
            </button>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .back-btn {
        background: none;
        border: none;
        color: #666;
        font-size: 18px;
        cursor: pointer;
        padding: 5px;
        transition: color 0.2s ease;
    }

    .back-btn:hover {
        color: #4A90E2;
    }

    .page-header-nya {
        background: #fff;
        padding: 20px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px !important; 
        position: relative;
        outline: 0.2px solid #e1e1e1ff;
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
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(1, 184, 234, 0.3);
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

    .badge.bg-light {
        border: 1px solid #e0e0e0;
    }

    /* Custom Radio Buttons */
    .custom-radio {
        width: 20px;
        height: 20px;
        border: 2px solid #ddd;
        border-radius: 50%;
        cursor: pointer;
        flex-shrink: 0;
    }

    .custom-radio:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .custom-radio:focus {
        box-shadow: none;
        border-color: var(--primary-color);
    }

    .cursor-pointer {
        cursor: pointer;
    }

    /* Back button hover effect */
    .btn-link:hover {
        color: var(--primary-color) !important;
    }

    /* Bottom action padding for fixed button */
    .bg-light.min-vh-100 {
        padding-bottom: 80px;
    }

    /* Smooth transitions */
    .btn,
    .badge,
    .custom-radio {
        transition: all 0.3s ease;
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .container-fluid {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
    }
</style>
@endsection