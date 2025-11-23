<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <ul class="flex flex-wrap text-sm font-medium text-center text-body justify-center">
                            @foreach ($categories as $category)
                        <li class="me-2">
                            <a href="#" class="inline-block px-4 py-2.5  bg-brand rounded-base active"
                                aria-current="page">{{$category->name}}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
