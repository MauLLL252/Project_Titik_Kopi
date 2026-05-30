<table>
    <thead>
    <tr>
        <th colspan="5" style="text-align: center; font-weight: bold; font-size: 14pt;">Laporan Harian Warkop Titik Kopi</th>
    </tr>
    <tr>
        <th colspan="5" style="text-align: center; font-style: italic;">Tanggal: {{ $date }}</th>
    </tr>
    <tr>
        <th></th>
    </tr>
    <tr>
        <th style="font-weight: bold; background-color: #3E2723; color: #ffffff;">Order ID</th>
        <th style="font-weight: bold; background-color: #3E2723; color: #ffffff;">Waktu</th>
        <th style="font-weight: bold; background-color: #3E2723; color: #ffffff;">Tipe & Meja</th>
        <th style="font-weight: bold; background-color: #3E2723; color: #ffffff;">Metode Bayar</th>
        <th style="font-weight: bold; background-color: #3E2723; color: #ffffff;">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->order_number }}</td>
            <td>{{ $order->created_at->format('H:i') }}</td>
            <td>{{ $order->order_type == 'dine_in' ? 'Dine In (Meja '.$order->table_number.')' : 'Takeaway' }}</td>
            <td>{{ strtoupper($order->payment_method) }}</td>
            <td>{{ $order->total_amount }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <th colspan="4" style="text-align: right; font-weight: bold;">Total Pendapatan:</th>
        <th style="font-weight: bold;">{{ $orders->sum('total_amount') }}</th>
    </tr>
    </tfoot>
</table>
