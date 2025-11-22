<div class="card mx-4 " style="width: 18rem;">
    <div class="card-body">
        <h5 class="card-title">{{$product['name']}}</h5>
        <p class="card-text">{{$product['type']}}</p>
        <a href="{{route('detail', $product['id'])}}" class="btn btn-primary">Dettaglio</a>
    </div>
</div>