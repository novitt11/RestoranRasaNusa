@extends('templates.app')

@section('title', 'Transaction Receipt - RasaNusa')

@section('content')
@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="card-title mb-4">Transaction Receipt</h4>

                    <!-- Restaurant Info -->
                    <div class="mb-3">
                        <h5>RASA NUSA</h5>
                        <p class="mb-1">Authentic Indonesian Cuisine</p>
                        <p class="mb-1">Jl. Rasa Nusantara No. 123</p>
                        <p class="mb-3">Tel: (021) 123-4567</p>
                    </div>

                    <!-- Transaction Details -->
                    <div class="text-start mb-3">
                        <p class="mb-1"><strong>Transaction ID:</strong> #{{ $transaction->id }}</p>
                        <p class="mb-1"><strong>Date:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-1"><strong>Customer:</strong> {{ $transaction->user->name }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($transaction->status) }}</p>
                    </div>

                    <hr>

                    <!-- Order Items -->
                    <div class="text-start mb-3">
                        <h6>Order Items:</h6>
                        @foreach($transaction->transactionDetails as $detail)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $detail->menu->name }} ({{ $detail->quantity }}x)</span>
                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>

                    <hr>

                    <!-- Totals -->
                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->promo_discount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount ({{ $transaction->promo->name }}):</span>
                            <span>-Rp {{ number_format($transaction->promo_discount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-3">
                            <strong>TOTAL:</strong>
                            <strong>Rp {{ number_format($transaction->final_total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- QR Code -->
                    <div class="mb-3">
                        {!! QrCode::size(100)->generate(route('user.transaction.show', $transaction->id)) !!}
                        <p class="text-muted small mt-1">Scan to view transaction</p>
                    </div>

                    <!-- Footer Message -->
                    <div class="mt-3">
                        <p class="mb-1">Thank you for your order!</p>
                        <p class="mb-1">Please come again</p>
                        <small class="text-muted">Generated on {{ now()->format('d/m/Y H:i:s') }}</small>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center mt-3">
                <a href="{{ route('user.menu') }}" class="btn btn-primary me-2">
                    <i class="fas fa-utensils me-1"></i>Order Again
                </a>
                <a href="{{ route('user.home') }}" class="btn btn-secondary">
                    <i class="fas fa-home me-1"></i>Back to Home
                </a>
                <button onclick="window.print()" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-print me-1"></i>Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function printReceipt() {
    window.print();
}
</script>
@endsection
