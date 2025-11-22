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
                    <x-card :product="$product" />
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
    
