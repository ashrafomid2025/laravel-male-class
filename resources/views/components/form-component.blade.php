<form action="{{ URL('store-post') }}" enctype="multipart/form-data" class="{{ $className }}" method="post">
            @csrf
            <input type="text" name="title" value="{{ old('title') }}" placeholder="write the post title" class="w-full rounded-md py-2 border focus:outline-0">
            <textarea name="body"  class="w-full h-72 border rounded-md focus:outline-0" placeholder="write the post description">{{ old('body') }}</textarea>
            <input type="file" accept="image/*" name="image1" class="w-full border py-2">
            <input type="file" accept="image/*" name="image2" class="w-full border py-2">
            <button type="submit" class="w-fit py-2.5 rounded-md px-8 bg-purple-500 text-white">Save</button>
         </form>