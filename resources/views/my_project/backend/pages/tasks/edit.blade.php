<form action="{{ route('my_project.tasks.update', $attachment->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="title"><strong>Title:</strong></label>
        <input type="text" name="title" value="{{ $attachment->title }}" placeholder="Write a Title..." class="form-control" required>
    </div>
    <div class="form-group">
        <label for="description"><strong>Description:</strong></label>
        <textarea name="description" placeholder="Write a Description..." class="form-control" rows="5">{{ $attachment->description }}</textarea>
    </div>
    <div class="form-group">
        <label for="attachment_file"><strong>New Attachment:</strong></label>
        <input type="file" name="attachment_file" id="attachment_file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success"><i class="la la-upload"></i>&nbsp;Update Attachement</button>
</form>