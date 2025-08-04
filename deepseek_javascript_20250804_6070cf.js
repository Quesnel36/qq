// Configuration globale
const API_BASE_URL = window.location.origin + '/trading_journal/api';

// Fonctions d'initialisation
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('login-page')) {
        setupAuthPages();
    }
    
    if (document.getElementById('app-container')) {
        setupAppFunctionality();
    }
});

function setupAuthPages() {
    // Fonctions pour les pages d'authentification
    document.getElementById('show-register')?.addEventListener('click', showRegister);
    document.getElementById('show-login')?.addEventListener('click', showLogin);
    document.getElementById('login-form')?.addEventListener('submit', handleLogin);
    document.getElementById('register-form')?.addEventListener('submit', handleRegister);
    setupPasswordToggles();
}

function setupAppFunctionality() {
    // Fonctions pour l'application principale
    setupNavigation();
    document.querySelector('.btn-logout')?.addEventListener('click', handleLogout);
    
    if (document.getElementById('trade-form')) {
        setupTradeForm();
    }
    
    if (document.getElementById('trade-history')) {
        loadTrades();
    }
    
    if (document.getElementById('dashboard')) {
        updateDashboardInsights();
        initCharts();
    }
}

// [Ajouter ici toutes les autres fonctions JavaScript du fichier original]