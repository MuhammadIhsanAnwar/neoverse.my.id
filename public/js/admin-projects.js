(() => {
    const dialog = document.getElementById('adminProjectDialog');
    const form = document.getElementById('adminProjectForm');

    if (!(dialog instanceof HTMLDialogElement) || !(form instanceof HTMLFormElement)) {
        console.error('Formulir proyek tidak ditemukan.');
        return;
    }

    const fields = {
        id: document.getElementById('projectId'),
        title: document.getElementById('projectTitle'),
        description: document.getElementById('projectDescription'),
        demoUrl: document.getElementById('projectDemoUrl'),
        githubUrl: document.getElementById('projectGithubUrl'),
        techStack: document.getElementById('projectTechStack'),
        sortOrder: document.getElementById('projectSortOrder'),
        featured: document.getElementById('projectFeatured'),
        image: document.getElementById('projectImage'),
    };
    const dialogTitle = document.getElementById('adminProjectDialogTitle');
    const submitButton = document.getElementById('projectSubmitButton');
    const imagePreview = document.getElementById('projectImagePreview');
    const currentImage = document.getElementById('projectCurrentImage');
    let lastTrigger = null;

    const openDialog = (trigger) => {
        lastTrigger = trigger;
        if (!dialog.open) {
            dialog.showModal();
        }
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const addButton = event.target.closest('[data-add-project]');
        if (addButton) {
            fields.id.value = '';
            fields.title.value = '';
            fields.description.value = '';
            fields.demoUrl.value = '';
            fields.githubUrl.value = '';
            fields.techStack.value = '';
            fields.sortOrder.value = form.dataset.createSortOrder;
            fields.featured.checked = false;
            fields.image.value = '';
            currentImage.removeAttribute('src');
            imagePreview.hidden = true;
            dialogTitle.textContent = 'Tambah Proyek';
            submitButton.textContent = 'Tambah Proyek';
            openDialog(addButton);
            fields.title.focus();
            return;
        }

        const editButton = event.target.closest('[data-edit-project]');
        if (editButton) {
            fields.id.value = editButton.dataset.projectId;
            fields.title.value = editButton.dataset.projectTitle;
            fields.description.value = editButton.dataset.projectDescription;
            fields.demoUrl.value = editButton.dataset.projectDemoUrl;
            fields.githubUrl.value = editButton.dataset.projectGithubUrl;
            fields.techStack.value = editButton.dataset.projectTechStack;
            fields.sortOrder.value = editButton.dataset.projectSortOrder;
            fields.featured.checked = editButton.dataset.projectFeatured === '1';
            fields.image.value = '';

            const imageUrl = editButton.dataset.projectImage;
            if (imageUrl) {
                currentImage.src = imageUrl;
                imagePreview.hidden = false;
            } else {
                currentImage.removeAttribute('src');
                imagePreview.hidden = true;
            }

            dialogTitle.textContent = 'Ubah Proyek';
            submitButton.textContent = 'Simpan perubahan';
            openDialog(editButton);
            fields.title.focus();
            return;
        }

        const closeButton = event.target.closest('[data-close-project]');
        if (closeButton && dialog.open) {
            dialog.close();
            return;
        }
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.addEventListener('close', () => lastTrigger?.focus());

    if (dialog.dataset.openOnLoad === 'true') {
        dialog.showModal();
    }
})();
