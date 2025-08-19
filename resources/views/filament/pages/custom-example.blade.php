<x-filament-panels::page>
    <div class="w-full mb-10 border-b border-gray-600">
        <form wire:submit="create">
        {{$this->form}}

        <button
            class="px-4 py-2 border border-green-900 bg-green-600 text-white font-bold rounded hover:bg-green-900 transition ease-in-out duration-300"
        >Criar</button>
        </form>
    </div>
</x-filament-panels::page>
