(() => {
    const documentElement = document.getElementById('cvDocument');
    const status = document.getElementById('cvExportStatus');
    const buttons = [...document.querySelectorAll('[data-cv-export]')];
    const pageWidth = 2480;
    const pageHeight = 3508;

    if (!documentElement || !status || buttons.length === 0) {
        return;
    }

    const filename = () => {
        const name = document.querySelector('.cv-sidebar h1')?.textContent?.trim() || 'neoverse';
        const safeName = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        return `cv-${safeName || 'neoverse'}`;
    };

    const createA4Canvas = async () => {
        if (typeof window.html2canvas !== 'function') {
            throw new Error('Pustaka pembuat gambar belum tersedia. Periksa koneksi internet lalu coba lagi.');
        }

        const stage = document.createElement('div');
        stage.className = 'cv-export-stage';
        stage.setAttribute('aria-hidden', 'true');
        const clone = documentElement.cloneNode(true);
        clone.removeAttribute('id');
        stage.appendChild(clone);
        document.body.appendChild(stage);

        try {
            if (document.fonts?.ready) {
                await document.fonts.ready;
            }

            await Promise.all([...clone.querySelectorAll('img')].map((image) => {
                if (typeof image.decode === 'function') {
                    return image.decode();
                }

                if (image.complete && image.naturalWidth > 0) {
                    return Promise.resolve();
                }

                return new Promise((resolve, reject) => {
                    image.addEventListener('load', resolve, { once: true });
                    image.addEventListener('error', () => reject(new Error('Foto CV gagal dimuat.')), { once: true });
                });
            }));

            await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
            const sourceCanvas = await window.html2canvas(clone, {
                backgroundColor: '#ffffff',
                scale: 2,
                useCORS: true,
                allowTaint: false,
                windowWidth: 794,
                windowHeight: Math.max(window.innerHeight, clone.scrollHeight),
                scrollX: 0,
                scrollY: 0,
            });

            if (sourceCanvas.width === 0 || sourceCanvas.height === 0) {
                throw new Error('Konten CV kosong sehingga tidak dapat diekspor.');
            }

            const page = document.createElement('canvas');
            page.width = pageWidth;
            page.height = pageHeight;
            const context = page.getContext('2d');
            if (!context) {
                throw new Error('Browser tidak dapat membuat gambar A4.');
            }

            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, pageWidth, pageHeight);
            const scale = Math.min(pageWidth / sourceCanvas.width, pageHeight / sourceCanvas.height);
            const width = sourceCanvas.width * scale;
            const height = sourceCanvas.height * scale;
            context.drawImage(sourceCanvas, (pageWidth - width) / 2, (pageHeight - height) / 2, width, height);

            return page;
        } finally {
            stage.remove();
        }
    };

    const downloadImage = (canvas, format) => new Promise((resolve, reject) => {
        const mimeType = format === 'jpg' ? 'image/jpeg' : 'image/png';
        canvas.toBlob((blob) => {
            if (!blob) {
                reject(new Error('Browser gagal menghasilkan berkas gambar.'));
                return;
            }

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `${filename()}.${format}`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 30000);
            resolve();
        }, mimeType, format === 'jpg' ? 0.94 : undefined);
    });

    const downloadPdf = (canvas) => {
        const JsPdf = window.jspdf?.jsPDF;
        if (typeof JsPdf !== 'function') {
            throw new Error('Pustaka PDF belum tersedia. Periksa koneksi internet lalu coba lagi.');
        }

        const pdf = new JsPdf({ orientation: 'portrait', unit: 'mm', format: 'a4', compress: true });
        pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, 210, 297);
        pdf.save(`${filename()}.pdf`);
    };

    buttons.forEach((button) => {
        button.addEventListener('click', async () => {
            const format = button.dataset.cvExport;
            if (!['png', 'jpg', 'pdf'].includes(format)) {
                return;
            }

            buttons.forEach((item) => { item.disabled = true; });
            status.textContent = 'Menyiapkan CV satu halaman ukuran A4...';
            documentElement.setAttribute('aria-busy', 'true');

            try {
                const canvas = await createA4Canvas();
                if (format === 'pdf') {
                    downloadPdf(canvas);
                } else {
                    await downloadImage(canvas, format);
                }
                status.textContent = `CV A4 berhasil diunduh sebagai ${format.toUpperCase()}.`;
            } catch (error) {
                console.error('CV export failed:', error);
                status.textContent = error instanceof Error ? error.message : 'Ekspor CV gagal. Silakan coba lagi.';
            } finally {
                documentElement.removeAttribute('aria-busy');
                buttons.forEach((item) => { item.disabled = false; });
            }
        });
    });
})();
