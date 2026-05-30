{{-- Banner de vista previa Premium. Solo se pinta si el request lo tiene marcado
     (middleware PremiumPreviewMiddleware en las rutas /premium/* del tenant).
     Sirve para que un cliente con plan Basic pueda ver como quedaria su web
     en Premium sin contratar todavia. --}}
@php
    $isPreview = request()->attributes->get('preview_premium') === true;
    $previewBaseDomain = (string) config('roomlyz.base_domain', 'roomlyz.com');
    $panelHost = 'panel.'.$previewBaseDomain;
    // Texto del banner en los 7 idiomas
    $PV = [
        'es' => ['msg' => 'Vista previa Premium — así se vería tu web con el plan Premium.', 'back' => 'Volver al panel', 'cta' => 'Pasar a Premium'],
        'en' => ['msg' => 'Premium preview — this is how your website would look on the Premium plan.', 'back' => 'Back to panel', 'cta' => 'Upgrade to Premium'],
        'it' => ['msg' => 'Anteprima Premium — ecco come apparirebbe il tuo sito con il piano Premium.', 'back' => 'Torna al pannello', 'cta' => 'Passa a Premium'],
        'fr' => ['msg' => 'Aperçu Premium — voici à quoi ressemblerait votre site avec le plan Premium.', 'back' => 'Retour au panneau', 'cta' => 'Passer à Premium'],
        'de' => ['msg' => 'Premium-Vorschau — so würde Ihre Website mit dem Premium-Plan aussehen.', 'back' => 'Zurück zum Panel', 'cta' => 'Auf Premium upgraden'],
        'nl' => ['msg' => 'Premium-voorbeeld — zo zou uw site eruitzien met het Premium-abonnement.', 'back' => 'Terug naar paneel', 'cta' => 'Upgrade naar Premium'],
        'pt' => ['msg' => 'Pré-visualização Premium — assim ficaria o seu site no plano Premium.', 'back' => 'Voltar ao painel', 'cta' => 'Passar para Premium'],
    ];
    $PT = $PV[$currentLocale ?? 'es'] ?? $PV['es'];
@endphp

@if($isPreview)
<div role="region" aria-label="Premium preview" style="
    position:sticky;top:0;z-index:9999;
    background:linear-gradient(135deg,#0e3a5f,#1c5c8f);
    color:#fff;
    padding:.7rem 1rem;
    display:flex;align-items:center;justify-content:center;gap:1.5rem;
    box-shadow:0 4px 14px rgba(0,0,0,.18);
    font-family:'Montserrat',system-ui,sans-serif;font-size:.95rem;
    flex-wrap:wrap;
">
    <div style="display:flex;align-items:center;gap:.6rem;font-weight:500">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c9a84c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7Z"/><path d="M5 16h14"/>
        </svg>
        <span>{{ $PT['msg'] }}</span>
    </div>
    <div style="display:flex;gap:.6rem;align-items:center">
        <a href="https://{{ $panelHost }}/mi-web"
           style="color:#fff;text-decoration:underline;font-size:.88rem;opacity:.85">
            {{ $PT['back'] }}
        </a>
        <a href="https://{{ $panelHost }}/suscripcion"
           style="background:#c9a84c;color:#0e3a5f;font-weight:700;
                  padding:.45rem 1rem;border-radius:99px;text-decoration:none;
                  font-size:.88rem;letter-spacing:.02em">
            {{ $PT['cta'] }} →
        </a>
    </div>
</div>
@endif
