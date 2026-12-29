(() => {
    const labels = {
        education: 'Pendidikan',
        skills: 'Keahlian',
        experiences: 'Pengalaman',
        achievements: 'Prestasi',
    };
    const tabs = [...document.querySelectorAll('[data-content-tab]')];
    const panels = [...document.querySelectorAll('[data-content-panel]')];
    const activeTabInput = document.querySelector('[data-active-content-tab]');

    const activateTab = (name, moveFocus = false) => {
        const selectedTab = tabs.find((tab) => tab.dataset.contentTab === name);
        if (!selectedTab) {
            return;
        }

        tabs.forEach((tab) => {
            const active = tab === selectedTab;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            tab.classList.toggle('is-active', active);
        });
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.contentPanel !== name;
        });
        if (activeTabInput) {
            activeTabInput.value = name;
        }
        if (moveFocus) {
            selectedTab.focus();
        }
    };

    if (activeTabInput) {
        activateTab(activeTabInput.value);
    }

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

        const tab = event.target.closest('[data-content-tab]');
        if (tab) {
            activateTab(tab.dataset.contentTab);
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

    document.addEventListener('keydown', (event) => {
        if (!(event.target instanceof Element) || !event.target.matches('[data-content-tab]')) {
            return;
        }

        const currentIndex = tabs.indexOf(event.target);
        let nextIndex;
        if (event.key === 'ArrowRight') {
            nextIndex = (currentIndex + 1) % tabs.length;
        } else if (event.key === 'ArrowLeft') {
            nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            nextIndex = 0;
        } else if (event.key === 'End') {
            nextIndex = tabs.length - 1;
        } else {
            return;
        }

        event.preventDefault();
        activateTab(tabs[nextIndex].dataset.contentTab, true);
    });
})();
