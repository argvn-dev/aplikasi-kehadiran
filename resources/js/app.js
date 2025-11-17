import '../css/app.css';
import '../css/datatables.custom.css';
import './custom.js';
import './bootstrap';
import { createDataTable } from './modules/datatable';
import createCrudModalManager from './modules/modal-crud-manager';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.createDataTable = createDataTable;
window.createCrudModalManager = createCrudModalManager;

Alpine.start();

// Theme toggle functionality
const themeToggle = document.getElementById('themeToggle');
const html = document.documentElement;

if (themeToggle) { // Check if element exists
    themeToggle.addEventListener('click', () => {
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
}


// Profile dropdown functionality
const profileDropdownToggle = document.getElementById('profileDropdownToggle');
const profileDropdown = document.getElementById('profileDropdown');
if (profileDropdownToggle && profileDropdown) { // Check if elements exist
    let isProfileDropdownOpen = false;

    profileDropdownToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleProfileDropdown();
    });

    function toggleProfileDropdown() {
        isProfileDropdownOpen = !isProfileDropdownOpen;

        if (isProfileDropdownOpen) {
            profileDropdown.classList.remove('opacity-0', 'invisible', 'scale-95');
            profileDropdown.classList.add('opacity-100', 'visible', 'scale-100');
        } else {
            profileDropdown.classList.add('opacity-0', 'invisible', 'scale-95');
            profileDropdown.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (isProfileDropdownOpen && !profileDropdown.contains(e.target) && !profileDropdownToggle.contains(e
            .target)) {
            toggleProfileDropdown();
        }
    });
}


// Mobile menu functionality
const openSidebar = document.getElementById('openSidebar');
const closeSidebar = document.getElementById('closeSidebar');
const sidebar = document.getElementById('sidebar');
const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');

if (openSidebar && closeSidebar && sidebar && mobileMenuOverlay) { // Check if elements exist
    openSidebar.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        mobileMenuOverlay.classList.remove('hidden');
    });

    closeSidebar.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        mobileMenuOverlay.classList.add('hidden');
    });

    mobileMenuOverlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        mobileMenuOverlay.classList.add('hidden');
    });
}


// Charts initialization
window.addEventListener('load', () => {
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'Revenue',
                    data: [1200000, 1900000, 1500000, 2200000, 2800000, 2400000, 3100000],
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14, 165, 233, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return 'Rp' + (value / 1000000) + 'M';
                            }
                        }
                    }
                }
            }
        });
    }


    const bookingCtx = document.getElementById('bookingChart');
    if (bookingCtx) {
        new Chart(bookingCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Confirmed', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }
});