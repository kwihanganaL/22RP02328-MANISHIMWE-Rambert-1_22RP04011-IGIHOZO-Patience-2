<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <center>


        <h2>LIST OF ALL PRODUCTS/ ITEMS </h2>
<table border="1">

<tr>
    <th>Product ID</th>
    <th>Item Name</th>
    <th>Product Description</th>
    <th>Category ID</th>
    <th>Quantity</th>
    <th>Unit Price</th>
    <th>Total Stock Value</th>
    <th>Product Status</th>
    <th colspan="2">Actions</th>
</tr>

@foreach ($product as $product)

<tr>
    <td>{{$product->id}}</td>
    <td>{{$product->itemname}}</td>
    <td>{{$product->description}}</td>
    <td>{{$product->category_id}}</td>
    <td>{{$product->quantity}}</td>
    <td>{{$product->unitprice}}</td>
    <td>{{$product->total_stock_value}}</td>
    <td>{{$product->status}}</td>

    <td>
        <a href="{{route('product.edit',$product->id)}}"><button>Edit</button></a>
    </td>

    <td>
        <form action="{{route('product.delete',$product->id)}}" method="POST">
       @csrf
       @method('DELETE')
       <button type="submit"> Delete</button>
        </form>
    </td>


</tr>



@endforeach
</table>

<br><br>

<a href="{{Route('category.index')}}">back</a>

    </center>
</body>
</html>
