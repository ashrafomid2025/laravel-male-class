<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="w-full bg-stone-200 h-screen flex justify-center items-center">
        <div class="w-1/2 bg-white/80 backdrop-blur-md rounded-2xl p-4 border">
         <h1 class="text-center text-4xl font-bold">create new post</h1>
         @if($errors->any() >0)

         <div class="flex flex-col gap-2 w-full my-4">

             @foreach ($errors->all() as $error)
                <span class="py-2 text-right bg-red-500 text-white rounded-sm">{{ $error }}</span>
             @endforeach
         </div>

        @endif
         <form action="{{ URL('store-post') }}" enctype="multipart/form-data" class="w-full flex flex-col gap-4 items-center" method="post">
            @csrf
            <input type="text" name="title" value="{{ old('title') }}" placeholder="write the post title" class="w-full rounded-md py-2 border focus:outline-0">
            <textarea name="body"  class="w-full h-72 border rounded-md focus:outline-0" placeholder="write the post description">{{ old('body') }}</textarea>
            <input type="file" accept="image/*" name="image1" class="w-full border py-2">
            <input type="file" accept="image/*" name="image2" class="w-full border py-2">
            <button type="submit" class="w-fit py-2.5 rounded-md px-8 bg-purple-500 text-white">Save</button>
         </form>
        </div>
    </div>
</body>
</html>