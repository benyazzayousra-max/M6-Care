<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M6 Care | Votre santé, notre priorité</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #126b83;
            --accent: #36b6a3;
            --bg: #ffffff;
            --surface: #ffffff;
            --hero: #f0f9fc;
            --text: #17394c;
            --muted: #63798a;
            --border: #e2edf1;
        }

        body.dark-mode {
            --primary: #38b6c9;
            --accent: #48d1b5;
            --bg: #101a27;
            --surface: #1b2939;
            --hero: #142536;
            --text: #edf4fc;
            --muted: #b6c5d5;
            --border: #35475a;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            transition: background .25s, color .25s;
        }

        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            color: var(--primary);
            font-size: 27px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span { color: var(--accent); }

        .nav-link { color: var(--text); font-weight: 600; }

        .hero {
            background: linear-gradient(120deg, var(--hero), var(--bg));
            padding: 75px 0;
        }

        .eyebrow {
            color: var(--accent);
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 800;
            line-height: 1.2;
            margin: 20px 0;
        }

        .hero h1 span { color: var(--primary); }

        .hero p, .service-card p { color: var(--muted); line-height: 1.8; }

        .btn-main {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            border: 0;
        }

        .btn-main:hover { opacity: .85; color: white; }

        .btn-outline-custom {
            display: inline-block;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 20px;
            text-decoration: none;
        }

        .hero-card, .service-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px;
            height: 100%;
        }

        .hero-card { text-align: center; padding: 40px 25px; }

        .cross { font-size: 100px; color: var(--accent); }

        .section { padding: 70px 0; }

        .section-title { text-align: center; margin-bottom: 40px; }

        .service-card { transition: transform .2s; }

        .service-card:hover { transform: translateY(-5px); }

        .service-icon { font-size: 35px; margin-bottom: 15px; }

        .service-card h3 { font-size: 21px; font-weight: 750; }

        .appointment-section { background: var(--hero); }

        .settings { display: flex; align-items: center; gap: 8px; }

        .settings button, .settings select {
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            border-radius: 8px;
            padding: 8px;
        }

        .notice {
            background: var(--hero);
            border-radius: 12px;
            padding: 16px;
            margin-top: 20px;
        }

        .emergency {
            border: 1px solid #d9534f;
            border-inline-start: 5px solid #d9534f;
            border-radius: 14px;
            padding: 24px;
        }

        footer {
            background: #12364a;
            color: white;
            padding: 28px 0;
        }

        footer a { color: #a8eee2; }

        [dir="rtl"] body { font-family: Tahoma, Arial, sans-serif; }

        [dir="rtl"] .eyebrow { letter-spacing: 0; }

        @media (max-width: 991px) {
            .settings { margin: 12px 0; }
            .navbar-nav { padding-top: 12px; }
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="brand" href="#home">M6 <span>Care</span></a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#home" data-i18n="home">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="#services" data-i18n="services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#doctors" data-i18n="doctors">Médecins</a></li>
                <li class="nav-item"><a class="nav-link" href="#orientation" data-i18n="orientation">Orientation</a></li>
                <li class="nav-item">
                    <a class="btn-main" href="{{ route('appointments.create') }}" data-i18n="book">
                        Prendre rendez-vous
                    </a>
                </li>
            </ul>

            <div class="settings ms-lg-3">
                <select id="languageSelect" aria-label="Language">
                    <option value="fr">🇫🇷 Français</option>
                    <option value="ar">🇲🇦 العربية</option>
                    <option value="en">🇬🇧 English</option>
                </select>
                <button id="themeToggle" type="button" aria-label="Dark mode">🌙</button>
            </div>
        </div>
    </div>
</nav>

<main>
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="eyebrow" data-i18n="eyebrow">VOTRE SANTÉ, NOTRE PRIORITÉ</div>
                    <h1>
                        <span data-i18n="line1">Les soins plus simples,</span><br>
                        <span data-i18n="line2">avec M6 Care.</span>
                    </h1>
                    <p data-i18n="intro">
                        Retrouvez les spécialités médicales, préparez vos rendez-vous
                        et accédez facilement aux informations pratiques de l'hôpital.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ route('appointments.create') }}" class="btn-main" data-i18n="heroBook">
                            Prendre rendez-vous →
                        </a>
                        <a href="#services" class="btn-outline-custom" data-i18n="explore">
                            Découvrir nos services
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-card">
                        <div class="cross">✚</div>
                        <h2 class="fw-bold">M6 Care</h2>
                        <p data-i18n="patientExperience">Une meilleure expérience patient</p>
                        <div class="notice">
                            <strong data-i18n="important">Information importante</strong>
                            <p class="mb-0 mt-2" data-i18n="official">
                                Consultez les informations officielles avant votre déplacement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="services">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow" data-i18n="ourServices">NOS SERVICES</div>
                <h2 class="fw-bold" data-i18n="help">Comment pouvons-nous vous aider ?</h2>
                <p class="text-secondary" data-i18n="subtitle">Les informations essentielles au même endroit.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">📅</div>
                        <h3 data-i18n="appointmentTitle">Rendez-vous</h3>
                        <p data-i18n="appointmentText">Envoyez une demande de rendez-vous médical.</p>
                        <a href="{{ route('appointments.create') }}" data-i18n="bookLink">Réserver →</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" id="doctors">
                    <div class="service-card">
                        <div class="service-icon">🩺</div>
                        <h3 data-i18n="doctorTitle">Médecins & spécialités</h3>
                        <p data-i18n="doctorText">Consultez les spécialités et les informations disponibles sur les médecins.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" id="orientation">
                    <div class="service-card">
                        <div class="service-icon">🧭</div>
                        <h3 data-i18n="orientationTitle">Plan & orientation</h3>
                        <p data-i18n="orientationText">Retrouvez les informations d'orientation dans l'établissement.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">👤</div>
                        <h3 data-i18n="patientTitle">Espace patient</h3>
                        <p data-i18n="patientText">Un espace pour suivre vos demandes et vos rendez-vous.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">📍</div>
                        <h3 data-i18n="infoTitle">Informations pratiques</h3>
                        <p data-i18n="infoText">Préparez votre visite grâce aux informations utiles.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">💬</div>
                        <h3 data-i18n="contactTitle">Contact & assistance</h3>
                        <p data-i18n="contactText">Consultez les informations de contact officielles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section appointment-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="fw-bold" data-i18n="visitTitle">Préparez votre visite</h2>
                    <p class="mb-0" data-i18n="visitText">
                        Envoyez une demande de rendez-vous depuis notre formulaire.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('appointments.create') }}" class="btn-main" data-i18n="visitButton">
                        Prendre rendez-vous →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="contact">
        <div class="container">
            <div class="emergency">
                <h3 class="fw-bold text-danger" data-i18n="emergencyTitle">Informations urgentes</h3>
                <p class="mb-0" data-i18n="emergencyText">
                    En cas d'urgence médicale, ne retardez pas votre prise en charge
                    pour utiliser cette application. Contactez les services d'urgence
                    locaux ou rendez-vous au service des urgences le plus proche.
                </p>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container d-flex flex-wrap justify-content-between gap-3">
        <strong>M6 Care</strong>
        <span data-i18n="footer">Prototype de démonstration — Projet indépendant</span>
        <a href="#home" data-i18n="top">Retour en haut ↑</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const translations = {
    fr: {
        home:"Accueil", services:"Services", doctors:"Médecins", orientation:"Orientation",
        book:"Prendre rendez-vous", eyebrow:"VOTRE SANTÉ, NOTRE PRIORITÉ",
        line1:"Les soins plus simples,", line2:"avec M6 Care.",
        intro:"Retrouvez les spécialités médicales, préparez vos rendez-vous et accédez facilement aux informations pratiques de l'hôpital.",
        heroBook:"Prendre rendez-vous →", explore:"Découvrir nos services",
        patientExperience:"Une meilleure expérience patient", important:"Information importante",
        official:"Consultez les informations officielles avant votre déplacement.",
        ourServices:"NOS SERVICES", help:"Comment pouvons-nous vous aider ?",
        subtitle:"Les informations essentielles au même endroit.",
        appointmentTitle:"Rendez-vous", appointmentText:"Envoyez une demande de rendez-vous médical.",
        bookLink:"Réserver →", doctorTitle:"Médecins & spécialités",
        doctorText:"Consultez les spécialités et les informations disponibles sur les médecins.",
        orientationTitle:"Plan & orientation", orientationText:"Retrouvez les informations d'orientation dans l'établissement.",
        patientTitle:"Espace patient", patientText:"Un espace pour suivre vos demandes et vos rendez-vous.",
        infoTitle:"Informations pratiques", infoText:"Préparez votre visite grâce aux informations utiles.",
        contactTitle:"Contact & assistance", contactText:"Consultez les informations de contact officielles.",
        visitTitle:"Préparez votre visite", visitText:"Envoyez une demande de rendez-vous depuis notre formulaire.",
        visitButton:"Prendre rendez-vous →", emergencyTitle:"Informations urgentes",
        emergencyText:"En cas d'urgence médicale, ne retardez pas votre prise en charge pour utiliser cette application. Contactez les services d'urgence locaux ou rendez-vous au service des urgences le plus proche.",
        footer:"Prototype de démonstration — Projet indépendant", top:"Retour en haut ↑"
    },
    ar: {
        home:"الرئيسية", services:"الخدمات", doctors:"الأطباء", orientation:"التوجيه",
        book:"حجز موعد", eyebrow:"صحتك أولويتنا",
        line1:"رعاية صحية أسهل،", line2:"مع M6 Care.",
        intro:"اكتشف التخصصات الطبية، وحضّر مواعيدك، واطّلع بسهولة على المعلومات العملية الخاصة بالمستشفى.",
        heroBook:"حجز موعد ←", explore:"اكتشف خدماتنا",
        patientExperience:"تجربة أفضل للمرضى", important:"معلومة مهمة",
        official:"يرجى الاطلاع على المعلومات الرسمية قبل التنقل إلى المستشفى.",
        ourServices:"خدماتنا", help:"كيف يمكننا مساعدتك؟",
        subtitle:"المعلومات الأساسية في مكان واحد.",
        appointmentTitle:"المواعيد", appointmentText:"أرسل طلب موعد طبي.",
        bookLink:"احجز الآن ←", doctorTitle:"الأطباء والتخصصات",
        doctorText:"اطّلع على التخصصات والمعلومات المتاحة حول الأطباء.",
        orientationTitle:"الخريطة والتوجيه", orientationText:"اعثر على معلومات التوجيه داخل المؤسسة.",
        patientTitle:"فضاء المريض", patientText:"فضاء لتتبع طلباتك ومواعيدك.",
        infoTitle:"معلومات عملية", infoText:"حضّر زيارتك بالاستعانة بالمعلومات المفيدة.",
        contactTitle:"التواصل والمساعدة", contactText:"اطّلع على معلومات التواصل الرسمية.",
        visitTitle:"حضّر زيارتك", visitText:"أرسل طلب موعد من خلال الاستمارة.",
        visitButton:"حجز موعد ←", emergencyTitle:"معلومات الاستعجالات",
        emergencyText:"في حالة طبية مستعجلة، لا تؤخر طلب المساعدة من أجل استخدام هذا التطبيق. اتصل بخدمات الطوارئ المحلية أو توجه إلى أقرب قسم للمستعجلات.",
        footer:"نسخة تجريبية — مشروع مستقل", top:"العودة إلى الأعلى ↑"
    },
    en: {
        home:"Home", services:"Services", doctors:"Doctors", orientation:"Directions",
        book:"Book an appointment", eyebrow:"YOUR HEALTH, OUR PRIORITY",
        line1:"Healthcare made simpler,", line2:"with M6 Care.",
        intro:"Explore medical specialties, prepare for appointments, and easily access practical hospital information.",
        heroBook:"Book an appointment →", explore:"Explore our services",
        patientExperience:"A better patient experience", important:"Important information",
        official:"Check official information before travelling to the hospital.",
        ourServices:"OUR SERVICES", help:"How can we help you?",
        subtitle:"Essential information, all in one place.",
        appointmentTitle:"Appointments", appointmentText:"Send a medical appointment request.",
        bookLink:"Book now →", doctorTitle:"Doctors & specialties",
        doctorText:"Explore specialties and available information about doctors.",
        orientationTitle:"Map & directions", orientationText:"Find directions within the facility.",
        patientTitle:"Patient portal", patientText:"A space to follow your requests and appointments.",
        infoTitle:"Practical information", infoText:"Prepare for your visit with useful information.",
        contactTitle:"Contact & assistance", contactText:"View official contact information.",
        visitTitle:"Prepare for your visit", visitText:"Send an appointment request using our form.",
        visitButton:"Book an appointment →", emergencyTitle:"Emergency information",
        emergencyText:"In a medical emergency, do not delay care to use this application. Contact local emergency services or go to the nearest emergency department.",
        footer:"Demonstration prototype — Independent project", top:"Back to top ↑"
    }
};

const languageSelect = document.getElementById("languageSelect");
const themeToggle = document.getElementById("themeToggle");

function applyLanguage(language) {
    const dictionary = translations[language] || translations.fr;

    document.documentElement.lang = language;
    document.documentElement.dir = language === "ar" ? "rtl" : "ltr";

    document.querySelectorAll("[data-i18n]").forEach(element => {
        const key = element.dataset.i18n;
        if (dictionary[key] !== undefined) {
            element.textContent = dictionary[key];
        }
    });

    languageSelect.value = language;
    localStorage.setItem("m6-language", language);
}

function applyTheme(theme) {
    const dark = theme === "dark";
    document.body.classList.toggle("dark-mode", dark);
    themeToggle.textContent = dark ? "☀️" : "🌙";
    themeToggle.setAttribute("aria-label", dark ? "Light mode" : "Dark mode");
    localStorage.setItem("m6-theme", theme);
}

languageSelect.addEventListener("change", event => {
    applyLanguage(event.target.value);
});

themeToggle.addEventListener("click", () => {
    const dark = document.body.classList.contains("dark-mode");
    applyTheme(dark ? "light" : "dark");
});

applyLanguage(localStorage.getItem("m6-language") || "fr");
applyTheme(localStorage.getItem("m6-theme") || "light");
</script>
</body>
</html>
