<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\PurchaseOrder;

new class extends Component
{
    public PurchaseOrder $purchaseOrder;

    public $supplier_id;
    public $date;
    public $notes = '';
    public $items = [];

    public function mount(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
        $this->fill($this->purchaseOrder->only(['supplier_id', 'date', 'notes']));

        $this->items = $this->purchaseOrder->items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price
            ];
        })->toArray();
    }
    
    // Listeners for the searchable selects to update the main component
    #[On('supplierSelected')]
    public function updateSupplier($id)
    {
        $this->supplier_id = $id;
    }

    #[On('itemSelected')]
    public function updateItem($id, $key)
    {
        // Find the index of the item that needs to be updated based on its key
        $index = array_search($key, array_keys($this->items));
        if ($index !== false) {
            $this->items[$index]['product_id'] = $id;
        }
    }

    public function addItem()
    {
        $this->items[] = [
            'product_id' => null,
            'quantity' => 1,
            'unit_price' => 0,
            'total_price' => 0
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }
    
    public function updated($field)
    {
        $parts = explode('.', $field);
        if ($parts[0] === 'items' && ($parts[2] === 'quantity' || $parts[2] === 'unit_price')) {
            $index = $parts[1];
            
            $quantity = (float) $this->items[$index]['quantity'];
            $unitPrice = (float) $this->items[$index]['unit_price'];
            
            $this->items[$index]['total_price'] = $quantity * $unitPrice;
        }
    }

    public function update()
    {
        $this->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $this->purchaseOrder->update([
            'supplier_id' => $this->supplier_id,
            'date' => $this->date,
            'notes' => $this->notes,
            'total' => collect($this->items)->sum('total_price'),
        ]);

        // Delete all existing items and re-create them with the new data
        $this->purchaseOrder->items()->delete();
        foreach ($this->items as $item) {
            $this->purchaseOrder->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
            ]);
        }

        $this->redirect(route('purchase.index'), navigate: true);
    }
};
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Purchase Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form wire:submit="update">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <h3 class="font-semibold text-lg">{{ __('Product Information') }}</h3>
                                
                                @foreach($items as $index => $item)
                                <div class="grid grid-cols-4 gap-4 items-end" wire:key="item-{{ $index }}">
                                    <div class="col-span-1">
                                        <x-input-label for="product-{{ $index }}" :value="__('Product')" />
                                        <select wire:model.live="items.{{ $index }}.product_id" id="product-{{ $index }}" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">{{ __('Select Product') }}</option>
                                            @foreach(Product::all() as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-2" :messages="$errors->get('items.'.$index.'.product_id')" />
                                    </div>

                                    <div class="col-span-1">
                                        <x-input-label for="quantity-{{ $index }}" :value="__('Qty')" />
                                        <x-text-input wire:model.live="items.{{ $index }}.quantity" id="quantity-{{ $index }}" class="block mt-1 w-full" type="number" min="1" step="1" />
                                        <x-input-error class="mt-2" :messages="$errors->get('items.'.$index.'.quantity')" />
                                    </div>

                                    <div class="col-span-1">
                                        <x-input-label for="unit-price-{{ $index }}" :value="__('Unit Price')" />
                                        <x-text-input wire:model.live="items.{{ $index }}.unit_price" id="unit-price-{{ $index }}" class="block mt-1 w-full" type="number" step="0.01" min="0" />
                                        <x-input-error class="mt-2" :messages="$errors->get('items.'.$index.'.unit_price')" />
                                    </div>

                                    <div class="col-span-1">
                                        @if($loop->last && count($items) < 10)
                                            <button type="button" wire:click="addItem" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        @else
                                            <button type="button" wire:click="removeItem({{ $index }})" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="space-y-4">
                                <h3 class="font-semibold text-lg">{{ __('Other Information') }}</h3>
                                <div>
                                    <x-input-label for="date" :value="__('Date')" />
                                    <x-text-input wire:model="date" id="date" class="block mt-1 w-full" type="date" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('date')" />
                                </div>

                                <div>
                                    <x-input-label for="supplier" :value="__('Supplier')" />
                                    <select wire:model="supplier_id" id="supplier" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">{{ __('Select Supplier') }}</option>
                                        @foreach(Supplier::all() as $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('supplier_id')" />
                                </div>

                                <div>
                                    <x-input-label for="notes" :value="__('Notes')" />
                                    <textarea wire:model="notes" id="notes" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>