@extends('layouts.app')

@section('content')

<h3>Dashboard</h3>

<div class="row">
<div class="col-md-4">
<div class="card p-3 bg-primary text-white">
Total Barang: {{ $total }}
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-warning text-white">
Dipinjam: {{ $dipinjam }}
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-success text-white">
Tersedia: {{ $tersedia }}
</div>
</div>
</div>

<canvas id="chart" class="mt-4"></canvas>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: ['Tersedia','Dipinjam'],
        datasets: [{
            data: [{{ $tersedia }}, {{ $dipinjam }}],
            backgroundColor: ['green','orange']
        }]
    }
});
</script>

@endsection