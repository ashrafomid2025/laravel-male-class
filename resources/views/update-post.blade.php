<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.2.0/css/all.min.css" integrity="sha512-F/yRpRY8sctKzP7exU5PLGejwg/QtjDX6CIy/41nApe7JqdZgCcCzJTNq9Rcp/XwbeeTGillGevBakruY15pxA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')
    
</head>
<body>
    <div class="w-full h-screen bg-gray-300 flex justify-center items-center">
        <div class="w-full max-w-4xl bg-white/50 rounded-3xl shadow-xl p-4 backdrop-blur-md flex items-center flex-col">
            <h1>Update post</h1>
            <x-form-validation-component className="w-full flex flex-col gap-8 my-5 bg-black" class2="bg-yellow-600 text-white" errorText="خطا در ویرایش پست"/>
            <form enctype="multipart/form-data" action="{{ URL('edit-post',$post->id ) }}" class="flex w-full flex-col items-center gap-3.5" method="post">
                @csrf
                @method('PUT')
                <input name="title"  value="{{ $post->title }}" type="text" class="border focus:outline-0 py-1.5 w-full">
                <textarea  name="body" class="h-44 w-full resize-none border focus:outline-0">{{ $post->body }}</textarea>
                @if(count($post->images)>0 )
                <div class="w-full grid grid-cols-2 relative gap-4" id="image-container">
                    <i class="fas fa-circle-xmark absolute top-4 right-4" id="remove-image"></i>
                    @foreach ($post->images as $image)
                        <img class="w-full h-44 object-cover" src="{{ '/storage/'.$image->path }}"/>
                    @endforeach
                </div>
                @endif
                <input id="image1" type="file" accept="image/*" class="w-full py-1 border hidden" name="image1">
                <input id="image2" type="file" accept="image/*" class="w-full py-1 border hidden" name="image2">
                <button class="px-8 py-2 bg-blue-700 text-white w-fit">Update post</button>
            </form>
        </div>
    </div>
    <script>
       const removeImage = document.getElementById("remove-image")
        const image1 =  document.getElementById("image1")
       const imageContainer =  document.getElementById("image-container");
       const image2 =  document.getElementById("image2");
       removeImage.addEventListener("click", ()=>{
        image1.classList.remove("hidden");
        image2.classList.remove("hidden");
        imageContainer.classList.add("hidden");
       })
    </script>
</body>
</html>