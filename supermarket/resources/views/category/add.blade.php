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

        <form action="{{route('category.save')}}" method="POST">
            @csrf
            @if (@session('success'))
            <p class="success">{{session('success')}}</p><br>
        @endif
        @if (@session('error'))
            <p class="error-message">{{session('error')}}</p><br>
        @endif
<h2>ADD NEW CATEGORY</h2>
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="enter name">
            @error('name')
            <span class="error">{{$message}}</span>
            @enderror

            <br><br>

            <label for="description">Description</label>
            <input type="text" name="description" placeholder="enter Description">
            @error('description')
            <span class="error">{{$message}}</span>
            @enderror
<br><br>
            <input type="submit" value="Add Category">

            <br>
        <a href="{{Route('category.index')}}">back</a>

        </form>

    </center>
</body>
</html>
