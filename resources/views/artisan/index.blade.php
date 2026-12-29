<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Artisan Console - Neoverse</title>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body class="artisan-page">
<main class="artisan-shell">
    @if(!$authenticated)
        <form class="artisan-login" method="POST" action="{{ route('artisan.login') }}">
            @csrf
            <span class="artisan-icon">&gt;_</span>
            <h1>Artisan Console</h1>
            <p>Masukkan PIN untuk mengakses perintah Laravel.</p>
            <input type="password" name="pin" placeholder="PIN akses" autocomplete="current-password" required>
            @error('pin')<small class="error">{{ $message }}</small>@enderror
            <button type="submit">Buka Konsol</button>
            <a href="{{ route('home') }}">Kembali ke website</a>
        </form>
    @else
        <section class="artisan-console">
            <header>
                <div><span class="artisan-icon small">&gt;_</span><h1>Artisan Console</h1></div>
                <form method="POST" action="{{ route('artisan.logout') }}">@csrf<button class="logout" type="submit">Keluar</button></form>
            </header>
            <label for="command">Perintah Artisan</label>
            <div class="command-row">
                <input id="command" type="text" value="about" placeholder="Contoh: migrate --force">
                <button id="runCommand" type="button">Jalankan</button>
            </div>
            <div class="quick-actions">
                <button type="button" data-command="about">php artisan about</button>
                <button type="button" data-command="route:list --except-vendor">route:list</button>
                <button type="button" data-command="migrate:status">migrate:status</button>
                <button type="button" data-command="config:cache">config:cache</button>
                <button type="button" data-command="optimize:clear">optimize:clear</button>
            </div>
            <div id="result" class="artisan-result" aria-live="polite">Menunggu perintah...</div>
        </section>
        <script>
        const input = document.getElementById('command');
        const result = document.getElementById('result');
        document.querySelectorAll('[data-command]').forEach(button => button.addEventListener('click', () => {
            input.value = button.dataset.command;
            run();
        }));
        document.getElementById('runCommand').addEventListener('click', run);
        input.addEventListener('keydown', event => { if (event.key === 'Enter') run(); });
        async function run() {
            const command = input.value.trim();
            if (!command) {
                result.textContent = 'Perintah tidak boleh kosong.';
                return;
            }

            result.textContent = `$ php artisan ${command}\nMenjalankan perintah...`;
            try {
                const response = await fetch(@json(route('artisan.run')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({command: command})
                });
                const responseText = await response.text();
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch {
                    result.textContent = `$ php artisan ${command}\nHTTP ${response.status}: ${responseText || 'Server tidak mengirim output.'}`;
                    return;
                }

                const sections = [`$ php artisan ${data.command || command}`];
                if (data.output) sections.push(data.output);
                if (data.error_output) sections.push(data.error_output);
                if (data.error) sections.push(data.error);
                if (!data.output && !data.error_output && !data.error) {
                    sections.push(data.success ? 'Perintah selesai tanpa output teks.' : `Tidak ada output dari server (HTTP ${response.status}).`);
                }
                sections.push(`\nExit code: ${data.exit_code ?? 'tidak tersedia'}${data.success ? '' : ' (gagal)'}`);
                result.textContent = sections.join('\n');
            } catch (error) {
                result.textContent = `$ php artisan ${command}\nGagal menghubungi konsol Artisan: ${error.message}`;
            }
        }
        </script>
    @endif
</main>
</body>
</html>
