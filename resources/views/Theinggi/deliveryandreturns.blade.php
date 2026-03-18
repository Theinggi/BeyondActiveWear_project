
@extends('Theinggi.layout')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 font-weight-bold">Delivery & Returns</h1>
        <p class="lead">We ensure a seamless shopping experience from start to finish.</p>
    </div>
    <div class="row">
        <div class="col-lg-10 offset-lg-1">
            <!-- Shipping Policy Section -->
            <section class="mb-5 p-4 bg-secondary text-light rounded shadow-sm">
                <h2 class="font-weight-bold">Shipping Information</h2>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h4 class="mb-3"><i class="fas fa-box-open mr-2"></i> Domestic Shipping</h4>
                        <p>We process orders within 1-2 business days. Standard shipping typically takes 5-7 business days, while express shipping is 2-3 business days. Enjoy free standard shipping on orders over $100.</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3"><i class="fas fa-globe-americas mr-2"></i> International Shipping</h4>
                        <p>We ship worldwide with varying delivery times depending on the destination. Note that customs fees and duties are the responsibility of the customer.</p>
                    </div>
                    <div class="col-md-6 mt-4">
                        <h4 class="mb-3"><i class="fas fa-truck mr-2"></i> Order Tracking</h4>
                        <p>Once your order ships, you'll receive a tracking number via email. Use it to track your package on our website or the carrier's site.</p>
                    </div>
                    <div class="col-md-6 mt-4">
                        <h4 class="mb-3"><i class="fas fa-exclamation-circle mr-2"></i> Delivery Issues</h4>
                        <p>Encounter a problem with your delivery? Contact our support team at <a href="mailto:support@beyond.com" class="text-light font-weight-bold">support@beyond.com</a>, and we'll resolve it swiftly.</p>
                    </div>
                </div>
            </section>

            <!-- Returns & Exchanges Section -->
            <section class="mb-5 p-4 bg-light rounded shadow-sm">
                <h2 class="font-weight-bold text-secondary">Returns & Exchanges</h2>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h4 class="mb-3"><i class="fas fa-undo-alt text-secondary mr-2"></i> Return Policy</h4>
                        <p>Returns are accepted within 30 days of delivery. Items must be in their original condition. Sale items and gift cards are non-refundable. Return shipping is at the customer's expense unless the item is defective or incorrect.</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3"><i class="fas fa-exchange-alt text-secondary mr-2"></i> Exchanges</h4>
                        <p>For exchanges, return the original item and place a new order. This ensures faster processing and product availability.</p>
                    </div>
                    <div class="col-md-6 mt-4">
                        <h4 class="mb-3"><i class="fas fa-credit-card text-secondary mr-2"></i> Refunds</h4>
                        <p>Refunds are processed within 7-10 business days after we receive and inspect your return. The refund will be credited to your original payment method.</p>
                    </div>
                    <div class="col-md-6 mt-4">
                        <h4 class="mb-3"><i class="fas fa-box text-secondary mr-2"></i> Damaged or Defective Items</h4>
                        <p>If you receive a damaged or defective item, please contact us immediately at <a href="mailto:support@beyond.com" class="text-secondary font-weight-bold">support@beyond.com</a>. We'll arrange for a replacement or refund at no extra cost.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

