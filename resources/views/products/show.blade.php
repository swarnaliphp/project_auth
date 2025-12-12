<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h1 class="mb-4">Product Details</h1>

    @foreach ($data as $product)
        <div class="card" style="width: 24rem;">
            <div class="card-body">

                <img src="{{ asset('uploads/'.$product->image) }}" 
                     alt="Student Image" 
                     class="img-fluid mb-3" 
                     style="width: 200px; height: 200px; object-fit: cover;">

                <h5 class="card-title">Product Name : {{ $product->name }}</h5>
                <p class="card-text"><strong>Price:</strong> {{ $product->price }}</p>
                <p class="card-text"><strong>Size:</strong> {{ $product->size }}</p>
                <p class="card-text"><strong>Description:</strong> {{ $product->description }}</p>

                <a href="{{ route('home') }}" class="btn btn-primary btn-sm mt-2">Back</a>
            </div>
        </div>
    @endforeach
</div>

</body>
</html>
