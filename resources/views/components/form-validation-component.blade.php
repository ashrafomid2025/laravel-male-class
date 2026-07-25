 @if($errors->any() >0)

         <div class="{{ $className }}">
             <h1 class="text-4xl font-black text-center text-white py-4">
                 {{ $errorText }}
             </h1>
             @foreach ($errors->all() as $error)
                <span class="{{ $class2 }}">{{ $error }}</span>
             @endforeach
         </div>

        @endif