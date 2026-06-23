<div class="max-w-5xl mx-auto py-12 px-4">
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Histórico de Rastreios</h1>
        <p class="text-gray-500 mb-6">Todas as encomendas que você já rastreou.</p>

        <div class="flex gap-3 mb-6">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por código..."
                class="flex-1 rounded-lg border-gray-300 border px-4 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <select wire:model.live="statusFilter"
                class="rounded-lg border-gray-300 border px-4 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Todos os status</option>
                <option value="DELIVERED">Entregue</option>
                <option value="IN_TRANSIT">Em trânsito</option>
                <option value="REGISTERED">Registrado</option>
                <option value="RETURNED">Devolvido</option>
                <option value="CANCELLED">Cancelado</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 px-4 text-sm font-semibold text-gray-600">Código</th>
                        <th class="py-3 px-4 text-sm font-semibold text-gray-600">Transportadora</th>
                        <th class="py-3 px-4 text-sm font-semibold text-gray-600">Status</th>
                        <th class="py-3 px-4 text-sm font-semibold text-gray-600">Localização</th>
                        <th class="py-3 px-4 text-sm font-semibold text-gray-600">Última verificação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($trackings as $tracking)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $tracking->tracking_code }}</td>
                            <td class="py-3 px-4 text-gray-700">{{ $tracking->carrier }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $tracking->delivered ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $tracking->delivered ? 'Entregue' : $tracking->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-gray-700">{{ $tracking->city ?? $tracking->location ?? '-' }}</td>
                            <td class="py-3 px-4 text-gray-500 text-sm">{{ $tracking->last_checked_at?->diffForHumans() ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">Nenhum rastreio encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $trackings->links() }}
        </div>
    </div>
</div>
