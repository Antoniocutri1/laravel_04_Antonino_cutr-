<x-layout>
  <div class="vh-100 bg-detail"> 
        <header>
            <h1 class=" display-3 fw-bold mb-4 text-center">
                Dettaglio
            </h1>
        </header>

        <div class="container">
            <div class="row justify-content-center align-items-center d-flex">
                <div class="col-12 text-white fs-3 bg-success w-50 mt-3 p-3 rounded-4 blurry">
                    <ul>
                        <li>{{$product['name']}}</li>
                        <li>{{$product['type']}}</li>
                        <li>€{{$product['price']}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div> 
</x-layout>