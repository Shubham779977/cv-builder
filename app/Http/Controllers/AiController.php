<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    private function openAi($endpoint, array $payload)
    {
        $key = config('services.openai.key');
        if(!$key) {
            return response()->json(['error' => 'OPENAI_API_KEY missing'], 500);
        }

        $resp = Http::withToken($key)
            ->acceptJson()
            ->post("https://api.openai.com/v1/{$endpoint}", $payload);

        if($resp->failed())
        {
            return response()->json([
                'error' => 'OpenAI error',
                'details' => $resp->json(),
            ], $resp->status() ?: 500);
        }
        return $resp->json();
    }

    public function suggest(Request $req)
    {
        $prompt = (string) $req->input('prompt', '');
        $model = config('services.openai.model', 'gpt-5');

        $data = $this->openAi('chat/completions', [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => 'You write ATS-friendly CV content in concise, clear English.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if($data instanceof \Illuminate\Http\JsonResponse) return $data;
        $text = $data['choices'][0]['message']['content'] ?? '';
        return response()->json(['text' => $text]);
    }

    public function rewriteBullets(Request $req)
{
    $bullets = $req->input('bullets', []); // array of strings
    $role    = (string) $req->input('role', '');
    $model   = config('services.openai.model', 'gpt-5');

    $userPrompt = <<<EOT
Rewrite these resume bullets to be ATS-friendly for the role: {$role}.
- Return output strictly as a valid JSON array of strings.
- Do NOT include numbering or extra text.
- Keep each bullet crisp and role-relevant.

Bullets:
EOT;

    $userPrompt .= "\n".implode("\n", array_map(fn($b) => "- ".$b, $bullets));

    $data = $this->openAi('chat/completions', [
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => 'You are an expert resume writer.'],
            ['role' => 'user',   'content' => $userPrompt],
        ],
        // 'temperature' => 0.5,
    ]);

    if ($data instanceof \Illuminate\Http\JsonResponse) return $data;

    $text = $data['choices'][0]['message']['content'] ?? '[]';

    // try decode
    $decoded = json_decode($text, true);
    if (!is_array($decoded)) {
        // fallback: split lines if model failed
        $decoded = array_filter(array_map('trim', preg_split('/\r?\n/', $text)));
    }

    return response()->json(['bullets' => $decoded]);
}

    // 3) Make summary from blocks
    public function summary(Request $req)
    {
        $blocks = $req->input('blocks', []); // my normalized CV blocks
        $model  = config('services.openai.model', 'gpt-5');

        $userPrompt = "Create a 3-4 line professional summary from this CV data. Focus on impact, skills, and keywords.\n\n".
                      json_encode($blocks, JSON_PRETTY_PRINT);

        $data = $this->openAi('chat/completions', [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => 'You write succinct professional summaries.'],
                ['role' => 'user',   'content' => $userPrompt],
            ],
        ]);

        if ($data instanceof \Illuminate\Http\JsonResponse) return $data;

        $text = $data['choices'][0]['message']['content'] ?? '';
        return response()->json(['text' => $text]);
    }


    public function tailorResume(Request $request) {
    $blocks = $request->input('blocks', []);
    $jobDescription = $request->input('jobDescription', '');
    $model = config('services.openai.model', 'gpt-5'); // ya jo bhi model chahiye

    $prompt = "You are a resume expert. Tailor the following resume to match the job description.\n\n".
              "Job Description:\n$jobDescription\n\n".
              "Resume Blocks:\n".json_encode($blocks, JSON_PRETTY_PRINT);

    $data = $this->openAi('chat/completions', [
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => 'You are an expert CV tailoring assistant.'],
            ['role' => 'user',   'content' => $prompt],
        ],
    ]);

    if ($data instanceof \Illuminate\Http\JsonResponse) return $data;

    $text = $data['choices'][0]['message']['content'] ?? '';

    return response()->json([
        'tailored_resume' => $text
    ]);
}



}