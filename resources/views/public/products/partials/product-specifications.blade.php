<div class="flex flex-col bg-secondary-bg p-6 rounded-lg shadow-xl mt-6">
    <h2 class="text-2xl font-semibold text-accent-yellow mb-4 text-center">
          {{__('app.technical_specifications')}}
    </h2>

    <div class="flex flex-col gap-2">


        @foreach($fields as $label => $value)
            @if($value)
                <div @class([ 'flex justify-between items-center p-3 rounded-md transition hover:brightness-95' , 'bg-white dark:bg-gray-700'=> $loop->index % 2 === 0,
            'bg-gray-50 dark:bg-gray-600' => $loop->index % 2 === 1,
            ])>
                    <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $label }}</span>
                    <span class="text-gray-800 dark:text-gray-100 font-semibold">{{ $value }}</span>
                </div>
            @endif
        @endforeach


    </div>
</div>
