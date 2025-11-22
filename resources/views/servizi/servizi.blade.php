<x-layout>

    <x-navbar/>

    <header>
        <h1 class="text-center text-danger mt-2">
            SERVIZI 
        </h1>
    </header>

    <div class="container">
        <div class="row">
            @foreach ($products as $product)
                <div class="col-8 col-md-4 align-items-center justify-content-center d-flex mt-3">
                    <div class="card mx-4 " style="width: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">{{$product['name']}}</h5>
                            <p class="card-text">{{$product['type']}}</p>
                            <a href="{{route('detail', $product['id'])}}" class="btn btn-primary">Dettaglio</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
    
