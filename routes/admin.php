<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnalyticsExportController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ContentDraftController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\TwoFactorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HotelContentController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\HotelEditorController;
use App\Http\Controllers\Admin\HotelMarketingController;
use App\Http\Controllers\Admin\HotelOwnerController;
use App\Http\Controllers\Admin\InvoiceAdminController;
use App\Http\Controllers\Admin\MailTestController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\HotelPublishController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\HotelAmenityController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\WebEditorController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes — app.roomlyz.com
|--------------------------------------------------------------------------
| Panel superadmin. Solo Javier puede entrar. 2FA obligatorio en cada login.
|
*/

Route::domain('app.'.config('roomlyz.base_domain'))->group(function () {

    // Stripe webhook (público, validado por firma HMAC; sin CSRF — excluido en bootstrap/app.php)
    Route::post('/webhooks/stripe', StripeWebhookController::class)->name('webhooks.stripe');

    // Auth (sin middleware admin)
    Route::get('/login', [LoginController::class, 'show'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login.attempt');
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    // 2FA (requiere estar autenticado pero NO requiere haber pasado 2FA todavía)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('admin.2fa.setup');
        Route::post('/2fa/setup', [TwoFactorController::class, 'activate'])->name('admin.2fa.activate');
        Route::get('/2fa/challenge', [TwoFactorController::class, 'showChallenge'])->name('admin.2fa.challenge');
        Route::post('/2fa/challenge', [TwoFactorController::class, 'verifyChallenge'])->name('admin.2fa.verify');
    });

    // Zona protegida (requiere login + 2FA pasada en esta sesión)
    Route::middleware(['superadmin', 'admin.locale'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Web Roomlyz.com (editor de la landing publica)
        Route::get('/web-roomlyz', [SiteController::class, 'edit'])->name('admin.site.edit');
        Route::post('/web-roomlyz/guardar', [SiteController::class, 'save'])->name('admin.site.save');
        Route::post('/web-roomlyz/imagen', [SiteController::class, 'uploadImage'])->name('admin.site.image.upload');
        Route::delete('/web-roomlyz/imagen', [SiteController::class, 'deleteImage'])->name('admin.site.image.delete');
        Route::post('/web-roomlyz/traducir', [SiteController::class, 'translate'])->name('admin.site.translate');

        // Hoteles (CRUD)
        Route::get('/hoteles', [HotelController::class, 'index'])->name('admin.hotels.index');
        Route::get('/hoteles/nuevo', [HotelController::class, 'create'])->name('admin.hotels.create');
        // Comprobacion AJAX de disponibilidad de Place ID (antes del binding {hotel}).
        Route::get('/hoteles/place-id/check', [HotelController::class, 'checkPlaceId'])->name('admin.hotels.place-id.check');
        Route::post('/hoteles', [HotelController::class, 'store'])->name('admin.hotels.store');
        Route::get('/hoteles/{hotel}', [HotelController::class, 'edit'])->name('admin.hotels.edit');
        Route::put('/hoteles/{hotel}', [HotelController::class, 'update'])->name('admin.hotels.update');
        Route::delete('/hoteles/{hotel}', [HotelController::class, 'destroy'])->name('admin.hotels.destroy');

        // Editor de contenidos (por hotel × plan × idioma)
        Route::get('/hoteles/{hotel}/contenidos', [HotelContentController::class, 'index'])
            ->name('admin.hotels.contents.index');
        Route::get('/hoteles/{hotel}/contenidos/{plan}/{idioma}', [HotelContentController::class, 'edit'])
            ->name('admin.hotels.contents.edit');
        Route::put('/hoteles/{hotel}/contenidos/{plan}/{idioma}', [HotelContentController::class, 'update'])
            ->name('admin.hotels.contents.update');
        Route::post('/hoteles/{hotel}/contenidos/{plan}/{idioma}/imagenes', [HotelContentController::class, 'uploadImage'])
            ->name('admin.hotels.contents.images.upload');
        Route::delete('/hoteles/{hotel}/contenidos/{plan}/{idioma}/imagenes', [HotelContentController::class, 'deleteImage'])
            ->name('admin.hotels.contents.images.delete');
        Route::post('/hoteles/{hotel}/contenidos/{plan}/{idioma}/duplicar', [HotelContentController::class, 'duplicateLocale'])
            ->name('admin.hotels.contents.duplicate');
        Route::post('/hoteles/{hotel}/contenidos/{plan}/{idioma}/traducir', [HotelContentController::class, 'enqueueTranslations'])
            ->name('admin.hotels.contents.translate');

        // Editor unificado de contenidos (tabs idioma + IA generar/traducir)
        Route::get('/hoteles/{hotel}/editor', [HotelEditorController::class, 'show'])->name('admin.hotels.editor.show');
        Route::post('/hoteles/{hotel}/editor', [HotelEditorController::class, 'save'])->name('admin.hotels.editor.save');
        Route::post('/hoteles/{hotel}/editor/generate', [HotelEditorController::class, 'generateFromBrief'])->name('admin.hotels.editor.generate');
        Route::post('/hoteles/{hotel}/editor/translate', [HotelEditorController::class, 'translateAll'])->name('admin.hotels.editor.translateAll');

        // Editor unificado de la web (Básica / Premium) — una sola página por plan
        Route::get('/hoteles/{hotel}/web/{plan}', [WebEditorController::class, 'show'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.show');
        Route::post('/hoteles/{hotel}/web/{plan}', [WebEditorController::class, 'save'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.save');
        Route::post('/hoteles/{hotel}/web/{plan}/traducir', [WebEditorController::class, 'translateAll'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.translate');
        Route::post('/hoteles/{hotel}/web/{plan}/traducir-campo', [WebEditorController::class, 'translateUnit'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.translateUnit');
        Route::post('/hoteles/{hotel}/web/{plan}/borrar-traducciones', [WebEditorController::class, 'clearTranslations'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.clearTranslations');
        Route::post('/hoteles/{hotel}/web/{plan}/descripcion', [WebEditorController::class, 'generateDescription'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.generate');
        Route::post('/hoteles/{hotel}/web/{plan}/galeria', [WebEditorController::class, 'galleryUpload'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.gallery.upload');
        Route::delete('/hoteles/{hotel}/web/{plan}/galeria', [WebEditorController::class, 'galleryDelete'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.gallery.delete');
        Route::post('/hoteles/{hotel}/web/{plan}/galeria/orden', [WebEditorController::class, 'galleryReorder'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.gallery.order');
        Route::post('/hoteles/{hotel}/web/{plan}/entorno-imagen', [WebEditorController::class, 'entornoImageUpload'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.entorno.upload');
        Route::post('/hoteles/{hotel}/web/{plan}/generar-imagen', [WebEditorController::class, 'generateImage'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.generateImage');
        // Restaurante propio: galería (7 fotos) y PDF de la carta
        Route::post('/hoteles/{hotel}/web/{plan}/restaurante/galeria', [WebEditorController::class, 'restauranteGalleryUpload'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.restaurante.gallery.upload');
        Route::delete('/hoteles/{hotel}/web/{plan}/restaurante/galeria', [WebEditorController::class, 'restauranteGalleryDelete'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.restaurante.gallery.delete');
        Route::post('/hoteles/{hotel}/web/{plan}/restaurante/galeria/orden', [WebEditorController::class, 'restauranteGalleryReorder'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.restaurante.gallery.order');
        Route::post('/hoteles/{hotel}/web/{plan}/restaurante/carta', [WebEditorController::class, 'restauranteMenuUpload'])
            ->where('plan', 'basic|premium')->name('admin.hotels.web.restaurante.menu.upload');

        // Marketing / outreach por hotel
        Route::get('/hoteles/{hotel}/marketing', [HotelMarketingController::class, 'show'])->name('admin.hotels.marketing');
        Route::post('/hoteles/{hotel}/marketing/campos', [HotelMarketingController::class, 'saveFields'])->name('admin.hotels.marketing.fields');
        Route::post('/hoteles/{hotel}/marketing/idiomas', [HotelMarketingController::class, 'savePrefs'])->name('admin.hotels.marketing.prefs');
        Route::post('/hoteles/{hotel}/marketing/paso', [HotelMarketingController::class, 'saveStep'])->name('admin.hotels.marketing.step');
        Route::post('/hoteles/{hotel}/marketing/regenerar', [HotelMarketingController::class, 'regenerate'])->name('admin.hotels.marketing.regenerate');
        Route::post('/hoteles/{hotel}/marketing/adaptar', [HotelMarketingController::class, 'adapt'])->name('admin.hotels.marketing.adapt');
        Route::post('/hoteles/{hotel}/marketing/plantilla', [HotelMarketingController::class, 'template'])->name('admin.hotels.marketing.template');
        Route::post('/hoteles/{hotel}/marketing/no-interesa', [HotelMarketingController::class, 'markNotInterested'])->name('admin.hotels.marketing.discard');
        Route::post('/hoteles/{hotel}/marketing/contratado', [HotelMarketingController::class, 'markHired'])->name('admin.hotels.marketing.hired');

        // Habitaciones (rooms) por hotel
        Route::get('/hoteles/{hotel}/habitaciones', [RoomController::class, 'index'])->name('admin.hotels.rooms.index');
        Route::get('/hoteles/{hotel}/habitaciones/nueva', [RoomController::class, 'create'])->name('admin.hotels.rooms.create');
        Route::post('/hoteles/{hotel}/habitaciones', [RoomController::class, 'store'])->name('admin.hotels.rooms.store');
        Route::get('/hoteles/{hotel}/habitaciones/{room}', [RoomController::class, 'edit'])->name('admin.hotels.rooms.edit');
        Route::put('/hoteles/{hotel}/habitaciones/{room}', [RoomController::class, 'update'])->name('admin.hotels.rooms.update');
        Route::delete('/hoteles/{hotel}/habitaciones/{room}', [RoomController::class, 'destroy'])->name('admin.hotels.rooms.destroy');

        // Propietario del hotel: crear/regenerar usuario y contraseña (desde Marketing)
        Route::post('/hoteles/{hotel}/propietario/regenerar', [HotelOwnerController::class, 'regeneratePassword'])->name('admin.hotels.owner.regenerate');

        // Amenities por hotel
        Route::get('/hoteles/{hotel}/amenities', [HotelAmenityController::class, 'edit'])->name('admin.hotels.amenities.edit');
        Route::put('/hoteles/{hotel}/amenities', [HotelAmenityController::class, 'update'])->name('admin.hotels.amenities.update');

        // Publicación (Nginx + Certbot)
        Route::post('/hoteles/{hotel}/publicar', [HotelPublishController::class, 'publish'])
            ->name('admin.hotels.publish');

        // Ajustes globales del SaaS (Analytics + Booking AID + futuros)
        Route::get('/ajustes', [SettingsController::class, 'edit'])->name('admin.settings.edit');
        Route::put('/ajustes', [SettingsController::class, 'update'])->name('admin.settings.update');

        // Diagnostico de email (config SMTP visible + envio de prueba)
        Route::get('/ajustes/email', [MailTestController::class, 'show'])->name('admin.settings.email');
        Route::post('/ajustes/email/probar', [MailTestController::class, 'test'])->name('admin.settings.email.test');

        // Perfil del admin
        Route::get('/perfil', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::put('/perfil', [AdminProfileController::class, 'update'])->name('admin.profile.update');

        // Cambiar idioma del panel admin
        Route::post('/idioma', function (\Illuminate\Http\Request $request) {
            $request->validate(['locale' => ['required', 'in:es,en,de,fr,it']]);
            $admin = auth('admin')->user();
            $admin->update(['idioma_panel' => $request->input('locale')]);
            return back();
        })->name('admin.locale.update');

        // Cambios pendientes (aprobación drafts del propietario)
        Route::get('/cambios-pendientes', [ContentDraftController::class, 'index'])->name('admin.drafts.index');
        Route::get('/cambios-pendientes/{draft}', [ContentDraftController::class, 'show'])->name('admin.drafts.show');
        Route::post('/cambios-pendientes/{draft}/aprobar', [ContentDraftController::class, 'approve'])->name('admin.drafts.approve');
        Route::post('/cambios-pendientes/{draft}/rechazar', [ContentDraftController::class, 'reject'])->name('admin.drafts.reject');
        // Aprobar TODOS los drafts pendientes de un hotel en lote (1 click)
        Route::post('/cambios-pendientes/hotel/{hotel}/aprobar-todos', [ContentDraftController::class, 'approveAllForHotel'])->name('admin.drafts.approve-all-hotel');

        // Roomlyz Stats — dashboard global y por hotel
        Route::get('/estadisticas', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
        Route::get('/estadisticas/hoteles/{hotel}', [AnalyticsController::class, 'showHotel'])->name('admin.analytics.hotel');
        Route::post('/estadisticas/hoteles/{hotel}/reiniciar', [AnalyticsController::class, 'resetHotel'])->name('admin.analytics.hotel.reset');
        Route::get('/estadisticas/export', AnalyticsExportController::class)->name('admin.analytics.export');
        // Suscripciones (Stripe es la fuente de verdad)
        Route::get('/suscripciones', [AdminSubscriptionController::class, 'index'])->name('admin.subscriptions.index');
        Route::post('/suscripciones/{subscription}/cancelar', [AdminSubscriptionController::class, 'cancel'])->name('admin.subscriptions.cancel');
        Route::post('/suscripciones/{subscription}/reactivar', [AdminSubscriptionController::class, 'reactivate'])->name('admin.subscriptions.reactivate');

        // Facturas (generadas automaticamente al recibir el pago de Stripe)
        Route::get('/facturas', [InvoiceAdminController::class, 'index'])->name('admin.invoices.index');
        Route::get('/facturas/{invoice}/descargar', [InvoiceAdminController::class, 'download'])->name('admin.invoices.download');

        // Tickets de soporte (clientes <-> admin)
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('admin.tickets.index');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('admin.tickets.show');
        Route::post('/tickets/{ticket}/responder', [AdminTicketController::class, 'reply'])->name('admin.tickets.reply');
        Route::post('/tickets/{ticket}/estado', [AdminTicketController::class, 'changeStatus'])->name('admin.tickets.status');

        // Notificaciones del admin
        Route::get('/notificaciones', [NotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('/notificaciones/crear', [NotificationController::class, 'create'])->name('admin.notifications.create');
        Route::post('/notificaciones', [NotificationController::class, 'store'])->name('admin.notifications.store');
        Route::get('/notificaciones/{notification}/editar', [NotificationController::class, 'edit'])->name('admin.notifications.edit');
        Route::put('/notificaciones/{notification}', [NotificationController::class, 'update'])->name('admin.notifications.update');
        Route::post('/notificaciones/leidas', [NotificationController::class, 'markAllRead'])->name('admin.notifications.read_all');
        Route::post('/notificaciones/{notification}/leida', [NotificationController::class, 'markRead'])->name('admin.notifications.read');
        Route::delete('/notificaciones/{notification}', [NotificationController::class, 'destroy'])->name('admin.notifications.destroy');

        // Audit log
        Route::get('/auditoria', [AuditLogController::class, 'index'])->name('admin.audit.index');

        // Gestión de admins
        Route::get('/admins', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/admins/nuevo', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/admins', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/admins/{admin}', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::post('/admins/{admin}/reset-2fa', [AdminUserController::class, 'reset2fa'])->name('admin.users.reset2fa');
        Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
});
