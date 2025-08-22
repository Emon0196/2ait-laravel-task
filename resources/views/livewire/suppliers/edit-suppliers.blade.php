<?php

use Livewire\Volt\Component;
use App\Models\Supplier;

new class extends Component
{
    public Supplier $supplier;

    public string $name = '';
    public string $mobile_no = '';
    public string $email = '';
    public string $address = '';
    public string $status = '';

    public function mount(Supplier $supplier): void
    {
        $this->supplier = $supplier;
        $this->fill($this->supplier->toArray());
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'mobile_no' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ];
    }

    public function update(): void
    {
        $this->validate();

        $this->supplier->update($this->all());

        $this->redirect(route('suppliers'), navigate: true);
    }
};
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Supplier') }}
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
                                <x-input-label for="mobile_no" :value="__('Mobile No.')" />
                                <x-text-input wire:model="mobile_no" id="mobile_no" class="block mt-1 w-full" type="text" />
                                <x-input-error class="mt-2" :messages="$errors->get('mobile_no')" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>

                            <div>
                                <x-input-label for="address" :value="__('Address')" />
                                <textarea wire:model="address" id="address" class="block mt-1 w-full text-black rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('address')" />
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