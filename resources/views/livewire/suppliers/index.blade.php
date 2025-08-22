<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Supplier;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public function with(): array
    {
        $suppliers = Supplier::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('mobile_no', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return [
            'suppliers' => $suppliers,
        ];

    }

    public function delete(Supplier $supplier)
    {
        $supplier->delete();
        $this->redirect(route('suppliers'), navigate: true);

    }
};
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suppliers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('suppliers.create') }}" class="bg-purple-900 text-black px-4 py-2 rounded-md hover:bg-purple-700 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create Supplier
                            </a>
                        </div>
                        <div class="flex-grow"></div>
                        <div class="flex items-center space-x-2">
                             <input type="text" wire:model.live="search" placeholder="Search..." class="border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300">
                        </div>
                    </div>

                    <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3 px-6">S/L</th>
                                    <th scope="col" class="py-3 px-6">Name</th>
                                    <th scope="col" class="py-3 px-6">Mobile No.</th>
                                    <th scope="col" class="py-3 px-6">Email</th>
                                    <th scope="col" class="py-3 px-6">Address</th>
                                    <th scope="col" class="py-3 px-6">Status</th>
                                    <th scope="col" class="py-3 px-6">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($suppliers as $supplier)
                                    <tr class="bg-white border-b">
                                        <td class="py-4 px-6">{{ ($suppliers->currentPage() - 1) * $suppliers->perPage() + $loop->iteration }}</td>
                                        <td class="py-4 px-6">{{ $supplier->name }}</td>
                                        <td class="py-4 px-6">{{ $supplier->mobile_no }}</td>
                                        <td class="py-4 px-6">{{ $supplier->email }}</td>
                                        <td class="py-4 px-6">{{ $supplier->address }}</td>
                                        <td class="py-4 px-6">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $supplier->status }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('suppliers.edit', $supplier) }}" class="bg-purple-600 hover:text-purple-900" title="Edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zm-5.452 4.452a1 1 0 011.414 0l.707.707-1.414 1.414-.707-.707a1 1 0 010-1.414zM10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    </svg>
                                                </a>
        <button
            type="button"
            wire:click="delete({{ $supplier->id }})"
            wire:confirm="Are you sure you want to delete this supplier?"
            class="text-red-600 hover:text-red-900"
            title="Delete">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
        </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b">
                                        <td colspan="7" class="py-4 px-6 text-center text-gray-400">No suppliers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $suppliers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>