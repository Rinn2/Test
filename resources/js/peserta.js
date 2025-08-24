// resources/js/peserta.js

document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    // Fungsi untuk menampilkan tab aktif
    function showTab(tabId) {
        tabContents.forEach(content => {
            if (content.id === tabId + '-tab') {
                content.style.display = 'block';
            } else {
                content.style.display = 'none';
            }
        });

        tabs.forEach(tab => {
            if (tab.dataset.tab === tabId) {
                tab.classList.add('active');
            } else {
                tab.classList.remove('active');
            }
        });
    }

    // Event listener untuk setiap tombol tab
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabId = tab.dataset.tab;
            showTab(tabId);
        });
    });

    // Tampilkan tab pertama secara default
    showTab('my-programs');
});

// Anda juga perlu CSS untuk style 'active' pada tab
// Tambahkan ini di file CSS Anda (misal: resources/css/app.css)
/*
.tab-button.active {
  color: #2563eb; // blue-600
  border-color: #2563eb; // blue-600
}
.tab-button:not(.active) {
  color: #6b7280; // gray-500
  border-color: transparent;
}
.tab-button:not(.active):hover {
    color: #4b5563; // gray-600
    border-color: #d1d5db; // gray-300
}
*/