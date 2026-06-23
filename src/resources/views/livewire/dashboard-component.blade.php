<div class="max-w-5xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
            <p class="text-sm text-gray-500 mt-1">Total</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $delivered }}</p>
            <p class="text-sm text-gray-500 mt-1">Entregues</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-yellow-600">{{ $inTransit }}</p>
            <p class="text-sm text-gray-500 mt-1">Em trânsito</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-red-600">{{ $failed }}</p>
            <p class="text-sm text-gray-500 mt-1">Falhas</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-orange-600">{{ $returned }}</p>
            <p class="text-sm text-gray-500 mt-1">Devolvidos</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 text-center">
            <p class="text-3xl font-bold text-gray-600">{{ $cancelled }}</p>
            <p class="text-sm text-gray-500 mt-1">Cancelados</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Últimos rastreios</h2>
        <div class="space-y-3">
            @forelse ($recent as $tracking)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="font-medium text-gray-900">{{ $tracking->tracking_code }}</p>
                        <p class="text-sm text-gray-500">{{ $tracking->carrier }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $tracking->delivered ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $tracking->delivered ? 'Entregue' : $tracking->status }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Nenhum rastreio ainda.</p>
            @endforelse
        </div>
    </div>
</div>
