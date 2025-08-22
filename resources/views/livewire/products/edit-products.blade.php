<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component
{
    public Product $product;

    public string $name = '';
    public string $status = '';

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->fill($this->product->toArray());
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ];
    }

    public function update(): void
    {
        $this->validate();

        $this->product->update($this->all());

        $this->redirect(route('products'), navigate: true);
    }
};
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form wire:submit="update">
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label :value="__('Status')" />
                                <div class="mt-2 flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input wire:model="status" type="radio" name="status" value="Active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ms-2 text-sm text-gray-600">{{ __('Active') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input wire:model="status" type="radio" name="status" value="Inactive" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ms-2 text-sm text-gray-600">{{ __('Inactive') }}</span>
                                    </label>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('status')" />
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