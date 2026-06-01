<?php

use App\Http\Controllers\Hotel\AnalyticsController;
use App\Http\Controllers\Hotel\AnalyticsExportController;
use App\Http\Controllers\Hotel\Auth\LoginController;
use App\Http\Controllers\Hotel\BillingProfileController;
use App\Http\Controllers\Hotel\ClientAmenityController;
use App\Http\Controllers\Hotel\ClientGalleryController;
use App\Http\Controllers\Hotel\ClientRestaurantController;
use App\Http\Controllers\Hotel\ClientRoomController;
use App\Http\Controllers\Hotel\ContentEditorController;
use App\Http\Controllers\Hotel\DomainPurchaseController;
use App\Http\Controllers\Hotel\ForgotPasswordController;
use App\Http\Controllers\Hotel\GdprController;
use App\Http\Controllers\Hotel\LanguagesController;
use App\Http\Controllers\Hotel\NotificationController;
use App\Http\Controllers\Hotel\PasswordController;
use App\Http\Controllers\Hotel\ProfileController;
use App\Http\Controllers\Hotel\TwoFactorController as HotelTwoFactorController;
use App\Http\Controllers\Hotel\BillingController;
use App\Http\Controllers\Hotel\DashboardController;
use App\Http\Controllers\Hotel\HotelContentController;
use App\Http\Controllers\Hotel\InvoiceController;
use App\Http\Controllers\Hotel\RecoveryController;
use App\Http\Controllers\Hotel\TicketController as HotelTicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Panel Routes — panel.roomlyz.com (portal del cliente del hotel)
|--------------------------------------------------------------------------
|
| Cada hotel tiene su propio usuario (hotel_owner / hotel_staff) con acceso
| restringido al contenido de SU hotel únicamente. El middleware hotel.auth
| inyecta el hotel del usuario en $request->attributes para que los controllers
| no tengan que volver a resolverlo.
|
*/

Route::domain('panel.'.config('roomlyz.base_domain'))->group(function () {

    // Auth (sin middleware)
    Route::get('/login', [LoginController::class, 'show'])->name('hotel.login');
    // Login con idioma en la URL (/it/login, /en/login...). El LocaleMiddleware
    // aplica el idioma por el primer segmento; show() lo recuerda en cookie.
    Route::get('/{locale}/login', [LoginController::class, 'show'])
        ->where('locale', 'es|en|de|fr|it')->name('hotel.login.locale');
    Route::post('/login', [LoginController::class, 'login'])->name('hotel.login.attempt');
    Route::post('/logout', [LoginController::class, 'logout'])->name('hotel.logout');

    // Salir de impersonación → vuelve al admin (no requiere middleware hotel.auth porque
    // el banner está en la zona ya autenticada del panel cliente)
    Route::post('/impersonate/stop', [\App\Http\Controllers\Admin\HotelOwnerController::class, 'stopImpersonating'])
        ->name('hotel.impersonate.stop');

    // Zona protegida
    Route::middleware(['hotel.auth', 'hotel.locale'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('hotel.dashboard');

        // Cambiar idioma del panel del cliente
        Route::post('/idioma', function (\Illuminate\Http\Request $request) {
            $request->validate(['locale' => ['required', 'in:es,en,de,fr,it']]);
            $user = $request->user('hotel');
            $user->update(['idioma_panel' => $request->input('locale')]);
            return back();
        })->name('hotel.locale.update');

        // "Mi web" -> editor completo con flujo de drafts (propuestas pendientes de aprobacion)
        Route::get('/mi-web', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'show'])->name('hotel.mi-web');
        Route::post('/mi-web', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'save'])->name('hotel.mi-web.save');
        // Endpoints AJAX de galeria — modifican hotels.pending_gallery (no publican hasta aprobar).
        Route::post('/mi-web/galeria/subir', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'galleryUpload'])->name('hotel.mi-web.gallery.upload');
        Route::delete('/mi-web/galeria', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'galleryDelete'])->name('hotel.mi-web.gallery.delete');
        Route::post('/mi-web/galeria/orden', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'galleryReorder'])->name('hotel.mi-web.gallery.reorder');
        // Subida de foto generica para items (entorno, restauracion, habitaciones).
        // Devuelve {path, url}; el cliente la guarda en el item y se aplica al aprobar el draft.
        Route::post('/mi-web/foto/subir', [\App\Http\Controllers\Hotel\ClientWebEditorController::class, 'uploadItemPhoto'])->name('hotel.mi-web.photo.upload');

        // Cuenta sigue siendo un hub con tarjetas
        Route::get('/cuenta', [\App\Http\Controllers\Hotel\HubController::class, 'cuenta'])->name('hotel.cuenta');

        // Editor de contenidos del propio hotel
        Route::get('/contenidos', [HotelContentController::class, 'index'])->name('hotel.contents.index');
        Route::get('/contenidos/configurar', [HotelContentController::class, 'setup'])->name('hotel.contents.setup');
        Route::post('/contenidos/configurar', [HotelContentController::class, 'setupSave'])->name('hotel.contents.setup.save');
        Route::get('/contenidos/{idioma}', [HotelContentController::class, 'edit'])->name('hotel.contents.edit')->where('idioma', '[a-z]{2}');
        Route::put('/contenidos/{idioma}', [HotelContentController::class, 'update'])->name('hotel.contents.update')->where('idioma', '[a-z]{2}');
        Route::post('/contenidos/{idioma}/imagenes', [HotelContentController::class, 'uploadImage'])->name('hotel.contents.images.upload')->where('idioma', '[a-z]{2}');
        Route::delete('/contenidos/{idioma}/imagenes', [HotelContentController::class, 'deleteImage'])->name('hotel.contents.images.delete')->where('idioma', '[a-z]{2}');

        // Billing (Stripe)
        Route::get('/suscripcion', [BillingController::class, 'index'])->name('hotel.billing.index');
        Route::post('/suscripcion/checkout', [BillingController::class, 'checkout'])->name('hotel.billing.checkout');
        Route::post('/suscripcion/portal', [BillingController::class, 'portal'])->name('hotel.billing.portal');

        // Recuperar dominio (oferta única, solo si recovery_offer_enabled)
        Route::get('/recuperar-dominio', [RecoveryController::class, 'show'])->name('hotel.recovery.show');
        Route::post('/recuperar-dominio/checkout', [RecoveryController::class, 'checkout'])->name('hotel.recovery.checkout');

        // Facturas
        Route::get('/facturas', [InvoiceController::class, 'index'])->name('hotel.invoices.index');
        Route::get('/facturas/{invoice}/descargar', [InvoiceController::class, 'download'])->name('hotel.invoices.download');

        // Roomlyz Stats — dashboard del propio hotel
        Route::get('/estadisticas', [AnalyticsController::class, 'index'])->name('hotel.analytics.index');
        Route::get('/estadisticas/export', AnalyticsExportController::class)->name('hotel.analytics.export');

        // Editor unificado de contenidos (crea drafts pendientes de aprobación)
        Route::get('/editor', [ContentEditorController::class, 'show'])->name('hotel.editor.show');
        Route::post('/editor', [ContentEditorController::class, 'save'])->name('hotel.editor.save');
        Route::post('/editor/generate', [ContentEditorController::class, 'generateFromBrief'])->name('hotel.editor.generate');
        Route::post('/editor/translate', [ContentEditorController::class, 'translateAll'])->name('hotel.editor.translateAll');

        // Perfil de facturación
        Route::get('/facturacion/perfil', [BillingProfileController::class, 'edit'])->name('hotel.billing.profile.edit');
        Route::put('/facturacion/perfil', [BillingProfileController::class, 'update'])->name('hotel.billing.profile.update');

        // Comprar dominio (pago único Stripe)
        Route::get('/comprar-dominio', [DomainPurchaseController::class, 'show'])->name('hotel.domain.show');
        Route::post('/comprar-dominio/checkout', [DomainPurchaseController::class, 'checkout'])->name('hotel.domain.checkout');

        // Habitaciones (con drafts)
        Route::get('/habitaciones', [ClientRoomController::class, 'index'])->name('hotel.rooms.index');
        Route::get('/habitaciones/nueva', [ClientRoomController::class, 'create'])->name('hotel.rooms.create');
        Route::post('/habitaciones', [ClientRoomController::class, 'store'])->name('hotel.rooms.store');
        Route::get('/habitaciones/{room}', [ClientRoomController::class, 'edit'])->name('hotel.rooms.edit');
        Route::put('/habitaciones/{room}', [ClientRoomController::class, 'update'])->name('hotel.rooms.update');

        // Amenities (con drafts)
        Route::get('/amenities', [ClientAmenityController::class, 'edit'])->name('hotel.amenities.edit');
        Route::put('/amenities', [ClientAmenityController::class, 'update'])->name('hotel.amenities.update');

        // Galería de fotos (con drafts)
        Route::get('/galeria', [ClientGalleryController::class, 'edit'])->name('hotel.gallery.edit');
        Route::post('/galeria/upload', [ClientGalleryController::class, 'upload'])->name('hotel.gallery.upload');
        Route::post('/galeria/save', [ClientGalleryController::class, 'save'])->name('hotel.gallery.save');

        // Restaurante (con drafts)
        Route::get('/restaurante', [ClientRestaurantController::class, 'edit'])->name('hotel.restaurant.edit');
        Route::put('/restaurante', [ClientRestaurantController::class, 'update'])->name('hotel.restaurant.update');

        // Cambio de contraseña
        Route::get('/perfil/contrasena', [PasswordController::class, 'edit'])->name('hotel.password.edit');
        Route::put('/perfil/contrasena', [PasswordController::class, 'update'])->name('hotel.password.update');

        // Perfil + cambio email
        Route::get('/perfil', [ProfileController::class, 'edit'])->name('hotel.profile.edit');
        Route::put('/perfil', [ProfileController::class, 'update'])->name('hotel.profile.update');

        // Idiomas de la web (con drafts)
        Route::get('/idiomas', [LanguagesController::class, 'edit'])->name('hotel.languages.edit');
        Route::put('/idiomas', [LanguagesController::class, 'update'])->name('hotel.languages.update');

        // Cancelar suscripción
        Route::post('/suscripcion/cancelar', [BillingController::class, 'cancel'])->name('hotel.billing.cancel');

        // Notificaciones in-app
        Route::get('/notificaciones', [NotificationController::class, 'index'])->name('hotel.notifications.index');
        Route::delete('/notificaciones', [NotificationController::class, 'clear'])->name('hotel.notifications.clear');

        // 2FA TOTP
        Route::get('/perfil/2fa', [HotelTwoFactorController::class, 'show'])->name('hotel.2fa.show');
        Route::post('/perfil/2fa/activar', [HotelTwoFactorController::class, 'activate'])->name('hotel.2fa.activate');
        Route::post('/perfil/2fa/desactivar', [HotelTwoFactorController::class, 'deactivate'])->name('hotel.2fa.deactivate');

        // Tickets de soporte (el propietario abre tickets que recibe el admin)
        Route::get('/tickets', [HotelTicketController::class, 'index'])->name('hotel.tickets.index');
        Route::get('/tickets/nuevo', [HotelTicketController::class, 'create'])->name('hotel.tickets.create');
        Route::post('/tickets', [HotelTicketController::class, 'store'])->name('hotel.tickets.store');
        Route::get('/tickets/{ticket}', [HotelTicketController::class, 'show'])->name('hotel.tickets.show');
        Route::post('/tickets/{ticket}/responder', [HotelTicketController::class, 'reply'])->name('hotel.tickets.reply');

        // GDPR
        Route::get('/gdpr', [GdprController::class, 'show'])->name('hotel.gdpr.show');
        Route::get('/gdpr/exportar', [GdprController::class, 'export'])->name('hotel.gdpr.export');
        Route::post('/gdpr/borrar', [GdprController::class, 'requestDeletion'])->name('hotel.gdpr.delete');
    });

    // 2FA challenge (no requiere auth completa, sí sesión con pending_user)
    Route::get('/2fa/challenge', [LoginController::class, 'showChallenge'])->name('hotel.2fa.challenge');
    Route::post('/2fa/challenge', [LoginController::class, 'verifyChallenge'])->name('hotel.2fa.verify');

    // Reset password (fuera del middleware auth)
    Route::get('/recuperar-contrasena', [ForgotPasswordController::class, 'showRequest'])->name('hotel.password.forgot');
    Route::post('/recuperar-contrasena', [ForgotPasswordController::class, 'sendLink'])->name('hotel.password.send-link');
    Route::get('/restablecer-contrasena/{token}', [ForgotPasswordController::class, 'showReset'])->name('hotel.password.reset');
    Route::post('/restablecer-contrasena', [ForgotPasswordController::class, 'reset'])->name('hotel.password.update.token');
});
