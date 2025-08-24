document.addEventListener('DOMContentLoaded', function() {
    // Initialize Lucide icons
    lucide.createIcons();

    // ============================
    // TAB FUNCTIONALITY
    // ============================
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabName = button.dataset.tab;
            
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            tabContents.forEach(content => {
                content.classList.remove('active');
                content.classList.add('hidden');
            });
            
            button.classList.add('active', 'border-blue-500', 'text-blue-600');
            button.classList.remove('border-transparent', 'text-gray-500');
            
            const targetTab = document.getElementById(tabName + '-tab');
            if (targetTab) {
                targetTab.classList.add('active');
                targetTab.classList.remove('hidden');
            }
        });
    });
    

    // ============================
    // MODAL FUNCTIONALITY
    // ============================
    const modals = ['user-modal', 'program-modal', 'schedule-modal', 'enrollment-modal', 'gallery-modal'];

    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        // All close buttons for a modal might have a shared class or specific IDs
        const closeButtons = modal.querySelectorAll('.close-modal, #close-' + modalId + ', #close-' + modalId + '-footer');

        const closeModal = () => {
            modal.classList.add('hidden');
            const formType = modalId.replace('-modal', '');
            resetForm(formType);
        };

        closeButtons.forEach(btn => {
            btn.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    });

    // Helper function for handling fetch responses
    async function handleResponse(response) {
        const contentType = response.headers.get('Content-Type');
        if (!response.ok) {
            const errorText = await response.text();
            try {
                // Try to parse as JSON for validation errors
                const errorJson = JSON.parse(errorText);
                return errorJson;
            } catch (e) {
                // Otherwise, return as plain text
                throw new Error(errorText || `HTTP error! status: ${response.status}`);
            }
        }
        if (contentType && contentType.includes('application/json')) {
            return await response.json();
        }
        return {
            success: true,
            message: 'Operasi berhasil',
        };
    }

    // ============================
    // USER CRUD OPERATIONS
    // ============================
    const addUserBtn = document.getElementById('add-user-btn');
    if (addUserBtn) {
        addUserBtn.addEventListener('click', () => {
            document.getElementById('user-modal-title').textContent = 'Tambah Pengguna';
            resetForm('user');
            document.getElementById('user-modal').classList.remove('hidden');
        });
    }

    const userForm = document.getElementById('user-form');
    if (userForm) {
        userForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const userId = document.getElementById('user-id').value;
            const isEdit = userId !== '';

            const nikInput = document.getElementById('user-nik');
            const cleanNik = nikInput.value.replace(/[^0-9]/g, '');

            if (cleanNik && cleanNik.length !== 16) {
                alert('NIK harus 16 digit angka atau kosongkan jika tidak ada.');
                nikInput.focus();
                return;
            }

            const data = {
                name: document.getElementById('user-name').value.trim(),
                email: document.getElementById('user-email').value.trim(),
                nik: cleanNik || null,
                role: document.getElementById('user-role').value
            };

            const password = document.getElementById('user-password').value;
            if (password) {
                data.password = password;
            }

            if (isEdit) {
                data._method = 'PUT';
            }

            try {
                const url = isEdit ? `/admin/users/${userId}` : '/admin/users';
                const response = await fetch(url, {
                    method: 'POST',
                    body: JSON.stringify(data),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const result = await handleResponse(response);

                if (response.ok && result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    let errorMessage = 'Terjadi kesalahan:\n';
                    if (result.errors) {
                        Object.values(result.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += `- ${error}\n`;
                            });
                        });
                    } else {
                        errorMessage = result.message || 'Gagal menyimpan data pengguna.';
                    }
                    alert(errorMessage);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    }

    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const userId = btn.dataset.id;
            try {
                const response = await fetch(`/admin/users/${userId}`);
                const result = await handleResponse(response);

                if (result.success) {
                    resetForm('user');
                    document.getElementById('user-modal-title').textContent = 'Edit Pengguna';
                    document.getElementById('user-id').value = result.data.id;
                    document.getElementById('user-name').value = result.data.name;
                    document.getElementById('user-email').value = result.data.email;
                    document.getElementById('user-nik').value = result.data.nik || '';
                    document.getElementById('user-role').value = result.data.role;
                    document.getElementById('user-password').value = '';
                    document.getElementById('user-modal').classList.remove('hidden');
                } else {
                    alert(result.message || 'Gagal mengambil data pengguna.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    });

    document.querySelectorAll('.delete-user-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) {
                const userId = btn.dataset.id;
                try {
                    const response = await fetch(`/admin/users/${userId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const result = await handleResponse(response);
                    if (result.success) {
                        alert(result.message);
                        window.location.reload();
                    } else {
                        alert(result.message || 'Gagal menghapus pengguna.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }
        });
    });


    // ============================
    // PROGRAM CRUD OPERATIONS
    // ============================
    const addProgramBtn = document.getElementById('add-program-btn');
    if (addProgramBtn) {
        addProgramBtn.addEventListener('click', () => {
            document.getElementById('program-modal-title').textContent = 'Tambah Program';
            resetForm('program');
            document.getElementById('program-modal').classList.remove('hidden');
        });
    }

    const programForm = document.getElementById('program-form');
    if (programForm) {
        programForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const programId = document.getElementById('program-id').value;
            const isEdit = programId !== '';

            const data = {
                name: document.getElementById('program-name').value,
                description: document.getElementById('program-description').value,
                duration_months: document.getElementById('program-duration').value,
                level: document.getElementById('program-level').value,
                max_participants: document.getElementById('program-max-participants').value,
                price: document.getElementById('program-price').value || 0
            };

            if (isEdit) {
                data._method = 'PUT';
            }

            try {
                const url = isEdit ? `/admin/programs/${programId}` : '/admin/programs';
                const response = await fetch(url, {
                    method: 'POST',
                    body: JSON.stringify(data),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const result = await handleResponse(response);

                if (response.ok && result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    let errorMessage = 'Terjadi kesalahan:\n';
                    if (result.errors) {
                        Object.values(result.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += `- ${error}\n`;
                            });
                        });
                    } else {
                        errorMessage = result.message || 'Gagal menyimpan program.';
                    }
                    alert(errorMessage);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    }

    document.querySelectorAll('.edit-program-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const programId = btn.dataset.id;
            try {
                const response = await fetch(`/admin/programs/${programId}`);
                const result = await handleResponse(response);
                if (result.success) {
                    resetForm('program');
                    document.getElementById('program-modal-title').textContent = 'Edit Program';
                    document.getElementById('program-id').value = result.data.id;
                    document.getElementById('program-name').value = result.data.name || '';
                    document.getElementById('program-description').value = result.data.description || '';
                    document.getElementById('program-duration').value = result.data.duration_months || '';
                    document.getElementById('program-level').value = result.data.level || '';
                    document.getElementById('program-max-participants').value = result.data.max_participants || '';
                    document.getElementById('program-price').value = result.data.price || '';
                    document.getElementById('program-modal').classList.remove('hidden');
                } else {
                    alert(result.message || 'Gagal mengambil data program.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    });

    document.querySelectorAll('.delete-program-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin menghapus program ini?')) {
                const programId = btn.dataset.id;
                try {
                    const response = await fetch(`/admin/programs/${programId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const result = await handleResponse(response);
                    if (result.success) {
                        alert(result.message);
                        window.location.reload();
                    } else {
                        alert(result.message || 'Gagal menghapus program.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }
        });
    });


    // ============================
    // SCHEDULE CRUD OPERATIONS
    // ============================
    const addScheduleBtn = document.getElementById('add-schedule-btn');
    if (addScheduleBtn) {
        addScheduleBtn.addEventListener('click', () => {
            document.getElementById('schedule-modal-title').textContent = 'Tambah Jadwal';
            resetForm('schedule');
            document.getElementById('schedule-modal').classList.remove('hidden');
        });
    }

    const scheduleForm = document.getElementById('schedule-form');
    if (scheduleForm) {
        scheduleForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const scheduleId = document.getElementById('schedule-id').value;
            const isEdit = scheduleId !== '';

            const data = {
                title: document.getElementById('schedule-title').value,
                program_id: document.getElementById('schedule-program').value,
                instructor_id: document.getElementById('schedule-instructor').value || null,
                start_date: document.getElementById('schedule-start-date').value,
                end_date: document.getElementById('schedule-end-date').value,
                location: document.getElementById('schedule-location').value || null,
                max_participants: document.getElementById('schedule-max-participants').value || null
            };

            if (isEdit) {
                data._method = 'PUT';
            }

            try {
                const url = isEdit ? `/admin/schedules/${scheduleId}` : '/admin/schedules';
                const response = await fetch(url, {
                    method: 'POST',
                    body: JSON.stringify(data),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const result = await handleResponse(response);

                if (response.ok && result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    let errorMessage = 'Terjadi kesalahan:\n';
                    if (result.errors) {
                        Object.values(result.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += `- ${error}\n`;
                            });
                        });
                    } else {
                        errorMessage = result.message || 'Gagal menyimpan jadwal.';
                    }
                    alert(errorMessage);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    }

    document.querySelectorAll('.edit-schedule-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const scheduleId = btn.dataset.id;
            try {
                const response = await fetch(`/admin/schedules/${scheduleId}`);
                const result = await handleResponse(response);
                if (result.success) {
                    resetForm('schedule');
                    document.getElementById('schedule-modal-title').textContent = 'Edit Jadwal';
                    document.getElementById('schedule-id').value = result.data.id;
                    document.getElementById('schedule-title').value = result.data.title || '';
                    document.getElementById('schedule-program').value = result.data.program_id || '';
                    document.getElementById('schedule-instructor').value = result.data.instructor_id || '';
                    document.getElementById('schedule-start-date').value = result.data.start_date || '';
                    document.getElementById('schedule-end-date').value = result.data.end_date || '';
                    document.getElementById('schedule-location').value = result.data.location || '';
                    document.getElementById('schedule-max-participants').value = result.data.max_participants || '';
                    document.getElementById('schedule-modal').classList.remove('hidden');
                } else {
                    alert(result.message || 'Gagal mengambil data jadwal.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    });

    document.querySelectorAll('.delete-schedule-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
                const scheduleId = btn.dataset.id;
                try {
                    const response = await fetch(`/admin/schedules/${scheduleId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const result = await handleResponse(response);
                    if (result.success) {
                        alert(result.message || 'Jadwal berhasil dihapus');
                        window.location.reload();
                    } else {
                        alert(result.message || 'Gagal menghapus jadwal.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }
        });
    });


    // ============================
    // ENROLLMENT OPERATIONS
    // ============================
    document.querySelectorAll('.edit-enrollment-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const enrollmentId = btn.dataset.id;
            const row = btn.closest('tr');
            const currentStatus = row.dataset.status || 'pending';

            resetForm('enrollment');
            document.getElementById('enrollment-modal-title').textContent = 'Edit Status Pendaftaran';
            document.getElementById('enrollment-id').value = enrollmentId;
            document.getElementById('enrollment-status').value = currentStatus;
            document.getElementById('enrollment-modal').classList.remove('hidden');
        });
    });

    const enrollmentForm = document.getElementById('enrollment-form');
    if (enrollmentForm) {
        enrollmentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const enrollmentId = document.getElementById('enrollment-id').value;
            const data = {
                status: document.getElementById('enrollment-status').value,
                notes: document.getElementById('enrollment-notes').value,
                _method: 'PUT'
            };

            try {
                const response = await fetch(`/admin/enrollments/${enrollmentId}`, {
                    method: 'POST',
                    body: JSON.stringify(data),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                const result = await handleResponse(response);
                if (result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    alert(result.message || 'Gagal mengupdate status pendaftaran.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    }

    document.querySelectorAll('.delete-enrollment-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')) {
                const enrollmentId = btn.dataset.id;
                try {
                    const response = await fetch(`/admin/enrollments/${enrollmentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const result = await handleResponse(response);
                    if (result.success) {
                        alert(result.message);
                        window.location.reload();
                    } else {
                        alert(result.message || 'Gagal menghapus pendaftaran.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }
        });
    });

    document.querySelectorAll('.force-approve-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin menyetujui pendaftaran ini tanpa pembayaran?')) {
                const enrollmentId = btn.dataset.id;
                try {
                    const data = {
                        status: 'diterima',
                        notes: 'Disetujui manual oleh admin',
                        _method: 'PUT'
                    };
                    const response = await fetch(`/admin/enrollments/${enrollmentId}`, {
                        method: 'POST',
                        body: JSON.stringify(data),
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const result = await handleResponse(response);
                    if (result.success) {
                        alert(result.message);
                        window.location.reload();
                    } else {
                        alert(result.message || 'Gagal menyetujui pendaftaran.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }
        });
    });

    // (admin.js)
// ... all other functions up to GALLERY CRUD ...

// ============================
// GALLERY CRUD OPERATIONS
// ============================
const galleryModal = document.getElementById('gallery-modal');
const galleryForm = document.getElementById('gallery-form');
const addGalleryBtn = document.getElementById('add-gallery-btn');
const galleryModalTitle = document.getElementById('gallery-modal-title');
const galleryIdField = document.getElementById('gallery-id');

// New: Tab and Panel elements
const urlTabBtn = document.getElementById('url-tab-btn');
const uploadTabBtn = document.getElementById('upload-tab-btn');
const urlInputPanel = document.getElementById('url-input-panel');
const uploadInputPanel = document.getElementById('upload-input-panel');
const imageUploadInput = document.getElementById('gallery-image-upload');
const imagePreviewContainer = document.getElementById('image-preview-container');
const imagePreview = document.getElementById('image-preview');

// New: Tab switching logic
function switchImageSourceTab(tab) {
    if (tab === 'url') {
        urlTabBtn.classList.add('active', 'border-blue-500', 'text-blue-600');
        uploadTabBtn.classList.remove('active', 'border-blue-500', 'text-blue-600');
        urlInputPanel.classList.remove('hidden');
        uploadInputPanel.classList.add('hidden');
        imageUploadInput.value = ''; // Clear file input
        imagePreviewContainer.classList.add('hidden');
    } else { // 'upload'
        uploadTabBtn.classList.add('active', 'border-blue-500', 'text-blue-600');
        urlTabBtn.classList.remove('active', 'border-blue-500', 'text-blue-600');
        uploadInputPanel.classList.remove('hidden');
        urlInputPanel.classList.add('hidden');
        document.getElementById('gallery-image-url').value = ''; // Clear URL input
    }
}

if (urlTabBtn && uploadTabBtn) {
    urlTabBtn.addEventListener('click', () => switchImageSourceTab('url'));
    uploadTabBtn.addEventListener('click', () => switchImageSourceTab('upload'));
}

// New: Image preview logic
if (imageUploadInput) {
    imageUploadInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreviewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
}

function openGalleryModal(gallery = null) {
    resetForm('gallery');
    switchImageSourceTab('url'); // Default to URL tab

    if (gallery) {
        // Edit Mode
        galleryModalTitle.textContent = 'Edit Gambar Galeri';
        galleryIdField.value = gallery.id;
        document.getElementById('gallery-title').value = gallery.title || '';
        document.getElementById('gallery-description').value = gallery.description || '';
        document.getElementById('gallery-image-url').value = gallery.image_url || '';
        document.getElementById('gallery-category').value = gallery.category || '';
        document.getElementById('gallery-is-active').checked = gallery.is_active;
    } else {
        // Add Mode
        galleryModalTitle.textContent = 'Tambah Gambar Galeri';
        document.getElementById('gallery-is-active').checked = true; // Default to active
    }
    galleryModal.classList.remove('hidden');
}

if (addGalleryBtn) {
    addGalleryBtn.addEventListener('click', () => openGalleryModal());
}

if (galleryForm) {
    galleryForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const galleryId = galleryIdField.value;
        const isEdit = galleryId !== '';
        
        // Use FormData to handle file uploads
        const formData = new FormData();
        formData.append('title', document.getElementById('gallery-title').value.trim());
        formData.append('description', document.getElementById('gallery-description').value.trim());
        formData.append('category', document.getElementById('gallery-category').value);
        formData.append('is_active', document.getElementById('gallery-is-active').checked ? 1 : 0);

        const imageFile = imageUploadInput.files[0];
        const imageUrl = document.getElementById('gallery-image-url').value.trim();

        if (imageFile) {
            formData.append('image_upload', imageFile);
        } else {
            formData.append('image_url', imageUrl);
        }

        // Validate that at least one image source is provided
        if (!imageFile && !imageUrl) {
            alert('Silakan unggah gambar atau masukkan URL gambar.');
            return;
        }

        if (isEdit) {
            formData.append('_method', 'POST'); // Use POST to spoof PUT/PATCH for file uploads
        }

        try {
            // On edit, the URL includes the ID. The method is POST, but the _method field handles the update.
            const url = isEdit ? `/admin/gallery/${galleryId}` : '/admin/gallery';
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    // 'Content-Type' is NOT set for FormData, browser does it.
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await handleResponse(response);

            if (response.ok && result.success) {
                alert(result.message || 'Data galeri berhasil disimpan!');
                window.location.reload();
            } else {
                let errorMessage = 'Terjadi kesalahan:\n';
                if (result.errors) {
                    Object.values(result.errors).forEach(errors => {
                        errors.forEach(error => {
                            errorMessage += `- ${error}\n`;
                        });
                    });
                } else {
                    errorMessage = result.message || 'Gagal menyimpan data galeri.';
                }
                alert(errorMessage);
            }
        } catch (error) {
            console.error('Error submitting gallery form:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    });
}


document.querySelectorAll('.edit-gallery-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        try {
            const response = await fetch(`/admin/gallery/${id}`);
            const result = await handleResponse(response);
            // This needs to be changed to handle the JSON response from the show method
            if (result.id) { // Assuming a successful response returns the gallery object directly
                openGalleryModal(result);
            } else {
                alert('Gagal mengambil data galeri.');
            }
        } catch (error) {
            console.error('Error fetching gallery data:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    });
});

document.querySelectorAll('.delete-gallery-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
            const id = btn.dataset.id;
            try {
                const response = await fetch(`/admin/gallery/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                const result = await handleResponse(response);
                if (result.success) {
                    alert(result.message || 'Gambar berhasil dihapus.');
                    window.location.reload();
                } else {
                    alert(result.message || 'Gagal menghapus gambar.');
                }
            } catch (error) {
                console.error('Error deleting gallery item:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        }
    });
});

// ... UTILITY FUNCTIONS ...

    // ============================
    // UTILITY FUNCTIONS
    // ============================
    const enrollmentFilter = document.getElementById('enrollment-filter');
    if (enrollmentFilter) {
        enrollmentFilter.addEventListener('change', function() {
            const filterValue = this.value;
            document.querySelectorAll('.enrollment-row').forEach(row => {
                row.style.display = (filterValue === '' || row.dataset.status === filterValue) ? '' : 'none';
            });
        });
    }

    const galleryCategoryFilter = document.getElementById('gallery-category-filter');
    if (galleryCategoryFilter) {
        galleryCategoryFilter.addEventListener('change', function() {
            const filterValue = this.value;
            document.querySelectorAll('.gallery-row').forEach(row => {
                row.style.display = (filterValue === '' || row.dataset.category === filterValue) ? '' : 'none';
            });
        });
    }

    const refreshBtn = document.getElementById('refresh-enrollments');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => window.location.reload());
    }


    // Reset form helper
    function resetForm(type) {
        const form = document.getElementById(`${type}-form`);
        if (form) {
            form.reset();
            const idField = document.getElementById(`${type}-id`);
            if (idField) {
                idField.value = '';
            }
            if (type === 'user') {
                const nikError = document.querySelector('#nik-error');
                if (nikError) nikError.remove();
            }
        }
    }
});