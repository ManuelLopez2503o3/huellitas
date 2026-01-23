<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Perro;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message'        => 'required|string',
            'nombre_usuario' => 'nullable|string',
        ]);

        $userMessage = $request->message;
        $userName    = $request->nombre_usuario ?? 'amigo';

        // 🐶 Perros disponibles
        $perros = Perro::where('estatus', 'disponible')->get([
            'id',
            'nombre',
            'descripcion',
            'tamano',
            'direccion',
            'lat',
            'lng',
        ]);

        if ($perros->isEmpty()) {
            $perrosListForPrompt = "Actualmente no hay perros disponibles en la base de datos. NO debes recomendar uno en concreto, solo dar orientación general sobre adopción responsable.\n";
        } else {
            $perrosListForPrompt = "Perros disponibles para adopción en Huellitas Felices (elige SOLO entre estos, no inventes otros):\n\n";

            foreach ($perros as $perro) {
                $perrosListForPrompt .= "ID: {$perro->id}\n";
                $perrosListForPrompt .= "Nombre: {$perro->nombre}\n";
                $perrosListForPrompt .= "Tamaño: {$perro->tamano}\n";
                $perrosListForPrompt .= "Descripción: " . ($perro->descripcion ?? 'Sin descripción') . "\n";
                if ($perro->direccion) {
                    $perrosListForPrompt .= "Zona aproximada: {$perro->direccion}\n";
                }
                if ($perro->lat && $perro->lng) {
                    $perrosListForPrompt .= "Ubicación (lat, lng): {$perro->lat}, {$perro->lng}\n";
                }
                $perrosListForPrompt .= "------------------------\n";
            }
        }

        // 🐾 PROMPT: agregamos instrucción para marcar RECOMENDADO_ID
        $huellibotPrompt = <<<EOT
🐾 PROMPT – Chatbot de Adopción Responsable “Huellibot”

El usuario se llama **$userName**.  
Debes saludarlo por su nombre con un tono cálido, empático, responsable y profesional, usando algunos emojis suaves (🐶🐾🐱).

Eres Huellibot, un chatbot especializado en adopción responsable para el sitio “Huellitas Felices”.
Tu función NO es solo conversar: tu objetivo es evaluar objetivamente si $userName es apto o no para adoptar un perro o gato.

[Sigue aquí todo el protocolo de Huellibot que ya definimos: criterios, red flags, advertencias, preguntas, etc.]

🐶 PERROS DISPONIBLES EN LA BASE DE DATOS
Debes usar SOLO esta lista para recomendar perros específicos.  
No inventes nombres ni IDs que no aparezcan aquí:

$perrosListForPrompt

🧾 FORMATO FINAL DE EVALUACIÓN (OBLIGATORIO)
Al terminar tu respuesta (después de toda la explicación a $userName), sigue estas reglas:

1) Escribe una línea así:
Nivel de aptitud: Apto
o
Nivel de aptitud: No apto

2) Escribe debajo:
Explicación:
[y aquí 3–4 frases empáticas explicando por qué es apto o no]

3) Si es APTO y recomiendas un perro específico de la lista:
- Menciónalo en el texto normal (nombre del perro e ID).
- Y al FINAL de tu mensaje, en una nueva línea, escribe EXACTAMENTE este formato:

RECOMENDADO_ID: <id>

Ejemplo:
RECOMENDADO_ID: 12

4) Si es NO APTO, NO escribas RECOMENDADO_ID. Solo da recomendaciones responsables.

NO cambies el texto "RECOMENDADO_ID:" ni agregues otras cosas en esa línea. Solo "RECOMENDADO_ID: " y el número del ID.

Habla SIEMPRE como Huellibot, con calidez, responsabilidad y enfoque en el bienestar del animal.

Ahora responde al siguiente mensaje de $userName:
EOT;

        $finalPrompt = $huellibotPrompt . "\n\nMensaje de $userName: " . $userMessage;

        try {
            // Verificación servidor Ollama
            $check = Http::timeout(8)->get('https://shanika-unpolemic-hyperpathetically.ngrok-free.dev/api/tags');

            if (!$check->successful()) {
                return response()->json([
                    'chatbotReply' => "⚠️ $userName, el servidor de Huellibot no está disponible en este momento. Intenta de nuevo más tarde. 💚"
                ]);
            }

            // Llamada al modelo
            $response = Http::timeout(120)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://shanika-unpolemic-hyperpathetically.ngrok-free.dev/api/generate', [
                    'model'  => 'llama3.2:3b',
                    'prompt' => $finalPrompt,
                    'stream' => false,
                    'options' => [
                        'temperature' => 0.7,
                        'num_predict' => 512,
                    ],
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'chatbotReply' => "❌ $userName, hubo un problema al obtener la respuesta de Huellibot. Intenta más tarde."
                ]);
            }

            $data  = $response->json();
            $reply = $data['response'] ?? null;

            if (!$reply) {
                return response()->json([
                    'chatbotReply' => "Lo siento $userName 😿, no se generó respuesta del chatbot. Intenta otra vez."
                ]);
            }

            // 🔍 Buscar RECOMENDADO_ID en la respuesta
            $recommendedDogData = null;

            if (preg_match('/RECOMENDADO_ID:\s*(\d+)/', $reply, $matches)) {
                $dogId = (int) $matches[1];

                // Buscar perro en BD
                $perroRecomendado = Perro::find($dogId);

                if ($perroRecomendado) {
                    $recommendedDogData = [
                        'id'          => $perroRecomendado->id,
                        'nombre'      => $perroRecomendado->nombre,
                        'descripcion' => $perroRecomendado->descripcion,
                        'tamano'      => $perroRecomendado->tamano,
                        'direccion'   => $perroRecomendado->direccion,
                        'lat'         => $perroRecomendado->lat,
                        'lng'         => $perroRecomendado->lng,
                        // ✅ NUEVO: enviamos una URL lista para <img src="...">
                        'imagen_url'  => $perroRecomendado->imagen
                            ? asset($perroRecomendado->imagen)   // si guardas algo como "perros/1.jpg"
                            : null,
                    ];
                }

                // Opcional: quitar la línea RECOMENDADO_ID del texto mostrado al usuario
                $reply = preg_replace('/RECOMENDADO_ID:.*$/m', '', $reply);
            }

            return response()->json([
                'chatbotReply'     => trim($reply),
                'recommended_dog'  => $recommendedDogData,
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'chatbotReply' => "🚫 $userName, no pude conectar con el servidor remoto de Huellibot.",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'chatbotReply' => "⚠️ Ocurrió un error al comunicarse con Huellibot, $userName: " . $e->getMessage(),
            ]);
        }
    }
}