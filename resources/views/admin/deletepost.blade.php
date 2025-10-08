<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" style="text-align: center;border:1px solid blue;">
                    {{-- single post  --}}


                    @if(session('danger'))
                        <div style="background-color: red" class="alert alert-danger">
                            {{session('danger')}}
                        </div>
                    
                    @endif
                    <h1>Post id is :</h1> {{$post->id}}
                    <form action="{{route('admin.postdelete',$post->id)}}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <input type="text" name="id" required placeholder="Enter the post id here">
                        <br><br><br>
                        <input style="border: 1px solid blue; text-align:center ; padding:10px;" type="submit" name="submit" value="Delete post">
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
