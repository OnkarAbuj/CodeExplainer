<?php
// includes/functions.php

// Detect programming language (based on extension or first lines of code)
function detect_language($filename, $code) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $map = [
        'py'   => 'Python',
        'php'  => 'PHP',
        'js'   => 'JavaScript',
        'java' => 'Java',
        'c'    => 'C',
        'h'    => 'C/C++ Header',
        'cpp'  => 'C++',
        'cc'   => 'C++',
        'txt'  => 'Plain Text'
    ];

    if ($ext && isset($map[$ext])) {
        return $map[$ext];
    }

    // fallback by content
    if (preg_match('/<\?php/i', $code)) return 'PHP';
    if (preg_match('/#include\s*<.*>/i', $code)) return 'C/C++';
    if (preg_match('/System\.out\.println|class\s+\w+/i', $code)) return 'Java';
    if (preg_match('/def\s+\w+\(.*\):/i', $code)) return 'Python';
    if (preg_match('/console\.log\(/i', $code)) return 'JavaScript';

    return 'Unknown';
}

/**
 * Generate explanation using OpenAI API.
 *
 * @param string $code           User's source code
 * @param string $codeLanguage   Detected or selected programming language
 * @param string $level          beginner / intermediate / advanced
 * @param string $focus          user focus area (optional)
 * @param string $tone           formal / casual / detailed / short
 * @param string $outputLanguage English / Hindi / Marathi
 * @return string
 */
function generate_explanation($code, $codeLanguage, $level, $focus, $tone, $outputLanguage) {
    if (!defined('OPENAI_API_KEY') || empty(OPENAI_API_KEY)) {
        return "[⚠️ No API key detected in config.php]";
    }

    // Prompt: explicitly separate code language and explanation language
    $prompt = "You are a code explainer. 
Explain the following {$codeLanguage} code at a {$level} level. 
Focus on: " . ($focus ?: "general understanding") . ". 
Tone: {$tone}. 
Write the explanation in {$outputLanguage} language.

Code:\n{$code}";

    $ch = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . OPENAI_API_KEY,
        "Content-Type: application/json"
    ]);

    $data = [
        "model" => "gpt-4o-mini",
        "messages" => [
            ["role" => "system", "content" => "You are a helpful code explainer."],
            ["role" => "user", "content" => $prompt]
        ],
        "max_tokens" => 800
    ];
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    if (!$response) {
        return "[⚠️ API Error] " . curl_error($ch);
    }

    $json = json_decode($response, true);

    if (isset($json['error'])) {
        return "[⚠️ API Key Error] " . $json['error']['message'];
    }

    return $json['choices'][0]['message']['content'] ?? "[⚠️ API Response Parse Error]";
}
