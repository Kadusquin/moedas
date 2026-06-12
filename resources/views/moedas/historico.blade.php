<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Histórico de Consultas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6 flex gap-4 border-b pb-4">
                    <a href="{{ route('moedas.index') }}" class="text-gray-500 hover:text-blue-600">Nova Consulta</a>
                    <a href="{{ route('moedas.historico') }}" class="font-bold text-blue-600 border-b-2 border-blue-600">Meu Histórico</a>
                </div>

                <h3 class="text-lg font-bold mb-4">Suas pesquisas anteriores:</h3>
                
                @if(count($historico) > 0)
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-300">
                                <th class="p-3">Data e Hora</th>
                                <th class="p-3">De</th>
                                <th class="p-3">Para</th>
                                <th class="p-3">Compra</th>
                                <th class="p-3">Venda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historico as $registro)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 text-sm text-gray-600">{{ $registro->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3 font-bold">{{ $registro->moeda_origem }}</td>
                                    <td class="p-3 font-bold">{{ $registro->moeda_destino }}</td>
                                    <td class="p-3 text-green-700">{{ number_format($registro->valor_compra, 2, ',', '.') }}</td>
                                    <td class="p-3 text-blue-700">{{ number_format($registro->valor_venda, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">Você ainda não fez nenhuma consulta de moedas.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>