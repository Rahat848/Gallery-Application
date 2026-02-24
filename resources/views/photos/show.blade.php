<!-- Like -->
<form action="{{ route('photos.like', $photo->id) }}" method="POST" class="mb-3">
    @csrf
    <button type="submit" class="btn btn-sm btn-primary">
        Like ({{ $photo->likes->count() }})
    </button>
</form>

<!-- Comments -->
<ul class="list-group mb-3">
    @foreach($photo->comments as $comment)
        <li class="list-group-item">
            <strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}
        </li>
    @endforeach
</ul>

<!-- Add Comment -->
<form action="{{ route('photos.comment', $photo->id) }}" method="POST">
    @csrf
    <div class="input-group">
        <input type="text" name="comment" class="form-control" placeholder="Add a comment">
        <button class="btn btn-success" type="submit">Comment</button>
    </div>
</form>
