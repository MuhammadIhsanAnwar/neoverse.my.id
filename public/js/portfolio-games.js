(() => {
    const get = (id) => document.getElementById(id);
    const wait = (ms) => new Promise((resolve) => window.setTimeout(resolve, ms));

    const flappyBoard = get('flappyGame');
    const flappyBird = get('flappyBird');
    const flappyMessage = get('flappyMessage');
    if (flappyBoard && flappyBird && flappyMessage) {
        const scoreOutput = get('flappyScore');
        const startButton = get('flappyStart');
        let frame = 0;
        let running = false;
        let lastFrame = 0;
        let pipeElapsed = 0;
        let birdY = 0;
        let velocity = 0;
        let score = 0;
        let pipes = [];

        const flap = () => {
            if (running) velocity = -2.2;
        };

        const finish = () => {
            running = false;
            cancelAnimationFrame(frame);
            flappyMessage.textContent = `Selesai! Skor: ${score}. Tekan Mainkan untuk coba lagi.`;
            flappyMessage.hidden = false;
            startButton.textContent = 'Coba lagi';
        };

        const update = (timestamp) => {
            if (!running) return;
            const delta = Math.min(timestamp - lastFrame, 34);
            lastFrame = timestamp;
            const step = delta / 16.67;
            pipeElapsed += delta;

            const width = flappyBoard.clientWidth;
            const height = flappyBoard.clientHeight;
            const birdSize = 30;
            const birdX = Math.min(42, width * 0.18);
            const pipeWidth = 38;
            const gap = Math.min(132, height * 0.65);
            velocity += 0.08 * step;
            birdY += velocity * step;
            flappyBird.style.left = `${birdX}px`;
            flappyBird.style.top = `${birdY}px`;

            if (pipeElapsed >= 1350) {
                pipeElapsed = 0;
                const gapTop = 18 + Math.random() * Math.max(1, height - gap - 36);
                const top = document.createElement('span');
                const bottom = document.createElement('span');
                top.className = 'flappy-pipe flappy-pipe-top';
                bottom.className = 'flappy-pipe flappy-pipe-bottom';
                flappyBoard.append(top, bottom);
                pipes.push({ x: width, gapTop, top, bottom, scored: false });
            }

            pipes = pipes.filter((pipe) => {
                pipe.x -= 2.8 * step;
                pipe.top.style.left = `${pipe.x}px`;
                pipe.top.style.height = `${pipe.gapTop}px`;
                pipe.bottom.style.left = `${pipe.x}px`;
                pipe.bottom.style.top = `${pipe.gapTop + gap}px`;
                pipe.bottom.style.height = `${height - pipe.gapTop - gap}px`;

                if (!pipe.scored && pipe.x + pipeWidth < birdX) {
                    pipe.scored = true;
                    score += 1;
                    scoreOutput.textContent = String(score);
                }

                if (pipe.x + pipeWidth < 0) {
                    pipe.top.remove();
                    pipe.bottom.remove();
                    return false;
                }

                const overlap = birdX + birdSize > pipe.x && birdX < pipe.x + pipeWidth;
                if (overlap && (birdY < pipe.gapTop || birdY + birdSize > pipe.gapTop + gap)) {
                    finish();
                }
                return true;
            });

            if (birdY < 0 || birdY + birdSize > height) {
                finish();
                return;
            }

            if (running) frame = requestAnimationFrame(update);
        };

        startButton.addEventListener('click', () => {
            cancelAnimationFrame(frame);
            pipes.forEach((pipe) => {
                pipe.top.remove();
                pipe.bottom.remove();
            });
            pipes = [];
            score = 0;
            birdY = flappyBoard.clientHeight / 2 - 15;
            velocity = 0;
            pipeElapsed = 0;
            lastFrame = performance.now();
            scoreOutput.textContent = '0';
            flappyMessage.hidden = true;
            startButton.textContent = 'Mulai ulang';
            running = true;
            flappyBoard.focus();
            frame = requestAnimationFrame(update);
        });
        flappyBoard.addEventListener('pointerdown', flap);
        flappyBoard.addEventListener('keydown', (event) => {
            if (event.code === 'Space' || event.code === 'ArrowUp') {
                event.preventDefault();
                flap();
            }
        });
    }

    const clickBoard = get('clickGame');
    if (clickBoard) {
        const countOutput = get('clickCounter');
        const bestOutput = get('clickScore');
        const timerOutput = get('clickTimer');
        const message = get('clickMessage');
        const startButton = get('clickStart');
        let timer = null;
        let timeLeft = 10;
        let clicks = 0;
        let best = 0;
        let running = false;

        const countClick = () => {
            if (!running) return;
            clicks += 1;
            countOutput.textContent = String(clicks);
        };

        startButton.addEventListener('click', () => {
            window.clearInterval(timer);
            clicks = 0;
            timeLeft = 10;
            running = true;
            countOutput.textContent = '0';
            timerOutput.textContent = '10 dtk';
            message.hidden = true;
            startButton.textContent = 'Mulai lagi';
            timer = window.setInterval(() => {
                timeLeft -= 1;
                timerOutput.textContent = `${timeLeft} dtk`;
                if (timeLeft <= 0) {
                    running = false;
                    window.clearInterval(timer);
                    best = Math.max(best, clicks);
                    bestOutput.textContent = String(best);
                    message.textContent = `Waktu habis — ${clicks} klik!`;
                    message.hidden = false;
                }
            }, 1000);
        });
        clickBoard.addEventListener('click', countClick);
        clickBoard.addEventListener('keydown', (event) => {
            if (event.code === 'Space' || event.code === 'Enter') {
                event.preventDefault();
                countClick();
            }
        });
    }

    const ballBoard = get('ballGame');
    const ball = get('ballTarget');
    if (ballBoard && ball) {
        const scoreOutput = get('ballScore');
        const timerOutput = get('ballTimer');
        const message = get('ballMessage');
        const startButton = get('ballStart');
        let moveTimer = null;
        let gameTimer = null;
        let score = 0;
        let timeLeft = 20;
        let running = false;

        const moveBall = () => {
            const maxX = Math.max(0, ballBoard.clientWidth - ball.offsetWidth);
            const maxY = Math.max(0, ballBoard.clientHeight - ball.offsetHeight);
            ball.style.left = `${Math.random() * maxX}px`;
            ball.style.top = `${Math.random() * maxY}px`;
        };

        startButton.addEventListener('click', () => {
            window.clearInterval(moveTimer);
            window.clearInterval(gameTimer);
            score = 0;
            timeLeft = 20;
            running = true;
            scoreOutput.textContent = '0';
            timerOutput.textContent = '20 dtk';
            message.hidden = true;
            startButton.textContent = 'Mulai lagi';
            moveBall();
            moveTimer = window.setInterval(moveBall, 650);
            gameTimer = window.setInterval(() => {
                timeLeft -= 1;
                timerOutput.textContent = `${timeLeft} dtk`;
                if (timeLeft <= 0) {
                    running = false;
                    window.clearInterval(moveTimer);
                    window.clearInterval(gameTimer);
                    message.textContent = `Selesai — skor ${score}.`;
                    message.hidden = false;
                }
            }, 1000);
        });
        ball.addEventListener('click', (event) => {
            event.stopPropagation();
            if (!running) return;
            score += 1;
            scoreOutput.textContent = String(score);
            moveBall();
        });
    }

    const memoryBoard = get('memoryGame');
    if (memoryBoard) {
        const scoreOutput = get('memoryScore');
        const timerOutput = get('memoryTimer');
        const startButton = get('memoryStart');
        const symbols = [
            { id: 'rocket', label: 'Roket', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3c3-1 6-1 7-1 0 1 0 4-1 7l-6 7-4-1-1-4 5-8Z"/><path d="m10 11-4 1-3 4 5 1M13 14l-1 5 4-3 1-4M7 18l-2 3 3-2"/><circle cx="16" cy="7" r="1.5"/></svg>' },
            { id: 'gamepad', label: 'Konsol gim', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12a4 4 0 0 1 3.8 5l-1 3a2 2 0 0 1-3.2 1L15 14H9l-2.6 3a2 2 0 0 1-3.2-1l-1-3A4 4 0 0 1 6 8Z"/><path d="M7 10v4M5 12h4"/><circle cx="16" cy="11" r=".7" fill="currentColor"/><circle cx="18" cy="13" r=".7" fill="currentColor"/></svg>' },
            { id: 'star', label: 'Bintang', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 6.5 7 .8-5.2 4.8 1.4 7L12 17.5 5.8 21l1.4-7L2 9.3l7-.8L12 2Z"/></svg>' },
            { id: 'palette', label: 'Palet warna', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1.2a2 2 0 0 0 1.4-3.4 1.8 1.8 0 0 1 1.3-3.1H18a3 3 0 0 0 3-3c0-4.7-4-8.5-9-8.5Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7.5" r="1"/><circle cx="15" cy="8" r="1"/><circle cx="17" cy="11" r="1"/></svg>' },
            { id: 'music', label: 'Musik', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>' },
            { id: 'trophy', label: 'Piala', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4v2a4 4 0 0 0 4 4M17 6h3v2a4 4 0 0 1-4 4"/></svg>' },
            { id: 'heart', label: 'Hati', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z"/></svg>' },
            { id: 'crown', label: 'Mahkota', icon: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 7 5 4 4-7 4 7 5-4-2 12H5L3 7Z"/><path d="M5 22h14"/></svg>' },
        ];
        let firstCard = null;
        let locked = true;
        let matches = 0;
        let timeLeft = 60;
        let timer = null;
        let mismatchTimer = null;

        const resetMemory = () => {
            window.clearInterval(timer);
            window.clearTimeout(mismatchTimer);
            firstCard = null;
            locked = true;
            matches = 0;
            timeLeft = 60;
            scoreOutput.textContent = '0/8';
            timerOutput.textContent = '60 dtk';
            memoryBoard.replaceChildren();
            const cards = [...symbols, ...symbols].sort(() => Math.random() - 0.5);
            cards.forEach((symbol) => {
                const card = document.createElement('button');
                card.type = 'button';
                card.className = 'memory-card';
                card.textContent = '?';
                card.dataset.symbol = symbol.id;
                card.setAttribute('aria-label', 'Kartu tertutup');
                card.disabled = true;
                card.addEventListener('click', () => {
                    if (locked || card.classList.contains('matched') || card === firstCard) return;
                    card.classList.add('flipped');
                    card.innerHTML = symbol.icon;
                    card.setAttribute('aria-label', symbol.label);
                    if (!firstCard) {
                        firstCard = card;
                        return;
                    }
                    locked = true;
                    if (firstCard.dataset.symbol === card.dataset.symbol) {
                        firstCard.classList.add('matched');
                        card.classList.add('matched');
                        firstCard = null;
                        locked = false;
                        matches += 1;
                        scoreOutput.textContent = `${matches}/8`;
                        if (matches === 8) {
                            window.clearInterval(timer);
                            timerOutput.textContent = 'Selesai!';
                            locked = true;
                        }
                    } else {
                        mismatchTimer = window.setTimeout(() => {
                            if (timeLeft <= 0) return;
                            firstCard.classList.remove('flipped');
                            firstCard.textContent = '?';
                            firstCard.setAttribute('aria-label', 'Kartu tertutup');
                            card.classList.remove('flipped');
                            card.textContent = '?';
                            card.setAttribute('aria-label', 'Kartu tertutup');
                            firstCard = null;
                            locked = false;
                        }, 700);
                    }
                });
                memoryBoard.appendChild(card);
            });
        };

        startButton.addEventListener('click', () => {
            resetMemory();
            locked = false;
            memoryBoard.querySelectorAll('.memory-card').forEach((card) => {
                card.disabled = false;
            });
            timer = window.setInterval(() => {
                timeLeft -= 1;
                timerOutput.textContent = `${timeLeft} dtk`;
                if (timeLeft <= 0) {
                    window.clearInterval(timer);
                    locked = true;
                    timerOutput.textContent = 'Waktu habis';
                }
            }, 1000);
        });

        resetMemory();
    }

    const simonBoard = get('simonGame');
    if (simonBoard) {
        const tiles = [...simonBoard.querySelectorAll('[data-color]')];
        const scoreOutput = get('simonScore');
        const message = get('simonMessage');
        const startButton = get('simonStart');
        let sequence = [];
        let playerIndex = 0;
        let level = 0;
        let state = 'idle';
        let turn = 0;

        const flash = async (tile, token) => {
            tile.classList.add('active');
            await wait(320);
            tile.classList.remove('active');
            return token === turn;
        };

        const showSequence = async (token) => {
            state = 'showing';
            message.textContent = 'Perhatikan urutannya...';
            await wait(450);
            for (const color of sequence) {
                if (token !== turn) return;
                const tile = tiles.find((item) => item.dataset.color === color);
                if (tile && !(await flash(tile, token))) return;
                await wait(180);
            }
            if (token === turn) {
                state = 'input';
                playerIndex = 0;
                message.textContent = 'Giliranmu mengulang urutan.';
            }
        };

        startButton.addEventListener('click', () => {
            turn += 1;
            sequence = [];
            level = 0;
            scoreOutput.textContent = '0';
            state = 'input';
            startButton.textContent = 'Ulangi';
            const color = tiles[Math.floor(Math.random() * tiles.length)].dataset.color;
            sequence.push(color);
            showSequence(turn);
        });

        tiles.forEach((tile) => tile.addEventListener('click', async () => {
            if (state !== 'input') return;
            const token = turn;
            state = 'player';
            await flash(tile, token);
            if (token !== turn || state !== 'player') return;
            state = 'input';
            if (tile.dataset.color !== sequence[playerIndex]) {
                state = 'idle';
                turn += 1;
                message.textContent = `Urutan keliru. Level tercapai: ${level}.`;
                return;
            }
            playerIndex += 1;
            if (playerIndex === sequence.length) {
                level += 1;
                scoreOutput.textContent = String(level);
                state = 'showing';
                window.setTimeout(() => {
                    if (state !== 'showing') return;
                    sequence.push(tiles[Math.floor(Math.random() * tiles.length)].dataset.color);
                    showSequence(turn);
                }, 550);
            }
        }));
    }

    const reactionBoard = get('reactionGame');
    if (reactionBoard) {
        const message = get('reactionMessage');
        const scoreOutput = get('reactionScore');
        const startButton = get('reactionStart');
        let state = 'idle';
        let timeout = null;
        let resetTimeout = null;
        let startedAt = 0;
        let best = null;

        startButton.addEventListener('click', () => {
            if (state === 'waiting' || state === 'ready') return;
            window.clearTimeout(resetTimeout);
            state = 'waiting';
            reactionBoard.classList.remove('reaction-ready');
            reactionBoard.classList.add('reaction-waiting');
            message.textContent = 'Tunggu sampai area berubah...';
            timeout = window.setTimeout(() => {
                state = 'ready';
                startedAt = performance.now();
                reactionBoard.classList.remove('reaction-waiting');
                reactionBoard.classList.add('reaction-ready');
                message.textContent = 'Klik sekarang!';
            }, 1200 + Math.random() * 2500);
        });

        reactionBoard.addEventListener('click', () => {
            if (state === 'waiting') {
                window.clearTimeout(timeout);
                state = 'idle';
                reactionBoard.classList.remove('reaction-waiting');
                message.textContent = 'Terlalu cepat! Tekan Mulai untuk coba lagi.';
                return;
            }
            if (state !== 'ready') return;
            const elapsed = Math.round(performance.now() - startedAt);
            state = 'idle';
            reactionBoard.classList.remove('reaction-ready');
            message.textContent = `Reaksi: ${elapsed} ms`;
            if (best === null || elapsed < best) {
                best = elapsed;
                scoreOutput.textContent = `${best} ms`;
            }
            resetTimeout = window.setTimeout(() => {
                if (state === 'idle') message.textContent = 'Tekan Mulai untuk coba lagi.';
            }, 1600);
        });
    }
})();
