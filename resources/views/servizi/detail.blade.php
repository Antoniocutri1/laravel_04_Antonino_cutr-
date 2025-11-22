<x-layout>
    
    <x-navbar/>

    <header>
        <h1 class=" text-danger display-3 fw-bold mt-2 text-center">
            Dettaglio
        </h1>
    </header>

    <div class="container">
        <div class="row justify-content-center align-items-center d-flex">
            <div class="col-12 text-white fs-3">
                <ul>
                    <li>{{$product['name']}}</li>
                    <li>{{$product['type']}}</li>
                    <li>{{$product['price']}}</li>
                </ul>
            </div>
        </div>
    </div>
</x-layout>