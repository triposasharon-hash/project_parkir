@extends('layouts.app')

@section('content')

<h2>Dashboard Parkir Kampus</h2>
<p>Selamat datang di sistem parkir kampus.</p>

<div class="row mt-4">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                Total User <br>
                <h3>10</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                Kendaraan <br>
                <h3>25</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                Sedang Parkir <br>
                <h3>8</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                Pembayaran <br>
                <h3>15</h3>
            </div>
        </div>
    </div>

</div>

@endsection