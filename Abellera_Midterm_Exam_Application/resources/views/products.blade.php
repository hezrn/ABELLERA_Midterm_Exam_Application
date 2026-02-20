<!DOCTYPE html>
<html>
<head>
    <title>Gadget Collection</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
        }

        h1 {
            text-align: center;
            margin-top: 40px;
        }

        table {
            width: 80%;
            margin: 40px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<h1>My Gadget Collection</h1>

<table>
    <tr>
        <th>Name</th>
        <th>Brand</th>
        <th>Category</th>
        <th>Price</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product['name'] }}</td>
        <td>{{ $product['brand'] }}</td>
        <td>{{ $product['category'] }}</td>
        <td>{{ $product['price'] }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>