

@extends('Theinggi.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="border rounded p-4">
                <h3 class="text-center mb-4">Review Your Order</h3>
                <div class="mb-4">
                    <h5 class="border-bottom pb-2">Order Details</h5>
                    <ul class="list-unstyled">
                        <li class="d-flex justify-content-between">
                            <span>Total Amount:</span>
                            <strong>{{ number_format($totals, 2) }}</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Tax:</span>
                            <strong>0.00</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Delivery:</span>
                            <strong>3000.00</strong>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('currentPost') }}" method="POST" class="mb-3">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="address" class="form-label">Shipping Address:</label>
                        <textarea name="address" id="address" class="form-control" placeholder="Enter your address..." rows="3" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone" class="form-label">Phone Number:</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" required>
                    </div>

                    <div class="form-group mb-4">
                        <label for="payment" class="form-label">Payment Type:</label>
                        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                            <label class="btn btn-outline-secondary flex-fill">
                                <input type="radio" name="payment" value="Cash on Delivery" required> Cash on Delivery
                            </label>
                            <label class="btn btn-outline-secondary flex-fill">
                                <input type="radio" name="payment" value="mobile banking" required> Mobile Banking
                            </label>
                            <label class="btn btn-outline-secondary flex-fill">
                                <input type="radio" name="payment" value="visa card" required> Visa Card
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-secondary w-100">Place Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

