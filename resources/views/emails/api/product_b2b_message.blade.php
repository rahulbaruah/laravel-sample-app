<!DOCTYPE html>
<html lang="en">
<head>
    <title>New B2B Message Submitted</title>
</head>

<body>
    <p>
        <strong>Name:</strong>{{ $productB2bMessage->name }}<br/>
        <strong>Phone:</strong>{{ $productB2bMessage->phone }}<br/>
        <strong>E-Mail:</strong>{{ $productB2bMessage->email }}<br/>
        <strong>Delivery Address:</strong>{!! $productB2bMessage->delivery_address !!}<br/>
        @if($message)<strong>Your Message:</strong><br/>{!! $productB2bMessage->message !!}<br/>@endif
    </p>

    <h4>Product</h4>
    <table style="border: 1px solid #ddd;border-collapse: collapse">
        <thead>
            <tr>
                <th style="border: 1px solid #ddd;padding:8px">Name</th>
                <th style="border: 1px solid #ddd;padding:8px">Qty</th>
                <th style="border: 1px solid #ddd;padding:8px">Unit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $img = base64decodeimage(base64image($img_path));
            @endphp
        <tr>
            <td class="text-center">
                <div>
                    {{ $product->product_name }}
                    <br>
                    <img style="max-width:150px; max-height:150px; padding:5px" src="{{ $message->embedData($img['image'], $product->product_name.'.'.$img['extension']) }}" alt="Product"/>
                </div>
            </td>
            <td class="text-center">
                <div>{{ $productB2bMessage->quantity_req }}</div>
            </td>
            <td class="text-center">
                <div>{{ $productB2bMessage->unit }}</div>
            </td>
        </tr>
        </tbody>
    </table>
</body>
</html>
