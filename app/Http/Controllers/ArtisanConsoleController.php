<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\Process\Process;
use Throwable;

class ArtisanConsoleController extends Controller
{
    public function index(Request $request): View
    {
        $authenticated = $request->session()->get('artisan_console_authenticated') === true;

        return view('artisan.index', compact('authenticated'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'string'],
        ]);

        $configuredPin = (string) config('app.artisan_console_pin', env('ARTISAN_CONSOLE_PIN', ''));
        if ($configuredPin !== '' && hash_equals($configuredPin, $validated['pin'])) {
            $request->session()->put('artisan_console_authenticated', true);
            $request->session()->regenerate();

            return redirect()->route('artisan.index')->with('success', 'Akses Artisan berhasil dibuka.');
        }

        return redirect()->route('artisan.index')->withErrors(['pin' => 'PIN tidak valid.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('artisan_console_authenticated');
        $request->session()->regenerate();

        return redirect()->route('artisan.index');
    }

    public function run(Request $request)
    {
        if ($request->session()->get('artisan_console_authenticated') !== true) {
            return response()->json(['success' => false, 'error' => 'Sesi Artisan belum diautentikasi.'], 403);
        }

        $validated = $request->validate([
            'command' => ['required', 'string', 'max:2000'],
            'confirm' => ['nullable', 'string'],
        ]);

        $command = trim($validated['command']);
        $command = preg_replace('/^(?:php\s+)?artisan(?:\s+|$)/i', '', $command) ?? $command;

        if ($command === '') {
            return response()->json(['success' => false, 'error' => 'Perintah tidak boleh kosong.'], 422);
        }

        $arguments = $this->parseCommandArguments($command);
        $process = new Process(
            array_merge([PHP_BINARY, base_path('artisan')], $arguments),
            base_path(),
            null,
            null,
            300
        );

        try {
            $process->run();
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'command' => $command,
                'exit_code' => null,
                'output' => '',
                'error_output' => $exception->getMessage(),
            ], 422);
        }

        $output = trim($process->getOutput());
        $errorOutput = trim($process->getErrorOutput());

        return response()->json([
            'success' => $process->isSuccessful(),
            'command' => $command,
            'exit_code' => $process->getExitCode(),
            'output' => $output,
            'error_output' => $errorOutput,
        ], $process->isSuccessful() ? 200 : 422);
    }

    /**
     * @return array<int, string>
     */
    private function parseCommandArguments(string $command): array
    {
        preg_match_all('/"([^"\\\\]*(?:\\\\.[^"\\\\]*)*)"|\'([^\'\\\\]*(?:\\\\.[^\'\\\\]*)*)\'|\\S+/', $command, $matches, PREG_SET_ORDER);

        $arguments = [];
        foreach ($matches as $match) {
            $value = isset($match[1]) && $match[1] !== ''
                ? $match[1]
                : (isset($match[2]) && $match[2] !== '' ? $match[2] : $match[0]);
            $arguments[] = stripcslashes($value);
        }

        return $arguments;
    }
}
