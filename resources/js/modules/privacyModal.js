export function initPrivacyModal() {
    // Elementos do modal
    const modalPrivacy = document.getElementById('privacyModal');
    const privacyModalInitial = document.getElementById('privacyModalInitial');
    const privacyModalOptions = document.getElementById('privacyModalOptions');

    //Botões
    const acceptAllButton = document.getElementById('acceptAllButton');
    const rejectOptionalButton = document.getElementById('rejectOptionalButton');
    const openOptionsButton = document.getElementById('openOptionsButton');
    const saveOptionsButton = document.getElementById('saveOptionsButton');
    const openPrivacyModalButton = document.getElementById('openPrivacyModalButton');

    //Checkbox
    const analyticsCheckbox = document.getElementById('analyticsCheckbox');
    const marketingCheckbox = document.getElementById('marketingCheckbox');

    // Validação dos elementos
    if (!modalPrivacy ||
        !privacyModalInitial ||
        !privacyModalOptions ||
        !acceptAllButton ||
        !rejectOptionalButton ||
        !openOptionsButton ||
        !saveOptionsButton ||
        !analyticsCheckbox ||
        !marketingCheckbox) return;

    // Controle de carregamento dos scripts
    let analyticsLoaded = false;
    let marketingLoaded = false;

    // Recuperar preferências salvas
    const savedPreferences = localStorage.getItem('cookiePreferences');
    let cookiePreferences;
    let hasSavedPreferences = false;

    try {
        cookiePreferences = savedPreferences ? JSON.parse(savedPreferences) : null;

        if (
            cookiePreferences &&
            cookiePreferences.necessary === true &&
            typeof cookiePreferences.analytics === 'boolean' &&
            typeof cookiePreferences.marketing === 'boolean'
        ) {
            hasSavedPreferences = true;
        } else {
            cookiePreferences = null;
        }
    } catch (error) {
        cookiePreferences = null;
    }

    cookiePreferences ??= {
        necessary: true,
        analytics: false,
        marketing: false
    };

    // Funções auxiliares

    //Fechar o modal
    function closePrivacyModal() {
        modalPrivacy.classList.add('hidden');
        modalPrivacy.classList.remove('flex');
    }

    // Salvar preferências
    function saveCookiePreferences() {
        localStorage.setItem('cookiePreferences', JSON.stringify(cookiePreferences));
    }

    // Carregar scripts de Analytics (GA4)
    function loadAnalytics() {
        if (analyticsLoaded) return;

        analyticsLoaded = true;

        window.dataLayer = window.dataLayer || [];

        function gtag() {
            window.dataLayer.push(arguments);
        }

        window.gtag = gtag;

        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXxx');

        const script = document.createElement('script');

        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXxx';

        document.head.appendChild(script);
    }

    // Carregar scripts de Marketing (Meta Pixel)
    function loadMarketing() {
        if (marketingLoaded) return;

        marketingLoaded = true;

        // Inicialização do Meta Pixel
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };

            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = true;
            n.version = '2.0';
            n.queue = [];

            t = b.createElement(e);
            t.async = true;
            t.src = v;

            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s);
        }(
            window,
            document,
            'script',
            'https://connect.facebook.net/en_US/fbevents.js'
        );

        fbq('init', 'XXXXXXXXXXXXXXXX'); // Substituir pelo ID do Pixel
        fbq('track', 'PageView');
    }

    // Aplicar preferências
    function applyCookiePreferences() {
        if (cookiePreferences.analytics) {
            loadAnalytics();
        }

        if (cookiePreferences.marketing) {
            loadMarketing();
        }
    }

    // Eventos

    // Reabrir modal de cookies
    openPrivacyModalButton?.addEventListener('click', () => {
        modalPrivacy.classList.remove('hidden');
        modalPrivacy.classList.add('flex');

        privacyModalInitial.classList.remove('hidden');
        privacyModalOptions.classList.add('hidden');

        analyticsCheckbox.checked = cookiePreferences.analytics;
        marketingCheckbox.checked = cookiePreferences.marketing;
    });

    // Abrir opções de cookies
    openOptionsButton.addEventListener('click', () => {
        privacyModalInitial.classList.add('hidden');
        privacyModalOptions.classList.remove('hidden');
        privacyModalOptions.classList.add('flex');

        analyticsCheckbox.checked = cookiePreferences.analytics;
        marketingCheckbox.checked = cookiePreferences.marketing;
    });

    // Aceitar todos os cookies
    acceptAllButton.addEventListener('click', () => {
        cookiePreferences.necessary = true;
        cookiePreferences.analytics = true;
        cookiePreferences.marketing = true;

        saveCookiePreferences();
        applyCookiePreferences();
        closePrivacyModal();
    });

    // Rejeitar cookies opcionais
    rejectOptionalButton.addEventListener('click', () => {
        cookiePreferences.necessary = true;
        cookiePreferences.analytics = false;
        cookiePreferences.marketing = false;

        saveCookiePreferences();
        applyCookiePreferences();
        closePrivacyModal();
    });

    // Salvar preferências personalizadas
    saveOptionsButton.addEventListener('click', () => {
        cookiePreferences.necessary = true;
        cookiePreferences.analytics = analyticsCheckbox.checked;
        cookiePreferences.marketing = marketingCheckbox.checked;

        saveCookiePreferences();
        applyCookiePreferences();
        closePrivacyModal();
    });

    // Inicialização do modal
    if (!hasSavedPreferences) {
        modalPrivacy.classList.remove('hidden');
        modalPrivacy.classList.add('flex');
    } else {
        applyCookiePreferences();
    }
}
