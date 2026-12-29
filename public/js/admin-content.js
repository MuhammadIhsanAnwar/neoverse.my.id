(() => {
    const labels = {
        education: 'Pendidikan',
        skills: 'Keahlian',
        experiences: 'Pengalaman',
        achievements: 'Prestasi',
    };

    const refreshLabels = (list) => {
        const label = labels[list.dataset.entryList];
        list.querySelectorAll('.admin-entry-card').forEach((entry, index) => {
            const title = entry.querySelector('[data-entry-title]');
            if (title) {
                title.textContent = `${label} ${index + 1}`;
            }
        });
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const addButton = event.target.closest('[data-add-entry]');
        if (addButton) {
            const type = addButton.dataset.addEntry;
            const list = [...document.querySelectorAll('[data-entry-list]')]
                .find((entryList) => entryList.dataset.entryList === type);
            const template = [...document.querySelectorAll('[data-entry-template]')]
                .find((entryTemplate) => entryTemplate.dataset.entryTemplate === type);

            if (!list || !(template instanceof HTMLTemplateElement)) {
                console.error(`Template input "${type}" tidak ditemukan.`);
                return;
            }

            const existingIndices = [...list.querySelectorAll('[name]')]
                .map((field) => field.name.match(/\[(\d+)\]/))
                .filter(Boolean)
                .map((match) => Number(match[1]));
            const nextIndex = Math.max(-1, ...existingIndices) + 1;
            const entry = template.content.cloneNode(true);

            entry.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/__INDEX__/g, String(nextIndex));
            });
            list.append(entry);
            refreshLabels(list);
            list.lastElementChild?.querySelector('input, textarea')?.focus();
            return;
        }

        const removeButton = event.target.closest('[data-remove-entry]');
        if (removeButton) {
            const entry = removeButton.closest('.admin-entry-card');
            const list = entry?.parentElement;
            entry?.remove();
            if (list instanceof HTMLElement && list.matches('[data-entry-list]')) {
                refreshLabels(list);
            }
        }
    });
})();
