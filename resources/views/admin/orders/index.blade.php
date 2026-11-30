
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders | PharmaCare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            margin: 0;
            padding: 35px 20px;
            color: #1f2937;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            color: #14532d;
            font-size: 28px;
            margin: 0;
        }

        .subtitle {
            color: #64748b;
            margin-top: 8px;
        }

        .order {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 5px solid #16a34a;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .order h3 {
            color: #14532d;
            font-size: 20px;
            margin: 0;
        }

        .details p {
            margin: 10px 0;
            color: #475569;
        }

        .details strong {
            color: #1f2937;
        }

        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            background: #dcfce7;
            color: #166534;
        }

        .form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }

        select {
            padding: 11px 15px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: white;
            min-width: 180px;
        }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #166534;
        }

        .back {
            display: inline-block;
            background: #374151;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 25px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
        }

        .pagination {
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Manage Customer Orders</h1>
            <p class="subtitle">View customer orders and update their status.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           style="background:#15803d;color:white;padding:12px 20px;border-radius:7px;text-decoration:none;font-weight:bold;">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($orders as $order)

        <div class="order">

            <div class="order-header">
                <h3>Order #{{ $order->id }}</h3>

                <span class="status">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="details">
                <p>
                    <strong>Customer:</strong>
                    {{ $order->user->name }}
                </p>

                <p>
                    <strong>Total:</strong>
                    {{ number_format($order->total_amount, 3) }} TND
                </p>

                <p>
                    <strong>Delivery Address:</strong>
                    {{ $order->delivery_address }}
                </p>
            </div>

            <form class="form"
                  action="{{ route('admin.orders.updateStatus', $order->id) }}"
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

    @empty

        <div class="empty">
            No customer orders found.
        </div>

    @endforelse

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

</body>
</html>
