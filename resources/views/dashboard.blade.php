<x-app-layout>
    <x-slot name="header" >
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

  <!--  <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                   
                </div>
            </div>
            
        </div>
    </div> -->

      <h1 class="view" >
            View Collection
        </h1>

      <form action="/dashboard" class="collection-input" method="post" >
            @csrf
        <div class="input-group"> 
            <input type="text" name="game_name" class="form-control" aria-label="Text input with segmented dropdown button">
            <button type="submit" class="btn btn-outline-secondary">Submit</button>
        </div>
      </form >
      <form action="/dashboard" class="collection-input" method="get">
            <button type="submit" class="btn btn-outline-secondary">Refresh</button>
      </form>
       
        

        <div class="all-cards" style="margin-top: 3.5rem;">
            
        @foreach ($rs as $row) 
        <form  action="/cart" method="post">
            <div class="game-view">
                <div class="card" style="width: 18rem; ">
                    <img src="{{$row->image}}" class="card-img-top" alt="...">
                    <div class="card-body">
                         @csrf
                         <input type="hidden" name="game_id" value="{{$row->game_id}}">
                         
                        
                        <h5 class="card-title">{{$row->game_name}}</h5>
                        <p class="card-text">{{$row->description}}</p>
                        <div class="bottom-cards">
                            <button type="submit" class="btn btn-primary">Add to Cart </button>
                        
                        <span>
                        <select class="form-select" name="quantity" placeholder="Quantity" aria-label="Default select example">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </span> </div>   
                    </div>       
                </div>
            </div>
              </form>
        @endforeach
      
        </div>
         
</x-app-layout>
