<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Rastrear Encomenda</h1>
        <p class="text-gray-500 mb-6">Digite o código de rastreio para acompanhar sua entrega.</p>

        <form wire:submit="track" class="flex gap-3">
            <input type="text" wire:model="trackingCode" placeholder="Ex: AA123456789BR"
                class="flex-1 rounded-lg border-gray-300 border px-4 py-3 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <button type="submit" wire:loading.attr="disabled"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 disabled:opacity-50 transition-colors">
                <span wire:loading.remove>Rastrear</span>
                <span wire:loading>Buscando...</span>
            </button>
        </form>

        @error('trackingCode')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if ($error)
            <div class="mt-4 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200">
                {{ $error }}
            </div>
        @endif
    </div>

    @if ($result)
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $result['tracking_code'] }}</h2>
                    <p class="text-sm text-gray-500">Transportadora: {{ $result['carrier'] }}</p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-medium {{ $result['delivered'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $result['delivered'] ? 'Entregue' : 'Em andamento' }}
                </span>
            </div>

            <div class="space-y-4 mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div><p class="text-sm text-gray-500">Status</p><p class="font-medium">{{ $result['status'] }}</p></div>
                    @if ($result['location'])
                    <div><p class="text-sm text-gray-500">Localização</p><p class="font-medium">{{ $result['location'] }}</p></div>
                    @endif
                    @if ($result['last_update'])
                    <div><p class="text-sm text-gray-500">Última atualização</p><p class="font-medium">{{ $result['last_update'] }}</p></div>
                    @endif
                    @if ($result['estimated_delivery'])
                    <div><p class="text-sm text-gray-500">Previsão de entrega</p><p class="font-medium">{{ $result['estimated_delivery'] }}</p></div>
                    @endif
                </div>
            </div>

            @if (!empty($result['events']))
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Histórico de rastreamento</h3>
                <div class="space-y-4">
                    @foreach ($result['events'] as $event)
                        <div class="flex gap-4 pb-4 border-b border-gray-100 last:border-0">
                            <div class="flex flex-col items-center">
                                <div class="w-3 h-3 rounded-full bg-blue-600 mt-1.5"></div>
                                @if (!$loop->last)
                                <div class="w-0.5 h-full bg-blue-200"></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">{{ $event['status'] ?? 'Evento' }}</p>
                                @if (!empty($event['location']))
                                <p class="text-sm text-gray-500">{{ $event['location'] }}</p>
                                @endif
                                @if (!empty($event['date']))
                                <p class="text-xs text-gray-400 mt-1">{{ $event['date'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
