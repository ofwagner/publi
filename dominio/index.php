<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cris y Otto</title>
  <meta name="description" content="¿Qué sucede si una guitarrista rockera y un cantautor popero se conocen en una Alabanza? Somos Cris y Otto, un matrimonio católico de Madrid que pone música a la Adoración, la Alabanza y la Hora Santa.">
  <meta name="theme-color" content="#f6efe4">
  <link rel="canonical" href="https://crisyotto.es/">

  <!-- Icono C&O -->
  <link rel="icon" href="https://ofwagner.github.io/publi/iconos/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="https://ofwagner.github.io/publi/iconos/favicon-32.png">
  <link rel="icon" type="image/png" sizes="512x512" href="https://ofwagner.github.io/publi/iconos/icon-512.png">
  <link rel="apple-touch-icon" sizes="180x180" href="https://ofwagner.github.io/publi/iconos/apple-touch-icon.png">

  <!-- Vista previa al compartir (WhatsApp, Facebook…) -->
  <meta property="og:title" content="Cris y Otto">
  <meta property="og:description" content="Matrimonio católico de Madrid que pone música a la Adoración, la Alabanza y la Hora Santa: guitarra rockera y cantautor popero.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://crisyotto.es/">
  <meta property="og:locale" content="es_ES">
  <meta property="og:image" content="https://ofwagner.github.io/publi/iconos/og-crisyotto.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Cris tocando la guitarra en un banco, con Otto detrás.">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Quiénes somos, para Google -->
  <script type="application/ld+json">
  {
   "@context": "https://schema.org",
   "@type": "MusicGroup",
   "name": "Cris y Otto",
   "description": "Matrimonio católico de Madrid que pone música a la Adoración, la Alabanza y la Hora Santa: guitarra rockera y cantautor popero.",
   "url": "https://crisyotto.es/",
   "image": "https://ofwagner.github.io/publi/iconos/og-crisyotto.jpg",
   "genre": [
    "Música para Adoración",
    "Alabanza",
    "Hora Santa",
    "pop católico",
    "worship"
   ],
   "location": {
    "@type": "Place",
    "name": "Sanchinarro, Madrid",
    "address": {
     "@type": "PostalAddress",
     "addressLocality": "Madrid",
     "addressCountry": "ES"
    }
   },
   "member": [
    {
     "@type": "Person",
     "name": "Cris"
    },
    {
     "@type": "Person",
     "name": "Otto"
    }
   ],
   "sameAs": [
    "https://www.instagram.com/crisyotto",
    "https://youtube.com/@crisyotto",
    "https://www.facebook.com/CrisyOtto/",
    "https://audiomack.com/crisyotto"
   ]
  }
  </script>

  <!-- Google Tag Manager: solo se carga si el visitante acepta las cookies -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    gtag('consent', 'default', { analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
    var gtmCargado = false;
    function cargarGTM(){
      if (gtmCargado) return; gtmCargado = true;
      gtag('consent', 'update', { analytics_storage: 'granted' });
      (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-K83N2J6T');
    }
    function leerCookies(){ try { return localStorage.getItem('cyo-cookies'); } catch (e) { return null; } }
    function guardarCookies(v){ try { localStorage.setItem('cyo-cookies', v); } catch (e) {} }
    if (leerCookies() === 'si') cargarGTM();
  </script>
  <!-- End Google Tag Manager -->

  <style>
    html, body { margin: 0; height: 100%; overflow: hidden; background: #f6efe4; }
    iframe { width: 100%; height: 100%; border: 0; display: block; }
    /* Aviso de cookies */
    #cookies { position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 10; max-width: 640px; margin: 0 auto;
      display: flex; flex-wrap: wrap; align-items: center; gap: 12px 16px; padding: 16px 18px; border-radius: 18px;
      background: #fffaf2; color: #2a2420; border: 1px solid #e6dccd; box-shadow: 0 10px 30px rgba(42,36,32,.18);
      font: 15px/1.45 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
    #cookies[hidden] { display: none; }
    #cookies p { margin: 0; flex: 1 1 260px; }
    #cookies .botones { display: flex; gap: 8px; }
    #cookies button { border-radius: 999px; padding: 9px 16px; font-family: inherit; font-size: 14.5px; font-weight: 600; line-height: 1; cursor: pointer;
      border: 1.5px solid #2a2420; background: transparent; color: #2a2420; }
    #cookies button.si { background: #2a2420; color: #fffaf2; }
    #cookies button:focus-visible { outline: 3px solid #3557b7; outline-offset: 2px; }
    #cookies details { flex: 1 1 100%; order: 1; }
    #cookies .botones { order: 2; }
    #cookies summary { cursor: pointer; font-weight: 600; color: #3557b7; }
    #cookies summary:focus-visible { outline: 3px solid #3557b7; outline-offset: 2px; border-radius: 4px; }
    #cookies .politica { max-height: 45vh; overflow-y: auto; margin-top: 10px; padding-right: 6px; font-size: 14px; color: #6e645b; }
    #cookies .politica h2 { margin: 12px 0 2px; font-size: 14.5px; color: #2a2420; }
    #cookies .politica h2:first-child { margin-top: 0; }
    #cookies .politica p { margin: 0 0 6px; }
    #cookies .politica a { color: #3557b7; }
    #cookies .politica code { font-size: 13px; }
    #cookies .politica .fecha { margin-top: 10px; font-style: italic; }
    @media (prefers-color-scheme: dark) {
      #cookies summary, #cookies .politica a { color: #8ea8ff; }
      #cookies .politica { color: #b3a698; }
      #cookies .politica h2 { color: #f1e9df; }
      html, body { background: #17130f; }
      #cookies { background: #211b16; color: #f1e9df; border-color: #352c24; box-shadow: 0 10px 30px rgba(0,0,0,.5); }
      #cookies button { border-color: #f1e9df; color: #f1e9df; }
      #cookies button.si { background: #f1e9df; color: #211b16; }
      #cookies button:focus-visible { outline-color: #8ea8ff; }
    }
  </style>
</head>
<body>
  <iframe id="web" src="https://ofwagner.github.io/publi/crisyotto.html"
          title="Cris y Otto" allow="autoplay; encrypted-media; fullscreen; geolocation"></iframe>

  <div id="cookies" role="dialog" aria-label="Aviso de cookies" hidden>
    <p>Usamos cookies de Google Analytics solo para saber cuántas personas visitan la web. ¿Nos dejas?</p>
    <details>
      <summary>Más información</summary>
      <div class="politica">
        <h2>Quiénes somos</h2>
        <p>Somos Cris y Otto, un dúo de música católica de Madrid. Si tienes cualquier duda, puedes escribirnos a <a href="mailto:crisyotto2025@gmail.com">crisyotto2025@gmail.com</a> o por nuestras redes sociales: <a href="https://www.instagram.com/crisyotto" target="_blank" rel="noopener">Instagram (@crisyotto)</a> o <a href="https://www.facebook.com/CrisyOtto/" target="_blank" rel="noopener">Facebook (CrisyOtto)</a>.</p>
        <h2>Qué cookies usamos</h2>
        <p>Solo si aceptas, usamos <strong>Google Analytics</strong> (de Google Ireland Ltd.) para contar las visitas de forma estadística: cuántas personas entran y qué pestañas ven. Guarda dos cookies, <code>_ga</code> y <code>_ga_PEQ6Y8GD0R</code>, que duran hasta 2 años. Google puede tratar estos datos en EE. UU., amparado en el Marco de Privacidad de Datos UE-EE. UU. Más detalles en la <a href="https://policies.google.com/privacy?hl=es" target="_blank" rel="noopener">política de privacidad de Google</a>.</p>
        <h2>Lo que no hacemos</h2>
        <p>No hay publicidad ni seguimiento para anuncios, y no cedemos tus datos a nadie.</p>
        <h2>Tu elección</h2>
        <p>Recordamos si aceptas o rechazas guardándolo en tu navegador (no es una cookie y no se envía a nadie), para no volver a preguntarte. Puedes cambiarla cuando quieras desde «Cookies», al pie de la web, o borrar las cookies desde los ajustes de tu navegador.</p>
        <h2>Contenido de otras webs</h2>
        <p>El reproductor de Audiomack solo se carga si pulsas «Escuchar», y tiene su propia <a href="https://audiomack.com/about/privacy-policy" target="_blank" rel="noopener">política de privacidad</a>. Los botones de Instagram, YouTube y Facebook son enlaces a sus webs y no cargan nada aquí.</p>
        <p class="fecha">Actualizado en diciembre de 2026.</p>
      </div>
    </details>
    <div class="botones">
      <button type="button" class="no" id="cookiesNo">Rechazar</button>
      <button type="button" class="si" id="cookiesSi">Aceptar</button>
    </div>
  </div>

  <script>
    // Para que crisyotto.es/#galeria o crisyotto.es/#bio abran esa pestaña
    if (location.hash) document.getElementById('web').src += location.hash;

    // Aviso de cookies: sale hasta que el visitante elige
    var aviso = document.getElementById('cookies');
    if (!leerCookies()) aviso.hidden = false;
    document.getElementById('cookiesSi').addEventListener('click', function(){ guardarCookies('si'); aviso.hidden = true; cargarGTM(); });
    document.getElementById('cookiesNo').addEventListener('click', function(){
      var antes = leerCookies(); guardarCookies('no'); aviso.hidden = true;
      if (antes === 'si') {  // si antes había aceptado: se borran las cookies de Analytics y se recarga para dejar de medir
        ['_ga', '_ga_PEQ6Y8GD0R'].forEach(function(n){
          ['', '; domain=' + location.hostname, '; domain=.' + location.hostname.replace(/^www\./, '')].forEach(function(d){
            document.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/' + d;
          });
        });
        location.reload();
      }
    });

    // Avisos que manda la web de dentro (cambio de pestaña, música, botón «Cookies» del pie)
    var ORIGEN_WEB = 'https://ofwagner.github.io';
    window.addEventListener('message', function(e){
      if (e.origin !== ORIGEN_WEB || !e.data || typeof e.data.cyo !== 'string') return;
      if (e.data.cyo === 'cookies') { aviso.hidden = false; document.getElementById('cookiesSi').focus(); return; }
      if (!gtmCargado) return;
      if (e.data.cyo === 'vista' && /^(inicio|bio|galeria|buscador)$/.test(e.data.vista)) dataLayer.push({ event: 'cyo_vista', cyo_vista: e.data.vista });
      if (e.data.cyo === 'escuchar') dataLayer.push({ event: 'cyo_escuchar' });
    });
  </script>
</body>
</html>
