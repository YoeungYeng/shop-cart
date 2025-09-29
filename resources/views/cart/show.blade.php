@extends('layout')
<style>
    .detail{
        color: red;
        font-weight: bold;
    }
</style>

@section('content')
    <div class="row mt-4">
        <h3>
            Product <span class="detail"> {{ $product->name }}  </span>
        </h3>
        <div class="col-md-4">
            <div class="flex  text-center">
                <img src="{{ $product->image }}" alt="" class="card-img-top">
                <div class="caption card-body">
                    <h4>{{ $product->name }}</h4>
                    <p>{{ $product->description }}</p>
                    <p><strong>Price: </strong> $ {{ $product->price }}</p>
                    <a href="{{ route('add.to.cart', $product->id) }}" class="btn btn-warning btn-block text-center"
                        role="button">Add to cart</a>
                </div>
            </div>
        </div>
    </div>
    {{-- back --}}
    <div class="row mt-4">
        <div class="col-md-12 text-end">
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="fa fa-angle-left"></i> Back to Products</a>
        </div>
    </div>
@endsection