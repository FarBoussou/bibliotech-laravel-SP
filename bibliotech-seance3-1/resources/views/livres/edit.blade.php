<form action="{{ route('livres.update', $livre->id) }}" method="POST">
    @csrf
    @method('PUT')

    @include('livres._form', ['buttonText' => 'Modifier le Livre'])

</form>