<?php

namespace App\Services;

class OpenApiSpec
{
    public static function make(): array
    {
        $json = ['application/json' => ['schema' => ['$ref' => '#/components/schemas/JsonEnvelope']]];
        $created = ['201' => ['description' => 'Criado', 'content' => $json]];
        $ok = ['200' => ['description' => 'OK', 'content' => $json]];
        $deleted = ['204' => ['description' => 'Sem conteudo']];
        $protected = [['bearerAuth' => []]];
        $serverUrl = app()->runningInConsole()
            ? rtrim((string) config('app.url'), '/').'/api'
            : request()->getSchemeAndHttpHost().'/api';

        return [
            'openapi' => '3.1.0',
            'info' => [
                'title' => 'BookMarket API',
                'version' => '1.0.0',
                'description' => 'API RESTful para compra, venda, troca, chat e avaliacao de livros.',
            ],
            'servers' => [
                ['url' => $serverUrl],
            ],
            'tags' => [
                ['name' => 'System'],
                ['name' => 'Auth'],
                ['name' => 'Users'],
                ['name' => 'Books'],
                ['name' => 'Categories'],
                ['name' => 'Reviews'],
                ['name' => 'Marketplace'],
                ['name' => 'Orders'],
                ['name' => 'Exchanges'],
                ['name' => 'Chat'],
                ['name' => 'Favorites'],
                ['name' => 'Cart'],
                ['name' => 'Payments'],
                ['name' => 'Notifications'],
                ['name' => 'Admin'],
                ['name' => 'Uploads'],
            ],
            'paths' => [
                '/health' => [
                    'get' => ['tags' => ['System'], 'summary' => 'Status de la API', 'responses' => $ok],
                ],
                '/auth/register' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Registrar usuario', 'responses' => $created],
                ],
                '/auth/login' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Autenticar usuario', 'responses' => $ok],
                ],
                '/auth/logout' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Cerrar token actual', 'security' => $protected, 'responses' => $ok],
                ],
                '/auth/refresh' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Renovar token Sanctum', 'security' => $protected, 'responses' => $ok],
                ],
                '/auth/forgot-password' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Enviar link de recuperacion', 'responses' => $ok],
                ],
                '/auth/reset-password' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Restablecer contraseña', 'responses' => $ok],
                ],
                '/auth/reset-password/{token}' => [
                    'get' => ['tags' => ['Auth'], 'summary' => 'Payload para la pantalla de reset de contraseña', 'responses' => $ok],
                ],
                '/auth/verify-email/{id}/{hash}' => [
                    'get' => ['tags' => ['Auth'], 'summary' => 'Verificar email por el link asignado', 'responses' => $ok],
                ],
                '/auth/email/verification-notification' => [
                    'post' => ['tags' => ['Auth'], 'summary' => 'Reenviar verificacion de email', 'security' => $protected, 'responses' => $ok],
                ],
                '/auth/me' => [
                    'get' => ['tags' => ['Auth'], 'summary' => 'Usuario autenticado', 'security' => $protected, 'responses' => $ok],
                ],
                '/users' => [
                    'get' => ['tags' => ['Users'], 'summary' => 'Listar usuarios', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Users'], 'summary' => 'Crear usuario como admin', 'security' => $protected, 'responses' => $created],
                ],
                '/users/{id}' => [
                    'get' => ['tags' => ['Users'], 'summary' => 'Detallar usuario', 'security' => $protected, 'responses' => $ok],
                    'put' => ['tags' => ['Users'], 'summary' => 'Actualizar usuario', 'security' => $protected, 'responses' => $ok],
                    'delete' => ['tags' => ['Users'], 'summary' => 'Borrar usuario', 'security' => $protected, 'responses' => $deleted],
                ],
                '/books' => [
                    'get' => ['tags' => ['Books'], 'summary' => 'Listar livros com filtros', 'parameters' => self::bookFilters(), 'responses' => $ok],
                    'post' => ['tags' => ['Books'], 'summary' => 'Registrar livro', 'security' => $protected, 'responses' => $created],
                ],
                '/books/{id}' => [
                    'get' => ['tags' => ['Books'], 'summary' => 'Detallar livro', 'responses' => $ok],
                    'put' => ['tags' => ['Books'], 'summary' => 'Actualizar livro', 'security' => $protected, 'responses' => $ok],
                    'delete' => ['tags' => ['Books'], 'summary' => 'Borrar livro', 'security' => $protected, 'responses' => $deleted],
                ],
                '/categories' => [
                    'get' => ['tags' => ['Categories'], 'summary' => 'Listar categorias', 'responses' => $ok],
                    'post' => ['tags' => ['Categories'], 'summary' => 'Crear categoria', 'security' => $protected, 'responses' => $created],
                ],
                '/categories/{id}' => [
                    'get' => ['tags' => ['Categories'], 'summary' => 'Detallar categoria', 'responses' => $ok],
                    'put' => ['tags' => ['Categories'], 'summary' => 'Actualizar categoria', 'security' => $protected, 'responses' => $ok],
                    'delete' => ['tags' => ['Categories'], 'summary' => 'Borrar categoria', 'security' => $protected, 'responses' => $deleted],
                ],
                '/book-reviews' => [
                    'post' => ['tags' => ['Reviews'], 'summary' => 'Evaluar livro', 'security' => $protected, 'responses' => $created],
                ],
                '/books/{id}/reviews' => [
                    'get' => ['tags' => ['Reviews'], 'summary' => 'Listar evaluaciones de un livro', 'responses' => $ok],
                ],
                '/book-reviews/{id}' => [
                    'delete' => ['tags' => ['Reviews'], 'summary' => 'Borrar evaluacion de livro', 'security' => $protected, 'responses' => $deleted],
                ],
                '/seller-reviews' => [
                    'post' => ['tags' => ['Reviews'], 'summary' => 'Evaluar vendedor', 'security' => $protected, 'responses' => $created],
                ],
                '/users/{id}/reviews' => [
                    'get' => ['tags' => ['Reviews'], 'summary' => 'Listar evaluaciones do vendedor', 'security' => $protected, 'responses' => $ok],
                ],
                '/listings' => [
                    'get' => ['tags' => ['Marketplace'], 'summary' => 'Listar anuncios', 'responses' => $ok],
                    'post' => ['tags' => ['Marketplace'], 'summary' => 'Crear anuncio de venda', 'security' => $protected, 'responses' => $created],
                ],
                '/listings/{id}' => [
                    'get' => ['tags' => ['Marketplace'], 'summary' => 'Detallar anuncio', 'responses' => $ok],
                    'put' => ['tags' => ['Marketplace'], 'summary' => 'Actualizar anuncio', 'security' => $protected, 'responses' => $ok],
                    'delete' => ['tags' => ['Marketplace'], 'summary' => 'Borrar anuncio', 'security' => $protected, 'responses' => $deleted],
                ],
                '/orders' => [
                    'get' => ['tags' => ['Orders'], 'summary' => 'Historico de pedidos', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Orders'], 'summary' => 'Crear pedido', 'security' => $protected, 'responses' => $created],
                ],
                '/orders/{id}' => [
                    'get' => ['tags' => ['Orders'], 'summary' => 'Detallar pedido', 'security' => $protected, 'responses' => $ok],
                ],
                '/exchanges' => [
                    'get' => ['tags' => ['Exchanges'], 'summary' => 'Listar intercambios', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Exchanges'], 'summary' => 'Solicitar intercambio', 'security' => $protected, 'responses' => $created],
                ],
                '/exchanges/{id}/accept' => [
                    'put' => ['tags' => ['Exchanges'], 'summary' => 'Aceptar intercambio', 'security' => $protected, 'responses' => $ok],
                ],
                '/exchanges/{id}/reject' => [
                    'put' => ['tags' => ['Exchanges'], 'summary' => 'Rechazar intercambio', 'security' => $protected, 'responses' => $ok],
                ],
                '/conversations' => [
                    'get' => ['tags' => ['Chat'], 'summary' => 'Listar chat', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Chat'], 'summary' => 'Crear chat', 'security' => $protected, 'responses' => $created],
                ],
                '/conversations/{id}/messages' => [
                    'get' => ['tags' => ['Chat'], 'summary' => 'Listar mensajes', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Chat'], 'summary' => 'Enviar mensaje', 'security' => $protected, 'responses' => $created],
                ],
                '/conversations/{id}/messages/{message}/read' => [
                    'put' => ['tags' => ['Chat'], 'summary' => 'Marcar mensaje como leído', 'security' => $protected, 'responses' => $ok],
                ],
                '/conversations/{id}/typing' => [
                    'post' => ['tags' => ['Chat'], 'summary' => 'Enviar evento de digitación', 'security' => $protected, 'responses' => $ok],
                ],
                '/favorites' => [
                    'get' => ['tags' => ['Favorites'], 'summary' => 'Listar favoritos', 'security' => $protected, 'responses' => $ok],
                    'post' => ['tags' => ['Favorites'], 'summary' => 'Hacer libro favorito', 'security' => $protected, 'responses' => $created],
                ],
                '/favorites/{id}' => [
                    'delete' => ['tags' => ['Favorites'], 'summary' => 'Borrar favorito', 'security' => $protected, 'responses' => $deleted],
                ],
                '/cart' => [
                    'get' => ['tags' => ['Cart'], 'summary' => 'Ver carrito', 'security' => $protected, 'responses' => $ok],
                ],
                '/cart/items' => [
                    'post' => ['tags' => ['Cart'], 'summary' => 'agregar item al carrito', 'security' => $protected, 'responses' => $created],
                ],
                '/cart/items/{id}' => [
                    'delete' => ['tags' => ['Cart'], 'summary' => 'Quitar item del carrito', 'security' => $protected, 'responses' => $deleted],
                ],
                '/payments/checkout' => [
                    'post' => ['tags' => ['Payments'], 'summary' => 'Crear checkout Stripe', 'security' => $protected, 'responses' => $ok],
                ],
                '/payments/webhook' => [
                    'post' => ['tags' => ['Payments'], 'summary' => 'Webhook Stripe', 'responses' => $ok],
                ],
                '/payments/refund' => [
                    'post' => ['tags' => ['Payments'], 'summary' => 'Reembolsar pedido', 'security' => $protected, 'responses' => $ok],
                ],
                '/stripe/connect' => [
                    'post' => ['tags' => ['Payments'], 'summary' => 'Crear onboarding Stripe Connect', 'security' => $protected, 'responses' => $ok],
                ],
                '/stripe/account' => [
                    'get' => ['tags' => ['Payments'], 'summary' => 'Consultar cuenta Stripe Connect', 'security' => $protected, 'responses' => $ok],
                ],
                '/notifications' => [
                    'get' => ['tags' => ['Notifications'], 'summary' => 'Listar notificaciones', 'security' => $protected, 'responses' => $ok],
                ],
                '/notifications/{id}/read' => [
                    'put' => ['tags' => ['Notifications'], 'summary' => 'Marcar notificacion como leída', 'security' => $protected, 'responses' => $ok],
                ],
                '/admin/dashboard' => [
                    'get' => ['tags' => ['Admin'], 'summary' => 'Metricas administrativas', 'security' => $protected, 'responses' => $ok],
                ],
                '/uploads' => [
                    'post' => ['tags' => ['Uploads'], 'summary' => 'Upload de archivo', 'security' => $protected, 'responses' => $created],
                ],
            ],
            'components' => [
                'securitySchemes' => [
                    'bearerAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'Sanctum token',
                    ],
                ],
                'schemas' => [
                    'JsonEnvelope' => [
                        'type' => 'object',
                        'properties' => [
                            'data' => ['type' => ['object', 'array', 'null']],
                            'meta' => ['$ref' => '#/components/schemas/PaginationMeta'],
                            'message' => ['type' => 'string'],
                        ],
                    ],
                    'PaginationMeta' => [
                        'type' => 'object',
                        'properties' => [
                            'current_page' => ['type' => 'integer'],
                            'last_page' => ['type' => 'integer'],
                            'per_page' => ['type' => 'integer'],
                            'total' => ['type' => 'integer'],
                        ],
                    ],
                ],
            ],
        ];
    }

    private static function bookFilters(): array
    {
        return collect(['search', 'title', 'author', 'isbn', 'publisher', 'category_id', 'condition', 'price_min', 'price_max', 'page', 'per_page'])
            ->map(fn (string $name): array => [
                'name' => $name,
                'in' => 'query',
                'required' => false,
                'schema' => ['type' => in_array($name, ['category_id', 'page', 'per_page'], true) ? 'integer' : 'string'],
            ])
            ->all();
    }
}
