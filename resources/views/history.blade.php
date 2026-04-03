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
 
    <main class="manage-main">
<h1>History</h1>
        @foreach($his as $history)
        
            <div class="input-group input-group-lg">
                 <p style="width: 100%" class="input-group-text" id="inputGroup-sizing-lg">
                   You purhased {{$history->game_name}} for ${{$history->price}} on {{$history->purchase_date}}
                 </p>
            </div>

        @endforeach

    
  
    </main>
</x-app-layout>