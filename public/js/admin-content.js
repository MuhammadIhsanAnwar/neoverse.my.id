(() => {
    const labels = {
        education: 'Pendidikan',
        skills: 'Keahlian',
        experiences: 'Organisasi',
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

    const refreshRoleLabels = (list) => {
        list.querySelectorAll('[data-role-entry]').forEach((entry, index) => {
            const title = entry.querySelector('[data-role-title]');
            if (title) {
                title.textContent = `Peran / Kegiatan ${index + 1}`;
            }
        });
    };

    const refreshRoleOrder = (list, organizationIndex) => {
        [...list.children]
            .filter((entry) => entry.matches('[data-role-entry]'))
            .forEach((entry, roleIndex) => {
                entry.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(
                        /^experiences\[\d+\]\[roles\]\[\d+\]/,
                        `experiences[${organizationIndex}][roles][${roleIndex}]`,
                    );
                });
            });
        refreshRoleLabels(list);
    };

    const refreshEntryOrder = (list) => {
        const type = list.dataset.entryList;
        [...list.children]
            .filter((entry) => entry.matches('[data-sortable-entry]'))
            .forEach((entry, index) => {
                entry.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(
                        new RegExp(`^${type}\\[\\d+\\]`),
                        `${type}[${index}]`,
                    );
                });
                const roles = entry.querySelector('[data-role-list]');
                if (roles) {
                    refreshRoleOrder(roles, index);
                }
            });
        refreshLabels(list);
    };

    const refreshSortableList = (list) => {
        if (list.matches('[data-entry-list]')) {
            refreshEntryOrder(list);
        } else if (list.matches('[data-role-list]')) {
            const organization = list.closest('[data-sortable-entry]');
            const organizationIndex = Number(
                organization?.querySelector('[name^="experiences["]')?.name.match(/^experiences\[(\d+)\]/)?.[1],
            );
            refreshRoleOrder(list, Number.isFinite(organizationIndex) ? organizationIndex : 0);
        }
    };

    let activeDrag = null;
    const reorderActiveEntry = (clientY) => {
        const selector = activeDrag.entry.matches('[data-role-entry]')
            ? '[data-role-entry]'
            : '[data-sortable-entry]';
        const nextEntry = [...activeDrag.list.children]
            .filter((entry) => entry !== activeDrag.entry && entry.matches(selector))
            .find((entry) => {
                const bounds = entry.getBoundingClientRect();
                return clientY < bounds.top + bounds.height / 2;
            });

        if (nextEntry) {
            activeDrag.list.insertBefore(activeDrag.entry, nextEntry);
        } else {
            activeDrag.list.append(activeDrag.entry);
        }
    };

    const autoScrollWhileDragging = () => {
        if (!activeDrag) {
            return;
        }

        const edgeSize = Math.min(96, window.innerHeight * 0.18);
        const distanceFromEdge = activeDrag.clientY < edgeSize
            ? edgeSize - activeDrag.clientY
            : activeDrag.clientY > window.innerHeight - edgeSize
                ? activeDrag.clientY - (window.innerHeight - edgeSize)
                : 0;
        if (distanceFromEdge > 0) {
            const direction = activeDrag.clientY < edgeSize ? -1 : 1;
            const scrollAmount = Math.ceil(distanceFromEdge / edgeSize * 14);
            const previousScrollY = window.scrollY;
            window.scrollBy({ top: direction * scrollAmount, behavior: 'instant' });
            if (window.scrollY !== previousScrollY) {
                reorderActiveEntry(activeDrag.clientY);
            }
        }

        window.requestAnimationFrame(autoScrollWhileDragging);
    };

    document.addEventListener('pointerdown', (event) => {
        if (!(event.target instanceof Element) || event.button !== 0) {
            return;
        }

        const handle = event.target.closest('[data-drag-handle]');
        const entry = handle?.closest('[data-sortable-entry], [data-role-entry]');
        const list = entry?.parentElement;
        if (!handle || !entry || !list?.matches('[data-entry-list], [data-role-list]')) {
            return;
        }

        event.preventDefault();
        activeDrag = { entry, list, pointerId: event.pointerId, clientY: event.clientY };
        entry.classList.add('is-dragging');
        handle.setPointerCapture(event.pointerId);
        window.requestAnimationFrame(autoScrollWhileDragging);
    });

    document.addEventListener('pointermove', (event) => {
        if (!activeDrag || activeDrag.pointerId !== event.pointerId) {
            return;
        }

        event.preventDefault();
        activeDrag.clientY = event.clientY;
        reorderActiveEntry(event.clientY);
    });

    const finishDrag = (event) => {
        if (!activeDrag || activeDrag.pointerId !== event.pointerId) {
            return;
        }

        const { entry, list } = activeDrag;
        entry.classList.remove('is-dragging');
        activeDrag = null;
        refreshSortableList(list);
    };

    document.addEventListener('pointerup', finishDrag);
    document.addEventListener('pointercancel', finishDrag);

    document.addEventListener('keydown', (event) => {
        if (!(event.target instanceof Element) || !event.target.matches('[data-drag-handle]')) {
            return;
        }
        if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') {
            return;
        }

        const entry = event.target.closest('[data-sortable-entry], [data-role-entry]');
        const list = entry?.parentElement;
        if (!entry || !list?.matches('[data-entry-list], [data-role-list]')) {
            return;
        }

        event.preventDefault();
        const sibling = event.key === 'ArrowUp' ? entry.previousElementSibling : entry.nextElementSibling;
        if (!sibling || !sibling.matches('[data-sortable-entry], [data-role-entry]')) {
            return;
        }

        if (event.key === 'ArrowUp') {
            list.insertBefore(entry, sibling);
        } else {
            list.insertBefore(sibling, entry);
        }
        refreshSortableList(list);
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const tab = event.target.closest('[data-content-tab]');
        if (tab) {
            activateTab(tab.dataset.contentTab);
            return;
        }

        const addRoleButton = event.target.closest('[data-add-role]');
        if (addRoleButton) {
            const organization = addRoleButton.closest('.admin-organization-card');
            const list = organization?.querySelector('[data-role-list]');
            const template = organization?.querySelector('template[data-role-template]');

            if (!list || !(template instanceof HTMLTemplateElement)) {
                console.error('Template peran/kegiatan tidak ditemukan untuk organisasi ini.');
                return;
            }

            const existingIndices = [...list.querySelectorAll('[name]')]
                .map((field) => field.name.match(/\[roles\]\[(\d+)\]/))
                .filter(Boolean)
                .map((match) => Number(match[1]));
            const nextIndex = Math.max(-1, ...existingIndices) + 1;
            const role = template.content.cloneNode(true);

            role.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/__ROLE_INDEX__/g, String(nextIndex));
            });
            list.prepend(role);
            refreshSortableList(list);
            list.firstElementChild?.querySelector('input')?.focus();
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
            entry.querySelectorAll('template[data-role-template]').forEach((roleTemplate) => {
                roleTemplate.content.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(/__INDEX__/g, String(nextIndex));
                });
            });
            list.prepend(entry);
            refreshSortableList(list);
            list.firstElementChild?.querySelector('input, textarea')?.focus();
            return;
        }

        const removeRoleButton = event.target.closest('[data-remove-role]');
        if (removeRoleButton) {
            const role = removeRoleButton.closest('[data-role-entry]');
            const list = role?.parentElement;
            role?.remove();
            if (list instanceof HTMLElement && list.matches('[data-role-list]')) {
                refreshSortableList(list);
            }
            return;
        }

        const removeButton = event.target.closest('[data-remove-entry]');
        if (removeButton) {
            const entry = removeButton.closest('.admin-entry-card');
            const list = entry?.parentElement;
            entry?.remove();
            if (list instanceof HTMLElement && list.matches('[data-entry-list]')) {
                refreshSortableList(list);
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
