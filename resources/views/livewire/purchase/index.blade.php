<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\PurchaseOrder;
use App\Models\Supplier;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $start_date = '';
    public string $end_date = '';
    public $supplier_id;

    public function with(): array
    {
        $purchaseOrders = PurchaseOrder::query()
            ->when($this->search, function ($query) {
                $query->where('order_no', 'like', '%' . $this->search . '%')
                      ->orWhereHas('supplier', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->supplier_id, function ($query) {
                $query->where('supplier_id', $this->supplier_id);
            })
            ->when($this->start_date, function ($query) {
                $query->where('date', '>=', $this->start_date);
            })
            ->when($this->end_date, function ($query) {
                $query->where('date', '<=', $this->end_date);
            })
            ->latest()
            ->with('supplier')
            ->paginate(10);

        return [
            'purchaseOrders' => $purchaseOrders,
            'suppliers' => Supplier::all(),
        ];
    }

    public function delete(PurchaseOrder $purchaseOrder): void
    {
        $purchaseOrder->delete();
    }
};
?>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Purchase Orders') }}
            </h2>
            <a href="{{ route('purchase.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 flex items-center" navigate>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Create Purchase
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-4 flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
                        <div class="flex-1">
                            <input wire:model.live="search" type="text" class="form-input rounded-md shadow-sm mt-1 block w-full" placeholder="Search by order no. or supplier...">
                        </div>
                        <div class="flex-1">
                            <label for="supplier" class="sr-only">Filter by Supplier</label>
                            <select wire:model.live="supplier_id" id="supplier" class="form-select rounded-md shadow-sm mt-1 block w-full">
                                <option value="">Filter by Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <label for="start_date" class="sr-only">Start Date</label>
                            <input wire:model.live="start_date" type="date" id="start_date" class="form-input rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="flex-1">
                            <label for="end_date" class="sr-only">End Date</label>
                            <input wire:model.live="end_date" type="date" id="end_date" class="form-input rounded-md shadow-sm mt-1 block w-full">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Order No.
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Supplier
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($purchaseOrders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $order->order_no }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $order->supplier->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $order->date }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ number_format($order->total, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $order->status === 'Paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('purchase.edit', $order) }}" class="text-indigo-600 hover:text-indigo-900" title="View/Edit" navigate>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zm-5.452 4.452a1 1 0 011.414 0l.707.707-1.414 1.414-.707-.707a1 1 0 010-1.414zM10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    </svg>
                                                </a>
                                                <button
                                                    type="button"
                                                    wire:click="delete({{ $order->id }})"
                                                    wire:confirm="Are you sure you want to delete this purchase order?"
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
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                            No purchase orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $purchaseOrders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>