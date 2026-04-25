<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="width:100%;display:flex; flex-direction: column;justify-content: center;align-items: center;height:100vh; background-image: url('C:\xampp\htdocs\excel-project\public\image\Screenshot_۲۰۲۵۰۶۲۲-۲۱۴۱۱۳ (2).png')">
        <form style="width:40%;display: flex;flex-direction: column;justify-content: center; border:1px solid;height: 50vh;padding: 10px; gap:10px" action="{{ URL('excel/create') }}" method="post" enctype="multipart/form-data">
            <h1 style="font-size: 30px; text-align: center;"> Added File Excel</h1>
            @csrf
            <input style="width: 100%; border:1px solid; border-collapse: collapse;outline: 0; height: 8vh; border-radius: 5px;" type="text" name="title">
            <input style="width: 100%; border:1px solid; border-collapse: collapse;outline: 0; height: 8vh; border-radius: 5px;" type="file" accept="excel/*" name="file">
            <button style="padding: 15px 20px;border:1px solid;border-radius: 5px">Save</button>
        </form>
    </div>
</body>
</html>
