<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="w-full min-h-screen bg-stone-100">
        <div class="w-full max-w-6xl mx-auto shadow-2xl border rounded-2xl p-4">
            <form action="{{ URL('/posts') }}" method="get" class="w-7/12">
            <input type="text" placeholder="search" name="search" value="{{ request('search') }}" class="w-9/12 py-2 ">
            <button type="submit" class="py-2 px-5 bg-blue-700 text-white">Search</button>
            </form>
        </div>
        @if (count($posts)>0)
            
        <table class="w-full max-w-6xl mx-auto my-5 border border-collapse">
            <tr>
                <th class="border py-2 text-center">ID</th>
                <th class="border py-2 text-center">Post title</th>
                <th class="border py-2 text-center">Post Description</th>
                <th class="border py-2 text-center">Image 1</th>
                <th class="border py-2 text-center">Image 2</th>
                <th class="border py-2 text-center">Update</th>

                <th class="border py-2 text-center">Delete</th>
                
            </tr>
            @foreach ($posts as $post)
                <tr>
                    <td class="py-1 text-center border">{{ $post->id }}</td>
                    <td class="py-1 text-center border">{{ $post->title }}</td>
                    <td class="py-1 text-center border">{{ $post->body }}</td>
                    @foreach ($post->images as $image)
                        <td class="py-2 px-3 border">
                            <img src="{{'storage/'. $image->path }}" class="h-32 w-full object-cover" alt="">
                        </td>
                    @endforeach
                    <td class="py-1 border">
                        <a href="{{ 'update-post/'.$post->id }}" class="py-2 px-5 bg-purple-600 text-white rounded-md">Update</a>
                    </td>
                    <td>
                        <form action="{{ URL('delete', $post->id) }}" method="post"
                        onsubmit="return confirm('Are you sure you want to delete this post?')"
                        >
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="py-2 px-5 bg-red-500 text-white rounded-md">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="flex w-full justify-center gap-2">
            {{ $posts->
        appends(request()->query())->
            links() }}
        </div>
        @endif
    </div>
</body>
</html>
