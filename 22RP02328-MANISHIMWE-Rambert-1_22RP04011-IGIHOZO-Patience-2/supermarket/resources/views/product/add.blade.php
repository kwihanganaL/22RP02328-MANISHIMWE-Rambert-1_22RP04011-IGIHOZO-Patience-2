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

        <form action="{{route('product.save')}}" method="POST">
            @csrf
            @if (@session('success'))
            <p class="success">{{session('success')}}</p><br>
        @endif
        @if (@session('error'))
            <p class="error-message">{{session('error')}}</p><br>
        @endif
<h2>ADD NEW ITEM</h2>
            <label for="itemname">Item Name</label>
            <input type="text" name="itemname" placeholder="enter item name">
            @error('itemname')
            <span class="error">{{$message}}</span>
            @enderror

            <br><br>

            <label for="description">Description</label>
            <input type="text" name="description" placeholder="enter Description">
            @error('description')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for="category_id">Category ID</label>
            <input type="text" name="category_id" placeholder="enter category id">
            @error('category_id')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for="quantity">Quantity</label>
            <input type="text" name="quantity" placeholder="enter quantiy">
            @error('quantity')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for=" unitprice"> Unit Price</label>
            <input type="text" name=" unitprice" placeholder="enter unitprice">
            @error(' unitprice')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>

<label for="">select category</label>
            <select name="category_id" id="">

            @foreach($category as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>

            @endforeach
            </select>

            <br><br>



            <input type="submit" value="Add Product">

            <br>
        <a href="{{Route('category.index')}}">back</a>

        </form>

    </center>
</body>
</html>
