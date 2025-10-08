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
                    <form action="{{route('admin.postupdate',$post->id)}}" method="POST" enctype="multipart/form-data">





                        @csrf
                        <input type="text" name="title" value="{{$post->post_title}}" placeholder="Write a title here">
                        <br><br><br>
                        <textarea style="width:400px;height:400px" name="description"  >
                            {{$post->description}}
                        </textarea>
                        <br> <br><br>
                        <label >Old image</label>
                        <img src="{{asset('img/'.$post->image)}}" width="400px" height="400px" style=" border-Radius:5px;border:1.6px solid rgb(122, 109, 109);align-items: center; margin-left:auto; margin-right:auto; margin-bottom:20px;margin-top:20px;" alt="{{$post->image}}">
                        <label >Upload a new one </label>
                        <input type="file" name="image">
                        <br><br><br>
                        <input style="border: 1px solid blue; text-align:center ; padding:10px;" type="submit" name="submit" value="Update post">
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
