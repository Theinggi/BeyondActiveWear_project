@extends('admin.layout')
@section('content')
<div class="container mt-3">
    <div class="row">
        <div class="col-md-3">
            <div class="card  " style="height:150px; background-color:  rgb(228, 124, 141)">
                <div class="card-body mt-5">
                    <h4 class="card-title text-dark text-center">Register User</h4>
                    <h4 class="card-title text-dark text-center">{{$user}}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card" style="height:150px; background-color:  rgb(228, 124, 141)">
                <div class="card-body mt-5">
                    <h4 class="card-title text-dark text-center">Order</h4>
                    <h4 class="card-title text-dark text-center">{{$order}}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="height:150px; background-color:    rgb(228, 124, 141)">
                <div class="card-body mt-5">
                    <h4 class="card-title text-dark text-center">Sale</h4>
                    <h4 class="card-title text-dark text-center">{{$sales}}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card " style="height:150px; background-color:    rgb(228, 124, 141)">
                <div class="card-body mt-5">
                    <h4 class="card-title text-dark text-center">Message</h4>
                    <h4 class="card-title text-dark text-center">{{$message}}</h4>
                </div>
            </div>
        </div>
    </div>
</div>


   

<div class="container">
    <h1 class="mt-5">Sales by Day</h1>
    <div style="width: 75%">
        <canvas id="salesChart"></canvas>
    </div>
</div>
<div class="container">
    <h1 class="mt-5">Orders by Day</h1>
    <div style="width: 75%">
        <canvas id="orderChart"></canvas>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
        var ctx = document.getElementById('salesChart').getContext('2d');
        var ordersChart = new Chart(ctx, {
            type:'bar',
        data: {
            labels: @json($days),
            datasets: [{
                label: "Total Sales",
                data: @json($totals),
                backgroundColor: ["rgba(75, 192, 192, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 99, 132, 0.2","rgba(255, 159, 64, 0.2)"]
            }]

        },
        options: {
                    scales: {
                            y: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }
                }
        });

        var ctx = document.getElementById('orderChart').getContext('2d');
        var ordersChart = new Chart(ctx, {
            type:'bar',
        data: {
            labels: @json($days),
            datasets: [{
                label: "Total Orders",
                data: @json($totals),
                backgroundColor: ["rgba(255, 99, 132, 0.5)","rgba(54, 162, 235, 0.5)","rgba(75, 192, 192, 0.5)","rgba(255, 206, 86, 0.5)","rgba(153, 102, 255, 0.5)","rgba(255, 159, 64, 0.5)"]
            }]
            

        },
        
        options: {
                    scales: {
                            y: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }
                }
                
        


        });
</script>


    {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
   
</script> --}}

@endsection


