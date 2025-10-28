<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Theme;

class RedactionController extends Controller
{
    public function index($theme)
    {
        $theme = Theme::where('id', $theme)->increment('theme_redactions_made');
        // Passa o tema para a view write
        return view('write', compact('theme'));
    }

    public function send(Request $request)
    {
        $inicio = microtime(true);
        // Valida os campos do formulário
        $validated = $request->validate([
            'campo1' => 'required|string',
            'campo2' => 'required|string',
            'campo3' => 'required|string',
        ]);

        // Monta o prompt para o modelo
        $prompt = "Campo 1: {$validated['campo1']}\nCampo 2: {$validated['campo2']}\nCampo 3: {$validated['campo3']}";

        // Faz a requisição para a OpenAI
        $response = Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'Você é um avaliador de redações. Avalie a redação abaixo segundo 5 competências: 1. Domínio da norma culta2. Compreensão do tema3. Coerência argumentativa4. Estrutura e organização textual5. Proposta de intervenção Para cada competência forneça:- Um resumo muito breve (máx. 2 frases), caso haja falha, exemplifique uma- Nota de 0 a 200Em seguida forneça:- Resumo geral da redação (até 3 frases)- Nota final (média das 5 competências)- 3 sugestões de leitura para melhor compreensão do tema Retorne SOMENTE um JSON no formato:{  "competencias": [    {"nome":"Domínio da norma culta","resumo":"texto","nota":0},    {"nome":"Compreensão do tema","resumo":"texto","nota":0},    {"nome":"Coerência argumentativa","resumo":"texto","nota":0},    {"nome":"Estrutura e organização textual","resumo":"texto","nota":0},    {"nome":"Proposta de intervenção","resumo":"texto","nota":0}  ],  "resumo_geral":"texto",  "nota_final":0,  "sugestoes_leitura":["livro1","livro2","livro3"]}'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        // Trata o retorno
        if ($response->successful()) {
            User::where('id', Auth::id())->decrement('corrections', 1);
            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? 'Sem resposta da IA.';
            $fim = microtime(true);
            $tempo = $fim - $inicio;
            return view('write', [
                'response' => $reply,
                'inputs' => $validated,
                'tempo' => $tempo
            ]);


        }

        return back()->with('error', 'Falha ao conectar com a OpenAI.');
    }
}
