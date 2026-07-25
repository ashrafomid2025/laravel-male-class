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
        <x-form-validation-component className="flex w-full flex-col gap-5 bg-purple-500 my-5" class2="bg-orange-600 text-gray-300" errorText="خطا در ایجاد کردن پست "/>
         <x-form-component className="flex flex-col gap-5" />
        </div>
    </div>
</body>
</html>