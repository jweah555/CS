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

    <form class="delete-form" action='manage/deleteGame' method="post">
      @csrf
    
      <div style="width: 150%" class="input-group input-group-lg">
        <span class="input-group-text" id="inputGroup-sizing-lg">Game Name</span>
        <input type="text" name="game_name"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-lg">
      </div>

    @foreach($isAdmin as $admin)
      @if($admin->is_admin === true)
          <button type="submit" class="btn btn-primary btn-lg" >Delete Game</button>
      @else
          <div>You do not have access to delete or add games.</div>
      @endif
    @endforeach

  
    </form>

   <form class="manage-form" action='manage/addGame' method="post">
    @csrf
    
<div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Name</span>
  <input type="text"  name="game_name"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
</div><div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Genre</span>
  <input type="text" name="genre"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
</div><div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Description</span>
  <input type="text" name="description"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
</div><div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Quantity</span>
  <input type="text" name="quantity"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
</div>
<div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Image URL</span>
  <input type="text" name="imageURL"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
</div>

<div class="input-group mb-3">
  <span class="input-group-text" id="inputGroup-sizing-default">Price</span>
  <input type="number" step="0.01" name="price"  class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
    </div>

     @foreach($isAdmin as $admin)
      @if($admin->is_admin === true)
          <button type="submit" class="btn btn-primary btn-lg">Add Game</button>
      @else
          <div>You do not have access to delete or add games.</div>
      @endif
      @endforeach
    

    </form>


   

  
  
    </main>
</x-app-layout>