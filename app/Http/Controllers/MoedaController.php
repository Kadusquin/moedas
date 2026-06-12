<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Historico;

class MoedaController extends Controller
{
    // Mostrar a tela inicial em branco
    public function index() {
        return view('moedas.pesquisa');
    }

    // Fazer a busca e salvar no histórico
    public function pesquisar(Request $request) {
        $origem = $request->input('origem', 'USD');
        $destino = $request->input('destino', 'BRL');
        
        // Junta as moedas (Ex: USD-BRL) para o Carteiro buscar
        $parDeMoedas = "{$origem}-{$destino}";

        // O Carteiro viaja até a AwesomeAPI
        $resposta = Http::get("https://economia.awesomeapi.com.br/last/{$parDeMoedas}");
        
        if ($resposta->successful()) {
            // A API devolve os dados juntos, ex: "USDBRL"
            $chaveApi = $origem . $destino; 
            $dados = $resposta->json()[$chaveApi];

            // O Gerente anota a pesquisa no Diário de Bordo (Banco de Dados)
            Historico::create([
                'user_id' => Auth::id(),
                'moeda_origem' => $origem,
                'moeda_destino' => $destino,
                'valor_compra' => $dados['bid'],
                'valor_venda' => $dados['ask'],
            ]);

            // Devolve as informações para a tela
            return view('moedas.pesquisa', ['resultado' => $dados]);
        }

        // Se a API não encontrar a moeda, mostra erro
        return view('moedas.pesquisa', ['erro' => 'Cotação não encontrada. Verifique as moedas selecionadas.']);
    }

    // Tela para ver o histórico completo
    public function historico() {
        // Pega todos os históricos do usuário logado, do mais recente para o mais antigo
        $meuHistorico = Historico::where('user_id', Auth::id())->latest()->get();
        return view('moedas.historico', ['historico' => $meuHistorico]);
    }
}