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
 
    <main class="cart-main">
        
        <div class="cart-items">


            <div class="products">
           




                <div class="left-products1">
               
 @foreach ($cg as $game) 
                <form action="/cart/delete" method="post">
                     @csrf
                    
                <input type="hidden" name="game_id" value="{{$game->game_id ?? "Hello"}}">
                <div class="left-product">
                    <img class="product-image" src="{{$game->image ?? "Hello"}}"/>
                    <div class="product-info-left">
                        <span>Name: {{$game->game_name ?? "Hello"}}</span>
                        <span>Genre Sports</span>
                        <span></span>
                        <span class="span-price">Price: ${{$game->price ?? "Hello"}}</span>
                    </div>
                    <div  class="quant">
                        <button class="checkout-btn" style="background-color: black color: white" type=submit>
                            Delete
                        </button>
                   <!-- <input class="number-input" type="number"> -->
                    </div>
                   
                </div>
            </form>
                 
                   @endforeach
                  </div>
                
        
                    <div class="right-product">

                    <h3>Order Summary</h3>
                    
                   
                    @foreach($cg as $game)
                    <div class="price-games">

                        <div>Price of {{$game->game_name ?? "Hello"}}: ${{$game->price ?? "Hello"}}</div>
                        <div>Quantity: {{$game->quantity ?? "Hello"}}</div>
                        
                    </div>
                     @endforeach

                   
                    
                     <div>Total Price: {{$cs->sum ?? '$0:00'}}</div>
                    <form action="/inventory/add" method="post">
                        @csrf
                        <button class="checkout-btn" >Checkout</button>
                    </form>

                </div>
            
            </div>
            
        </div>
       
        <div class="cart-final-info">
            <div>

            </div>
        </div>
    </main>
</x-app-layout>