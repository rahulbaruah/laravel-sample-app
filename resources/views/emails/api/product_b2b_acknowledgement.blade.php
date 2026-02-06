<x-emails.message :message="$message">
    <p
        style="color:#262626; font-size:18px; text-align:left; font-family: Verdana, Geneva, sans-serif">
        Hi {{ $name ?? '' }},</p>

    <p class="main_content">
        <h3>Thank You for contacting us. Our representative will contact you soon.</h3>

        <h4>Your query:</h4>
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

        <h4>Your contact details:</h4>
        <p>
            {{-- <strong>Name:</strong>{{ $productB2bMessage->name }}<br/>
            <strong>E-Mail:</strong>{{ $productB2bMessage->email }}<br/> --}}
            <strong>Phone:</strong>{{ $productB2bMessage->phone }}<br/>
            <strong>Delivery Address:</strong>{!! $productB2bMessage->delivery_address !!}<br/>
            @if($message)<strong>Your Message:</strong><br/>{!! $productB2bMessage->message !!}<br/>@endif
        </p>


        <br>
        <br>
        <br>
        <br>
        <br>
        Thanks, <br>
        {{ config('settings.app_name') }}
    </p>
</x-emails.message>
