
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders | PharmaCare</title>
    <style>
        body { font-family: Arial; background: #f3f4f6; padding: 30px; }
        .container { max-width: 1100px; margin: auto; }
        h1 { color: #166534; }
        .order {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        select, button {
            padding: 10px;
            border-radius: 6px;
        }
        button {
            background: #15803d;
            color: white;
            border: none;
            cursor: pointer;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h1>Manage Customer Orders</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @foreach($orders as $order)
        <div class="order">
            <h3>Order #{{ $order->id }}</h3>

            <p>Customer: {{ $order->user->name }}</p>
            <p>Total: {{ number_format($order->total_amount, 3) }} TND</p>
            <p>Current status: <strong>{{ ucfirst($order->status) }}</strong></p>
            <p>Delivery address: {{ $order->delivery_address }}</p>

            <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                  method="POST">
                @csrf
                @method('PATCH')

                <select name="status" required>
                    <option value="pending" @selected($order->status == 'pending')>Pending</option>
                    <option value="processing" @selected($order->status == 'processing')>Processing</option>
                    <option value="shipped" @selected($order->status == 'shipped')>Shipped</option>
                    <option value="delivered" @selected($order->status == 'delivered')>Delivered</option>
                    <option value="cancelled" @selected($order->status == 'cancelled')>Cancelled</option>
                </select>

                <button type="submit">Update Status</button>
            </form>
        </div>
    @endforeach

    {{ $orders->links() }}

    <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
</div>
</body>
</html>
