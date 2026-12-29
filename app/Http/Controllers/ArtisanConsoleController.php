<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Symfony\Component\Console\Output\BufferedOutput;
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

        $outputBuffer = new BufferedOutput;

        try {
            $exitCode = Artisan::call($command, [], $outputBuffer);
        } catch (Throwable $exception) {
            $output = trim($outputBuffer->fetch());

            return response()->json([
                'success' => false,
                'command' => $command,
                'exit_code' => 1,
                'output' => $output !== '' ? $output : $exception->getMessage(),
                'error_output' => '',
            ], 422);
        }

        $output = trim($outputBuffer->fetch());

        return response()->json([
            'success' => $exitCode === 0,
            'command' => $command,
            'exit_code' => $exitCode,
            'output' => $output,
            'error_output' => '',
        ], $exitCode === 0 ? 200 : 422);
    }
}
