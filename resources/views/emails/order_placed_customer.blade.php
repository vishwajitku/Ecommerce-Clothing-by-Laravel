<h1>New Order Received</h1>
<p>Order #{{ $order->id }} has been placed by {{ $order->name }}.</p>
<p>Total: ${{ $order->total }}</p>
<p>Payment Method: {{ $order->payment_method }}</p>
