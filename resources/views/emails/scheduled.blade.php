<h1>Hello, {{ $user->name }}!</h1>
<p>New Season is here</p>
<img src="{{ $message->embed(storage_path('app/public/' . $generatedImagePath)) }}" alt="New Season Image">

