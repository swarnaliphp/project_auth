
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >
</head>
<body>
    
    <h5>Welcome, {{ Auth::user()->name}}</h5>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>All Product List</h1>
                
        <a href="{{ route('products.create') }}" class="btn btn-success btn-sm mb-3">Add Product</a>
         <a href="{{ route('logout') }}" class="btn btn-success btn-sm mb-3">logout</a>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Size</th>
                        <th>image</th>
                        <th colspan="3">Action</th>
                    </tr>
                     @foreach ($data as $id => $product)
                    <tr>
                        <td>{{$product->id}}</td>
                        <td>{{ $product->name}}</td>
                        <td>{{ $product->description}}</td>
                        <td>{{ $product->price}}</td>
                        <td>{{ $product->size}}</td>
                        <td><img src="{{asset('uploads/'.$product->image)}}" alt="" width="100px" height="100px"></td>
                        <td><a href="{{ route('products.show', $product->id)}}" class="btn btn-primary btn-sm">View</a></td>
                        @can('isAdmin')
                            <td><a href="{{ route('products.edit', $product->id)}}" class="btn btn-success btn-sm">Update</a></td>
                        @endcan
                        @can('isAdmin')
                           <td><a href="{{ route('products.delete', $product->id)}}" 
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this product?')">Delete</a></td>
                         @endcan
                        
                    </tr>
                   @endforeach

                </table>
            </div>
        </div>
    </div>
    

   

        
    </h3>
        
</body>
</html>