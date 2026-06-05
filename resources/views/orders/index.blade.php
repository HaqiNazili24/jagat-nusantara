@extends('layouts.admin')

@section('content')

<h1>Order List</h1>

<hr>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Customer</th>
            <th>Alamat</th>
            <th>Pembayaran</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

    @foreach($orders as $order)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>

            {{ $order->firstname }}
            {{ $order->lastname }}

        </td>

        <td>{{ $order->delivery_address }}</td>

        <td>{{ $order->payment_method }}</td>

        <td>
            Rp {{ number_format($order->total_amount) }}
        </td>

        <td>

            @if($order->status == 0)

                <span class="badge bg-warning">
                    Pending
                </span>

            @else

                <span class="badge bg-success">
                    Completed
                </span>

            @endif

        </td>

        <td>

            @if($order->status == 0)

                <a href="/orders/selesai/{{ $order->id }}"
                   class="btn btn-success btn-sm">

                    Selesaikan

                </a>

            @else

                <button class="btn btn-secondary btn-sm" disabled>

                    Selesai

                </button>

            @endif

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

@endsection