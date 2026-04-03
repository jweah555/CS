<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
 
    <main class="inventory-main">

        <div class="in-header">
            <h2>
                Inventory
            </h2>

            
      <!--  <div>
            <input class="in-input" input="text" name="game_name">
            <button></button>
        </div> -->

        </div>
       


         
        <div class="inventory-cards">
           
            @foreach($inGames as $games)
            
                  
            <form class="in-form" action="/inventory/delete" method="post"> 

               

            <div class="in-card">
                @csrf
            <input type="hidden" name="game_id" value="{{$games->game_id}}">
                <div class="top-card">
                    <img class="in-img" src="{{$games->image}}">
                </div>
                <div class="in-bottom-card">
                    <div class="title-des">
                        <h4>{{$games->game_name}}</h4>
                        <p style="color: #89A8B2">{{$games->description}}</p>
                    </div>
                    <div class="card-minidata">
                      
                        
                        
                       
                        
                        
                        <button type="sumbit" class="in-button">Remove</button>
                    </div>
                </div>
            </div>
        </form>
            @endforeach
           
       


        </div>

       

    </main>
</x-app-layout>