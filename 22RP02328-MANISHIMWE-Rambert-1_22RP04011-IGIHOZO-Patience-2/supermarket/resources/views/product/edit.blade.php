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

        <form action="{{route('product.update',$product->id)}}" method="POST">
            @csrf
            @method('PUT')
            @if (@session('success'))
            <p class="success">{{session('success')}}</p><br>
        @endif
        @if (@session('error'))
            <p class="error-message">{{session('error')}}</p><br>
        @endif
<h2> EDIT EXISTING PRODUCT</h2>
            <label for="itemname">Item Name</label>
            <input type="text" name="itemname" value="{{old('itemname',$product->itemname)}}">
            @error('itemname')
            <span class="error">{{$message}}</span>
            @enderror

            <br><br>

            <label for="description">Description</label>
            <input type="text" name="description" value="{{old('description',$product->description)}}">
            @error('description')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>


<label for="category_id">Category ID</label>
            <input type="text" name="category_id" value="{{old('category_id',$product->category_id)}}">
            @error('category_id')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for="quantity">Quantity</label>
            <input type="text" name="quantity" value="{{old('quantity',$product->quantity)}}">
            @error('quantity')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for=" unitprice"> Unit Price</label>
            <input type="text" name=" unitprice" value="{{old('unitprice',$product->unitprice)}}" >
            @error(' unitprice')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>
            <input type="submit" value="Update Product">

            <br>
        <a href="{{Route('product.view')}}">back</a>

        </form>

    </center>
</body>
</html>
