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


        <h2>LIST OF ALL CATEGORIES </h2>
<table border="1">

<tr>
    <th>Category ID</th>
    <th>Category Name</th>
    <th>Category Description</th>
    <th>Category Status</th>
    <th colspan="2">Actions</th>
</tr>

@foreach ($category as $category)

<tr>
    <td>{{$category->id}}</td>
    <td>{{$category->name}}</td>
    <td>{{$category->description}}</td>
    <td>{{$category->status}}</td>

    <td>
        <a href="{{route('category.edit',$category->id)}}"><button>Edit</button></a>
    </td>

    <td>
        <form action="{{route('category.delete',$category->id)}}" method="POST">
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
