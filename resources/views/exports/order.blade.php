<table>
    <tr>
        <th>Produk</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Subtotal</th>
    </tr>

    @foreach($order->details as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->amount }}</td>
        <td>{{ $item->price }}</td>
        <td>{{ $item->subtotal }}</td>
    </tr>
    @endforeach
</table>