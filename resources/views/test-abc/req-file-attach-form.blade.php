<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Req. File Attach Form</title>
</head>
<body>
    <form action="/upload-attachment-on-requisition" method="post" enctype="multipart/form-data">
        @csrf
        <input type="text" name="requisition_id">
        <input type="file" name="edit_file">

        <input type="submit" value="Upload">
    </form>
</body>
</html>