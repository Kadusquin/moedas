<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cotação de Moedas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6 flex gap-4 border-b pb-4">
                    <a href="{{ route('moedas.index') }}" class="font-bold text-blue-600 border-b-2 border-blue-600">Nova Consulta</a>
                    <a href="{{ route('moedas.historico') }}" class="text-gray-500 hover:text-blue-600">Meu Histórico</a>
                </div>

                <form action="{{ route('moedas.pesquisar') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="flex gap-4 items-end">
                        <div class="w-1/3">
                            <label class="block text-gray-700 font-bold mb-2">Moeda de Origem:</label>
                            <select name="origem" class="border p-2 rounded w-full">
                                <option value="USD">Dólar Americano (USD)</option>
                                <option value="EUR">Euro (EUR)</option>
                                <option value="BTC">Bitcoin (BTC)</option>
                            </select>
                        </div>
                        
                        <div class="w-1/3">
                            <label class="block text-gray-700 font-bold mb-2">Moeda de Destino:</label>
                            <select name="destino" class="border p-2 rounded w-full">
                                <option value="BRL">Real Brasileiro (BRL)</option>
                                <option value="USD">Dólar Americano (USD)</option>
                            </select>
                        </div>

                        <button type="submit" class="bg-blue-800 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold h-11">
                            Consultar
                        </button>
                    </div>
                </form>

                <hr class="my-6">

                @if(isset($erro))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ $erro }}
                    </div>
                @endif

                @if(isset($resultado))
                    <div class="bg-green-50 border border-green-200 p-6 rounded text-center">
                        <h3 class="text-2xl font-bold text-green-800 mb-2">{{ $resultado['name'] }}</h3>
                        <div class="flex justify-center gap-10 mt-4">
                            <div>
                                <p class="text-gray-600 uppercase text-sm">Valor de Compra</p>
                                <p class="text-xl font-bold">R$ {{ number_format($resultado['bid'], 2, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 uppercase text-sm">Valor de Venda</p>
                                <p class="text-xl font-bold">R$ {{ number_format($resultado['ask'], 2, ',', '.') }}</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-4">Consulta realizada com sucesso. Salvo no histórico.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>